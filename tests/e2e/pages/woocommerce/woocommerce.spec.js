const { test, expect } = require('@playwright/test');
const { WooCommercePage, PAYMENT_METHODS, ORDER_STATUSES } = require('./woocommerce-page');
const { BookingStatusPage } = require('../booking-status/booking-status-page');
const { BookingManagerPage } = require('../booking-manager/booking-manager-page');
const { SettingsPage } = require('../settings/settings-page');
const { uniqueRegistrationName } = require('../../utils/registrations');
const { wooCommerceStore } = require('../../utils/fixtures');
const { visitorContext } = require('../../utils/auth');

const NO_WOOCOMMERCE = 'WooCommerce is not active on this site';

const SEAT_PRICE = 25;
const BUTTON_TEXT = 'Pay by card or bank transfer';
const BUTTON_COLORS = {
	background: { value: '#0a7f4f', computed: 'rgb(10, 127, 79)' },
	text: { value: '#fff8e1', computed: 'rgb(255, 248, 225)' },
};

const PAID = 'Your payment is completed';
const REFUNDED = 'Your payment has been refunded';
const AWAITING_PAYMENT = 'Waiting for your payment';
const PAYMENT_CANCELLED = 'Your previous payment was cancelled';
const APPROVED = /Booking status\s*: Approved/;
const PENDING = /Booking status\s*: Pending/;

/* A booking paid for through WooCommerce, from the booker being sent to the pay
   for order page to the admin finishing the order in wp-admin.

   Every test starts from a booking with something to pay, open on its status page.
   The payment methods are WooCommerce's offline ones and the instant one from
   tests/e2e/mu-plugins/woocommerce-gateway.php, so nothing leaves the site. */

