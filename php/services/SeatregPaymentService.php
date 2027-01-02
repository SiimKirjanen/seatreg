<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit(); 
}

class SeatregPaymentService {
    /**
     *
     * Return seat price from registration layout
     *
    */
    public static function insertProcessingPayment($bookingId) {
        global $seatreg_db_table_names;
        global $wpdb;
    
        $payment = SeatregPaymentRepository::getPaymentByBookingId($bookingId);

        if( !$payment ) {
            $wpdb->insert(
                $seatreg_db_table_names->table_seatreg_payments,
                array(
                    'booking_id' => $bookingId,
                    'payment_status' => SEATREG_PAYMENT_PROCESSING
                ),
                '%s'
            );
            self::insertPaymentLog($bookingId, 'Return to merchant link', 'ok');
        }else if( $payment->payment_status === SEATREG_PAYMENT_CANCELLED ) {
            self::insertOrUpdatePayment($bookingId, SEATREG_PAYMENT_PROCESSING);
            self::insertPaymentLog($bookingId, 'Return to merchant link', 'ok');
        }
    }

    /**
     *
     * Whether Stripe says the checkout session was completed for this booking
     *
     * @param object $bookingData Data related to the booking
     * @param string $bookingId The booking id
     * @param string $sessionId The checkout session id Stripe put in the return address
     * @return boolean
     *
    */
    public static function isStripeCheckoutCompleted($bookingData, $bookingId, $sessionId) {
        if( $bookingData->stripe_payments !== '1' || !preg_match('/^cs_[A-Za-z0-9_]+$/', $sessionId) ) {
            return false;
        }

        $stripeApiKey = SeatregEncryptionService::decryptValue($bookingData->stripe_api_key);

        if( $stripeApiKey === null ) {
            return false;
        }

        require_once( SEATREG_PLUGIN_FOLDER_DIR . 'php/libs/stripe-php/init.php' );

        try {
            $stripe = new \Stripe\StripeClient([
                'api_key' => $stripeApiKey,
                'stripe_version' => SEATREG_STRIPE_API_VERSION
            ]);
            $session = $stripe->checkout->sessions->retrieve($sessionId);
        } catch(\Exception $e) {
            return false;
        }

        return $session->status === 'complete' && $session->client_reference_id === $bookingId;
    }

    public static function insertOrUpdatePayment($bookingId, $status, $txnId = null, $paymentCurrency = null, $paymentTotalPrice = null) {
        global $seatreg_db_table_names;
        global $wpdb;

        $alreadyInserted = SeatregPaymentRepository::getPaymentByBookingId($bookingId);

        if( $alreadyInserted ) {
            return $wpdb->update( 
                $seatreg_db_table_names->table_seatreg_payments,
                array( 
                    'payment_status' => $status,
                    'payment_txn_id' => $txnId,
                    'payment_currency' => $paymentCurrency,
                    'payment_total_price' => $paymentTotalPrice
                ), 
                array(
                    'booking_id' => $bookingId
                ),
                '%s'
            );
        }else {
            return $wpdb->insert(
                $seatreg_db_table_names->table_seatreg_payments,
                array(
                    'booking_id' => $bookingId,
                    'payment_status' => $status,
                    'payment_txn_id' => $txnId,
                    'payment_currency' => $paymentCurrency,
                    'payment_total_price' => $paymentTotalPrice
                ),
                '%s'
            );
        }
    }

    /**
     *
     * Insert payment log
     *
    */
    public static function insertPaymentLog($bookingId, $logMessage, $logStatus) {
        global $seatreg_db_table_names;
        global $wpdb;

        $wpdb->insert(
            $seatreg_db_table_names->table_seatreg_payments_log,
            array(
                'booking_id' => $bookingId,
                'log_message' => $logMessage,
                'log_status' => $logStatus
            ),
            '%s'
        );
    }

