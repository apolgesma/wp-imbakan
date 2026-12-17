<?php
/**
 * Enqueue styles and scripts from assets.json, the single asset manifest: one list of
 * files, each with a context (all, front, inner) that decides where it loads.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

/**
 * Parsed asset manifest.
 *
 * @return array
 */
function imbakan_asset_manifest() {
	static $manifest = null;
	if ( null === $manifest ) {
		$path     = get_template_directory() . '/assets.json';
		$json     = is_readable( $path ) ? file_get_contents( $path ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
		$manifest = json_decode( (string) $json, true );
		if ( ! is_array( $manifest ) ) {
			$manifest = array();
		}
	}
	return $manifest;
}

/**
 * Whether a manifest entry applies to the current request.
 *
 * @param string $context all | front | inner.
 * @return bool
 */
function imbakan_asset_in_context( $context ) {
	switch ( $context ) {
		case 'front':
			return is_front_page();
		case 'inner':
			return ! is_front_page();
		default:
			return true;
	}
}

/**
 * Enqueue manifest styles and scripts.
 */
function imbakan_enqueue_assets() {
	$manifest = imbakan_asset_manifest();
	$uri      = get_template_directory_uri();
	$version  = isset( $manifest['version'] ) ? $manifest['version'] : null;

	foreach ( isset( $manifest['styles'] ) ? $manifest['styles'] : array() as $style ) {
		if ( imbakan_asset_in_context( isset( $style['context'] ) ? $style['context'] : 'all' ) ) {
			wp_enqueue_style(
				$style['handle'],
				$uri . '/' . $style['src'],
				isset( $style['deps'] ) ? $style['deps'] : array(),
				isset( $style['version'] ) ? $style['version'] : $version
			);
			// A known path lets WordPress print the file inline instead of render-blocking.
			wp_style_add_data( $style['handle'], 'path', get_template_directory() . '/' . $style['src'] );
		}
	}

	foreach ( isset( $manifest['scripts'] ) ? $manifest['scripts'] : array() as $script ) {
		if ( imbakan_asset_in_context( isset( $script['context'] ) ? $script['context'] : 'all' ) ) {
			wp_enqueue_script(
				$script['handle'],
				$uri . '/' . $script['src'],
				isset( $script['deps'] ) ? $script['deps'] : array(),
				isset( $script['version'] ) ? $script['version'] : $version,
				array(
					'in_footer' => true,
					'strategy'  => isset( $script['strategy'] ) ? $script['strategy'] : 'defer',
				)
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'imbakan_enqueue_assets' );

/**
 * Room to inline the theme's styles (about 55 KB raw, 11 KB compressed): no blocking CSS requests.
 *
 * @param int $limit Bytes.
 * @return int
 */
function imbakan_inline_styles_limit( $limit ) {
	return max( (int) $limit, 100000 );
}
add_filter( 'styles_inline_size_limit', 'imbakan_inline_styles_limit' );

/**
 * Skip the emoji polyfill: every current browser draws emoji natively.
 */
function imbakan_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
}
add_action( 'init', 'imbakan_disable_emoji' );

/**
 * Preload critical fonts listed in the manifest.
 */
function imbakan_preload_assets() {
	$manifest = imbakan_asset_manifest();
	foreach ( isset( $manifest['preload'] ) ? $manifest['preload'] : array() as $item ) {
		if ( ! imbakan_asset_in_context( isset( $item['context'] ) ? $item['context'] : 'all' ) ) {
			continue;
		}
		printf(
			'<link rel="preload" href="%1$s" as="%2$s" type="%3$s" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . '/' . $item['href'] ),
			esc_attr( $item['as'] ),
			esc_attr( $item['type'] )
		);
	}
}
add_action( 'wp_head', 'imbakan_preload_assets', 2 );
