<?php
/**
 * Plantilla base para bloques ACF + Gutenberg.
 *
 * Variables inyectadas por ACF:
 * @var array  $block      Configuración y atributos del bloque.
 * @var string $content    Contenido interno (InnerBlocks si aplica).
 * @var bool   $is_preview True cuando se visualiza dentro del editor Gutenberg.
 * @var int    $post_id    ID del post donde se renderiza el bloque.
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$heading = lapiedrera_get_field( 'heading', false, '' );
?>
<section <?php echo lapiedrera_block_attrs( $block, 'lp-block lp-block-example' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="lp-container">
		<?php if ( $heading ) : ?>
			<h2><?php echo esc_html( $heading ); ?></h2>
		<?php elseif ( $is_preview ) : ?>
			<p class="lp-block-placeholder"><?php esc_html_e( 'Configura los campos de este bloque en el panel lateral.', 'lapiedrera' ); ?></p>
		<?php endif; ?>
	</div>
</section>
