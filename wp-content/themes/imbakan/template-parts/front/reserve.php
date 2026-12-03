<?php
/**
 * Reserve now: the primary conversion. Demo form by default (sends and stores nothing),
 * or a booking plugin's shortcode set in the Customizer.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

$imbakan_units   = imbakan_get_units();
$imbakan_types   = imbakan_unit_types();
$imbakan_prefill = imbakan_reserve_prefill();
$imbakan_mode    = imbakan_mod( 'reserve_mode' );
$imbakan_code    = imbakan_mod( 'reserve_shortcode' );
$imbakan_fee     = (float) imbakan_mod( 'admin_fee' );
$imbakan_mil     = (float) imbakan_mod( 'military_percent' );
$imbakan_promo   = (string) imbakan_mod( 'promo' );
$imbakan_hold    = (int) imbakan_mod( 'hold_days' );

$imbakan_selected = $imbakan_prefill['unit'];
if ( '' === $imbakan_selected ) {
	$imbakan_keys     = wp_list_pluck( $imbakan_units, 'key' );
	$imbakan_selected = in_array( '10x10-climate', $imbakan_keys, true ) ? '10x10-climate' : $imbakan_keys[0];
}
$imbakan_current = $imbakan_units[0];
foreach ( $imbakan_units as $imbakan_unit ) {
	if ( $imbakan_unit['key'] === $imbakan_selected ) {
		$imbakan_current = $imbakan_unit;
	}
}

$imbakan_tz    = new DateTimeZone( (string) imbakan_mod( 'timezone' ) );
$imbakan_today = new DateTimeImmutable( 'today', $imbakan_tz );
$imbakan_first = $imbakan_promo ? 1 : $imbakan_current['price'];

$imbakan_config = array(
	'fee'      => $imbakan_fee,
	'military' => $imbakan_mil,
	'promo'    => '' !== $imbakan_promo,
	'hold'     => $imbakan_hold,
	'units'    => array(),
);
foreach ( $imbakan_units as $imbakan_unit ) {
	$imbakan_config['units'][ $imbakan_unit['key'] ] = array(
		'name'  => imbakan_unit_name( $imbakan_unit ),
		'price' => $imbakan_unit['price'],
		'left'  => $imbakan_unit['left'],
	);
}
?>
<section class="ib-section ib-reserve" id="reserve" aria-labelledby="ib-reserve-title">
	<div class="ib-wrap">
		<header class="ib-reserve__head">
			<div>
				<p class="ib-eyebrow ib-eyebrow--sun"><?php esc_html_e( 'Reserve now', 'imbakan' ); ?></p>
				<h2 class="ib-reserve__title" id="ib-reserve-title"><?php esc_html_e( 'Hold your unit. Pay nothing today.', 'imbakan' ); ?></h2>
			</div>
			<ol class="ib-reserve__steps">
				<li>
					<strong><?php esc_html_e( 'Tonight', 'imbakan' ); ?></strong>
					<?php
					/* translators: %d: number of days. */
					echo esc_html( sprintf( _n( 'Reserve here. No card. We hold the unit and price %d day.', 'Reserve here. No card. We hold the unit and price %d days.', $imbakan_hold, 'imbakan' ), $imbakan_hold ) );
					?>
				</li>
				<li>
					<strong><?php esc_html_e( 'Before you come', 'imbakan' ); ?></strong>
					<?php esc_html_e( 'Sign the lease on your phone; the gate code arrives by text.', 'imbakan' ); ?>
				</li>
				<li>
					<strong><?php esc_html_e( 'Move-in day', 'imbakan' ); ?></strong>
					<?php esc_html_e( 'Gate opens 5 AM. Carts wait under the canopy; the 15-ft truck is free for 4 hours.', 'imbakan' ); ?>
				</li>
			</ol>
		</header>

		<?php if ( 'shortcode' === $imbakan_mode && '' !== $imbakan_code ) : ?>
			<div class="ib-reserve__plugin">
				<?php echo do_shortcode( $imbakan_code ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plugin output. ?>
			</div>
		<?php else : ?>
			<div class="ib-reserve__grid" data-ib-reserve data-config="<?php echo esc_attr( wp_json_encode( $imbakan_config ) ); ?>">
				<form class="ib-form" action="#reserve" method="get" novalidate data-ib-reserve-form>
					<div class="ib-form__errors" tabindex="-1" hidden data-ib-errors>
						<h3><?php esc_html_e( 'A few things to fix', 'imbakan' ); ?></h3>
						<ul></ul>
					</div>

					<div class="ib-form__row">
						<div class="ib-field ib-field--wide">
							<label for="ib-unit"><?php esc_html_e( 'Unit', 'imbakan' ); ?></label>
							<select id="ib-unit" name="unit" required>
								<?php
								foreach ( $imbakan_types as $imbakan_type => $imbakan_type_label ) :
									$imbakan_opts = wp_list_filter( $imbakan_units, array( 'type' => $imbakan_type ) );
									if ( ! $imbakan_opts ) {
										continue;
									}
									?>
									<optgroup label="<?php echo esc_attr( $imbakan_type_label ); ?>">
										<?php foreach ( $imbakan_opts as $imbakan_unit ) : ?>
											<option value="<?php echo esc_attr( $imbakan_unit['key'] ); ?>" <?php selected( $imbakan_unit['key'], $imbakan_selected ); ?> <?php disabled( 0, $imbakan_unit['left'] ); ?>>
												<?php
												echo esc_html(
													sprintf(
														/* translators: 1: unit name, 2: monthly price, 3: units left. */
														__( '%1$s · %2$s/mo · %3$d left', 'imbakan' ),
														imbakan_unit_name( $imbakan_unit ),
														imbakan_money( $imbakan_unit['price'] ),
														$imbakan_unit['left']
													)
												);
												?>
											</option>
										<?php endforeach; ?>
									</optgroup>
								<?php endforeach; ?>
							</select>
						</div>
					</div>

					<div class="ib-form__row">
						<div class="ib-field">
							<label for="ib-date"><?php esc_html_e( 'Move-in date', 'imbakan' ); ?></label>
							<input id="ib-date" name="date" type="date" required min="<?php echo esc_attr( $imbakan_today->format( 'Y-m-d' ) ); ?>" max="<?php echo esc_attr( $imbakan_today->modify( '+' . max( 1, $imbakan_hold ) . ' days' )->format( 'Y-m-d' ) ); ?>" aria-describedby="ib-date-hint">
							<p class="ib-field__hint" id="ib-date-hint">
								<?php
								/* translators: %d: number of days. */
								echo esc_html( sprintf( _n( 'Within the next %d day. Moving later? Call us.', 'Within the next %d days. Moving later? Call us.', $imbakan_hold, 'imbakan' ), $imbakan_hold ) );
								?>
							</p>
						</div>
						<div class="ib-field">
							<label for="ib-name"><?php esc_html_e( 'Full name', 'imbakan' ); ?></label>
							<input id="ib-name" name="name" type="text" autocomplete="name" required>
						</div>
					</div>

					<div class="ib-form__row">
						<div class="ib-field">
							<label for="ib-phone"><?php esc_html_e( 'Mobile phone', 'imbakan' ); ?></label>
							<input id="ib-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" required aria-describedby="ib-phone-hint">
							<p class="ib-field__hint" id="ib-phone-hint"><?php esc_html_e( 'For the lease link and gate code.', 'imbakan' ); ?></p>
						</div>
						<div class="ib-field">
							<label for="ib-email"><?php esc_html_e( 'Email', 'imbakan' ); ?> <span class="ib-field__opt"><?php esc_html_e( '(optional)', 'imbakan' ); ?></span></label>
							<input id="ib-email" name="email" type="email" autocomplete="email">
						</div>
					</div>

					<label class="ib-check">
						<input type="checkbox" name="military" value="1" data-ib-military>
						<span>
							<?php
							/* translators: %s: discount percent. */
							echo esc_html( sprintf( __( 'I’m active duty or a veteran (%s%% off every month, ID at move-in)', 'imbakan' ), imbakan_num( $imbakan_mil ) ) );
							?>
						</span>
					</label>

					<?php if ( imbakan_is_demo() ) : ?>
						<p class="ib-form__demo"><?php esc_html_e( 'Demo form: it checks your entries and shows a confirmation, but sends nothing and stores nothing.', 'imbakan' ); ?></p>
					<?php endif; ?>

					<button class="ib-btn ib-btn--copper ib-btn--lg ib-btn--block" type="submit" disabled data-ib-submit>
						<?php esc_html_e( 'Reserve my unit · $0 today', 'imbakan' ); ?>
					</button>
					<p class="ib-form__nojs">
						<?php esc_html_e( 'Online reservations need JavaScript. Call us and we will hold a unit for you:', 'imbakan' ); ?>
						<a href="<?php echo esc_attr( imbakan_tel() ); ?>"><?php echo esc_html( imbakan_mod( 'phone' ) ); ?></a>
					</p>
				</form>

				<aside class="ib-ticket" aria-labelledby="ib-ticket-title" data-ib-ticket>
					<div class="ib-ticket__head">
						<p class="ib-ticket__kicker" id="ib-ticket-title"><?php esc_html_e( 'Your reservation', 'imbakan' ); ?></p>
						<p class="ib-ticket__unit" data-ib-t-unit><?php echo esc_html( imbakan_unit_name( $imbakan_current ) ); ?></p>
						<p class="ib-ticket__left" data-ib-t-left>
							<?php
							/* translators: %d: units left. */
							echo esc_html( sprintf( _n( '%d left at this price', '%d left at this price', $imbakan_current['left'], 'imbakan' ), $imbakan_current['left'] ) );
							?>
						</p>
					</div>
					<dl class="ib-ticket__lines">
						<div><dt><?php esc_html_e( 'Monthly rate', 'imbakan' ); ?></dt><dd data-ib-t-rate><?php echo esc_html( imbakan_money( $imbakan_current['price'] ) ); ?></dd></div>
						<div data-ib-t-mil-row hidden><dt><?php esc_html_e( 'Military discount', 'imbakan' ); ?></dt><dd data-ib-t-mil></dd></div>
						<div>
							<dt><?php echo $imbakan_promo ? esc_html__( 'First month, online offer', 'imbakan' ) : esc_html__( 'First month', 'imbakan' ); ?></dt>
							<dd data-ib-t-first><?php echo esc_html( imbakan_money( $imbakan_first ) ); ?></dd>
						</div>
						<div><dt><?php esc_html_e( 'Admin fee, one time', 'imbakan' ); ?></dt><dd><?php echo esc_html( imbakan_money( $imbakan_fee ) ); ?></dd></div>
						<div class="ib-ticket__total"><dt><?php esc_html_e( 'Due at move-in', 'imbakan' ); ?></dt><dd data-ib-t-due><?php echo esc_html( imbakan_money( $imbakan_first + $imbakan_fee ) ); ?></dd></div>
						<div class="ib-ticket__today"><dt><?php esc_html_e( 'Due today', 'imbakan' ); ?></dt><dd>$0</dd></div>
					</dl>
					<p class="ib-ticket__then" data-ib-t-then>
						<?php
						/* translators: %s: monthly price. */
						echo esc_html( sprintf( __( 'Then %s a month. Cancel any time before your next billing date.', 'imbakan' ), imbakan_money( $imbakan_current['price'] ) ) );
						?>
					</p>
					<p class="ib-ticket__fine">
						<?php esc_html_e( 'Bring a disc lock, or buy one at the office for $15.', 'imbakan' ); ?>
						<?php echo imbakan_sample( __( 'Sample prices', 'imbakan' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in function. ?>
					</p>
				</aside>

				<div class="ib-done" hidden tabindex="-1" data-ib-done>
					<p class="ib-done__stamp"><?php esc_html_e( 'Held', 'imbakan' ); ?></p>
					<h3 class="ib-done__title" data-ib-done-title></h3>
					<p data-ib-done-text></p>
					<?php if ( imbakan_is_demo() ) : ?>
						<p class="ib-done__demo"><strong><?php esc_html_e( 'Demo only.', 'imbakan' ); ?></strong> <?php esc_html_e( 'Nothing was sent or stored, and no unit is actually held. On a live site this is where the booking system confirms by text.', 'imbakan' ); ?></p>
					<?php endif; ?>
					<button class="ib-btn ib-btn--line" type="button" data-ib-edit><?php esc_html_e( 'Change the details', 'imbakan' ); ?></button>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
