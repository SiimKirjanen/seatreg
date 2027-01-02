<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit();
}

/**
 * Nano (XNO) payments. The booker pays straight to the address of the registration, so nothing here
 * can send funds: a Nano node is only asked which payments have arrived.
 *
 * A payment carries no reference, so every quote gets an amount no other quote has, and the amount
 * tells which booking was paid.
 */
class SeatregNanoService {
    public static function isUsable($bookingData) {
        return $bookingData
            && isset($bookingData->nano_payments)
            && $bookingData->nano_payments === '1'
            && !empty($bookingData->nano_address)
            && !empty($bookingData->nano_node_url)
            && !empty($bookingData->paypal_currency_code);
    }

    public static function isAddressFormatCorrect($address) {
        return preg_match('/^(?:nano|xrb)_[13][13-9a-km-uw-z]{59}$/D', $address) === 1;
    }

    /**
     *
     * Ask the node whether the address is correct. Unlike the format check this covers the checksum,
     * so it catches a mistyped address.
     *
     * @throws Exception when the node does not answer
     * @return bool
     *
     */
    public static function isAddressValid($address, $nodeUrl) {
        $response = self::callNode($nodeUrl, array('action' => 'validate_account_number', 'account' => $address));

        return isset($response->valid) && (string)$response->valid === '1';
    }

    /**
     *
     * The quote the booker can still pay, made when there is none or the price has changed
     *
     * @throws Exception when there is no exchange rate or the quote could not be saved
     * @return object
     *
     */
    public static function getOrCreateQuote($bookingId, $bookingData, $price) {
        $currency = strtoupper($bookingData->paypal_currency_code);
        $quote = SeatregNanoQuoteRepository::getLatestByBookingId($bookingId);

        if( $quote
            && $quote->block_hash === null
            && !self::isExpired($quote)
            && $quote->address === $bookingData->nano_address
            && $quote->currency === $currency
            && (float)$quote->price === (float)$price
        ) {
            return $quote;
        }

        $amountMicro = (int)ceil( $price / self::getExchangeRate($currency) * 1000000 );

        //Another quote having the amount makes the insert fail, so the next free one is taken
        for( $i = 0; $i < SEATREG_NANO_AMOUNT_ATTEMPTS; $i++ ) {
            if( SeatregNanoQuoteRepository::insert($bookingId, $bookingData->registration_code, $bookingData->nano_address, $amountMicro + $i, $price, $currency) ) {
                return SeatregNanoQuoteRepository::getLatestByBookingId($bookingId);
            }
        }

        throw new Exception('Could not save the Nano amount');
    }

    public static function isExpired($quote) {
        return time() >= (int)$quote->time_added + SEATREG_NANO_QUOTE_SECONDS;
    }

    public static function getPaymentUri($quote) {
        return 'nano:' . $quote->address . '?amount=' . self::toRaw($quote->amount_micro);
    }

    public static function formatAmount($amountMicro) {
        return sprintf( '%d.%06d', floor($amountMicro / 1000000), $amountMicro % 1000000 );
    }

    /**
     *
     * Look for the payments of all unpaid quotes and complete their bookings. Covers every booking and
     * not only the one on the screen, so a booker who closes the page after paying is found as well.
     *
     * @param int $minInterval Seconds that have to pass from the previous check
     *
     */
    public static function checkPayments($minInterval) {
        if( time() - (int)get_transient('seatreg_nano_last_check') < $minInterval ) {
            return;
        }

        $quotesByAccount = array();

        foreach( SeatregNanoQuoteRepository::getUnpaid() as $quote ) {
            $quotesByAccount[$quote->nano_node_url . ' ' . $quote->address][] = $quote;
        }

        if( !$quotesByAccount ) {
            return;
        }

        set_transient('seatreg_nano_last_check', time(), HOUR_IN_SECONDS);

        foreach( $quotesByAccount as $quotes ) {
            try {
                self::checkAccount($quotes);
            } catch(Exception $e) {
                error_log( 'SeatReg Nano payment check: ' . $e->getMessage() );
            }
        }
    }

    private static function checkAccount($quotes) {
        $nodeUrl = $quotes[0]->nano_node_url;
        $incoming = self::getIncomingPayments( $nodeUrl, $quotes[0]->address, self::toRaw( min( array_map('intval', array_column($quotes, 'amount_micro')) ) ) );

        foreach( $quotes as $quote ) {
            foreach( array_keys($incoming, self::toRaw($quote->amount_micro), true) as $blockHash ) {
                $blockHash = (string)$blockHash;

                if( self::isPaidInTime($quote, self::getConfirmedTime($nodeUrl, $blockHash)) && SeatregNanoQuoteRepository::setPaid($quote->id, $blockHash) ) {
                    self::completePayment($quote, $blockHash);

                    break;
                }
            }
        }
    }

    private static function isPaidInTime($quote, $paidTime) {
        return $paidTime >= (int)$quote->time_added - SEATREG_NANO_CLOCK_DIFFERENCE_SECONDS
            && $paidTime <= (int)$quote->time_added + SEATREG_NANO_QUOTE_SECONDS + SEATREG_NANO_LATE_PAYMENT_SECONDS;
    }

