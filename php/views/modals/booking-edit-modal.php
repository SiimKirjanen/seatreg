<?php if(!defined('ABSPATH')) exit; ?>

<div class="modal fade edit-modal" id="edit-modal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
	  	<h4 class="modal-title" id="myModalLabel"><?php esc_html_e('Edit booking', 'seatreg'); ?></h4>
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only"><?php esc_html_e('Close', 'seatreg'); ?></span></button>
      </div>
      <div class="modal-body">
		<form id="booking-edit-form">

			<?php if($calendarDate): ?>
				<div class="edit-modal-input-wrap">
					<label for="edit-date"><h5><?php esc_html_e('Date', 'seatreg'); ?></h5></label><br>
					<input type="text" id="edit-date" name="edit-date" value="<?php echo esc_html($calendarDate); ?>"/> <span id="edit-date-error"></span>
				</div>
			<?php endif; ?>

			<div class="edit-modal-input-wrap">
				<label for="edit-seat">
					<h5>
						<?php echo esc_html( sprintf( __('%s id', 'seatreg'), $seatNouns->singularUpper ) ); ?>
					</h5>
				</label> 
				<i class="fa fa-question-circle seatreg-ui-tooltip" aria-hidden="true" title="<?php echo esc_attr( sprintf( SeatregTerminologyService::agree(
					$seatNouns,
					/* translators: %s: the word the admin uses for seats, plural */
					__('ID can be seen in the map editor when hovering over %s', 'seatreg'),
					/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
					_x('ID can be seen in the map editor when hovering over %s', 'seat word is masculine', 'seatreg'),
					/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
					_x('ID can be seen in the map editor when hovering over %s', 'seat word is feminine', 'seatreg'),
					/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
					_x('ID can be seen in the map editor when hovering over %s', 'seat word is neuter', 'seatreg')
				), $seatNouns->plural ) ); ?>"></i>
				<br>
				<input type="text" id="edit-seat" name="seat-id" autocomplete="off"/></label> <span id="edit-seat-error"></span>
			</div>
			
			<div class="edit-modal-input-wrap">
				<label for="edit-room"><h5><?php echo esc_html($roomNouns->singularUpper); ?></h5></label><br>
				<input type="text" id="edit-room" name="room" autocomplete="off"/> <span id="edit-room-error"></span>
			</div>
			
			<?php if ($requireName) : ?>
			<div class="edit-modal-input-wrap">
				<label for="edit-fname"><h5><?php esc_html_e('First name', 'seatreg'); ?></h5></label><br>
				<input type="text" id="edit-fname" name="first-name" autocomplete="off"/> <span id="edit-fname-error"></span>
			</div>

			<div class="edit-modal-input-wrap">
				<label for="edit-lname"><h5><?php esc_html_e('Last name', 'seatreg'); ?></h5></label><br>
				<input type="text" id="edit-lname" name="last-name" autocomplete="off"/></label> <span id="edit-lname-error"></span>
			</div>
			<?php else : ?>
			<input type="hidden" name="first-name[]" autocomplete="off"/>
			<input type="hidden" name="last-name[]" autocomplete="off"/>
			<?php endif; ?>

			<div class="edit-modal-input-wrap" id="edit-modal-email"></div>
			
	        <div class="modal-body-custom"></div>
			<input type="hidden" id="modal-code">
			<input type="hidden" id="booking-id">
			<input type="hidden" id="r-id">
			<input type="hidden" id="edit-booking-seat-nr">
	     </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg'); ?></button>
        <button type="button" class="btn btn-primary" id="edit-update-btn"><?php esc_html_e('Save changes', 'seatreg'); ?></button>
      </div>
    </div>
  </div>
</div>