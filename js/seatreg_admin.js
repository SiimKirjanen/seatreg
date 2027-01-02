(function($) {
	var bookingOrderInManager = null;
	var bookingManagerActiveAddBookingIdLookupIndex = 0;
	var validCurrencyCodes = [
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
	];		
	//console.log('jQuery version: ' + $.fn.jquery);
	//console.log('jQUery UI version ' + $.ui.version);

	try {
		WP_Seatreg.translations = JSON.parse(WP_Seatreg.translations);
	} catch (e) {
		WP_Seatreg.translations = {};
	}
	

	var translator = createSeatregTranslator(WP_Seatreg.translations);

	window.seatreg = {
		builder: null,
		selectedRegistration: null,
		bookings: [],
		uploadedImages: []
	};

	function seaterg_admin_ajax(action, code, data) {
		return $.ajax({
				url: ajaxurl,
				type: 'POST',
				dataType: 'json',
				data: {
					action: action,
					security: WP_Seatreg.nonce,
					code: code,
					data: data
				}
			});
	}

	function seaterg_admin_ajax2(action, code, data) {
		return $.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: action,
					security: WP_Seatreg.nonce,
					code: code,
					data: data
				}
			});
	}

	function seatreg_edit_booking(action, code, editInfo) {
		return $.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: action,
					security: WP_Seatreg.nonce,
					code: code,
					fname: editInfo.firstName,
					lname: editInfo.lastName,
					room: editInfo.seatRoom,
					seatid: editInfo.seatId,
					bookingid: editInfo.bookingId,
					customfield: editInfo.customFieldData,
					id: editInfo.id,
					calendarDate: editInfo.calendarDate,
					bookerEmail: editInfo.bookerEmail,
					email: editInfo.email
				}
			});
	}

	function seatreg_add_booking_with_manager() {
		return $.ajax({
				url: ajaxurl,
				type: 'POST',
				data: $('#add-booking-modal-form').serialize() + '&security=' + WP_Seatreg.nonce	
			});
	}

	function seatreg_send_test_email(email) {
		return $.ajax({
			url: ajaxurl,
			type: 'POST',
			data: {
				action: 'seatreg_send_test_email',
				security: WP_Seatreg.nonce,
				email: email
			}
		});
	}

	function seatreg_get_booking_logs($bookingId) {
		return $.ajax({
			url: ajaxurl,
			type: 'GET',
			data: {
				action: 'seatreg_get_booking_logs',
				security: WP_Seatreg.nonce,
				bookingId: $bookingId
			}
		});
	}

	function seatreg_get_registration_logs($registrationId) {
		return $.ajax({
			url: ajaxurl,
			type: 'GET',
			data: {
				action: 'seatreg_get_registration_logs',
				security: WP_Seatreg.nonce,
				registrationId: $registrationId
			}
		});
	}

	function seatreg_create_payment_log(bookingId, logStatus, logMessage) {
		return $.ajax({
			url: ajaxurl,
			type: 'POST',
			data: {
				action: 'seatreg_create_payment_log',
				security: WP_Seatreg.nonce,
				logStatus: logStatus,
				bookingId: bookingId,
				logMessage: logMessage
			}
		});
	}

	function seatreg_upload_custom_payment_icon(regCode, file) {
		var formData = new FormData();

		formData.append('file', file);
		formData.append('code', regCode);
		formData.append('action', 'seatreg_custom_payment_icon_upload');
		formData.append('security', WP_Seatreg.nonce);

		return $.ajax({
			url: ajaxurl,
			type: 'POST',
			data: formData,
			contentType: false,
			processData: false,
		});
	}

	function seatreg_admin_ajax_error(jqXHR, textStatus, errorThrown) {
		console.log('error');
		console.log(textStatus);
		console.log(errorThrown);
		console.log(jqXHR);
	}

	function seatreg_clear_builder_data() {
		window.seatreg.builder.clearRegistrationData();
		window.seatreg.bookings = [];
		window.seatreg.uploadedImages = [];
		window.seatreg.selectedRegistration = null;
		window.seatreg.selectedRegistrationName = null;
	}

	function generateUniqueString() {
		const timestamp = new Date().getTime().toString(36);
		const randomStr = Math.random().toString(36).substring(2, 7); // Adjusted indexes

		return timestamp + randomStr;
	}

	function validateCurrencyCode(currencyCode) {
		return validCurrencyCodes.includes(currencyCode.toUpperCase());
	}

	$('#create-registration-form').on('submit', function(e) {
		var newRegistrationName = $('#new-registration-name').val();

		if(newRegistrationName === '') {
			e.preventDefault();
			alertify.error(translator.translate('enterRegistrationName'));
		}else if(newRegistrationName.length > 255) {
			e.preventDefault();
			alertify.error(translator.translate('registrationNameLimit'));
		}
	});

	$('.seatreg-map-popup-btn').on('click', function() {
		var $btn = $(this);

		//prevent stacking loaders / double requests
		if( $btn.prop('disabled') ) {
			return;
		}

		seatreg_clear_builder_data();
		var code = $btn.data('map-code');

		var $loader = $('<img>')
			.attr('src', WP_Seatreg.plugin_dir_url + 'img/ajax_loader_small.gif')
			.addClass('seatreg-layout-loader')
			.css({ 'width': '16px', 'height': '16px', 'margin-left': '6px', 'vertical-align': 'middle' });
		$btn.prop('disabled', true).append($loader);

		var promise = seaterg_admin_ajax('get_seatreg_layout_and_bookings', code, null);

		promise.always(function() {
			$loader.remove();
			$btn.prop('disabled', false);
		});

		promise.done(function(data) {
			if(data._response.type == 'ok') {
				let registrationName = data._response.data.registration[0].registration_name.replace(/\\/g, '');

				if(data._response.data.bookings.length > 0) {
					var arrLen = data._response.data.bookings.length;

					for(var i = 0; i < arrLen; i++) {
						window.seatreg.bookings.push( data._response.data.bookings[i] );
					}
				}

				window.seatreg.uploadedImages = data._response.data.uploadedImages;
				$('.reg-title-name').text(registrationName);

				window.seatreg.selectedRegistration = code;
				window.seatreg.settings = {
					paypal_payments: data._response.data.registration[0].paypal_payments,
					paypal_rest_payments: data._response.data.registration[0].paypal_rest_payments,
					stripe_payments: data._response.data.registration[0].stripe_payments,
					custom_payment: data._response.data.registration[0].custom_payment,
					custom_payments: data._response.data.registration[0].custom_payments,
					woocommerce_payments: data._response.data.registration[0].woocommerce_payments,
					nano_payments: data._response.data.registration[0].nano_payments,
					using_seats: data._response.data.registration[0].using_seats
				};
				window.seatreg.roomNouns = data._response.data.roomNouns;
				window.seatreg.seatNouns = data._response.data.seatNouns;
				seatregApplyNouns();

				if(data._response.data.registration[0].registration_layout == null) {
					$('.seatreg-builder-popup').css({'display': 'block'});
					window.seatreg.builder.syncData(null);
				}else {
					$('.seatreg-builder-popup').css({'display': 'block'});
					window.seatreg.builder.syncData( $.parseJSON(data._response.data.registration[0].registration_layout) );
				}
			}
		});
		promise.fail(seatreg_admin_ajax_error);
	});

$('.builder-popup-close').on('click', function() {
	if( window.seatreg.builder.needToSave == true) {
		alertify.set({ 
			labels: {
		    	ok     : translator.translate('yes'),
		    	cancel: translator.translate('no')
			},
			buttonFocus: "cancel"  
		});

		alertify.confirm(translator.translate('unsavedChanges'),function(e) {
			if (e) {
				$('.seatreg-builder-popup').css({'display':'none'});
				seatreg_clear_builder_data();
			} 
		});
	}else {
		$('.seatreg-builder-popup').css({'display':'none'});
		seatreg_clear_builder_data();
	}
});

// Helper function to create UTC noon timestamp from dd.mm.yyyy date string
function createUTCNoonTimestamp(dateText) {
	// Parse dd.mm.yyyy
	var parts = dateText.split('.');
	// Create date at noon UTC (bypasses local timezone)
	var date = new Date(Date.UTC(parts[2], parts[1] - 1, parts[0], 12, 0, 0));
	return date.getTime();
}

$('#registration-start-timestamp').datepicker({
	altField: '#start-timestamp',
	altFormat: '@',
	dateFormat: 'dd.mm.yy',
	onSelect: function(dateText) {
		$('#start-timestamp').val(createUTCNoonTimestamp(dateText));
		seatregRenderBookingFlowSummary();
	}
}).on('keyup', function() {
	if($(this).val() == '') {
		$('#start-timestamp').val('');
		seatregRenderBookingFlowSummary();
	}
});

$('#registration-start-time').clockTimePicker({
	onChange: function() {
		seatregRenderBookingFlowSummary();
	}
});

$('#registration-end-timestamp').datepicker({
	altField: '#end-timestamp',
	altFormat: '@',
	dateFormat: 'dd.mm.yy',
	onSelect: function(dateText) {
		$('#end-timestamp').val(createUTCNoonTimestamp(dateText));
		seatregRenderBookingFlowSummary();
	}
}).on('keyup', function() {
	if($(this).val() == '') {
		$('#end-timestamp').val('');
		seatregRenderBookingFlowSummary();
	}
});

$('#registration-end-time').clockTimePicker({
	onChange: function() {
		seatregRenderBookingFlowSummary();
	}
});

function initOverviewCalendarDatePicker() {
	$('#overview-calendar-date').datepicker({
		altField: '#overview-calendar-date-value',
		altFormat: 'yy-mm-dd',
		dateFormat: 'yy-mm-dd',
		onSelect: function(dateText) {
			setCalendarDateUrlParam(dateText);
			$('#overview-calendar-date').val( seatregFormatCalendarDateForDisplay(dateText, WP_Seatreg.SEATREG_SITE_LANGUAGE) );
			alertify.success(translator.translate('reloadingPage'));
			location.reload();
		}
	});

	var initialInternal = $('#overview-calendar-date-value').val();
    if (initialInternal) {
        $('#overview-calendar-date').val(
            seatregFormatCalendarDateForDisplay(initialInternal, WP_Seatreg.SEATREG_SITE_LANGUAGE)
        );
    }
}
initOverviewCalendarDatePicker();

var seatregOverviewChartColors = {
	confirmed: '#2e7d32',
	pending: '#dba617',
	open: '#2271b1'
};

//Column and bar are the same Chart.js type, told apart by which axis the categories run along
var seatregOverviewChartTypes = {
	doughnut: { type: 'doughnut' },
	pie: { type: 'pie' },
	column: { type: 'bar', indexAxis: 'x' },
	bar: { type: 'bar', indexAxis: 'y' }
};

function seatregOverviewChartConfig(canvas, chartType) {
	var shape = seatregOverviewChartTypes[chartType] || seatregOverviewChartTypes.doughnut;
	var isBar = shape.type === 'bar';
	var values = ['confirmed', 'pending', 'open'].map(function(part) {
		return parseInt($(canvas).attr('data-' + part), 10) || 0;
	});

	return {
		type: shape.type,
		data: {
			labels: [
				translator.translate('overviewConfirmed'),
				translator.translate('overviewPending'),
				translator.translate('overviewOpen')
			],
			datasets: [{
				data: values,
				backgroundColor: [
					seatregOverviewChartColors.confirmed,
					seatregOverviewChartColors.pending,
					seatregOverviewChartColors.open
				],
				borderWidth: isBar ? 0 : 2,
				borderColor: '#fff'
			}]
		},
		options: {
			indexAxis: shape.indexAxis,
			responsive: true,
			maintainAspectRatio: false,
			animation: false,
			//The screen has its own legend beside the chart, with the percentages Chart.js does not show
			plugins: { legend: { display: false } },
			scales: isBar ? {
				x: { beginAtZero: true, ticks: { precision: 0 }, grid: { display: shape.indexAxis === 'y' } },
				y: { beginAtZero: true, ticks: { precision: 0 }, grid: { display: shape.indexAxis === 'x' } }
			} : {}
		}
	};
}

//Every room's numbers are rendered up front, so switching is only a matter of which panel is shown.
//A chart is drawn the first time its panel is shown, because Chart.js cannot size a hidden canvas
function initOverviewRoomTabs() {
	var $tabs = $('.seatreg-overview__rooms [role="tab"]');

	if( $tabs.length === 0 ) {
		return;
	}

	var charts = {};
	var chartType = $('.seatreg-overview__chart-type[aria-pressed="true"]').first().attr('data-chart-type') || 'doughnut';

	function drawChart($panel) {
		var canvas = $panel.find('.seatreg-overview__canvas').get(0);

		if( !canvas || typeof Chart === 'undefined' ) {
			return;
		}

		var panelId = $panel.attr('id');

		if( charts[panelId] ) {
			charts[panelId].resize();

			return;
		}

		charts[panelId] = new Chart(canvas.getContext('2d'), seatregOverviewChartConfig(canvas, chartType));
	}

	function selectTab($tab, moveFocus) {
		$tabs.attr('aria-selected', 'false').attr('tabindex', '-1');
		$('.seatreg-overview__panel').prop('hidden', true);

		$tab.attr('aria-selected', 'true').attr('tabindex', '0');

		var $panel = $('#' + $tab.attr('aria-controls'));
		$panel.prop('hidden', false);
		drawChart($panel);

		if( moveFocus ) {
			$tab.trigger('focus');
		}
	}

	$tabs.on('click', function() {
		selectTab($(this), false);
	});

	$tabs.on('keydown', function(event) {
		var index = $tabs.index(this);
		var nextIndex = null;

		switch(event.key) {
			case 'ArrowDown':
			case 'ArrowRight':
				nextIndex = (index + 1) % $tabs.length;
				break;
			case 'ArrowUp':
			case 'ArrowLeft':
				nextIndex = (index - 1 + $tabs.length) % $tabs.length;
				break;
			case 'Home':
				nextIndex = 0;
				break;
			case 'End':
				nextIndex = $tabs.length - 1;
				break;
			default:
				return;
		}

		event.preventDefault();
		selectTab($tabs.eq(nextIndex), true);
	});

	//Every panel carries its own set of buttons, so the pressed one is kept in step across all of them
	$('.seatreg-overview__panels').on('click', '.seatreg-overview__chart-type', function() {
		var picked = $(this).attr('data-chart-type');

		if( picked === chartType ) {
			return;
		}

		chartType = picked;

		$('.seatreg-overview__chart-type').each(function() {
			$(this).attr('aria-pressed', $(this).attr('data-chart-type') === chartType ? 'true' : 'false');
		});

		Object.keys(charts).forEach(function(panelId) {
			charts[panelId].destroy();
			delete charts[panelId];
		});

		drawChart($('.seatreg-overview__panel:not([hidden])'));
	});

	drawChart($('.seatreg-overview__panel:not([hidden])'));
}

//Chart.js is enqueued on this screen only, so wait for every footer script to have run
$(function() {
	initOverviewRoomTabs();
});

function initBookingManagerCalendarDatePicer() {
	$('#booking-manager-calendar-date').datepicker({
		altField: '#bookings-calendar-date-value',
		altFormat: 'yy-mm-dd',
		dateFormat: 'yy-mm-dd',
		onSelect: function(dateText) {
			setCalendarDateUrlParam(dateText);
			$('#booking-manager-calendar-date').val( seatregFormatCalendarDateForDisplay(dateText, WP_Seatreg.SEATREG_SITE_LANGUAGE) );
			alertify.success(translator.translate('reloadingPage'));
			location.reload(); 
		}
	});
	var initialInternal = $('#booking-manager-calendar-date').val();
    if (initialInternal) {
        $('#booking-manager-calendar-date').val(
            seatregFormatCalendarDateForDisplay(initialInternal, WP_Seatreg.SEATREG_SITE_LANGUAGE)
        );
    }
}
initBookingManagerCalendarDatePicer();

