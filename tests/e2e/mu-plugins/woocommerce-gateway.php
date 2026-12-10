<?php
/**
 * Plugin Name: SeatReg E2E payment method
 * Description: A WooCommerce payment method that is paid the moment it is chosen, standing in
 *              for PayPal or Stripe, which the suite cannot reach. Mapped into the wp-env site
 *              by .wp-env.json, does nothing without WooCommerce, and is never shipped.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'plugins_loaded',
	function () {
		if ( ! class_exists( 'WC_Payment_Gateway' ) ) {
			return;
		}

		class Seatreg_E2E_Payment_Gateway extends WC_Payment_Gateway {
			public function __construct() {
				$this->id           = 'seatreg_e2e';
				$this->method_title = 'SeatReg E2E';
				$this->title        = 'Instant test payment';
				$this->enabled      = 'yes';
			}

			public function process_payment( $order_id ) {
				$order = wc_get_order( $order_id );
				$order->payment_complete( 'seatreg-e2e-' . $order_id );

				return array(
					'result'   => 'success',
					'redirect' => $this->get_return_url( $order ),
				);
			}
		}

		add_filter(
			'woocommerce_payment_gateways',
			function ( $gateways ) {
				$gateways[] = 'Seatreg_E2E_Payment_Gateway';

				return $gateways;
			}
		);
	}
);
