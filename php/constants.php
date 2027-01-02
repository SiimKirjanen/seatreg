<?php
if(!defined('ABSPATH')) exit; 

define('SEATREG_PLUGIN_FOLDER_DIR', plugin_dir_path( dirname( __FILE__ ) ));
define('SEATREG_PLUGIN_FOLDER_URL', plugin_dir_url( dirname( __FILE__ ) ));
define('SEATREG_PLUGIN_BASENAME', plugin_basename( SEATREG_PLUGIN_FOLDER_DIR . 'seatreg.php' ));
define('SEATREG_HOME_PAGE', admin_url('/admin.php?page=seatreg-welcome'));
define('SEATREG_SETTINGS_PAGE', admin_url('/admin.php?page=seatreg-options'));
define('SEATREG_PAGE_ID', 'seatreg');

// DB
define('SEATREG_DB_VERSION', '1.70');
define('SEATREG_LOCK_TIMEOUT_SECONDS', 10);
define('SEATREG_RECEIPT_RESEND_LIMIT', 3);
define('SEATREG_RECEIPT_RESEND_WINDOW_SECONDS', HOUR_IN_SECONDS);

// Validation
define('SEATREG_MANAGER_ALLOWED_ORDER', array('id', 'date', 'name', 'room', 'nr', 'payment-status'));
define('SEATREG_REGISTRATION_NAME_MAX_LENGTH', 255);
define('SEATREG_REGISTRATION_SEARCH_MAX_LENGTH', 60);
define('SEATREG_CUSTOM_FIELD_TYPES', array('text', 'check', 'sel'));
define('SEATREG_CUSTOM_FIELD_LABEL_REGEX', '/^[\p{L}\p{N}+\s]+$/u');
define('SEATREG_CUSTOM_TEXT_FIELD_MAX_LENGTH', 100);
define('SEATREG_DEFAULT_INPUT_MAX_LENGHT', 100);
define('SEATREG_CUSTOM_PAYMENT_DESCRIPTION', '/^[\p{L}\p{N}+\s.:\/]+$/u');
define("SEATREG_COUPON_CODE_REGEX", '/^[\p{L}\p{N}_-]{1,20}$/u');
define("SEATREG_COUPON_UUID_REGEX", '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i');
define("SEATREG_ROOM_DESCRIPTION_REGEX", '/^[\p{L}\p{N}\s\r\n.,-]+$/u');
define('SEATREG_SEAT_ID_REGEX', '/^[\p{L}\p{N}]+$/u');
define('SEATREG_LAYOUT_UUID_REGEX', '/^[\p{L}\p{N}-]+$/u');
define('SEATREG_NOUN_MAX_LENGTH', 50);
//No % or $ so a noun can never be mistaken for a sprintf token by the strings it gets substituted into
define('SEATREG_NOUN_REGEX', '/^[\p{L}\p{N} \'-]{1,50}$/u');
define('SEATREG_NOUN_GENDERS', array('masculine', 'feminine', 'neuter'));

// Payments
define('SEATREG_PAYMENT_PROCESSING', 'processing');
define('SEATREG_PAYMENT_AWAITING', 'awaiting_payment');
define('SEATREG_PAYMENT_CANCELLED', 'cancelled');
define('SEATREG_PAYMENT_COMPLETED', 'completed');
define('SEATREG_PAYMENT_REVERSED', 'reversed');
define('SEATREG_PAYMENT_REFUNDED', 'refunded');
define('SEATREG_PAYMENT_ERROR', 'error');
define('SEATREG_PAYMENT_NONE', 'none');
define('SEATREG_PAYMENT_DEPOSIT_PAYED', 'deposit_payed');
define('SEATREG_PAYMENT_LOG_ERROR', 'error');
define('SEATREG_PAYMENT_LOG_OK', 'ok');
define('SEATREG_PAYMENT_LOG_INFO', 'info');
define('SEATREG_PAYMENT_VALIDATION_FAILED', 'validation_failure');
define('SEATREG_PAYMENT_CALLBACK_URL', get_site_url()); //For live use get_site_url(). For local testing use ngrok URL (example: ngrok http 80 --host-header=seatreg.local)

