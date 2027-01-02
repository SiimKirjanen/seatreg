<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; 
}

add_filter( 'show_admin_bar', 'seatreg_hide_admin_bar' );
function seatreg_hide_admin_bar(){
	if( is_user_logged_in() ) {
		if( seatreg_is_registration_view_page() || seatreg_is_companion_app_page() || seatreg_is_booking_confirm_page() || seatreg_is_booking_check_page() || seatreg_is_nano_payment_page() ) {
			return false;
		}
		return true;
	}

	return false;
}

add_filter( 'template_include', 'seatreg_page_template' );
function seatreg_page_template( $page_template ){
    if ( seatreg_is_registration_view_page() ) {
        $page_template = SEATREG_PLUGIN_FOLDER_DIR . '/registration/index.php';
    }

    return $page_template;
}

add_filter( 'template_include', 'seatreg_companion_app_template' );
function seatreg_companion_app_template( $page_template ){
    if ( seatreg_is_companion_app_page() ) {
        $page_template = SEATREG_PLUGIN_FOLDER_DIR . '/companion_app/index.php';
    }

    return $page_template;
}

add_action('template_redirect', 'custom_http_status_code');
function custom_http_status_code() {
    if ( seatreg_is_registration_view_page() ) {
		global $wp_query;
        $wp_query->is_404 = false;
        status_header(200);
    }
}

