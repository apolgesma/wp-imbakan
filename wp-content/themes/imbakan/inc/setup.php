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
 * Trim text to a meta description: plain text, at most about 160 characters, cut at a word.
 *
 * @param string $text Text or HTML.
 * @return string
 */
function imbakan_trim_description( $text ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( (string) $text ) ) ) );
	if ( mb_strlen( $text ) <= 160 ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, 157 );
	$cut = preg_replace( '/\s+\S*$/u', '', $cut );
	return rtrim( $cut, ' ,;:.-–—' ) . '…';
}

/**
 * Meta description for the current view. Every template gets one: written text first (excerpt,
 * term description), then one built from the page's facts, then the site description.
 *
 * @return string
 */
function imbakan_meta_description() {
	$business = trim( imbakan_mod( 'business_name' ) . ' ' . imbakan_mod( 'business_kind' ) );
	$place    = trim( imbakan_mod( 'city' ) . ', ' . imbakan_mod( 'region' ), ', ' );
	$text     = '';

	if ( is_front_page() ) {
		$text = imbakan_mod( 'tagline' );
	} elseif ( is_singular( 'imbakan_unit' ) ) {
		$post  = get_queried_object();
		$text  = has_excerpt( $post ) ? get_the_excerpt( $post ) : '';
		$width = (float) get_post_meta( $post->ID, '_imbakan_width', true );
		$depth = (float) get_post_meta( $post->ID, '_imbakan_depth', true );
		$type  = (string) get_post_meta( $post->ID, '_imbakan_type', true );
		if ( ! $text && $width && $depth && array_key_exists( $type, imbakan_unit_types() ) ) {
			$unit  = array(
				'size' => imbakan_num( $width ) . '×' . imbakan_num( $depth ),
				'type' => $type,
			);
			$price = (float) get_post_meta( $post->ID, '_imbakan_price', true );
			$fits  = (string) get_post_meta( $post->ID, '_imbakan_fits', true );
			/* translators: 1: unit name, e.g. 10×10 climate-controlled, 2: business name, 3: city and state. */
			$text = sprintf( __( '%1$s storage at %2$s in %3$s.', 'imbakan' ), ucfirst( imbakan_unit_name( $unit ) ), $business, $place );
			if ( $price ) {
				/* translators: %s: monthly price. */
				$text .= ' ' . sprintf( __( '%s a month, reserve online with no card.', 'imbakan' ), imbakan_money( $price ) );
			}
			if ( $fits ) {
				$text .= ' ' . $fits;
			}
		}
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$text = has_excerpt( $post ) ? get_the_excerpt( $post ) : $post->post_content;
	} elseif ( is_post_type_archive( 'imbakan_unit' ) ) {
		/* translators: 1: business name, 2: city and state. */
		$text = sprintf( __( 'Every storage unit size at %1$s in %2$s, climate-controlled and drive-up, with monthly prices, what fits and how many are left.', 'imbakan' ), $business, $place );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$text = term_description();
		if ( ! trim( wp_strip_all_tags( $text ) ) ) {
			/* translators: 1: category or tag name, 2: business name. */
			$text = sprintf( __( 'Articles about %1$s from %2$s.', 'imbakan' ), single_term_title( '', false ), $business );
		}
	} elseif ( is_search() ) {
		/* translators: 1: search terms, 2: business name. */
		$text = sprintf( __( 'Search results for “%1$s” on the %2$s website.', 'imbakan' ), get_search_query( false ), $business );
	} elseif ( is_404() ) {
		/* translators: %s: business name. */
		$text = sprintf( __( 'This page could not be found. Find unit sizes, prices and directions to %s from here.', 'imbakan' ), $business );
	} elseif ( is_home() || is_archive() ) {
		/* translators: 1: archive title, 2: business name. */
		$text = sprintf( __( 'News and storage tips from %2$s. %1$s.', 'imbakan' ), wp_strip_all_tags( is_home() ? single_post_title( '', false ) : get_the_archive_title() ), $business );
	}

	$text = imbakan_trim_description( $text );
	return '' !== $text ? $text : imbakan_trim_description( imbakan_mod( 'tagline' ) );
}

/**
 * Meta description and theme colour.
 */
function imbakan_head_meta() {
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( imbakan_meta_description() ) );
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
