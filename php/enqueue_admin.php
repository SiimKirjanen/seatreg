<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; 
}

require_once('seatreg_strings.php');

/*
	============================================
		SeatReg Admin Page enqueue functions
	============================================
*/

add_action('admin_enqueue_scripts', 'seatreg_load_admin_scripts');
function seatreg_load_admin_scripts($hook) {
	$screen = get_current_screen();
	$allowedToLoadStylesAndScripts = array(
		'toplevel_page_seatreg-welcome',
		'seatreg_page_seatreg-overview',
		'seatreg_page_seatreg-builder',
		'seatreg_page_seatreg-options',
		'seatreg_page_seatreg-management',
		'seatreg_page_seatreg-tools',
		'seatreg_page_seatreg-companion-app'
	);

	if(in_array($screen->id, $allowedToLoadStylesAndScripts)) {
		wp_enqueue_media();
		wp_enqueue_style('jquery-ui-style', plugins_url('css/custom-theme/jquery-ui-1.9.2.custom.min.css', dirname(__FILE__) ), array(), '1.9.2', 'all');
		wp_enqueue_style('bootstrap-styles', plugins_url('css/bootstrap.min.css', dirname(__FILE__) ), array(), '3.1.1', 'all');
		wp_enqueue_style('jquery-ui-multidatespicker', plugins_url('js/jquery-ui-multidatespicker/jquery-ui.multidatespicker.css', dirname(__FILE__) ), array(), '1.6.4', 'all');
		wp_enqueue_style('alertify-core', plugins_url('css/alertify.core.css', dirname(__FILE__) ), array(), '1.0.0', 'all');
		wp_enqueue_style('alertify-default', plugins_url('css/alertify.default.css', dirname(__FILE__) ), array(), '1.0.0', 'all');
		wp_enqueue_style('vanilla_picker_style', plugins_url('js/vanilla-picker/dist/vanilla-picker.csp.css', dirname(__FILE__) ), array(), '2.12.1', 'all');
		wp_enqueue_style('seatreg_builder_style', plugins_url('css/seatreg_builder.min.css', dirname(__FILE__) ), array(), '1.8.0', 'all');
		wp_enqueue_style('seatreg_admin_styles', plugins_url('css/seatreg_admin.min.css', dirname(__FILE__) ), array(), '1.50.0', 'all');
		wp_enqueue_style('local-open-sans', SEATREG_PLUGIN_FOLDER_URL . 'fonts/open-sans/open-sans.css', array(), '1.0.0', 'all');
		wp_enqueue_style('powertip_style', plugins_url('css/jquery.powertip.css', dirname(__FILE__) ), array(), '1.0.0', 'all');

		wp_enqueue_script("jquery");
		wp_enqueue_script("jquery-form");
		wp_enqueue_script('jquery-ui-core');
		wp_enqueue_script('jquery-ui-datepicker');
		wp_enqueue_script('jquery-ui-draggable');
		wp_enqueue_script('jquery-ui-resizable');
		wp_enqueue_script('jquery-ui-selectable');
		wp_enqueue_script('jquery-effects-core');
		wp_enqueue_script('jquery-effects-bounce');

		wp_enqueue_script('selectable_scroll', plugins_url('js/selectableScroll.js', dirname(__FILE__) ), array('jquery','jquery-ui-core', 'jquery-ui-draggable', 'jquery-ui-selectable'), '1.0.0', true);
		wp_enqueue_script('bootstrap-3-1-1', plugins_url('js/bootstrap.min.js', dirname(__FILE__) ), array('jquery'), '3.1.1', true);
		wp_enqueue_script('jquery-ui-multidatespicker', plugins_url('js/jquery-ui-multidatespicker/jquery-ui.multidatespicker.js', dirname(__FILE__) ), array('jquery', 'jquery-ui-core'), '1.6.4', true);
		wp_enqueue_script('alertify', plugins_url('js/alertify.js', dirname(__FILE__) ), array('jquery'), '1.0.0', true);
		wp_enqueue_script('easytabs', plugins_url('js/jquery.easytabs.js', dirname(__FILE__) ), array('jquery'), '1.0.0', true);
		wp_enqueue_script('vanilla_picker', plugins_url('js/vanilla-picker/dist/vanilla-picker.js', dirname(__FILE__) ), array('jquery'), '2.12.1', true);
		wp_enqueue_script('clock-timepicker', plugins_url('js/jquery-clock-timepicker/jquery-clock-timepicker.min.js', dirname(__FILE__) ), array('jquery'), '2.6.4', true);
		wp_enqueue_script('powertip', plugins_url('js/jquery.powertip.js', dirname(__FILE__) ), array('jquery'), '1.2.0', true);
		wp_enqueue_script('date-format', plugins_url('js/date.format.js', dirname(__FILE__) ), array('jquery'), '1.0.0', true);
		wp_enqueue_script('seatreg-utils', plugins_url('js/utils.js', dirname(__FILE__) ) , array(), '1.5.0', true);

		//Only the Overview draws charts, so the library stays off every other screen
		if( $screen->id === 'seatreg_page_seatreg-overview' ) {
			wp_enqueue_script('seatreg_admin_chart', plugins_url('js/chart.umd.min.js', dirname(__FILE__) ), array(), '4.4.7', true);
		}

		wp_enqueue_script('seatreg_admin', plugins_url('js/seatreg_admin.js', dirname(__FILE__) ), array('jquery', 'powertip', 'seatreg-utils'), '1.52.3', true);
		wp_enqueue_script('jstz', plugins_url('js/jstz-1.0.4.min.js', dirname(__FILE__) ), array(), '1.0.4', true);
		wp_enqueue_script('seatreg_builder_script', plugins_url('js/build.js', dirname(__FILE__) ), array('jquery','jquery-ui-core','alertify','vanilla_picker','powertip', 'seatreg-utils', 'seatreg_admin'), '1.20.0', true);

		//wp_localize_script() decodes HTML entities, and a decoded &quot; would end a string inside the JSON
		$seatreg_admin_strings = map_deep(seatreg_generate_admin_strings(), function($text) {
			return html_entity_decode($text, ENT_QUOTES, 'UTF-8');
		});
		$seatreg_admin_strings_json = wp_json_encode($seatreg_admin_strings, JSON_HEX_AMP);
		if ($seatreg_admin_strings_json === false) {
			$seatreg_admin_strings_json = '{}';
		}

		//Every screen but the builder reloads when the registration changes, so its noun can be resolved here
		$seatreg_screen_tab = isset($_GET['tab']) ? sanitize_text_field( wp_unslash($_GET['tab']) ) : null;

		if( !$seatreg_screen_tab ) {
			//Without a tab the screens fall back to the first registration, as seatreg_generate_tabs() does
			$seatreg_registrations = SeatregRegistrationRepository::getRegistrations();
			$seatreg_screen_tab = count($seatreg_registrations) !== 0 ? $seatreg_registrations[0]->registration_code : null;
		}

		$seatreg_screen_options = $seatreg_screen_tab ? SeatregOptionsRepository::getOptionsByRegistrationCode($seatreg_screen_tab) : null;

		wp_localize_script('seatreg_admin', 'WP_Seatreg', array(
			'nonce' => wp_create_nonce('seatreg-admin-nonce'),
			'room_nouns' => SeatregTerminologyService::getRoomNouns($seatreg_screen_options),
			'seat_nouns' => SeatregTerminologyService::getSeatNouns($seatreg_screen_options),
			'plugin_dir_url' => plugin_dir_url( dirname( __FILE__ ) ),
			'translations' => $seatreg_admin_strings_json,
			'uploads_url' => SEATREG_TEMP_FOLDER_URL,
			'seatreg_page_id' => SEATREG_PAGE_ID,
			'SEATREG_CSV_COL_FIRST_NAME' => SEATREG_CSV_COL_FIRST_NAME,
			'SEATREG_CSV_COL_LAST_NAME' => SEATREG_CSV_COL_LAST_NAME,
			'SEATREG_CSV_COL_EMAIL' => SEATREG_CSV_COL_EMAIL,
			'SEATREG_CSV_COL_SEAT_ID' => SEATREG_CSV_COL_SEAT_ID,
			'SEATREG_CSV_COL_SEAT_NR' => SEATREG_CSV_COL_SEAT_NR,
			'SEATREG_CSV_COL_ROOM_UUID' => SEATREG_CSV_COL_ROOM_UUID,
			'SEATREG_CSV_COL_BOOKING_DATE' => SEATREG_CSV_COL_BOOKING_DATE,
			'SEATREG_CSV_COL_BOOKING_CONFIRM_DATE' => SEATREG_CSV_COL_BOOKING_CONFIRM_DATE,
			'SEATREG_CSV_COL_CUSTOM_FIELD_DATA' => SEATREG_CSV_COL_CUSTOM_FIELD_DATA,
			'SEATREG_CSV_COL_STATUS' => SEATREG_CSV_COL_STATUS,
			'SEATREG_CSV_COL_BOOKING_ID' => SEATREG_CSV_COL_BOOKING_ID,
			'SEATREG_CSV_COL_BOOKER_EMAIL' => SEATREG_CSV_COL_BOOKER_EMAIL,
			'SEATREG_CSV_COL_MULTI_PRICE_SELECTION' => SEATREG_CSV_COL_MULTI_PRICE_SELECTION,
			'SEATREG_CSV_COL_LOGGED_IN_USER_ID' => SEATREG_CSV_COL_LOGGED_IN_USER_ID,
			'SEATREG_SITE_LANGUAGE' => getSiteLanguage(),
			'SEATREG_LAYOUT_EXPORT_VERSION' => SEATREG_LAYOUT_EXPORT_VERSION
		));
	}
}

