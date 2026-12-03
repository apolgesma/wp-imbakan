<?php
/**
 * Reviews: one featured quote set large, the rest as a plain list (samples in demo mode).
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

$imbakan_reviews = imbakan_get_reviews();
if ( ! $imbakan_reviews ) {
	return;
}
$imbakan_lead = array_shift( $imbakan_reviews );
?>
<section class="ib-section ib-reviews" id="reviews" aria-labelledby="ib-reviews-title">
	<div class="ib-wrap ib-reviews__grid">
		<figure class="ib-reviews__lead">
			<blockquote><p><?php echo esc_html( $imbakan_lead['quote'] ); ?></p></blockquote>
			<figcaption>
				<?php echo imbakan_stars( $imbakan_lead['stars'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in function. ?>
				<strong><?php echo esc_html( $imbakan_lead['name'] ); ?></strong>
				<span><?php echo esc_html( $imbakan_lead['where'] ); ?></span>
				<?php echo imbakan_sample( __( 'Sample review', 'imbakan' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in function. ?>
			</figcaption>
		</figure>

		<div class="ib-reviews__side">
			<h2 class="ib-reviews__title" id="ib-reviews-title">
				<span class="ib-reviews__big"><?php echo esc_html( imbakan_mod( 'rating' ) ); ?></span>
				<span>
					<?php
					/* translators: %s: number of reviews. */
					echo esc_html( sprintf( __( 'average from %s reviews, mostly about the heat', 'imbakan' ), number_format_i18n( (float) imbakan_mod( 'review_count' ) ) ) );
					?>
					<?php echo imbakan_sample(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in function. ?>
				</span>
			</h2>
			<ul class="ib-reviews__list">
				<?php foreach ( $imbakan_reviews as $imbakan_review ) : ?>
					<li>
						<figure class="ib-review">
							<blockquote><p><?php echo esc_html( $imbakan_review['quote'] ); ?></p></blockquote>
							<figcaption>
								<?php echo imbakan_stars( $imbakan_review['stars'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in function. ?>
								<strong><?php echo esc_html( $imbakan_review['name'] ); ?></strong>
								<span><?php echo esc_html( $imbakan_review['where'] ); ?></span>
								<?php echo imbakan_sample( __( 'Sample review', 'imbakan' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in function. ?>
							</figcaption>
						</figure>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