function initEditBookingCalendarDatePicker() {
	$('#booking-edit-form #edit-date').datepicker({
		dateFormat: 'yy-mm-dd',
		onSelect: function(dateText) {
			
		}
	});
}
initEditBookingCalendarDatePicker();

function renderSelectedCalendarDates() {
	var value = $('#calendar-dates').val();
	var dates = value ? value.split(',') : [];
	var $list = $('#calendar-dates-list');

	if (dates.length === 0) {
		$list.html('<em>' + translator.translate('calendarNoDatesSelected') + '</em>');
		return;
	}

	var removeLabel = translator.translate('calendarRemoveDate');
	var chips = dates.map(function(date) {
		return '<span class="calendar-date-chip">' + date +
			'<button type="button" class="calendar-date-chip-remove" data-date="' + date + '" aria-label="' + removeLabel + '" title="' + removeLabel + '">&times;</button></span>';
	}).join('');
	$list.html('<strong>' + translator.translate('calendarSelectedDates') + ':</strong> ' + chips);
}

var existingCalendarDates = $('#calendar-dates').val();
$('#calendar-dates-picker').multiDatesPicker({
	dateFormat: 'yy-mm-dd',
	separator: ',',
	altField: '#calendar-dates',
	addDates: existingCalendarDates ? existingCalendarDates.split(',') : undefined,
	onSelect: function() {
		renderSelectedCalendarDates();
	}
});
renderSelectedCalendarDates();

$('#calendar-dates-list').on('click', '.calendar-date-chip-remove', function() {
	var date = $(this).attr('data-date');
	$('#calendar-dates-picker').multiDatesPicker('removeDates', date);
	renderSelectedCalendarDates();
});

$('.datepicker-altfield').each(function() {
	if( $(this).val() != '' ) {
		var date = new Date(parseInt( $(this).val() ));
		var formattedDate = date.format("d.m.Y");
		$(this).prev('.option-datepicker').val(formattedDate);
	}
});

$('#using-calendar').on('click', function() {
	if( $(this).is(":checked") ) {
		$('#calendar-dates').closest('.form-group').removeAttr("style");
	}else {
		$('#calendar-dates').closest('.form-group').css({
			display: 'none'
		});
	}
});


//add registration code to href in map builder
$('#registration-link').on('click', function() {
	var href = $(this).attr('href').split('?')[0];
	
	$(this).attr('href', href + '?seatreg=registration&c=' + seatreg.selectedRegistration + '&page_id=' + WP_Seatreg.seatreg_page_id);
});

$('.tab-container').easytabs({
	animate: false,
	animationSpeed: 0,
	updateHash: false
});

// Reflect the active tab in the URL so it can be bookmarked/deep-linked, but do it with
// replaceState instead of easytabs' own `location.hash =` write, which scrolls the page to
// the panel anchor. Delegated on the stable parent so it survives AJAX re-renders/re-inits.
$('#seatreg-booking-manager').on('easytabs:after', '.tab-container', function(e, clicked, targetPanel) {
	if(targetPanel && targetPanel.attr('id') && window.history && window.history.replaceState) {
		window.history.replaceState(null, '', '#' + targetPanel.attr('id'));
	}
});

/*
==================================================================================================================================================================================================================
Booking manager
==================================================================================================================================================================================================================
*/

(function() {
	var queryParams = new URLSearchParams(window.location.search);

	if( !queryParams.has('calendar-date') ) {
		var bookingManagerCalendarDate = $('#booking-manager-calendar-date').val();

		if( bookingManagerCalendarDate ) {
			//Calendar mode enabled. Lets update URL
			setCalendarDateUrlParam(bookingManagerCalendarDate);
		}
	} 
})();

function managerSearch() {
	var code = $('#seatreg-reg-code').val();
	var searchTerm = $('.manager-search').val();
	var wrapper = $('#seatreg-booking-manager .seatreg-tabs-content');
	var queryParams = new URLSearchParams(window.location.search); 
	wrapper.append($('<img>').attr('src', WP_Seatreg.plugin_dir_url + 'img/ajax_loader.gif').addClass('ajax_loader'));
	var promise = seaterg_admin_ajax2('seatreg_search_bookings', code, {
		searchTerm: searchTerm,
		orderby: bookingOrderInManager,
		calendarDate: queryParams.get('calendar-date')
	});

	promise.done(function(data) {
		wrapper.empty().html(data).promise().done(function() {
			wrapper.find('.tab-container').easytabs({
				animate: false,
				animationSpeed: 0,
				updateHash: false
			});
		});
	});

	promise.fail = seatreg_admin_ajax_error;
}

$('#seatreg-booking-manager').on('click','.manager-box-link', function() {
	var code = $('#seatreg-reg-code').val();
	var searchTerm = $('.manager-search').val();
	var orderBy = $(this).attr('data-order');
	bookingOrderInManager = orderBy;
	var wrapper = $('#seatreg-booking-manager .seatreg-tabs-content');
	wrapper.append($('<img>').attr('src', WP_Seatreg.plugin_dir_url + 'img/ajax_loader.gif').addClass('ajax_loader'));

	var promise = seaterg_admin_ajax2('seatreg_get_booking_manager', code, {searchTerm: searchTerm, orderby: orderBy});

	promise.done(function(data) {
		wrapper.empty().html(data).promise().done(function() {
			wrapper.find('.tab-container').easytabs({
				animate: false,
				animationSpeed: 0,
				updateHash: false
			});
		});
	});
	
	promise.fail = seatreg_admin_ajax_error;
});

//remove input check from other bookings. Mark same bookings checked
$('#seatreg-booking-manager').on('click', '.bron-action', function() {
	var check = $(this);
	var bookingId = check.closest('.reg-seat-item').find('.booking-identification').val();

	check.closest('.action-select').find('.bron-action').not(check).prop('checked', false);

	var delCheck = check.closest('.reg-seat-item').find('.bron-action[data-action=del]').is(':checked');
	var confirmCheck = check.closest('.reg-seat-item').find('.bron-action[data-action=confirm]').is(':checked');
	var unapproveCheck = check.closest('.reg-seat-item').find('.bron-action[data-action=unapprove]').is(':checked');

	$(this).closest('.tab_container').find('.bron-action').not(check).each(function() {
		if( $(this).closest('.reg-seat-item').find('.booking-identification').val() == bookingId ) {
			$(this).closest('.reg-seat-item').find('.bron-action[data-action=del]').prop('checked', delCheck);
			$(this).closest('.reg-seat-item').find('.bron-action[data-action=confirm]').prop('checked', confirmCheck);
			$(this).closest('.reg-seat-item').find('.bron-action[data-action=unapprove]').prop('checked', unapproveCheck);
		}
	});

	seatreg_update_action_control(check.closest('.tab_container'));
});

// Enable/disable the OK action control based on whether any booking action is selected
function seatreg_update_action_control(tabContainer) {
	var control = tabContainer.find('.action-control');

	if(control.length === 0) {
		return;
	}

	if(tabContainer.find('.bron-action:checked').length > 0) {
		control.removeClass('is-disabled').css({'background-color': '#404040', 'cursor': 'pointer'});
	}else {
		control.addClass('is-disabled').css({'background-color': '#999', 'cursor': 'not-allowed'});
	}
}

$('#seatreg-booking-manager').on('click', '.show-more-info', function() {
	$(this).parent().find('.more-info').slideToggle();
});

// Ensures parent modal keeps scroll when closing a nested modal in Bootstrap.
$(document).on('hidden.bs.modal', '.modal', function () {
	if ($('.modal:visible').length) {
		$('body').addClass('modal-open');
	}
});

$(document).on('shown.bs.modal', '#booking-activity-modal', function () {
	var modalBody = $(this).find('.modal-body');
	var loading = modalBody.find('.activity-modal__loading');
	var logsWrap = modalBody.find('.activity-modal__logs');
	var bookingId = $(this).attr('data-booking-id');
    
	logsWrap.empty();
	loading.html(
		$('<img>').attr('src', WP_Seatreg.plugin_dir_url + 'img/ajax_loader.gif')
	);

	var promise = seatreg_get_booking_logs(bookingId);

	promise.done(function(data) {
		loading.empty();
		var logs = data._response.data;

		if(Array.isArray(logs) && logs.length > 0) {
			logs.forEach(function(log) {
				logsWrap.append($('<div>').text(log.log_date)).append($('<div>').text(log.log_message));
			});
		}else {
			logsWrap.append(translator.translate('noActivityLogged'));
		}
	});
	
	promise.fail = seatreg_admin_ajax_error;
});

$('#registration-activity-modal').on('shown.bs.modal', function () {
	var modalBody = $(this).find('.modal-body');
	var loading = modalBody.find('.activity-modal__loading');
	var logsWrap = modalBody.find('.activity-modal__logs');
	var registrationId = $(this).attr('data-registration-id');

	logsWrap.empty();
	loading.html(
		$('<img>').attr('src', WP_Seatreg.plugin_dir_url + 'img/ajax_loader.gif')
	);

	var promise = seatreg_get_registration_logs(registrationId);

	promise.done(function(data) {
		loading.empty();
		var logs = data._response.data;

		if(Array.isArray(logs) && logs.length > 0) {
			logs.forEach(function(log) {
				logsWrap.append($('<div>').text(log.log_date)).append($('<div>').text(log.log_message));
			});
		}else {
			logsWrap.append(translator.translate('noActivityLogged'));
		}
	});
	
	promise.fail = seatreg_admin_ajax_error;
});

$('.seatreg-registrations [data-action=view-more-modal]').on('click', function(e) {
	e.preventDefault();

	$(this).closest('[data-item="registration"]').find('.more-items-modal').modal('show');
});

$('.seatreg-registrations [data-action=open-copy-registration').on('click', function(e) {
	e.preventDefault();

	$(this).closest('[data-item="registration"]').find('.copy-registration-modal').modal('show');
});

$('.seatreg-registrations [data-action=view-shortcode').on('click', function(e) {
	e.preventDefault();

	$(this).closest('[data-item="registration"]').find('.shortcode-modal').modal('show');
});

$('#seatreg-booking-manager').on('click', 'button[data-action=view-booking-activity]', function() {
	$bookingId = $(this).data('booking-id');
	$('#booking-activity-modal').find('.activity-modal__logs').empty();
	$('#booking-activity-modal').attr('data-booking-id', $bookingId).modal('show');
});

$('.seatreg-registrations [data-action=view-registration-activity').on('click', function(e) {
	e.preventDefault();
	var registrationId = $(this).data('registration-id');
	$('#registration-activity-modal').find('.activity-modal__logs').empty();
	$('#registration-activity-modal').attr('data-registration-id', registrationId).modal('show');
});

$('#seatreg-booking-manager').on('click', 'button[data-action=change-payment-status]', function(e) {
	e.preventDefault();
	var $this = $(this);
	var bookingId = $this.closest('.reg-seat-item').data('booking-id');
	var selectedStatus = $this.siblings('select[name="payment-status"]').val();
	var selectedStatusText = $this.siblings('select[name="payment-status"]').find(":selected").text();

	$this.prop('disabled', true);

	var promise = seaterg_admin_ajax('seatreg_booking_payment_status_change', bookingId, {
		bookingStatus: selectedStatus
	});

	promise.done(function() {
		var $bookingItems = $('.reg-seat-item[data-booking-id="'+ bookingId +'"]');

		$bookingItems.each(function() {
			$(this).find('.payment-status-box').text( selectedStatusText );
			$(this).find('[data-place="payment-status"]').text(selectedStatusText);
		});

		alertify.success(translator.translate('paymentStatusUpdated'));
	});

	promise.always(function() {
		$this.removeAttr("disabled");
	});

	promise.fail = seatreg_admin_ajax_error;
});

$('#seatreg-booking-manager').on('click', 'button[data-action=add-payment-log]', function() {
	var $this = $(this);
	$this.prop('disabled', true);
	var bookingId = $this.data('booking-id');
	var logType = $this.closest('.add-payment-log-wrap').find('.payment-log-type').val();
	var logMessage = $this.closest('.add-payment-log-wrap').find('.payment-log-message').val();
	
	var promise = seatreg_create_payment_log(bookingId, logType, logMessage);

	promise.done(function() {
		$this.removeAttr("disabled");
		var $logsWrappers = $('#seatreg-booking-manager .reg-seat-item[data-booking-id="'+ bookingId +'"]').find('.payment-log-wrap');
		var logClass = '';

		if(logType === 'error') {
			logClass = 'error-log';
		}else if(logType === 'info') {
			logClass = 'info-log';
		}

		$logsWrappers.each(function() {
			$(this).append('<div class="'+ logClass +'">'+ logType +'</div><div class="'+ logClass +'">' + translator.translate('momentAgo') + '</div><div class="'+ logClass +'">'+ logMessage +'</div>');
		});
		$this.closest('.add-payment-log-wrap').find('.payment-log-message').val('');
	});
	
	promise.fail = seatreg_admin_ajax_error;
});

//when search bookings
$('#seatreg-booking-manager').on('click', '.search-button', function() {
	managerSearch();
});

$('#seatreg-booking-manager').on('keydown', '.manager-search', function(e) {
	if(e.key === "Enter") {
		managerSearch();
	}
});

$('#seatreg-booking-manager').on('click', '.action-control', function() {
	var button = $(this);

	if(button.hasClass('is-disabled')) {
		return;
	}

	var data = [];
	var code = $('#seatreg-reg-code').val();
	var searchTerm = $('.manager-search').val();
	var wrapper = $('#seatreg-booking-manager .seatreg-tabs-content');
	var queryParams = new URLSearchParams(window.location.search);
	var calendarDate = queryParams.get('calendar-date');

	wrapper.append($('<img>').attr('src', WP_Seatreg.plugin_dir_url + 'img/ajax_loader.gif').addClass('ajax_loader'));
	button.parent().find('.reg-seat-item').each(function() {
		$(this).find('.bron-action').each(function() {
			if($(this).prop('checked')) {
				if($(this).attr('data-action') == 'del') {
					data.push({
						booking_id: $(this).val(),
						action: 'del',
						room_name: $(this).closest('.reg-seat-item').find('.seat-room-box').text(),
						seat_nr: $(this).closest('.reg-seat-item').find('.seat-nr-box').text(),
						seat_id: $(this).closest('.reg-seat-item').find('.seat-id').val(),
					});
				}else if($(this).attr('data-action') == 'confirm') {
					data.push({
						booking_id: $(this).val(),
						action: 'conf',
						room_name: $(this).closest('.reg-seat-item').find('.seat-room-box').text(),
						seat_nr: $(this).closest('.reg-seat-item').find('.seat-nr-box').text()
					});
				}else if($(this).attr('data-action') == 'unapprove') {
					data.push({
						booking_id: $(this).val(),
						action: 'unapprove',
						room_name: $(this).closest('.reg-seat-item').find('.seat-room-box').text(),
						seat_nr: $(this).closest('.reg-seat-item').find('.seat-nr-box').text()
					});
				}
			}
		});
	});


	var promise = seaterg_admin_ajax2('seatreg_confirm_del_bookings', code, {
		searchTerm: searchTerm,
		orderby: bookingOrderInManager, 
		actionData: JSON.stringify(data),
		calendarDate: calendarDate
	});

	promise.done(function(data) {
		wrapper.empty().html(data).promise().done(function() {
			wrapper.find('.tab-container').easytabs({
				animate: false,
				animationSpeed: 0,
				updateHash: false
			});
			if(calendarDate) {
				initBookingManagerCalendarDatePicer();
			}
			alertify.success(translator.translate('bookingStatusUpdated'));
		});
	});

	promise.fail = seatreg_admin_ajax_error;
});