add_action('enqueue_block_editor_assets', 'seatreg_load_block_editor_script');
function seatreg_load_block_editor_script() {
	$block = WP_Block_Type_Registry::get_instance()->get_registered(SEATREG_BLOCK_NAME);

	if( !$block ) {
		return;
	}

	wp_enqueue_script('seatreg_block', plugins_url('js/seatreg_block.js', dirname(__FILE__) ), array('wp-api-fetch', 'wp-block-editor', 'wp-blocks', 'wp-components', 'wp-element', 'wp-html-entities', 'wp-url'), '1.0.2', true);

	//React escapes what it renders, so these are not passed through esc_html__()
	$settings = array(
		'blockName' => SEATREG_BLOCK_NAME,
		'registrationUrl' => SeatregLinksService::getRegistrationURL(),
		'pageId' => SEATREG_PAGE_ID,
		'defaultHeight' => $block->attributes['height']['default'],
		'registrations' => array_map(function($registration) {
			return array(
				'code' => $registration->registration_code,
				'name' => $registration->registration_name
			);
		}, SeatregRegistrationRepository::getRegistrationNames()),
		'strings' => array(
			'title' => $block->title,
			'settings' => __('Registration settings', 'seatreg'),
			'registration' => __('Registration', 'seatreg'),
			'selectRegistration' => __('Select a registration', 'seatreg'),
			'instructions' => __('Choose the registration to show on this page.', 'seatreg'),
			'noRegistrations' => __('There are no registrations yet. Create one in SeatReg first.', 'seatreg'),
			'registrationMissing' => __('The registration shown here no longer exists. Choose another one.', 'seatreg'),
			'roomHelp' => __('What the registration opens on.', 'seatreg'),
			'defaultRoom' => __('Default', 'seatreg'),
			'height' => __('Height (px)', 'seatreg'),
			'mobileHeight' => __('Height on small screens (px)', 'seatreg'),
			'mobileHeightHelp' => __('Leave empty to use the same height on every screen.', 'seatreg'),
			'mobileMaxWidth' => __('Small screen width (px)', 'seatreg'),
			'mobileMaxWidthHelp' => __('Screens up to this width use the small screen height.', 'seatreg'),
			'previewTitle' => __('Registration preview', 'seatreg')
		)
	);

	wp_add_inline_script('seatreg_block', 'window.seatregBlock = ' . wp_json_encode($settings, JSON_HEX_TAG | JSON_HEX_AMP) . ';', 'before');
}
