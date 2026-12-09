<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit();
}

class SeatregWooCommerceService {
    public static function isActive() {
        return class_exists('WooCommerce') && function_exists('wc_create_order');
    }

    public static function getStoreCurrency() {
        return self::isActive() ? get_woocommerce_currency() : null;
    }

    /**
     *
     * WooCommerce charges in the store currency while the registration has its own currency code.
     * A mismatch would make every payment fail the amount check, so the option is only offered when
     * the two are the same.
     *
     * @param object $bookingData The booking data
     * @return boolean
     *
     */
    public static function currencyMatches($bookingData) {
        if( !self::isActive() || empty($bookingData->paypal_currency_code) ) {
            return false;
        }

        return strtoupper($bookingData->paypal_currency_code) === strtoupper(get_woocommerce_currency());
    }

    /**
     *
     * Check if the booker can pay with WooCommerce.
     *
     * @param object $bookingData The booking data
     * @return boolean
     *
     */
    public static function isUsable($bookingData) {
        return $bookingData
            && isset($bookingData->woocommerce_payments)
            && $bookingData->woocommerce_payments === '1'
            && self::isActive()
            && self::currencyMatches($bookingData);
    }

    public static function getDefaultButtonText() {
        return __('Pay for your booking', 'seatreg');
    }

    public static function getButtonText($bookingData) {
        return empty($bookingData->woocommerce_button_text) ? self::getDefaultButtonText() : $bookingData->woocommerce_button_text;
    }

    public static function getButtonBackgroundColor($options) {
        return sanitize_hex_color( $options->woocommerce_button_background_color ?? '' ) ?: SEATREG_WOOCOMMERCE_BUTTON_DEFAULT_BG_COLOR;
    }

    public static function getButtonTextColor($options) {
        return sanitize_hex_color( $options->woocommerce_button_text_color ?? '' ) ?: SEATREG_WOOCOMMERCE_BUTTON_DEFAULT_TEXT_COLOR;
    }

    /**
     *
     * Return the SeatReg booking id stored on a WooCommerce order, or null when the order is not
     * a SeatReg booking order.
     *
     * @param WC_Order $order The WooCommerce order
     * @return string|null
     *
     */
    public static function getBookingIdFromOrder($order) {
        if( !$order ) {
            return null;
        }

        $bookingId = $order->get_meta(SEATREG_WOOCOMMERCE_ORDER_BOOKING_META);

        return $bookingId ? $bookingId : null;
    }

    //Once the registration turns WooCommerce payments off, its orders no longer change its bookings
    private static function getConnectedBookingId($order) {
        $bookingId = self::getBookingIdFromOrder($order);

        return $bookingId && !self::isTurnedOffForOrder($order) ? $bookingId : null;
    }

    private static function isTurnedOffForOrder($order) {
        $options = SeatregOptionsRepository::getOptionsByRegistrationCode( $order->get_meta(SEATREG_WOOCOMMERCE_ORDER_REGISTRATION_META) );

        return $options && $options->woocommerce_payments !== '1';
    }

    /**
     *
     * Return an unpaid WooCommerce order already created for this booking so a booker who came back
     * does not leave a trail of orphan orders.
     *
     * @param string $bookingId The booking id
     * @return WC_Order|null
     *
     */
    public static function findReusableOrder($bookingId) {
        $orders = wc_get_orders(array(
            'limit' => 1,
            'orderby' => 'date',
            'order' => 'DESC',
            'status' => array('pending', 'failed'),
            //Stores that keep orders as posts ignore a meta_query, but both kinds of order storage take meta_key and meta_value
            'meta_key' => SEATREG_WOOCOMMERCE_ORDER_BOOKING_META,
            'meta_value' => $bookingId
        ));

        return empty($orders) ? null : $orders[0];
    }

