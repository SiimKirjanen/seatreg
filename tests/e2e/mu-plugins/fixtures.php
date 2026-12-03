<?php
/**
 * Plugin Name: SeatReg E2E fixtures
 * Description: Makes the site state a few specs need and the admin screens make
 *              awkward to click together - a post carrying a shortcode, a user who
 *              is not an administrator. Mapped into the wp-env site by .wp-env.json
 *              and never shipped with the plugin.
 *
 * Unlike the mail log this needs no switch: nothing here happens until it is asked
 * for, and only an administrator may ask. Whatever it makes is left behind, exactly
 * as the registrations the suite creates are (tests/e2e/utils/registrations.js), so
 * every caller names what it asks for uniquely.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function seatreg_e2e_fixtures_guard() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( 'forbidden', 403 );
	}
}

/* Published straight away and by the administrator asking for it, so the shortcode
   is rendered for a visitor the moment the address is handed back. */
add_action(
	'wp_ajax_seatreg_e2e_create_post',
	function () {
		seatreg_e2e_fixtures_guard();

		$title   = isset( $_GET['title'] ) ? sanitize_text_field( wp_unslash( $_GET['title'] ) ) : '';
		$content = isset( $_GET['content'] ) ? wp_unslash( $_GET['content'] ) : '';

		if ( '' === $title ) {
			wp_send_json_error( 'title is required', 400 );
		}

		$id = wp_insert_post(
			array(
				'post_title'   => $title,
				'post_content' => $content,
				'post_status'  => 'publish',
				'post_type'    => 'post',
			),
			true
		);

		if ( is_wp_error( $id ) ) {
			wp_send_json_error( $id->get_error_message(), 500 );
		}

		wp_send_json(
			array(
				'id'  => $id,
				'url' => get_permalink( $id ),
			)
		);
	}
);

/* The WooCommerce payment option is only offered when WooCommerce is active and its
   store currency is the registration's, neither of which a SeatReg screen decides. */
add_action(
	'wp_ajax_seatreg_e2e_woocommerce_store',
	function () {
		seatreg_e2e_fixtures_guard();

		wp_send_json(
			array(
				'active'   => class_exists( 'WooCommerce' ),
				'currency' => class_exists( 'WooCommerce' ) ? get_woocommerce_currency() : null,
			)
		);
	}
);

/* Stands in for the multilingual plugin a site would translate its nouns with,
   which the suite cannot install. Kept to one registration at a time so the filters,
   which the plugin runs for every registration, only answer for the one the asking
   test owns and leave the other three workers alone. */
function seatreg_e2e_set_nouns( $kind ) {
	seatreg_e2e_fixtures_guard();

	$code     = isset( $_GET['code'] ) ? sanitize_text_field( wp_unslash( $_GET['code'] ) ) : '';
	$singular = isset( $_GET['singular'] ) ? sanitize_text_field( wp_unslash( $_GET['singular'] ) ) : '';
	$plural   = isset( $_GET['plural'] ) ? sanitize_text_field( wp_unslash( $_GET['plural'] ) ) : '';

	if ( '' === $code || '' === $singular || '' === $plural ) {
		wp_send_json_error( 'code, singular and plural are required', 400 );
	}

	update_option(
		'seatreg_e2e_' . $kind . '_nouns_' . $code,
		array(
			'singular' => $singular,
			'plural'   => $plural,
		)
	);

	wp_send_json( array( 'code' => $code ) );
}

function seatreg_e2e_filter_nouns( $kind, $nouns, $registrationCode ) {
	$override = $registrationCode ? get_option( 'seatreg_e2e_' . $kind . '_nouns_' . $registrationCode ) : false;

	if ( is_array( $override ) ) {
		$nouns->singular = $override['singular'];
		$nouns->plural   = $override['plural'];
	}

	return $nouns;
}

add_action(
	'wp_ajax_seatreg_e2e_set_room_nouns',
	function () {
		seatreg_e2e_set_nouns( 'room' );
	}
);

add_action(
	'wp_ajax_seatreg_e2e_set_seat_nouns',
	function () {
		seatreg_e2e_set_nouns( 'seat' );
	}
);

add_filter(
	'seatreg_room_nouns',
	function ( $nouns, $registrationCode ) {
		return seatreg_e2e_filter_nouns( 'room', $nouns, $registrationCode );
	},
	10,
	2
);

add_filter(
	'seatreg_seat_nouns',
	function ( $nouns, $registrationCode ) {
		return seatreg_e2e_filter_nouns( 'seat', $nouns, $registrationCode );
	},
	10,
	2
);