    /**
     *
     * Generate PayPal HTML Form
     *
    */
    public static function generatePayPalPayNowForm($formAction, $bookingData, $amount, $returnUrl, $cancelUrl, $notifyUrl, $bookingId) {
        ?>
            <form method="post" action="<?php echo esc_url($formAction); ?>" target="_blank">
                <input type="hidden" name="cmd" value="_xclick" />
                <input type="hidden" name="business" value="<?php echo esc_attr($bookingData->paypal_business_email); ?>" />
                <input type="hidden" name="item_name" value="<?php echo esc_attr($bookingData->registration_name) . " booking " . esc_attr($bookingId); ?>" />
                <input type="hidden" name="notify_url" value="<?php echo esc_url($notifyUrl); ?>" />
                <input type="hidden" name="hosted_button_id" value="<?php echo esc_attr($bookingData->paypal_button_id); ?>" />
                <input type="hidden" name="amount" value="<?php echo esc_attr($amount); ?>">
                <input type="hidden" name="currency_code" value="<?php echo esc_attr($bookingData->paypal_currency_code); ?>"/>
                <input type="hidden" name="no_shipping" value="1" />
                <input type='hidden' name="cancel_return" value="<?php echo esc_url($cancelUrl); ?>" />
                <input type="hidden" name="return" value="<?php echo esc_url($returnUrl); ?>" />
                <input type="hidden" name="custom" value="<?php echo esc_attr($bookingId); ?>">
                <input type="image" src="<?php echo esc_url(plugins_url('../img/paypal.png', dirname(__FILE__) )); ?>" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!" />
            </form>
	    <?php
    }

    /**
     *
     * Generate PayPal REST API HTML checkout form
     *
    */
    public static function generatePayPalRestCheckoutForm($bookingId) {
        ?>
            <form action="<?php echo esc_url( get_site_url() ); ?>" target="_blank">
                <input type="hidden" name="seatreg" value="paypal-order" />
                <input type="hidden" name="booking-id" value="<?php echo esc_attr($bookingId); ?>" />
                <input type="image" src="<?php echo esc_url(plugins_url('../img/paypal.png', dirname(__FILE__) )); ?>" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!" />
            </form>
        <?php
    }

    /**
     *
     * Generate Stripe HTML checkout Form
     *
    */
    public static function generateStripeCheckoutForm($bookingId) {
        ?>
            <form action="<?php echo esc_url( get_site_url() ); ?>" target="_blank">
                <input type="hidden" name="seatreg" value="stripe-checkout-session" />
                <input type="hidden" name="booking-id" value="<?php echo esc_attr($bookingId); ?>" />
                <input type="image" src="<?php echo esc_url(plugins_url('../img/stripe.png', dirname(__FILE__) )); ?>" border="0" name="submit" alt="Stripe" style="margin-top: -4px" />
            </form>
        <?php
    }

    /**
     *
     * Generate WooCommerce HTML checkout Form
     *
    */
    public static function generateWooCommerceCheckoutForm($bookingId, $buttonText) {
        ?>
            <form action="<?php echo esc_url( get_site_url() ); ?>" target="_blank">
                <input type="hidden" name="seatreg" value="woocommerce-order" />
                <input type="hidden" name="booking-id" value="<?php echo esc_attr($bookingId); ?>" />
                <button type="submit" class="woocommerce-payment-button">
                    <?php echo esc_html($buttonText); ?>
                </button>
            </form>
        <?php
    }

    public static function generateNanoPaymentForm($bookingId) {
        ?>
            <form action="<?php echo esc_url( get_site_url() ); ?>" target="_blank">
                <input type="hidden" name="seatreg" value="nano-payment" />
                <input type="hidden" name="booking-id" value="<?php echo esc_attr($bookingId); ?>" />
                <button type="submit" class="nano-payment-button">
                    <?php esc_html_e('Pay with Nano', 'seatreg'); ?>
                </button>
            </form>
        <?php
    }

    //Whether nothing has been paid yet, or the previous payment was cancelled
    public static function canStartPayment($bookingData) {
        return in_array($bookingData->payment_status, array(null, SEATREG_PAYMENT_NONE, SEATREG_PAYMENT_CANCELLED), true);
    }

    /**
     *
     * Change payment status
     * @param string $status payment status
     * @param string $bookingId The UUID of the booking
     * @return (int|false) The number of rows updated, or false on error.
     * 
    */
    public static function changePaymentStatus($status, $bookingId) {
        global $seatreg_db_table_names;
		global $wpdb;

		return $wpdb->update( 
			$seatreg_db_table_names->table_seatreg_payments,
			array( 
				'payment_status' => $status,
			), 
			array(
				'booking_id' => $bookingId
			),
			'%s'
		);
    }

    public static function generateCustomPaymentButton($title, $paymentId, $registrationId, $paymentIcon = null) {
        $paymentIconsDIrUrl = SeatregUploadsRepository::getCustomPaymentIconLocationURL($registrationId);

        ?>
            <div class="custom-payment-box" data-payment-id="<?php echo esc_attr($paymentId); ?>">
                <?php if($paymentIcon) : ?>
                    <img class="custom-payment-box__img" src="<?php echo esc_attr($paymentIconsDIrUrl . '/' .$paymentIcon); ?>" />
                <?php endif; ?>
                <span class="custom-payment-box__text">
                    <?php echo esc_html($title); ?>
                </span>
            </div>
        <?php
    }
}