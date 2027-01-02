<?php
	//===========
	/* Tells the Nano payment page whether it still has to wait */
	//===========

	if ( ! defined( 'ABSPATH' ) ) {
		exit();
	}

	if( empty($_GET['booking-id']) ) {
		exit('Booking ID missing');
	}

	$bookingId = sanitize_text_field($_GET['booking-id']);

	SeatregNanoService::checkPayments(SEATREG_NANO_PAGE_CHECK_SECONDS);

	$bookingData = SeatregBookingRepository::getDataRelatedToBooking($bookingId);
	$quote = SeatregNanoQuoteRepository::getLatestByBookingId($bookingId);

	wp_send_json(array(
		'waiting' => $bookingData && $quote && SeatregPaymentService::canStartPayment($bookingData) && !SeatregNanoService::isExpired($quote)
	));