    /**
     *
     * Create or refresh the WooCommerce order for a booking. Seats become fee lines so no
     * WooCommerce product has to exist, and taxes are left off because the amount has to stay equal
     * to the SeatReg booking total.
     *
     * @param string $bookingId The booking id
     * @param object $bookingData The booking data
     * @param array $seats Seats and their cost from SeatregBookingService::getBookingsCost()
     * @param object|null $coupon The applied coupon
     * @return WC_Order|null
     *
     */
    public static function createOrderForBooking($bookingId, $bookingData, $seats, $coupon) {
        $order = self::findReusableOrder($bookingId);

        if( $order ) {
            foreach( $order->get_items(array('line_item', 'fee')) as $itemId => $item ) {
                $order->remove_item($itemId);
            }
        }else {
            $order = wc_create_order();

            if( is_wp_error($order) ) {
                return null;
            }
        }

        $order->set_currency( strtoupper($bookingData->paypal_currency_code) );
        $order->set_created_via(SEATREG_WOOCOMMERCE_ORDER_CREATED_VIA);

        $seatNoun = SeatregTerminologyService::ucfirst( SeatregTerminologyService::getSeatNouns($bookingData)->singular );

        foreach($seats as $seat) {
            $fee = new WC_Order_Item_Fee();
            $fee->set_name( self::getSeatLineName($bookingData, $seat, $seatNoun) );
            $fee->set_amount(1);
            $fee->set_total( (float)$seat->price );
            $fee->set_tax_status('none');
            $order->add_item($fee);
        }

        if( $coupon ) {
            $discount = new WC_Order_Item_Fee();
            /* translators: %s: coupon code */
            $discount->set_name( sprintf( __('Coupon %s', 'seatreg'), $coupon->couponCode ) );
            $discount->set_amount(1);
            $discount->set_total( -1 * (float)$coupon->discountValue );
            $discount->set_tax_status('none');
            $order->add_item($discount);
        }

        self::setOrderBillingFromBooking($order, $bookingId, $bookingData);

        $order->update_meta_data(SEATREG_WOOCOMMERCE_ORDER_BOOKING_META, $bookingId);
        $order->update_meta_data(SEATREG_WOOCOMMERCE_ORDER_REGISTRATION_META, $bookingData->registration_code);
        $order->calculate_totals(false);
        $order->save();

        return $order;
    }

    private static function getSeatLineName($bookingData, $seat, $seatNoun) {
        $seatLabel = $seatNoun . ' ' . $seat->seatNr;

        if( $seat->description ) {
            $seatLabel .= ' (' . $seat->description . ')';
        }

        $parts = array_filter(array(
            wp_unslash($bookingData->registration_name),
            $seat->roomName,
            $seatLabel,
            $seat->calendarDate,
        ));

        return implode(' - ', $parts);
    }

    private static function setOrderBillingFromBooking($order, $bookingId, $bookingData) {
        $bookings = SeatregBookingRepository::getBookingsById($bookingId);

        if( empty($bookings) ) {
            return;
        }

        $booking = $bookings[0];

        $order->set_billing_email( $booking->booker_email ? $booking->booker_email : $booking->email );
        $order->set_billing_first_name($booking->first_name);
        $order->set_billing_last_name($booking->last_name);

        //WooCommerce asks for the customer's login before it lets anyone pay their order
        $accountRequired = $bookingData->require_wp_login === '1' && $booking->logged_in_user_id;
        $order->set_customer_id( $accountRequired ? (int)$booking->logged_in_user_id : 0 );
    }

    /**
     *
     * Return the amount the booking is expected to cost, coupon included.
     *
     * @param string $bookingId The booking id
     * @param object $bookingData The booking data
     * @return float
     *
     */
    public static function getExpectedTotal($bookingId, $bookingData) {
        $total = SeatregBookingService::getBookingTotalCost($bookingId, $bookingData->registration_layout);
        $appliedCoupon = SeatregCouponRepository::getBookingAppliedCoupon($bookingId);

        if( SeatregCouponRepository::areCouponsEnabled($bookingData->registration_code) && $appliedCoupon ) {
            $total = SeatregBookingService::applyCouponDiscountToTotalCost($total, $appliedCoupon);
        }

        return (float)$total;
    }

