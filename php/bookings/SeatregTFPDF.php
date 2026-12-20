<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once( SEATREG_PLUGIN_FOLDER_DIR . 'php/libs/tfpdf/tfpdf.php' );

class SeatregTFPDF extends tFPDF {
	public function AddFont( $family, $style = '', $file = '', $uni = false ) {
		parent::AddFont( $family, $style, $file, $uni );

		// tFPDF caches the absolute font path, which breaks when the plugin folder moves (e.g. local vs Playground).
		$style = strtoupper( $style );
		$fontKey = strtolower( $family ) . ( 'IB' === $style ? 'BI' : $style );

		if ( $uni && isset( $this->fonts[$fontKey] ) ) {
			$path = $this->fontpath . 'unifont/' . basename( str_replace( '\\', '/', $this->fonts[$fontKey]['ttffile'] ) );
			$this->fonts[$fontKey]['ttffile'] = $path;
			$this->FontFiles[$fontKey]['ttffile'] = $path;
		}
	}

	/**
	 * Sends the PDF to the browser inline.
	 * tFPDF skips the headers when PHP_SAPI is 'cli', which WordPress Playground reports, so we send them ourselves.
	 */
	public function outputInline( $fileName ) {
		$content = $this->Output( 'S' );

		if ( headers_sent( $file, $line ) ) {
			$this->Error( "Some data has already been output, can't send PDF file (output started at $file:$line)" );
		}
		$this->_checkoutput();

		header( 'Content-Type: application/pdf' );
		header( 'Content-Disposition: inline; ' . $this->_httpencode( 'filename', $fileName, true ) );
		header( 'Cache-Control: private, max-age=0, must-revalidate' );
		header( 'Pragma: public' );
		header( 'Content-Length: ' . strlen( $content ) );

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- binary PDF data, escaping would corrupt it
		echo $content;
	}
}
