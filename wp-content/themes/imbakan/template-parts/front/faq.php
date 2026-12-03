<?php
/**
 * FAQ with native <details>.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

$imbakan_faq = imbakan_get_faq();
if ( ! $imbakan_faq ) {
	return;
}
?>
<section class="ib-section ib-faq" id="faq" aria-labelledby="ib-faq-title">
	<div class="ib-wrap ib-faq__grid">
		<header class="ib-section__head">
			<h2 class="ib-section__title" id="ib-faq-title"><?php esc_html_e( 'What people ask at the counter.', 'imbakan' ); ?></h2>
			<p class="ib-section__lede">
				<?php esc_html_e( 'Something else? Call the office, or just come by. The coffee is cold in summer.', 'imbakan' ); ?>
			</p>
			<a class="ib-btn ib-btn--line" href="<?php echo esc_attr( imbakan_tel() ); ?>"><?php echo imbakan_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?><?php echo esc_html( imbakan_mod( 'phone' ) ); ?></a>
		</header>
		<div class="ib-faq__list">
			<?php foreach ( $imbakan_faq as $imbakan_i => $imbakan_item ) : ?>
				<details class="ib-faq__item"<?php echo 0 === $imbakan_i ? ' open' : ''; ?>>
					<summary><?php echo esc_html( $imbakan_item[0] ); ?></summary>
					<p><?php echo esc_html( $imbakan_item[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