    /**
     *
     * Return the WooCommerce order edit link for a recorded payment, or null when the payment did
     * not come from WooCommerce.
     *
     * @param string $bookingId The booking id
     * @param string $txnId The stored payment transaction id
     * @return string|null
     *
     */
    public static function getOrderEditUrl($bookingId, $txnId) {
        if( !self::isActive() || !$txnId || !is_numeric($txnId) ) {
            return null;
        }

        $order = wc_get_order( (int)$txnId );

        if( !$order || self::getBookingIdFromOrder($order) !== $bookingId ) {
            return null;
        }

        return $order->get_edit_order_url();
    }

    public static function addOrdersListBookingColumn($columns) {
        $withBooking = array();

        foreach( $columns as $key => $label ) {
            $withBooking[$key] = $label;

            if( $key === 'order_status' ) {
                $withBooking[SEATREG_WOOCOMMERCE_ORDERS_LIST_COLUMN] = esc_html__('SeatReg booking', 'seatreg');
            }
        }

        if( !isset($withBooking[SEATREG_WOOCOMMERCE_ORDERS_LIST_COLUMN]) ) {
            $withBooking[SEATREG_WOOCOMMERCE_ORDERS_LIST_COLUMN] = esc_html__('SeatReg booking', 'seatreg');
        }

        return $withBooking;
    }

    /**
     *
     * Print the registration and the booked seats grouped by room, linked to the booking in the booking manager.
     *
     * @param WC_Order|false $order The WooCommerce order
     *
     */
    public static function renderOrdersListBookingColumn($order) {
        $bookingId = self::getBookingIdFromOrder($order);

        if( !$bookingId ) {
            return;
        }

        $registration = SeatregRegistrationRepository::getRegistrationWithOptionsByCode( $order->get_meta(SEATREG_WOOCOMMERCE_ORDER_REGISTRATION_META) );

        if( !$registration ) {
            return;
        }

        $seats = SeatregBookingService::getBookingsCost($bookingId, $registration->registration_layout);
        $seatNoun = SeatregTerminologyService::ucfirst( SeatregTerminologyService::getSeatNouns($registration)->singular );
        $seatsByRoom = array();

        foreach( $seats as $seat ) {
            $seatsByRoom[(string)$seat->roomName][] = $seatNoun . ' ' . $seat->seatNr;
        }

        $managerUrl = self::getBookingManagerUrl($registration->registration_code, $bookingId, empty($seats) ? null : $seats[0]->calendarDate);

        ?>
            <a href="<?php echo esc_url($managerUrl); ?>"><?php echo esc_html( wp_unslash($registration->registration_name) ); ?></a>
            <?php foreach( $seatsByRoom as $roomName => $seatLabels ): ?>
                <div><?php echo esc_html( ($roomName !== '' ? $roomName . ': ' : '') . implode(', ', $seatLabels) ); ?></div>
            <?php endforeach; ?>
        <?php
    }

    /**
     *
     * Print the booking id in the General section of the order edit screen, with links to the
     * booking in the booking manager and to its booking status page.
     *
     * @param WC_Order $order The WooCommerce order
     *
     */
    public static function renderOrderDetailsBooking($order) {
        $bookingId = self::getBookingIdFromOrder($order);

        if( !$bookingId ) {
            return;
        }

        $registrationCode = $order->get_meta(SEATREG_WOOCOMMERCE_ORDER_REGISTRATION_META);
        $bookings = SeatregBookingRepository::getBookingsById($bookingId);
        $managerUrl = self::getBookingManagerUrl($registrationCode, $bookingId, empty($bookings) ? null : $bookings[0]->calendar_date);

        ?>
            <p class="form-field form-field-wide">
                <label for="seatreg-booking-id"><?php esc_html_e('SeatReg booking', 'seatreg'); ?></label>
                <input type="text" id="seatreg-booking-id" value="<?php echo esc_attr($bookingId); ?>" readonly />
            </p>
            <p class="form-field form-field-wide">
                <a href="<?php echo esc_url($managerUrl); ?>"><?php esc_html_e('Booking manager →', 'seatreg'); ?></a><br />
                <a href="<?php echo esc_url( seatreg_get_registration_status_url($registrationCode, $bookingId) ); ?>" target="_blank"><?php esc_html_e('Booking status page →', 'seatreg'); ?></a>
            </p>
        <?php
    }

