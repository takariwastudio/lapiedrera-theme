<?php
/**
 * Renderizado del Bloque: Trabajos y Aplicaciones Reales.
 *
 * @var array $block Configuración del bloque.
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow     = (string) lapiedrera_get_field( 'eyebrow', false, 'Aplicaciones reales' );
$title       = (string) lapiedrera_get_field( 'title', false, 'Materiales puestos en obra.' );
$description = (string) lapiedrera_get_field( 'description', false, 'Galería visual referencial de terminaciones, superficies y proyectos.' );
$bg_color    = (string) lapiedrera_get_field( 'bg_color', false, '#efe9e1' );
$gallery     = lapiedrera_get_field( 'gallery', false, array() );

if ( empty( $gallery ) || ! is_array( $gallery ) ) {
	$gallery = array(
		array(
			'url' => LAPIEDRERA_URI . '/assets/images/work-1.jpg',
			'alt' => __( 'Cubiertas y cocinas', 'lapiedrera' ),
		),
		array(
			'url' => LAPIEDRERA_URI . '/assets/images/work-2.jpg',
			'alt' => __( 'Terminaciones interiores', 'lapiedrera' ),
		),
		array(
			'url' => LAPIEDRERA_URI . '/assets/images/work-3.jpg',
			'alt' => __( 'Muros y revestimientos', 'lapiedrera' ),
		),
	);
}
?>
<section <?php echo lapiedrera_block_attrs( $block, 'lp-section lp-works', 'trabajos' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> style="background-color: <?php echo esc_attr( $bg_color ); ?>;">
	<div class="lp-wrap">
		<?php if ( $eyebrow ) : ?>
			<div class="lp-eyebrow"><?php echo esc_html( $eyebrow ); ?></div>
		<?php endif; ?>

		<?php if ( $title ) : ?>
			<h2><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>

		<?php if ( $description ) : ?>
			<p class="lp-muted"><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>

		<div class="lp-workgrid">
			<?php foreach ( $gallery as $image ) : ?>
				<?php if ( ! empty( $image['url'] ) ) : ?>
					<figure>
						<img
							src="<?php echo esc_url( (string) $image['url'] ); ?>"
							alt="<?php echo esc_attr( ! empty( $image['alt'] ) ? (string) $image['alt'] : $title ); ?>"
							loading="lazy"
						>
					</figure>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
