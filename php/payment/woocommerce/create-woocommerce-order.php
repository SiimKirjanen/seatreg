<?php

if ( ! defined( 'ABSPATH' ) ) {
  exit();
}

if( empty( $_GET['booking-id'] ) ) {
    die('Booking ID missing');
}

$bookingId = sanitize_text_field( $_GET['booking-id'] );
$bookingData = SeatregBookingRepository::getDataRelatedToBooking( $bookingId );

if( !$bookingData || (int)$bookingData->is_deleted !== 0 ) {
    die('Booking not found');
}

if( !SeatregWooCommerceService::isUsable($bookingData) ) {
    die('WooCommerce payment is not turned on');
}

if( !in_array($bookingData->payment_status, array(null, SEATREG_PAYMENT_NONE, SEATREG_PAYMENT_CANCELLED), true) ) {
    wp_safe_redirect( seatreg_get_registration_status_url($bookingData->registration_code, $bookingId) );
    exit();
}

$seats = SeatregBookingService::getBookingsCost($bookingId, $bookingData->registration_layout);
$appliedCoupon = SeatregCouponRepository::areCouponsEnabled($bookingData->registration_code) ? SeatregCouponRepository::getBookingAppliedCoupon($bookingId) : null;
$expectedTotal = SeatregWooCommerceService::getExpectedTotal($bookingId, $bookingData);

if( $expectedTotal <= 0 ) {
    die('Booking has nothing to pay for');
}

$order = SeatregWooCommerceService::createOrderForBooking($bookingId, $bookingData, $seats, $appliedCoupon);

if( !$order ) {
    SeatregPaymentLogService::log($bookingId, esc_html__('Creating the WooCommerce order failed', 'seatreg'), SEATREG_PAYMENT_LOG_ERROR);

    wp_die( esc_html__('Could not start the WooCommerce payment. Please try again later.', 'seatreg') );
}

//Sending the booker to an amount that does not match the booking would fail the check made when the
//order is paid, so it is caught before the booker sees a price
if( (float)$order->get_total() !== $expectedTotal ) {
    /* translators: 1: WooCommerce order total, 2: expected booking total */
    SeatregPaymentLogService::log($bookingId, sprintf( esc_html__('The WooCommerce order total %1$s does not match the booking total %2$s', 'seatreg'), $order->get_total(), $expectedTotal ), SEATREG_PAYMENT_LOG_ERROR);

    wp_die( esc_html__('Could not start the WooCommerce payment. Please try again later.', 'seatreg') );
}

SeatregPaymentLogService::log($bookingId, sprintf(
    /* translators: %s: WooCommerce order number */
    esc_html__('WooCommerce order %s created for the booking', 'seatreg'),
    $order->get_order_number()
), SEATREG_PAYMENT_LOG_INFO);

wp_safe_redirect( $order->get_checkout_payment_url() );
exit();
