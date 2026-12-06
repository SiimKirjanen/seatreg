const { test, expect } = require('@playwright/test');
const { BookingStatusPage } = require('./booking-status-page');
const { SettingsPage, PAID_BOOKING_PAYMENT, BOOKER } = require('../settings/settings-page');
const { uniqueRegistrationName } = require('../../utils/registrations');
const {
	shouldSkipWithoutMail,
	NO_MAIL_CAPTURE,
	mailSentTo,
	waitForMail,
} = require('../../utils/mail');
const { wooCommerceStore } = require('../../utils/fixtures');

const NO_WOOCOMMERCE = 'WooCommerce is not active on this site';

const SEAT_COUNT = 2;

const CUSTOM_FIELD = { label: 'Meal', type: 'text' };
const MEAL = 'Vegetarian';

const SEAT_PRICE = 25;

/* SEATREG_RECEIPT_RESEND_LIMIT: how often a booker may ask for the receipt again in an hour. */
const RECEIPT_RESENDS = 3;
const RESEND_LIMIT_REACHED = 'sent again too many times';

const PAYPAL = {
	businessEmail: 'payments@example.com',
	buttonId: 'ABCD1234EFGH',
};

/* The page the booker is handed after booking. Its address is the whole credential
   - there is no lookup form - so every test here makes a booking first.

   How the page is dressed, and what it says when there is no such booking, belong
   to the settings that decide them and are covered from settings-pages.spec.js. */

test.describe('Booking status page', () => {
	let settings;
	let bookingStatus;
	let code;

	test.beforeEach(async ({ page }) => {
		settings = new SettingsPage(page);
		bookingStatus = new BookingStatusPage(page);

		code = await settings.openForNewRegistrationWithSeats(
			uniqueRegistrationName('Booking status'),
			SEAT_COUNT
		);
	});

	test('shows the booking it was made for', async () => {
		await settings.addCustomField(CUSTOM_FIELD);
		await settings.set('maxSeats', String(SEAT_COUNT));
		await settings.allowBookings();

		const booking = await settings.makeBooking(code, {
			seats: SEAT_COUNT,
			customFields: { [CUSTOM_FIELD.label]: MEAL },
		});

		await bookingStatus.goto(code, booking.id);

		await expect(bookingStatus.content).toContainText(booking.id);

		for (let number = 1; number <= SEAT_COUNT; number += 1) {
			await expect(bookingStatus.bookingTable).toContainText(String(number));
		}

		await expect(bookingStatus.bookingTable).toContainText(BOOKER.firstName);
		await expect(bookingStatus.bookingTable).toContainText(BOOKER.lastName);
		await expect(bookingStatus.bookingTable).toContainText(MEAL);
	});

	test('offers the ways the registration takes payment', async () => {
		await settings.allowPaidBookings();

		await settings.open(code);
		await settings.set('paypalLegacyEnabled', true);
		await settings.set('paypalBusinessEmail', PAYPAL.businessEmail);
		await settings.set('paypalButtonId', PAYPAL.buttonId);
		await settings.save();

		await settings.priceSeats(code, SEAT_PRICE, SEAT_COUNT);

		const booking = await settings.makeBooking(code);

		await bookingStatus.goto(code, booking.id);

		// The forms are only ever read: submitting one would send the run to PayPal
		await expect(bookingStatus.paymentTable).toContainText(String(SEAT_PRICE));

		await expect(bookingStatus.paymentForm('_xclick')).toHaveAttribute(
			'action',
			/paypal\.com/
		);

		const customPayment = bookingStatus.customPaymentButton(PAID_BOOKING_PAYMENT.title);

		await expect(customPayment).toBeVisible();
		await expect(
			bookingStatus.customPaymentDescription(PAID_BOOKING_PAYMENT.description)
		).toBeHidden();

		await customPayment.click();

		await expect(
			bookingStatus.customPaymentDescription(PAID_BOOKING_PAYMENT.description)
		).toBeVisible();
	});

	test('sends the booker to WooCommerce to pay for the booking', { tag: '@woocommerce' }, async ({ page }) => {
		const store = await wooCommerceStore(page);

		test.skip(!store.active, NO_WOOCOMMERCE);

		// Building the booking and waiting on WooCommerce's own page does not fit the default budget
		test.slow();

		/* WooCommerce charges in the store's currency, and the plugin hides the
		   button until the registration asks for the same one. */
		await settings.set('currencyCode', store.currency);
		await settings.set('wooCommerceEnabled', true);
		await settings.allowBookings();

		await settings.priceSeats(code, SEAT_PRICE, SEAT_COUNT);

		const booking = await settings.makeBooking(code);

		await bookingStatus.goto(code, booking.id);

		/* An order of WooCommerce's own, handed to the booker by its pay address -
		   what that page then charges is WooCommerce's business, not the plugin's. */
		const checkout = await bookingStatus.openWooCommerceCheckout();

		await expect(checkout).toHaveURL(/\/order-pay\/\d+\/\?pay_for_order=true&key=wc_order_/);

		await checkout.close();
	});

	test('still takes payment after the payment return page was opened without paying', async () => {
		await settings.allowPaidBookings();
		await settings.priceSeats(code, SEAT_PRICE, 1);

		const booking = await settings.makeBooking(code);

		/* Marking the booking's payment as processing would also have kept it from
		   ever expiring, so only a payment the provider confirmed may do that. */
		await bookingStatus.gotoPaymentReturn(booking.id);
		await bookingStatus.goto(code, booking.id);

		await expect(bookingStatus.customPaymentButton(PAID_BOOKING_PAYMENT.title)).toBeVisible();
	});

	test('sends the booking receipt again, but only a few times', async ({ page }) => {
		// The only one here that needs a receipt to have gone out at all
		test.skip(await shouldSkipWithoutMail(page), NO_MAIL_CAPTURE);

		await settings.allowBookings({ approved: true });
		await settings.set('approvedBookingEmail', true);
		await settings.save();

		const booking = await settings.makeBooking(code);

		// The receipt the booking sent, which is what puts the button on the page
		await waitForMail(page, booking.email);

		await bookingStatus.goto(code, booking.id);

		for (let resend = 0; resend < RECEIPT_RESENDS; resend += 1) {
			await bookingStatus.resendReceipt();
		}

		await expect(bookingStatus.successToast.first()).toBeVisible();
		await expect(bookingStatus.errorToast).toHaveCount(0);

		await bookingStatus.resendReceipt();

		await expect(bookingStatus.errorToast).toContainText(RESEND_LIMIT_REACHED);

		const received = await mailSentTo(page, booking.email);

		expect(received).toHaveLength(1 + RECEIPT_RESENDS);
	});

	test('offers the booking as a PDF only while the settings allow one', async () => {
		await settings.allowBookings({ approved: true });

		const booking = await settings.makeBooking(code);

		await bookingStatus.goto(code, booking.id);

		/* Asserted but never followed: generating a PDF caches the absolute font
		   path under php/libs/tfpdf/, which the container and the host share, so
		   each would break PDF generation for the other. */
		await expect(bookingStatus.pdfLink).toHaveAttribute('href', new RegExp(`id=${booking.id}`));

		// Approved is the status the plugin offers a PDF for out of the box
		await settings.open(code);
		await settings.set('showApprovedBookingPdf', false);
		await settings.save();

		await bookingStatus.goto(code, booking.id);

		await expect(bookingStatus.pdfLink).toHaveCount(0);
	});
});
