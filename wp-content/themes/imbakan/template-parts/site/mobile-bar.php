<?php
/**
 * Fixed Call / Reserve bar on small screens.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="ib-mobile-bar" data-ib-mobile-bar>
	<a class="ib-mobile-bar__call" href="<?php echo esc_attr( imbakan_tel() ); ?>">
		<?php echo imbakan_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?>
		<?php esc_html_e( 'Call', 'imbakan' ); ?>
	</a>
	<a class="ib-mobile-bar__reserve" href="<?php echo esc_url( ( is_front_page() ? '' : home_url( '/' ) ) . '#reserve' ); ?>">
		<?php echo esc_html( imbakan_mod( 'cta_label' ) ); ?>
	</a>
</div>
