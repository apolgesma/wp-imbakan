<?php
/**
 * Demo ribbon, utility bar and masthead.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

$imbakan_cta  = imbakan_mod( 'cta_label' );
$imbakan_base = is_front_page() ? '' : home_url( '/' );
?>
<?php if ( imbakan_is_demo() ) : ?>
	<div class="ib-ribbon">
		<p><?php esc_html_e( 'Demo website for a fictional business. Prices, availability, reviews and figures are samples, and the reservation form sends nothing.', 'imbakan' ); ?></p>
	</div>
<?php endif; ?>

<div class="ib-utility">
	<div class="ib-wrap ib-utility__inner">
		<p class="ib-status" data-ib-status data-hours="<?php echo esc_attr( imbakan_hours_json() ); ?>">
			<span class="ib-status__dot" aria-hidden="true"></span>
			<span class="ib-status__text">
				<?php
				/* translators: %s: gate hours, e.g. 5 AM – 10 PM. */
				echo esc_html( sprintf( __( 'Gate open daily %s', 'imbakan' ), imbakan_format_range( imbakan_mod( 'gate_hours' ) ) ) );
				?>
			</span>
		</p>
		<p class="ib-utility__tz"><?php esc_html_e( 'Arizona time, all year. We never change our clocks.', 'imbakan' ); ?></p>
		<p class="ib-utility__addr"><?php echo imbakan_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?><?php echo esc_html( imbakan_mod( 'street' ) . ', ' . imbakan_mod( 'city' ) ); ?></p>
	</div>
</div>

<header class="ib-header" data-ib-header>
	<div class="ib-wrap ib-header__inner">
		<?php imbakan_brand(); ?>

		<button class="ib-nav-toggle" type="button" aria-expanded="false" aria-controls="ib-nav" data-ib-nav-toggle>
			<?php echo imbakan_icon( 'menu', 'ib-nav-toggle__open' ) . imbakan_icon( 'close', 'ib-nav-toggle__close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?>
			<span class="ib-nav-toggle__label"><?php esc_html_e( 'Menu', 'imbakan' ); ?></span>
		</button>

		<nav class="ib-nav" id="ib-nav" aria-label="<?php esc_attr_e( 'Main', 'imbakan' ); ?>" data-ib-nav>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'ib-menu',
					'depth'          => 1,
					'fallback_cb'    => 'imbakan_menu_fallback',
				)
			);
			?>
			<div class="ib-nav__actions">
				<a class="ib-phone" href="<?php echo esc_attr( imbakan_tel() ); ?>">
					<?php echo imbakan_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?>
					<span><?php echo esc_html( imbakan_mod( 'phone' ) ); ?></span>
				</a>
				<a class="ib-btn ib-btn--copper" href="<?php echo esc_url( $imbakan_base . '#reserve' ); ?>"><?php echo esc_html( $imbakan_cta ); ?></a>
			</div>
		</nav>
	</div>
</header>