// PayPal
define('SEATREG_PAYPAL_FORM_ACTION', "https://www.paypal.com/cgi-bin/webscr");
define('SEATREG_PAYPAL_FORM_ACTION_SANDBOX', "https://www.sandbox.paypal.com/cgi-bin/webscr");
define('SEATREG_PAYPAL_IPN', "https://ipnpb.paypal.com/cgi-bin/webscr");
define('SEATREG_PAYPAL_IPN_SANDBOX', "https://ipnpb.sandbox.paypal.com/cgi-bin/webscr"); //https://ipnpb.sandbox.paypal.com/cgi-bin/webscr
define('SEATREG_PAYPAL_NOTIFY_URL', SEATREG_PAYMENT_CALLBACK_URL  . '?seatreg=paypal-ipn');
define('SEATREG_PAYPAL_RETURN_URL', SEATREG_PAYMENT_CALLBACK_URL  . '?seatreg=payment-return');
define('SEATREG_PAYPAL_CANCEL_URL', SEATREG_PAYMENT_CALLBACK_URL  . '?seatreg=booking-status');

// PayPal REST (Orders v2 + webhooks)
define('SEATREG_PAYPAL_API_BASE', 'https://api-m.paypal.com');
define('SEATREG_PAYPAL_API_BASE_SANDBOX', 'https://api-m.sandbox.paypal.com');
define('SEATREG_PAYPAL_WEBHOOK_CALLBACK_URL', SEATREG_PAYMENT_CALLBACK_URL . '?seatreg=paypal-webhook-callback');
define('SEATREG_PAYPAL_REST_RETURN_URL', SEATREG_PAYMENT_CALLBACK_URL . '?seatreg=paypal-capture');
define('SEATREG_PAYPAL_REST_CANCEL_URL', SEATREG_PAYMENT_CALLBACK_URL . '?seatreg=booking-status');
define('SEATREG_PAYPAL_ACCESS_TOKEN_TRANSIENT_PREFIX', 'seatreg_paypal_token_');
define('SEATREG_PAYPAL_ZERO_DECIMAL_CURRENCIES', array('HUF', 'JPY', 'TWD'));

// Stripe
define('SEATREG_STRIPE_WEBHOOK_DESCRIPTION', 'WordPress SeatReg plugin webhook');
define('SEATREG_STRIPE_WEBHOOK_CALLBACK_URL', SEATREG_PAYMENT_CALLBACK_URL . '?seatreg=stripe-webhook-callback');
define('SEATREG_STRIPE_WEBHOOK_SUCCESS_URL', SEATREG_PAYMENT_CALLBACK_URL . '?seatreg=payment-return');
define('SEATREG_STRIPE_WEBHOOK_CANCEL_URL', SEATREG_PAYMENT_CALLBACK_URL . '?seatreg=booking-status');
define('SEATREG_STRIPE_API_VERSION', '2020-08-27');
define('SEATREG_STRIPE_ZERO_DECIMAL_CURRENCIES', array('BIF', 'CLP', 'DJF', 'GNF', 'JPY', 'KMF', 'KRW', 'MGA', 'PYG', 'RWF', 'UGX', 'VND', 'VUV', 'XAF', 'XOF', 'XPF'));

// WooCommerce
define('SEATREG_WOOCOMMERCE_PAYMENT_METHOD', 'WooCommerce');
define('SEATREG_WOOCOMMERCE_ORDER_BOOKING_META', '_seatreg_booking_id');
define('SEATREG_WOOCOMMERCE_ORDER_REGISTRATION_META', '_seatreg_registration_code');
define('SEATREG_WOOCOMMERCE_ORDER_CREATED_VIA', 'seatreg');
define('SEATREG_WOOCOMMERCE_ORDER_DUPLICATE_PAYMENT_META', '_seatreg_duplicate_payment');
define('SEATREG_WOOCOMMERCE_ORDERS_LIST_COLUMN', 'seatreg_booking');
define('SEATREG_WOOCOMMERCE_BUTTON_DEFAULT_BG_COLOR', '#2b6cb0');
define('SEATREG_WOOCOMMERCE_BUTTON_DEFAULT_TEXT_COLOR', '#ffffff');

// Nano
define('SEATREG_NANO_RATE_URL', 'https://api.coingecko.com/api/v3/simple/price');
define('SEATREG_NANO_QUOTE_SECONDS', 3600);
define('SEATREG_NANO_LATE_PAYMENT_SECONDS', 600);
define('SEATREG_NANO_CLOCK_DIFFERENCE_SECONDS', 120);
define('SEATREG_NANO_SEARCH_SECONDS', 604800);
define('SEATREG_NANO_PAGE_CHECK_SECONDS', 5);
define('SEATREG_NANO_JOB_CHECK_SECONDS', 30);
define('SEATREG_NANO_AMOUNT_ATTEMPTS', 1000);
define('SEATREG_NANO_MAX_BLOCKS', '500');

