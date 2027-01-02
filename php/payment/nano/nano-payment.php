<?php
	//===========
	/* Page where the booker sees the amount and address of a Nano payment */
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

	if( !$bookingData || (int)$bookingData->is_deleted !== 0 ) {
		exit('Booking not found');
	}

	$statusPageUrl = seatreg_get_registration_status_url($bookingData->registration_code, $bookingId);

	if( !SeatregPaymentService::canStartPayment($bookingData) ) {
		wp_safe_redirect($statusPageUrl);
		exit();
	}

	if( !SeatregNanoService::isUsable($bookingData) ) {
		exit('Nano payment is not turned on');
	}

	$price = SeatregWooCommerceService::getExpectedTotal($bookingId, $bookingData);

	if( $price <= 0 ) {
		exit('Booking has nothing to pay for');
	}

	try {
		$quote = SeatregNanoService::getOrCreateQuote($bookingId, $bookingData, $price);
	} catch(Exception $e) {
		SeatregPaymentLogService::log($bookingId, sprintf(
			/* translators: %s: error message */
			esc_html__('Could not start the Nano payment. %s', 'seatreg'),
			esc_html($e->getMessage())
		), SEATREG_PAYMENT_LOG_ERROR);

		wp_die( esc_html__('Could not start the Nano payment. Please try again later.', 'seatreg') );
	}

	$paymentUri = SeatregNanoService::getPaymentUri($quote);
	$qrCode = extension_loaded('gd') ? SeatregRegQRCodeService::generateQRCodeImageData($paymentUri) : null;
	$validUntil = wp_date(get_option('time_format'), (int)$quote->time_added + SEATREG_NANO_QUOTE_SECONDS);
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="<?php echo esc_url(get_site_icon_url()); ?>" />
	<title>
		<?php esc_html_e('Pay with Nano', 'seatreg'); ?>
	</title>
	<?php wp_head(); ?>
</head>
<body>
	<?php
		SeatregPublicPageService::renderPageStart(array(
			'title' => __('Pay with Nano', 'seatreg'),
			'name' => wp_unslash($bookingData->registration_name),
			'logoId' => $bookingData->page_logo,
		));
	?>
		<p><?php esc_html_e('Send exactly this amount in one payment. The amount shows which booking the payment is for.', 'seatreg'); ?></p>

		<?php if( $qrCode ): ?>
			<p><img src="data:image/png;base64,<?php echo esc_attr(base64_encode($qrCode)); ?>" alt="<?php esc_attr_e('QR code for your Nano wallet', 'seatreg'); ?>" /></p>
		<?php endif; ?>

		<p><strong id="nano-amount"><?php echo esc_html(SeatregNanoService::formatAmount($quote->amount_micro)); ?> XNO</strong> (<?php echo esc_html("$price $quote->currency"); ?>)</p>
		<p><code id="nano-address" style="word-break: break-all"><?php echo esc_html($quote->address); ?></code></p>
		<p><a id="nano-wallet-link" href="<?php echo esc_url($paymentUri, array('nano')); ?>"><?php esc_html_e('Open in wallet', 'seatreg'); ?></a></p>
		<p>
			<?php
				/* translators: %s: time, for example 14:30 */
				echo esc_html( sprintf( __('The amount is valid until %s. After that this page shows a new one.', 'seatreg'), $validUntil ) );
			?>
		</p>
		<p><?php esc_html_e('Waiting for your payment. This page updates by itself.', 'seatreg'); ?></p>
		<p><a href="<?php echo esc_url($statusPageUrl); ?>"><?php esc_html_e('Back to booking status', 'seatreg'); ?></a></p>
	<?php
		SeatregPublicPageService::renderPageEnd();
	?>

	<?php wp_footer(); ?>
</body>
</html>
