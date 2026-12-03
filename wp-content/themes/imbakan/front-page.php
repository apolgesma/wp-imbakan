<?php
/**
 * Front page: one template part per section.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="ib-main">
	<?php
	$imbakan_sections = array( 'hero', 'units', 'calculator', 'arizona', 'security', 'reviews', 'reserve', 'location', 'faq' );
	foreach ( $imbakan_sections as $imbakan_section ) {
		get_template_part( 'template-parts/front/' . $imbakan_section );
	}
	?>
</main>
<?php
get_footer();
