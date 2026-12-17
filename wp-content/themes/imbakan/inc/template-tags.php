<?php
/**
 * Template tags.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

/**
 * "Sample" label, shown only in demo mode.
 *
 * @param string $text Label text.
 * @return string HTML
 */
function imbakan_sample( $text = '' ) {
	if ( ! imbakan_is_demo() ) {
		return '';
	}
	$text = '' !== $text ? $text : __( 'Sample', 'imbakan' );
	return '<span class="ib-sample">' . esc_html( $text ) . '</span>';
}

/**
 * Phone digits for tel: links.
 *
 * @return string
 */
function imbakan_tel() {
	return 'tel:+1' . preg_replace( '/\D+/', '', (string) imbakan_mod( 'phone' ) );
}

/**
 * Single-line address.
 *
 * @return string
 */
function imbakan_address_line() {
	return sprintf( '%s, %s, %s %s', imbakan_mod( 'street' ), imbakan_mod( 'city' ), imbakan_mod( 'region' ), imbakan_mod( 'postcode' ) );
}

/**
 * Inline SVG icon from a small fixed set.
 *
 * @param string $name Icon name.
 * @param string $extra_class Extra class.
 * @return string HTML
 */
function imbakan_icon( $name, $extra_class = '' ) {
	$paths = array(
		'phone'  => '<path d="M5 3h3l2 5-2.5 1.5a11 11 0 0 0 5 5L14 12l5 2v3a2 2 0 0 1-2 2A15 15 0 0 1 3 5a2 2 0 0 1 2-2z"/>',
		'pin'    => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'clock'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'sun'    => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
		'snow'   => '<path d="M12 2v20M4 6l16 12M20 6 4 18"/>',
		'lock'   => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
		'check'  => '<path d="m5 12 4 4 10-10"/>',
		'menu'   => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'  => '<path d="M6 6l12 12M18 6 6 18"/>',
		'star'   => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
		'truck'  => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
		'camera' => '<path d="M4 7h11l4-2v10l-4-2H4z"/><path d="M8 13v6M5 19h6"/>',
		'drop'   => '<path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"/>',
		'bug'    => '<ellipse cx="12" cy="13" rx="4" ry="6"/><path d="M12 7V4M8 10 4 8M16 10l4-2M8 14H3M16 14h5M8 18l-3 2M16 18l3 2"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="ib-icon ' . esc_attr( $extra_class ) . '" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Star rating as text plus icons.
 *
 * @param int $stars 1–5.
 * @return string HTML
 */
function imbakan_stars( $stars ) {
	$stars = max( 1, min( 5, (int) $stars ) );
	$html  = '<span class="ib-stars" role="img" aria-label="' . esc_attr( sprintf( /* translators: %d: number of stars. */ _n( '%d out of 5 stars', '%d out of 5 stars', $stars, 'imbakan' ), $stars ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$html .= imbakan_icon( 'star', $i <= $stars ? 'is-on' : 'is-off' );
	}
	return $html . '</span>';
}

/**
 * Front-page section anchors, used when no menu is assigned.
 *
 * @return array anchor => label
 */
function imbakan_section_links() {
	return array(
		'units'      => __( 'Units & prices', 'imbakan' ),
		'calculator' => __( 'Size calculator', 'imbakan' ),
		'arizona'    => __( 'Built for Arizona', 'imbakan' ),
		'security'   => __( 'Security', 'imbakan' ),
		'location'   => __( 'Location', 'imbakan' ),
		'faq'        => __( 'FAQ', 'imbakan' ),
	);
}

/**
 * Fallback menu: front-page anchors.
 *
 * @param array $args wp_nav_menu args.
 */
function imbakan_menu_fallback( $args = array() ) {
	$base  = is_front_page() ? '' : home_url( '/' );
	$class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'ib-menu';
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( imbakan_section_links() as $anchor => $label ) {
		echo '<li><a href="' . esc_url( $base . '#' . $anchor ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Wordmark (or the custom logo when set).
 */
function imbakan_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<a class="ib-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<svg class="ib-brand__mark" viewBox="0 0 40 40" width="40" height="40" aria-hidden="true" focusable="false">
			<rect x="1" y="1" width="38" height="38" rx="3" fill="#182033"/>
			<path d="M7 16 20 8l13 8v17H7z" fill="#A3432A"/>
			<path d="M11 19h18v14H11z" fill="#F4EEE3"/>
			<path d="M11 22h18M11 25h18M11 28h18M11 31h18" stroke="#182033" stroke-width="1.2"/>
			<circle cx="31" cy="9" r="3.2" fill="#F2B13A"/>
		</svg>
		<span class="ib-brand__text">
			<span class="ib-brand__name"><?php echo esc_html( imbakan_mod( 'business_name' ) ); ?></span>
			<span class="ib-brand__kind"><?php echo esc_html( imbakan_mod( 'business_kind' ) ); ?></span>
		</span>
	</a>
	<?php
}

/**
 * Print a vertical colour ramp as flat SVG bands, each a little taller than its step so no seam shows.
 *
 * @param float  $x     Left.
 * @param float  $y     Top.
 * @param float  $w     Width.
 * @param float  $h     Height.
 * @param string $from  Top colour, #RRGGBB.
 * @param string $to    Bottom colour, #RRGGBB.
 * @param int    $steps Number of bands.
 */
function imbakan_svg_bands( $x, $y, $w, $h, $from, $to, $steps ) {
	$a    = array_map( 'hexdec', str_split( ltrim( $from, '#' ), 2 ) );
	$b    = array_map( 'hexdec', str_split( ltrim( $to, '#' ), 2 ) );
	$step = $h / $steps;
	for ( $i = 0; $i < $steps; $i++ ) {
		$k     = $steps > 1 ? $i / ( $steps - 1 ) : 0;
		$color = '#';
		foreach ( array( 0, 1, 2 ) as $c ) {
			$color .= sprintf( '%02X', (int) round( $a[ $c ] + ( $b[ $c ] - $a[ $c ] ) * $k ) );
		}
		$top    = $y + $step * $i;
		$height = $i === $steps - 1 ? $y + $h - $top : $step + 0.5;
		printf(
			'<rect x="%1$s" y="%2$s" width="%3$s" height="%4$s" fill="%5$s"/>',
			esc_attr( $x ),
			esc_attr( round( $top, 2 ) ),
			esc_attr( $w ),
			esc_attr( round( $height, 2 ) ),
			esc_attr( $color )
		);
	}
}
