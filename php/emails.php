<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; 
}

require_once(SEATREG_PLUGIN_FOLDER_DIR . 'php/libs/phpqrcode/qrlib.php');

function getEmailFromAddress($emailFromAddress) {
    return $emailFromAddress ? $emailFromAddress : get_option( 'admin_email' );
}

function seatreg_send_booking_notification_email($registrationCode, $bookingId, $emailAddress) {
    $registration = SeatregRegistrationRepository::getRegistrationWithOptionsByCode($registrationCode);
    $bookings = SeatregBookingRepository::getBookingsById($bookingId);
    $roomData = SeatregLayoutService::getRoomDataFromLayout($registration->registration_layout);
    $registrationCustomFields = json_decode($registration->custom_fields ?? '[]');
    $emailToSend = $registration->notification_email ?? get_option( 'admin_email' );
    $fromAddress = getEmailFromAddress($registration->email_from_address);
    $registrationName = esc_html($registration->registration_name);

    foreach ($bookings as $booking) {
        $booking->room_name = SeatregRegistrationService::getRoomNameFromLayout($roomData, $booking->room_uuid);
    }
   
    /* translators: %s: Registration name */
    $message = esc_html__("Hello", 'seatreg') . "<br>" . sprintf(esc_html__("This is a notification email telling you that %s has a new booking", "seatreg"), $registrationName ) . "<br><br>" . esc_html__("You can disable booking notifications in the settings if you don't want to receive them.", "seatreg") . "<br><br>";
    $message .= SeatregBookingService::generateEmailBookingTable($registrationCustomFields, $bookings, $registration);

    /* translators: %s: Registration name */
    $emailSubject = sprintf(esc_html__("%s has a new booking", "seatreg"), $registrationName);
    $message = SeatregEmailTemplateService::renderEmail($message, array(
        'heading' => $emailSubject,
        'bgColor' => $registration->email_background_color,
        'textColor' => $registration->email_text_color,
        'headingColor' => $registration->email_heading_color,
        'logo' => SeatregEmailTemplateService::prepareLogo($registration->email_logo, $registration->email_logo_position)
    ));

    wp_mail($emailToSend, $emailSubject, $message, array(
        "Content-type: text/html",
        "FROM: $fromAddress"
    ));
}

