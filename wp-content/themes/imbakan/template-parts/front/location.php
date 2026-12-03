<?php
/**
 * Location: drawn map, directions, hours with today highlighted.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

$imbakan_today = imbakan_today_key();
$imbakan_areas = array_filter( array_map( 'trim', explode( ',', (string) imbakan_mod( 'service_area' ) ) ) );
?>
<section class="ib-section ib-location" id="location" aria-labelledby="ib-location-title">
	<div class="ib-wrap ib-location__grid">
		<figure class="ib-map">
			<svg viewBox="0 0 640 460" role="img" aria-labelledby="ib-map-title">
				<title id="ib-map-title"><?php esc_html_e( 'Illustrated map of the east Valley: Tempe to the west, Gilbert to the south, Apache Junction and the Superstition Mountains to the east. Imbakan is just off US-60 in east Mesa.', 'imbakan' ); ?></title>
				<rect width="640" height="460" fill="#EADFC9"/>
				<g stroke="#DCCDB1" stroke-width="1">
					<?php for ( $imbakan_x = 40; $imbakan_x < 640; $imbakan_x += 40 ) : ?>
						<path d="M<?php echo esc_attr( $imbakan_x ); ?> 0V460"/>
					<?php endfor; ?>
					<?php for ( $imbakan_y = 40; $imbakan_y < 460; $imbakan_y += 40 ) : ?>
						<path d="M0 <?php echo esc_attr( $imbakan_y ); ?>H640"/>
					<?php endfor; ?>
				</g>
				<!-- Salt River -->
				<path d="M0 92 C80 70 140 110 220 88 S360 40 430 60 S560 30 640 44" fill="none" stroke="#9DC3DA" stroke-width="10" stroke-linecap="round"/>
				<!-- Superstition Mountains -->
				<path d="M540 150 L566 110 L584 126 L604 92 L624 120 L640 108 V210 L600 196 L560 204Z" fill="#C79A78"/>
				<!-- freeways -->
				<g fill="none" stroke-linecap="round" stroke-linejoin="round">
					<path d="M0 262 H640" stroke="#182033" stroke-width="9"/>
					<path d="M90 0 V460" stroke="#182033" stroke-width="7"/>
					<path d="M90 130 C200 130 300 120 380 140 S470 200 470 262 S460 380 380 460" stroke="#5B5F68" stroke-width="7"/>
				</g>
				<g font-family="Instrument Sans, Arial, sans-serif" font-weight="700" font-size="12" fill="#F4EEE3">
					<rect x="20" y="252" width="46" height="20" rx="4" fill="#182033"/><text x="43" y="266" text-anchor="middle">US-60</text>
					<rect x="68" y="20" width="44" height="20" rx="4" fill="#182033"/><text x="90" y="34" text-anchor="middle">101</text>
					<rect x="300" y="112" width="44" height="20" rx="4" fill="#5B5F68"/><text x="322" y="126" text-anchor="middle">202</text>
				</g>
				<g font-family="Instrument Sans, Arial, sans-serif" font-size="15" font-weight="600" fill="#182033">
					<text x="112" y="214"><?php esc_html_e( 'Tempe', 'imbakan' ); ?></text>
					<text x="236" y="214"><?php esc_html_e( 'Mesa', 'imbakan' ); ?></text>
					<text x="236" y="372"><?php esc_html_e( 'Gilbert', 'imbakan' ); ?></text>
					<text x="112" y="372"><?php esc_html_e( 'Chandler', 'imbakan' ); ?></text>
					<text x="510" y="246"><?php esc_html_e( 'Apache Junction', 'imbakan' ); ?></text>
					<text x="480" y="420"><?php esc_html_e( 'Queen Creek', 'imbakan' ); ?></text>
					<text x="516" y="86" font-size="12" fill="#5B5F68"><?php esc_html_e( 'Superstition Mtns', 'imbakan' ); ?></text>
				</g>
				<!-- pin -->
				<g class="ib-map__pin">
					<circle cx="400" cy="244" r="26" fill="#A3432A" opacity=".18"/>
					<path d="M400 248 c-12 -14 -18 -22 -18 -30 a18 18 0 0 1 36 0 c0 8 -6 16 -18 30z" fill="#A3432A"/>
					<circle cx="400" cy="218" r="6" fill="#F4EEE3"/>
					<rect x="346" y="276" width="108" height="26" rx="4" fill="#182033"/>
					<text x="400" y="294" text-anchor="middle" font-family="Big Shoulders Stencil, Impact, sans-serif" font-size="17" font-weight="800" fill="#F2B13A">IMBAKAN</text>
				</g>
			</svg>
			<figcaption class="ib-caption"><?php esc_html_e( 'Illustration, not to scale. The street address is fictional.', 'imbakan' ); ?></figcaption>
		</figure>

		<div class="ib-location__info">
			<h2 class="ib-section__title" id="ib-location-title"><?php esc_html_e( 'Just off US-60 in east Mesa.', 'imbakan' ); ?></h2>
			<address class="ib-location__addr">
				<?php echo esc_html( imbakan_mod( 'street' ) ); ?><br>
				<?php echo esc_html( imbakan_mod( 'city' ) . ', ' . imbakan_mod( 'region' ) . ' ' . imbakan_mod( 'postcode' ) ); ?>
			</address>
			<p><?php esc_html_e( 'Four minutes from the Loop 202 interchange. Wide, paved drive aisles that a 26-foot truck can turn in, and a covered loading bay by the office with carts and dollies.', 'imbakan' ); ?></p>

			<div class="ib-location__actions">
				<a class="ib-btn ib-btn--night" href="<?php echo esc_attr( imbakan_tel() ); ?>"><?php echo imbakan_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?><?php echo esc_html( imbakan_mod( 'phone' ) ); ?></a>
				<?php if ( ! imbakan_is_demo() ) : ?>
					<a class="ib-btn ib-btn--line" href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( imbakan_address_line() ) ); ?>" rel="noopener" target="_blank"><?php esc_html_e( 'Open in Maps', 'imbakan' ); ?></a>
				<?php endif; ?>
			</div>

			<table class="ib-hours">
				<caption><?php esc_html_e( 'Office hours', 'imbakan' ); ?> <span><?php esc_html_e( '(Arizona time)', 'imbakan' ); ?></span></caption>
				<tbody>
					<?php foreach ( imbakan_days() as $imbakan_key => $imbakan_label ) : ?>
						<tr<?php echo $imbakan_key === $imbakan_today ? ' class="is-today"' : ''; ?>>
							<th scope="row"><?php echo esc_html( $imbakan_label ); ?><?php echo $imbakan_key === $imbakan_today ? ' <span class="ib-hours__today">' . esc_html__( 'Today', 'imbakan' ) . '</span>' : ''; ?></th>
							<td><?php echo esc_html( imbakan_format_range( imbakan_mod( 'hours_' . $imbakan_key ) ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
				<tfoot>
					<tr><th scope="row"><?php esc_html_e( 'Gate, every day', 'imbakan' ); ?></th><td><?php echo esc_html( imbakan_format_range( imbakan_mod( 'gate_hours' ) ) ); ?></td></tr>
				</tfoot>
			</table>

			<?php if ( $imbakan_areas ) : ?>
				<p class="ib-location__areas"><strong><?php esc_html_e( 'Customers come from', 'imbakan' ); ?></strong> <?php echo esc_html( implode( ' · ', $imbakan_areas ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
