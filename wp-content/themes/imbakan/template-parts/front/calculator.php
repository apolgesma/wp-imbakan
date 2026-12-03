<?php
/**
 * Storage size calculator: items packed onto a floor plan; the smallest unit they fit in wins.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

$imbakan_items   = imbakan_calc_items();
$imbakan_groups  = imbakan_calc_groups();
$imbakan_presets = imbakan_calc_presets();
?>
<section class="ib-section ib-calc" id="calculator" aria-labelledby="ib-calc-title">
	<div class="ib-wrap">
		<header class="ib-section__head ib-section__head--split">
			<div>
				<p class="ib-eyebrow ib-eyebrow--sun"><?php esc_html_e( 'Size calculator', 'imbakan' ); ?></p>
				<h2 class="ib-section__title" id="ib-calc-title"><?php esc_html_e( 'Tell us what’s coming. We’ll pack it on paper first.', 'imbakan' ); ?></h2>
			</div>
			<p class="ib-section__lede"><?php esc_html_e( 'Every item has its real footprint, stored the way our staff would store it: sofas on end, mattresses on edge, table legs off, boxes on top of dressers and four high on the floor. We lay it all out on the floor plan and pick the smallest unit it actually fits in, with a walkway kept clear in units deeper than 15 feet.', 'imbakan' ); ?></p>
		</header>

		<div class="ib-calc__layout" data-ib-calc data-calc="<?php echo esc_attr( imbakan_calc_json() ); ?>">
			<div class="ib-calc__inputs">
				<fieldset class="ib-calc__presets">
					<legend class="ib-calc__legend"><?php esc_html_e( 'Start from', 'imbakan' ); ?></legend>
					<div class="ib-chips">
						<?php foreach ( $imbakan_presets as $imbakan_id => $imbakan_preset ) : ?>
							<button class="ib-chip" type="button" data-ib-preset="<?php echo esc_attr( $imbakan_id ); ?>" aria-pressed="false"><?php echo esc_html( $imbakan_preset['label'] ); ?></button>
						<?php endforeach; ?>
						<button class="ib-chip ib-chip--ghost" type="button" data-ib-preset="clear" aria-pressed="false"><?php esc_html_e( 'Clear all', 'imbakan' ); ?></button>
					</div>
				</fieldset>

				<?php foreach ( $imbakan_groups as $imbakan_group => $imbakan_group_label ) : ?>
					<fieldset class="ib-calc__group">
						<legend class="ib-calc__legend"><?php echo esc_html( $imbakan_group_label ); ?></legend>
						<ul class="ib-calc__items">
							<?php
							foreach ( $imbakan_items as $imbakan_item ) :
								if ( $imbakan_item['group'] !== $imbakan_group ) {
									continue;
								}
								$imbakan_input_id = 'ib-item-' . $imbakan_item['id'];
								$imbakan_stack    = ! empty( $imbakan_item['stack'] );
								?>
								<li class="ib-calc__item<?php echo $imbakan_item['heat'] ? ' is-heat' : ''; ?>" data-ib-item="<?php echo esc_attr( $imbakan_item['id'] ); ?>">
									<label class="ib-calc__name" for="<?php echo esc_attr( $imbakan_input_id ); ?>">
										<?php echo esc_html( $imbakan_item['label'] ); ?>
										<?php if ( $imbakan_item['heat'] ) : ?>
											<span class="ib-heat" title="<?php esc_attr_e( 'Heat-sensitive', 'imbakan' ); ?>"><?php echo imbakan_icon( 'sun' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?><span class="screen-reader-text"><?php esc_html_e( '(heat-sensitive)', 'imbakan' ); ?></span></span>
										<?php endif; ?>
										<span class="ib-calc__dims">
											<?php
											if ( $imbakan_stack ) {
												esc_html_e( '18 in. cube, 4 high', 'imbakan' );
											} else {
												echo esc_html( imbakan_num( $imbakan_item['w'] ) . ' × ' . imbakan_num( $imbakan_item['d'] ) . ' ft' );
											}
											?>
										</span>
									</label>
									<div class="ib-stepper">
										<button class="ib-stepper__btn" type="button" data-ib-step="-1" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: item name. */ __( 'One fewer: %s', 'imbakan' ), $imbakan_item['label'] ) ); ?>" hidden>&minus;</button>
										<input class="ib-stepper__input" id="<?php echo esc_attr( $imbakan_input_id ); ?>" type="number" inputmode="numeric" min="0" max="<?php echo $imbakan_stack ? '200' : '20'; ?>" step="1" value="0">
										<button class="ib-stepper__btn" type="button" data-ib-step="1" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: item name. */ __( 'One more: %s', 'imbakan' ), $imbakan_item['label'] ) ); ?>" hidden>+</button>
									</div>
								</li>
							<?php endforeach; ?>
						</ul>
					</fieldset>
				<?php endforeach; ?>

				<a class="ib-calc__peek" href="#ib-calc-result-title" hidden data-ib-peek>
					<span class="ib-calc__peek-text" data-ib-peek-text></span>
					<span class="ib-calc__peek-go"><?php esc_html_e( 'See plan', 'imbakan' ); ?> <?php echo imbakan_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?></span>
				</a>
			</div>

			<aside class="ib-calc__result" aria-labelledby="ib-calc-result-title">
				<div class="ib-calc__card">
					<h3 class="ib-calc__result-title" id="ib-calc-result-title"><?php esc_html_e( 'Your floor plan', 'imbakan' ); ?></h3>

					<div class="ib-calc__nojs">
						<p><?php esc_html_e( 'The floor plan needs JavaScript. Without it, the unit cards above say what usually fits in each size, and we are glad to help on the phone.', 'imbakan' ); ?></p>
						<a class="ib-btn ib-btn--copper" href="<?php echo esc_attr( imbakan_tel() ); ?>"><?php echo esc_html( imbakan_mod( 'phone' ) ); ?></a>
					</div>

					<div class="ib-calc__live" data-ib-calc-live hidden>
						<div class="ib-calc__rec">
							<p class="ib-calc__rec-label" data-ib-rec-label><?php esc_html_e( 'Add a few things to begin', 'imbakan' ); ?></p>
							<p class="ib-calc__rec-size" data-ib-rec-size>—</p>
							<p class="ib-calc__rec-type" data-ib-rec-type></p>
						</div>

						<div class="ib-calc__plan" data-ib-plan></div>

						<dl class="ib-calc__stats">
							<div><dt><?php esc_html_e( 'Floor used', 'imbakan' ); ?></dt><dd data-ib-stat-floor>0%</dd></div>
							<div><dt><?php esc_html_e( 'Pieces', 'imbakan' ); ?></dt><dd data-ib-stat-pieces>0</dd></div>
							<div><dt><?php esc_html_e( 'Boxes and bins', 'imbakan' ); ?></dt><dd data-ib-stat-boxes>0</dd></div>
						</dl>

						<p class="ib-calc__why" data-ib-why></p>

						<div class="ib-calc__options" data-ib-options></div>

						<a class="ib-btn ib-btn--copper ib-btn--block ib-btn--lg" href="#reserve" data-ib-calc-reserve aria-disabled="true"><?php esc_html_e( 'Reserve this unit', 'imbakan' ); ?></a>
						<p class="ib-calc__fine"><?php esc_html_e( 'Free to reserve. If it turns out too small on move-in day, we swap it for the next size up at no charge.', 'imbakan' ); ?></p>
					</div>
					<p class="screen-reader-text" aria-live="polite" data-ib-calc-status></p>
				</div>
			</aside>
		</div>
	</div>
</section>