add_action('template_redirect', 'seatreg_custom_pages');
function seatreg_custom_pages() {

	if( isset($_GET['seatreg']) && $_GET['seatreg'] === 'pdf' ) {
		seatreg_is_user_logged_in_and_has_permissions();
		seatreg_validate_bookings_file_input();		
		require_once( SEATREG_PLUGIN_FOLDER_DIR . 'php/bookings/SeatregBookingsPDF.php' );

		$pdf = new SeatregBookingsPDF( isset($_GET['s1']), isset($_GET['s2']), isset($_GET['s3']), $_GET['code'], assignIfNotEmpty($_GET['calendar-date'], null) );
		$pdf->printPDF();
	
		die();
	}

	if( isset($_GET['seatreg']) && $_GET['seatreg'] === 'xlsx' ) {
		seatreg_is_user_logged_in_and_has_permissions();
		seatreg_validate_bookings_file_input();	
		require_once( SEATREG_PLUGIN_FOLDER_DIR . 'php/bookings/SeatregBookingsXlsx.php' );

		$xlsx = new SeatregBookingsXlsx( isset($_GET['s1']), isset($_GET['s2']), isset($_GET['s3']), $_GET['code'], assignIfNotEmpty($_GET['calendar-date'], null) );
		$xlsx->printXlsx();

		die();
	}

	if( isset($_GET['seatreg']) && $_GET['seatreg'] === 'text' ) {
		seatreg_is_user_logged_in_and_has_permissions();
		seatreg_validate_bookings_file_input();	
		require_once( SEATREG_PLUGIN_FOLDER_DIR . 'php/bookings/SeatregBookingsTxt.php' );

		$txt = new SeatregBookingsTxt( isset($_GET['s1']), isset($_GET['s2']), isset($_GET['s3']), $_GET['code'], assignIfNotEmpty($_GET['calendar-date'], null) );
		$txt->printTxt();

		die();
	}

	if( isset($_GET['seatreg']) && $_GET['seatreg'] === 'csv' ) {
		seatreg_is_user_logged_in_and_has_permissions();
		seatreg_validate_bookings_file_input();	
		require_once( SEATREG_PLUGIN_FOLDER_DIR . 'php/bookings/SeatregBookingsCSV.php' );

		$txt = new SeatregBookingsCSV( isset($_GET['s1']), isset($_GET['s2']), isset($_GET['s3']), $_GET['code'], assignIfNotEmpty($_GET['calendar-date'], null) );
		$txt->printCsv();

		die();
	}

	if( seatreg_is_booking_confirm_page() ) {
		include SEATREG_PLUGIN_FOLDER_DIR  . 'php/pages/booking_confirm.php';

		die();
	}

	if( seatreg_is_booking_check_page() ) {
		seatreg_use_payment_tunnel_urls();
		include SEATREG_PLUGIN_FOLDER_DIR  . 'php/pages/booking_status.php';

		die();
	}

	if( isset($_GET['seatreg']) && $_GET['seatreg'] === 'booking-pdf' ) {
		include SEATREG_PLUGIN_FOLDER_DIR  . 'php/pages/booking_pdf.php';

		die();
	}

	if( seatreg_is_payment_return_page() ) {
		seatreg_use_payment_tunnel_urls();
		include SEATREG_PLUGIN_FOLDER_DIR  . 'php/payment/return_to_merchant.php';

		die();
	}

	if( isset($_GET['seatreg']) && $_GET['seatreg'] === 'paypal-ipn' ) {
		include SEATREG_PLUGIN_FOLDER_DIR  . 'php/payment/paypal/paypal_ipn_receiver.php';

		die();
	}

	if( isset($_GET['seatreg']) && $_GET['seatreg'] === 'paypal-order' ) {
		include SEATREG_PLUGIN_FOLDER_DIR  . 'php/payment/paypal-rest/create-paypal-order.php';

		die();
	}

	if( isset($_GET['seatreg']) && $_GET['seatreg'] === 'paypal-capture' ) {
		include SEATREG_PLUGIN_FOLDER_DIR  . 'php/payment/paypal-rest/capture-paypal-order.php';

		die();
	}

	if( isset($_GET['seatreg']) && $_GET['seatreg'] === 'paypal-webhook-callback' ) {
		include SEATREG_PLUGIN_FOLDER_DIR  . 'php/payment/paypal-rest/paypal-webhook-receiver.php';

		die();
	}

	if( isset($_GET['seatreg']) && $_GET['seatreg'] === 'stripe-checkout-session' ) {
		include SEATREG_PLUGIN_FOLDER_DIR  . 'php/payment/stripe/create-checkout-session.php';

		die();
	}

	if( isset($_GET['seatreg']) && $_GET['seatreg'] === 'stripe-webhook-callback' ) {
		include SEATREG_PLUGIN_FOLDER_DIR  . 'php/payment/stripe/stripe-webhook-receiver.php';

		die();
	}

	if( isset($_GET['seatreg']) && $_GET['seatreg'] === 'woocommerce-order' ) {
		include SEATREG_PLUGIN_FOLDER_DIR  . 'php/payment/woocommerce/create-woocommerce-order.php';

		die();
	}

	if( seatreg_is_nano_payment_page() ) {
		include SEATREG_PLUGIN_FOLDER_DIR  . 'php/payment/nano/nano-payment.php';

		die();
	}

	if( isset($_GET['seatreg']) && $_GET['seatreg'] === 'nano-payment-check' ) {
		include SEATREG_PLUGIN_FOLDER_DIR  . 'php/payment/nano/check-nano-payment.php';

		die();
	}
	
}

add_filter( 'admin_body_class', 'seatreg_admin_body_class' );
function seatreg_admin_body_class($classes) {
	if( !isset($_GET['page']) ) {
		return $classes;
	}

	if( $_GET['page'] == 'seatreg-welcome' || $_GET['page'] == 'seatreg-builder' ) {
		return "$classes seatreg-map-builder-page"; 
	}

	return $classes;
}

add_filter('admin_footer_text', 'seatreg_remove_admin_footer_text');
function seatreg_remove_admin_footer_text() {
    echo '';
}

add_filter( 'cron_schedules', 'seatreg_expiration_booking_interval' );
function seatreg_expiration_booking_interval( $schedules ) {
    $schedules['seatreg_expiration_schedult'] = array(
        'interval' => 10,
        'display'  => esc_html__( 'SeatReg booking expiration interval', 'seatreg' ),
    );

    return $schedules;
}

add_filter( 'gettext_with_context', array('SeatregTerminologyService', 'fallBackToPlainTranslation'), 10, 4 );