// Enable/disable the permanent delete control based on whether any deleted booking is selected
function seatreg_update_permanent_delete_control(tabContainer) {
	var control = tabContainer.find('.permanent-delete-control');

	if(control.length === 0) {
		return;
	}

	if(tabContainer.find('.permanent-delete-action:checked').length > 0) {
		control.removeClass('is-disabled').css({'background-color': '#404040', 'cursor': 'pointer'});
	}else {
		control.addClass('is-disabled').css({'background-color': '#999', 'cursor': 'not-allowed'});
	}
}

// Selecting a deleted booking for permanent deletion also selects all related (same booking id) rows
$('#seatreg-booking-manager').on('click', '.permanent-delete-action', function() {
	var check = $(this);
	var bookingId = check.closest('.reg-seat-item').find('.booking-identification').val();
	var isChecked = check.is(':checked');
	var tabContainer = check.closest('.tab_container');

	tabContainer.find('.permanent-delete-action').each(function() {
		if( $(this).closest('.reg-seat-item').find('.booking-identification').val() == bookingId ) {
			$(this).prop('checked', isChecked);
		}
	});

	seatreg_update_permanent_delete_control(tabContainer);
});

$('#seatreg-booking-manager').on('click', '.permanent-delete-control', function() {
	var button = $(this);

	if(button.hasClass('is-disabled')) {
		return;
	}

	var code = button.attr('data-code');
	var bookingIds = [];
	var searchTerm = $('.manager-search').val();
	var wrapper = $('#seatreg-booking-manager .seatreg-tabs-content');
	var queryParams = new URLSearchParams(window.location.search);
	var calendarDate = queryParams.get('calendar-date');

	button.closest('.tab_container').find('.permanent-delete-action').each(function() {
		if($(this).prop('checked')) {
			var bookingId = $(this).val();
			if(bookingIds.indexOf(bookingId) === -1) {
				bookingIds.push(bookingId);
			}
		}
	});

	if(bookingIds.length === 0) {
		return;
	}

	alertify.confirm(translator.translate('permanentlyDeleteBookingConfirm'), function(e) {
		if(!e) {
			return;
		}

		wrapper.append($('<img>').attr('src', WP_Seatreg.plugin_dir_url + 'img/ajax_loader.gif').addClass('ajax_loader'));

		var promise = seaterg_admin_ajax2('seatreg_permanently_delete_booking', code, {
			bookingIds: JSON.stringify(bookingIds),
			searchTerm: searchTerm,
			orderby: bookingOrderInManager,
			calendarDate: calendarDate
		});

		promise.done(function(data) {
			wrapper.empty().html(data).promise().done(function() {
				wrapper.find('.tab-container').easytabs({
					animate: false,
					animationSpeed: 0,
					updateHash: false
				});
				if(calendarDate) {
					initBookingManagerCalendarDatePicer();
				}
				alertify.success(translator.translate('bookingPermanentlyDeleted'));
			});
		});

		promise.fail = seatreg_admin_ajax_error;
	});
});

$('#seatreg-booking-manager').on('click', '#add-modal-add-seat', function() {
	var bookingItemsWrap = $(this).closest('form').find('.modal-body-items');
	var bookingItems = bookingItemsWrap.find('.modal-body-item');
	var firstBookingItem = bookingItems.first();
	var newItem = firstBookingItem.clone();
	var firstBookingItemSelectedRoom = firstBookingItem.find('select[name="room[]"] option:selected').text();

	newItem.find('input[name="seat-id[]"]').val('');
	newItem.find('.add-modal-input-wrap[data-type="price-selection"]').remove();
	newItem.find('select[name="room[]"]').val(firstBookingItemSelectedRoom);
	
	bookingItemsWrap.append(newItem);
	
	// Show primary email field if more than one booking item
    if (bookingItemsWrap.find('.modal-body-item').length > 1) {
        $('#add-booking-modal #multi-booking-primary-email').removeAttr('style');
    }
});

$('#seatreg-booking-manager').on('click', '#add-modal-remove-seat', function() {
	var bookingItemsWrap = $('#add-booking-modal-form .modal-body-items');
	var bookingItems = bookingItemsWrap.find('.modal-body-item');

	if(bookingItems.length === 1) {
		return;
	}
	bookingItems.last().remove();

	// Hide primary email field if only one booking item left
    if (bookingItemsWrap.find('.modal-body-item').length === 1) {
        $('#add-booking-modal #multi-booking-primary-email').hide().val('');
		$('#add-booking-modal #multi-booking-primary-email .bottom-action-item__input-error').text('');
    }
});

$('#seatreg-booking-manager').on('click', '.add-booking', function() {
	if (!$(this).data('has-seats')) {
		alertify.error(seatregFormat(seatregAgree(translator.translate('noSeatsToBook'), seatregSeatNouns()), [seatregSeatNouns().plural]));

		return;
	}

	var customFields = $(this).data('custom-fields') || [];
	var registrationCode = $(this).data('registration-code');
	var modal = $('#add-booking-modal');
	var modalCutsom = modal.find('.modal-body-custom');

	modalCutsom.empty();
	modal.find('#add-booking-registration-id').val(registrationCode);
	customFields.forEach(function(customField) {
		var type = customField.type;
		var label = customField.label;
		var $input;

		if(type === "check") {
			$input = $('<input type="checkbox" />');
		}else if(type === "sel") {
			var selectOptions = customField.options;

			if(!Array.isArray(selectOptions)) {
				return;
			}

			$input = $('<select>').append(selectOptions.map(function(option) {
				return $('<option>').text(option);
			}));
		}else {
			$input = $('<input type="text" />');
		}

		modalCutsom.append(
			$('<div class="modal-custom">').attr('data-type', type === "check" ? type : null).append(
				$('<label class="modal-custom-l">').attr('for', label).append($('<h5>').text(label)),
				'<br>',
				$input.attr('id', label).addClass('modal-custom-v')
			)
		);
	});
	modal.modal('show');
});
$('#seatreg-booking-manager').on('click', '.import-bookings', function() {
	var modal = $('#import-bookings-modal');

	$('#import-bookings-modal .import-booking-modal-error').empty();
	$('#import-bookings-modal input[name="csv-file"]').val('');

	modal.modal('show');
});

$('#seatreg-booking-manager').on('change', 'input[name="csv-file"]', function() {
	var file = this.files[0];

	if(file) {
		var formData = new FormData();
		var $loader = $('#import-bookings-modal .import-booking-modal-loading');
		var $error = $('#import-bookings-modal .import-booking-modal-error')

		formData.append('csv-file', file);
		formData.append('seatreg-code', $('#import-bookings-modal input[name="seatreg-code"]').val());
		formData.append('security', WP_Seatreg.nonce);
		formData.append('action', 'seatreg_inspect_booking_csv');

		$.ajax({
            url: ajaxurl,
            type: 'POST',
            data: formData,
            processData: false, // Prevent jQuery from automatically transforming the data into a query string
            contentType: false, // Prevent jQuery from setting the content type
            dataType: 'json', // Specify the type of data expected back from the server
			beforeSend: function() {
				$loader.show();
				$error.hide();
			},
            success: function(response) {
				$loader.hide();
				$('#import-bookings-modal').modal('hide');
				$('#import-bookings-finalization-modal').trigger('generate.markup', response);
				$('#import-bookings-finalization-modal').modal('show');
              				
            },
            error: function(jqXHR, textStatus, errorThrown) {
				$loader.hide();

				try {
					var responsePayload = JSON.parse(jqXHR.responseText);

					$error.text(responsePayload.data);
					$error.show();
				} catch (e) {
					$error.text('Error analyzing CSV file');
					$error.show();
				}
            }
        });
	}
});

$('#seatreg-booking-manager').on('generate.markup', '#import-bookings-finalization-modal', function (event, response) {
    var $modal = $(this);
	var $bookingsWrap = $modal.find('[data-element="modal-bookings-wrap"]');

    if (response && response.data) {
		var csvData = response.data.sort(function(a, b) {
			return a.is_valid - b.is_valid;
		});
		var problematicRowsCount = csvData.reduce(function(count, row) {
            return count + (row.is_valid ? 0 : 1);
        }, 0);

		$bookingsWrap.empty();
		$modal.find('button[data-action="start-booking-import"]').css('display', '');

        $modal.find('[data-element="modal-info"]').html(
			'<p>You are trying to import total of ' + csvData.length + ' bookings. <span class="warn-text">'  + problematicRowsCount + '</span> of those have conflicts and cant be imported</p>'
		);

		csvData.forEach(function(row) {
			var data = normalizeImportData(row.csv_row);

			$bookingsWrap.append(seatregGenerateImportBookingBox(data, {is_valid: row.is_valid, messages: row.messages, room_name: row.room_name}));
		});

		$('#import-bookings-finalization-modal [data-powertip]').powerTip({
			followMouse : false,
			placement: 'sw',
			popupClass: 'import-bookings-finalization-modal__popup'
		});

		if( csvData.length > problematicRowsCount )  {
			$modal.find('button[data-action="start-booking-import"]').prop('disabled', false); 
		}else {
			$modal.find('button[data-action="start-booking-import"]').prop('disabled', true);
		}
    }
    
});

function seatregGenerateImportBookingBox(bookingData, validationData) {
	var $bookingWrap = $('<div class="import-bookings-finalization-modal__booking"></div>'); 

	if( !validationData.is_valid ) {
		$bookingWrap.addClass('import-bookings-finalization-modal__booking--invalid');
	}else {
		$bookingWrap.attr('data-is-valid', 'true');
	}
	
	$bookingWrap.append($('<div>').append('<b>Name: </b>', document.createTextNode(bookingData.first_name + ',')));
	$bookingWrap.append($('<div>').text(bookingData.last_name + ','));
	$bookingWrap.append($('<div>').append($('<b>').text(seatregSeatNouns().singularUpper + ': '), document.createTextNode(bookingData.seat_nr)));

	if(validationData.room_name) {
		$bookingWrap.append($('<div>').append($('<b>').text(seatregRoomNouns().singularUpper + ': '), document.createTextNode(validationData.room_name)));
	}

	if( !validationData.is_valid ) {
		$bookingWrap.append($('<i class="fa fa-exclamation-triangle import-bookings-finalization-modal__warning-icon" aria-hidden="true"></i>').attr('data-powertip', validationData.messages.join(', ')));
	}else {
		$bookingWrap.append('<i class="fa fa-trash-o import-bookings-finalization-modal__trash-icon" data-action="remove-row" aria-hidden="true" data-powertip="Remove from the import"></i>');
	}

	Object.keys(bookingData).forEach(function(name) {
		$bookingWrap.append($('<input type="hidden" />').attr('data-name', name).val(bookingData[name]));
	});

	return $bookingWrap;
}

function normalizeImportData(csvRow) {
	return {
		first_name: csvRow[WP_Seatreg.SEATREG_CSV_COL_FIRST_NAME],
		last_name: csvRow[WP_Seatreg.SEATREG_CSV_COL_LAST_NAME],
		email: csvRow[WP_Seatreg.SEATREG_CSV_COL_EMAIL], 
		seat_nr: csvRow[WP_Seatreg.SEATREG_CSV_COL_SEAT_NR],
		seat_id: csvRow[WP_Seatreg.SEATREG_CSV_COL_SEAT_ID],
		room_uuid: csvRow[WP_Seatreg.SEATREG_CSV_COL_ROOM_UUID],
		booking_date: csvRow[WP_Seatreg.SEATREG_CSV_COL_BOOKING_DATE],
		booking_confirm_date: csvRow[WP_Seatreg.SEATREG_CSV_COL_BOOKING_CONFIRM_DATE],
		custom_field_data: csvRow[WP_Seatreg.SEATREG_CSV_COL_CUSTOM_FIELD_DATA],
		status: csvRow[WP_Seatreg.SEATREG_CSV_COL_STATUS],
		booking_id: csvRow[WP_Seatreg.SEATREG_CSV_COL_BOOKING_ID],
		booker_email: csvRow[WP_Seatreg.SEATREG_CSV_COL_BOOKER_EMAIL] ,
		multi_price_selection: csvRow[WP_Seatreg.SEATREG_CSV_COL_MULTI_PRICE_SELECTION],
		logged_in_user_id: csvRow[WP_Seatreg.SEATREG_CSV_COL_LOGGED_IN_USER_ID]
	};
}

$('#seatreg-booking-manager').on('click', '#import-bookings-finalization-modal [data-action="remove-row"]', function() {
	if (window.confirm("Are you sure you want to remove this import?")) {
		$(this).closest('.import-bookings-finalization-modal__booking').remove();
	}
});

$('#seatreg-booking-manager').on('click', '#import-bookings-finalization-modal button[data-action="start-booking-import"]', function (event) {
	var bookingsImportData = [];
	var $importBtn = $('#import-bookings-finalization-modal button[data-action="start-booking-import"]');
	var importBtnText = $importBtn.text();

	$('#import-bookings-finalization-modal .import-bookings-finalization-modal__booking[data-is-valid="true"]').each(function() {
		var $booking = $(this);
		var bookingData = {
			first_name: $booking.find('[data-name="first_name"]').val(),
			last_name: $booking.find('[data-name="last_name"]').val(),
			email: $booking.find('[data-name="email"]').val(),
			seat_nr: $booking.find('[data-name="seat_nr"]').val(),
			seat_id: $booking.find('[data-name="seat_id"]').val(),
			room_uuid: $booking.find('[data-name="room_uuid"]').val(),
			booking_date: $booking.find('[data-name="booking_date"]').val(),
			booking_confirm_date: $booking.find('[data-name="booking_confirm_date"]').val(),
			custom_field_data: $booking.find('[data-name="custom_field_data"]').val(),
			status: $booking.find('[data-name="status"]').val(),
			booking_id: $booking.find('[data-name="booking_id"]').val(),
			booker_email: $booking.find('[data-name="booker_email"]').val(),
			multi_price_selection: $booking.find('[data-name="multi_price_selection"]').val(),
			logged_in_user_id: $booking.find('[data-name="logged_in_user_id"]').val()
		};
		bookingsImportData.push(bookingData);
	});

	$.ajax({
		url: ajaxurl,
		type: 'POST',
		dataType: 'json',
		data: {
			action: 'seatreg_import_bookings',
			security: WP_Seatreg.nonce,
			bookingsImport: JSON.stringify(bookingsImportData),
			code: $importBtn.data('code')
		},
		beforeSend: function() {
			$importBtn.prop('disabled', true).text('Importing...');
		},
		success: function(response) {
			$importBtn.prop('disabled', false).text(importBtnText);
			$('#import-bookings-finalization-modal .import-bookings-finalization-modal__bookings').empty();

			if(response.success) {
				$('.import-bookings-finalization-modal__info').html('<h6>Import of ' + response.successImports.length + ' bookings completed. Please refresh the page.</h6>');
				$importBtn.css('display', 'none');
			}else {
				$('.import-bookings-finalization-modal__info').html('<p>Failed to import ' + response.failedImports.length + ' bookings</p>');

				response.failedImports.forEach(function(failedImport) {
					$('#import-bookings-finalization-modal .import-bookings-finalization-modal__bookings').append(
						seatregGenerateImportBookingBox(failedImport.bookingData, {is_valid: false, messages: failedImport.messages})
					)
				}); 
			}			
		},
		error: function(jqXHR, textStatus, errorThrown) {
			$importBtn.prop('disabled', false).text(importBtnText);
		}
	});
});

