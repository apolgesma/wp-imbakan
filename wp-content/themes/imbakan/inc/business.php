<?php
/**
 * Business helpers: hours, units, reservation prefill.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

/**
 * Day keys in week order, Monday first.
 *
 * @return array key => label
 */
function imbakan_days() {
	return array(
		'mon' => __( 'Monday', 'imbakan' ),
		'tue' => __( 'Tuesday', 'imbakan' ),
		'wed' => __( 'Wednesday', 'imbakan' ),
		'thu' => __( 'Thursday', 'imbakan' ),
		'fri' => __( 'Friday', 'imbakan' ),
		'sat' => __( 'Saturday', 'imbakan' ),
		'sun' => __( 'Sunday', 'imbakan' ),
	);
}

/**
 * Parse "HH:MM-HH:MM" into array( open, close ) or null for closed/invalid.
 *
 * @param string $value Range.
 * @return array|null
 */
function imbakan_parse_range( $value ) {
	if ( preg_match( '/^([01]\d|2[0-3]):([0-5]\d)-([01]\d|2[0-4]):([0-5]\d)$/', (string) $value, $m ) ) {
		return array( $m[1] . ':' . $m[2], $m[3] . ':' . $m[4] );
	}
	return null;
}

/**
 * Format "17:30" as "5:30 PM" (or "5 PM").
 *
 * @param string $hm Time.
 * @return string
 */
function imbakan_format_time( $hm ) {
	list( $h, $m ) = array_map( 'intval', explode( ':', $hm ) );
	$suffix        = ( $h >= 12 && $h < 24 ) ? 'PM' : 'AM';
	$h12           = $h % 12;
	$h12           = 0 === $h12 ? 12 : $h12;
	return $m ? sprintf( '%d:%02d %s', $h12, $m, $suffix ) : sprintf( '%d %s', $h12, $suffix );
}

/**
 * Human range, "8:30 AM – 6 PM" or "Closed".
 *
 * @param string $value Range.
 * @return string
 */
function imbakan_format_range( $value ) {
	$r = imbakan_parse_range( $value );
	return $r ? imbakan_format_time( $r[0] ) . ' – ' . imbakan_format_time( $r[1] ) : __( 'Closed', 'imbakan' );
}

/**
 * Office hours by day key.
 *
 * @return array key => range string
 */
function imbakan_office_hours() {
	$out = array();
	foreach ( array_keys( imbakan_days() ) as $key ) {
		$out[ $key ] = (string) imbakan_mod( 'hours_' . $key );
	}
	return $out;
}

/**
 * Today's day key in the business time zone.
 *
 * @return string
 */
function imbakan_today_key() {
	try {
		$tz = new DateTimeZone( (string) imbakan_mod( 'timezone' ) );
	} catch ( Exception $e ) {
		$tz = wp_timezone();
	}
	$now = new DateTimeImmutable( 'now', $tz );
	return strtolower( $now->format( 'D' ) );
}

/**
 * Hours data for the browser (open/closed status).
 *
 * @return string JSON
 */
function imbakan_hours_json() {
	return wp_json_encode(
		array(
			'tz'     => (string) imbakan_mod( 'timezone' ),
			'gate'   => imbakan_parse_range( imbakan_mod( 'gate_hours' ) ),
			'office' => array_map( 'imbakan_parse_range', imbakan_office_hours() ),
		)
	);
}

/**
 * Normalise a unit to one shape.
 *
 * @param array $u Raw unit: width, depth, type, price, left, fits (+ optional url, id).
 * @return array
 */
function imbakan_unit_shape( $u ) {
	$w    = (float) $u['width'];
	$d    = (float) $u['depth'];
	$type = in_array( $u['type'], array( 'climate', 'driveup', 'vehicle' ), true ) ? $u['type'] : 'driveup';
	$size = imbakan_num( $w ) . '×' . imbakan_num( $d );
	return array(
		'key'   => imbakan_num( $w ) . 'x' . imbakan_num( $d ) . '-' . $type,
		'size'  => $size,
		'width' => $w,
		'depth' => $d,
		'type'  => $type,
		'price' => (float) $u['price'],
		'left'  => max( 0, (int) $u['left'] ),
		'fits'  => (string) $u['fits'],
		'url'   => isset( $u['url'] ) ? $u['url'] : '',
	);
}

/**
 * Number without trailing ".0".
 *
 * @param float $n Number.
 * @return string
 */
function imbakan_num( $n ) {
	return rtrim( rtrim( number_format( (float) $n, 1, '.', '' ), '0' ), '.' );
}

/**
 * Unit type labels.
 *
 * @return array
 */
function imbakan_unit_types() {
	return array(
		'climate' => __( 'Climate-controlled', 'imbakan' ),
		'driveup' => __( 'Drive-up', 'imbakan' ),
		'vehicle' => __( 'RV, boat and car', 'imbakan' ),
	);
}

/**
 * Human unit name, e.g. "10×10 climate-controlled".
 *
 * @param array $unit Unit.
 * @return string
 */
function imbakan_unit_name( $unit ) {
	$types = imbakan_unit_types();
	if ( 'vehicle' === $unit['type'] ) {
		/* translators: %s: space size, e.g. 12×40. */
		return sprintf( __( '%s vehicle space', 'imbakan' ), $unit['size'] );
	}
	return $unit['size'] . ' ' . strtolower( $types[ $unit['type'] ] );
}

/**
 * Money, "$149" or "$1.50".
 *
 * @param float $n Amount.
 * @return string
 */
function imbakan_money( $n ) {
	$n = (float) $n;
	return '$' . ( floor( $n ) === $n ? number_format( $n ) : number_format( $n, 2 ) );
}

/**
 * Values passed to the reservation form in the URL (from unit cards or the calculator without JS).
 *
 * @return array
 */
function imbakan_reserve_prefill() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only prefill of a demo form.
	$unit = isset( $_GET['unit'] ) ? sanitize_key( wp_unslash( $_GET['unit'] ) ) : '';
	// phpcs:enable
	$keys = wp_list_pluck( imbakan_get_units(), 'key' );
	return array(
		'unit' => in_array( $unit, $keys, true ) ? $unit : '',
	);
}

/**
 * Reservation link for a unit (anchor on the front page, with the unit in the URL).
 *
 * @param array $unit Unit.
 * @return string
 */
function imbakan_reserve_url( $unit ) {
	return add_query_arg( 'unit', $unit['key'], home_url( '/' ) ) . '#reserve';
}
