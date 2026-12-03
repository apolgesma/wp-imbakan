<?php
/**
 * Nothing found.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="ib-none">
	<h2><?php esc_html_e( 'Nothing here yet', 'imbakan' ); ?></h2>
	<p><?php esc_html_e( 'Try another search, or see what units are free today.', 'imbakan' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="ib-btn ib-btn--copper" href="<?php echo esc_url( home_url( '/#units' ) ); ?>"><?php esc_html_e( 'Units and prices', 'imbakan' ); ?></a></p>
</div>
