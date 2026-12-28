<?php
// Only the Live Preview blueprint (.wordpress-org/blueprints/blueprint.json) runs this file.

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

function seatreg_demo_box( $x, $y, $overrides ) {
	return array_merge(
		array(
			'legend'      => 'noLegend',
			'xPosition'   => (int) round( $x ),
			'yPosition'   => (int) round( $y ),
			'width'       => 34,
			'height'      => 34,
			'color'       => '#61B329',
			'fontColor'   => '#212529',
			'hoverText'   => 'nohover',
			'canRegister' => 'true',
			'seat'        => 0,
			'status'      => 'noStatus',
			'zIndex'      => 1,
			'price'       => 0,
			'type'        => 'registration-box',
			'input'       => '',
			'inputSize'   => 16,
			'lock'        => false,
			'password'    => '',
			'prefix'      => '',
			'rotation'    => 0,
		),
		$overrides
	);
}

function seatreg_demo_legend( $text ) {
	$colors = array(
		'Stage'      => '#4B5563',
		'VIP'        => '#D4A017',
		'Accessible' => '#2F80ED',
		'Exit'       => '#00703C',
	);

	return array( 'text' => $text, 'color' => $colors[ $text ] );
}

// $x and $y are where the block's first seat goes, and the block turns around that seat.
function seatreg_demo_seats( $x, $y, $rows, $numbers, $rotation = 0, $legend = null ) {
	$cos   = cos( deg2rad( $rotation ) );
	$sin   = sin( deg2rad( $rotation ) );
	$style = $legend ? array( 'legend' => $legend, 'color' => seatreg_demo_legend( $legend )['color'] ) : array();
	$seats = array();

	foreach ( $rows as $row_index => $row ) {
		foreach ( $numbers as $number_index => $number ) {
			$right = $number_index * 44;
			$down  = $row_index * 46;

			$seats[] = seatreg_demo_box(
				$x + $right * $cos - $down * $sin,
				$y + $right * $sin + $down * $cos,
				array_merge( $style, array( 'prefix' => $row, 'seat' => $number, 'rotation' => $rotation ) )
			);
		}
	}

	return $seats;
}

function seatreg_demo_sign( $x, $y, $width, $height, $legend, $font_size, $text_width ) {
	$text_height = (int) round( $font_size * 1.5 );

	return array(
		seatreg_demo_box(
			$x,
			$y,
			array(
				'legend'      => $legend,
				'width'       => $width,
				'height'      => $height,
				'color'       => seatreg_demo_legend( $legend )['color'],
				'canRegister' => 'false',
				'type'        => 'custom-box',
			)
		),
		seatreg_demo_box(
			$x + ( $width - $text_width ) / 2,
			$y + ( $height - $text_height ) / 2,
			array(
				'width'       => $text_width,
				'height'      => $text_height,
				'color'       => 'none',
				'fontColor'   => '#ffffff',
				'canRegister' => 'false',
				'zIndex'      => 2,
				'type'        => 'text-box',
				'input'       => strtoupper( $legend ),
				'inputSize'   => $font_size,
			)
		),
	);
}

function seatreg_demo_room( $id, $name, $width, $height, $legends, $boxes ) {
	return array(
		'skeleton' => array(
			'width'     => 40,
			'height'    => 40,
			'countX'    => 22,
			'countY'    => 20,
			'marginX'   => 10,
			'marginY'   => 10,
			'buildGrid' => 0,
		),
		'room'     => array(
			'id'              => $id,
			'uuid'            => wp_generate_uuid4(),
			'name'            => $name,
			'text'            => '',
			'legends'         => array_map( 'seatreg_demo_legend', $legends ),
			'width'           => $width,
			'height'          => $height,
			'seatCounter'     => count( array_filter( array_column( $boxes, 'seat' ) ) ),
			'backgroundImage' => null,
			'description'     => '',
			'order'           => $id,
		),
		'boxes'    => $boxes,
	);
}

