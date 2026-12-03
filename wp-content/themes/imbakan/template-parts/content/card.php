<?php
/**
 * Post card for lists.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ib-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="ib-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'medium_large' ); ?></a>
	<?php endif; ?>
	<div class="ib-card__body">
		<?php if ( 'post' === get_post_type() ) : ?>
			<p class="ib-card__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
		<?php endif; ?>
		<h2 class="ib-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<div class="ib-card__excerpt"><?php the_excerpt(); ?></div>
	</div>
</article>
