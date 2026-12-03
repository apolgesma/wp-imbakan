<?php
/**
 * Blog index and fallback template.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="ib-main ib-inner">
	<header class="ib-page-head">
		<div class="ib-wrap">
			<p class="ib-eyebrow"><?php esc_html_e( 'News and tips', 'imbakan' ); ?></p>
			<h1 class="ib-page-head__title"><?php echo is_home() && ! is_front_page() ? esc_html( single_post_title( '', false ) ) : esc_html__( 'Latest posts', 'imbakan' ); ?></h1>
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
