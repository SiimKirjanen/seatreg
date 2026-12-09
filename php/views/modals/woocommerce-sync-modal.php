<?php if(!defined('ABSPATH')) exit; ?>

<div class="modal fade" id="woocommerce-sync-modal" tabindex="-1" role="dialog" aria-labelledby="woocommerce-sync-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="woocommerce-sync-modal-title"><?php esc_html_e('How bookings and WooCommerce orders are synced', 'seatreg'); ?></h4>
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only"><?php esc_html_e('Close', 'seatreg'); ?></span></button>
            </div>
            <div class="modal-body">
                <h5><?php esc_html_e('From WooCommerce to SeatReg', 'seatreg'); ?></h5>
                <p><?php esc_html_e('Changing the status of a WooCommerce order changes the payment status of its booking:', 'seatreg'); ?></p>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('WooCommerce order status', 'seatreg'); ?></th>
                            <th><?php esc_html_e('Booking payment status', 'seatreg'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php esc_html_e('On hold, Processing', 'seatreg'); ?></td>
                            <td><?php esc_html_e('Awaiting payment', 'seatreg'); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e('Completed', 'seatreg'); ?></td>
                            <td><?php esc_html_e('Completed', 'seatreg'); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e('Failed, Cancelled', 'seatreg'); ?></td>
                            <td><?php esc_html_e('Cancelled. The booker can pay again.', 'seatreg'); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e('Refunded', 'seatreg'); ?></td>
                            <td><?php esc_html_e('Refunded. The booking itself is kept.', 'seatreg'); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e('Moved to trash or deleted', 'seatreg'); ?></td>
                            <td><?php esc_html_e('Cancelled, if the order was awaiting payment. Otherwise the payment status is not changed.', 'seatreg'); ?></td>
                        </tr>
                    </tbody>
                </table>
                <h5><?php esc_html_e('From SeatReg to WooCommerce', 'seatreg'); ?></h5>
                <p><?php esc_html_e('Deleting a booking, a pending booking expiring, or deleting the registration cancels the unpaid WooCommerce orders of those bookings.', 'seatreg'); ?></p>
                <p><?php esc_html_e('Changing a payment status by hand in the booking manager does not change the WooCommerce order. Payments and refunds go through WooCommerce, so change the order there and the booking follows.', 'seatreg'); ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg'); ?></button>
            </div>
        </div>
    </div>
</div>