//booking edit click. Show edit modal
$('#seatreg-booking-manager').on('click', '.edit-btn', function() {
	var info = $(this).parent();
	var modal = $('#edit-modal');
	var modalCutsom = modal.find('.modal-body-custom');
	var bookingId = $(info).data('booking-id');
	var modalEmail = $('#edit-modal-email');
	var isSingleBooking = $('.reg-seat-item[data-booking-id="' + bookingId + '"]').length === 1;

	modalCutsom.empty();
	modalEmail.empty();

	modal.find('#edit-seat').val(info.find('.seat-id').val());
	modal.find('#edit-room').val(info.find('.seat-room-box').text());
	modal.find('#edit-fname').val(info.find('.f-name').val());
	modal.find('#edit-lname').val(info.find('.l-name').val());
	modal.find('#modal-code').val($(this).attr('data-code'));
	modal.find('#booking-id').val($(this).attr('data-booking'));
	modal.find('#r-id').val($(this).attr('data-id'));
	modal.find('#edit-booking-seat-nr').val(info.find('.seat-nr-box').text());

	if(isSingleBooking) {
		modalEmail.append(
			'<label for="booker-email-change-field"><h5>'+ translator.translate('email') +'</h5></label><br>',
			$('<input type="email" id="booker-email-change-field" name="booker-email" class="modal-email-input" />').val(info.data('booker-email'))
		);
	}else {
		modalEmail.append(
			'<label for="email-change-field"><h5>' +
				translator.translate('email') +
			'</h5></label><br>',
			$('<input type="email" id="email-change-field" name="email" class="modal-email-input" style="margin-bottom:12px" />').val(info.data('email')),
			'<br>' +
			'<label for="booker-email-change-field"><h5>' +
				translator.translate('bookingMainEmail') +
			'</h5></label> ',
			$('<i class="fa fa-question-circle seatreg-ui-tooltip" aria-hidden="true"></i>').attr('title', seatregFormat(seatregAgree(translator.translate('multiBookingMailEmailEditDesc'), seatregSeatNouns()), [seatregSeatNouns().singular])),
			'<br>',
			$('<input type="email" id="booker-email-change-field" name="booker-email" class="modal-email-input" />').val(info.data('booker-email'))
		);
	}

	info.find('.custom-field').each(function() {
		var type = $(this).data('type');
		var label = $(this).find('.custom-field-label').text();
		var $value = $(this).find('.custom-field-value');
		var $input;

		if(type === "check") {
			$input = $('<input type="checkbox" />').prop('checked', $value.data('checked') === true);
		}else if(type === "sel") {
			var selectOptions = $value.data('options');
			var selectedOption = $value.text().trim();

			if(!Array.isArray(selectOptions)) {
				return;
			}

			$input = $('<select>').append(selectOptions.map(function(option) {
				return $('<option>').text(option).prop('selected', option === selectedOption);
			}));
		}else {
			$input = $('<input type="text" />').val($value.text());
		}

		modalCutsom.append(
			$('<div class="modal-custom">').attr('data-type', type === "check" ? type : null).append(
				$('<label class="modal-custom-l">').attr('for', label).append($('<h5>').text(label)),
				'<br>',
				$input.attr('id', label).addClass('modal-custom-v')
			)
		);
	});

	$('#edit-room-error, #edit-seat-error').text('');
	initTooltips();
	modal.modal('show');
});

$('#bookings-file-modal .custom-filtering').on('click', function() {
	$('.custom-filtering-selection').toggle();
});

$("#bookings-file-modal .fa[data-action='remove']").on('click', function() {
	$customField = $(this).closest('.custom-field').children(':not(.fa)').clone();

	$('#bookings-file-form .form-fields').append($('<div class="mb-1">').append($customField));
});

$('#seatreg-booking-manager').on('click', '#generate-bookings-file', function() {
	var href = $(this).attr('data-link');
	var getParams = $('#bookings-file-form :input').filter(function(index, element) {
		return $(element).val() != '';
    }).serialize();
	var calendarDateparam = "";
	var queryParams = new URLSearchParams(window.location.search);

	if(queryParams.has('calendar-date')) {
		calendarDateparam += "&calendar-date=" + queryParams.get('calendar-date');
	}

	window.open(href + '&' + getParams +  calendarDateparam, '_blank');
});

$('#seatreg-booking-manager').on('click', '.seat-id-search', function() {
	bookingManagerActiveAddBookingIdLookupIndex = $(this).closest('.modal-body-item').index();
	$('#seat-id-modal').modal('show');
});

$('#seatreg-booking-manager .seat-id-grid [data-action="select-id"]').on('click', function() {
	const $modalBodyItem = $('#seatreg-booking-manager #add-booking-modal-form .modal-body-item').eq(bookingManagerActiveAddBookingIdLookupIndex);
	const roomName = $(this).data('room-name');

	$modalBodyItem.find('[name="room[]"]').val(roomName);
	$modalBodyItem.find('[name="seat-id[]"]').val( $(this).data('seat-id') ).trigger('change');
	$('#seat-id-modal').modal('hide');
});

$('#seatreg-booking-manager').on('change keyup', '#add-booking-modal-form input[name="seat-id[]"]', function() {
    const seatPrice = $('#seat-id-modal .seat-id-grid').find('[data-seat-id="'+ $(this).val() +'"]').data('seat-price');
	const $modalBodyItem = $('#seatreg-booking-manager #add-booking-modal-form .modal-body-item').eq(bookingManagerActiveAddBookingIdLookupIndex);
	$modalBodyItem.find('.add-modal-input-wrap[data-type="price-selection"').remove();
	$modalBodyItem.find('input[name="seat-multi-price[]"]').remove();

	if(Array.isArray(seatPrice)) {
		const $priceSelect = $('<select>').attr('name', 'seat-multi-price[]');

		seatPrice.forEach((price) => {
			$priceSelect.append(
				$('<option>').val(price.uuid).text(`${price.price} (${price.description})`)
			);
		});

		$modalBodyItem.find('.add-modal-input-wrap').last().after(
			$('<div>').addClass('add-modal-input-wrap').attr('data-type', 'price-selection').append(
				$('<label>').append(
					$('<h5>').text(translator.translate('price')),
					$priceSelect,
					$('<div>').addClass('input-error')
				)
			)
		);
	}else {
		$modalBodyItem.find('.add-modal-input-wrap').last().after(`
			<input type="hidden" name="seat-multi-price[]" value="" />			
		`);
	}
});


$('#seatreg-booking-manager').on('click', '#add-booking-btn', function() {
	$(this).css('display','none').after('<img src="' + WP_Seatreg.plugin_dir_url + 'img/ajax_loader_small.gif' + '" alt="Loading..." class="ajax-load" />');
	var subBtn = $(this);
	var modal = $('#add-booking-modal');
	var allFieldsValid = true;
	var allBookingCustomFields = [];
	var singleSeatBooking = modal.find('.modal-body-item').length === 1;
	$('#add-booking-modal #multi-booking-primary-email .bottom-action-item__input-error').text('');

	modal.find('.modal-body-item').each(function() {
		var booking = $(this);
		var currentBookingItemCustomFields = [];
		
		booking.find('.input-error').text('');

		if(booking.find('[name="seat-id[]"]').val() === '') {
			booking.find('[name="seat-id[]"]').closest('.add-modal-input-wrap').find('.input-error').text('No ID');
			subBtn.css('display','inline').next().css('display','none');
			allFieldsValid = false;
		}
		if(booking.find('[name="room[]"]').val() === ''){
			booking.find('[name="room[]"]').closest('.add-modal-input-wrap').find('.input-error').text('No room');
			subBtn.css('display','inline').next().css('display','none');
			allFieldsValid = false;
		}
		
		if (WP_Seatreg.require_name)
		{
			if (booking.find('[name="first-name[]"]').val() === '')
			{
				booking.find('[name="first-name[]"]').closest('.add-modal-input-wrap').find('.input-error').text('First name empty');
				subBtn.css('display', 'inline').next().css('display', 'none');
				allFieldsValid = false;
			}
			if (booking.find('[name="last-name[]"]').val() === '')
			{
				booking.find('[name="last-name[]"]').closest('.add-modal-input-wrap').find('.input-error').text('Last name empty');
				subBtn.css('display', 'inline').next().css('display', 'none');
				allFieldsValid = false;
			}
		}
		
		if(booking.find('[name="email[]"]').val() === ''){
			booking.find('[name="email[]"]').closest('.add-modal-input-wrap').find('.input-error').text('Email is empty');
			subBtn.css('display','inline').next().css('display','none');
			allFieldsValid = false;
		}

		booking.find('.modal-custom').each(function() {
			var custObj = {};
			var type = $(this).data('type');

			custObj['label'] = $(this).find('.modal-custom-l h5').text();
		
			if(type === 'check') {
				custObj['value'] = $(this).find('.modal-custom-v').is(':checked') ? '1' : '0';
			}else if(type === 'sel') {
				custObj['value'] = $(this).find('.modal-custom-v').find(":selected").text();
			}else {
				custObj['value'] = $(this).find('.modal-custom-v').val();
			}
		
			currentBookingItemCustomFields.push(custObj);
		});

		allBookingCustomFields.push(currentBookingItemCustomFields);
	});

	modal.find('[name="custom-fields"]').val(JSON.stringify(allBookingCustomFields));

	if(!allFieldsValid) {
		return;
	}

	if(!singleSeatBooking && modal.find('input[name="multi-booking-primary-email"]').val() === '') {
		subBtn.css('display', 'inline').next().css('display', 'none');
		$('#multi-booking-primary-email .bottom-action-item__input-error').text(translator.translate('pleaseEnterBookingPrimaryEmail'));

		return;
	}

	var promise = seatreg_add_booking_with_manager();

	promise.done(function(resp) {
		subBtn.css('display','inline').next().css('display','none');
		
		if(resp.success === true) {
			alertify.success(translator.translate('newBookingWasAddedRefreshingThaPage'));

			setTimeout(function() {
				window.location.reload();
			}, 2000);

		}else {
			var data = resp.data;

			if(data.status === 'room-searching') {
				$('#add-booking-modal-form .modal-body-item').eq(data.index).find('[name="room[]"]').closest('.add-modal-input-wrap').find('.input-error').text(seatregFormat(translator.translate('roomNotExist'), [seatregRoomNouns().singularUpper]));
				alertify.error(seatregFormat(translator.translate('roomNotExist'), [seatregRoomNouns().singularUpper]));
			}
			if(data.status === 'seat-id-searching') {
				$('#add-booking-modal-form .modal-body-item').eq(data.index).find('[name="seat-id[]"]').closest('.add-modal-input-wrap').find('.input-error').text(seatregFormat(translator.translate('seatIdNotExist'), [seatregSeatNouns().singularUpper]));
				alertify.error(seatregFormat(translator.translate('seatIdNotExist'), [seatregSeatNouns().singularUpper]));
			}
			if(data.status === 'seat-booked') {
				$('#add-booking-modal-form .modal-body-item').eq(data.index).find('[name="seat-id[]"]').closest('.add-modal-input-wrap').find('.input-error').text(seatregFormat(seatregAgree(translator.translate('seatAlreadyBookedPending'), seatregSeatNouns()), [seatregSeatNouns().singularUpper]));
				alertify.error(seatregFormat(seatregAgree(translator.translate('seatAlreadyBookedPending'), seatregSeatNouns()), [seatregSeatNouns().singularUpper]));
			}
			if(data.status === 'create failed') {
				alert(translator.translate('errorBookingUpdate'));
			}
			if(data.status === 'custom field validation failed') {
				if(data.message === 'Max seats limit exceeded') {
					alert('Max seats limit exceeded');
				}else {
					alert('Custom field validation failed. ' + data.message);
				}
			}
			if(data.status === 'duplicate-seat') {
				alertify.error(seatregFormat(seatregAgree(translator.translate('duplicateSeatDetected'), seatregSeatNouns()), [seatregSeatNouns().singular]));
			}
			if(data.status === 'seat-price-not-found') {
				$('#add-booking-modal-form .modal-body-item').eq(data.index).find('[name="seat-multi-price[]"]').closest('.add-modal-input-wrap').find('.input-error').text(translator.translate('priceNotFound'));
			}
			if(data.status === 'email-validation-failed') {
				$('#add-booking-modal-form .modal-body-item').eq(data.index).find('[name="email[]"]').closest('.add-modal-input-wrap').find('.input-error').text(translator.translate('editEmailNotValid'));
				alertify.error(translator.translate('editEmailNotValid'));
			}
			if(data.status === 'primary-email-validation-failed') {
				$('#multi-booking-primary-email .bottom-action-item__input-error').text(translator.translate('primaryEmailValidationFailed'));
				alertify.error(translator.translate('primaryEmailValidationFailed'));
			}
			if(data.status === 'date not correct') {
				alertify.error(translator.translate('dateNotCorrect'));
			}
		}
	});
	promise.fail = seatreg_admin_ajax_error;
});

