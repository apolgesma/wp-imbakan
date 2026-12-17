<?php
/**
 * Theme supports, menus, search visibility, head tags.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme supports and menus.
 */
function imbakan_setup() {
	load_theme_textdomain( 'imbakan', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'editor-color-palette',
		array(
			array(
				'name'  => __( 'Night', 'imbakan' ),
				'slug'  => 'night',
				'color' => '#182033',
			),
			array(
				'name'  => __( 'Copper', 'imbakan' ),
				'slug'  => 'copper',
				'color' => '#A3432A',
			),
			array(
				'name'  => __( 'Caliche', 'imbakan' ),
				'slug'  => 'caliche',
				'color' => '#F4EEE3',
			),
			array(
				'name'  => __( 'Sage', 'imbakan' ),
				'slug'  => 'sage',
				'color' => '#5E6F52',
			),
		)
	);

	set_post_thumbnail_size( 960, 600, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'imbakan' ),
			'footer'  => __( 'Footer menu', 'imbakan' ),
		)
	);
}
add_action( 'after_setup_theme', 'imbakan_setup' );

/**
 * Content width for embeds.
 */
function imbakan_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'imbakan_content_width', 0 );

/**
 * Keep the site out of search engines when the Customizer setting asks for it.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function imbakan_robots( $robots ) {
	if ( imbakan_mod( 'hide_from_search' ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'imbakan_robots' );

/**
 * Robots.txt disallows everything while the site is hidden from search engines.
 *
 * @param string $output Robots.txt.
 * @return string
 */
function imbakan_robots_txt( $output ) {
	if ( imbakan_mod( 'hide_from_search' ) ) {
		return "User-agent: *\nDisallow: /\n";
	}
	return $output;
}
add_filter( 'robots_txt', 'imbakan_robots_txt', 99 );

/**
 * Meta description and theme colour.
 */
function imbakan_head_meta() {
	if ( is_front_page() ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( imbakan_mod( 'tagline' ) ) );
	}
	echo '<meta name="theme-color" content="#182033">' . "\n";
	if ( ! has_site_icon() ) {
		// The brand mark, so browsers don't fetch /favicon.ico (which WordPress redirects to its own logo).
		$icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"><rect x="1" y="1" width="38" height="38" rx="3" fill="#182033"/><path d="M7 16 20 8l13 8v17H7z" fill="#A3432A"/><path d="M11 19h18v14H11z" fill="#F4EEE3"/><path d="M11 22h18M11 25h18M11 28h18M11 31h18" stroke="#182033" stroke-width="1.2"/><circle cx="31" cy="9" r="3.2" fill="#F2B13A"/></svg>';
		printf( '<link rel="icon" href="%s">' . "\n", esc_attr( 'data:image/svg+xml,' . rawurlencode( $icon ) ) );
	}
}
add_action( 'wp_head', 'imbakan_head_meta', 1 );

/**
 * Body class for JS detection, set before paint.
 */
function imbakan_js_class() {
	echo "<script>document.documentElement.classList.add('ib-js');</script>\n";
}
add_action( 'wp_head', 'imbakan_js_class', 0 );

/**
 * Flush rewrite rules on activation so /units/ works at once.
 */
function imbakan_activate() {
	imbakan_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'imbakan_activate' );
