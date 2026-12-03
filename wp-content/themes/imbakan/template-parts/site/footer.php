<?php
/**
 * Footer: address, hours, links, disclaimer.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

$imbakan_base = is_front_page() ? '' : home_url( '/' );
?>
<footer class="ib-footer">
	<div class="ib-wrap">
		<div class="ib-footer__top">
			<div class="ib-footer__brand">
				<?php imbakan_brand(); ?>
				<p class="ib-footer__lede"><?php esc_html_e( '“Imbakan” is Tagalog for a storehouse: the place you keep what you are not ready to let go of.', 'imbakan' ); ?></p>
				<a class="ib-btn ib-btn--copper" href="<?php echo esc_url( $imbakan_base . '#reserve' ); ?>"><?php echo esc_html( imbakan_mod( 'cta_label' ) ); ?></a>
			</div>

			<div class="ib-footer__col">
				<h2 class="ib-footer__title"><?php esc_html_e( 'Visit', 'imbakan' ); ?></h2>
				<address>
					<?php echo esc_html( imbakan_mod( 'street' ) ); ?><br>
					<?php echo esc_html( imbakan_mod( 'city' ) . ', ' . imbakan_mod( 'region' ) . ' ' . imbakan_mod( 'postcode' ) ); ?><br>
					<a href="<?php echo esc_attr( imbakan_tel() ); ?>"><?php echo esc_html( imbakan_mod( 'phone' ) ); ?></a><br>
					<a href="mailto:<?php echo esc_attr( imbakan_mod( 'email' ) ); ?>"><?php echo esc_html( imbakan_mod( 'email' ) ); ?></a>
				</address>
			</div>

			<div class="ib-footer__col">
				<h2 class="ib-footer__title"><?php esc_html_e( 'Hours', 'imbakan' ); ?></h2>
				<dl class="ib-footer__hours">
					<dt><?php esc_html_e( 'Gate, every day', 'imbakan' ); ?></dt>
					<dd><?php echo esc_html( imbakan_format_range( imbakan_mod( 'gate_hours' ) ) ); ?></dd>
					<dt><?php esc_html_e( 'Office, Mon–Sat', 'imbakan' ); ?></dt>
					<dd><?php echo esc_html( imbakan_format_range( imbakan_mod( 'hours_mon' ) ) ); ?></dd>
					<dt><?php esc_html_e( 'Office, Sun', 'imbakan' ); ?></dt>
					<dd><?php echo esc_html( imbakan_format_range( imbakan_mod( 'hours_sun' ) ) ); ?></dd>
				</dl>
			</div>

			<nav class="ib-footer__col" aria-label="<?php esc_attr_e( 'Footer', 'imbakan' ); ?>">
				<h2 class="ib-footer__title"><?php esc_html_e( 'Storage', 'imbakan' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'ib-footer__menu',
						'depth'          => 1,
						'fallback_cb'    => static function () {
							imbakan_menu_fallback( array( 'menu_class' => 'ib-footer__menu' ) );
						},
					)
				);
				?>
			</nav>
		</div>

		<div class="ib-footer__bottom">
			<?php if ( imbakan_is_demo() ) : ?>
				<p class="ib-footer__disclaimer">
					<strong><?php esc_html_e( 'This is a demo.', 'imbakan' ); ?></strong>
					<?php esc_html_e( 'Imbakan Self Storage is a fictional business created as a design and development sample. The street address, phone number, people, reviews, prices, availability, ratings and statistics are invented or samples, and the images are illustrations. The reservation form sends and stores nothing. Phoenix temperatures are NOAA 1991–2020 normals, rounded.', 'imbakan' ); ?>
				</p>
			<?php endif; ?>
			<p class="ib-footer__meta">
				<span>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . imbakan_mod( 'business_name' ) . ' ' . imbakan_mod( 'business_kind' ) ); ?></span>
				<span><?php esc_html_e( 'Type: Instrument Sans and Big Shoulders Stencil (SIL Open Font License).', 'imbakan' ); ?></span>
			</p>
		</div>
	</div>
</footer>
