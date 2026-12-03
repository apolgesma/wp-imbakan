<?php
/**
 * A single unit size.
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
		$imbakan_unit  = imbakan_unit_shape(
			array(
				'width' => (float) get_post_meta( get_the_ID(), '_imbakan_width', true ),
				'depth' => (float) get_post_meta( get_the_ID(), '_imbakan_depth', true ),
				'type'  => (string) get_post_meta( get_the_ID(), '_imbakan_type', true ),
				'price' => (float) get_post_meta( get_the_ID(), '_imbakan_price', true ),
				'left'  => (int) get_post_meta( get_the_ID(), '_imbakan_left', true ),
				'fits'  => (string) get_post_meta( get_the_ID(), '_imbakan_fits', true ),
			)
		);
		$imbakan_types = imbakan_unit_types();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'ib-entry' ); ?>>
			<header class="ib-page-head">
				<div class="ib-wrap ib-unit-head">
					<div>
						<p class="ib-eyebrow"><a href="<?php echo esc_url( get_post_type_archive_link( 'imbakan_unit' ) ); ?>"><?php esc_html_e( 'Units', 'imbakan' ); ?></a> · <?php echo esc_html( $imbakan_types[ $imbakan_unit['type'] ] ); ?></p>
						<?php the_title( '<h1 class="ib-page-head__title">', '</h1>' ); ?>
						<?php if ( $imbakan_unit['fits'] ) : ?>
							<p class="ib-page-head__lede"><?php echo esc_html( $imbakan_unit['fits'] ); ?></p>
						<?php endif; ?>
					</div>
					<div class="ib-unit-head__price">
						<p class="ib-unit-head__size"><?php echo esc_html( $imbakan_unit['size'] ); ?> <small><?php esc_html_e( 'ft', 'imbakan' ); ?></small></p>
						<p><strong><?php echo esc_html( imbakan_money( $imbakan_unit['price'] ) ); ?></strong> <?php esc_html_e( '/ month', 'imbakan' ); ?></p>
						<a class="ib-btn ib-btn--copper" href="<?php echo esc_url( imbakan_reserve_url( $imbakan_unit ) ); ?>"><?php echo esc_html( imbakan_mod( 'cta_label' ) ); ?></a>
					</div>
				</div>
			</header>
			<div class="ib-wrap ib-prose">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
