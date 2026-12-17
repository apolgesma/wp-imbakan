<?php
/**
 * Customizer: Appearance → Customize → Imbakan business.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitize "HH:MM-HH:MM" or empty (closed).
 *
 * @param string $value Value.
 * @return string
 */
function imbakan_sanitize_range( $value ) {
	$value = preg_replace( '/\s+/', '', (string) $value );
	return imbakan_parse_range( $value ) ? $value : '';
}

/**
 * Sanitize a checkbox.
 *
 * @param mixed $value Value.
 * @return bool
 */
function imbakan_sanitize_bool( $value ) {
	return (bool) $value;
}

/**
 * Sanitize the reservation mode.
 *
 * @param string $value Value.
 * @return string
 */
function imbakan_sanitize_mode( $value ) {
	return in_array( $value, array( 'demo', 'shortcode' ), true ) ? $value : 'demo';
}

/**
 * Sanitize a shortcode: one bracketed shortcode, nothing else.
 *
 * @param string $value Value.
 * @return string
 */
function imbakan_sanitize_shortcode( $value ) {
	$value = trim( wp_strip_all_tags( (string) $value ) );
	return preg_match( '/^\[[a-zA-Z0-9_\-]+[^\[\]<>]*\]$/', $value ) ? $value : '';
}

/**
 * Sanitize a decimal number as string.
 *
 * @param string $value Value.
 * @return string
 */
function imbakan_sanitize_number( $value ) {
	return is_numeric( $value ) && $value >= 0 ? (string) ( 0 + $value ) : '';
}

/**
 * Sanitize a time zone identifier.
 *
 * @param string $value Value.
 * @return string
 */
function imbakan_sanitize_timezone( $value ) {
	return in_array( $value, timezone_identifiers_list(), true ) ? $value : 'America/Phoenix';
}