$('#seatreg-booking-manager').on('click', '#edit-update-btn', function() {
	$(this).css('display','none').after('<img src="' + WP_Seatreg.plugin_dir_url + 'img/ajax_loader_small.gif' + '" alt="Loading..." class="ajax-load" />');
	var subBtn = $(this);
	var modal = $('#edit-modal');
	var customFields = [];
	var code = $('#seatreg-reg-code').val();
	var seatId = modal.find('#edit-seat').val();
	var seat_room = modal.find('#edit-room').val(); 
	var first_name = modal.find('#edit-fname').val();
	var last_name = modal.find('#edit-lname').val();
	var calendarMode = $('#edit-date').length >= 1;

	$('#edit-room-error, #edit-seat-error, #edit-date-error').text('');
	if( seatId == '' ) {
		$('#edit-seat-error').text('No seat');
		subBtn.css('display','inline').next().css('display','none');

		return;
	}
	if(seat_room == ''){
		$('#edit-room-error').text('No room');
		subBtn.css('display','inline').next().css('display','none');

		return;
	}

	if (WP_Seatreg.require_name)
	{
		if (first_name == '')
		{
			$('#edit-fname-error').text('First name empty');
			subBtn.css('display', 'inline').next().css('display', 'none');
			
			return;
		}
		if (last_name == '')
		{
			$('#edit-lname-error').text('Last name empty');
			subBtn.css('display', 'inline').next().css('display', 'none');
			
			return;
		}
	}
	
	if(calendarMode && $('#edit-date').val() === '') {
		$('#edit-date-error').text('Date is empty');
		subBtn.css('display','inline').next().css('display','none');

		return;
	}

	modal.find('.modal-custom').each(function() {
		var custObj = {};

		if($(this).find('.modal-custom-v').val() != 'Not set' && $(this).find('.modal-custom-v').val() != '') {
			var type = $(this).data('type');

			custObj['label'] = $(this).find('.modal-custom-l h5').text();
			
			if(type === 'check') {
				custObj['value'] = $(this).find('.modal-custom-v').is(':checked') ? '1' : '0';
			}else if(type === 'sel') {
				custObj['value'] = $(this).find('.modal-custom-v').find(":selected").text();
			}else {
				custObj['value'] = $(this).find('.modal-custom-v').val();
			}
			
			customFields.push(custObj);
		}
	});

	editInfo = {
		'firstName': first_name,
		'lastName': last_name,
		'bookingId': $('#booking-id').val(),
		'seatId': seatId,
		'customFieldData': JSON.stringify(customFields),
		'seatRoom': seat_room,
		'id': $('#r-id').val(),
		'calendarDate': $('#edit-date').val(),
		'bookerEmail': $('#booking-edit-form #booker-email-change-field').val(),
		'email': $('#booking-edit-form #email-change-field').val()
	}

	var promise = seatreg_edit_booking('seatreg_edit_booking', code, editInfo);

	promise.done(function(data) {
		subBtn.css('display','inline').next().css('display','none');
		
		if(data.status == 'updated') {
			var bookingLoc = $('#r-id').val();
			var bookingInfo = $('#seatreg-booking-manager .edit-btn[data-id="'+ bookingLoc +'"]').parent();
			var relatedBookings = $('.reg-seat-item[data-booking-id="' + editInfo.bookingId + '"]');

			bookingInfo.find('.seat-nr-box').text(data.newSeatNr);
			bookingInfo.find('.seat-room-box').text(seat_room);
			bookingInfo.find('.seat-name-box').attr('title', first_name + ' ' + last_name).find('.full-name').text(first_name + ' ' + last_name);
			bookingInfo.find('.f-name').val(first_name);
			bookingInfo.find('.l-name').val(last_name);
			bookingInfo.attr('data-email', editInfo.email).data('email', editInfo.email);

			if (editInfo.email) {
				bookingInfo.find('[data-more-info="email"]').text(editInfo.email);
			}else if (editInfo.bookerEmail) {
				bookingInfo.find('[data-more-info="email"]').text(editInfo.bookerEmail);
			}

			//correct custom fields
			var a = customFields.length;
			bookingInfo.find('.custom-field').each(function() {
				var found = false;

				for(var i = 0; i < a; i++) {
					if($(this).find('.custom-field-label').text() == customFields[i]['label']) {
						found = true;

						if( $(this).data('type') === 'check') {
							if(customFields[i]['value'] === '1') {
								$(this).find('.custom-field-value').replaceWith('<i class="fa fa-check custom-field-value" data-type="check" data-checked="true" aria-hidden="true"></i>');
							}else {
								$(this).find('.custom-field-value').replaceWith('<i class="fa fa-times custom-field-value" data-type="check" data-checked="false" aria-hidden="true"></i>');
							}
						}else {
							$(this).find('.custom-field-value').text(customFields[i]['value']);
						}
						
						break;
					}
				}

				if(!found) {
					$(this).find('.custom-field-value').text(translator.translate('notSet'));
				}
			});

			if( calendarMode && $('#edit-date').val() !== $('#booking-manager-calendar-date').val() ) {
				//Calendar date change.Remove booking from current view
				bookingInfo.remove();
			}

			relatedBookings.each(function() {
				$(this).attr('data-booker-email', editInfo.bookerEmail).data('booker-email', editInfo.bookerEmail);
			}); 

			alertify.success(translator.translate('bookingUpdated'));

		}else {
			if(data.status == 'room-searching') {
				$('#edit-room-error').text(seatregFormat(translator.translate('roomNotExist'), [seatregRoomNouns().singularUpper]));
				alertify.error(seatregFormat(translator.translate('roomNotExist'), [seatregRoomNouns().singularUpper]));
			}
			if(data.status == 'seat-id-searching') {
				$('#edit-seat-error').text(seatregFormat(translator.translate('seatIdNotExist'), [seatregSeatNouns().singularUpper]));
				alertify.error(seatregFormat(translator.translate('seatIdNotExist'), [seatregSeatNouns().singularUpper]));
			}
			if(data.status == 'seat-booked') {
				$('#edit-seat-error').text(seatregFormat(seatregAgree(translator.translate('seatAlreadyBookedPending'), seatregSeatNouns()), [seatregSeatNouns().singularUpper]));
				alertify.error(seatregFormat(seatregAgree(translator.translate('seatAlreadyBookedPending'), seatregSeatNouns()), [seatregSeatNouns().singularUpper]));
			}
			if(data.status == 'update failed') {
				alert(translator.translate('errorBookingUpdate'));
			}
			if(data.status == 'custom field validation failed') {
				alert('Custom field validation failed');
			}
			if(data.status === 'date not provided') {
				$('#edit-date-error').text(translator.translate('dateNotProvided'));
			}
			if(data.status === 'date not correct') {
				$('#edit-date-error').text(translator.translate('dateNotCorrect'));
			}
			if(data.status === 'edit-email-not-valid') {
				alertify.error(translator.translate('editEmailNotValid'));
			}	
		}
	});

	promise.fail = seatreg_admin_ajax_error;
});

$('#seatreg-booking-manager').on('click', '[data-action="save-approved-email-template-text"]', function(e) {
	e.preventDefault();
	var $this = $(this);
	var bookingId = $this.closest('.reg-seat-item').data('booking-id');
	var emailTemplateText = $this.siblings('[data-taget="custom-text-approved-email"]').val();

	$this.prop('disabled', true);

	var promise = seaterg_admin_ajax('seatreg_save_booking_approved_email_custom_text', bookingId, {
		emailTemplateText: emailTemplateText
	});

	promise.done(function(rep) {
		alertify.success(translator.translate('saved'));
	});

	promise.always(function() {
		$this.removeAttr("disabled");
	});

	promise.fail = seatreg_admin_ajax_error;
});


//text, xlsx and pdf 
$('.seatreg_page_seatreg-management').on('click', '.file-type-link', function(e) {
	e.preventDefault();
	$this = $(this);

	if( $this.attr('data-file-type') === 'xlsx' && $this.attr('data-zip-is-enabled') === 'false' ) {
		alertify.error(translator.translate('enableZipExtension'));

		return false;
	}

	$('#generate-bookings-file').attr('data-link', $this.attr('href'));
	$('#bookings-file-modal').modal('show');
});

/*Settings page custom fields functions*/
$('.seatreg_page_seatreg-options .apply-custom-field').on('click', function(e) {
		e.preventDefault();

		var labelElem = $(this).closest('.cust-field-create').find('.cust-input-label');
		var label = labelElem.val().trim();
		var selectedSelect = $(this).closest('.cust-field-create').find('.custom-field-select').find(':selected').attr('data-type');
		var existElems = $(this).closest('.user-custom-field-options').find('.existing-custom-fields');
		var labelRegExp = new RegExp("^[\\p{L}1234567890\+\\s]{1,100}$", "u");

		if(label === '') {
			alertify.error(translator.translate('pleaseEnterName'));
			labelElem.focus();

			return;
		}

		if(!labelRegExp.test(label)) {
			alertify.error(translator.translate('illegalCharactersDetec'));
			labelElem.focus();

			return;
		}

		if( existElems.find('[data-label="' + label + '"]').length ) {
			alertify.error(translator.translate('nameAlreadyUsed'));

			return;
		}

		if(selectedSelect != 'select') {
			seatreg_insert_custom_field(label, selectedSelect, [], existElems);
			$(this).parent().find('.cust-input-label').val('');			
		}else {
			var cusOptions = $(this).closest('.user-custom-field-options').find('.existing-options').find('.option-value');

			if(cusOptions.length == 0) {
				alertify.error(translator.translate('pleaseAddAtLeastOneOption'));
				$(this).prev().find('.option-name').focus();
				
				return;
			}

			var options = [];
			cusOptions.each(function() {
				options.push($(this).text());
			});

			seatreg_insert_custom_field(label, selectedSelect, options, existElems);
			$(this).parent().find('.cust-input-label, .option-name').val('');
			$(this).parent().find('.existing-options').empty();
		}
});

function seatreg_insert_custom_field(label,type,options, placeToPut) {
		var containerDiv = $('<div class="custom-container"></div>').attr('data-label', label);
		var move_up = $('<i class="custom-container-move custom-container-move-up">▲</i>');
		var move_down = $('<i class="custom-container-move custom-container-move-down">▼</i>');
		containerDiv.append(move_up);
		containerDiv.append(move_down);

		if(type == 'field') {
			var cusLabel = $('<label><span class="l-text"></span><input type="text"/></label> <div class="custom-container-controls"><span class="seatreg-ui-tooltip" title="' + translator.translate("preventsBookingWhenSameInputValueProvided") +'">'+ translator.translate("unique") +'</span> <input type="checkbox" class="unique-input" /> <span class="seatreg-ui-tooltip" title="'+ translator.translate("makeFieldOptional") +'">'+ translator.translate("optional") +'</span> <input type="checkbox" class="optional-input" /> <i class="fa fa-times-circle remove-cust-item"></i></div>'); 
			containerDiv.attr('data-type','text').append(cusLabel);
		}else if(type == 'checkbox') {
			var cusLabel = $('<label><span class="l-text"></span><input type="checkbox"/></label><div class="custom-container-controls"><i class="fa fa-times-circle remove-cust-item"></i></div>'); 
			containerDiv.attr('data-type','check').append(cusLabel);

		}else if(type == 'select') {
			var lab = $('<label><span class="l-text"></span></label>');
			var sel = $('<select></select>');
			var arrlen = options.length;

			for(var i = 0; i < arrlen;i++) {
				sel.append($('<option>').text(options[i]));
			}
			var remBtn = '<div class="custom-container-controls"><i class="fa fa-times-circle remove-cust-item"></i></div>';
			lab.append(sel,remBtn);
			containerDiv.attr('data-type','sel').append(lab);
		}
		containerDiv.find('.l-text').text(label);
		placeToPut.append(containerDiv);
		initTooltips();
}

$('.seatreg_page_seatreg-options .custom-field-select').on('change', function() {
	var createBox = $('.seatreg_page_seatreg-options .cust-field-create');

	if($(this).find(":selected").attr('data-type') == 'field') {
		createBox.find('.select-radio-create').css('display','none');
	}else if($(this).find(":selected").attr('data-type') == 'checkbox') {
		createBox.find('.select-radio-create').css('display','none');
	}else if($(this).find(":selected").attr('data-type') == 'select') {
		createBox.find('.select-radio-create').css('display','block');
	}
});

$('.seatreg_page_seatreg-options .add-select-option').on('click', function(e) {
		e.preventDefault();
        var selectOptionValue = $(this).prev().find('.option-name').val();

		if( selectOptionValue === '' ) {
			alertify.error(translator.translate('pleaseEnterOptionValue'));
			$(this).prev().focus();

			return;
		}

		var $selectOption = $('<li class="select-option"><span class="option-value"></span><i class="fa fa-times-circle remove-cust-item"></i></li>');

		$selectOption.find('.option-value').text(selectOptionValue);
		$(this).prev().prev().append($selectOption);
});

$('.seatreg_page_seatreg-options .existing-custom-fields').on('click','.remove-cust-item', function() {
	if(window.confirm(translator.translate('areYouSure'))) {
		$(this).closest('.custom-container').remove();
	}		
});

$('.seatreg_page_seatreg-options .cust-field-create').on('click','.remove-cust-item', function() {	
	if(window.confirm(translator.translate('areYouSure'))) {
		$(this).parent().remove();
	}
});

$('.seatreg_page_seatreg-options .existing-custom-fields').on('click','.custom-container-move-up', function() {
	var $item = $( this ).parent();
	var $prevItem = $item.prev();

	if ($prevItem.hasClass('custom-container')){
		$item.insertBefore($item.prev());
		highlight_moved_item($item);
	}
});

$('.seatreg_page_seatreg-options .existing-custom-fields').on('click','.custom-container-move-down', function() {
    var $item = $( this ).parent();

    if ( !$item.is(':last-child') )
        $item.insertAfter($item.next());
		highlight_moved_item($item);
});

$('.seatreg_page_seatreg-options .existing-custom-fields').on('click', '.edit-options', function() {
    var selectId = $(this).data('select-id');
    var selectElement = $('#' + selectId);
    var options = selectElement.find('option');

    // Create a dialog element
    var dialog = document.createElement('dialog');
    dialog.innerHTML = `
        <h2>Edit Options</h2>
        <ul id="options-list" class="mb-0"></ul>
		<p id="error-message" class="text-danger d-none mb-2">You must have at least one option.</p>
		<div class="d-flex">
			<input type="text" id="new-option" placeholder="New option">
			<button id="add-option" class="btn btn-primary ml-2 w-100">Add</button>
		</div>
        <button id="save-options" class="btn btn-success mt-2 w-100">Save Changes and Close</button>
    `;

    function appendOptionRow(optionText) {
        var $row = $('<li class="d-flex"><input type="text"><button class="remove-option btn btn-danger ml-2 w-100">Remove</button></li>');

        $row.find('input').val(optionText);
        $('#options-list', dialog).append($row);
    }

    // Populate the dialog with existing options
    options.each(function() {
        appendOptionRow($(this).text());
    });

    // Add event listeners for adding, removing, and saving options
    dialog.querySelector('#add-option').addEventListener('click', function() {
        var newOptionText = dialog.querySelector('#new-option').value;
        if (newOptionText !== '') {
            appendOptionRow(newOptionText);
            dialog.querySelector('#new-option').value = ''; // Clear the input field
        }
    });

	dialog.addEventListener('click', function(e) {
		if (e.target.classList.contains('remove-option')) {
			var listItems = $('#options-list li', dialog);
			if (listItems.length > 1) {
				$(e.target).closest('li').remove();
			} else {
                $('#error-message', dialog).removeClass('d-none');
                setTimeout(function() {
                    $('#error-message', dialog).addClass('d-none');
                }, 5000);
			}
		}
	});

    dialog.querySelector('#save-options').addEventListener('click', function() {
        var newOptions = [];
        $('#options-list li', dialog).each(function() {
            newOptions.push($(this).find('input').val());
        });

        // Update the select element with new options
        selectElement.empty();
        $.each(newOptions, function(index, option) {
            selectElement.append($('<option>').text(option));
        });

        dialog.close();
		dialog.remove();
    });

    // Show the dialog
    document.body.appendChild(dialog);
    dialog.showModal();

    // Handle closing the dialog
    $(document).on('click', function(e) {
        if (e.target === dialog) {
            dialog.close();
			dialog.remove();
        }
    });
});

$('.seatreg_page_seatreg-options .existing-coupons').on('click', '[data-action="delete-coupon"]', function() {
    $(this).closest('.coupon-box').remove();
});

