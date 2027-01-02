<?php
	//===========
	/* Booking status page */
	//===========

	if ( ! defined( 'ABSPATH' ) ) {
		exit();
	}

	if( empty($_GET['registration']) || empty($_GET['id']) ) {
		exit('Missing data');
	}

	$bookingId = sanitize_text_field($_GET['id']);
	$registrationId = sanitize_text_field($_GET['registration']);
	$bookings = SeatregBookingRepository::getBookingsById($bookingId);
	$bookingData = SeatregBookingRepository::getDataRelatedToBooking($bookingId);
	$customPayments = ($bookingData && $bookingData->custom_payments) ? json_decode( $bookingData->custom_payments ) : [];
	$pageOptions = $bookingData ? $bookingData : SeatregRegistrationRepository::getRegistrationWithOptionsByCode($registrationId);

	if( $pageOptions && (int)$pageOptions->is_deleted !== 0 ) {
		$pageOptions = null;
	}
	$couponsEnabled = SeatregCouponRepository::areCouponsEnabled($registrationId);
	$appliedCoupon = SeatregCouponRepository::getBookingAppliedCoupon($bookingId);
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="<?php echo esc_url(get_site_icon_url()); ?>" />
	<title>
		<?php esc_html_e('Booking status', 'seatreg'); ?>
	</title>
	<?php wp_head(); ?>
