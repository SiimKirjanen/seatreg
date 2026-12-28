<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit();
}

add_action( 'init', 'seatreg_register_block' );
function seatreg_register_block() {
    if( !is_wp_version_compatible(SEATREG_BLOCK_MIN_WP_VERSION) ) {
        return;
    }

    register_block_type( SEATREG_BLOCK_NAME, array(
        'api_version' => 3,
        'title' => __('SeatReg registration', 'seatreg'),
        'description' => __('Shows a registration so visitors can book on this page.', 'seatreg'),
        'category' => 'widgets',
        'keywords' => array(
            __('booking', 'seatreg'),
            __('reservation', 'seatreg'),
            __('seating chart', 'seatreg')
        ),
        'supports' => array(
            'align' => array('wide', 'full'),
            'html' => false
        ),
        'attributes' => array(
            'code' => array('type' => 'string', 'default' => ''),
            'roomUuid' => array('type' => 'string', 'default' => ''),
            'height' => array('type' => 'integer', 'default' => 600),
            'mobileHeight' => array('type' => 'integer'),
            'mobileMaxWidth' => array('type' => 'integer', 'default' => 720)
        ),
        'render_callback' => 'seatreg_render_block'
    ) );
}

function seatreg_render_block( $attributes ) {
    if( $attributes['code'] === '' ) {
        return '';
    }

    $registration = seatreg_shortcode( array(
        'code' => $attributes['code'],
        'room' => seatreg_get_block_room_name( $attributes['code'], $attributes['roomUuid'] ),
        'height' => $attributes['height'],
        'mobile_height' => isset($attributes['mobileHeight']) ? $attributes['mobileHeight'] : '',
        'mobile_max_width' => $attributes['mobileMaxWidth']
    ) );

    return '<div ' . get_block_wrapper_attributes() . '>' . $registration . '</div>';
}

function seatreg_get_block_room_name( $registrationCode, $roomUuid ) {
    $registration = $roomUuid === '' ? null : SeatregRegistrationRepository::getRegistrationByCode($registrationCode);

    if( !$registration ) {
        return '';
    }

    foreach( SeatregLayoutService::getRoomDataFromLayout($registration->registration_layout) as $roomData ) {
        if( $roomData->room->uuid === $roomUuid ) {
            return $roomData->room->name;
        }
    }

    return '';
}

add_action( 'rest_api_init', 'seatreg_register_block_rest_routes' );
function seatreg_register_block_rest_routes() {
    register_rest_route( 'seatreg/v1', '/block/rooms/(?P<code>[a-zA-Z0-9]{10})', array(
        'methods' => 'GET',
        'callback' => 'seatreg_get_block_rooms',
        'permission_callback' => function() {
            return current_user_can('edit_posts');
        }
    ) );
}

function seatreg_get_block_rooms( $request ) {
    $registration = SeatregRegistrationRepository::getRegistrationByCode( $request['code'] );

    if( !$registration || (int) $registration->is_deleted !== 0 ) {
        return new WP_Error( 'seatreg_registration_not_found', __('Registration not found', 'seatreg'), array('status' => 404) );
    }

    $roomNouns = SeatregTerminologyService::getRoomNouns( SeatregOptionsRepository::getOptionsByRegistrationCode($registration->registration_code) );
    $rooms = array_map( function($roomData) {
        return array(
            'uuid' => $roomData->room->uuid,
            'name' => $roomData->room->name
        );
    }, SeatregLayoutService::getRoomDataFromLayout($registration->registration_layout) );

    return rest_ensure_response( array(
        'label' => $roomNouns->singularUpper,
        'rooms' => $rooms
    ) );
}
