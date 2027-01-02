<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

require_once( SEATREG_PLUGIN_FOLDER_DIR . 'php/payment/SeatregPaymentBase.php' );

class SeatregNanoPayment extends SeatregPaymentBase {
	private $_quote;
	private $_blockHash;

	public function __construct($currency, $price, $bookingId, $setBookingConfirmed, $registrationCode, $quote, $blockHash) {
		parent::__construct($currency, $price, $bookingId, $setBookingConfirmed, $registrationCode, 'Nano');

		$this->_quote = $quote;
		$this->_blockHash = $blockHash;
	}

	public function run() {
		/* translators: 1: amount of XNO, 2: hash of the Nano block */
		$this->log(sprintf(esc_html__('Received %1$s XNO. Block %2$s', 'seatreg'), SeatregNanoService::formatAmount($this->_quote->amount_micro), $this->_blockHash), SEATREG_PAYMENT_LOG_INFO);

		if( $this->paymentDoneCheck() && $this->currencyAndAmountCheck($this->_quote->currency, $this->_quote->price) ) {
			$this->insertPayment($this->_blockHash);
		}
	}
}