/* The same stand-in for a custom field label and for one option of a select field.
   The plugin names those strings after the text itself rather than after a
   registration, so the answer is stored under the text as well, and a test that
   names its own label leaves the other three workers alone. */
function seatreg_e2e_custom_field_option( $text ) {
	return 'seatreg_e2e_custom_field_' . md5( $text );
}

add_action(
	'wp_ajax_seatreg_e2e_set_custom_field_translation',
	function () {
		seatreg_e2e_fixtures_guard();

		$text        = isset( $_GET['text'] ) ? sanitize_text_field( wp_unslash( $_GET['text'] ) ) : '';
		$translation = isset( $_GET['translation'] ) ? sanitize_text_field( wp_unslash( $_GET['translation'] ) ) : '';

		if ( '' === $text || '' === $translation ) {
			wp_send_json_error( 'text and translation are required', 400 );
		}

		update_option( seatreg_e2e_custom_field_option( $text ), $translation );

		wp_send_json( array( 'text' => $text ) );
	}
);

function seatreg_e2e_filter_custom_field_text( $translated, $original ) {
	$override = get_option( seatreg_e2e_custom_field_option( $original ) );

	return is_string( $override ) && '' !== $override ? $override : $translated;
}

add_filter( 'seatreg_custom_field_label', 'seatreg_e2e_filter_custom_field_text', 10, 2 );
add_filter( 'seatreg_custom_field_option', 'seatreg_e2e_filter_custom_field_text', 10, 2 );

/* For asking what someone without the plugin's capabilities can reach. The role is
   whatever the caller names, so nothing here decides what that proves. */
add_action(
	'wp_ajax_seatreg_e2e_create_user',
	function () {
		seatreg_e2e_fixtures_guard();

		$username = isset( $_GET['username'] ) ? sanitize_user( wp_unslash( $_GET['username'] ) ) : '';
		$password = isset( $_GET['password'] ) ? wp_unslash( $_GET['password'] ) : '';
		$role     = isset( $_GET['role'] ) ? sanitize_key( wp_unslash( $_GET['role'] ) ) : 'subscriber';

		if ( '' === $username || '' === $password ) {
			wp_send_json_error( 'username and password are required', 400 );
		}

		$id = wp_insert_user(
			array(
				'user_login' => $username,
				'user_pass'  => $password,
				'user_email' => $username . '@example.com',
				'role'       => $role,
			)
		);

		if ( is_wp_error( $id ) ) {
			wp_send_json_error( $id->get_error_message(), 500 );
		}

		wp_send_json(
			array(
				'id'       => $id,
				'username' => $username,
			)
		);
	}
);

/* Stands in for time passing: the shortest pending expiry the settings take is a
   minute, so the booking is moved back rather than the clock forward. */
add_action(
	'wp_ajax_seatreg_e2e_age_booking',
	function () {
		global $wpdb, $seatreg_db_table_names;

		seatreg_e2e_fixtures_guard();

		$booking_id = isset( $_GET['booking_id'] ) ? sanitize_text_field( wp_unslash( $_GET['booking_id'] ) ) : '';
		$minutes    = isset( $_GET['minutes'] ) ? absint( $_GET['minutes'] ) : 0;

		if ( '' === $booking_id || 0 === $minutes ) {
			wp_send_json_error( 'booking_id and minutes are required', 400 );
		}

		$aged = $wpdb->query(
			$wpdb->prepare(
				"UPDATE {$seatreg_db_table_names->table_seatreg_bookings} SET booking_date = booking_date - %d WHERE booking_id = %s",
				$minutes * MINUTE_IN_SECONDS,
				$booking_id
			)
		);

		if ( false === $aged ) {
			wp_send_json_error( $wpdb->last_error, 500 );
		}

		if ( 0 === $aged ) {
			wp_send_json_error( 'no such booking', 404 );
		}

		wp_send_json( array( 'booking_id' => $booking_id ) );
	}
);

/* Runs the expiry job now, since WP-Cron only runs on a visit and cannot be waited
   on. Whether the job is scheduled at all is handed back for the test to judge. */
add_action(
	'wp_ajax_seatreg_e2e_run_pending_booking_expiration',
	function () {
		seatreg_e2e_fixtures_guard();

		$scheduled = (bool) wp_next_scheduled( 'seatreg_pending_booking_expiration' );

		do_action( 'seatreg_pending_booking_expiration' );

		wp_send_json( array( 'scheduled' => $scheduled ) );
	}
);
