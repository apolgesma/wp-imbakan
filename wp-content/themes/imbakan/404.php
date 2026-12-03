<?php
/**
 * Not found.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="ib-main ib-inner">
	<section class="ib-404">
		<div class="ib-wrap ib-404__grid">
			<p class="ib-404__door" aria-hidden="true"><span>B-404</span></p>
			<div>
				<p class="ib-eyebrow"><?php esc_html_e( 'Page not found', 'imbakan' ); ?></p>
				<h1 class="ib-page-head__title"><?php esc_html_e( 'Unit B-404 is empty.', 'imbakan' ); ?></h1>
				<p class="ib-page-head__lede"><?php esc_html_e( 'The page you were after has moved out, or was never here. The good news: we have units free.', 'imbakan' ); ?></p>
				<div class="ib-hero__actions">
					<a class="ib-btn ib-btn--copper" href="<?php echo esc_url( home_url( '/#units' ) ); ?>"><?php esc_html_e( 'See units and prices', 'imbakan' ); ?></a>
					<a class="ib-btn ib-btn--line" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home page', 'imbakan' ); ?></a>
				</div>
				<?php get_search_form(); ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
