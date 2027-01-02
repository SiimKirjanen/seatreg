=== SeatReg ===
Donate link: https://www.paypal.com/donate?hosted_button_id=9QSGHYKHL6NMU&source=url
Tags: seating chart, seating plan, seat reservation, seat booking, event booking
Requires at least: 5.3
Requires PHP: 7.2.28
Tested up to: 7.1
Stable tag: 1.81.3
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
 
Create and manage online bookings for seats, booths, desks and other spots. Design a seating chart and let visitors pick their spot.

== Description ==

SeatReg lets visitors choose and book their exact seat on an interactive seating chart. You design the seating plan, add it to your site with a block, a shortcode or a direct link, and manage the bookings that come in.

It suits any situation where people reserve a specific seat or spot:

* Theaters, cinemas and concerts
* Conferences and other events
* Classes and workshops
* Coworking spaces

Not booking seats? You can rename "seat" and "room" to words that fit, such as booth, stall or bed.

**How it works**

1. Create a registration and design your seating plan.
2. Place the SeatReg block or shortcode on a page, or share the direct link.
3. Visitors open the map, select their seats, and fill in the booking form.
4. Manage the bookings that come in.

**Design your seating plan**

* Seats: add, move, resize, rotate and number them.
* Rooms: split a larger plan into several rooms, such as a main hall and a balcony.
* Prices: give a seat one price, or several to choose from, such as adult and child.
* Look: use your own colors, a background image, and a legend that explains what the colors mean.
* Hover text: show extra information about a seat.
* Locked seats: close a seat for booking, or protect it with a password.
* Reuse: start a new registration from a plan you have already made.

**Accept bookings**

* Responsive seat map: visitors can zoom and move the map on a computer or a phone.
* Custom fields: ask for the extra information you need.
* Calendar mode: use the same seating plan again for each date.
* Limits: set start and end dates, booking limits, a password or a login requirement.

**Accept payments**

* PayPal and Stripe payments are built in.
* WooCommerce: use the payment methods your store already offers.
* Custom payments: describe your own payment option, such as a bank transfer.
* Coupons: create codes that give a discount.

**Manage bookings**

* Booking manager: search, add, edit, approve and remove bookings.
* Overview: see the number of open, approved and pending bookings.
* Emails: customize the emails sent to bookers, and include a QR code or a booking PDF.
* Export: save bookings as PDF, XLSX, TEXT or CSV.
* Companion app: a web app for viewing bookings, scanning QR codes and receiving notifications.

== Installation ==
 
1. Install SeatReg either via the WordPress.org plugin directory, or by uploading the files to your server.
2. Activate the plugin through the ‘Plugins’ menu in WordPress.
3. Open SeatReg in the admin menu and create your first registration.
4. Click "Layout" on the registration, design your seating plan and save it.
5. Place the SeatReg block or the registration's shortcode on a page, or share its direct link.

== Frequently Asked Questions ==

= How can I translate SeatReg? =

