const { expect } = require('@playwright/test');
const { TIMEOUTS } = require('../../utils/timeouts');

/** The ids WooCommerce gives the payment methods tests/e2e/woocommerce/setup.php turns on. */
const PAYMENT_METHODS = {
	instant: 'seatreg_e2e',
	bankTransfer: 'bacs',
	cashOnDelivery: 'cod',
};

/** As the order status select posts them. */
const ORDER_STATUSES = {
	completed: 'wc-completed',
	cancelled: 'wc-cancelled',
	refunded: 'wc-refunded',
};

/**
 * Page object for the WooCommerce screens a SeatReg booking passes through: the
 * pay for order page the booker is sent to, and the orders list and order screen
 * in wp-admin.
 *
 * Where the orders live depends on the store's order storage, so no address is
 * built here: the list is reached from the admin menu and an order from a link.
 */
class WooCommercePage {
	constructor(page) {
		this.page = page;
	}

	/* Pay for order page */

	paymentMethod(id) {
		return this.page.locator(`#payment_method_${id}`);
	}

	get placeOrderButton() {
		return this.page.locator('#place_order');
	}

	/* Block themes get WooCommerce's block notice, classic themes the older list. A
	   logged-in user paying a guest order gets a warning in the same style. */
	get payRefusedNotice() {
		return this.page
			.locator('.woocommerce-error, .wc-block-components-notice-banner.is-error')
			.filter({ hasText: 'cannot be paid for' });
	}

	/** @return {number} The order the page is for, read from /order-pay/<id>/ */
	orderId() {
		return Number(new URL(this.page.url()).pathname.match(/order-pay\/(\d+)/)[1]);
	}

	/** Pay with one of PAYMENT_METHODS and follow WooCommerce back to wherever it sends the booker. */
	async pay(method) {
		await this.paymentMethod(method).check();
		await this.placeOrderButton.click();
		await this.page.waitForURL(/seatreg=booking-status/, { timeout: TIMEOUTS.NAVIGATION });
	}

	/* Orders list */

	async openOrdersList() {
		await this.page.goto('/wp-admin/');

		const ordersLink = this.page
			.locator('#adminmenu a[href*="page=wc-orders"], #adminmenu a[href*="post_type=shop_order"]')
			.first();

		// The menu's links are relative to wp-admin
		await this.page.goto(new URL(await ordersLink.getAttribute('href'), this.page.url()).href);
	}

	/* The list table's rows are order-<id> with WooCommerce's order tables and
	   post-<id> with orders kept as posts. */
	orderRow(orderId) {
		return this.page.locator(`tr#order-${orderId}, tr#post-${orderId}`);
	}

	bookingColumn(orderId) {
		return this.orderRow(orderId).locator('td.column-seatreg_booking');
	}

	async openOrderFromList(orderId) {
		await this.orderRow(orderId).locator('a.order-view').click();
		await expect(this.orderStatusSelect).toBeAttached({ timeout: TIMEOUTS.NAVIGATION });
	}

	/* Order screen */

	get orderStatusSelect() {
		return this.page.locator('#order_status');
	}

	get bookingIdField() {
		return this.page.locator('#seatreg-booking-id');
	}

	get bookingManagerLink() {
		return this.page.locator('#order_data a[href*="page=seatreg-management"]');
	}

	get bookingStatusLink() {
		return this.page.locator('#order_data a[href*="seatreg=booking-status"]');
	}

	async openOrder(url) {
		await this.page.goto(url);
		await expect(this.orderStatusSelect).toBeAttached({ timeout: TIMEOUTS.NAVIGATION });
	}

	/** The select is hidden behind select2, so its value is set directly before the order is saved. */
	async changeOrderStatus(status) {
		await this.orderStatusSelect.evaluate((select, value) => {
			select.value = value;
			select.dispatchEvent(new Event('change', { bubbles: true }));
		}, status);

		const saved = this.page.waitForEvent('load', { timeout: TIMEOUTS.NAVIGATION });

		await this.page.locator('button.save_order').click();
		await saved;

		await expect(this.orderStatusSelect).toHaveValue(status);
	}
}

module.exports = { WooCommercePage, PAYMENT_METHODS, ORDER_STATUSES };
