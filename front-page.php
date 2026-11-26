<?php
/**
 * Plantilla para la página de inicio (Front Page), 100% conducida por bloques de Gutenberg + ACF.
 *
 * @package Lapiedrera
 */

get_header();
?>

<main id="primary" class="lp-site-main lp-blocks-canvas">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>

<?php
get_footer();
