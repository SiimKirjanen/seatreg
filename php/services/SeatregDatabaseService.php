<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit();
}

class SeatregDatabaseService {
    /**
     *
     * Whether the site runs on SQLite instead of MySQL, as WordPress Playground does
     *
     * @return bool
     *
     */
    public static function isSQLite() {
        return defined('DB_ENGINE') && DB_ENGINE === 'sqlite';
    }
}