// Encryption
//The version in the prefix lets the cipher change later without having to guess which form an already stored value is in
define('SEATREG_ENCRYPTED_VALUE_PREFIX', 'seatreg_enc_v1:');

// Migrations
define('SEATREG_TRIGGER_MIGRATIONS', '6');

// Layout export
//Exported layout .json files can move between sites, so every export is stamped with this number and a plugin refuses one stamped higher than its own
//Bump it when a layout change breaks older export, say a seat price turning from a number into an object
//parseLayoutExportFile in js/build.js then decides what becomes of those older files
define('SEATREG_LAYOUT_EXPORT_VERSION', 1);

// Status
define('SEATREG_BOOKING_DEFAULT', 0);
define('SEATREG_BOOKING_PENDING', 1);
define('SEATREG_BOOKING_APPROVED', 2);

// Directory
$up_dir = wp_upload_dir();
define('SEATREG_TEMP_FOLDER_DIR', $up_dir['basedir'].'/seatreg');
define('SEATREG_TEMP_FOLDER_URL', $up_dir['baseurl'].'/seatreg');

// Email appearance defaults (must match the fixed colors in php/templates/email/mjml/base.mjml)
define('SEATREG_EMAIL_DEFAULT_BG_COLOR', '#eef1f6');
define('SEATREG_EMAIL_DEFAULT_TEXT_COLOR', '#3d4759');
define('SEATREG_EMAIL_DEFAULT_HEADING_COLOR', '#1a2233');

// Booker facing page appearance defaults (payment return, booking confirm and booking status pages)
define('SEATREG_PAGE_DEFAULT_BG_COLOR', '#f4f6fa');
define('SEATREG_PAGE_DEFAULT_TEXT_COLOR', '#3d4759');
define('SEATREG_PAGE_DEFAULT_HEADING_COLOR', '#1a2233');

// Email template keywords
define('SEATREG_TEMPLATE_STATUS_LINK', '[status-link]');
define('SEATREG_TEMPLATE_EMAIL_VERIFICATION_LINK', '[verification-link]');
define('SEATREG_TEMPLATE_BOOKING_TABLE', '[booking-table]');
define('SEATREG_TEMPLATE_PAYMENT_TABLE', '[payment-table]');
define('SEATREG_TEMPLATE_BOOKING_ID', '[booking-id]');
define('SEATREG_TEMPLATE_BOOKING_APPROVED_EMAIL_CUSTOM_TEXT', '[custom-approved-email-text]');
define('SEATREG_TEMPLATE_BOOKING_PDF_LINK', '[booking-pdf-link]');
define('SEATREG_TEMPLATE_BOOKING_PDF_ATTACHMENT', '[booking-pdf-attachment]');

// Time related
define('CALENDAR_DATE_FORMAT', 'Y-m-d');
define('CALENDAR_DATE_PICKER_REGEX', '/^[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}$/');

// SeatReg actions
define('SEATREG_ACTION_BOOKING_SUBMITTED', 'seatreg_action_booking_submitted');
define('SEATREG_ACTION_BOOKING_MANUALLY_ADDED', 'seatreg_action_booking_manually_added');
define('SEATREG_ACTION_BOOKING_PENDING', 'seatreg_action_booking_pending');
define('SEATREG_ACTION_BOOKING_PENDING_VIA_MANAGER', 'seatreg_action_booking_pending_via_manager');
define('SEATREG_ACTION_BOOKING_APPROVED', 'seatreg_action_booking_approved');
define('SEATREG_ACTION_BOOKING_APPROVED_VIA_MANAGER', 'seatreg_action_booking_approved_via_manager');
define('SEATREG_ACTION_BOOKING_REMOVED', 'seatreg_action_booking_removed');

// SeatReg filters
define('SEATREG_FILTER_ROOM_NOUNS', 'seatreg_room_nouns');
define('SEATREG_FILTER_SEAT_NOUNS', 'seatreg_seat_nouns');
define('SEATREG_FILTER_CUSTOM_FIELD_LABEL', 'seatreg_custom_field_label');
define('SEATREG_FILTER_CUSTOM_FIELD_OPTION', 'seatreg_custom_field_option');

// Multilingual
//The group a translator sees in Polylang and the domain they see in WPML, so it is the plugin name
define('SEATREG_TRANSLATION_STRING_GROUP', 'SeatReg');