    private static function getBookingManagerUrl($registrationCode, $bookingId, $calendarDate) {
        $args = array(
            'page' => 'seatreg-management',
            'tab' => $registrationCode,
            's' => $bookingId,
        );

        if( $calendarDate ) {
            $args['calendar-date'] = $calendarDate;
        }

        return add_query_arg($args, admin_url('admin.php'));
    }

    public static function renderFeeItemBookingId($item) {
        //The coupon is the one line with a negative total, and it is no seat of the booking
        if( (float)$item->get_total() < 0 ) {
            return;
        }

        $bookingId = self::getBookingIdFromOrder( $item->get_order() );

        if( !$bookingId ) {
            return;
        }

        ?>
            <table cellspacing="0" class="display_meta">
                <tr>
                    <th><?php esc_html_e('SeatReg booking ID', 'seatreg'); ?>:</th>
                    <td><?php echo esc_html($bookingId); ?></td>
                </tr>
            </table>
        <?php
    }

    public static function cancelUnpaidOrdersForBooking($bookingId, $note) {
        self::cancelUnpaidOrders(SEATREG_WOOCOMMERCE_ORDER_BOOKING_META, $bookingId, $note);
    }

    public static function cancelUnpaidOrdersForRegistration($registrationCode, $note) {
        self::cancelUnpaidOrders(SEATREG_WOOCOMMERCE_ORDER_REGISTRATION_META, $registrationCode, $note);
    }

    public static function cancelOtherUnpaidOrdersForBooking($bookingId, $paidOrder) {
        /* translators: %s: WooCommerce order number */
        $note = sprintf( esc_html__('The SeatReg booking was paid with order %s, so this order can no longer be paid.', 'seatreg'), $paidOrder->get_order_number() );

        self::cancelUnpaidOrders(SEATREG_WOOCOMMERCE_ORDER_BOOKING_META, $bookingId, $note, $paidOrder->get_id());
    }

    private static function cancelUnpaidOrders($metaKey, $metaValue, $note, $exceptOrderId = null) {
        if( !self::isActive() ) {
            return;
        }

        $orders = wc_get_orders(array(
            'limit' => -1,
            'status' => array('pending', 'failed', 'on-hold', 'processing'),
            'meta_key' => $metaKey,
            'meta_value' => $metaValue
        ));

        foreach( $orders as $order ) {
            if( $order->get_id() !== $exceptOrderId && !self::isTurnedOffForOrder($order) ) {
                $order->update_status('cancelled', $note);
            }
        }
    }

    /**
     *
     * WooCommerce asks this before it shows the pay page and before it takes a payment, so an order
     * can no longer be paid once its booking or registration is deleted, the registration turns
     * WooCommerce payments off, or another order paid for it.
     *
     * @param boolean $needsPayment What WooCommerce decided
     * @param WC_Order $order The WooCommerce order
     * @return boolean
     *
     */
    public static function orderNeedsPayment($needsPayment, $order) {
        $bookingId = self::getBookingIdFromOrder($order);

        if( !$needsPayment || !$bookingId ) {
            return $needsPayment;
        }

        if( self::isTurnedOffForOrder($order) ) {
            return false;
        }

        $bookingData = SeatregBookingRepository::getDataRelatedToBooking($bookingId);

        if( !$bookingData || (int)$bookingData->is_deleted !== 0 ) {
            return false;
        }

        $paidByOrderId = self::getPayingOrderId($bookingId);

        return $paidByOrderId === null || $paidByOrderId === (string)$order->get_id();
    }

