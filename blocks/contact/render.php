<?php
/**
 * Renderizado del Bloque: Contacto y Cotizaciones (Contact Form 7 + Flamingo).
 *
 * @var array $block      Configuración del bloque.
 * @var bool  $is_preview True dentro del editor Gutenberg.
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow        = (string) lapiedrera_get_field( 'eyebrow', false, 'Contacto y cotizaciones' );
$title          = (string) lapiedrera_get_field( 'title', false, "¿Qué material\nnecesitas?" );
$description    = (string) lapiedrera_get_field( 'description', false, 'Déjanos los datos de tu proyecto y el material que buscas. Te ayudaremos a revisar disponibilidad y opciones.' );
$highlight_text = (string) lapiedrera_get_field( 'highlight_text', false, 'Atención cercana, clara y resolutiva.' );
$footnote       = (string) lapiedrera_get_field( 'footnote', false, 'Tu consulta llega directamente a nuestro equipo y queda registrada para respuesta rápida.' );
$cf7_form_id    = lapiedrera_get_field( 'cf7_form_id', false, 0 );

$form_html = lapiedrera_render_cf7_form( $cf7_form_id );
?>
<section <?php echo lapiedrera_block_attrs( $block, 'lp-section lp-contact-section', 'contacto' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="lp-wrap lp-split">
		<div>
			<?php if ( $eyebrow ) : ?>
				<div class="lp-eyebrow"><?php echo esc_html( $eyebrow ); ?></div>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<h2><?php echo lapiedrera_nl2br_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<p class="lp-muted"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>

			<?php if ( $highlight_text ) : ?>
				<p><b><?php echo esc_html( $highlight_text ); ?></b></p>
			<?php endif; ?>

			<?php if ( $footnote ) : ?>
				<p class="lp-muted"><?php echo esc_html( $footnote ); ?></p>
			<?php endif; ?>
		</div>

		<div class="lp-contact-section__form">
			<?php if ( $form_html ) : ?>
				<?php echo $form_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php else : ?>
				<p class="lp-block-placeholder">
					<?php esc_html_e( 'Activa Contact Form 7 y usa el importador de maqueta (o elige un formulario en los ajustes del bloque) para mostrar el formulario aquí.', 'lapiedrera' ); ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>