function seatreg_send_approved_booking_email($bookingId, $registrationCode, $template) {
    global $phpmailer;

    $bookings = SeatregBookingRepository::getBookingsById($bookingId);
    $registration = SeatregRegistrationRepository::getRegistrationWithOptionsByCode($registrationCode);
    $registrationCustomFields = json_decode($registration->custom_fields);
    $roomData = SeatregLayoutService::getRoomDataFromLayout($registration->registration_layout);
    foreach ($bookings as $booking) {
        $booking->room_name = SeatregRegistrationService::getRoomNameFromLayout($roomData, $booking->room_uuid);
    }
    $isSingleBooking = count($bookings) === 1;
    $registrationName = $registration->registration_name;
    $bookerEmail = $bookings[0]->booker_email;
    $bookingStatusUrl = seatreg_get_registration_status_url($registration->registration_code, $bookingId);
    /* translators: %s: Registration name */
    $emailSubject = $registration->approved_booking_email_subject ? $registration->approved_booking_email_subject : sprintf(esc_html__("Your booking at %s is approved", "seatreg"), esc_html($registrationName));
    $couponsEnabled = SeatregCouponRepository::areCouponsEnabled($registrationCode);
    $appliedCoupon = SeatregCouponRepository::getBookingAppliedCoupon($bookingId);

    if(!$bookerEmail) {
        //No booker email detected. Booker email column was added with version 1.7.0.
        if($isSingleBooking) {
            $bookerEmail = $bookings[0]->email;
        }else {
            seatreg_add_activity_log('booking', $bookingId, "Not able to send out approved booking email. Booker email not specified", false);

            return false;
        }
    }

    $fromEmail = getEmailFromAddress($registration->email_from_address);
    $message = '';
    $qrType = $registration->send_approved_booking_email_qr_code;
    $pdfAttached = false;

    if($template) {
        $message = SeatregTemplateService::approvedBookingTemplateProcessing($template, $bookingStatusUrl, $bookings, $registrationCustomFields, $bookingId, $registration, $couponsEnabled, $appliedCoupon);
    }else {
        /* translators: %s: Registration name */
        $message = '<p>' . sprintf(esc_html__("Thank you for booking at %s.", "seatreg"), esc_html( wp_unslash($registrationName) ) ) . ' ' . esc_html__("Your booking is now approved", "seatreg")  . '</p>';
        $message .= '<p>';
        $message .= esc_html__('Booking ID: ', 'seatreg') . ' <strong>'. esc_html($bookingId) .'</strong><br>';
        $message .= esc_html__('Booking status link:', 'seatreg') . ' <a href="'. $bookingStatusUrl .'" target="_blank">'. esc_url($bookingStatusUrl) .'</a>';
        $message .= '</p>';

        $bookingTable = SeatregBookingService::generateEmailBookingTable($registrationCustomFields, $bookings, $registration);
        $message .= $bookingTable;

        if ( $couponsEnabled && $appliedCoupon ) {
            $message .= '<div style="margin-bottom: 10px;margin-top: 20px;">' . esc_html__('Applied coupon', 'seatreg') . ': <strong>' . esc_html($appliedCoupon->couponCode) . '</strong> (-' . esc_html($appliedCoupon->discountValue) . ' ' . esc_html__('discount', 'seatreg') . ')</div>';
        }

        if( SeatregBookingService::getBookingTotalCost($bookingId, $registration->registration_layout) > 0 ) {
            $message .= '<br>';
            $message .= SeatregBookingService::generateEmailPaymentTable($bookingId, $couponsEnabled, $appliedCoupon);
        }
    }

    $pdfPath = '';
    $pdfRequested = $template && SeatregTemplateService::doesTemplateKeywordExist($template, SEATREG_TEMPLATE_BOOKING_PDF_ATTACHMENT);

    $qrImage = null;

    if( extension_loaded('gd') && $qrType ) {
        $qrContent = SeatregRegQRCodeService::getQRCodeContent( $bookingId, $registration->registration_code, $qrType);
        $qrImage = SeatregRegQRCodeService::generateQRCodeImageData($qrContent);
    }

    $embedQrCode = function($phpmailer) use ($qrImage) {
        $phpmailer->addStringEmbeddedImage($qrImage, 'qrcode', 'qrcode.png', 'base64', 'image/png');
    };

    if( $qrImage ) {
        add_action( 'phpmailer_init', $embedQrCode );
        $message .= '<br><img src="cid:qrcode" />';
    }

    $message = SeatregEmailTemplateService::renderEmail($message, array(
        'heading' => $emailSubject,
        'bgColor' => $registration->email_background_color,
        'textColor' => $registration->email_text_color,
        'headingColor' => $registration->email_heading_color,
        'logo' => SeatregEmailTemplateService::prepareLogo($registration->email_logo, $registration->email_logo_position)
    ));

    try {
        if( $pdfRequested ) {
            require_once( SEATREG_PLUGIN_FOLDER_DIR . 'php/bookings/SeatregBookingPDF.php' );

            $bookingData = SeatregBookingRepository::getDataRelatedToBooking($bookingId);

            if( $bookingData ) {
                $pdf = new SeatregBookingPDF($bookingId, $bookings, $bookingData);
                $pdfPath = $pdf->saveToTempFile();
                $pdfAttached = (bool) $pdfPath;
            }
        }

        $isSent = wp_mail($bookerEmail, $emailSubject, $message, array(
            "Content-type: text/html",
            "FROM: $fromEmail"
        ), $pdfPath ? array($pdfPath) : array());
    } finally {
        if( $pdfPath ) {
            SeatregBookingPDF::deleteTempFile($pdfPath);
        }

        //Remove the QR code so later emails in this request don't get it embedded.
        remove_action( 'phpmailer_init', $embedQrCode );
    }

    if($isSent) {
        $activityMessage = $qrImage ? "Approved booking email with QR Code sent to $bookerEmail": "Approved booking email sent to $bookerEmail";

        if( $pdfAttached ) {
            $activityMessage .= ' with booking PDF attached';
        }else if( $pdfRequested ) {
            $activityMessage .= ', but the booking PDF could not be attached';
        }

        seatreg_add_activity_log('booking', $bookingId, $activityMessage, false);
        return true;
    }
    return false;
}

