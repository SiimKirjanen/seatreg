<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit(); 
}

class SeatregPublicApiService {
    private const PUBLIC_BOOKING_FIELDS = array(
        'id',
        'booking_id',
        'status',
        'first_name',
        'last_name',
        'email',
        'booker_email',
        'seat_id',
        'seat_nr',
        'room_uuid',
        'booking_date',
        'booking_confirm_date',
        'custom_field_data',
        'calendar_date',
    );

    /**
     *
     * Validate public API request
     * @param object $request WP_REST_Request
     * @return WP_Error|object Returns WP_Error when validation fails. Returns API token object when validation succeeds
     * 
    */
    public static function validateApiRequest(WP_REST_Request $request) {
        $apiTokenParam = $request->get_param( 'api_token' );
        $pluginVersion = self::getPluginVersion();

        if( !$apiTokenParam ) {
            return new WP_Error( 'no_token', 'Token not provided', array( 'status' => 401 ) );
        }

        $apiToken = SeatregApiTokenRepository::getApiToken($apiTokenParam);

        if( !$apiToken ) {
            return new WP_Error( 'token_not_found', 'Token not valid', array( 'status' => 401 ) );
        }

        if( version_compare($pluginVersion, $_GET['seatreg_api'], '<') ){
            return new WP_Error( 'plugin_version_not_supported', 'The installed version ('. $pluginVersion .') of the plugin is lower than the required version ('. $_GET['seatreg_api'] .')', array( 'status' => 401 ) );
        }

        if( !$apiToken->public_api_enabled ) {
            return new WP_Error( 'public_api_not_enabled', 'SeatReg public API not enabled', array( 'status' => 403 ) );
        }

        return $apiToken;
    }

    public static function echo( WP_REST_Request $request ) {
        return (object) ['message' => SEATREG_API_OK_MESSAGE];
    }

    public static function validateToken( WP_REST_Request $request ) {
        $apiTokenOrError = self::validateApiRequest($request);

        if( is_wp_error( $apiTokenOrError ) ) {
            return $apiTokenOrError;
        }
        return (object) [
            'message' => SEATREG_API_OK_MESSAGE,
            'apiToken' => $apiTokenOrError->api_token,
            'id' => $apiTokenOrError->id,
            'registrationName' => $apiTokenOrError->registration_name
        ];
    }

    public static function getBookings( WP_REST_Request $request ) {
        $apiTokenOrError = self::validateApiRequest($request);

        if( is_wp_error( $apiTokenOrError ) ) {
            return $apiTokenOrError;
        }
        if( empty($_GET['calendar_date']) ) {
            return new WP_Error( 'calendar_date_not_provided', 'Calendar date not provided', array( 'status' => 400 ) );
        }
        $layOut = SeatregRegistrationRepository::getRegistrationLayout($apiTokenOrError->registration_code);
        $options = SeatregOptionsRepository::getOptionsByRegistrationCode($apiTokenOrError->registration_code);
        $calendarDate = $options->using_calendar === '1' ? $_GET['calendar_date'] : null;
        $bookings = SeatregBookingRepository::getConfirmedAndApprovedBookingsByRegistrationCode($apiTokenOrError->registration_code, $calendarDate);

        return (object) [
            'message' => SEATREG_API_OK_MESSAGE,
            'bookings' => self::toPublicBookings($bookings, $layOut->roomData ?? []),
            'options' => (object)[
                'usingCalendar' => $options->using_calendar,
                'calendarDates' => $options->calendar_dates,
            ]
        ];
    }

    public static function getNotificationBookings( WP_REST_Request $request ) {
        $apiTokenOrError = self::validateApiRequest($request);

        if( is_wp_error( $apiTokenOrError ) ) {
            return $apiTokenOrError;
        }
        $layOut = SeatregRegistrationRepository::getRegistrationLayout($apiTokenOrError->registration_code);
        $options = SeatregOptionsRepository::getOptionsByRegistrationCode($apiTokenOrError->registration_code);
        $calendarModeActivated = $options->using_calendar === '1';
        $bookings = [];

        if($calendarModeActivated) {
            $bookings = SeatregBookingRepository::getCalendarModeBookings($apiTokenOrError->registration_code);
        }else {
            $bookings = SeatregBookingRepository::getNormalModeBookings($apiTokenOrError->registration_code);
        }

        return (object) [
            'message' => SEATREG_API_OK_MESSAGE,
            'bookings' => self::toPublicBookings($bookings, $layOut->roomData ?? []),
        ];

    }

    private static function toPublicBookings($bookings, $roomsLayout) {
        return array_map(function($booking) use($roomsLayout) {
            $publicBooking = array_intersect_key( (array)$booking, array_flip(self::PUBLIC_BOOKING_FIELDS) );
            $publicBooking['room_name'] = SeatregRegistrationService::getRoomNameFromLayout($roomsLayout, $booking->room_uuid);

            return (object)$publicBooking;
        }, $bookings);
    }

    public static function insertApiToken($registrationCode, $apiToken) {
        global $seatreg_db_table_names;
	    global $wpdb;

        return $wpdb->insert(
    		$seatreg_db_table_names->table_seatreg_api_tokens,
    		array(
    			'registration_code' => $registrationCode,
                'api_token' => $apiToken
    		),
    		'%s'
    	);
    }

    public static function deleteApiToken($apiToken) {
        global $seatreg_db_table_names;
	    global $wpdb;

        return $wpdb->delete( 
			$seatreg_db_table_names->table_seatreg_api_tokens,
			array('api_token' => $apiToken), 
			'%s'
		);
    }

    public static function getPluginVersion() {
        $mainFilePath = WP_PLUGIN_DIR  . '/seatreg/seatreg.php';
        $pluginData = get_file_data($mainFilePath, array( 'Version' => 'Version' ) );

        return $pluginData['Version'];
    } 
}