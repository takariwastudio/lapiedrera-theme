<?php
/**
 * Renderizado del Bloque: Hero Principal.
 *
 * @var array $block Configuración del bloque.
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow  = (string) lapiedrera_get_field( 'eyebrow', false, 'La piedra que necesitas, sin complicaciones' );
$title    = (string) lapiedrera_get_field( 'title', false, "COTIZA TU\nMATERIAL AQUÍ" );
$subtitle = (string) lapiedrera_get_field( 'subtitle', false, 'Rápido, con stock y atención personalizada' );
$text_url = (string) lapiedrera_get_field( 'text_url', false, '#contacto' );
$bg_image = lapiedrera_get_field( 'bg_image', false, null );
$cta_link = lapiedrera_get_field( 'cta_link', false, null );

$bg_url = LAPIEDRERA_URI . '/assets/images/hero-bg.jpg';
if ( is_array( $bg_image ) && ! empty( $bg_image['url'] ) ) {
	$bg_url = $bg_image['url'];
}
?>
<div <?php echo lapiedrera_block_attrs( $block, 'lp-hero' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $bg_url ) : ?>
		<div class="lp-hero__bg" style="background-image: url('<?php echo esc_url( $bg_url ); ?>');" aria-hidden="true"></div>
	<?php endif; ?>

	<div class="lp-wrap">
		<?php if ( '' !== trim( $text_url ) ) : ?>
			<a class="lp-hero__content-link" href="<?php echo esc_url( $text_url ); ?>">
				<?php if ( $eyebrow ) : ?>
					<div class="lp-eyebrow"><?php echo esc_html( $eyebrow ); ?></div>
				<?php endif; ?>

				<?php if ( $title ) : ?>
					<h1><?php echo lapiedrera_nl2br_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
				<?php endif; ?>

				<?php if ( $subtitle ) : ?>
					<p><?php echo esc_html( $subtitle ); ?></p>
				<?php endif; ?>
			</a>
		<?php else : ?>
			<?php if ( $eyebrow ) : ?>
				<div class="lp-eyebrow"><?php echo esc_html( $eyebrow ); ?></div>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<h1><?php echo lapiedrera_nl2br_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
			<?php endif; ?>

			<?php if ( $subtitle ) : ?>
				<p><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( is_array( $cta_link ) && ! empty( $cta_link['url'] ) && ! empty( $cta_link['title'] ) ) : ?>
			<div class="lp-hero__cta">
				<a
					class="lp-btn lp-btn--accent"
					href="<?php echo esc_url( (string) $cta_link['url'] ); ?>"
					<?php echo ! empty( $cta_link['target'] ) ? 'target="' . esc_attr( (string) $cta_link['target'] ) . '" rel="noopener"' : ''; ?>
				>
					<?php echo esc_html( (string) $cta_link['title'] ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</div>
