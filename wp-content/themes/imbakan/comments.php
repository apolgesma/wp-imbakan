<?php
/**
 * Comments.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section class="ib-wrap ib-prose ib-comments" id="comments">
	<?php if ( have_comments() ) : ?>
		<h2><?php echo esc_html( sprintf( /* translators: %s: number of comments. */ _n( '%s comment', '%s comments', get_comments_number(), 'imbakan' ), number_format_i18n( get_comments_number() ) ) ); ?></h2>
		<ol class="ib-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 40,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
