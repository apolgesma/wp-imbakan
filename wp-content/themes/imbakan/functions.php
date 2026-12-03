<?php
/**
 * Imbakan theme bootstrap.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

define( 'IMBAKAN_VERSION', '1.0.0' );

$imbakan_includes = array(
	'defaults',
	'demo-content',
	'business',
	'setup',
	'assets',
	'customizer',
	'cpt',
	'data',
	'template-tags',
	'schema',
);

foreach ( $imbakan_includes as $imbakan_file ) {
	require_once get_template_directory() . '/inc/' . $imbakan_file . '.php';
}
unset( $imbakan_includes, $imbakan_file );