test.describe('WooCommerce payments', { tag: '@woocommerce' }, () => {
	let settings;
	let bookingStatus;
	let code;
	let registrationName;
	let booking;

	test.beforeEach(async ({ page }) => {
		const store = await wooCommerceStore(page);

		test.skip(!store.active, NO_WOOCOMMERCE);

		// Building a paid booking and walking WooCommerce's own pages does not fit the default budget
		test.slow();

		settings = new SettingsPage(page);
		bookingStatus = new BookingStatusPage(page);

		registrationName = uniqueRegistrationName('WooCommerce');
		code = await settings.openForNewRegistrationWithSeats(registrationName, 1);

		/* WooCommerce charges in the store's currency, and the plugin hides the
		   button until the registration asks for the same one. */
		await settings.set('currencyCode', store.currency);
		await settings.set('wooCommerceEnabled', true);
		await settings.set('wooCommerceApprovesBooking', true);
		await settings.set('wooCommerceButtonText', BUTTON_TEXT);
		await settings.set('customizeWooCommerceButtonColors', true);
		await settings.set('wooCommerceButtonColor', BUTTON_COLORS.background.value);
		await settings.set('wooCommerceButtonTextColor', BUTTON_COLORS.text.value);
		await settings.allowBookings();

		await settings.priceSeats(code, SEAT_PRICE, 1);

		booking = await settings.makeBooking(code);

		await bookingStatus.goto(code, booking.id);
	});

	test('takes the payment and approves the booking', async () => {
		await expect(bookingStatus.wooCommerceButton).toHaveText(BUTTON_TEXT);
		await expect(bookingStatus.wooCommerceButton).toHaveCSS('background-color', BUTTON_COLORS.background.computed);
		await expect(bookingStatus.wooCommerceButton).toHaveCSS('color', BUTTON_COLORS.text.computed);

		const checkout = await bookingStatus.openWooCommerceCheckout();

		await expect(checkout).toHaveURL(/\/order-pay\/\d+\/\?pay_for_order=true&key=wc_order_/);

		await new WooCommercePage(checkout).pay(PAYMENT_METHODS.instant);

		// WooCommerce hands the booker back to the booking's own status page
		const returned = new BookingStatusPage(checkout);

		await expect(returned.content).toContainText(booking.id);
		await expect(returned.content).toContainText(PAID);
		await expect(returned.content).toContainText(APPROVED);
		await expect(returned.paymentForms).toHaveCount(0);

		await checkout.close();
	});

	/* The booking was made by the logged-in admin, but the registration does not
	   require a login, so the order is left to whoever has the status page link. */
	test('lets a visitor who is not logged in pay for the booking', async ({ browser }) => {
		const context = await visitorContext(browser);
		const visitorStatus = new BookingStatusPage(await context.newPage());

		await visitorStatus.goto(code, booking.id);

		const checkout = await visitorStatus.openWooCommerceCheckout();

		await new WooCommercePage(checkout).pay(PAYMENT_METHODS.instant);

		await expect(new BookingStatusPage(checkout).content).toContainText(PAID);

		await context.close();
	});

	test('waits for a bank transfer until the admin completes the order', async ({ page }) => {
		const checkout = await bookingStatus.openWooCommerceCheckout();

		await new WooCommercePage(checkout).pay(PAYMENT_METHODS.bankTransfer);

		const returned = new BookingStatusPage(checkout);

		await expect(returned.content).toContainText(AWAITING_PAYMENT);
		await expect(returned.content).toContainText(PENDING);
		await expect(returned.paymentForms).toHaveCount(0);

		await checkout.close();

		const manager = new BookingManagerPage(page);

		await manager.openForRegistration(code);
		await manager.openMoreInfo('pending', booking.id);

		await expect(manager.paymentStatus('pending', booking.id)).toHaveText('Awaiting payment');

		// The admin goes from the booking to its order, which says which booking it is for
		const woo = new WooCommercePage(page);

		await woo.openOrder(await manager.wooCommerceOrderLink('pending', booking.id).getAttribute('href'));

		await expect(woo.bookingIdField).toHaveValue(booking.id);
		await expect(woo.bookingManagerLink).toHaveAttribute('href', new RegExp(`tab=${code}&s=${booking.id}`));
		await expect(woo.bookingStatusLink).toHaveAttribute(
			'href',
			new RegExp(`registration=${code}&id=${booking.id}`)
		);

		// The money arrived
		await woo.changeOrderStatus(ORDER_STATUSES.completed);

		await bookingStatus.goto(code, booking.id);

		await expect(bookingStatus.content).toContainText(PAID);
		await expect(bookingStatus.content).toContainText(APPROVED);
	});

	test('lets the booker pay again once the admin cancels the order', async ({ page }) => {
		const checkout = await bookingStatus.openWooCommerceCheckout();
		const wooCheckout = new WooCommercePage(checkout);
		const orderId = wooCheckout.orderId();

		await wooCheckout.pay(PAYMENT_METHODS.cashOnDelivery);

		await expect(new BookingStatusPage(checkout).content).toContainText(AWAITING_PAYMENT);

		await checkout.close();

		// The admin finds the order in the orders list by the booking it is for
		const woo = new WooCommercePage(page);

		await woo.openOrdersList();

		await expect(woo.bookingColumn(orderId)).toContainText(registrationName);
		await expect(woo.bookingColumn(orderId).locator('a')).toHaveAttribute(
			'href',
			new RegExp(`tab=${code}&s=${booking.id}`)
		);

		await woo.openOrderFromList(orderId);
		await woo.changeOrderStatus(ORDER_STATUSES.cancelled);

		await bookingStatus.goto(code, booking.id);

		await expect(bookingStatus.content).toContainText(PAYMENT_CANCELLED);
		await expect(bookingStatus.paymentForm('woocommerce-order')).toBeVisible();

		const manager = new BookingManagerPage(page);

		await manager.openForRegistration(code);
		await manager.openMoreInfo('pending', booking.id);

		await expect(manager.paymentStatus('pending', booking.id)).toHaveText('Cancelled');
	});

	test('leaves the booking alone once the admin turns WooCommerce payments off', async ({ page }) => {
		const checkout = await bookingStatus.openWooCommerceCheckout();
		const payUrl = checkout.url();
		const orderId = new WooCommercePage(checkout).orderId();

		await checkout.close();

		await settings.open(code);
		await settings.set('wooCommerceEnabled', false);
		await settings.save();

		// The booker comes back to the order they left unpaid
		const woo = new WooCommercePage(page);

		await page.goto(payUrl);

		await expect(woo.payRefusedNotice).toBeVisible();
		await expect(woo.placeOrderButton).toHaveCount(0);

		await woo.openOrdersList();
		await woo.openOrderFromList(orderId);
		await woo.changeOrderStatus(ORDER_STATUSES.completed);

		await bookingStatus.goto(code, booking.id);

		await expect(bookingStatus.content).toContainText(PENDING);
		await expect(bookingStatus.content).not.toContainText(PAID);
	});

	test('keeps the booking and marks its payment refunded when the admin refunds the order', async ({ page }) => {
		const checkout = await bookingStatus.openWooCommerceCheckout();
		const wooCheckout = new WooCommercePage(checkout);
		const orderId = wooCheckout.orderId();

		await wooCheckout.pay(PAYMENT_METHODS.instant);

		await expect(new BookingStatusPage(checkout).content).toContainText(PAID);

		await checkout.close();

		const woo = new WooCommercePage(page);

		await woo.openOrdersList();
		await woo.openOrderFromList(orderId);
		await woo.changeOrderStatus(ORDER_STATUSES.refunded);

		/* Nothing is deleted or freed because of the order: whether a refunded booking
		   goes is the admin's call, or the pending booking expiry's. */
		await bookingStatus.goto(code, booking.id);

		await expect(bookingStatus.content).toContainText(booking.id);
		await expect(bookingStatus.content).toContainText(REFUNDED);
		await expect(bookingStatus.content).toContainText(APPROVED);

		const manager = new BookingManagerPage(page);

		await manager.openForRegistration(code);
		await manager.openStatusTab('approved');
		await manager.openMoreInfo('approved', booking.id);

		await expect(manager.paymentStatus('approved', booking.id)).toHaveText('Refunded');
	});
});
