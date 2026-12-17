<?php
/**
 * Hero: the promise, two calls to action and the facade at golden hour.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

$imbakan_units = imbakan_get_units();
$imbakan_from  = min( wp_list_pluck( $imbakan_units, 'price' ) );
$imbakan_doors = array(
	array( 54, 'B-112' ),
	array( 186, 'B-113' ),
	array( 318, 'B-114' ),
	array( 450, 'B-115' ),
);
?>
<section class="ib-hero" aria-labelledby="ib-hero-title">
	<div class="ib-wrap ib-hero__grid">
		<div class="ib-hero__copy">
			<p class="ib-hero__kicker"><?php echo esc_html( imbakan_mod( 'hero_eyebrow' ) ); ?></p>
			<h1 class="ib-hero__title" id="ib-hero-title"><?php echo esc_html( imbakan_mod( 'hero_title' ) ); ?></h1>
			<p class="ib-hero__text"><?php echo esc_html( imbakan_mod( 'hero_text' ) ); ?></p>

			<div class="ib-hero__actions">
				<a class="ib-btn ib-btn--copper ib-btn--lg" href="#reserve"><?php echo esc_html( imbakan_mod( 'cta_label' ) ); ?> <?php echo imbakan_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?></a>
				<a class="ib-btn ib-btn--line ib-btn--lg" href="#calculator"><?php esc_html_e( 'What size do I need?', 'imbakan' ); ?></a>
			</div>

			<p class="ib-hero__facts">
				<span><strong><?php esc_html_e( '$0', 'imbakan' ); ?></strong> <?php esc_html_e( 'to reserve, no card', 'imbakan' ); ?></span>
				<span>
					<?php
					/* translators: %s: lowest monthly price. */
					echo wp_kses( sprintf( __( 'Units from <strong>%s</strong>/mo', 'imbakan' ), esc_html( imbakan_money( $imbakan_from ) ) ), array( 'strong' => array() ) );
					?>
				</span>
				<?php if ( imbakan_mod( 'promo' ) ) : ?>
					<span><?php echo esc_html( imbakan_mod( 'promo' ) ); ?></span>
				<?php endif; ?>
				<span>
					<strong><?php echo esc_html( imbakan_mod( 'rating' ) ); ?>★</strong>
					<?php
					/* translators: %s: number of reviews. */
					echo esc_html( sprintf( __( '%s reviews', 'imbakan' ), number_format_i18n( (float) imbakan_mod( 'review_count' ) ) ) );
					?>
				</span>
				<?php echo imbakan_sample(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in function. ?>
			</p>
		</div>

		<figure class="ib-hero__art">
			<div class="ib-facade">
				<svg class="ib-facade__svg" viewBox="0 0 640 620" role="img" aria-labelledby="ib-facade-title">
					<title id="ib-facade-title"><?php esc_html_e( 'Illustration: a row of storage units at sunset, the Superstition Mountains behind. Unit B-114 is open; inside it is cool and shaded, with boxes stacked on the floor, and its blue light spills onto the hot pavement.', 'imbakan' ); ?></title>
					<defs>
						<pattern id="ib-ribs" width="12" height="10" patternUnits="userSpaceOnUse">
							<rect width="12" height="10" fill="#2B3A55"/>
							<rect y="0" width="12" height="1.5" fill="#40527A"/>
							<rect y="8" width="12" height="2" fill="#1E2A40"/>
						</pattern>
						<clipPath id="ib-door-clip"><rect x="318" y="332" width="112" height="168"/></clipPath>
					</defs>

					<!-- Gradients here are flat painted bands: SVG gradients stall the first paint while their shaders compile. -->
					<rect width="640" height="620" fill="#F8E2BD"/>
					<?php imbakan_svg_bands( 0, 0, 640, 340, '#E9A65A', '#F6D9AA', 28 ); ?>
					<g class="ib-facade__sun">
						<circle cx="560" cy="246" r="70" fill="#F7C463" opacity=".35"/>
						<circle cx="560" cy="246" r="40" fill="#F6B53D"/>
					</g>

					<!-- Superstition Mountains, with Weaver's Needle -->
					<path d="M0 300 L60 292 L110 296 L150 270 L190 262 L214 238 L238 232 L256 216 L264 216 L270 184 L276 184 L282 214 L302 210 L332 222 L362 216 L394 196 L432 188 L472 192 L502 206 L532 230 L640 262 V340 H0Z" fill="#B98366"/>
					<path d="M0 312 L80 304 L160 314 L240 300 L320 312 L420 302 L520 314 L640 304 V340 H0Z" fill="#A8735A"/>

					<!-- ground -->
					<rect y="326" width="640" height="294" fill="#EAD9BD"/>
					<rect y="500" width="640" height="120" fill="#DCC6A2"/>
					<g fill="#C9AF86">
						<circle cx="80" cy="590" r="2"/><circle cx="196" cy="604" r="1.6"/><circle cx="352" cy="596" r="2"/><circle cx="470" cy="612" r="1.6"/><circle cx="604" cy="588" r="2"/>
					</g>

					<!-- building's long shadow, cast left by the low sun -->
					<path class="ib-facade__shadow" d="M30 500 H610 L520 586 H-60Z" fill="#182033" opacity=".2"/>

					<!-- building -->
					<rect x="30" y="290" width="580" height="210" fill="#EFE4D1"/>
					<rect x="22" y="266" width="596" height="28" fill="#182033"/>
					<rect x="22" y="294" width="596" height="6" fill="#A3432A"/>
					<text x="40" y="286" fill="#F4EEE3" font-family="Big Shoulders Stencil, Impact, sans-serif" font-size="18" font-weight="800" letter-spacing="3">IMBAKAN SELF STORAGE</text>
					<text x="602" y="286" fill="#F2B13A" font-family="Big Shoulders Stencil, Impact, sans-serif" font-size="13" font-weight="700" letter-spacing="2" text-anchor="end">BLDG B · CLIMATE CONTROLLED</text>

					<?php foreach ( $imbakan_doors as $imbakan_i => $imbakan_door ) : ?>
						<?php
						$imbakan_x    = $imbakan_door[0];
						$imbakan_open = 2 === $imbakan_i;
						?>
						<rect x="<?php echo esc_attr( $imbakan_x - 6 ); ?>" y="326" width="124" height="174" fill="#E2D3BA"/>
						<?php if ( $imbakan_open ) : ?>
							<?php imbakan_svg_bands( 318, 332, 112, 168, '#22344F', '#3F5F7C', 14 ); ?>
							<g clip-path="url(#ib-door-clip)">
								<rect x="326" y="446" width="40" height="54" fill="#D9BF93"/>
								<rect x="328" y="410" width="36" height="36" fill="#CDAF80"/>
								<rect x="372" y="456" width="50" height="44" fill="#D9BF93"/>
								<path d="M326 472 h40 M372 478 h50 M328 428 h36" stroke="#B7976A" stroke-width="2"/>
								<rect x="384" y="398" width="28" height="58" fill="#6E8299"/>
								<rect x="318" y="332" width="112" height="168" fill="#BFE0F2" opacity=".1"/>
								<rect class="ib-facade__door" x="318" y="332" width="112" height="168" fill="url(#ib-ribs)"/>
							</g>
						<?php else : ?>
							<rect x="<?php echo esc_attr( $imbakan_x ); ?>" y="332" width="112" height="168" fill="url(#ib-ribs)"/>
							<rect x="<?php echo esc_attr( $imbakan_x ); ?>" y="492" width="112" height="8" fill="#16203A"/>
							<rect x="<?php echo esc_attr( $imbakan_x + 50 ); ?>" y="482" width="12" height="8" rx="1" fill="#8A96AC"/>
							<circle cx="<?php echo esc_attr( $imbakan_x + 56 ); ?>" cy="492" r="3.2" fill="#F2B13A"/>
						<?php endif; ?>
						<rect x="<?php echo esc_attr( $imbakan_x + 30 ); ?>" y="306" width="52" height="18" rx="2" fill="#182033"/>
						<text x="<?php echo esc_attr( $imbakan_x + 56 ); ?>" y="320" fill="#F4EEE3" font-family="Big Shoulders Stencil, Impact, sans-serif" font-size="14" font-weight="800" text-anchor="middle" letter-spacing="1"><?php echo esc_html( $imbakan_door[1] ); ?></text>
					<?php endforeach; ?>

					<!-- eave shadow across the door heads -->
					<path d="M30 300 H610 V318 L30 346Z" fill="#182033" opacity=".16"/>

					<!-- saguaro and its shadow -->
					<path d="M598 504 L470 560 L476 566 L606 508Z" fill="#182033" opacity=".18"/>
					<g fill="#5E6F52">
						<rect x="590" y="374" width="18" height="134" rx="9"/>
						<path d="M590 438 h-14 a9 9 0 0 1 -9 -9 v-28 a7.5 7.5 0 0 1 15 0 v21 h8z"/>
						<path d="M608 420 h12 a9 9 0 0 0 9 -9 v-26 a7.5 7.5 0 0 0 -15 0 v19 h-6z"/>
					</g>
					<path d="M599 382 V504 M594 392 V500 M604 392 V500" stroke="#4C5B42" stroke-width="1.4"/>

					<!-- dusk deepens as the page scrolls; the open unit's light stays on top of it -->
					<rect class="ib-facade__dusk" width="640" height="620" fill="#2B2440" opacity="0"/>
					<g class="ib-facade__spill" fill="#BFE0F2">
						<?php
						// Light spilling from the open door: a trapezoid in bands that fade out away from it.
						for ( $imbakan_b = 0, $imbakan_n = 10; $imbakan_b < $imbakan_n; $imbakan_b++ ) {
							$imbakan_y0 = 500 + 86 * $imbakan_b / $imbakan_n;
							$imbakan_y1 = 500 + 86 * ( $imbakan_b + 1 ) / $imbakan_n;
							printf(
								'<path d="M%1$s %2$s H%3$s L%4$s %5$s H%6$sZ" fill-opacity="%7$s"/>',
								esc_attr( round( 318 - 42 * ( $imbakan_y0 - 500 ) / 86, 2 ) ),
								esc_attr( round( $imbakan_y0, 2 ) ),
								esc_attr( round( 430 + 40 * ( $imbakan_y0 - 500 ) / 86, 2 ) ),
								esc_attr( round( 430 + 40 * ( $imbakan_y1 - 500 ) / 86, 2 ) ),
								esc_attr( round( $imbakan_y1, 2 ) ),
								esc_attr( round( 318 - 42 * ( $imbakan_y1 - 500 ) / 86, 2 ) ),
								esc_attr( round( 0.75 * ( 1 - ( $imbakan_b + 0.5 ) / $imbakan_n ), 3 ) )
							);
						}
						?>
					</g>
				</svg>

				<p class="ib-thermo ib-thermo--out">
					<span class="ib-thermo__label"><?php esc_html_e( 'Outside, July, 3 PM', 'imbakan' ); ?></span>
					<span class="ib-thermo__value">112°F</span>
				</p>
				<p class="ib-thermo ib-thermo--in">
					<span class="ib-thermo__label"><?php esc_html_e( 'Inside B-114', 'imbakan' ); ?></span>
					<span class="ib-thermo__value">76°F</span>
				</p>
			</div>
			<figcaption class="ib-caption">
				<?php esc_html_e( 'Illustration. Climate-controlled buildings are held between 55°F and 80°F all year.', 'imbakan' ); ?>
				<?php echo imbakan_sample( __( 'Sample readings', 'imbakan' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in function. ?>
			</figcaption>
		</figure>
	</div>
</section>
