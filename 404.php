<?php
/**
 * Plantilla de error 404 (Página no encontrada).
 *
 * @package Lapiedrera
 */

get_header();
?>

<main id="primary" class="lp-site-main lp-section lp-404">
	<div class="lp-container lp-404__inner">
		<span class="lp-404__code">404</span>
		<h1 class="lp-404__title"><?php esc_html_e( 'Página no encontrada', 'lapiedrera' ); ?></h1>
		<p class="lp-404__text">
			<?php esc_html_e( 'Es posible que el enlace haya cambiado o que la página ya no esté disponible.', 'lapiedrera' ); ?>
		</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="lp-btn lp-btn--primary">
			<?php esc_html_e( 'Volver al inicio', 'lapiedrera' ); ?>
		</a>
	</div>
</main>

<?php
get_footer();