// API
define('SEATREG_API_OK_MESSAGE', 'ok');

//Images
define('SEATREG_BACKGROUND_IMAGE_MAX_SIZE', 2120000);

// Capabilities
define('SEATREG_TRIGGER_SIDE_EFFECT', '1');
define('SEATREG_MANAGE_BOOKINGS_CAPABILITY', 'seatreg_manage_bookings');
define('SEATREG_MANAGE_EVENTS_CAPABILITY', 'seatreg_manage_events');

//.htaccess
define('SEATREG_MARKER', 'SeatReg WordPress plugin');

// CSV
define('SEATREG_CSV_COL_FIRST_NAME', 0);
define('SEATREG_CSV_COL_LAST_NAME', 1);
define('SEATREG_CSV_COL_EMAIL', 2);
define('SEATREG_CSV_COL_SEAT_ID', 3);
define('SEATREG_CSV_COL_SEAT_NR', 4);
define('SEATREG_CSV_COL_ROOM_UUID', 5);
define('SEATREG_CSV_COL_BOOKING_DATE', 6);
define('SEATREG_CSV_COL_BOOKING_CONFIRM_DATE', 7);
define('SEATREG_CSV_COL_CUSTOM_FIELD_DATA', 8);
define('SEATREG_CSV_COL_STATUS', 9);
define('SEATREG_CSV_COL_BOOKING_ID', 10);
define('SEATREG_CSV_COL_BOOKER_EMAIL', 11);
define('SEATREG_CSV_COL_MULTI_PRICE_SELECTION', 12);
define('SEATREG_CSV_COL_LOGGED_IN_USER_ID', 13);
define('SEATREG_CSV_COL_USED_COUPON', 14);

// Currency
define('SEATREG_VALID_CURRENCY_CODES', array(
    'AED', 'AFN', 'ALL', 'AMD', 'ANG', 'AOA', 'ARS', 'AUD', 'AWG', 'AZN',
    'BAM', 'BBD', 'BDT', 'BGN', 'BHD', 'BIF', 'BMD', 'BND', 'BOB', 'BOV',
    'BRL', 'BSD', 'BTN', 'BWP', 'BYN', 'BZD', 'CAD', 'CDF', 'CHE', 'CHF',
    'CHW', 'CLF', 'CLP', 'CNY', 'COP', 'COU', 'CRC', 'CUC', 'CUP', 'CVE',
    'CZK', 'DJF', 'DKK', 'DOP', 'DZD', 'EGP', 'ERN', 'ETB', 'EUR', 'FJD',
    'FKP', 'FOK', 'GBP', 'GEL', 'GGP', 'GHS', 'GIP', 'GMD', 'GNF', 'GTQ',
    'GYD', 'HKD', 'HNL', 'HRK', 'HTG', 'HUF', 'IDR', 'ILS', 'IMP', 'INR',
    'IQD', 'IRR', 'ISK', 'JMD', 'JOD', 'JPY', 'KES', 'KGS', 'KHR', 'KID',
    'KMF', 'KRW', 'KWD', 'KYD', 'KZT', 'LAK', 'LBP', 'LKR', 'LRD', 'LSL',
    'LYD', 'MAD', 'MDL', 'MGA', 'MKD', 'MMK', 'MNT', 'MOP', 'MRU', 'MUR',
    'MVR', 'MWK', 'MXN', 'MXV', 'MYR', 'MZN', 'NAD', 'NGN', 'NIO', 'NOK',
    'NPR', 'NZD', 'OMR', 'PAB', 'PEN', 'PGK', 'PHP', 'PKR', 'PLN', 'PYG',
    'QAR', 'RON', 'RSD', 'CNY', 'RUB', 'RWF', 'SAR', 'SBD', 'SCR', 'SDG',
    'SEK', 'SGD', 'SHP', 'SLL', 'SOS', 'SRD', 'SSP', 'STN', 'SYP', 'SZL',
    'THB', 'TJS', 'TMT', 'TND', 'TOP', 'TRY', 'TTD', 'TVD', 'TWD', 'TZS',
    'UAH', 'UGX', 'USD', 'UYI', 'UYU', 'UYW', 'UZS', 'VES', 'VND', 'VUV',
    'WST', 'XAF', 'XCD', 'XDR', 'XOF', 'XPF', 'YER', 'ZAR', 'ZMW', 'ZWL'
));

// Options API
define("SEATREG_COMPANION_APP_ENABLED", 'seatreg_companion_app_enabled');