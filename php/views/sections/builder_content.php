<?php
	if ( ! defined( 'ABSPATH' ) ) {
		exit();
	}

?>

<div id="construction-wrapper">
	<div class="build-head">
		<h1 class="reg-title"><?php esc_html_e('Registration name', 'seatreg'); ?>: <span class="reg-title-name"></span></h1>
		<h2 class="room-title">
			<?php seatreg_noun_span('room', 'singularUpper'); ?>:
			<span class="room-title-name"></span>
			<span class="change-room-name"><?php esc_html_e('Change name', 'seatreg');?></span>
			<span class="change-room-description"><?php esc_html_e('Change description', 'seatreg');?></span>
		</h2>
		<div id="room-selection-wrapper"></div>
		<div class="cre-del-room-wrapper">
			<span id="new-room-create" class="room-action"><i class="fa fa-plus" aria-hidden="true"></i> <?php seatreg_noun_span('room', 'singular', _x('Add %s', 'layout builder button that creates a new room', 'seatreg'));?> </span>
			<span id="current-room-delete" class="room-action"><i class="fa fa-minus" aria-hidden="true"></i> <?php seatreg_noun_span('room', 'singular', _x('Delete %s', 'layout builder button that deletes the current room', 'seatreg'));?></span>
		</div>
	</div> <!-- end of build head-->
	
	<div class="build-section" id="build-section">
		<div class="mouse-actions-and-help">
			<div class="help-icon" data-toggle="modal" data-target="#help-dialog"></div>

			<div class="mouse-action-boxes">
				<div data-action="1" class="mouse-option action1" id="mouse-option-active" title="<?php esc_attr_e('Select, move and resize tool', 'seatreg'); ?>"></div>
				<div data-action="4" class="mouse-option action4" title="<?php esc_attr_e('Lasso select tool', 'seatreg'); ?>"></div>
				<?php $seatregSeatToolTitle = _x('%s creation tool', 'layout builder tool that creates seats', 'seatreg'); ?>
				<div data-action="2" class="mouse-option action2" title="<?php echo esc_attr( seatreg_noun_text('seat', 'singularUpper', $seatregSeatToolTitle) ); ?>"<?php echo seatreg_noun_markers('seat', 'singularUpper', $seatregSeatToolTitle, 'title'); ?>></div>
				<div data-action="5" class="mouse-option action5" title="<?php esc_attr_e('Custom box tool', 'seatreg'); ?>"></div>
				<div data-action="9" class="mouse-option action9" title="<?php esc_attr_e('Text tool', 'seatreg'); ?>"></div>
				<div data-action="3" class="mouse-option action3" title="<?php esc_attr_e('Eraser tool', 'seatreg'); ?>"></div>
			</div>

			<div id="build-section-click-controls">
				<div class="click-control-left">
					<label for="click-control-move-nr"><?php esc_html_e('Move selected boxes', 'seatreg');?></label> <input type="number" id="click-control-move-nr" value="15" style="width: 50px"> <label for="click-control-move-nr"><?php esc_html_e('pixels to', 'seatreg');?></label> 
				</div>

				<div class="click-control-right">
					<div>
						<i class="fa fa-arrow-circle-up" aria-hidden="true" data-destination="up"></i>
						<i class="fa fa-arrow-circle-down" aria-hidden="true" data-destination="down"></i>
						<i class="fa fa-arrow-circle-left" aria-hidden="true" data-destination="left"></i>
						<i class="fa fa-arrow-circle-right" aria-hidden="true" data-destination="right"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="build-area-side">
			<div class="side-option delete-box" data-action="1" title="Delete selected"></div>
			<div class="side-option legend-option" data-action="2" title="Legends" data-toggle="modal" data-target="#legends-dialog"></div>
			<div class="side-option bubble-text" data-action="4" title="Hover text"></div>
			<div class="side-option palette-call" data-action="5" title="Color"></div>
			<?php $seatregSeatColorsTitle = _x('%s status colors', 'layout builder button and dialog title for the colors of booked, selected and locked seats', 'seatreg'); ?>
			<div class="side-option seat-colors-option seat-colors-icon" data-action="12" title="<?php echo esc_attr( seatreg_noun_text('seat', 'singularUpper', $seatregSeatColorsTitle) ); ?>"<?php echo seatreg_noun_markers('seat', 'singularUpper', $seatregSeatColorsTitle, 'title'); ?> data-toggle="modal" data-target="#seat-colors-dialog">
				<span class="seat-colors-icon__swatch seat-colors-icon__swatch--pending"></span>
				<span class="seat-colors-icon__swatch seat-colors-icon__swatch--approved"></span>
				<span class="seat-colors-icon__swatch seat-colors-icon__swatch--selected"></span>
				<span class="seat-colors-icon__swatch seat-colors-icon__swatch--locked"></span>
			</div>
			<div class="side-option background-image" data-action="7" title="Background image" data-toggle="modal" data-target="#background-image-modal"></div>
			<div class="side-option grid-stats" data-action="6" title="Grid settings" data-toggle="modal" data-target="#skeleton-dialog"></div>
			<div class="side-option price-option" data-action="8" title="Price" data-toggle="modal" data-target="#price-dialog"></div>
			<div class="side-option lock-option" data-action="10" title="Lock" data-toggle="modal" data-target="#lock-seat-dialog"></div>
			<div class="side-option numbering-option" data-action="11" title="Change numbering" data-toggle="modal" data-target="#seat-numbering-dialog"></div>
			<div class="side-option rotate-option rotate-icon" data-action="13" title="<?php esc_attr_e('Turn selection', 'seatreg'); ?>" data-toggle="modal" data-target="#rotate-dialog"><span class="rotate-icon__boxes"><span class="rotate-icon__box rotate-icon__box--first"></span><span class="rotate-icon__box"></span><span class="rotate-icon__box rotate-icon__box--third"></span></span><i class="fa fa-rotate-right rotate-icon__arrow" aria-hidden="true"></i></div>
		</div>
	
		<div class="build-area-wrapper" data-cursor="1">
			<div id="build-area-loading-wrap">
				<img src="<?php echo esc_url(SEATREG_PLUGIN_FOLDER_URL . 'img/loading.png'); ?>" id="loading-img" alt="Loading...">
				<span class='loading-text'><?php esc_html_e('Loading...', 'seatreg');?></span>
			</div>
			<div class="build-area dragger" draggable="false">
			</div><!-- end of build-area -->
		</div><!-- end of build-area-wrapper -->
	</div>

	<div class="build-controls">
		<div class="legends"></div>
		<div id="build-section-message-wrap" data-toggle="modal" data-target="#limit-dialog">
			<span class="message-text"><span style="vertical-align:middle"><?php seatreg_noun_span('seat', 'plural', SeatregTerminologyService::variants(
				/* translators: %s: the word the admin uses for seats, plural */
				__('Pending and booked %s can\'t be deleted', 'seatreg'),
				/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
				_x('Pending and booked %s can\'t be deleted', 'seat word is masculine', 'seatreg'),
				/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
				_x('Pending and booked %s can\'t be deleted', 'seat word is feminine', 'seatreg'),
				/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
				_x('Pending and booked %s can\'t be deleted', 'seat word is neuter', 'seatreg')
			));?></span><span class="more-message-btn"></span></span>
		</div>
		<div class="update-wrapper">
			<div id="update-data">
				<i class="fa fa-floppy-o"></i>
				<span style="margin-left:4px" class="save-text"><?php esc_html_e('Save', 'seatreg');?></span>
			</div>
			<a id="registration-link" class="save-check view-btn" target="_blank" href="<?php echo esc_url(SeatregLinksService::getRegistrationURL()); ?>">
				<span style="margin-left:4px" class="link-text"><?php esc_html_e('View registration', 'seatreg');?></span>
			</a>
			<div id="export-layout" title="<?php esc_attr_e('Download the saved layout as a file you can import into a registration that has none yet. Background images are not included, and any seat passwords are in the file in plain text.', 'seatreg'); ?>">
				<i class="fa fa-download"></i>
				<span style="margin-left:4px"><?php esc_html_e('Export', 'seatreg');?></span>
			</div>
		</div>

		<?php /* Submitted by the Export button, which fills the code in for the registration being edited. */ ?>
		<form id="export-layout-form" action="<?php echo esc_url(get_admin_url()); ?>admin-post.php" method="post">
			<input type="hidden" name="registration-code" value="" />
			<input type="hidden" name="action" value="seatreg_export_layout" />
			<?php echo seatrag_generate_nonce_field('seatreg-admin-nonce'); ?>
		</form>
		<div id="server-response"></div>
	</div><!-- end of build-controls -->

	<div class="build-footer"></div>

	<div class="modal fade" id="color-dialog" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel"><?php esc_html_e('Color', 'seatreg');?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="color-dialog-info"></div>
				<div id="picker" class="color-picker-wrap"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>
			</div>
		</div>
		</div>
	</div>

	<?php
		$seatregSeatStatusColors = array(
			'pending' => __('Pending', 'seatreg'),
			'approved' => __('Approved', 'seatreg'),
			'selected' => __('Selected', 'seatreg'),
			'locked' => __('Locked', 'seatreg'),
		);
	?>
	<div class="modal vert-modal fade" id="seat-colors-dialog" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog vert-modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><?php seatreg_noun_span('seat', 'singularUpper', $seatregSeatColorsTitle); ?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<p><?php seatreg_noun_span('seat', 'plural', SeatregTerminologyService::variants(
					/* translators: %s: the word the admin uses for seats, plural */
					__('Color %s by their status. An unticked status keeps the layout color.', 'seatreg'),
					/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
					_x('Color %s by their status. An unticked status keeps the layout color.', 'seat word is masculine', 'seatreg'),
					/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
					_x('Color %s by their status. An unticked status keeps the layout color.', 'seat word is feminine', 'seatreg'),
					/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
					_x('Color %s by their status. An unticked status keeps the layout color.', 'seat word is neuter', 'seatreg')
				)); ?></p>
				<div class="seat-color-fields">
					<?php foreach( $seatregSeatStatusColors as $status => $label ) : ?>
						<div class="seat-color-field">
							<label>
								<input type="checkbox" class="seat-color-toggle" data-status="<?php echo esc_attr($status); ?>">
								<?php echo esc_html($label); ?>
							</label>
							<input type="color" class="seat-color-input" data-status="<?php echo esc_attr($status); ?>" aria-label="<?php echo esc_attr($label); ?>" disabled>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>
			</div>
		</div>
		</div>
	</div>

	<div class="modal fade" id="hover-dialog" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel"><?php esc_html_e('Adding hover text', 'seatreg');?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="hover-dialog-info"></div>
				<label for="box-hover-text"><?php esc_html_e('Enter text', 'seatreg');?></label><br>
				<textarea id="box-hover-text" rows="4" cols="26"></textarea>
				<div><?php esc_html_e('Leave field empty to remove existing hover text', 'seatreg');?></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>
				<button type="button" class="btn btn-primary" id="box-hover-submit"><?php esc_html_e('OK', 'seatreg');?></button>
			</div>
		</div>
		</div>
	</div>

	<div class="modal vert-modal fade skeleton-dialog" id="skeleton-dialog" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div class="modal-dialog vert-modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel"><?php esc_html_e('Building grid helps you to create boxes', 'seatreg');?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div>
					<h5><?php esc_html_e('Box size', 'seatreg');?></h5>
					<label>x<input type="number" class="skeleton-input" id="size-x" value="36"/></label> <br>
					<label>y<input type="number" class="skeleton-input" id="size-y" value="36"/></label>
					<br><br>
				</div>

				<div>
					<h5><?php esc_html_e('Box count', 'seatreg');?></h5>
					<label><?php esc_html_e('x-axis', 'seatreg');?><input type="number" class="skeleton-input" id="count-x" value="22"/></label> <br>
					<label><?php esc_html_e('y-axis', 'seatreg');?><input type="number" class="skeleton-input" id="count-y" value="20"/></label> 
					<br><br>
				</div>

				<div>
					<h5><?php esc_html_e('Distance between boxes', 'seatreg');?></h5>
					<label>x<input type="number" class="skeleton-input" id="margin-x" value="10"/></label> <br>
					<label>y<input type="number" class="skeleton-input" id="margin-y" value="10"/></label> 
					<br><br>					
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>
				<button type="button" class="btn btn-primary build-skeleton"><?php esc_html_e('Update grid', 'seatreg');?></button>
			</div>
		</div>
		</div>
	</div>

	<?php require( SEATREG_PLUGIN_FOLDER_DIR . 'php/views/modals/seat-price-modal.php' ); ?>

	<div class="modal vert-modal fade" id="price-dialog" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div class="modal-dialog vert-modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel"><?php seatreg_noun_span('seat', 'singularUpper', _x('%s pricing', 'layout builder dialog title for setting seat prices', 'seatreg'));?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="alert alert-primary" role="alert" id="enable-paypal-alert">
					<?php esc_html_e('You need to enable PayPal, Stripe, WooCommerce, or custom payment options in the settings to activate pricing functionality.', 'seatreg'); ?>
				</div>
				<div class="set-price-wrap">
					<div><label for="price-for-all-selected"><?php seatreg_noun_span('seat', 'plural', SeatregTerminologyService::variants(
						/* translators: %s: the word the admin uses for seats, plural */
						__('Apply price to all selected %s', 'seatreg'),
						/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
						_x('Apply price to all selected %s', 'seat word is masculine', 'seatreg'),
						/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
						_x('Apply price to all selected %s', 'seat word is feminine', 'seatreg'),
						/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
						_x('Apply price to all selected %s', 'seat word is neuter', 'seatreg')
					)); ?></label></div>
					<input type="number" min="0" oninput="this.value = Math.abs(this.value)" id="price-for-all-selected" value="0" />
					<button type="button" class="btn btn-success btn-sm" id="fill-price-for-all-selected"><?php esc_html_e('Fill prices', 'seatreg'); ?></button>
				</div>
				<div id="selected-seats-for-pricing"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>
				<button type="button" class="btn btn-primary" id="set-prices"><?php esc_html_e('Set price', 'seatreg');?></button>
			</div>
		</div>
		</div>
	</div>

	<div class="modal vert-modal fade" id="lock-seat-dialog" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div class="modal-dialog vert-modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel"><?php seatreg_noun_span('seat', 'pluralUpper', _x('Lock %s', 'layout builder dialog title for locking seats', 'seatreg'));?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="set-password-wrap">
					<div><label for="password-for-all-selected"><?php seatreg_noun_span('seat', 'plural', SeatregTerminologyService::variants(
						/* translators: %s: the word the admin uses for seats, plural */
						__('Apply password to all selected %s', 'seatreg'),
						/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
						_x('Apply password to all selected %s', 'seat word is masculine', 'seatreg'),
						/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
						_x('Apply password to all selected %s', 'seat word is feminine', 'seatreg'),
						/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
						_x('Apply password to all selected %s', 'seat word is neuter', 'seatreg')
					)); ?></label></div>
					<input type="text" id="password-for-all-selected" />
					<button type="button" class="btn btn-success btn-sm" id="fill-password-for-all-selected"><?php esc_html_e('Fill password', 'seatreg'); ?></button>
				</div>
				<div id="selected-seats-for-locking"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>
				<button type="button" class="btn btn-primary" id="set-seat-locks"><?php esc_html_e('Apply', 'seatreg');?></button>
			</div>
		</div>
		</div>
	</div>

	<div class="modal vert-modal fade" id="rotate-dialog" tabindex="-1" role="dialog" aria-labelledby="rotate-dialog-title" aria-hidden="true">
		<div class="modal-dialog vert-modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="rotate-dialog-title"><?php esc_html_e('Turn selection', 'seatreg'); ?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="alert alert-primary d-none" id="rotate-no-selection"><?php esc_html_e('No boxes selected', 'seatreg'); ?></div>
				<div id="rotate-controls">
					<div class="turn-section" role="group" aria-labelledby="turn-circle-title">
						<h5 class="turn-section-title" id="turn-circle-title"><?php esc_html_e('Move along a circle', 'seatreg'); ?></h5>
						<p class="turn-section-text"><?php esc_html_e('Moves the selected boxes along a circle around the middle of the selection. Each box keeps its own angle.', 'seatreg'); ?></p>
						<label for="rotate-degrees"><?php esc_html_e('Degrees', 'seatreg'); ?></label>
						<div>
							<input type="number" id="rotate-degrees" value="15" />
							<button type="button" class="btn btn-success btn-sm" data-rotation="counterclockwise"><i class="fa fa-rotate-left" aria-hidden="true"></i> <?php esc_html_e('Counterclockwise', 'seatreg'); ?></button>
							<button type="button" class="btn btn-success btn-sm" data-rotation="clockwise"><i class="fa fa-rotate-right" aria-hidden="true"></i> <?php esc_html_e('Clockwise', 'seatreg'); ?></button>
						</div>
					</div>

					<div class="turn-section" role="group" aria-labelledby="turn-boxes-title">
						<h5 class="turn-section-title" id="turn-boxes-title"><?php esc_html_e('Turn each box', 'seatreg'); ?></h5>
						<p class="turn-section-text"><?php esc_html_e('Turns each selected box around its own center without moving it. Numbers stay upright.', 'seatreg'); ?></p>
						<label for="box-turn-degrees"><?php esc_html_e('Degrees', 'seatreg'); ?></label>
						<div>
							<input type="number" id="box-turn-degrees" value="15" />
							<button type="button" class="btn btn-success btn-sm" data-box-rotation="counterclockwise"><i class="fa fa-rotate-left" aria-hidden="true"></i> <?php esc_html_e('Counterclockwise', 'seatreg'); ?></button>
							<button type="button" class="btn btn-success btn-sm" data-box-rotation="clockwise"><i class="fa fa-rotate-right" aria-hidden="true"></i> <?php esc_html_e('Clockwise', 'seatreg'); ?></button>
						</div>
					</div>

					<div class="turn-section" role="group" aria-labelledby="turn-spacing-title">
						<h5 class="turn-section-title" id="turn-spacing-title"><?php esc_html_e('Spacing', 'seatreg'); ?></h5>
						<p class="turn-section-text"><?php esc_html_e('Moves the selected boxes closer to or further from the middle of the selection.', 'seatreg'); ?></p>
						<label for="spacing-percent"><?php esc_html_e('Percent', 'seatreg'); ?></label>
						<div>
							<input type="number" id="spacing-percent" value="10" />
							<button type="button" class="btn btn-success btn-sm" data-spacing="closer"><i class="fa fa-compress" aria-hidden="true"></i> <?php esc_html_e('Closer', 'seatreg'); ?></button>
							<button type="button" class="btn btn-success btn-sm" data-spacing="apart"><i class="fa fa-expand" aria-hidden="true"></i> <?php esc_html_e('Further apart', 'seatreg'); ?></button>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>
			</div>
		</div>
		</div>
	</div>

	<div class="modal vert-modal fade" id="seat-numbering-dialog" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div class="modal-dialog vert-modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel"><?php seatreg_noun_span('seat', 'singularUpper', _x('%s numbering', 'layout builder dialog title for changing seat numbers', 'seatreg'));?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="alert alert-primary d-none" id="seat-nr-change-no-selection"><?php seatreg_noun_span('seat', 'plural', SeatregTerminologyService::variants(
					/* translators: %s: the word the admin uses for seats, plural */
					_x('No %s selected', 'layout builder seat numbering dialog, nothing is selected', 'seatreg'),
					/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
					_x('No %s selected', 'layout builder seat numbering dialog, nothing is selected; seat word is masculine', 'seatreg'),
					/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
					_x('No %s selected', 'layout builder seat numbering dialog, nothing is selected; seat word is feminine', 'seatreg'),
					/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
					_x('No %s selected', 'layout builder seat numbering dialog, nothing is selected; seat word is neuter', 'seatreg')
				)); ?></div>
				<div class="alert alert-primary d-none" id="seat-nr-change-warning"><?php seatreg_noun_span('seat', 'singular', SeatregTerminologyService::variants(
					/* translators: %s: the word the admin uses for a seat */
					__('Pending or booked %s numbers can\'t be changed', 'seatreg'),
					/* translators: %s: the word the admin uses for a seat. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
					_x('Pending or booked %s numbers can\'t be changed', 'seat word is masculine', 'seatreg'),
					/* translators: %s: the word the admin uses for a seat. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
					_x('Pending or booked %s numbers can\'t be changed', 'seat word is feminine', 'seatreg'),
					/* translators: %s: the word the admin uses for a seat. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
					_x('Pending or booked %s numbers can\'t be changed', 'seat word is neuter', 'seatreg')
				)); ?></div>
				<div id="seat-numbering-wrap">
					<div>
						<div><label for="seat-prefix"><?php seatreg_noun_span('seat', 'singularUpper', SeatregTerminologyService::variants(
							/* translators: %s: the word the admin uses for a seat, capitalized */
							_x('%s prefix for the selected ones', 'layout builder seat numbering field label', 'seatreg'),
							/* translators: %s: the word the admin uses for a seat, capitalized. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
							_x('%s prefix for the selected ones', 'layout builder seat numbering field label; seat word is masculine', 'seatreg'),
							/* translators: %s: the word the admin uses for a seat, capitalized. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
							_x('%s prefix for the selected ones', 'layout builder seat numbering field label; seat word is feminine', 'seatreg'),
							/* translators: %s: the word the admin uses for a seat, capitalized. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
							_x('%s prefix for the selected ones', 'layout builder seat numbering field label; seat word is neuter', 'seatreg')
						)); ?></label></div>
						<input type="text" id="seat-prefix" style="width:60px" />
						<button type="button" class="btn btn-success btn-sm" id="set-seat-prefix"><?php esc_html_e('Set prefix', 'seatreg'); ?></button>
					</div><br>
					<div>
						<div><label for="seat-reorder"><?php seatreg_noun_span('seat', 'plural', SeatregTerminologyService::variants(
							/* translators: %s: the word the admin uses for seats, plural */
							__('Reorder selected %s starting from', 'seatreg'),
							/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
							_x('Reorder selected %s starting from', 'seat word is masculine', 'seatreg'),
							/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
							_x('Reorder selected %s starting from', 'seat word is feminine', 'seatreg'),
							/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
							_x('Reorder selected %s starting from', 'seat word is neuter', 'seatreg')
						)); ?></label></div>
						<input type="number" id="seat-reorder" />
						<select id="seat-reorder-direction" aria-label="<?php echo esc_attr_x('Numbering direction', 'layout builder seat numbering direction select', 'seatreg'); ?>">
							<option value="leftToRight"><?php echo esc_html_x('Left to right', 'layout builder seat numbering direction', 'seatreg'); ?></option>
							<option value="rightToLeft"><?php echo esc_html_x('Right to left', 'layout builder seat numbering direction', 'seatreg'); ?></option>
						</select>
						<button type="button" class="btn btn-success btn-sm" id="reorder-seats"><?php seatreg_noun_span('seat', 'pluralUpper', _x('Reorder %s', 'layout builder button that renumbers the selected seats', 'seatreg')); ?></button>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>
			</div>
		</div>
		</div>
	</div>

	<!-- Legend dialog-->
	<div id="legend-dialog" title="Legends" class="display-none">
		<div class="legend-dialog-upper">
			<ul class="legend-dialog-info">
			</ul>

			<div class="legend-dialog-commands">
				<div class="legend-dialog-div">
					<label for="use-select" class="legend-dialog-label"><?php esc_html_e('Existing legends:', 'seatreg');?></label>
					<select class="legend-select" id="use-select"></select> <br>
					<button type="button" id="apply-legend" class="btn btn-secondary d-block btn-sm"><?php esc_html_e('Apply legend', 'seatreg');?></button> 
				</div>

				<div class="legend-dialog-div">
					<label for="delete-select" class="legend-dialog-label"><?php esc_html_e('Remove legend from registration:', 'seatreg');?></label>
					<select class="legend-select" id="delete-select"></select>
					<button type="button" id="delete-legend" class="btn btn-secondary d-block btn-sm"><?php esc_html_e('Delete', 'seatreg');?></button> 
				</div>

				<div class="legend-dialog-div">
					<label for="legend-delete-select-room" class="legend-dialog-label"><?php
						seatreg_noun_span('room', 'singular', SeatregTerminologyService::variants(
							/* translators: %s: the word the admin uses for a room */
							__('Remove legend from this %s:', 'seatreg'),
							/* translators: %s: the word the admin uses for a room. Only used when the room word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
							_x('Remove legend from this %s:', 'room word is masculine', 'seatreg'),
							/* translators: %s: the word the admin uses for a room. Only used when the room word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
							_x('Remove legend from this %s:', 'room word is feminine', 'seatreg'),
							/* translators: %s: the word the admin uses for a room. Only used when the room word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
							_x('Remove legend from this %s:', 'room word is neuter', 'seatreg')
						));
					?></label>
					<select class="legend-select-room" id="legend-delete-select-room"></select> 
					<button type="button" id="delete-legend-from-room" class="btn btn-secondary d-block btn-sm"><?php esc_html_e('Remove', 'seatreg');?></button>
				</div>

				<div class="legend-dialog-div">
					<label for="legend-change-select" class="legend-dialog-label"><?php esc_html_e('Change legend', 'seatreg');?>:</label>
					<select id="legend-change-select" class="legend-select"></select> 
					<button type="button" id="change-legend" class="btn btn-secondary d-block btn-sm"><?php esc_html_e('Change', 'seatreg');?></button>
				</div>
			</div>
		</div>

		<div id="legend-creator">
			<div class="legend-dialog-slide">
				<div>
					<label for="new-legend-text" class="legend-dialog-label-step"> 
						<span class="legend-step"><?php esc_html_e('Step 1.', 'seatreg');?> </span> <span><?php esc_html_e('Enter legend name', 'seatreg');?>:</span>
					</label>
				</div>
				<input type="text" id="new-legend-text" class="form-control"><br>
				<span id="new-legend-text-rem"></span><br>
				<div class="next-step step-btn" data-slide="1" data-slide-open="2"><?php esc_html_e('Step 2.', 'seatreg');?>  <span class="glyphicon glyphicon-arrow-right"></span></div>
			</div>

			<div class="legend-dialog-slide">
				<div>
					<label class="legend-dialog-label-step">
						<span class="legend-step"><?php esc_html_e('Step 2.', 'seatreg');?> </span><span><?php esc_html_e('Choose legend color', 'seatreg');?>:</span>
					</label>
				</div>

				<div id="picker2" class="legends-color-picker"></div>
				<div class="prev-step step-btn" data-slide="2" data-slide-open="1"><?php esc_html_e('Step 1.', 'seatreg');?> <span class="glyphicon glyphicon-arrow-left"></span></div>
				<div class="next-step step-btn" data-slide="2" data-slide-open="3"><?php esc_html_e('Step 3.', 'seatreg');?> <span class="glyphicon glyphicon-arrow-right"></span></div>
			</div>
			<div class="legend-dialog-slide">
				<div>
					<label class="legend-dialog-label-step">
						<span class="legend-step"><?php esc_html_e('Step 3.', 'seatreg');?> </span><span><?php esc_html_e('Review new legend', 'seatreg');?></span>
					</label>
				</div>

				<div id="dummy-legend">
					<div class="legend-box" style="background-color: #61B329"></div>
					<span class="dialog-legend-text"></span>
					<input type="hidden" id="hiddenColor" value="#61B329">
				</div>

				<div id="create-new-legend" class="green-toggle"><?php esc_html_e('Create new legend', 'seatreg');?></div>

				<div class="prev-step step-btn" data-slide="3" data-slide-open="2"><?php esc_html_e('Step 2.', 'seatreg');?> <span class="glyphicon glyphicon-arrow-left"></span></div>
			</div>	
		</div>

		<div class="toggle-lcreator-wrap">
			<div id="toggle-lcreator" class="green-toggle"><?php esc_html_e('Create new legend', 'seatreg');?></div>
		</div>

		<div id="legend-change-wrap">
			<div id="legend-change-wrap-inner">
				<div class="legend-change-name change-wrap-section">
					<label for="old-legend-name"><?php esc_html_e('Enter new name', 'seatreg');?></label>
					<input type="text" id="new-legend-name" class="form-control" maxlength="20">
					<input type="hidden" id="old-legend-name">
					<div id="new-legend-name-info"></div>
					<div class="d-flex justify-content-between align-items-center pr-3">
						<div id="apply-new-legend-name" class="legend-dialog-btn green-btn"><?php esc_html_e('Change name', 'seatreg');?></div>
						<span class="change-btn" data-slide="1" data-slide-open="2"><?php esc_html_e('Back', 'seatreg');?><span class="glyphicon glyphicon-arrow-right"></span></span>
					</div>
				</div>

				<div class="legend-change-preview change-wrap-section">	
					<div><?php esc_html_e('Change legend', 'seatreg');?></div>
					<div class="change-dummy">
						<div class="legend-box-2"></div>
						<span class="dialog-legend-text-2"></span>
					</div>
					<div class="d-flex justify-content-between pr-3">
						<span class="change-btn" data-slide="2" data-slide-open="1"><span class="glyphicon glyphicon-arrow-left"></span><?php esc_html_e('Change name', 'seatreg');?> </span>
						<span class="change-btn" data-slide="2" data-slide-open="3"><?php esc_html_e('Change color', 'seatreg');?> <span class="glyphicon glyphicon-arrow-right"></span></span>
					</div>
				</div>

				<div class="legend-change-color change-wrap-section" style="text-align:center">
					<div id="legend-change-color-pic" class="legend-change-color-pic"></div>
					<input type="hidden" id="change-chosen-color">
					<div id="new-legend-color-info"></div>
					<span class="change-btn btn-left" data-slide="3" data-slide-open="2"><span class="glyphicon glyphicon-arrow-left"></span> <?php esc_html_e('Back', 'seatreg');?></span>
					<div id="apply-new-legend-color" class="legend-dialog-btn green-btn"><?php esc_html_e('Change color', 'seatreg');?></div>
				</div>
			</div>

			<div class="close-wrap">
				<div id="close-legend-change"><?php esc_html_e('Close legend change', 'seatreg');?></div>
			</div>
		</div>		
	</div> 

	<!-- end of #legend-dialog -->

	<div class="modal vert-modal fade" id="layout-start-dialog" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog vert-modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title"><?php esc_html_e('How would you like to start?', 'seatreg');?></h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="layout-start__step" data-step="choice">
						<button type="button" class="layout-start__choice" data-choice="scratch"><?php esc_html_e('Start with an empty layout', 'seatreg');?></button>
						<button type="button" class="layout-start__choice" data-choice="registration"><?php esc_html_e('Copy a layout from another registration', 'seatreg');?></button>
						<button type="button" class="layout-start__choice" data-choice="file"><?php esc_html_e('Import a layout file', 'seatreg');?></button>
					</div>

					<div class="layout-start__step" data-step="registration" style="display:none">
						<label for="layout-start-source"><?php esc_html_e('Copy the layout of:', 'seatreg');?></label>
						<select id="layout-start-source"></select>
						<p><?php esc_html_e('Background images are copied along with it. Nothing is saved until you press Save.', 'seatreg');?></p>
					</div>

					<div class="layout-start__step" data-step="file" style="display:none">
						<label for="layout-start-file"><?php esc_html_e('Choose a layout file:', 'seatreg');?></label>
						<input type="file" id="layout-start-file" accept=".json,application/json">
						<p><?php esc_html_e('Use a file exported from a registration. Background images are not included, so upload them again afterwards. Nothing is saved until you press Save.', 'seatreg');?></p>
					</div>

					<div class="layout-start__loading" style="display:none">
						<img src="<?php echo esc_url(SEATREG_PLUGIN_FOLDER_URL . 'img/ajax_loader.gif'); ?>" alt="Loading...">
					</div>
					<div class="layout-start__message"></div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default layout-start__back" style="display:none"><?php esc_html_e('Back', 'seatreg');?></button>
					<button type="button" class="btn btn-primary layout-start__load" style="display:none"><?php esc_html_e('Load', 'seatreg');?></button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal vert-modal fade" id="room-name-dialog" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog vert-modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel"><?php seatreg_noun_span('room', 'singularUpper', _x('%s name', 'layout builder dialog title for naming a room', 'seatreg'));?></h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<label for="room-name-dialog-input"><?php seatreg_noun_span('room', 'singular', _x('Enter %s name:', 'layout builder room name field label', 'seatreg'));?> </label>
					<input type="text" id="room-name-dialog-input">
					<div class="room-name-error"></div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>
					<button type="button" class="btn btn-primary" id="room-dialog-ok"><?php esc_html_e('OK', 'seatreg');?></button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal vert-modal fade" id="room-description-dialog" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-lg vert-modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title"><?php seatreg_noun_span('room', 'singularUpper', _x('%s description', 'layout builder dialog title for a room description', 'seatreg'));?></h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<p><?php esc_html_e('Will be displayed on the registration view.', 'seatreg'); ?></p>
					<label for="room-description-input"><?php seatreg_noun_span('room', 'singular', _x('Enter %s description:', 'layout builder room description field label', 'seatreg'));?> </label><br>
					<textarea id="room-description-input" cols="50"></textarea>
					<div class="room-description-error"></div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>
					<button type="button" class="btn btn-primary" id="room-description-save"><?php esc_html_e('Save', 'seatreg');?></button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="help-dialog" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel"><?php esc_html_e('Manual', 'seatreg');?></h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
				
					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-mouse"></div>
						<p class="help-dialog-text">
							<?php esc_html_e('With the select tool you can select individual objects in your registration map. This tool is also used to resize objects and change their location. To move an object, drag it with the mouse cursor. To resize it, place the mouse cursor at the border of the object and drag it to the desired width or height.', 'seatreg'); ?>
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-lasso"></div>
						<p class="help-dialog-text">	
							<?php esc_html_e('The lasso tool is helpful if you wish to work with multiple objects at the same time (changing color, deleting, adding hover text and legends). Simply hold down the left mouse button and move your cursor to select multiple objects.', 'seatreg');?>						
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-add"></div>
						<p class="help-dialog-text">
							<?php seatreg_noun_span('seat', 'plural,singular,plural', SeatregTerminologyService::variants(
								/* translators: %1$s: the word the admin uses for seats, plural, %2$s: the word the admin uses for a seat, %3$s: the word the admin uses for seats, plural */
								__('With this tool you can create %1$s. Simply click on a gray dotted box and a new %2$s will be created. You can create multiple %3$s at once by dragging the cursor over gray boxes.', 'seatreg'),
								/* translators: %1$s: the word the admin uses for seats, plural, %2$s: the word the admin uses for a seat, %3$s: the word the admin uses for seats, plural. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('With this tool you can create %1$s. Simply click on a gray dotted box and a new %2$s will be created. You can create multiple %3$s at once by dragging the cursor over gray boxes.', 'seat word is masculine', 'seatreg'),
								/* translators: %1$s: the word the admin uses for seats, plural, %2$s: the word the admin uses for a seat, %3$s: the word the admin uses for seats, plural. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('With this tool you can create %1$s. Simply click on a gray dotted box and a new %2$s will be created. You can create multiple %3$s at once by dragging the cursor over gray boxes.', 'seat word is feminine', 'seatreg'),
								/* translators: %1$s: the word the admin uses for seats, plural, %2$s: the word the admin uses for a seat, %3$s: the word the admin uses for seats, plural. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('With this tool you can create %1$s. Simply click on a gray dotted box and a new %2$s will be created. You can create multiple %3$s at once by dragging the cursor over gray boxes.', 'seat word is neuter', 'seatreg')
							));?>
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-add2"></div>
						<p class="help-dialog-text">
							<?php esc_html_e('Custom boxes are used to show special objects in your registration map (exit, trash can, stage and so on). Simply click on a gray dotted box and a new custom box will be created. You can create multiple boxes at once by dragging the cursor over gray dotted boxes.', 'seatreg');?>
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-text"></div>
						<p class="help-dialog-text">
							<?php esc_html_e('With text tool you can add text to your registration map. You can also change the color of the text with the color tool.', 'seatreg');?>
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-eraser"></div>
						<p class="help-dialog-text">
							<?php esc_html_e('With the eraser tool you can remove objects. Simply click on an object and it will be removed. You can remove multiple objects at once by holding down the left mouse button and moving the cursor over them.', 'seatreg');?>
						</p>
					</div>
					
					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-del"></div>
						<p class="help-dialog-text">
							<?php esc_html_e('Once you have selected objects with either the select or lasso tool, you can delete them by clicking the garbage can button.', 'seatreg');?>
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-legend "></div>
						<p class="help-dialog-text">
							<?php esc_html_e('Legends are useful if you want to add labels to objects with special meaning. Example: Let\'s say you want to show where boys and where girls should sit. In the legends dialog you can create, delete, change and apply legends to objects.', 'seatreg');?>
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-hover"></div>
						<p class="help-dialog-text">
							<?php esc_html_e('Hover text is shown when the user clicks or moves the mouse cursor over an object. Simply select objects and add text via the hover text dialog.', 'seatreg');?>
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-pallette"></div>
						<p class="help-dialog-text">
							<?php esc_html_e('Opens up color dialog where you can apply colors to selected objects.', 'seatreg');?>
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 seat-colors-icon">
							<span class="seat-colors-icon__swatch seat-colors-icon__swatch--pending"></span>
							<span class="seat-colors-icon__swatch seat-colors-icon__swatch--approved"></span>
							<span class="seat-colors-icon__swatch seat-colors-icon__swatch--selected"></span>
							<span class="seat-colors-icon__swatch seat-colors-icon__swatch--locked"></span>
						</div>
						<p class="help-dialog-text">
							<?php seatreg_noun_span('seat', 'plural', SeatregTerminologyService::variants(
								/* translators: %s: the word the admin uses for seats, plural */
								__('Lets you color pending, approved, selected and locked %s by their status. The colors apply to every room.', 'seatreg'),
								/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('Lets you color pending, approved, selected and locked %s by their status. The colors apply to every room.', 'seat word is masculine', 'seatreg'),
								/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('Lets you color pending, approved, selected and locked %s by their status. The colors apply to every room.', 'seat word is feminine', 'seatreg'),
								/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('Lets you color pending, approved, selected and locked %s by their status. The colors apply to every room.', 'seat word is neuter', 'seatreg')
							));?>
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-grid"></div>
						<p class="help-dialog-text">
							<?php esc_html_e('In the map builder you can see a lot of gray dotted boxes. These boxes are used to create objects. In the grid settings you can change the size, distance and count of those grid boxes. That way you can change how objects are created.', 'seatreg');?>
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-price"></div>
						<p class="help-dialog-text">
							<?php seatreg_noun_span('seat', 'plural', SeatregTerminologyService::variants(
								/* translators: %s: the word the admin uses for seats, plural */
								__('Lets you add prices to %s. You also need to turn on a payment method in the settings to enable payments.', 'seatreg'),
								/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('Lets you add prices to %s. You also need to turn on a payment method in the settings to enable payments.', 'seat word is masculine', 'seatreg'),
								/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('Lets you add prices to %s. You also need to turn on a payment method in the settings to enable payments.', 'seat word is feminine', 'seatreg'),
								/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('Lets you add prices to %s. You also need to turn on a payment method in the settings to enable payments.', 'seat word is neuter', 'seatreg')
							));?>
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-lock"></div>
						<p class="help-dialog-text">
							<?php seatreg_noun_span('seat', 'plural,singular', SeatregTerminologyService::variants(
								/* translators: %1$s: the word the admin uses for seats, plural, %2$s: the word the admin uses for a seat */
								__('Lets you lock %1$s or set a password for them. When a %2$s is locked, only an admin can book it using the booking manager. If a password is added, it is required before a booking can be made.', 'seatreg'),
								/* translators: %1$s: the word the admin uses for seats, plural, %2$s: the word the admin uses for a seat. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('Lets you lock %1$s or set a password for them. When a %2$s is locked, only an admin can book it using the booking manager. If a password is added, it is required before a booking can be made.', 'seat word is masculine', 'seatreg'),
								/* translators: %1$s: the word the admin uses for seats, plural, %2$s: the word the admin uses for a seat. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('Lets you lock %1$s or set a password for them. When a %2$s is locked, only an admin can book it using the booking manager. If a password is added, it is required before a booking can be made.', 'seat word is feminine', 'seatreg'),
								/* translators: %1$s: the word the admin uses for seats, plural, %2$s: the word the admin uses for a seat. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('Lets you lock %1$s or set a password for them. When a %2$s is locked, only an admin can book it using the booking manager. If a password is added, it is required before a booking can be made.', 'seat word is neuter', 'seatreg')
							));?>
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 guide-item-seat-nr"></div>
						<p class="help-dialog-text">
							<?php seatreg_noun_span('seat', 'singular,singular', SeatregTerminologyService::variants(
								/* translators: %1$s: the word the admin uses for a seat, %2$s: the word the admin uses for a seat */
								__('Lets you change %1$s numbers. Pending and booked %2$s numbers can\'t be changed.', 'seatreg'),
								/* translators: %1$s: the word the admin uses for a seat, %2$s: the word the admin uses for a seat. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('Lets you change %1$s numbers. Pending and booked %2$s numbers can\'t be changed.', 'seat word is masculine', 'seatreg'),
								/* translators: %1$s: the word the admin uses for a seat, %2$s: the word the admin uses for a seat. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('Lets you change %1$s numbers. Pending and booked %2$s numbers can\'t be changed.', 'seat word is feminine', 'seatreg'),
								/* translators: %1$s: the word the admin uses for a seat, %2$s: the word the admin uses for a seat. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('Lets you change %1$s numbers. Pending and booked %2$s numbers can\'t be changed.', 'seat word is neuter', 'seatreg')
							));?>
						</p>
					</div>

					<div class="help-dialog-row">
						<div class="guide-item2 rotate-icon"><span class="rotate-icon__boxes"><span class="rotate-icon__box rotate-icon__box--first"></span><span class="rotate-icon__box"></span><span class="rotate-icon__box rotate-icon__box--third"></span></span><i class="fa fa-rotate-right rotate-icon__arrow" aria-hidden="true"></i></div>
						<p class="help-dialog-text">
							<?php esc_html_e('Moves the selected boxes along a circle around the middle of the selection, turns each box around its own center, or moves the boxes closer together or further apart. Numbers always stay upright.', 'seatreg');?>
						</p>
					</div>

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal vert-modal fade" id="limit-dialog" role="dialog" aria-hidden="true">
		<div class="modal-dialog vert-modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title"><?php esc_html_e('Limited deletion', 'seatreg');?></h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div>
						<h5><?php esc_html_e('Deleting objects with pending or booked status is not enabled', 'seatreg');?></h5>
						<p><?php esc_html_e('If you really want to delete it, you first need to move the booking to another object with the booking manager.', 'seatreg'); ?></p>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>				        
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->

	<div class="modal vert-modal fade" id="over-limit-dialog" role="dialog" aria-hidden="true">
		<div class="modal-dialog vert-modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title"><?php esc_html_e('Saving is not allowed', 'seatreg');?></h4>
				</div>
				<div class="modal-body">
					<div id="what-to-change"></div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>				        
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->

	<div class="modal fade background-image-modal" id="background-image-modal" role="dialog" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title"><?php
						/* translators: %s: the word the admin uses for a room, capitalized */
						seatreg_noun_span('room', 'singularUpper', __('%s background image', 'seatreg'));
					?></h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<h4><?php
						seatreg_noun_span('room', 'singular', SeatregTerminologyService::variants(
							/* translators: %s: the word the admin uses for a room */
							__('Current %s image', 'seatreg'),
							/* translators: %s: the word the admin uses for a room. Only used when the room word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
							_x('Current %s image', 'room word is masculine', 'seatreg'),
							/* translators: %s: the word the admin uses for a room. Only used when the room word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
							_x('Current %s image', 'room word is feminine', 'seatreg'),
							/* translators: %s: the word the admin uses for a room. Only used when the room word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
							_x('Current %s image', 'room word is neuter', 'seatreg')
						));
					?></h4>
					<div id="activ-room-img-wrap"></div>
					<br>

					<h4><?php esc_html_e('Upload image', 'seatreg');?> (2MB)</h4>
					<form action="<?php echo esc_url(admin_url( 'admin-ajax.php' )); ?>" method="post" enctype="multipart/form-data" id="room-image-submit">
						<input type="file" name="fileToUpload" id="img-upload" class="file-select"><br>
						<input type="hidden" name="code" id="urlCode"  value="">
						<input type="hidden" name="action" value="seatreg_upload_image">
						<input type="submit" class="btn btn-success" name="submit" id="file-sub" value="<?php esc_attr_e('Upload', 'seatreg'); ?>">
						<input type="reset" class="btn btn-danger" value="Clear" id="reset-btn">
					</form>
					<br>
					<div class="progress">
						<div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">
							<span class="sr-only">0% Complete</span>
						</div>
					</div>
					<br>
					<div id="img-upload-resp"></div>
					<br><br>
				
					<h4><?php esc_html_e('Previously uploaded images', 'seatreg');?></h4>
					<div id="uploaded-images"></div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal"><?php esc_html_e('Close', 'seatreg');?></button>				        
				</div>
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->
</div> <!-- end of construction-wrapper-->