function seatreg_demo_layout() {
	$main_hall = array_merge(
		seatreg_demo_sign( 330, 20, 342, 70, 'Stage', 22, 84 ),
		seatreg_demo_seats( 128, 112, range( 'A', 'E' ), range( 1, 4 ), 20 ),
		seatreg_demo_seats( 330, 130, range( 'A', 'B' ), range( 5, 12 ), 0, 'VIP' ),
		seatreg_demo_seats( 330, 222, range( 'C', 'E' ), range( 5, 12 ) ),
		seatreg_demo_seats( 330, 360, array( 'F' ), array( 1 ), 0, 'Accessible' ),
		seatreg_demo_seats( 374, 360, array( 'F' ), range( 2, 7 ) ),
		seatreg_demo_seats( 638, 360, array( 'F' ), array( 8 ), 0, 'Accessible' ),
		seatreg_demo_seats( 716, 157, range( 'A', 'E' ), range( 13, 16 ), -20 ),
		seatreg_demo_sign( 20, 440, 70, 25, 'Exit', 14, 48 ),
		seatreg_demo_sign( 912, 440, 70, 25, 'Exit', 14, 48 )
	);
	$balcony   = array_merge(
		seatreg_demo_sign( 330, 20, 342, 70, 'Stage', 22, 84 ),
		seatreg_demo_seats( 148, 20, range( 'A', 'C' ), range( 1, 2 ), 0, 'VIP' ),
		seatreg_demo_seats( 776, 20, range( 'A', 'C' ), range( 3, 4 ), 0, 'VIP' ),
		seatreg_demo_seats( 148, 158, range( 'D', 'F' ), range( 1, 2 ) ),
		seatreg_demo_seats( 286, 158, range( 'D', 'F' ), range( 3, 12 ) ),
		seatreg_demo_seats( 776, 158, range( 'D', 'F' ), range( 13, 14 ) ),
		seatreg_demo_sign( 20, 140, 70, 25, 'Exit', 14, 48 ),
		seatreg_demo_sign( 912, 140, 70, 25, 'Exit', 14, 48 )
	);
	$rooms     = array(
		seatreg_demo_room( 1, 'Main hall', 992, 475, array( 'Stage', 'VIP', 'Accessible', 'Exit' ), $main_hall ),
		seatreg_demo_room( 2, 'Balcony', 992, 294, array( 'Stage', 'VIP', 'Exit' ), $balcony ),
	);
	$box_count = 0;

	foreach ( $rooms as &$room ) {
		foreach ( $room['boxes'] as &$box ) {
			$box['id'] = 'b' . ++$box_count;
		}
		unset( $box );
	}
	unset( $room );

	return array(
		'global'   => array(
			'legends'     => $rooms[0]['room']['legends'],
			'roomLocator' => 3,
			'boxCounter'  => $box_count + 1,
			'seatColors'  => array(
				'pending'  => '#FFFF00',
				'approved' => '#FF0000',
				'selected' => '#8E44AD',
			),
		),
		'roomData' => $rooms,
	);
}

function seatreg_demo_bookings() {
	$approved = SEATREG_BOOKING_APPROVED;
	$pending  = SEATREG_BOOKING_PENDING;

	return array(
		array( $approved, 140, 'Main hall', array( 'A7' => 'Emma Carter', 'A8' => 'Noah Carter', 'A9' => 'Lily Carter' ) ),
		array( $approved, 122, 'Main hall', array( 'B6' => 'Sofia Lindgren', 'B7' => 'Erik Lindgren' ) ),
		array( $approved, 98, 'Main hall', array( 'C11' => 'Lucas Meyer', 'C12' => 'Clara Meyer' ) ),
		array( $approved, 90, 'Balcony', array( 'D7' => 'Priya Nair', 'D8' => 'Arjun Nair' ) ),
		array( $approved, 83, 'Balcony', array( 'E9' => 'Henry Walsh', 'E10' => 'Ruth Walsh', 'E11' => 'Owen Walsh' ) ),
		array( $approved, 75, 'Main hall', array( 'C2' => 'Amira Haddad' ) ),
		array( $approved, 62, 'Main hall', array( 'D3' => 'Oliver Novak' ) ),
		array( $approved, 51, 'Main hall', array( 'F3' => 'Grace Murphy' ) ),
		array( $approved, 47, 'Main hall', array( 'E14' => 'Mateo Silva', 'E15' => 'Ines Silva' ) ),
		array( $pending, 26, 'Main hall', array( 'B13' => 'Mia Rossi', 'B14' => 'Leo Rossi', 'B15' => 'Anna Rossi' ) ),
		array( $pending, 14, 'Main hall', array( 'D9' => 'Daniel Okafor', 'D10' => 'Ada Okafor' ) ),
		array( $pending, 9, 'Balcony', array( 'B3' => 'Jonas Berg' ) ),
		array( $pending, 7, 'Balcony', array( 'F5' => 'Elena Petrova', 'F6' => 'Ivan Petrov' ) ),
		array( $pending, 5, 'Main hall', array( 'E6' => 'Hana Sato' ) ),
		array( $pending, 2, 'Main hall', array( 'A2' => 'Maya Cohen' ) ),
	);
}