    private static function completePayment($quote, $blockHash) {
        $bookingData = SeatregBookingRepository::getDataRelatedToBooking($quote->booking_id);

        if( !$bookingData ) {
            /* translators: %s: hash of the Nano block */
            SeatregPaymentLogService::log($quote->booking_id, sprintf(esc_html__('Nano payment %s arrived after the booking was removed', 'seatreg'), $blockHash), SEATREG_PAYMENT_LOG_ERROR);

            return;
        }

        require_once( SEATREG_PLUGIN_FOLDER_DIR . 'php/payment/nano/SeatregNanoPayment.php' );

        $payment = new SeatregNanoPayment(
            strtoupper($bookingData->paypal_currency_code),
            SeatregWooCommerceService::getExpectedTotal($quote->booking_id, $bookingData),
            $quote->booking_id,
            $bookingData->payment_completed_set_booking_confirmed_nano,
            $bookingData->registration_code,
            $quote,
            $blockHash
        );
        $payment->run();
    }

    /**
     *
     * Payments to an address. The owner's wallet may or may not have received them yet, so both the
     * waiting payments and the account history are read.
     *
     * @return array Raw amounts by the hash of the sending block
     *
     */
    private static function getIncomingPayments($nodeUrl, $address, $minimumRaw) {
        $incoming = array();

        $response = self::callNode($nodeUrl, array(
            'action' => 'receivable',
            'account' => $address,
            'count' => SEATREG_NANO_MAX_BLOCKS,
            'threshold' => $minimumRaw,
            'include_only_confirmed' => 'true'
        ));

        //The node sends an empty string instead of an empty list
        foreach( is_object($response->blocks ?? null) ? $response->blocks : array() as $blockHash => $amount ) {
            $incoming[strtoupper($blockHash)] = (string)(is_object($amount) ? $amount->amount : $amount);
        }

        $response = self::callNode($nodeUrl, array(
            'action' => 'account_history',
            'account' => $address,
            'count' => SEATREG_NANO_MAX_BLOCKS,
            'raw' => 'true'
        ));

        foreach( is_array($response->history ?? null) ? $response->history : array() as $block ) {
            if( isset($block->subtype, $block->link, $block->amount) && $block->subtype === 'receive' ) {
                $incoming[strtoupper($block->link)] = (string)$block->amount;
            }
        }

        return array_filter($incoming, function($blockHash) {
            return preg_match('/^[0-9A-F]{64}$/D', (string)$blockHash) === 1;
        }, ARRAY_FILTER_USE_KEY);
    }

    //When the node first saw the block, or 0 when the network has not confirmed it
    private static function getConfirmedTime($nodeUrl, $blockHash) {
        $response = self::callNode($nodeUrl, array('action' => 'block_info', 'json_block' => 'true', 'hash' => $blockHash));

        return isset($response->confirmed) && (string)$response->confirmed === 'true' ? (int)$response->local_timestamp : 0;
    }

    //1 XNO is 10^30 raw, which does not fit into an integer. Raw amounts are only made and compared as strings
    private static function toRaw($amountMicro) {
        return $amountMicro . str_repeat('0', 24);
    }

    private static function getExchangeRate($currency) {
        $cacheKey = 'seatreg_nano_rate_' . $currency;
        $rate = get_transient($cacheKey);

        if( $rate ) {
            return (float)$rate;
        }

        $currencyKey = strtolower($currency);
        $response = self::decodeResponse( wp_remote_get( add_query_arg( array('ids' => 'nano', 'vs_currencies' => $currencyKey), SEATREG_NANO_RATE_URL ), array('timeout' => 10) ) );
        $rate = $response->nano->{$currencyKey} ?? 0;

        if( !is_numeric($rate) || $rate <= 0 ) {
            throw new Exception("There is no Nano exchange rate for $currency");
        }

        set_transient($cacheKey, $rate, MINUTE_IN_SECONDS);

        return (float)$rate;
    }

    private static function callNode($nodeUrl, $parameters) {
        $response = self::decodeResponse( wp_remote_post($nodeUrl, array(
            'timeout' => 10,
            'headers' => array('Content-Type' => 'application/json'),
            'body' => wp_json_encode($parameters)
        )) );

        if( isset($response->error) ) {
            //An address nobody has paid to yet
            if( $response->error === 'Account not found' ) {
                return new stdClass();
            }

            throw new Exception( 'Nano node answered: ' . (is_string($response->error) ? $response->error : 'unknown error') );
        }

        return $response;
    }

    private static function decodeResponse($response) {
        if( is_wp_error($response) ) {
            throw new Exception( $response->get_error_message() );
        }

        $statusCode = wp_remote_retrieve_response_code($response);
        $body = json_decode( wp_remote_retrieve_body($response) );

        if( $statusCode !== 200 || !is_object($body) ) {
            throw new Exception("Unexpected answer with status $statusCode");
        }

        return $body;
    }
}
