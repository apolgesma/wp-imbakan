<?php
/**
 * Archives.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="ib-main ib-inner">
	<header class="ib-page-head">
		<div class="ib-wrap">
			<p class="ib-eyebrow"><?php esc_html_e( 'Archive', 'imbakan' ); ?></p>
			<h1 class="ib-page-head__title"><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
			<?php the_archive_description( '<div class="ib-page-head__lede">', '</div>' ); ?>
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