$('.seatreg_page_seatreg-options .coupon-create [data-action="add-coupon"]').on('click', function() {
    let newCouponCode = $('#new-coupon-code').val().trim();
	let newDiscountAmount = $('#new-coupon-discount').val().trim();
	let couponRegExp = /^[\p{L}\p{N}_-]+$/u;
	let discountRegExp = /^(100|[0-9]{1,2})$/;
	let couponUUID = seatregGenerateUUIDv4();

	if (newCouponCode === '') {
		alertify.error(translator.translate('enterCouponCode'));
		$('#new-coupon-code').focus();

		return;
	}

	if (newCouponCode.length > 20) {
		alertify.error(translator.translate('couponCodeLengthLimitExceeded'));
		$('#new-coupon-code').focus();

		return;
	}

	if(!couponRegExp.test(newCouponCode)) {
		alertify.error(translator.translate('illegalCharactersDetecCouponCode'));
		$('#new-coupon-code').focus();

		return;
	}

	if (newDiscountAmount === '') {
		alertify.error(translator.translate('enterCouponDiscount'));
		$('#new-coupon-discount').focus();

		return;
	}

	if(!discountRegExp.test(newDiscountAmount)) {
		alertify.error(translator.translate('illegalCharactersDetecDiscount'));
		$('#new-coupon-discount').focus();

		return;
	}

	$('.seatreg_page_seatreg-options .existing-coupons').append(
		'<div class="coupon-box" data-uuid="' + couponUUID + '">' +
			'<div class="coupon-box__label">' + translator.translate('couponcode') + ':</div>' +
			'<div class="coupon-box__value"><span data-target="coupon-code">' + newCouponCode + '</span></div>' +
			'<div class="coupon-box__label">' + translator.translate('discount') + ':</div>' +
			'<div class="coupon-box__value">-<span data-target="discount-value">' + newDiscountAmount + '</span></div>' +
			'<div class="coupon-box__actions">' +
				'<button class="btn btn-danger btn-sm" type="button" data-action="delete-coupon"> ' + translator.translate('delete') + ' </button>' +
			'</div>' +
		'</div>'
	);

	$('#new-coupon-code, #new-coupon-discount').val('');
});

function highlight_moved_item(moved_item){
	let css_class = 'custom-container-move-highlight';
	moved_item.addClass(css_class);
	setTimeout(function() {
		moved_item.removeClass(css_class)
	  }, 1500); // 1500ms = 1,5 seconds
	moved_item.focus();
}

function SeatregCustomField(label, type, options, unique = false, optional = false) {
		this.label = label.trim();
		this.type = type;
		this.options = options;
		this.unique = unique;
		this.optional = optional;
}

function SeatregCustomPayment(title, description, paymentId, paymentIcon) {
	this.title = title;
	this.description = description;
	this.paymentId = paymentId;
	this.paymentIcon = paymentIcon;
}

$('#seatreg-settings-form #create-custom-payment').on('click', function() {
	var customFieldTitle = $('#new-custom-payment [data-id="new-custom-payment-title"]').val();
	var customFieldDescription = $('#new-custom-payment [data-id="new-custom-payment-description"]').val();
	var registrationCode = $('#seatreg-settings-form input[name="registration_code"]').val();

	if( customFieldTitle === '' ) {
		alertify.error(translator.translate('enterCustomPaymentTitle'));
		return;
	}
	if( customFieldDescription === '' ) {
		alertify.error(translator.translate('enterCustomPaymentdescription'));
		return;
	}

	$('#custom-payments .existing-custom-payments').append(
		'<div class="custom-payment" data-payment-id="' + generateUniqueString() + '">' +
			'<p>' + translator.translate('title') + '</p>' +
			'<input value="'+ customFieldTitle +'" data-id="custom-payment-title" />' +
			'<p>' + translator.translate('description') + '</p>' +
			'<textarea data-id="custom-payment-description">'+ customFieldDescription +'</textarea>' +
			'<p>' + translator.translate('paymentIcon') + '</p>' +
			'<div>' +
				'<div class="current-custom-payment-icon">' +
				'</div>' +
				'<div class="custom-payment-icon-upload">' +
					'<div class="custom-payment-icon-upload__loading">' +
						'<img src="'+ WP_Seatreg.plugin_dir_url + 'img/ajax_loader_small.gif" alt="Loading...">' +
					'</div>' +
					'<input type="file" name="custom-payment-icon" data-action="custom-payment-icon-upload" data-code="'+ registrationCode +'" />' +
					'<p class="custom-payment-icon-upload__error"></p>' +
				'</div>' +
			'</div>' +
			'<div class="custom-payment__controls">' +
				'<button class="btn btn-danger btn-sm">'+ translator.translate('remove') +'</button>' + 
			'</div>' + 
		'</div>'
	);
});

$('#seatreg-settings-form #custom-payments').on('click', '[data-action="remove-custom-payment"]', function() {
	$(this).closest('.custom-payment').remove();
});

$('#seatreg-settings-form #custom-payments').on('click', '.current-custom-payment-icon__delete', function() {
	var $customPayment = $(this).closest('.custom-payment');
	var registrationCode = $('#seatreg-settings-form input[name="registration_code"]').val();
	var imageName = $(this).siblings('img[data-name]').data('name');

	$customPayment.find('.current-custom-payment-icon__delete').css('display', 'none');
	$customPayment.find('.current-custom-payment-icon__loading').css('display', 'block');
	var promise = seaterg_admin_ajax('seatreg_remove_custom_payment_img', registrationCode, imageName);

	promise.done(function() {
		$customPayment.find('.current-custom-payment-icon__loading').css('display', '');
		$customPayment.find('.current-custom-payment-icon__delete').css('display', 'block');
		$customPayment.find('.current-custom-payment-icon').empty();
		$customPayment.find('.custom-payment-icon-upload').css('display', 'flex');
	});
	
	promise.fail = seatreg_admin_ajax_error;
});

$('#seatreg-settings-form #custom-payments').on('change', '[data-action="custom-payment-icon-upload"]', function() {
	var $this = $(this);
	var $customPayment = $this.closest('.custom-payment');
	var regCode = $this.data('code');
	var file = $this[0].files[0];
	var $loading = $this.siblings('.custom-payment-icon-upload__loading');
	$loading.css('display', 'block');
	var promise = seatreg_upload_custom_payment_icon(regCode, file);
	
	promise.always(function() {
		$loading.css('display', '');
	});
	promise.done(function(data) {
		var resp = JSON.parse(data);
		$this.val(null);

		if(resp.type === 'ok') {
			var paymentLogoUrl = WP_Seatreg.uploads_url + '/custom_payment_icons/' + regCode + '/' + resp.data;
			$customPayment.find('.custom-payment-icon-upload').css('display', 'none');

			$customPayment.find('.current-custom-payment-icon').append(
				'<image class="current-custom-payment-icon__img" src="'+ paymentLogoUrl +'" data-name="'+ resp.data +'"/>' +
				'<i class="fa fa-times-circle current-custom-payment-icon__delete"></i>' +
				'<img class="current-custom-payment-icon__loading" src="'+ WP_Seatreg.plugin_dir_url + 'img/ajax_loader_small.gif" alt="Loading..." />'
				);
			alertify.success(translator.translate('paymentIconUploaded'));
		}else {
			alertify.error(resp.text);
		}
	});
	promise.fail = seatreg_admin_ajax_error;
});

var seatregBookingPdfLogoFrame = null;

$('#seatreg-settings-form').on('click', '[data-action="booking-pdf-logo-select"]', function(e) {
	e.preventDefault();
	var $group = $(this).closest('.form-group');

	if(seatregBookingPdfLogoFrame) {
		seatregBookingPdfLogoFrame.off('select');
	}

	seatregBookingPdfLogoFrame = wp.media({
		multiple: false,
		library: { type: 'image' }
	});

	seatregBookingPdfLogoFrame.on('select', function() {
		var attachment = seatregBookingPdfLogoFrame.state().get('selection').first().toJSON();
		var previewUrl = (attachment.sizes && attachment.sizes.medium) ? attachment.sizes.medium.url : attachment.url;

		$group.find('input[name="booking-pdf-logo-id"]').val(attachment.id);
		$group.find('.booking-pdf-logo__preview').attr('src', previewUrl).css('display', '');
		$group.find('[data-action="booking-pdf-logo-remove"]').css('display', '');
	});

	seatregBookingPdfLogoFrame.open();
});

$('#seatreg-settings-form').on('click', '[data-action="booking-pdf-logo-remove"]', function(e) {
	e.preventDefault();
	var $group = $(this).closest('.form-group');

	$group.find('input[name="booking-pdf-logo-id"]').val('');
	$group.find('.booking-pdf-logo__preview').attr('src', '').css('display', 'none');
	$(this).css('display', 'none');
});


$('#seatreg-settings-form #public-api-tokens').on('click', '.remove-token', function() {
	var tokenBox = $(this).closest('.token-box');
	var code = $('input[name="registration_code"]').val();
	var token = $(this).closest('.token-box').data('token');

	if( window.confirm(translator.translate('areYouSure')) ) {
		var promise = seaterg_admin_ajax2('seatreg_delete_api_token', code, {
			'api-token': token,
		});

		promise.done(function(data) {
			if(data.success === true) {
				tokenBox.remove();
				alertify.success(translator.translate('tokenRemoved'));
			}else {
				alertify.error(translator.translate('somethingWentWrong'));
			}
		});
		promise.fail = seatreg_admin_ajax_error;
	}
});

$('#seatreg-settings-form #public-api-tokens').on('click', '.toggle-token', function(e) {
	e.preventDefault();
	$tokenBox = $(this).closest('.token-box');
	$token = $tokenBox.find('.token');

	if( $token.text().includes('●') ) {
		$token.text($tokenBox.data('token'));
		$(this).text('Hide token');
	}else {
		$token.text($tokenBox.data('token-hidden'));
		$(this).text('Show token');
	}
});

//The setup check runs against the saved settings, so it is only offered when the PayPal fields are unchanged
var seatregPayPalFieldsSelector = '#paypal-rest, #paypal-client-id, #paypal-client-secret, #payment-mark-confirmed-paypal-rest, #paypal-rest-sandbox-mode';
var seatregPayPalCheckInProgress = false;
var seatregPayPalCheckBlocked = false;
var seatregPayPalSavedValues = {};

function seatregPayPalFieldValue($field) {
	return $field.is(':checkbox') ? $field.is(':checked') : $field.val();
}

function seatregPayPalSettingsDirty() {
	var dirty = false;

	$(seatregPayPalFieldsSelector).each(function() {
		var $field = $(this);

		if(seatregPayPalFieldValue($field) !== seatregPayPalSavedValues[$field.attr('id')]) {
			dirty = true;
		}
	});

	return dirty;
}

function seatregUpdatePayPalCheckButtonState() {
	var paymentsOff = seatregPayPalSavedValues['paypal-rest'] !== true;
	var dirty = seatregPayPalSettingsDirty();

	$('#check-paypal-webhook').prop('disabled', seatregPayPalCheckBlocked || seatregPayPalCheckInProgress || paymentsOff || dirty);
	$('#paypal-webhook-check-off').toggle(!seatregPayPalCheckBlocked && paymentsOff);
	$('#paypal-webhook-check-unsaved').toggle(!seatregPayPalCheckBlocked && !paymentsOff && !seatregPayPalCheckInProgress && dirty);
}

if($('#check-paypal-webhook').length) {
	//The server disables the button when the check can not work at all, that has to stay
	seatregPayPalCheckBlocked = $('#check-paypal-webhook').prop('disabled');

	$(seatregPayPalFieldsSelector).each(function() {
		var $field = $(this);
		seatregPayPalSavedValues[$field.attr('id')] = seatregPayPalFieldValue($field);
	});
	seatregUpdatePayPalCheckButtonState();
}

$('#seatreg-settings-form').on('change input', seatregPayPalFieldsSelector, function() {
	seatregUpdatePayPalCheckButtonState();

	if(seatregPayPalSettingsDirty()) {
		$('#paypal-webhook-check-result').empty();
	}
});

$('#seatreg-settings-form #check-paypal-webhook').on('click', function(e) {
	e.preventDefault();
	var $this = $(this);
	var code = $this.data('registration-code');
	var $result = $('#paypal-webhook-check-result');

	seatregPayPalCheckInProgress = true;
	seatregUpdatePayPalCheckButtonState();
	$this.text(translator.translate('checkingWebhook'));
	$result.empty();

	var promise = seaterg_admin_ajax('seatreg_check_paypal_webhook', code);
	promise.done(function(data) {
		seatregPayPalCheckInProgress = false;
		seatregUpdatePayPalCheckButtonState();
		$this.text(translator.translate('checkWebhook'));

		var response = data._response;

		if(!response || response.type !== 'ok') {
			$result.append(
				$('<div class="alert alert-primary" role="alert"></div>')
					.text((response && response.text) || translator.translate('somethingWentWrong'))
			);

			return;
		}

		var $list = $('<ul class="webhook-check-list"></ul>');
		response.data.checks.forEach(function(check) {
			var $item = $('<li></li>')
				.addClass(check.ok ? 'webhook-check-ok' : 'webhook-check-failed')
				.text((check.ok ? '✓ ' : '✗ ') + check.label);

			if(check.detail) {
				$item.append( $('<span class="webhook-check-detail"></span>').text(' (' + check.detail + ')') );
			}

			$list.append($item);
		});
		$result.append($list);

		if(response.data.ok) {
			alertify.success(translator.translate('webhookCheckOk'));
		}else {
			alertify.error(translator.translate('webhookCheckProblems'));
		}
	});
	promise.fail(function() {
		seatregPayPalCheckInProgress = false;
		seatregUpdatePayPalCheckButtonState();
		$this.text(translator.translate('checkWebhook'));
		alertify.error(translator.translate('somethingWentWrong'));
	});
});

//The setup check runs against the saved settings, so it is only offered when the Stripe fields are unchanged
var seatregStripeFieldsSelector = '#stripe, #stripe-api-key, #payment-mark-confirmed-stripe';
var seatregStripeCheckInProgress = false;
var seatregStripeSavedValues = {};

function seatregStripeFieldValue($field) {
	return $field.is(':checkbox') ? $field.is(':checked') : $field.val();
}

function seatregStripeSettingsDirty() {
	var dirty = false;

	$(seatregStripeFieldsSelector).each(function() {
		var $field = $(this);

		if(seatregStripeFieldValue($field) !== seatregStripeSavedValues[$field.attr('id')]) {
			dirty = true;
		}
	});

	return dirty;
}

function seatregUpdateStripeCheckButtonState() {
	var paymentsOff = seatregStripeSavedValues['stripe'] !== true;
	var dirty = seatregStripeSettingsDirty();

	$('#check-stripe-webhook').prop('disabled', seatregStripeCheckInProgress || paymentsOff || dirty);
	$('#stripe-webhook-check-off').toggle(paymentsOff);
	$('#stripe-webhook-check-unsaved').toggle(!paymentsOff && !seatregStripeCheckInProgress && dirty);
}

if($('#check-stripe-webhook').length) {
	$(seatregStripeFieldsSelector).each(function() {
		var $field = $(this);
		seatregStripeSavedValues[$field.attr('id')] = seatregStripeFieldValue($field);
	});
	seatregUpdateStripeCheckButtonState();
}

$('#seatreg-settings-form').on('change input', seatregStripeFieldsSelector, function() {
	seatregUpdateStripeCheckButtonState();

	if(seatregStripeSettingsDirty()) {
		$('#stripe-webhook-check-result').empty();
	}
});

