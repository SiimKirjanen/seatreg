<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'woocommerce_payment_complete', 'seatreg_woocommerce_order_paid' );
add_action( 'woocommerce_order_status_completed', 'seatreg_woocommerce_order_paid' );
function seatreg_woocommerce_order_paid( $orderId ) {
	SeatregWooCommerceService::handleOrderPaid( $orderId );
}

add_action( 'woocommerce_order_status_on-hold', 'seatreg_woocommerce_order_awaiting_payment' );
add_action( 'woocommerce_order_status_processing', 'seatreg_woocommerce_order_awaiting_payment' );
function seatreg_woocommerce_order_awaiting_payment( $orderId ) {
	SeatregWooCommerceService::handleOrderAwaitingPayment( $orderId );
}

add_action( 'woocommerce_order_status_failed', 'seatreg_woocommerce_order_failed' );
add_action( 'woocommerce_order_status_cancelled', 'seatreg_woocommerce_order_failed' );
function seatreg_woocommerce_order_failed( $orderId ) {
	SeatregWooCommerceService::handleOrderFailed( $orderId );
}

add_action( 'woocommerce_trash_order', 'seatreg_woocommerce_order_removed' );
add_action( 'woocommerce_before_delete_order', 'seatreg_woocommerce_order_removed' );
function seatreg_woocommerce_order_removed( $orderId ) {
	SeatregWooCommerceService::handleOrderRemoved( $orderId );
}

//Stores that keep orders as posts trash and delete them from the order list without the WooCommerce hooks above
add_action( 'trashed_post', 'seatreg_woocommerce_order_post_removed' );
add_action( 'before_delete_post', 'seatreg_woocommerce_order_post_removed' );
function seatreg_woocommerce_order_post_removed( $postId ) {
	if ( SeatregWooCommerceService::isActive() && get_post_type( $postId ) === 'shop_order' ) {
		SeatregWooCommerceService::handleOrderRemoved( $postId );
	}
}

add_action( 'woocommerce_order_status_refunded', 'seatreg_woocommerce_order_refunded' );
function seatreg_woocommerce_order_refunded( $orderId ) {
	SeatregWooCommerceService::handleOrderRefunded( $orderId );
}

add_filter( 'woocommerce_order_needs_payment', 'seatreg_woocommerce_order_needs_payment', 10, 2 );
function seatreg_woocommerce_order_needs_payment( $needsPayment, $order ) {
	return SeatregWooCommerceService::orderNeedsPayment( $needsPayment, $order );
}

add_filter( 'woocommerce_get_return_url', 'seatreg_woocommerce_return_url', 10, 2 );
function seatreg_woocommerce_return_url( $returnUrl, $order ) {
	$bookingId = SeatregWooCommerceService::getBookingIdFromOrder( $order );

	return $bookingId ? seatreg_get_registration_status_url( $order->get_meta( SEATREG_WOOCOMMERCE_ORDER_REGISTRATION_META ), $bookingId ) : $returnUrl;
}

add_filter( 'manage_woocommerce_page_wc-orders_columns', 'seatreg_woocommerce_orders_list_columns' );
add_filter( 'manage_edit-shop_order_columns', 'seatreg_woocommerce_orders_list_columns' );
function seatreg_woocommerce_orders_list_columns( $columns ) {
	return SeatregWooCommerceService::addOrdersListBookingColumn( $columns );
}

add_action( 'manage_woocommerce_page_wc-orders_custom_column', 'seatreg_woocommerce_orders_list_column', 10, 2 );
add_action( 'manage_shop_order_posts_custom_column', 'seatreg_woocommerce_orders_list_column', 10, 2 );
function seatreg_woocommerce_orders_list_column( $column, $orderOrPostId ) {
	if ( $column === SEATREG_WOOCOMMERCE_ORDERS_LIST_COLUMN ) {
		SeatregWooCommerceService::renderOrdersListBookingColumn( wc_get_order( $orderOrPostId ) );
	}
}

add_action( 'woocommerce_admin_order_data_after_order_details', 'seatreg_woocommerce_order_details_booking' );
function seatreg_woocommerce_order_details_booking( $order ) {
	SeatregWooCommerceService::renderOrderDetailsBooking( $order );
}

add_action( 'woocommerce_after_order_fee_item_name', 'seatreg_woocommerce_order_fee_booking_id', 10, 2 );
function seatreg_woocommerce_order_fee_booking_id( $itemId, $item ) {
	SeatregWooCommerceService::renderFeeItemBookingId( $item );
}

add_action( 'before_woocommerce_init', 'seatreg_woocommerce_declare_compatibility' );
function seatreg_woocommerce_declare_compatibility() {
	if ( ! class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		return;
	}

	$pluginFile = SEATREG_PLUGIN_FOLDER_DIR . 'seatreg.php';

	\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', $pluginFile, true );
	\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', $pluginFile, true );
}