function seatreg_demo_create() {
	global $wpdb, $seatreg_db_table_names;

	$code        = 'demo000001';
	$layout      = seatreg_demo_layout();
	$layout_json = wp_json_encode( $layout );

	if ( ! SeatregDataValidation::layoutDataIsCorrect( $layout_json )->valid ) {
		return;
	}

	$wpdb->insert(
		$seatreg_db_table_names->table_seatreg,
		array(
			'registration_code'             => $code,
			'registration_name'             => 'Spring Concert (demo)',
			'registration_create_timestamp' => time() - WEEK_IN_SECONDS,
			'registration_layout'           => $layout_json,
		)
	);

	// Playground cannot send email, and a failed one shows the booker an error.
	$wpdb->insert(
		$seatreg_db_table_names->table_seatreg_options,
		array(
			'registration_code'             => $code,
			'seats_at_once'                 => 4,
			'booking_email_confirm'         => 0,
			'notify_new_bookings'           => 0,
			'notify_booker_pending_booking' => 0,
			'send_approved_booking_email'   => 0,
		)
	);

	$room_uuids = array();
	$seat_ids   = array();

	foreach ( $layout['roomData'] as $room ) {
		$room_name                = $room['room']['name'];
		$room_uuids[ $room_name ] = $room['room']['uuid'];

		foreach ( $room['boxes'] as $box ) {
			$seat_ids[ $room_name ][ $box['prefix'] . $box['seat'] ] = $box['id'];
		}
	}

	foreach ( seatreg_demo_bookings() as list( $status, $hours_ago, $room_name, $seats ) ) {
		$booking_id   = SeatregRandomGenerator::generateRandom();
		$conf_code    = SeatregRandomGenerator::generateRandom();
		$booked_at    = time() - $hours_ago * HOUR_IN_SECONDS;
		$booker_email = seatreg_demo_email( reset( $seats ) );

		foreach ( $seats as $seat => $name ) {
			list( $first_name, $last_name ) = explode( ' ', $name );

			$wpdb->insert(
				$seatreg_db_table_names->table_seatreg_bookings,
				array(
					'registration_code'    => $code,
					'first_name'           => $first_name,
					'last_name'            => $last_name,
					'email'                => seatreg_demo_email( $name ),
					'seat_id'              => $seat_ids[ $room_name ][ $seat ],
					'seat_nr'              => $seat,
					'room_uuid'            => $room_uuids[ $room_name ],
					'booking_date'         => $booked_at,
					'booking_confirm_date' => SEATREG_BOOKING_APPROVED === $status ? $booked_at + HOUR_IN_SECONDS : null,
					'custom_field_data'    => '[]',
					'status'               => $status,
					'booking_id'           => $booking_id,
					'conf_code'            => $conf_code,
					'booker_email'         => $booker_email,
					'seat_passwords'       => '{}',
				)
			);
		}
	}
}

function seatreg_demo_email( $name ) {
	return strtolower( str_replace( ' ', '.', $name ) ) . '@example.com';
}

seatreg_demo_create();
