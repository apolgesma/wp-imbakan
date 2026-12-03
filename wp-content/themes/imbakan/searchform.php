<?php
/**
 * Search form.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

$imbakan_search_id = wp_unique_id( 'ib-search-' );
?>
<form role="search" method="get" class="ib-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $imbakan_search_id ); ?>"><?php esc_html_e( 'Search for:', 'imbakan' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $imbakan_search_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search the site', 'imbakan' ); ?>">
	<button class="ib-btn ib-btn--night" type="submit"><?php esc_html_e( 'Search', 'imbakan' ); ?></button>
</form>