    private static function getPayingOrderId($bookingId) {
        $payment = SeatregPaymentRepository::getProcessedPaymentsByBookingId($bookingId);

        return $payment ? (string)$payment->payment_txn_id : null;
    }

    public static function handleOrderPaid($orderId) {
        $order = wc_get_order($orderId);
        $bookingId = self::getConnectedBookingId($order);

        if( !$bookingId ) {
            return;
        }

        $paidByOrderId = self::getPayingOrderId($bookingId);

        //WooCommerce fires payment_complete and completed for the same payment, so the paying order coming back is normal
        if( $paidByOrderId !== null ) {
            if( $paidByOrderId !== (string)$order->get_id() ) {
                self::flagDuplicatePayment($bookingId, $order, $paidByOrderId);
            }

            return;
        }

        $bookingData = SeatregBookingRepository::getDataRelatedToBooking($bookingId);

        if( !$bookingData ) {
            self::recordPaymentForDeletedBooking($bookingId, $order);

            return;
        }

        require_once( SEATREG_PLUGIN_FOLDER_DIR . 'php/payment/woocommerce/SeatregWooCommercePayment.php' );

        $payment = new SeatregWooCommercePayment(
            strtoupper($bookingData->paypal_currency_code),
            self::getExpectedTotal($bookingId, $bookingData),
            $bookingId,
            $bookingData->payment_completed_set_booking_confirmed_woocommerce,
            $bookingData->registration_code
        );

        $payment->run($order);
    }

    private static function flagDuplicatePayment($bookingId, $order, $paidByOrderId) {
        if( $order->get_meta(SEATREG_WOOCOMMERCE_ORDER_DUPLICATE_PAYMENT_META) ) {
            return;
        }

        $paidByOrder = wc_get_order($paidByOrderId);
        $paidByOrderNumber = $paidByOrder ? $paidByOrder->get_order_number() : $paidByOrderId;

        /* translators: 1: WooCommerce order number that paid the booking, 2: WooCommerce order number paid twice */
        SeatregPaymentLogService::log($bookingId, sprintf( esc_html__('The booking was already paid with WooCommerce order %1$s, so the payment of order %2$s was not applied. Refund it from the WooCommerce order.', 'seatreg'), $paidByOrderNumber, $order->get_order_number() ), SEATREG_PAYMENT_LOG_ERROR);
        /* translators: %s: WooCommerce order number that paid the booking */
        $order->add_order_note( sprintf( esc_html__('The SeatReg booking was already paid with order %s, so this payment was not applied to it. Refund this order.', 'seatreg'), $paidByOrderNumber ) );
        $order->update_meta_data(SEATREG_WOOCOMMERCE_ORDER_DUPLICATE_PAYMENT_META, '1');
        $order->save();
    }

    private static function recordPaymentForDeletedBooking($bookingId, $order) {
        SeatregPaymentService::insertOrUpdatePayment($bookingId, SEATREG_PAYMENT_COMPLETED, $order->get_id(), $order->get_currency(), $order->get_total());
        SeatregPaymentLogService::log($bookingId, esc_html__('A WooCommerce payment arrived for a booking that was deleted. Refund it from the WooCommerce order.', 'seatreg'), SEATREG_PAYMENT_LOG_ERROR);
        $order->add_order_note( esc_html__('The SeatReg booking this order was created for no longer exists. The payment was recorded but the booking was not restored. Refund it if the seat is no longer available.', 'seatreg') );
    }

