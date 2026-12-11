<?php if(!defined('ABSPATH')) exit; ?>

<div class="modal fade add-modal" id="add-booking-modal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
	  	<h4 class="modal-title"><?php esc_html_e('Add booking', 'seatreg'); ?></h4>
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only"><?php esc_html_e('Close', 'seatreg'); ?></span></button>
      </div>
      <div class="modal-body">

		<?php if($calendarDate): ?>
			<div class="add-modal-calendar-date">
				<i class="fa fa-calendar" aria-hidden="true"></i>
				<?php 
					/* translators: %s: selected date */
					echo sprintf(esc_html__('Selected date is %s', 'seatreg'), esc_html($calendarDate)); 
				?>
			</div>
		<?php endif; ?>

		<form id="add-booking-modal-form">
			<div class="modal-body-items">
				<div class="modal-body-item">
					<div class="add-modal-input-wrap">
						<label>
							<h5>
								<?php echo esc_html( sprintf( __('%s ID', 'seatreg'), $seatNouns->singularUpper ) ); ?>
								<i class="fa fa-question-circle seatreg-ui-tooltip" aria-hidden="true" title="<?php echo esc_attr( sprintf( SeatregTerminologyService::agree(
									$seatNouns,
									/* translators: %1$s: the word the admin uses for seats, plural, %2$s: the word the admin uses for a seat */
									__('ID can be seen in the map editor when hovering over %1$s, or you can use the %2$s ID lookup', 'seatreg'),
									/* translators: %1$s: the word the admin uses for seats, plural, %2$s: the word the admin uses for a seat. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
									_x('ID can be seen in the map editor when hovering over %1$s, or you can use the %2$s ID lookup', 'seat word is masculine', 'seatreg'),
									/* translators: %1$s: the word the admin uses for seats, plural, %2$s: the word the admin uses for a seat. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
									_x('ID can be seen in the map editor when hovering over %1$s, or you can use the %2$s ID lookup', 'seat word is feminine', 'seatreg'),
									/* translators: %1$s: the word the admin uses for seats, plural, %2$s: the word the admin uses for a seat. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
									_x('ID can be seen in the map editor when hovering over %1$s, or you can use the %2$s ID lookup', 'seat word is neuter', 'seatreg')
								), $seatNouns->plural, $seatNouns->singular ) ); ?>"></i>
							</h5>
							<input type="text" name="seat-id[]" autocomplete="off"/>
							<div class="input-error"></div>
						</label> <span class="seat-id-search"><?php esc_html_e('ID lookup', 'seatreg'); ?> <i class="fa fa-search" aria-hidden="true"></i></span>
					</div>
					<div class="add-modal-input-wrap">
						<label>
							<h5>
								<?php echo esc_html($roomNouns->singularUpper); ?>
							</h5>
							<select name="room[]">
								<?php foreach($roomNames as $roomName) : ?>
									<option value="<?php echo esc_attr($roomName); ?>"><?php echo esc_html($roomName); ?></option>
								<?php endforeach; ?>	
							</select>
							<div class="input-error"></div>
						</label>
					</div>
					<?php if ($requireName) : ?>
					<div class="add-modal-input-wrap">
						<label>
							<h5>
								<?php esc_html_e('First name', 'seatreg'); ?>
							</h5>
							<input type="text" name="first-name[]" autocomplete="off"/>
							<div class="input-error"></div>
						</label>
					</div>
					<div class="add-modal-input-wrap">
						<label>
							<h5>
								<?php esc_html_e('Last name', 'seatreg'); ?>
							</h5>
							<input type="text" name="last-name[]" autocomplete="off"/>
							<div class="input-error"></div>
						</label>
					</div>
					<?php else : ?>
					<input type="hidden" name="first-name[]" autocomplete="off"/>
					<input type="hidden" name="last-name[]" autocomplete="off"/>
					<?php endif; ?>
					<div class="add-modal-input-wrap">
						<label>
							<h5>
								<?php esc_html_e('Email', 'seatreg'); ?>
							</h5>
							<input type="text" name="email[]" autocomplete="off"/>
							<div class="input-error"></div>
						</label>
					</div>
					<div class="modal-body-custom"></div>
				</div>
			</div>
			<input type="hidden" name="custom-fields" />
			<div class="bottom-action">
				<div class="seat-operations">
					<div class="seat-operation" id="add-modal-add-seat">
						<?php echo esc_html( sprintf( _x('Add %s', 'booking manager button that adds one more seat to the booking being added', 'seatreg'), $seatNouns->singular ) ); ?>
						<i class="fa fa-plus-circle fa-lg" aria-hidden="true"></i>
					</div>
					<div class="seat-operation" id="add-modal-remove-seat">
						<?php echo esc_html( sprintf( _x('Remove %s', 'booking manager button that removes a seat from the booking being added', 'seatreg'), $seatNouns->singular ) ); ?>
						<i class="fa fa-minus-circle fa-lg" aria-hidden="true"></i>
					</div>
				</div>
				<div class="bottom-action-item" id="multi-booking-primary-email" style="display: none;">
					<div class="bottom-action-item__title">
						<?php esc_html_e('Booking primary email', 'seatreg'); ?>
					</div>
					<input type="text" name="multi-booking-primary-email" value="" />
					<div class="bottom-action-item__input-error"></div>
				</div>
				<div class="bottom-action-item">
					<div class="bottom-action-item__title">
						<?php esc_html_e('Booking status', 'seatreg'); ?>
					</div>
					<label>
						<?php esc_html_e('Pending', 'seatreg'); ?>
						<input type="radio" name="booking-status" value="1" checked>
					</label>
					<label>
						<?php esc_html_e('Approved', 'seatreg'); ?>
						<input type="radio" name="booking-status" value="2">
					</label>
				</div>
				<div class="bottom-action-item">
					<div class="bottom-action-item__title">
						<?php esc_html_e('Booking notification', 'seatreg'); ?>
					</div>
					<label>
						<input type="checkbox" name="send-booking-confirmation" value="1" checked>
						<?php esc_html_e('Send booking confirmation email to booker', 'seatreg'); ?>
					</label>
				</div>	
			</div>
			<input type="hidden" name="calendar-date" value="<?php echo esc_html($calendarDate); ?>" />
			<input type="hidden" name="registration-code" id="add-booking-registration-id" />
			<input type="hidden" name="action" value="seatreg_add_booking_with_manager" />
	     </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg'); ?></button>
        <button type="button" class="btn btn-primary" id="add-booking-btn"><?php esc_html_e('Add booking', 'seatreg'); ?></button>
      </div>
    </div>
  </div>
</div>
