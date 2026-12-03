<?php
/**
 * Single posts.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="ib-main ib-inner">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'ib-entry' ); ?>>
			<header class="ib-page-head">
				<div class="ib-wrap">
					<p class="ib-eyebrow"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
					<?php the_title( '<h1 class="ib-page-head__title">', '</h1>' ); ?>
				</div>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="ib-wrap ib-entry__media"><?php the_post_thumbnail( 'post-thumbnail' ); ?></div>
			<?php endif; ?>
			<div class="ib-wrap ib-prose">
				<?php
				the_content();
				wp_link_pages();
				?>
				<footer class="ib-entry__meta"><?php the_tags( '<p>' . esc_html__( 'Tagged: ', 'imbakan' ), ', ', '</p>' ); ?></footer>
			</div>
		</article>
		<div class="ib-wrap ib-prose">
			<?php
			the_post_navigation(
				array(
					'prev_text' => '<span>' . esc_html__( 'Previous', 'imbakan' ) . '</span> %title',
					'next_text' => '<span>' . esc_html__( 'Next', 'imbakan' ) . '</span> %title',
				)
			);
			?>
		</div>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</main>
<?php
get_footer();
