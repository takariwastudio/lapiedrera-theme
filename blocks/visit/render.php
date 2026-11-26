<?php
/**
 * Renderizado del Bloque: Visítanos / Ubicación y Mapa.
 *
 * @var array $block Configuración del bloque.
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow       = (string) lapiedrera_get_field( 'eyebrow', false, 'Visítanos' );
$title         = (string) lapiedrera_get_field( 'title', false, "Ven a conocer\nlos materiales." );
$description   = (string) lapiedrera_get_field( 'description', false, 'Consulta por muestras, formatos y disponibilidad antes de tu visita.' );
$schedule_note = (string) lapiedrera_get_field( 'schedule_note', false, 'Arturo Prat 1550, Lampa – Santiago – Chile.' );
$map_embed_url = (string) lapiedrera_get_field( 'map_embed_url', false, 'https://maps.google.com/maps?q=Arturo+Prat+1550%2C+Lampa%2C+Santiago%2C+Chile&t=k&z=16&output=embed' );
$map_caption   = (string) lapiedrera_get_field( 'map_caption', false, 'Vista satelital de Lampa · Arturo Prat 1550.' );
$maps_button   = lapiedrera_get_field(
	'maps_button',
	false,
	array(
		'title'  => 'Consultar cómo llegar ↗',
		'url'    => 'https://www.google.com/maps/search/?api=1&query=Arturo+Prat+1550+Lampa+Santiago+Chile',
		'target' => '_blank',
	)
);

$map_bg_url = LAPIEDRERA_URI . '/assets/images/map-bg.jpg';
?>
<section <?php echo lapiedrera_block_attrs( $block, 'lp-section lp-visit', 'ubicacion' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="lp-wrap lp-split">
		<div>
			<?php if ( $eyebrow ) : ?>
				<div class="lp-eyebrow"><?php echo esc_html( $eyebrow ); ?></div>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<h2><?php echo lapiedrera_nl2br_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<p class="lp-muted"><?php echo nl2br( esc_html( $description ) ); ?></p>
			<?php endif; ?>

			<?php if ( $schedule_note ) : ?>
				<p class="lp-muted"><?php echo nl2br( esc_html( $schedule_note ) ); ?></p>
			<?php endif; ?>

			<?php if ( is_array( $maps_button ) && ! empty( $maps_button['url'] ) && ! empty( $maps_button['title'] ) ) : ?>
				<a
					class="lp-btn lp-btn--outline"
					href="<?php echo esc_url( (string) $maps_button['url'] ); ?>"
					<?php echo ! empty( $maps_button['target'] ) ? 'target="' . esc_attr( (string) $maps_button['target'] ) . '" rel="noopener"' : ''; ?>
				>
					<?php echo esc_html( (string) $maps_button['title'] ); ?>
				</a>
			<?php endif; ?>
		</div>

		<div>
			<div class="lp-visit__map" style="background-image: url('<?php echo esc_url( $map_bg_url ); ?>');">
				<?php if ( $map_embed_url ) : ?>
					<iframe
						allowfullscreen=""
						loading="lazy"
						referrerpolicy="no-referrer-when-downgrade"
						src="<?php echo esc_url( $map_embed_url ); ?>"
						title="<?php esc_attr_e( 'Mapa de ubicación La Piedrera', 'lapiedrera' ); ?>"
					></iframe>
				<?php endif; ?>
			</div>

			<?php if ( $map_caption ) : ?>
				<p class="lp-mapnote"><?php echo esc_html( $map_caption ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
