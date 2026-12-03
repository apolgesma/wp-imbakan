<?php
/**
 * All unit sizes.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="ib-main ib-inner">
	<header class="ib-page-head">
		<div class="ib-wrap">
			<p class="ib-eyebrow"><?php esc_html_e( 'Storage units', 'imbakan' ); ?></p>
			<h1 class="ib-page-head__title"><?php esc_html_e( 'Unit sizes and prices', 'imbakan' ); ?></h1>
			<p class="ib-page-head__lede"><a href="<?php echo esc_url( home_url( '/#calculator' ) ); ?>"><?php esc_html_e( 'Not sure? Try the size calculator.', 'imbakan' ); ?></a></p>
		</div>
	</header>
	<div class="ib-wrap ib-inner__body">
		<?php if ( have_posts() ) : ?>
			<div class="ib-cards">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content/card' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content/none' ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