You can add or improve a translation for your language on [translate.wordpress.org](https://translate.wordpress.org/projects/wp-plugins/seatreg/). Approved translations are available to everyone who uses SeatReg.

If your site has one language, you can use Loco Translate.

If your site has several languages, you can use Polylang. Your registration is then shown in the language of the page you added it to. You can also translate the texts you enter yourself, such as custom field labels.

== Screenshots ==

1. Registration view
2. Registration view on a phone
3. Map builder
4. Booking form with custom fields
5. Booking manager
6. Overview
7. Legends and background image
8. Approved booking email with QR code
9. Companion app
10. Companion app QR code scanning

== Changelog ==

= 1.82.0 =
* You can now add a registration to a page with the SeatReg block. Needs WordPress 6.3 or newer.
* Fixed the shortcode not opening on the chosen room when its name contains special characters.
* The "Powered by SeatReg" link on the registration page is now off by default and can be turned on in the settings.
* Fixed quotes not working correctly in settings, custom styles and booking names.

= 1.81.3 =
* Improved compatibility with the Live Preview.
* The Live Preview now opens with a sample registration and bookings.
* Fixed custom boxes with a legend or hover text being offered for booking.
* Fixed several booking import problems, such as the same seat being booked twice and bookings with several seats being split up.
* Fixed the public API still returning the bookings of a deleted registration.
* Fixed booking PDFs and receipts still being available after the registration was deleted.
* The public API no longer returns seat passwords and other internal booking data.

= 1.81.2 =
* Security improvements.
* Fixed opening booking PDFs in some setups.
* Fixed the booking PDF not being attached to emails sent through some email plugins.
* Fixed the map builder not loading properly in some languages.
* The map builder area can now be resized from its bottom-right corner.

= 1.81.1 =
* Fixed spelling and grammar mistakes in the plugin texts.
* Added a translation template file.

= 1.81.0 =
* Bookings can now be paid for with WooCommerce, using the payment methods your store already offers.
* Fixed the message shown after applying a coupon.
* A deleted registration and its bookings are no longer available to bookers.

= 1.80.1 =
* Security fixes and improvements.

= 1.80.0 =
* In languages that need it, you can now choose the grammatical gender of the words you use for a seat and a room, so the sentences around them match.
* Fixed seats opening while moving the map on a phone, and pinch zoom not working on the map.
* The layout builder can now number seats from right to left, turn a group of seats or each seat at an angle, and change the spacing between them.

= 1.79.0 =
* In the layout builder you can now choose the colors of pending, approved, selected and locked seats.
* The registration settings tabs have been reorganized: all custom CSS is on the Pages tab and custom fields are on the Booking flow & display tab.
* Locked seats are no longer counted as open seats on the registration page.
* Fixed the Add booking button in the booking manager doing nothing for a registration without seats.

= 1.78.4 =
* Fixed security issues with booking QR codes and on the registration page.
* The booking manager, settings and overview now list registrations newest first, the same as the home page.

= 1.78.3 =
* Fixed security issues and small bugs in bookings and on the registration page.
* Fixed a payment showing as processing before the payment provider had confirmed it.

= 1.78.2 =
* Fixed a security issue in sorting bookings in the booking manager.

= 1.78.1 =
* Fixed the layout editor still showing the previous registration's layout when you open a registration that has no layout yet.

= 1.78.0 =
* Custom field labels and their dropdown options can now be translated with Polylang.
* You can now export a layout to a file from the layout editor.
* A registration without a layout can now start from another registration's layout or from an exported layout file.

= 1.77.0 =
* The Overview page has been redesigned.
* You can now rename "room" to any word that fits your registration, such as stall or hall.
* You can now rename "seat" to any word that fits your registration, such as booth or bed.
* The words you use for a room and a seat can now be translated with Polylang.
* A registration embedded with the shortcode now opens in the language of the page it sits on.

= 1.76.0 =
* The Home page now shows your registrations as cards, each with its status, dates, and booking counts.
* Fixed setting up Stripe payments on sites that were updated from an earlier version.

= 1.75.0 =
* Your Stripe API key and webhook secret are now stored encrypted.
* Added a Stripe setup check in the payment settings.

= 1.74.1 =
* SeatReg now asks caching plugins not to store the registration view and its other pages.

= 1.74.0 =
* The shortcode now takes an optional room attribute that sets which room the registration opens on.
* The booking status, booking confirm and payment return pages now have a design instead of plain text.
* New "Pages" settings tab for setting the colors and logo of those pages. Settings that were already about these pages moved there.
* You can now add your own text to the page the booker returns to after paying.

= 1.73.0 =
* Added a new PayPal payment integration that uses the PayPal API and webhooks. It is configured with a client id and secret from the PayPal developer dashboard.
* The old PayPal payment integration still works, but PayPal now considers it legacy, so it is marked as legacy in the settings. Moving to the new one is recommended.
* The booking approval date is now recorded when a completed payment approves the booking.

= 1.72.1 =
* Booking and payment tables in emails now list each field on its own row, preventing wide tables from cutting off email content on the right.
* The Home page now shows a notice when a new plugin version is available.

= 1.72.0 =
* Emails sent to bookers now have a cleaner design.
* Added the option to customize email colors (background, heading, and text) per registration.
* Added the option to show logo at the top of emails, with a selectable alignment, per registration.
* Seat labels are now shown in the cart, checkout, booking emails, the booking status page, and the PDF, XLSX and TXT exports.
* Added the [booking-pdf-attachment] keyword for the approved booking receipt email template, which attaches the booking PDF to the email.
* The booking manager "Pending", "Approved" and "Deleted" tabs now show how many bookings each one contains.

= 1.71.0 =
* Removed bookings are now kept in a new "Deleted" tab in the booking manager instead of being erased right away.
* Added the option to permanently delete bookings from the "Deleted" tab when you no longer need them.

= 1.70.0 =
* Reorganized the registration settings into tabs for easier navigation.
* Added the ability to show a custom logo on the booking status page PDF, with a selectable corner position, configurable per registration in the settings.
* Added an optional custom text that is shown below the "Booking not found" message on the booking status page, configurable per registration in the settings.

= 1.69.1 =
* Added a settings warning when scheduled tasks aren't running, since this can stop pending bookings from expiring automatically.

= 1.69.0 =
* Pending booking expiration can now also delete expired bookings whose payment is in the "Processing" state.
* Auto-deleted expired pending bookings are now recorded in the registration activity log.

= 1.68.1 =
* Fixed an issue where the booking confirmation and booking status pages could show a fatal error with some themes.

= 1.68.0 =
* Added a "Current booking flow" summary at the top of the registration settings to help you understand how your selected settings shape the way visitors book.
* Fixed an issue where the "Powered by" footer could overlap the seat map when the "Zoom controls on top" option was enabled and the map was tall.
* Fixed the "Calendar dates" picker in registration settings resetting to the current month when picking several dates. Selected dates are now listed above the calendar and can be removed with one click.


= 1.67.10 =
* Companion now supports searching for bookings by seat number.

= 1.67.9 =
* Fixed an issue where the seat prefix was missing from the selected seat in the registration view when registration had not yet started.
* Booking manager now auto-selects the room when using ID lookup, and copies the room selection when adding additional seats.

= 1.67.8 =
* Various code improvements and fixes based on Plugin Check (PCP).

= 1.67.7 =
* Fixed translation loading issue that could cause missing labels in admin interface.

= 1.67.6 =
* Fixed timezone issue where registration start and end dates could display one day earlier than selected in settings.

= 1.67.5 =
* Fixed WordPress user booking seat limit on email confirmation.
* Improved admin translation handling to prevent issues with special characters in localized strings.
* Added checkbox to mark text custom fields as optional during creation.

= 1.67.4 =
* Fixed single booking email update.

= 1.67.3 =
* Fixed issue where, after reordering rooms, the first room was not active by default. 

= 1.67.2 =
* Fixed issue where booking confirmation email was not sent to the booker when adding a pending booking via the booking manager. Added an option to toggle the booking confirmation email.

= 1.67.1 =
* Fixed issue where child modal close removed parent modal scroll.

= 1.67.0 =
* Added mobile_height and mobile_max_width shortcode attributes to let you set a different height on smaller screens.

= 1.66.0 =
* Updated Companion app to allow translations. 

= 1.65.0 =
* Added [booking-pdf-link] keyword to approved booking receipt email template.
* Added map builder support for reordering rooms.

= 1.64.1 =
* Fixed an issue where an empty room description prevented the layout from being saved.

= 1.64.0 =
* Added map builder functionality to add room specific description.
* Added web companion functionality to display booking status colors.
* Fixed web companion notifications.

= 1.63.0 =
* Added web version of the mobile companion app.

= 1.62.0 =
* Added functionality to edit booking emails with booking manager.

= 1.61.1 =
* Fixed bookings import analyze step. Now booking CSV file rows should have 15 columns.

= 1.61.0 =
* Added coupons functionality. Allows users to enter a coupon code during booking checkout.

= 1.60.1 =
* Calendar mode date pickers now display localized dates based on site language.

= 1.60.0 =
* Added functionality to edit select type custom fields.

= 1.59.1 =
* Now using local Open Sans font files instead of loading from Google Fonts for improved GDPR compliance.

= 1.59.0 =
* Added option to automatically display the booking confirmation dialog immediately after seat selection, eliminating the need for users to manually open it.

= 1.58.2 =
* Changes related to action hooks. Trigger related action when confirming booking via confirm link. Separate actions with booking manager.
* Added GitHub link to home page.

= 1.58.1 =
* Improved date localization: Dates are now displayed according to the site's language settings instead of always displaying in English.

= 1.58.0 =
* Added an option to make name fields optional when submitting a booking.
* Added an option to change zoom controls position in registration view.
* Added an option to hide info button in registration view.

= 1.57.1 =
* When adding a booking with the booking manager, if a selected seat has multiple prices, you can now select the desired price.

= 1.57.0 =
* Added the 'One Person Checkout' option, which simplifies booking checkout by requiring details for only one seat.
* Added support for apostrophes in registration names.

= 1.56.7 =
* Improved settings update error logging.

= 1.56.6 =
* Fix custom field creation validation problem.

= 1.56.5 =
* Fix broken registration copy.

= 1.56.4 =
* Better email template sanitize.
* Fixed an issue where copying a registration did not include the target registration's custom payment icons.

= 1.56.3 =
* Fixed an issue where copying a registration did not include the target registration's layout background images.
* Trimmed layout room names to prevent issues.
* Added space between custom payment icon and description.

= 1.56.2 =
* Added character restrictions to email templates.

= 1.56.1 =
* Security fixes and improvements.

= 1.56.0 =
* Added question mark support for custom fields.
* Added option to make text custom fields optional.
* Added feature to add booking specific text to approved booking receipt email.  

= 1.55.1 =
* Fixed issue where a comma was appearing after the currency symbol in registration page.

= 1.55.0 =
* Added option to registration checkout to sync first entry values to others.

= 1.54.2 =
* Added currency code validation.
* Minor text changes.

= 1.54.1 =
* Fixed compatibility issue with Redirect 404 Homepage plugin.

= 1.54.0 =
* Added bookings CSV export.
* Added bookings CSV import.

= 1.53.3 =
* Added support for WordPress Plain permalinks.

= 1.53.2 =
* Fix conflict between Elementor plugin.

= 1.53.1 =
* Fixed Stripe payment issue when charge.failed event happens. 

= 1.53.0 =
* Added option to limit how many total seats can user make across all their bookings.
* Fix user limit check. 

= 1.52.0 =
* Added option that requires users to be logged in to make a booking.
* Added option to limit how many bookings can one logged in user make.

= 1.51.1 =
* Added auto page refresh to booking status page when page regains focus.

= 1.51.0 =
* Added booking seat price to booking manager and also to PDF, XLSX and text files.
* Open payment gateways in separate tab in booking status page. Prevents issues when using shortcode.

= 1.50.1 =
* Increased custom field max length to 100 characters.
* Allow comma character in custom fields.

= 1.50.0 =
* Added option to automatically redirect booker to booking status page.
* Support a greater number of characters in the custom payment description.

= 1.49.3 =
* Fixed registration view issue with mobile touch event and multi price selection.
* Added deposit payed option to payment status.

= 1.49.2 =
* Minor style changes on registration page.

= 1.49.1 =
* Stripe API secret key update improvement.

= 1.49.0 =
* Added option to manually change payment status.
* Added payment status column for booking manager.

= 1.48.4 =
* Trim booking email field to prevent whitespace.

= 1.48.3 =
* Copy more settings when copying registration.
* Fixed issue where seat price was not showing in booking confirmation modal when using only custom payments.

= 1.48.2 =
* ID lookup for add booking (booking manager) now displays only open seats.

= 1.48.1 =
* Fixed issue with booking manager actions with calendar mode

= 1.48.0 =
* Added option to configure booking notification email.
* CSS classes for styling legends and selected seats in registration page.
* Using selected WordPress timezone to display dates.

= 1.47.0 =
* Added booking PDF to booking status page. In settings you can control when the PDF is displayed.

= 1.46.0 =
* Registration start and end date now use WordPress timezone
* Minor improvements

= 1.45.0 =
* Added option to add custom styles for booking status and booking confirm page.
* Trigger 'seatreg_action_booking_approved' event also with payments.
* Added option to separate first and last names when generating text, xlsx and pdf files. 
* Added time restrictions to settings.

= 1.44.1 =
* Fixed missue with missing approved emails.

= 1.44.0 =
* Added bookings and events capability. Allows to control who has access to bookings and events in admin area. Administrators have both capabilities by default.

= 1.43.0 =
* Custom payment icons added.

= 1.42.0 =
* Seat ID lookup can now fill seat ID.
* Room name selection for add booking in booking manager.
* Changed registration background image locations. Will fix issue where plugin update deleted existing background images.

= 1.41.0 =
* Added option to add multiple custom payments.
* Added option to control if pending booking notification is sent out to the booker.
* Smaller fixes/improvements.

= 1.40.0 =
* Added option to customize button text that opens seat selection in registration view.
* Registration view now displays currency symbols instead of currency code.

= 1.39.4 =
* Fix for Stripe zero decimal currencies.

= 1.39.3 =
* PHP warning fixes
* Updated PDF and XLSX generation libs.

= 1.39.2 =
* Fixed bug in overview page.

= 1.39.1 =
* Local notification support for Android app.

= 1.39.0 =
* Added option to add custom markup to registration page. Will be displayed above the confirm booking button.

= 1.38.1 =
* Booking manager add booking feature fix.

= 1.38.0 =
* Added public API.

= 1.37.0 =
* Added possibility to change custom fields order.
* Added options to add custom email subjects.

= 1.36.0 =
* Added option to add custom styles to registration page.
* Added plugin related actions for developers to hook custom code into.

= 1.35.2 =
* Display custom payment booking price in registration view.

= 1.35.1 =
* Enabled custom payments in registration view.

= 1.35.0 =
* Added custom payments option.
* Added seat prefix to seat ID lookup modal.

= 1.34.0 =
* Added seat ID lookup modal for booking manager.
* Added controlled scroll feature to registration view.
* Changed seat number field size in DB.

= 1.33.0 =
* Added calendar mode.

= 1.32.3 =
* Made booking related email subjects translatable.
* Allow more characters with custom fields.
* Added Stripe API key validation.

= 1.32.2 =
* Fixed bug that only allowed to open PDF file generation.

= 1.32.1 =
* Bug fix on multi price validation.
* PHP warning fix.
* Minor improvements.

= 1.32.0 =
* Added setting to add limit how many bookings can be made with the same email.
* Added option to make text custom field unique.

= 1.31.1 =
* Fixed issue where locked seat text was not showing.

= 1.31.0 =
* Added option to set FROM email address for SeatReg system related emails.

= 1.30.1 =
* Fixed DB table issue caused by multi price selection.

= 1.30.0 =
* Added possibility to add multiple prices to seat.

= 1.29.4 =
* Fixed issue that was caused when creating a seat outside of builder grid.

= 1.29.3 =
* Allow space character usage in bookings.
* Minor improvements (PHP warnings removed, redirect to settings page when settings saved).

= 1.29.2 =
* Fixed issue with older PHP version (trailing comma).

= 1.29.1 =
* Fixed issue with custom seat numbers in scheme editor.

= 1.29.0 =
* Improved PDF, XLSX and Text file generation filtering.
* Added powered by Seatreg to registration view.

= 1.28.0 =
* Added options to use generic place instead of a seat. Useful if your registration is not dealing with seats.

= 1.27.1 =
* Open Redirect vulnerability fix.

= 1.27.0 =
* Booking manager can now delete individual seats from bookings.

= 1.26.3 =
* Fixed map eidtor seat/boxes moving issue with larger grids.
* Changed Stripe API version to 2020-08-27 when dealing with Stripe.
* Added donation text.

= 1.26.2 =
* Changed Stripe API version.

= 1.26.1 =
* Using spesific Stripe API version to prevent problems.
* Fixed bug where Stripe confirmed payment booking were not set approved when configured to do so.

= 1.26.0 =
* Added zooming and moving controls to mobile view.

= 1.25.1 =
* Fixed issue with map editor seat numbering.

= 1.25.0 =
* Added payment table to booking check page.
* Added payment table to approved booking email and email template.

= 1.24.0 =
* Stripe payment support added.

= 1.23.1 =
* Fix booking submit when special characters are used in seat nr.

= 1.23.0 =
* Color picker update on map-eidtor page. Allows to set transparent background.

= 1.22.0 =
* Checkout field values copy when multiple seats selected
* Minor style fixes 

= 1.21.0 =
* Registration mobile view changes
* Shortcode height attribute support. Lets you control the height of shortcode.

= 1.20.1 =
* Fixed issue where start and end date where not displayed correctly in registration view

= 1.20.0 =
* Seat number change functionality added to map-editor.

= 1.19.2 =
* PHP warning fix

= 1.19.1 =
* Bug fix

= 1.19.0 =
* Seat lock and seat password feature added.

= 1.18.0 =
* Display warning in booking status page when pending booking expiration time is set
* Minor changes to booking status page
* Improved image upload URL in map-editor

= 1.17.1 =
* Fixed registration view initial zoom out if map is too large for the screen

= 1.17.0 =
* Text added with text tool can now be resized.
* Booking table added to booking status page
* Booking table is added to booking notification email (admin).

= 1.16.1 =
* Fixed issue where QR code was not sent when using approved booking email template

= 1.16.0 =
* You can now customize verification, pending booking and approved booking emails.

= 1.15.0 =
* Removed booking info from email verification.
* Send out booking update email when booking gets pending state
* Fixed issue when confirming a booking can cause approved booking state change. 
* Added setting to control how long can booking be in pending state.

= 1.14.0 =
* Fixed issue where certain characters in registration name would break booking manager
* Fixed registration view when Google page translate is used
* Not using language files from the project. Language files will be pulled from translate.wordpress.org/projects/wp-plugins/seatreg
* Booking status will be set to 0 when related PayPal payment is refunded or reversed
* Improved booking activity logging

= 1.13.0 =
* Map editor can now add text to registration view

= 1.12.0 =
* Shortcode modal added to more items
* Added functionality to settings to show custom field data in registration view

= 1.11.0 =
* More item added to Home page items
* Added functionality to copy existing registration
* Custom fields can now be created with space characters

= 1.10.3 =
* Added booking id to XLSX
* Removed Payment txn id and Payment received from XLSX
* Fixed booking status page link in registration page

= 1.10.2 =
* Fixed PayPal payment bugs
* Code maintenance

= 1.10.1 =
* Fixed wrong QR code in receipt emails when approving multiple bookings with booking-manager

= 1.10.0 =
* Added booking status link to booking manager and receipt email
* Booking manager improvements
* Code maintenance

= 1.9.1 =
* Booking manager bug fix on new registrations when adding a booking

= 1.9.0 =
* Booking manager can now add bookings
* Added more logging for QR Code sending
* Fixed booking manager loading spinner position
* When email confirm is turned off and you need to pay for you booking then booking success dialog has text telling people to click to pay for booking

= 1.8.0 =
* Added QR testing tool
* Changed QR code save directory
* Bug fix on receipt email custom fields

= 1.7.0 =
* Booking receipt email is now sent to booker when booking is approved (enabled by default).
* You can enable QR code for receipt email in settings (not enabled by default).

= 1.6.0 =
* Danish translations added. Thank you Kim Soenderup.
* You can now set approved bookings back to pending.
* You can now view booking and registration activity logs.
* Fixed an issue with custom field labels.
* Minor UI improvements

= 1.5.0 =
* Added support for WordPress 5.8
* You can now set registration close reason.
* Minor UI and style improvements.

= 1.4.0 =
* Added tools submenu page with email testing
* Minor UI improvements

= 1.3.0 =
* Added support for PayPal payments
* With map builder you can now add prices to seats
* In settings you can turn on and configure PayPal

= 1.2.0 =
* Added pot file for translations
* Added Estonian translations
* Text fixes and changes
* Fixed bug when trying to remove image from room

= 1.1.0 =
* Added shortcode
* Some style fixes

= 1.0.9 =
* Don't ask confirmation email when multi seats enabled and email confirmation turned off.

= 1.0.8 =
* Fixed issue with multiple seat booking edit

= 1.0.7 =
* Using Unix timestamps in DB.
* Some fixes and improvements.

= 1.0.6 =
* added logic for DB updates

= 1.0.5 =
* removed default values from db tables where it is not supported. Set table engine to innoDB.
* bug fixes

= 1.0.4 =
* xlsxwriter class update. PHP 8 compatible.

= 1.0.3 =
* PHP warning fixed

= 1.0.2 =
* Removed captcha 

= 1.0.1 =
* Using template_include filter instead of page_template
* Missing includes fix

