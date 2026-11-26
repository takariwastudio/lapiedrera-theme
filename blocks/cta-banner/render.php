<?php
/**
 * Renderizado del Bloque: Franja CTA.
 *
 * @var array $block Configuración del bloque.
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$heading  = (string) lapiedrera_get_field( 'heading', false, 'Cuéntanos qué necesita tu obra.' );
$bg_color = (string) lapiedrera_get_field( 'bg_color', false, '#c55839' );
$button   = lapiedrera_get_field(
	'button',
	false,
	array(
		'title'  => 'Solicitar cotización ↗',
		'url'    => '#contacto',
		'target' => '',
	)
);
?>
<div <?php echo lapiedrera_block_attrs( $block, 'lp-cta' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> style="background-color: <?php echo esc_attr( $bg_color ); ?>;">
	<div class="lp-wrap">
		<?php if ( $heading ) : ?>
			<h3><?php echo esc_html( $heading ); ?></h3>
		<?php endif; ?>

		<?php if ( is_array( $button ) && ! empty( $button['url'] ) && ! empty( $button['title'] ) ) : ?>
			<a
				class="lp-btn"
				href="<?php echo esc_url( (string) $button['url'] ); ?>"
				<?php echo ! empty( $button['target'] ) ? 'target="' . esc_attr( (string) $button['target'] ) . '" rel="noopener"' : ''; ?>
			>
				<?php echo esc_html( (string) $button['title'] ); ?>
			</a>
		<?php endif; ?>
	</div>
</div>
