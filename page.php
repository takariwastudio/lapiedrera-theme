<?php
/**
 * Plantilla por defecto para páginas autogestionables con Gutenberg + ACF Blocks.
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