$('#seatreg-settings-form #check-stripe-webhook').on('click', function(e) {
	e.preventDefault();
	var $this = $(this);
	var code = $this.data('registration-code');
	var $result = $('#stripe-webhook-check-result');

	seatregStripeCheckInProgress = true;
	seatregUpdateStripeCheckButtonState();
	$this.text(translator.translate('checkingWebhook'));
	$result.empty();

	var promise = seaterg_admin_ajax('seatreg_check_stripe_webhook', code);
	promise.done(function(data) {
		seatregStripeCheckInProgress = false;
		seatregUpdateStripeCheckButtonState();
		$this.text(translator.translate('checkWebhook'));

		var response = data._response;

		if(!response || response.type !== 'ok') {
			$result.append(
				$('<div class="alert alert-primary" role="alert"></div>')
					.text((response && response.text) || translator.translate('somethingWentWrong'))
			);

			return;
		}

		var $list = $('<ul class="webhook-check-list"></ul>');
		response.data.checks.forEach(function(check) {
			var $item = $('<li></li>')
				.addClass(check.ok ? 'webhook-check-ok' : 'webhook-check-failed')
				.text((check.ok ? '✓ ' : '✗ ') + check.label);

			if(check.detail) {
				$item.append( $('<span class="webhook-check-detail"></span>').text(' (' + check.detail + ')') );
			}

			$list.append($item);
		});
		$result.append($list);

		if(response.data.ok) {
			alertify.success(translator.translate('stripeWebhookCheckOk'));
		}else {
			alertify.error(translator.translate('stripeWebhookCheckProblems'));
		}
	});
	promise.fail(function() {
		seatregStripeCheckInProgress = false;
		seatregUpdateStripeCheckButtonState();
		$this.text(translator.translate('checkWebhook'));
		alertify.error(translator.translate('somethingWentWrong'));
	});
});

$('#seatreg-settings-form #create-api-token').on('click', function(e) {
	e.preventDefault();
	var code = $('input[name="registration_code"]').val();
	var $this = $(this);
	$this.text(translator.translate('loading'));

	var promise = seaterg_admin_ajax2('seatreg_create_api_token', code);
	promise.done(function(data) {
		$this.text(translator.translate('createApiToken'));
		if(data.success === true) {
			var token = data.data.token;
			var hiddenToken = data.data.hiddenToken;

			$('#public-api-tokens').append(
				'<div class="token-box" data-token="'+ token +'" data-token-hidden="'+ hiddenToken +'">' +
					'<div class="token">'+ hiddenToken +'</div>' +
					'<button class="btn btn-default btn-sm toggle-token" type="button">Show token</button>' +
					'<div class="token-actions"><i class="fa fa-times-circle remove-token"></i></div>' +
				'</div>'
			);
			alertify.success(translator.translate('tokenCreated'));
		}else {
			alertify.error(translator.translate('somethingWentWrong'));
		}
	});
	promise.fail = seatreg_admin_ajax_error;
});

$('#seatreg-settings-submit').on('click', function(e) {
	var customFieldArray = [];
	var customPayments = [];
	var coupons = [];
	var currencyCode = $('#paypal-currency-code').val();

	if($('#stripe').is(":checked")) {
		if($('#stripe-api-key').val() === "" && $('#stripe-api-key').data('secret-stored') !== 1) {
			e.preventDefault();
			alertify.error(translator.translate('pleaseEnterStripeApiKey'));

			return true;
		}
		if(currencyCode === "") {
			e.preventDefault();
			alertify.error(translator.translate('pleaseEnterPayPalCurrencyCode'));

			return true;
		}

		if(!validateCurrencyCode(currencyCode)) {
			e.preventDefault();
			alertify.error(translator.translate('currencyCodeNotCorrect'));

			return true;
		}
	}

	if( $('#stripe-api-key').val() !== "" && !$('#stripe-api-key').val().startsWith('sk') ) {
		e.preventDefault();
		alertify.error(translator.translate('pleaseProvideStripeApiSecretKey'));

		return true;
	}

	if($('#nano-payments').is(":checked")) {
		if( !/^(?:nano|xrb)_[13][13-9a-km-uw-z]{59}$/.test( $('#nano-address').val().trim() ) ) {
			e.preventDefault();
			alertify.error(translator.translate('pleaseEnterNanoAddress'));

			return true;
		}
		if($('#nano-node-url').val().trim() === "") {
			e.preventDefault();
			alertify.error(translator.translate('pleaseEnterNanoNodeUrl'));

			return true;
		}
		if(currencyCode === "") {
			e.preventDefault();
			alertify.error(translator.translate('pleaseEnterPayPalCurrencyCode'));

			return true;
		}
		if(!validateCurrencyCode(currencyCode)) {
			e.preventDefault();
			alertify.error(translator.translate('currencyCodeNotCorrect'));

			return true;
		}
	}

	if( $('#email-from').val() !== '' && !/^\S+@\S+$/.test( $('#email-from').val() ) ) {
		e.preventDefault();
		alertify.error(translator.translate('emailFromNotCorrect'));

		return true;
	}

	if($('#paypal-rest').is(":checked")) {
		if($('#paypal-client-id').val() === "") {
			e.preventDefault();
			alertify.error(translator.translate('pleaseEnterPayPalClientId'));

			return true;
		}
		//An empty client secret field keeps the already saved secret, so it is only required when nothing is saved yet
		if($('#paypal-client-secret').val() === "" && $('#paypal-client-secret').data('secret-stored') !== 1) {
			e.preventDefault();
			alertify.error(translator.translate('pleaseEnterPayPalClientSecret'));

			return true;
		}
		if(currencyCode === "") {
			e.preventDefault();
			alertify.error(translator.translate('pleaseEnterPayPalCurrencyCode'));

			return true;
		}
		if(!validateCurrencyCode(currencyCode)) {
			e.preventDefault();
			alertify.error(translator.translate('currencyCodeNotCorrect'));

			return true;
		}
	}

	if($('#paypal').is(":checked")) {
		if($('#paypal-business-email').val() === "") {
			e.preventDefault();
			alertify.error(translator.translate('pleaseEnterPayPalBusinessEmail'));

			return true;
		}
		if($('#paypal-button-id').val() === "") {
			e.preventDefault();
			alertify.error(translator.translate('pleaseEnterPayPalButtonId'));

			return true;
		}
		if(currencyCode === "") {
			e.preventDefault();
			alertify.error(translator.translate('pleaseEnterPayPalCurrencyCode'));

			return true;
		}
		if(!validateCurrencyCode(currencyCode)) {
			e.preventDefault();
			alertify.error(translator.translate('currencyCodeNotCorrect'));

			return true;
		}
	}

	if($('#woocommerce-payments').is(":checked")) {
		if(currencyCode === "") {
			e.preventDefault();
			alertify.error(translator.translate('pleaseEnterPayPalCurrencyCode'));

			return true;
		}
		if(!validateCurrencyCode(currencyCode)) {
			e.preventDefault();
			alertify.error(translator.translate('currencyCodeNotCorrect'));

			return true;
		}
	}

	if($('#approved-booking-email-template').val()) {
		if($('#approved-booking-email-template').val().indexOf('[status-link]') === -1) {
			e.preventDefault();
			alertify.error(translator.translate('emailTemplateNotCorrect'));

			return true;
		}
	}

	if($('#pendin-booking-email-template').val()) {
		if($('#pendin-booking-email-template').val().indexOf('[status-link]') === -1) {
			e.preventDefault();
			alertify.error(translator.translate('emailTemplateNotCorrect'));

			return true;
		}
	}

	if($('#email-verification-template').val()) {
		if($('#email-verification-template').val().indexOf('[verification-link]') === -1) {
			e.preventDefault();
			alertify.error(translator.translate('emailTemplateNotCorrect'));

			return true;
		}
	}

	$('#seatreg-settings-form .custom-container').each(function() {
 			if($(this).attr('data-type') != 'sel') {
				var isUnique = $(this).find('.unique-input').is(':checked');
				var isOptional = $(this).find('.optional-input').is(':checked');

 				customFieldArray.push(new SeatregCustomField($(this).find('.l-text').text(), $(this).attr('data-type'), [], isUnique, isOptional));
 			}else {
 				var optArr = [];

 				$(this).find('option').each(function() {
 					optArr.push($(this).text());
				 });
				 
 				customFieldArray.push(new SeatregCustomField($(this).find('.l-text').text(), $(this).attr('data-type'), optArr));
 			}	
 	}); 
 	$('#custom-fields').val(JSON.stringify( customFieldArray) );  //set #custom-fields hidden input value

	$('#seatreg-settings-form .existing-coupons .coupon-box').each(function() {
		let couponCode = $(this).find('[data-target="coupon-code"]').text().trim();
		let discountValue = $(this).find('[data-target="discount-value"]').text().trim();
		let couponUUID = $(this).data('uuid');

 		coupons.push({
			couponCode: couponCode,
			discountValue: discountValue,
			couponUUID: couponUUID
		});
 	});

	$('#coupon-management input[name="coupons"]').val(JSON.stringify( coupons ));

	$('#seatreg-settings-form .existing-custom-payments .custom-payment').each(function() {
		var paymentIcon = $(this).find('.current-custom-payment-icon img').length ? $(this).find('.current-custom-payment-icon img').data('name') : null;

		customPayments.push(new SeatregCustomPayment( 
			$(this).find('[data-id="custom-payment-title"]').val(),
			$(this).find('[data-id="custom-payment-description"]').val(),
			$(this).data('payment-id'),
			paymentIcon
		));
	});
	$('#custom-payments input[name="custom-payments"]').val(JSON.stringify( customPayments ));
});

$('#seatreg-send-test-email').on('click', function(e) {
	e.preventDefault();
	var enteredEmail = $('#test-email-address').val();
	var emailReg = /^\S+@\S+$/;

	if(!emailReg.test(enteredEmail)) {
		alertify.error(translator.translate('emailNotCorrect'));
		$('#test-email-address').focus();

		return false;
	}else {
		var $sendTestEmailBtn = $('#seatreg-send-test-email');
		var btnText = $sendTestEmailBtn.val();	
		var enteredEmail = $('#test-email-address').val();
		var promise = seatreg_send_test_email(enteredEmail);
		$sendTestEmailBtn.val(translator.translate('pealseWait'));

		promise.done(function(data) {
			$sendTestEmailBtn.val(btnText);

			if(data._response.type === 'error') {
				alertify.error(translator.translate('emailSendingFailed'));
			}else {
				alertify.success(translator.translate('checkEmailAddress'));
			}
		});
	}
});

function initTooltips() {
	$('.seatreg-ui-tooltip').tooltip();
}
initTooltips();

/*
	============================================
		Booking flow summary (settings page)
	============================================
*/

// Appends a titled, bulleted group to the summary box (skipped when it has no items).
function seatregAppendFlowGroup($box, title, items) {
	if (!items.length) {
		return;
	}

	var jumpTitle = translator.translate('flowJumpToSetting');
	var $group = $('<div class="flow-group"></div>');
	$('<div class="flow-group__title"></div>').text(title).appendTo($group);
	var $list = $('<ul class="flow-group__list"></ul>');
	items.forEach(function(item) {
		var $li = $('<li></li>').text(item.text);
		if (item.target) {
			$('<a class="flow-jump" href="#"></a>')
				.attr('data-target', item.target)
				.attr('title', jumpTitle)
				.attr('aria-label', jumpTitle)
				.html('<i class="fa fa-cog" aria-hidden="true"></i>')
				.appendTo($li);
		}
		$li.appendTo($list);
	});
	$list.appendTo($group);
	$box.append($group);
}

