<?php
/**
 * Puts the wp-env site's WooCommerce store into the state the @woocommerce specs expect.
 * Run by `npm run wp-env:woocommerce` once WooCommerce is installed. Never shipped.
 *
 * The currency is left as it is: the specs read it and give their registration the same one.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

update_option( 'woocommerce_onboarding_profile', array( 'skipped' => true ) );
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'woocommerce_allow_tracking', 'no' );
update_option( 'woocommerce_show_marketplace_suggestions', 'no' );
update_option( 'woocommerce_analytics_enabled', 'no' );

// A SeatReg order holds no products, so cash on delivery has to be allowed for an order with nothing to ship
$offline_gateways = array(
	'bacs'   => array(),
	'cheque' => array(),
	'cod'    => array( 'enable_for_virtual' => 'yes' ),
);

foreach ( $offline_gateways as $gateway => $extra_settings ) {
	$settings = get_option( "woocommerce_{$gateway}_settings", array() );
	update_option( "woocommerce_{$gateway}_settings", array_merge( is_array( $settings ) ? $settings : array(), array( 'enabled' => 'yes' ), $extra_settings ) );
}

WP_CLI::success( 'WooCommerce is set up for the SeatReg e2e tests.' );
