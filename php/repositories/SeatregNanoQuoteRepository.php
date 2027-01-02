<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit();
}

class SeatregNanoQuoteRepository {
    public static function getLatestByBookingId($bookingId) {
        global $wpdb;
        global $seatreg_db_table_names;

        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM $seatreg_db_table_names->table_seatreg_nano_quotes
            WHERE booking_id = %s
            ORDER BY id DESC LIMIT 1",
            $bookingId
        ) );
    }

    /**
     *
     * Quotes whose payment may still turn up, with the node of their registration
     *
     * @return array
     *
     */
    public static function getUnpaid() {
        global $wpdb;
        global $seatreg_db_table_names;

        return $wpdb->get_results( $wpdb->prepare(
            "SELECT a.*, b.nano_node_url
            FROM $seatreg_db_table_names->table_seatreg_nano_quotes AS a
            INNER JOIN $seatreg_db_table_names->table_seatreg_options AS b
            ON a.registration_code = b.registration_code
            WHERE a.block_hash IS NULL
            AND a.time_added > %d
            AND b.nano_node_url <> ''",
            time() - SEATREG_NANO_SEARCH_SECONDS
        ) );
    }

    //False when the address already has a quote with this amount
    public static function insert($bookingId, $registrationCode, $address, $amountMicro, $price, $currency) {
        global $wpdb;
        global $seatreg_db_table_names;

        $suppressed = $wpdb->suppress_errors();
        $inserted = $wpdb->insert(
            $seatreg_db_table_names->table_seatreg_nano_quotes,
            array(
                'booking_id' => $bookingId,
                'registration_code' => $registrationCode,
                'address' => $address,
                'amount_micro' => $amountMicro,
                'price' => $price,
                'currency' => $currency,
                'time_added' => time()
            ),
            '%s'
        );
        $wpdb->suppress_errors($suppressed);

        return (bool)$inserted;
    }

    //False when the quote is already paid, or the block has already paid another quote
    public static function setPaid($id, $blockHash) {
        global $wpdb;
        global $seatreg_db_table_names;

        $suppressed = $wpdb->suppress_errors();
        $updated = $wpdb->query( $wpdb->prepare(
            "UPDATE $seatreg_db_table_names->table_seatreg_nano_quotes
            SET block_hash = %s
            WHERE id = %d AND block_hash IS NULL",
            $blockHash,
            $id
        ) );
        $wpdb->suppress_errors($suppressed);

        return $updated === 1;
    }
}