function seatregRenderBookingFlowSummary() {
	var $box = $('#booking-flow-summary');

	if (!$box.length) {
		return;
	}

	var $form = $('#seatreg-settings-form');
	var t = function(key) {
		return translator.translate(key);
	};

	// Registration closed short-circuits the whole flow.
	if (!$form.find('#registration-status').is(':checked')) {
		var closedText = t('flowClosed');
		var closeReason = ($form.find('#registration-close-reason').val() || '').trim();
		if (closeReason !== '') {
			closedText += ' ' + seatregFormat(t('flowClosedReason'), [closeReason]);
		}
		$box.text(closedText);

		return;
	}

	// The summary follows the form as it is typed, so it reads the noun fields rather than the
	// saved nouns, and falls back to the checkbox the same way the server does.
	var typedSingular = ($form.find('#seat-noun-singular').val() || '').trim();
	var typedPlural = ($form.find('#seat-noun-plural').val() || '').trim();
	var renamed = typedSingular !== '' && typedPlural !== '';
	var usingSeats = $form.find('#using-seats').is(':checked');
	var nounSingular = renamed ? typedSingular : (usingSeats ? t('flowSeatSingular') : t('flowPlaceSingular'));
	var nounPlural = renamed ? typedPlural : (usingSeats ? t('flowSeatPlural') : t('flowPlacePlural'));
	var nouns = {
		gender: renamed ? $form.find('#seat-noun-gender').val() : (usingSeats ? t('flowSeatGender') : t('flowPlaceGender'))
	};
	var agreeing = function(key) {
		return seatregAgree(t(key), nouns);
	};

	// Each item carries its sentence and the selector of the setting it describes (for the jump link).
	var item = function(text, target) {
		return { text: text, target: target || null };
	};

	// Sentences are collected into three ordered groups for the bulleted summary.
	var beforeBooking = [];
	var makingBooking = [];
	var afterBooking = [];

	// Payment detection (mirrors SeatregPaymentRepository::hasPaymentEnabled). The cart's
	// coupon box and the payment step only appear when a payment method is enabled.
	var paypalRestEnabled = $form.find('#paypal-rest').is(':checked');
	var paypalEnabled = $form.find('#paypal').is(':checked');
	var stripeEnabled = $form.find('#stripe').is(':checked');
	var nanoEnabled = $form.find('#nano-payments').is(':checked');
	var paymentsEnabled = paypalRestEnabled || paypalEnabled || stripeEnabled || nanoEnabled ||
		$form.find('.existing-custom-payments .custom-payment').length > 0;

	// --- Before booking: access & availability ---
	if (($form.find('#registration-password').val() || '').trim() !== '') {
		beforeBooking.push(item(t('flowPassword'), '#registration-password'));
	}
	// Per-WordPress-user limits only act as a real gate when login is required.
	if ($form.find('#require-wp-login').is(':checked')) {
		beforeBooking.push(item(t('flowRequireLogin'), '#require-wp-login'));

		var wpBookingLimit = parseInt($form.find('#wp-user-booking-limit').val(), 10);
		if (!isNaN(wpBookingLimit) && wpBookingLimit > 0) {
			beforeBooking.push(item(seatregFormat(agreeing('flowWpBookingLimit'), [wpBookingLimit, nounPlural]), '#wp-user-booking-limit'));
		}
		var wpSeatLimit = parseInt($form.find('#wp-user-bookings-seat-limit').val(), 10);
		if (!isNaN(wpSeatLimit) && wpSeatLimit > 0) {
			beforeBooking.push(item(seatregFormat(t('flowWpSeatLimit'), [wpSeatLimit, nounPlural]), '#wp-user-bookings-seat-limit'));
		}
	}

	// Scheduled availability window (independent of calendar mode). The hidden inputs hold unix timestamps.
	var hasStartDate = ($form.find('#start-timestamp').val() || '').trim() !== '';
	var hasEndDate = ($form.find('#end-timestamp').val() || '').trim() !== '';
	if (hasStartDate && hasEndDate) {
		beforeBooking.push(item(t('flowDateWindowBoth'), '#registration-start-timestamp'));
	} else if (hasStartDate) {
		beforeBooking.push(item(t('flowDateWindowStart'), '#registration-start-timestamp'));
	} else if (hasEndDate) {
		beforeBooking.push(item(t('flowDateWindowEnd'), '#registration-end-timestamp'));
	}

	// Scheduled time-of-day window, enforced each day (separate from the date window above).
	var hasStartTime = ($form.find('#registration-start-time').val() || '').trim() !== '';
	var hasEndTime = ($form.find('#registration-end-time').val() || '').trim() !== '';
	if (hasStartTime && hasEndTime) {
		beforeBooking.push(item(t('flowTimeWindowBoth'), '#registration-start-time'));
	} else if (hasStartTime) {
		beforeBooking.push(item(t('flowTimeWindowStart'), '#registration-start-time'));
	} else if (hasEndTime) {
		beforeBooking.push(item(t('flowTimeWindowEnd'), '#registration-end-time'));
	}

	// Calendar mode (bookings are made per day, optionally limited to opened dates)
	if ($form.find('#using-calendar').is(':checked')) {
		beforeBooking.push(item(t('flowCalendar'), '#using-calendar'));
		if (($form.find('#calendar-dates').val() || '').trim() !== '') {
			beforeBooking.push(item(t('flowCalendarDates'), '#calendar-dates'));
		}
	}

	// --- Making a booking: selection & checkout ---
	var maxSeats = parseInt($form.find('#registration-max-seats').val(), 10);
	if (!isNaN(maxSeats) && maxSeats > 0) {
		makingBooking.push(item(seatregFormat(agreeing('flowSelectMax'), [nounPlural, maxSeats]), '#registration-max-seats'));
	} else {
		makingBooking.push(item(seatregFormat(agreeing('flowSelect'), [nounPlural]), '#using-seats'));
	}
	// Booking data shown publicly on the map for already-booked seats/places.
	var shownBookingDetails = [];
	$form.find('input[name="show-booking-data-registration[]"]:checked').each(function() {
		var value = $(this).val();
		shownBookingDetails.push(value === 'name' ? t('flowShowBookingDataFullName') : value);
	});
	if (shownBookingDetails.length > 0) {
		makingBooking.push(item(seatregFormat(agreeing('flowShowBookingData'), [nounPlural, shownBookingDetails.join(', ')]), 'input[name="show-booking-data-registration[]"]'));
	}
	if ($form.find('#automatic-booking-confirm-dialog').is(':checked')) {
		makingBooking.push(item(seatregFormat(agreeing('flowAutoDialog'), [nounSingular]), '#automatic-booking-confirm-dialog'));
	} else {
		makingBooking.push(item(seatregFormat(agreeing('flowManualDialog'), [nounPlural]), '#automatic-booking-confirm-dialog'));
	}
	// Coupons are applied in the cart (only shown when payment is enabled) before entering details.
	if (paymentsEnabled && $form.find('.existing-coupons .coupon-box').length > 0) {
		makingBooking.push(item(t('flowCoupons'), '#coupon-management'));
	}
	if ($form.find('#one-person-checkout').is(':checked')) {
		makingBooking.push(item(seatregFormat(agreeing('flowOnePersonCheckout'), [nounSingular]), '#one-person-checkout'));
	} else {
		makingBooking.push(item(seatregFormat(agreeing('flowPerSeatCheckout'), [nounSingular]), '#one-person-checkout'));
	}
	if ($form.find('#require-name').is(':checked')) {
		makingBooking.push(item(t('flowRequireName'), '#require-name'));
	}
	if ($form.find('#gmail-required').is(':checked')) {
		makingBooking.push(item(t('flowGmailRequired'), '#gmail-required'));
	}
	var emailLimit = parseInt($form.find('#bookings-email-limit').val(), 10);
	if (!isNaN(emailLimit) && emailLimit > 0) {
		makingBooking.push(item(seatregFormat(agreeing('flowEmailLimit'), [emailLimit, nounPlural]), '#bookings-email-limit'));
	}
	var $customFields = $form.find('.existing-custom-fields .custom-container');
	if ($customFields.length > 0) {
		makingBooking.push(item(t('flowCustomFields'), '.user-custom-field-options'));
		if ($customFields.find('.optional-input:checked').length > 0) {
			makingBooking.push(item(t('flowCustomFieldsOptional'), '.user-custom-field-options'));
		}
		if ($customFields.find('.unique-input:checked').length > 0) {
			makingBooking.push(item(t('flowCustomFieldsUnique'), '.user-custom-field-options'));
		}
	}

	// --- After submitting: verification, approval, payment ---
	var emailVerification = $form.find('#email-confirm').is(':checked');
	if (emailVerification) {
		afterBooking.push(item(t('flowEmailVerify'), '#email-confirm'));
	}
	// The status page is inherent to every booking, so it has no related setting to jump to.
	afterBooking.push(item(t('flowStatusPage'), null));
	// Booking PDF (with QR code) on the status page. The toggles only render when the gd extension is available.
	var pdfPending = $form.find('#show-pending-booking-pdf').is(':checked');
	var pdfApproved = $form.find('#show-approved-booking-pdf').is(':checked');
	if (pdfPending && pdfApproved) {
		afterBooking.push(item(t('flowBookingPdfBoth'), '#show-pending-booking-pdf'));
	} else if (pdfPending) {
		afterBooking.push(item(t('flowBookingPdfPending'), '#show-pending-booking-pdf'));
	} else if (pdfApproved) {
		afterBooking.push(item(t('flowBookingPdfApproved'), '#show-approved-booking-pdf'));
	}
	if ($form.find('#use-pending').is(':checked')) {
		afterBooking.push(item(t('flowPending'), '#use-pending'));

		if ($form.find('#booker-pending-booking-notification').is(':checked')) {
			afterBooking.push(item(t('flowBookerPendingNotification'), '#booker-pending-booking-notification'));
		}
		var pendingExpiration = parseInt($form.find('#pending-expiration').val(), 10);
		if (!isNaN(pendingExpiration) && pendingExpiration > 0) {
			var expirationText = seatregFormat(t('flowPendingExpiration'), [pendingExpiration]);

			// Payment statuses that don't block deletion of an expired pending booking.
			var deletableStatusLabels = [];
			$form.find('input[name="pending-expiration-payment-statuses[]"]:checked').each(function() {
				deletableStatusLabels.push($(this).closest('label').text().trim());
			});
			if (deletableStatusLabels.length > 0) {
				expirationText += ' ' + seatregFormat(t('flowPendingExpirationStatuses'), [deletableStatusLabels.join(', ')]);
			}

			afterBooking.push(item(expirationText, '#pending-expiration'));
		}

		// A completed payment can auto-approve a pending booking (per payment method).
		var paypalRestAutoApprove = paypalRestEnabled && $form.find('#payment-mark-confirmed-paypal-rest').is(':checked');
		var paypalAutoApprove = paypalEnabled && $form.find('#payment-mark-confirmed').is(':checked');
		var stripeAutoApprove = stripeEnabled && $form.find('#payment-mark-confirmed-stripe').is(':checked');
		var nanoAutoApprove = nanoEnabled && $form.find('#payment-mark-confirmed-nano').is(':checked');
		if (paypalRestAutoApprove || paypalAutoApprove || stripeAutoApprove || nanoAutoApprove) {
			var autoApproveTarget = '#payment-mark-confirmed-nano';

			if (paypalRestAutoApprove) {
				autoApproveTarget = '#payment-mark-confirmed-paypal-rest';
			} else if (paypalAutoApprove) {
				autoApproveTarget = '#payment-mark-confirmed';
			} else if (stripeAutoApprove) {
				autoApproveTarget = '#payment-mark-confirmed-stripe';
			}

			afterBooking.push(item(t('flowPaidAutoApprove'), autoApproveTarget));
		}
	} else {
		afterBooking.push(item(t('flowAutoApproved'), '#use-pending'));
	}

	// Approved booking receipt email (and its optional QR code)
	if ($form.find('#approved-booking-email').is(':checked')) {
		afterBooking.push(item(t('flowApprovedEmail'), '#approved-booking-email'));
		if (($form.find('[name="approved-booking-email-qr-code"]').val() || '') !== '') {
			afterBooking.push(item(t('flowApprovedEmailQr'), '[name="approved-booking-email-qr-code"]'));
		}
	}

	// Payment
	if (paymentsEnabled) {
		var paymentTarget = '#custom-payments';

		if (paypalRestEnabled) {
			paymentTarget = '#paypal-rest';
		} else if (paypalEnabled) {
			paymentTarget = '#paypal';
		} else if (stripeEnabled) {
			paymentTarget = '#stripe';
		} else if (nanoEnabled) {
			paymentTarget = '#nano-payments';
		}

		afterBooking.push(item(t('flowPayment'), paymentTarget));
	}

	// After booking (redirect is ignored by the plugin when email verification is on)
	if (!emailVerification && $form.find('#booking-redirect-status-page').is(':checked')) {
		afterBooking.push(item(t('flowRedirectStatus'), '#booking-redirect-status-page'));
	}

	$box.empty();
	seatregAppendFlowGroup($box, t('flowGroupBefore'), beforeBooking);
	seatregAppendFlowGroup($box, t('flowGroupBooking'), makingBooking);
	seatregAppendFlowGroup($box, t('flowGroupAfter'), afterBooking);
}

// --- Settings tabs -------------------------------------------------------
// The settings form is split into tab panels (all inside the single form, so every field
// still submits). Panels are shown/hidden via a class, and the active tab is remembered
// per registration so a save (which reloads the page) returns to the same tab.
function seatregSettingsTabStorageKey() {
	var code = $('#seatreg-settings-form input[name="registration_code"]').val() || '';
	return 'seatregSettingsTab:' + code;
}

function seatregActivateSettingsTab(tabId) {
	if (!tabId) {
		return;
	}
	var $form = $('#seatreg-settings-form');
	var $tab = $form.find('.settings-tab[data-tab="' + tabId + '"]');
	var $panel = $form.find('.settings-tab-panel[data-tab-panel="' + tabId + '"]');
	if (!$tab.length || !$panel.length) {
		return;
	}

	$form.find('.settings-tab').removeClass('settings-tab--active');
	$form.find('.settings-tab-panel').removeClass('settings-tab-panel--active');
	$tab.addClass('settings-tab--active');
	$panel.addClass('settings-tab-panel--active');

	try {
		window.sessionStorage.setItem(seatregSettingsTabStorageKey(), tabId);
	} catch (err) {}

	// TinyMCE editors initialised while their panel was hidden can render blank until repainted.
	if (window.tinymce) {
		$panel.find('.wp-editor-area').each(function() {
			var editor = window.tinymce.get(this.id);
			if (editor) {
				try {
					editor.execCommand('mceRepaint');
				} catch (err) {}
			}
		});
	}
}

$('#seatreg-settings-form').on('click', '.settings-tab', function() {
	seatregActivateSettingsTab($(this).data('tab'));
});

// Enable/disable the email color pickers based on the "Customize email colors" toggle.
$('#seatreg-settings-form').on('change', '#customize-email-colors', function() {
	var enabled = $(this).is(':checked');
	$('#email-background-color, #email-heading-color, #email-text-color').prop('disabled', !enabled);
});

// Email logo: pick an image from the WordPress media library.
var seatregEmailLogoFrame = null;
$('#seatreg-settings-form').on('click', '#email-logo-select', function(e) {
	e.preventDefault();

	if (seatregEmailLogoFrame) {
		seatregEmailLogoFrame.open();
		return;
	}

	seatregEmailLogoFrame = wp.media({
		title: 'Select email logo',
		library: { type: 'image' },
		button: { text: 'Use as logo' },
		multiple: false
	});

	seatregEmailLogoFrame.on('select', function() {
		var attachment = seatregEmailLogoFrame.state().get('selection').first().toJSON();
		var previewUrl = (attachment.sizes && attachment.sizes.medium) ? attachment.sizes.medium.url : attachment.url;

		$('#email-logo').val(attachment.id);
		$('#email-logo-preview').attr('src', previewUrl).show();
		$('#email-logo-remove').show();
	});

	seatregEmailLogoFrame.open();
});

$('#seatreg-settings-form').on('click', '#email-logo-remove', function(e) {
	e.preventDefault();
	$('#email-logo').val('');
	$('#email-logo-preview').attr('src', '').hide();
	$(this).hide();
});

$('#seatreg-settings-form').on('change', '#customize-page-colors', function() {
	var enabled = $(this).is(':checked');
	$('#page-background-color, #page-heading-color, #page-text-color').prop('disabled', !enabled);
});

$('#seatreg-settings-form').on('change', '#customize-woocommerce-button-colors', function() {
	$('#woocommerce-button-background-color, #woocommerce-button-text-color').prop('disabled', !$(this).is(':checked'));
});

var seatregPageLogoFrame = null;
$('#seatreg-settings-form').on('click', '#page-logo-select', function(e) {
	e.preventDefault();

	if (seatregPageLogoFrame) {
		seatregPageLogoFrame.open();
		return;
	}

	seatregPageLogoFrame = wp.media({
		title: 'Select page logo',
		library: { type: 'image' },
		button: { text: 'Use as logo' },
		multiple: false
	});

	seatregPageLogoFrame.on('select', function() {
		var attachment = seatregPageLogoFrame.state().get('selection').first().toJSON();
		var previewUrl = (attachment.sizes && attachment.sizes.medium) ? attachment.sizes.medium.url : attachment.url;

		$('#page-logo').val(attachment.id);
		$('#page-logo-preview').attr('src', previewUrl).show();
		$('#page-logo-remove').show();
	});

	seatregPageLogoFrame.open();
});

$('#seatreg-settings-form').on('click', '#page-logo-remove', function(e) {
	e.preventDefault();
	$('#page-logo').val('');
	$('#page-logo-preview').attr('src', '').hide();
	$(this).hide();
});

// Restore the last active tab for this registration (defaults to the first tab in the markup).
(function() {
	var savedTab = null;
	try {
		savedTab = window.sessionStorage.getItem(seatregSettingsTabStorageKey());
	} catch (err) {}
	if (savedTab) {
		seatregActivateSettingsTab(savedTab);
	}
})();

$('#seatreg-settings-form').on('change input', function() {
	seatregRenderBookingFlowSummary();
});
// Jump links in the summary scroll to (and briefly highlight) the related setting.
$('#seatreg-settings-form').on('click', '#booking-flow-summary .flow-jump', function(e) {
	e.preventDefault();

	var $target = $($(this).data('target')).first();
	if (!$target.length) {
		return;
	}

	// The setting may live on a different tab, so switch to its panel before scrolling.
	var $panel = $target.closest('.settings-tab-panel');
	if ($panel.length) {
		seatregActivateSettingsTab($panel.data('tab-panel'));
	}

	var $highlight = $target.closest('.form-group');
	if (!$highlight.length) {
		$highlight = $target;
	}
	if ($highlight[0].scrollIntoView) {
		$highlight[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
	}
	$highlight.removeClass('flow-jump-highlight');
	// Force reflow so the animation restarts even on repeated clicks.
	void $highlight[0].offsetWidth;
	$highlight.addClass('flow-jump-highlight');
	// Drop the class once the animation ends, otherwise it re-plays every time the panel is
	// hidden and shown again (switching tabs re-enters the element in the DOM).
	$highlight.one('animationend', function() {
		$highlight.removeClass('flow-jump-highlight');
	});
	if ($target.is(':visible') && $target.is('input, textarea, select')) {
		$target.trigger('focus');
	}
});
// Custom fields, coupons and custom payments are added/removed via clicks (no change/input event), so refresh after the DOM updates.
$('#seatreg-settings-form').on('click', '.apply-custom-field, .existing-custom-fields .remove-cust-item, .coupon-create [data-action="add-coupon"], .existing-coupons [data-action="delete-coupon"], #create-custom-payment, #custom-payments [data-action="remove-custom-payment"]', function() {
	setTimeout(seatregRenderBookingFlowSummary, 0);
});
seatregRenderBookingFlowSummary();

})(jQuery);
