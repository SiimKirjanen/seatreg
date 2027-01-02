<?php
	if ( !defined( 'ABSPATH' ) ) {
		exit(); 
	}

	if( empty($_GET['c'] )){
		wp_die(esc_html__('Missing parameters', 'seatreg'));
	}

	require_once(SEATREG_PLUGIN_FOLDER_DIR . 'php/util/registration_time_status.php');
	require_once(SEATREG_PLUGIN_FOLDER_DIR . 'registration/php/reg_functions.php');
	require_once(SEATREG_PLUGIN_FOLDER_DIR . 'php/seatreg_strings.php');
	require_once(SEATREG_PLUGIN_FOLDER_DIR . 'php/SeatregJsonResponse.php');

	$data = seatreg_get_options_reg($_GET['c']);

	if(!$data || (int)$data->is_deleted !== 0) {
		wp_die(esc_html__('Registration not found', 'seatreg'));
	}

	$registrationName = esc_html(wp_unslash($data->registration_name));
	$submittedPassword = wp_unslash($_POST['reg_pwd'] ?? null);
	$showPwdForm = !SeatregAuthService::registrationPasswordMatches($data->registration_password, $submittedPassword);
	$registrationTime = seatreg_registration_time_status( $data->registration_start_timestamp,  $data->registration_end_timestamp );
	$registrationTimeRestoriction = SeatregTimeRepository::getTimeInfoForRegistrationView($data->registration_start_time, $data->registration_end_time);
	$hasFailedTimeRestriction = !$registrationTimeRestoriction->registrationStartCheck  || !$registrationTimeRestoriction->registrationEndCheck;
	$roomNouns = SeatregTerminologyService::getRoomNouns($data);
	$seatNouns = SeatregTerminologyService::getSeatNouns($data);
	$requireWPLogin = $data->require_wp_login === '1';
	$showInfoButton = $data->show_info_button === '1';
	$requireName = $data->require_name === '1';
	$zoom_on_top = $data->zoom_on_top === '1';
	$showPoweredBy = $data->show_powered_by === '1';
	$couponsEnabled = SeatregCouponRepository::areCouponsEnabled($data->registration_code);
	
	$needsToLogIn = $requireWPLogin && !SeatregAuthService::isLoggedIn();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="UTF-8">
	<title><?php echo esc_html($registrationName); ?></title>
	
	<link rel="icon" href="<?php echo esc_url(get_site_icon_url()); ?>" />

	<?php if($data->registration_open !== 1) : ?>	
		<style>
			html, body {
				height: 100%;
			}
			#center-wrap {
				text-align: center;
				display: flex;
				flex-direction: column;
				align-items: center;
				justify-content: center;
				height: 100%;
				padding: 40px;
			}
		</style>		
	<?php endif; ?>
	
	<?php wp_head(); ?>
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimum-scale=1.0, maximum-scale=1.0">
</head>
<body>
<?php include('noscript.html'); ?>	

	<?php if(!$showPwdForm) : ?>

		<?php if($data->registration_open == 0) : ?>
	    	<div id="center-wrap">
				<h2>
					<?php
						printf(
							/* translators: %s: Name of the registration */
							esc_html__( '%s is closed at the moment', 'seatreg' ),
							esc_html($registrationName)
						);
					?>
				</h2>
				<?php if($data->registration_close_reason): ?>
					<p>
						<?php echo esc_html($data->registration_close_reason); ?>
					</p>	
				<?php endif; ?>
	    	</div>
		<?php else : ?>

			<?php if($data->registration_layout != null && $data->registration_layout !== '{}'): ?>
				<header id="main-header">
					<?php echo esc_html($registrationName); ?>
				</header>
				<div id="room-nav-wrap" class="border-box no-select">
					<div id="room-nav">
						<div id="room-nav-items">
							<div id="room-nav-close" class="close-btn">
								<div class="close-btn-bg"></div>
								<i class="fa fa-times-circle"></i>
							</div>
						</div>
					</div>

					<div id="room-nav-info" class="border-box">
						<div id="room-nav-info-inner"></div>
					</div>

					<?php if( $data->using_calendar ) : ?>	
						<div id="calendar-date-selection">
							<label>
								<?php esc_html_e('Selected calendar date', 'seatreg'); ?> <i class="fa fa-calendar" aria-hidden="true"></i><br>
								<a href="#" class="calendar" id="calendar-date"></a>
							</label>
						</div>
					<?php endif; ?>

					<div id="room-nav-btn-wrap" class="border-box">
						<div id="current-room-name"></div>
						<?php if( SeatregLayoutService::getRoomsLength( SeatregLayoutService::getRoomDataFromLayout($data->registration_layout) ) > 1 ): ?>
							<div id="room-nav-btn">
								<?php
									/* translators: %s: the word the admin uses for a room */
									echo esc_html( sprintf( __('Change %s', 'seatreg'), $roomNouns->singular ) );
								?>
							</div>
						<?php endif; ?>	
					</div>
				</div>

				<div class="top-info-bar">
					<div data-info="registration"><?php echo esc_html($data->info); ?></div>
					<div data-info="room"></div>
				</div>
				
				<?php if ($zoom_on_top) : ?>
					<div id="zoom-controller" class="no-select">
						<i class="fa fa-arrow-circle-up move-action" data-move="up"></i><br>
						<i class="fa fa-arrow-circle-left move-action" data-move="left"></i>
						<i class="fa fa-arrow-circle-right move-action" data-move="right"></i><br>
						<i class="fa fa-arrow-circle-down move-action" data-move="down"></i><br><br>
						<i class="fa fa-plus zoom-action" data-zoom="in"></i><br>
						<i class="fa fa-minus zoom-action" data-zoom="out"></i>
					</div>
				<?php endif; ?>

				<div id="middle" class="no-select">
					<div id="view-wrap">
						<div id="middle-section">
							<div id="box-wrap">
								<div id="boxes">
						
								</div>
							</div>
						</div>
						<div id="room-is-empty" class="dont-display">
							<p class="room-is-empty-text">
								<?php
									echo esc_html( sprintf( SeatregTerminologyService::agree(
										$roomNouns,
										/* translators: %s: the word the admin uses for a room, capitalized */
										__('%s is empty', 'seatreg'),
										/* translators: %s: the word the admin uses for a room, capitalized. Only used when the room word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
										_x('%s is empty', 'room word is masculine', 'seatreg'),
										/* translators: %s: the word the admin uses for a room, capitalized. Only used when the room word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
										_x('%s is empty', 'room word is feminine', 'seatreg'),
										/* translators: %s: the word the admin uses for a room, capitalized. Only used when the room word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
										_x('%s is empty', 'room word is neuter', 'seatreg')
									), $roomNouns->singularUpper ) );
								?>
							</p>
						</div>	
						<div id="registration-message" class="dont-display">
							<p></p>
						</div>	
					</div>

					<div id="legend-wrapper" class="border-box">
						<div id="legends"></div>
					</div>

					<div id="controls-wrapper">
						<?php if ($showInfoButton): ?>
							<div class="room-nav-extra-info-btn big-display-btn">
								<i class="fa fa-info-circle"></i>
							</div>
						<?php endif ?>
						
						<div id="seat-cart" class="border-box no-select">
							<div class="seat-cart-left">
								<div id="cart-text">
									<div class="seats-in-cart">0</div>
									<div><?php
									echo esc_html( sprintf( SeatregTerminologyService::agree(
										$seatNouns,
										/* translators: %s: the word the admin uses for seats, plural */
										__('%s selected', 'seatreg'),
										/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
										_x('%s selected', 'seat word is masculine', 'seatreg'),
										/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
										_x('%s selected', 'seat word is feminine', 'seatreg'),
										/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
										_x('%s selected', 'seat word is neuter', 'seatreg')
									), $seatNouns->plural ) );
								?></div> 
								</div>
							</div>

							<div class="seat-cart-right">
								<div id="cart-checkout-btn" class="border-box">
									<?php 
										echo $data->seat_selection_btn_text ? esc_html($data->seat_selection_btn_text) : esc_html__('Open', 'seatreg');
									?>
								</div>
							</div>
						</div>

						<?php if (!$zoom_on_top) : ?>
						<div id="zoom-controller" class="no-select">
							<i class="fa fa-arrow-circle-up move-action" data-move="up"></i><br>
							<i class="fa fa-arrow-circle-left move-action" data-move="left"></i>
							<i class="fa fa-arrow-circle-right move-action" data-move="right"></i><br>
							<i class="fa fa-arrow-circle-down move-action" data-move="down"></i><br><br>
							<i class="fa fa-plus zoom-action" data-zoom="in"></i><br>
							<i class="fa fa-minus zoom-action" data-zoom="out"></i>
						</div>
						<?php endif; ?>
					</div>
				</div>

				<div id="extra-info" class="dialog-box">
							
					<div id="extra-info-inner" class="border-box dialog-box-inner">
						<div id="info-close-btn" class="close-btn">
							<div class="close-btn-bg"></div>
							<i class="fa fa-times-circle"></i>
						</div>
						<h3>
							<?php 
								esc_html_e('Info', 'seatreg');
							?>
						</h3>
						<?php
							if($data->info != null) {
								echo '<div>',esc_html($data->info),'</div><br>';
							}

							if($data->registration_start_timestamp != null) {
								?>
									<div>
										<div class="flag1"></div>
										<?php 
											esc_html_e('Registration starts', 'seatreg');
										?>:
										<span>
											<?php
												echo esc_html( SeatregTimeService::getDateStringFromUnix($data->registration_start_timestamp, 'M j Y') );
											?>
										</span>
									</div>
								<?php
							}

							if($data->registration_end_timestamp != null) {
								?>
									<div>
										<div class="flag2"></div>
										<?php 
											esc_html_e('Registration ends', 'seatreg');
										?>:
										<span>
											<?php
												echo esc_html( SeatregTimeService::getDateStringFromUnix($data->registration_end_timestamp, 'M j Y') );
											?>
										</span>
									</div>
								<?php
							}
						?>
						<div>
							<?php
								/* translators: %s: the word the admin uses for rooms, plural */
								echo esc_html( sprintf( __('Total %s', 'seatreg'), $roomNouns->plural ) );
							?>: <span class="total-rooms"></span>
						</div>
						<div>
							<?php
								echo esc_html( sprintf( SeatregTerminologyService::agree(
									$seatNouns,
									/* translators: %s: the word the admin uses for seats, plural */
									__('Total open %s', 'seatreg'),
									/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
									_x('Total open %s', 'seat word is masculine', 'seatreg'),
									/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
									_x('Total open %s', 'seat word is feminine', 'seatreg'),
									/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
									_x('Total open %s', 'seat word is neuter', 'seatreg')
								), $seatNouns->plural ) );
							?>: <span class="total-open"></span>
						</div>
						<div>
							<?php esc_html_e('Total pending bookings', 'seatreg'); ?>: <span class="total-bron"></span>
						</div>
						<div>
							<?php esc_html_e('Total approved bookings', 'seatreg'); ?>: <span class="total-tak"></span>
						</div>
					</div>
				</div>
			<?php endif; ?>

			<div id="modal-bg"></div>

						
			<div id="calendar-date-change-loading" class="dialog-box">
				<div class="dialog-box-inner border-box">
					<p><?php esc_html_e('Please wait', 'seatreg'); ?></p>
					<img src="<?php echo esc_url(SEATREG_PLUGIN_FOLDER_URL . 'img/ajax_loader_small.gif'); ?>" alt="Loading">
					<p><?php esc_html_e('Loading data', 'seatreg'); ?></p>
				</div>
			</div>

			<div id="legend-popup-dialog" class="dialog-box">
				<div id="legend-popup-dialog-inner" class="dialog-box-inner border-box">
					<div class="close-btn">
						<div class="close-btn-bg"></div>
						<i class="fa fa-times-circle"></i>
					</div>
					
					<h2>
						<?php
							esc_html_e('Legends', 'seatreg');
						?>
					</h2>
					<div class="legend-popup-legends"></div>
				</div>
			</div>

			<div id="confirm-dialog-mob" class="dialog-box">
				<div id="confirm-dialog-mob-inner" class="dialog-box-inner border-box">

					<div id="dialog-close-btn" class="close-btn">
						<div class="close-btn-bg"></div>
						<i class="fa fa-times-circle"></i>
					</div>

					<div id="confirm-dialog-mob-legend" class="confirm-dialog-mob-block"></div>
					<div id="confirm-dialog-mob-hover" class="confirm-dialog-mob-block"></div>
					<div id="confirm-dialog-mob-text"></div>

					<?php if( $registrationTime == 'run' && !$hasFailedTimeRestriction ) : ?>
						<div id="confirm-dialog-bottom"></div>
					<?php endif; ?>

					<input type="hidden" id="selected-seat">
					<input type="hidden" id="selected-seat-room">
					<input type="hidden" id="selected-seat-nr">
					<input type="hidden" id="selected-room-uuid">
					<input type="hidden" id="selected-seat-price">
					<input type="hidden" id="selected-multi-price-uuid">
					<input type="hidden" id="selected-seat-legend">
				</div>
			</div>

			<div id="seat-cart-popup" class="dialog-box">	
				<div class="cart-popup-inner dialog-box-inner border-box">

					<div id="cart-popup-close" class="close-btn">
						<div class="close-btn-bg"></div>
						<i class="fa fa-times-circle"></i>
					</div>

					<div id="seat-cart-info">
						<?php 
							esc_html_e('Cart', 'seatreg');
						?>
					</div>
					<?php if( $registrationTime == 'run' && !$hasFailedTimeRestriction && !$needsToLogIn) : ?>
						<div id="seat-cart-rows">
							<div class="row-nr">
								<?php
									esc_html_e('No.', 'seatreg');
								?>
							</div>
							<div class="row-room">
								<?php
									echo esc_html($roomNouns->singularUpper);
								?>
							</div>
							<div class="row-label">
								<?php
									esc_html_e('Label', 'seatreg');
								?>
							</div>
						</div>
						
						<div id="seat-cart-items"></div>
						
						<?php if( SeatregPaymentRepository::hasPaymentEnabled($data) ) : ?>
							<div id="booking-total-price" data-booking-price="0"></div>
							<?php if ( $couponsEnabled ) : ?>
								<div id="coupon-apply" class="coupon-apply-box">
									<?php 
										esc_html_e('Have a coupon?', 'seatreg');
									?>
									<input type="text" id="coupon-code-input" class="coupon-apply-box__input" />
									<div class="seatreg-btn white-btn" id="apply-coupon-btn">
										<span class="coupon-apply-box__apply-text"><?php esc_html_e('Apply', 'seatreg'); ?></span>
										<img src="<?php echo esc_url(SEATREG_PLUGIN_FOLDER_URL . 'img/ajax_loader.gif'); ?>" alt="Loading" class="coupon-apply-box__loading">
									</div>
									<div class="coupon-apply-box__message"></div>
								</div>
								<div id="coupon-applied" class="coupon-applied-box">
									<div class="coupon-applied-box__message">Coupon TERE applied</div>
									<div class="seatreg-btn red-btn coupon-applied-box__remove" id="remove-coupon-btn"><?php esc_html_e('Remove', 'seatreg'); ?></div>
								</div>
							<?php endif; ?>	
						<?php endif; ?>

						<div id="checkout" class="seatreg-btn green-btn">
							<?php
								esc_html_e('Next', 'seatreg');
							?>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div id="checkout-area" class="dialog-box overflow-y-scroll">
				<form id="checkoput-area-inner" class="dialog-box-inner border-box">
					<div id="checkout-close" class="close-btn">
						<div class="close-btn-bg"></div>
						<i class="fa fa-times-circle"></i>
					</div>
					<div class="checkout-header">
						<?php
							esc_html_e('Contact information', 'seatreg');
						?>
					</div>
					<div class="checkout-settings display-none">
						<div class="checkout-settings__copy">
							<label>
								<input type="checkbox" />
								<?php
									esc_html_e('Sync first entry values to others', 'seatreg');
								?>
							</label>
						</div>
					</div>
					<div id="checkout-input-area"></div>
					<button type="submit" id="checkout-confirm-btn" class="seatreg-btn green-btn">
						<?php 
							esc_html_e('Book', 'seatreg');
						?>
					</button>
					<img src="<?php echo esc_url(SEATREG_PLUGIN_FOLDER_URL . 'img/ajax_loader.gif'); ?>" alt="Loading" class="ajax-load">
					<div id="request-error"></div>
					<?php seatrag_generate_nonce_field('seatreg-booking-submit'); ?>
				</form>
			</div>

			<input type="hidden" name="pw" id="sub-pwd" value="<?php if(!empty($submittedPassword)) { echo esc_attr($submittedPassword); } ?>" />

			<div id="bottom-wrapper">
				<div class="mobile-cart">
					<div class="cart-icon-text">
						<span class="seats-in-cart">0</span> 
						<?php
							echo esc_html( sprintf( SeatregTerminologyService::agree(
								$seatNouns,
								/* translators: %s: the word the admin uses for seats, plural */
								__('%s selected', 'seatreg'),
								/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is masculine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('%s selected', 'seat word is masculine', 'seatreg'),
								/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is feminine in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('%s selected', 'seat word is feminine', 'seatreg'),
								/* translators: %s: the word the admin uses for seats, plural. Only used when the seat word is neuter in your language. If the sentence reads the same for every gender, give it the same translation as without this context. */
								_x('%s selected', 'seat word is neuter', 'seatreg')
							), $seatNouns->plural ) );
						?>
					</div>
					<div class="bottom-btn-wrap">
						<div class="bottom-btn">
							<?php 
								echo $data->seat_selection_btn_text ? esc_html($data->seat_selection_btn_text) : esc_html__('Open', 'seatreg');
							?>
						</div>
					</div>
				</div>
				<?php if ($showInfoButton): ?>
				<div class="room-nav-extra-info-btn center-fix">
					<i class="fa fa-info-circle"></i>
				</div>
				<?php endif; ?>
				<div class="mobile-legend">
					<?php 
						esc_html_e('Show legends', 'seatreg');
					?>
					<div class="bottom-btn-wrap">
						<div class="bottom-btn">
							<?php esc_html_e('Open', 'seatreg'); ?>
						</div>
					</div>
				</div>
			</div>

			<?php if ($showPoweredBy): ?>
			<div id="powered-by" class="powered-by">
				<a href="https://wordpress.org/plugins/seatreg/" target="_blank" class="powered-by__link">
					<span class="powered-by__text"><?php esc_html_e('Powered by', 'seatreg'); ?></span>
					<img src="<?php echo esc_url(SEATREG_PLUGIN_FOLDER_URL . '/img/seatreg_logo.png'); ?>" class="powered-by__logo" alt="SeatReg" />	
				</a>		
			</div>
			<?php endif; ?>

			<div id="email-conf" class="dialog-box">
				<div id="email-conf-inner" class="dialog-box-inner border-box animated zoomIn">
					<h2>
						<?php 
							esc_html_e('Email verification sent to', 'seatreg'); 
						?>
					<span id="email-send"></span></h2>
					<p>
					<?php 
						esc_html_e('Please confirm your email by following the instructions. Make sure you check your junk folders', 'seatreg');
					?>.
					</p>
					<button class="seatreg-btn green-btn refresh-btn">
						<?php 
							esc_html_e('OK', 'seatreg');
						?>
					</button>
				</div>
			</div>

			<div id="bookings-confirmed" class="dialog-box">
				<div id="bookings-confirmed-inner" class="dialog-box-inner border-box animated zoomIn">
					<h2 class="booking-confirmed-header">
						<?php 
							esc_html_e('Your booking is confirmed', 'seatreg');
						?>		
					</h2>
					<p>
						<span id="booking-confirmed-text"><?php esc_html_e('You can view your booking at the following link', 'seatreg'); ?></span><br>
						<a href="" class="booking-check-url" target="_blank"></a>
					</p>
					<p id="should-receive-update-email-text">
						<?php esc_html_e('You should also receive a booking update email', 'seatreg'); ?>
					</p>
					<button class="seatreg-btn green-btn refresh-btn">
						<?php 
							esc_html_e('OK', 'seatreg');
						?>
					</button>
				</div>
			</div>

			<div id="error" class="dialog-box">
				<div id="error-inner" class="dialog-box-inner border-box animated zoomIn">
					<h2>
						<?php 
							esc_html_e('Error', 'seatreg');
						?>
					</h2>
					<img src="<?php echo esc_url(SEATREG_PLUGIN_FOLDER_URL . '/img/monkey.png'); ?>" alt="monkey" />
					<p id="error-text"></p>
					<button class="refresh-btn">
						<?php 
							esc_html_e('OK', 'seatreg');
						?>
					</button>
				</div>
			</div>

			<?php if($registrationTime === 'wait' || $registrationTime === 'end') : ?>
					<div class="modal-bg"></div>
					<div id="time-notify" class="dialog-box" style="display:block">
						<div class="dialog-box-inner border-box">
							<div id="close-time" class="close-btn">
								<div class="close-btn-bg"></div>
								<i class="fa fa-times-circle"></i>
							</div>
					
							<?php
								if($registrationTime == 'wait') {
									$startDate = SeatregTimeService::getDateStringFromUnix($data->registration_start_timestamp, 'M j Y');
									$startTime = '';

									if( $registrationTimeRestoriction->registrationStartTime  ) {
										$startTime = $registrationTimeRestoriction->registrationStartTime . ' (' . $registrationTimeRestoriction->timezone . ')';
									}
									
									echo '<h3>', esc_html__('Not open yet', 'seatreg'), '</h3>';
									echo '<h4>', esc_html__('Registration starts', 'seatreg'), ': <span>', esc_html($startDate), '</span> ', esc_html($startTime), '</h4>';
								}else if($registrationTime == 'end') {
									$endDate = SeatregTimeService::getDateStringFromUnix($data->registration_end_timestamp, 'M j Y');
									$endTime = '';

									if( $registrationTimeRestoriction->registrationEndtTime  ) {
										$endTime = $registrationTimeRestoriction->registrationEndtTime . ' (' . $registrationTimeRestoriction->timezone . ')';
									}

									echo '<h3>', esc_html__('Closed', 'seatreg'), '</h3>';
									echo '<h4>', esc_html__('Registration ended', 'seatreg'), ': <span>', esc_html($endDate), '</span> ', esc_html($endTime), '</h4>';
								}
							?>
						</div>
					</div>
			<?php elseif ( $hasFailedTimeRestriction ) : ?>
				<div class="modal-bg"></div>
				<div id="time-notify" class="dialog-box" style="display:block">
					<div class="dialog-box-inner border-box">
						<div id="close-time" class="close-btn">
							<div class="close-btn-bg"></div>
							<i class="fa fa-times-circle"></i>
						</div>
						<div>
							<p>
								<?php if( $registrationTimeRestoriction->registrationStartCheck === false ) : ?>
									<?php esc_html_e('Registration has not yet started today', 'seatreg'); ?>
								<?php else: ?>
									<?php esc_html_e('Registration has ended for today', 'seatreg'); ?>
								<?php endif; ?>
							</p>
							<p>
								<?php echo esc_html($registrationTimeRestoriction->registrationOpenClosingText); ?>
							</p>
						</div>
					</div>
				</div>
			<?php elseif ( $needsToLogIn ) : ?>
				<div class="modal-bg"></div>
				<div id="login-notify" class="dialog-box" style="display:block">
					<div class="dialog-box-inner border-box">
						<div class="close-btn">
							<div class="close-btn-bg"></div>
							<i class="fa fa-times-circle"></i>
						</div>
						<div>
							<p>
								<?php esc_html_e('Please log in to make a booking', 'seatreg'); ?>
							</p>
						</div>
					</div>
				</div>
			<?php endif; ?>	

			<?php wp_footer(); ?>	
		<?php endif; //end of is registration open ?>  

	<?php else : ?>
		<form method="post" id="pwd-form">
			<h2>
				<?php 
					esc_html_e('Password protected', 'seatreg');
				?>
			</h2>
			<label for="reg-pwd">
				<?php 
					esc_html_e('Please enter password', 'seatreg');
				?>
			</label>
			<input type="password" name="reg_pwd" id="reg-pwd" /><br><br>
			<input type="submit" value="<?php esc_attr_e('OK', 'seatreg'); ?>" />
		</form>			
	<?php endif; ?>
</body>
</html>