/**
 * Register panel, sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function imbakan_customize_register( $wp_customize ) {
	$d = imbakan_defaults();

	$wp_customize->add_panel(
		'imbakan',
		array(
			'title'    => __( 'Imbakan business', 'imbakan' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'imbakan_details' => __( 'Business details', 'imbakan' ),
		'imbakan_hours'   => __( 'Gate and office hours', 'imbakan' ),
		'imbakan_hero'    => __( 'Hero', 'imbakan' ),
		'imbakan_offer'   => __( 'Offer and figures', 'imbakan' ),
		'imbakan_reserve' => __( 'Reservations', 'imbakan' ),
		'imbakan_demo'    => __( 'Demo mode', 'imbakan' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'imbakan',
			)
		);
	}

	// key => array( section, label, control type, sanitize callback, description ).
	$fields = array(
		'business_name'     => array( 'imbakan_details', __( 'Business name', 'imbakan' ), 'text', 'sanitize_text_field' ),
		'business_kind'     => array( 'imbakan_details', __( 'Kind of business (under the name)', 'imbakan' ), 'text', 'sanitize_text_field' ),
		'tagline'           => array( 'imbakan_details', __( 'Description (meta description)', 'imbakan' ), 'textarea', 'sanitize_textarea_field' ),
		'phone'             => array( 'imbakan_details', __( 'Phone', 'imbakan' ), 'text', 'sanitize_text_field' ),
		'email'             => array( 'imbakan_details', __( 'Email', 'imbakan' ), 'email', 'sanitize_email' ),
		'street'            => array( 'imbakan_details', __( 'Street', 'imbakan' ), 'text', 'sanitize_text_field' ),
		'city'              => array( 'imbakan_details', __( 'City', 'imbakan' ), 'text', 'sanitize_text_field' ),
		'region'            => array( 'imbakan_details', __( 'State', 'imbakan' ), 'text', 'sanitize_text_field' ),
		'postcode'          => array( 'imbakan_details', __( 'ZIP code', 'imbakan' ), 'text', 'sanitize_text_field' ),
		'service_area'      => array( 'imbakan_details', __( 'Areas served (comma separated)', 'imbakan' ), 'text', 'sanitize_text_field' ),
		'timezone'          => array( 'imbakan_hours', __( 'Time zone (Arizona: America/Phoenix, no daylight saving)', 'imbakan' ), 'text', 'imbakan_sanitize_timezone' ),
		'gate_hours'        => array( 'imbakan_hours', __( 'Gate hours, every day', 'imbakan' ), 'text', 'imbakan_sanitize_range', __( 'Format 05:00-22:00. Empty means the gate is closed.', 'imbakan' ) ),
		'hero_eyebrow'      => array( 'imbakan_hero', __( 'Eyebrow', 'imbakan' ), 'text', 'sanitize_text_field' ),
		'hero_title'        => array( 'imbakan_hero', __( 'Headline', 'imbakan' ), 'text', 'sanitize_text_field' ),
		'hero_text'         => array( 'imbakan_hero', __( 'Intro', 'imbakan' ), 'textarea', 'sanitize_textarea_field' ),
		'cta_label'         => array( 'imbakan_hero', __( 'Reserve button label', 'imbakan' ), 'text', 'sanitize_text_field' ),
		'promo'             => array( 'imbakan_offer', __( 'Online offer', 'imbakan' ), 'text', 'sanitize_text_field', __( 'Leave empty if there is no offer. The reservation summary then charges the full first month.', 'imbakan' ) ),
		'admin_fee'         => array( 'imbakan_offer', __( 'Admin fee ($, one time)', 'imbakan' ), 'text', 'imbakan_sanitize_number' ),
		'hold_days'         => array( 'imbakan_offer', __( 'Days a reservation is held', 'imbakan' ), 'text', 'imbakan_sanitize_number' ),
		'military_percent'  => array( 'imbakan_offer', __( 'Military discount (%)', 'imbakan' ), 'text', 'imbakan_sanitize_number' ),
		'rating'            => array( 'imbakan_offer', __( 'Average rating', 'imbakan' ), 'text', 'imbakan_sanitize_number' ),
		'review_count'      => array( 'imbakan_offer', __( 'Number of reviews', 'imbakan' ), 'text', 'imbakan_sanitize_number' ),
		'reserve_shortcode' => array( 'imbakan_reserve', __( 'Booking plugin shortcode', 'imbakan' ), 'text', 'imbakan_sanitize_shortcode', __( 'Used when the mode is "Booking plugin shortcode", e.g. [your_form id="12"].', 'imbakan' ) ),
	);

	foreach ( imbakan_days() as $key => $label ) {
		$fields[ 'hours_' . $key ] = array( 'imbakan_hours', sprintf( /* translators: %s: day name. */ __( 'Office hours, %s', 'imbakan' ), $label ), 'text', 'imbakan_sanitize_range', __( 'Format 08:30-18:00. Empty means closed.', 'imbakan' ) );
	}

	foreach ( $fields as $key => $f ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $d[ $key ],
				'sanitize_callback' => $f[3],
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'section'     => $f[0],
				'label'       => $f[1],
				'type'        => $f[2],
				'description' => isset( $f[4] ) ? $f[4] : '',
			)
		);
	}

	$wp_customize->add_setting(
		'reserve_mode',
		array(
			'default'           => $d['reserve_mode'],
			'sanitize_callback' => 'imbakan_sanitize_mode',
		)
	);
	$wp_customize->add_control(
		'reserve_mode',
		array(
			'section' => 'imbakan_reserve',
			'label'   => __( 'Reservation form', 'imbakan' ),
			'type'    => 'radio',
			'choices' => array(
				'demo'      => __( 'Demo form (sends nothing)', 'imbakan' ),
				'shortcode' => __( 'Booking plugin shortcode', 'imbakan' ),
			),
		)
	);

	$wp_customize->add_setting(
		'demo_mode',
		array(
			'default'           => $d['demo_mode'],
			'sanitize_callback' => 'imbakan_sanitize_bool',
		)
	);
	$wp_customize->add_control(
		'demo_mode',
		array(
			'section'     => 'imbakan_demo',
			'label'       => __( 'Demo mode', 'imbakan' ),
			'type'        => 'checkbox',
			'description' => __( 'Shows the demo ribbon, "sample" labels and the footer disclaimer, and prints no structured data. Untick only when every name, price, review and figure on the site is real.', 'imbakan' ),
		)
	);

	$wp_customize->add_setting(
		'hide_from_search',
		array(
			'default'           => $d['hide_from_search'],
			'sanitize_callback' => 'imbakan_sanitize_bool',
		)
	);
	$wp_customize->add_control(
		'hide_from_search',
		array(
			'section'     => 'imbakan_demo',
			'label'       => __( 'Hide from search engines', 'imbakan' ),
			'type'        => 'checkbox',
			'description' => __( 'Adds noindex to every page and blocks crawlers in robots.txt.', 'imbakan' ),
		)
	);
}
add_action( 'customize_register', 'imbakan_customize_register' );
