<?php
/**
 * Data layer: published Units posts if any, else the samples, in one shape.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

/**
 * All units, sorted by type then floor area.
 *
 * @return array
 */
function imbakan_get_units() {
	static $units = null;
	if ( null !== $units ) {
		return $units;
	}

	$posts = get_posts(
		array(
			'post_type'        => 'imbakan_unit',
			'post_status'      => 'publish',
			'numberposts'      => 50,
			'orderby'          => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'suppress_filters' => false,
		)
	);

	$units = array();
	foreach ( $posts as $post ) {
		$width = (float) get_post_meta( $post->ID, '_imbakan_width', true );
		$depth = (float) get_post_meta( $post->ID, '_imbakan_depth', true );
		if ( $width <= 0 || $depth <= 0 ) {
			continue;
		}
		$fits    = (string) get_post_meta( $post->ID, '_imbakan_fits', true );
		$units[] = imbakan_unit_shape(
			array(
				'width' => $width,
				'depth' => $depth,
				'type'  => (string) get_post_meta( $post->ID, '_imbakan_type', true ),
				'price' => (float) get_post_meta( $post->ID, '_imbakan_price', true ),
				'left'  => (int) get_post_meta( $post->ID, '_imbakan_left', true ),
				'fits'  => '' !== $fits ? $fits : get_the_excerpt( $post ),
				'url'   => get_permalink( $post ),
			)
		);
	}

	$units = $units ? $units : imbakan_demo_units();

	$order = array_flip( array_keys( imbakan_unit_types() ) );
	usort(
		$units,
		static function ( $a, $b ) use ( $order ) {
			return array( $order[ $a['type'] ], $a['width'] * $a['depth'] ) <=> array( $order[ $b['type'] ], $b['width'] * $b['depth'] );
		}
	);

	/**
	 * Filter the units shown on the front page.
	 *
	 * @param array $units Units.
	 */
	$units = apply_filters( 'imbakan_units', $units );
	return $units;
}

/**
 * Whether the units come from the samples.
 *
 * @return bool
 */
function imbakan_units_are_samples() {
	$count = wp_count_posts( 'imbakan_unit' );
	return empty( $count->publish );
}

/**
 * Reviews (samples; filterable so a reviews plugin can replace them).
 *
 * @return array
 */
function imbakan_get_reviews() {
	return apply_filters( 'imbakan_reviews', imbakan_demo_reviews() );
}

/**
 * FAQ (filterable).
 *
 * @return array
 */
function imbakan_get_faq() {
	return apply_filters( 'imbakan_faq', imbakan_demo_faq() );
}

/**
 * Data the calculator needs in the browser.
 *
 * @return string JSON
 */
function imbakan_calc_json() {
	$units = array();
	foreach ( imbakan_get_units() as $u ) {
		if ( 'vehicle' === $u['type'] ) {
			continue;
		}
		$units[] = array(
			'key'   => $u['key'],
			'size'  => $u['size'],
			'w'     => $u['width'],
			'd'     => $u['depth'],
			'type'  => $u['type'],
			'price' => $u['price'],
			'left'  => $u['left'],
		);
	}
	$presets = array();
	foreach ( imbakan_calc_presets() as $id => $p ) {
		$presets[ $id ] = $p['items'];
	}
	$items = array();
	foreach ( imbakan_calc_items() as $item ) {
		$items[ $item['id'] ] = $item;
	}
	return wp_json_encode(
		array(
			'units'   => $units,
			'items'   => $items,
			'presets' => $presets,
		)
	);
}
