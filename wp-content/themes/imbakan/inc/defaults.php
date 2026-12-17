<?php
/**
 * Default values for every theme setting. The Customizer and the templates read the same list.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

/**
 * All defaults, keyed by theme_mod name.
 *
 * @return array
 */
function imbakan_defaults() {
	return array(
		'business_name'     => 'Imbakan',
		'business_kind'     => __( 'Self Storage', 'imbakan' ),
		'tagline'           => __( 'Climate-controlled and drive-up storage units in Mesa, Arizona. Reserve online with no card and no deposit.', 'imbakan' ),
		'phone'             => '(480) 555-0142',
		'email'             => 'hello@imbakan.example',
		'street'            => '2250 E. Ironwood Wash Rd',
		'city'              => 'Mesa',
		'region'            => 'AZ',
		'postcode'          => '85204',
		'service_area'      => 'Mesa, Gilbert, Tempe, Chandler, Apache Junction, Queen Creek',
		'timezone'          => 'America/Phoenix',
		'gate_hours'        => '05:00-22:00',
		'hours_mon'         => '08:30-18:00',
		'hours_tue'         => '08:30-18:00',
		'hours_wed'         => '08:30-18:00',
		'hours_thu'         => '08:30-18:00',
		'hours_fri'         => '08:30-18:00',
		'hours_sat'         => '08:30-18:00',
		'hours_sun'         => '10:00-16:00',
		'hero_eyebrow'      => __( 'Self storage · Mesa, Arizona', 'imbakan' ),
		'hero_title'        => __( 'Out of the sun. Under 80°F. Ready by tomorrow.', 'imbakan' ),
		'hero_text'         => __( 'Climate-controlled and drive-up units off US-60, with a gate that opens at 5 AM so you can move before the heat does. Reserve online in two minutes. No card, no deposit, month to month.', 'imbakan' ),
		'cta_label'         => __( 'Reserve now', 'imbakan' ),
		'rating'            => '4.8',
		'review_count'      => '612',
		'promo'             => __( 'First month $1 when you reserve online', 'imbakan' ),
		'admin_fee'         => '25',
		'hold_days'         => '7',
		'military_percent'  => '10',
		'reserve_mode'      => 'demo',
		'reserve_shortcode' => '',
		'demo_mode'         => true,
		'hide_from_search'  => false,
	);
}

/**
 * Theme mod with the theme default as fallback.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function imbakan_mod( $key ) {
	$defaults = imbakan_defaults();
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Whether demo mode is on (ribbon, sample labels, disclaimer, no structured data).
 *
 * @return bool
 */
function imbakan_is_demo() {
	return (bool) imbakan_mod( 'demo_mode' );
}