function seatreg_sent_email_verification_email($confCode, $bookerEmail, $registrationName, $registrationCode, $template, $emailFromAddress, $customEmailSubject, $emailColors = array()) {
    $confirmationURL = get_site_url() . '?seatreg=booking-confirm&confirmation-code='. $confCode . '&registration=' . $registrationCode;
    $fromEmail = getEmailFromAddress($emailFromAddress);
    $message = '';
    $emailSubject = $customEmailSubject ? $customEmailSubject : esc_html__('Booking email verification', 'seatreg');

    if($template) {
        $message = SeatregTemplateService::emailVerificationTemplateProcessing($template, $confirmationURL);
    }else {
        /* translators: %s: Registration name */
        $message =  '<p>' . sprintf( esc_html__('Thank you for booking at %s', 'seatreg'), esc_html( wp_unslash($registrationName) ) ) . '</p>' .
        '<p>' . esc_html__('Click on the link below to complete email verification', 'seatreg') . '</p>
        <a href="' .  esc_url($confirmationURL) .'" >'. esc_html($confirmationURL) .'</a><br/>
        ('. esc_html__('If you can\'t click it, copy and paste it into your web browser', 'seatreg') . ')<br/><br/>';
    }

    $message = SeatregEmailTemplateService::renderEmail($message, array(
        'heading' => $emailSubject,
        'bgColor' => isset($emailColors['bg']) ? $emailColors['bg'] : null,
        'textColor' => isset($emailColors['text']) ? $emailColors['text'] : null,
        'headingColor' => isset($emailColors['heading']) ? $emailColors['heading'] : null,
        'logo' => SeatregEmailTemplateService::prepareLogo(
            isset($emailColors['logo']) ? $emailColors['logo'] : 0,
            isset($emailColors['logoPosition']) ? $emailColors['logoPosition'] : 'center'
        )
    ));

    return wp_mail($bookerEmail, $emailSubject, $message, array(
        "Content-type: text/html",
        "FROM: $fromEmail"
    ));
}

function seatreg_send_pending_booking_email($registrationName, $bookerEmail, $bookingCheckURL, $template, $emailFromAddress, $customEmailSubject, $emailColors = array()) {
    $fromEmail = getEmailFromAddress($emailFromAddress);
    $message = '';
    $emailSubject = $customEmailSubject ? $customEmailSubject : esc_html__('Booking update', 'seatreg');

    if($template) {
        $message = SeatregTemplateService::pendingBookingTemplateProcessing($template, $bookingCheckURL);
    }else {
        $message =  '<p>' . esc_html__('Your booking is now in pending state. Registration admin needs to approve it', 'seatreg') . '</p>' .
        '<p>' . esc_html__('You can view your booking at the following link', 'seatreg') . '</p>' .
        '<a href="' .  esc_url($bookingCheckURL) .'" >'. esc_html($bookingCheckURL) . '</a>';
    }

    $message = SeatregEmailTemplateService::renderEmail($message, array(
        'heading' => $emailSubject,
        'bgColor' => isset($emailColors['bg']) ? $emailColors['bg'] : null,
        'textColor' => isset($emailColors['text']) ? $emailColors['text'] : null,
        'headingColor' => isset($emailColors['heading']) ? $emailColors['heading'] : null,
        'logo' => SeatregEmailTemplateService::prepareLogo(
            isset($emailColors['logo']) ? $emailColors['logo'] : 0,
            isset($emailColors['logoPosition']) ? $emailColors['logoPosition'] : 'center'
        )
    ));

    return wp_mail($bookerEmail, $emailSubject, $message, array(
        "Content-type: text/html",
        "FROM: $fromEmail"
    ));
}