    /**
     *
     * An order awaiting an offline payment counts as a payment under way, which is what keeps the
     * booking from being deleted by the pending booking expiration. A SeatReg order holds no products,
     * so a payment WooCommerce received takes it straight to completed, and processing only comes from
     * an offline gateway such as cash on delivery or from an admin.
     *
     */
    public static function handleOrderAwaitingPayment($orderId) {
        $order = wc_get_order($orderId);
        $bookingId = self::getConnectedBookingId($order);

        //A booking that has already been paid for is not moved backwards by a later order
        if( !$bookingId || SeatregPaymentRepository::getProcessedPaymentsByBookingId($bookingId) ) {
            return;
        }

        SeatregPaymentService::insertOrUpdatePayment($bookingId, SEATREG_PAYMENT_AWAITING, $order->get_id(), $order->get_currency(), $order->get_total());
        SeatregPaymentLogService::log($bookingId, esc_html__('WooCommerce order is waiting for payment', 'seatreg'), SEATREG_PAYMENT_LOG_INFO);
    }

    //A cancelled payment still shows the booker the payment buttons, so they can start again
    public static function handleOrderFailed($orderId) {
        $order = wc_get_order($orderId);
        $bookingId = self::getConnectedBookingId($order);

        if( !$bookingId ) {
            return;
        }

        $paidByOrderId = self::getPayingOrderId($bookingId);

        //Another order paid for the booking, so this one failing or being cancelled changes nothing
        if( $paidByOrderId !== null && $paidByOrderId !== (string)$order->get_id() ) {
            return;
        }

        $payment = SeatregPaymentRepository::getPaymentByBookingId($bookingId);

        if( $payment && $payment->payment_status !== SEATREG_PAYMENT_COMPLETED && $payment->payment_txn_id === (string)$order->get_id() ) {
            SeatregPaymentService::insertOrUpdatePayment($bookingId, SEATREG_PAYMENT_CANCELLED, $order->get_id(), $order->get_currency(), $order->get_total());
        }

        SeatregPaymentLogService::log($bookingId, esc_html__('WooCommerce order was cancelled or the payment failed', 'seatreg'), SEATREG_PAYMENT_LOG_ERROR);
    }

    /**
     *
     * Trashing or deleting an order fires no status change, so without this a booking waiting on it
     * would keep waiting for an order that no longer exists.
     *
     */
    public static function handleOrderRemoved($orderId) {
        $order = wc_get_order($orderId);
        $bookingId = self::getConnectedBookingId($order);

        if( !$bookingId ) {
            return;
        }

        $payment = SeatregPaymentRepository::getPaymentByBookingId($bookingId);

        if( !$payment || $payment->payment_status !== SEATREG_PAYMENT_AWAITING || $payment->payment_txn_id !== (string)$order->get_id() ) {
            return;
        }

        SeatregPaymentService::insertOrUpdatePayment($bookingId, SEATREG_PAYMENT_CANCELLED, $order->get_id(), $order->get_currency(), $order->get_total());
        /* translators: %s: WooCommerce order number */
        SeatregPaymentLogService::log($bookingId, sprintf( esc_html__('WooCommerce order %s was deleted, so the booking can be paid again', 'seatreg'), $order->get_order_number() ), SEATREG_PAYMENT_LOG_INFO);
    }

    public static function handleOrderRefunded($orderId) {
        $order = wc_get_order($orderId);
        $bookingId = self::getConnectedBookingId($order);

        if( !$bookingId ) {
            return;
        }

        if( self::getPayingOrderId($bookingId) !== (string)$order->get_id() ) {
            $order->add_order_note( esc_html__('This order is not the payment SeatReg recorded for the booking, so the booking was left as it is.', 'seatreg') );

            return;
        }

        SeatregPaymentService::changePaymentStatus(SEATREG_PAYMENT_REFUNDED, $bookingId);
        SeatregPaymentLogService::log($bookingId, esc_html__('WooCommerce order was refunded', 'seatreg'), SEATREG_PAYMENT_LOG_INFO);
    }
}
