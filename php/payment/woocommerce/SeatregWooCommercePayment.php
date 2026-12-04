<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit();
}

require_once( SEATREG_PLUGIN_FOLDER_DIR . 'php/payment/SeatregPaymentBase.php' );

class SeatregWooCommercePayment extends SeatregPaymentBase {
    public function __construct($currency, $price, $bookingId, $setBookingConfirmed, $registrationCode) {
        parent::__construct($currency, $price, $bookingId, $setBookingConfirmed, $registrationCode, SEATREG_WOOCOMMERCE_PAYMENT_METHOD);
    }

    public function run($order) {
        if( !$this->currencyAndAmountCheck($order->get_currency(), $order->get_total()) ) {
            //Nothing has to have written a payment row before this, so the refusal is inserted rather than updated
            SeatregPaymentService::insertOrUpdatePayment($this->_bookingId, SEATREG_PAYMENT_VALIDATION_FAILED, $order->get_id(), $order->get_currency(), $order->get_total());
            $order->add_order_note( esc_html__('SeatReg did not accept this payment because the amount or currency does not match the booking.', 'seatreg') );

            return;
        }

        $this->insertPayment( $order->get_id() );
        SeatregWooCommerceService::cancelOtherUnpaidOrdersForBooking($this->_bookingId, $order);

        /* translators: 1: WooCommerce order number, 2: SeatReg booking id */
        $this->log( sprintf( esc_html__('WooCommerce order %1$s paid for booking %2$s', 'seatreg'), $order->get_order_number(), $this->_bookingId ), SEATREG_PAYMENT_LOG_INFO );
        $order->add_order_note( sprintf(
            /* translators: 1: SeatReg booking id, 2: booking status page link */
            esc_html__('SeatReg booking %1$s marked as paid. Booking status page: %2$s', 'seatreg'),
            $this->_bookingId,
            seatreg_get_registration_status_url($this->_registrationCode, $this->_bookingId)
        ) );
    }
}
