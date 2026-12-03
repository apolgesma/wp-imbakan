<?php
/**
 * SelfStorage structured data, printed on the front page only when demo mode is off
 * (a fictional business must not be described to search engines as real).
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print JSON-LD.
 */
function imbakan_schema() {
	if ( ! is_front_page() || imbakan_is_demo() ) {
		return;
	}

	$day_names = array(
		'mon' => 'Monday',
		'tue' => 'Tuesday',
		'wed' => 'Wednesday',
		'thu' => 'Thursday',
		'fri' => 'Friday',
		'sat' => 'Saturday',
		'sun' => 'Sunday',
	);
	$hours     = array();
	foreach ( imbakan_office_hours() as $key => $value ) {
		$range = imbakan_parse_range( $value );
		if ( $range ) {
			$hours[] = array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => $day_names[ $key ],
				'opens'     => $range[0],
				'closes'    => $range[1],
			);
		}
	}

	$data = array(
		'@context'                  => 'https://schema.org',
		'@type'                     => 'SelfStorage',
		'name'                      => imbakan_mod( 'business_name' ) . ' ' . imbakan_mod( 'business_kind' ),
		'description'               => imbakan_mod( 'tagline' ),
		'url'                       => home_url( '/' ),
		'telephone'                 => imbakan_mod( 'phone' ),
		'email'                     => imbakan_mod( 'email' ),
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => imbakan_mod( 'street' ),
			'addressLocality' => imbakan_mod( 'city' ),
			'addressRegion'   => imbakan_mod( 'region' ),
			'postalCode'      => imbakan_mod( 'postcode' ),
			'addressCountry'  => 'US',
		),
		'areaServed'                => array_map( 'trim', explode( ',', (string) imbakan_mod( 'service_area' ) ) ),
		'openingHoursSpecification' => $hours,
	);

	$rating = imbakan_mod( 'rating' );
	$count  = imbakan_mod( 'review_count' );
	if ( $rating && $count ) {
		$data['aggregateRating'] = array(
			'@type'       => 'AggregateRating',
			'ratingValue' => $rating,
			'reviewCount' => $count,
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'imbakan_schema', 20 );