</head>
<body>
	<?php
		SeatregPublicPageService::renderPageStart(array(
			'title' => __('Booking status', 'seatreg'),
			'name' => $pageOptions ? wp_unslash($pageOptions->registration_name) : '',
			'logoId' => $pageOptions ? $pageOptions->page_logo : null,
		));
	?>
		<div class="page-wrap">
			<?php $bookingRendered = seatreg_echo_booking($registrationId, $bookingId); ?>
			<?php if( $bookingRendered ): ?>
			<?php
				if( SeatregOptionsRepository::shouldAllowPdfGeneration($bookings, $bookingData) ) {
					$pdfFileUrl = get_site_url() . '/?seatreg=booking-pdf&id=' . $bookingId;

					?>
					<div style="margin-bottom: 6px;">
						<a href="<?php echo esc_url($pdfFileUrl); ?>" target="_blank">
							<img width="60" src="<?php echo esc_url(SEATREG_PLUGIN_FOLDER_URL) . '/img/pdf_logo.png'; ?>" alt="PDF" />
						</a>
					</div>
					<?php
				}

				if( $bookingData && $bookingData->payment_text ) {
					echo '<h3>', esc_html__('Payment info', 'seatreg'), '</h3>';
					echo '<p>', nl2br(esc_html($bookingData->payment_text)) ,'</p>';
				}

				if($bookingData->send_approved_booking_email === '1' && $bookings[0]->status === '2' ) {
					esc_html_e('Did not receive booking receipt? Click the button to send it again.', 'seatreg');
					echo ' <button id="send-receipt" data-booking-id="'. esc_html($bookingId) .'">'. esc_html__('Send again', 'seatreg') .'</button><br>';
				}

				if( SeatregPaymentRepository::hasPaymentEnabled($bookingData) && SeatregPaymentService::canStartPayment($bookingData) ) {
					$bookingTotalCost = SeatregBookingService::getBookingTotalCost($bookingId, $bookingData->registration_layout);
					if ( $couponsEnabled && $appliedCoupon ) {
						$bookingTotalCost = SeatregBookingService::applyCouponDiscountToTotalCost($bookingTotalCost, $appliedCoupon);
					}
					$bookingHasCost = $bookingTotalCost > 0;
					$legacyCustomPaymentId = "legacy-custom-payment-id";

					if( $bookingHasCost ) {
						?>
							<p class="payment-instructions">
								<?php
									if( $bookingData->payment_status === SEATREG_PAYMENT_CANCELLED ) {
										esc_html_e('Your previous payment was cancelled. You can pay for your booking again using the following methods', 'seatreg');
									}else {
										esc_html_e('Pay for your booking using the following methods', 'seatreg');
									}
								?>
							</p>
							<div class="payment-forms">
						<?php
					}

					$payPalRestUsable = SeatregPaymentRepository::isPayPalRestUsable($bookingData);

					if( $payPalRestUsable && $bookingHasCost ) {
						echo SeatregPaymentService::generatePayPalRestCheckoutForm($bookingId);
					}

					if( $bookingData->paypal_payments === '1' && !$payPalRestUsable && $bookingHasCost ) {
						$payPalFromAction = $bookingData->paypal_sandbox_mode === '1' ? SEATREG_PAYPAL_FORM_ACTION_SANDBOX : SEATREG_PAYPAL_FORM_ACTION;
						$returnUrl = SEATREG_PAYPAL_RETURN_URL . '&id=' . esc_html($bookingId);
						$cancelUrl = SEATREG_PAYPAL_CANCEL_URL . '&registration=' . esc_html($registrationId) . '&id=' . esc_html($bookingId);

						echo SeatregPaymentService::generatePayPalPayNowForm(
							$payPalFromAction,
							$bookingData,
							$bookingTotalCost,
							$returnUrl,
							$cancelUrl,
							SEATREG_PAYPAL_NOTIFY_URL,
							$bookingId
						);
					}

					if( $bookingData->stripe_payments === '1' && $bookingHasCost ) {
						echo SeatregPaymentService::generateStripeCheckoutForm($bookingId);
					}

					if( SeatregWooCommerceService::isUsable($bookingData) && $bookingHasCost ) {
						echo SeatregPaymentService::generateWooCommerceCheckoutForm($bookingId, SeatregWooCommerceService::getButtonText($bookingData));
					}

					if( SeatregNanoService::isUsable($bookingData) && $bookingHasCost ) {
						echo SeatregPaymentService::generateNanoPaymentForm($bookingId);
					}

					if( $bookingData->custom_payment === '1' && $bookingHasCost ) {
						echo SeatregPaymentService::generateCustomPaymentButton($bookingData->custom_payment_title, $legacyCustomPaymentId, $registrationId);
					}

					if( $bookingHasCost ) {
						foreach($customPayments as $customPayment) {
							echo SeatregPaymentService::generateCustomPaymentButton($customPayment->title, $customPayment->paymentId, $registrationId, $customPayment->paymentIcon);
						}
					}

					?>
						</div>
						<div id="custom-payment-descriptions">

							<?php if($bookingData->custom_payment_description) : ?>
								<div data-payment-id="<?php echo esc_attr($legacyCustomPaymentId); ?>" style="display: none">
									<?php echo esc_html($bookingData->custom_payment_description); ?>
								</div>
							<?php endif; ?>

							<?php foreach($customPayments as $customPayment): ?>
								<div data-payment-id="<?php echo esc_attr($customPayment->paymentId); ?>" style="display: none">
									<?php echo esc_html($customPayment->description); ?>
								</div>
							<?php endforeach; ?>

						</div>
					<?php

				}else if($bookingData->payment_status === SEATREG_PAYMENT_PROCESSING) {
					esc_html_e('Your payment is being processed', 'seatreg');
				}else if($bookingData->payment_status === SEATREG_PAYMENT_AWAITING) {
					esc_html_e('Waiting for your payment. See your order confirmation email for how to pay.', 'seatreg');
				}else if($bookingData->payment_status === SEATREG_PAYMENT_COMPLETED) {
					esc_html_e('Your payment is completed', 'seatreg');
				}else if($bookingData->payment_status === SEATREG_PAYMENT_DEPOSIT_PAYED) {
					esc_html_e('Your deposit has been paid', 'seatreg');
				}else if( in_array($bookingData->payment_status, array(SEATREG_PAYMENT_VALIDATION_FAILED, SEATREG_PAYMENT_ERROR), true) ) {
					esc_html_e('There seems to be a problem with your payment. Please notify site administrator.', 'seatreg');
				}else if($bookingData->payment_status === SEATREG_PAYMENT_REFUNDED) {
					esc_html_e('Your payment has been refunded', 'seatreg');
				}else if($bookingData->payment_status === SEATREG_PAYMENT_REVERSED) {
					esc_html_e('Your payment has been reversed', 'seatreg');
				}
			?>
			<?php endif; ?>
		</div>
	<?php
		SeatregPublicPageService::renderPageEnd();
	?>
	<?php wp_footer(); ?>
</body>
</html>
