<?php
/**
 * Renderizado del Bloque: Comunidad / Instagram.
 *
 * @var array $block Configuración del bloque.
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow        = (string) lapiedrera_get_field( 'eyebrow', false, 'Comunidad y oficio' );
$title          = (string) lapiedrera_get_field( 'title', false, 'La Piedrera en Instagram.' );
$description    = (string) lapiedrera_get_field( 'description', false, 'Procesos, nuevos materiales, consejos y proyectos.' );
$feed_shortcode = (string) lapiedrera_get_field( 'feed_shortcode', false, '' );
$photos         = lapiedrera_get_field( 'photos', false, array() );
$profile_button = lapiedrera_get_field(
	'profile_button',
	false,
	array(
		'title'  => 'Síguenos en Instagram ↗',
		'url'    => '',
		'target' => '_blank',
	)
);

if ( empty( $photos ) || ! is_array( $photos ) ) {
	$photos = array(
		array( 'url' => LAPIEDRERA_URI . '/assets/images/insta-1.jpg', 'alt' => 'Proyecto La Piedrera 1' ),
		array( 'url' => LAPIEDRERA_URI . '/assets/images/insta-2.jpg', 'alt' => 'Proyecto La Piedrera 2' ),
		array( 'url' => LAPIEDRERA_URI . '/assets/images/insta-3.jpg', 'alt' => 'Proyecto La Piedrera 3' ),
		array( 'url' => LAPIEDRERA_URI . '/assets/images/insta-4.jpg', 'alt' => 'Proyecto La Piedrera 4' ),
	);
}

$ig_link = '';
if ( is_array( $profile_button ) && ! empty( $profile_button['url'] ) ) {
	$ig_link = (string) $profile_button['url'];
}
?>
<section <?php echo lapiedrera_block_attrs( $block, 'lp-section lp-instagram-section', 'instagram' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="lp-wrap">
		<?php if ( $eyebrow ) : ?>
			<div class="lp-eyebrow"><?php echo esc_html( $eyebrow ); ?></div>
		<?php endif; ?>

		<div class="lp-sectionhead">
			<div>
				<?php if ( $title ) : ?>
					<h2><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( $description ) : ?>
					<p class="lp-muted"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( is_array( $profile_button ) && ! empty( $profile_button['title'] ) ) : ?>
				<?php if ( ! empty( $profile_button['url'] ) ) : ?>
					<a
						class="lp-btn lp-btn--outline"
						href="<?php echo esc_url( (string) $profile_button['url'] ); ?>"
						<?php echo ! empty( $profile_button['target'] ) ? 'target="' . esc_attr( (string) $profile_button['target'] ) . '" rel="noopener"' : ''; ?>
					>
						<?php echo esc_html( (string) $profile_button['title'] ); ?>
					</a>
				<?php else : ?>
					<span class="lp-btn lp-btn--outline"><?php echo esc_html( (string) $profile_button['title'] ); ?></span>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<?php if ( '' !== trim( $feed_shortcode ) ) : ?>
			<div class="lp-instagrid-live">
				<?php echo do_shortcode( $feed_shortcode ); ?>
			</div>
		<?php else : ?>
			<div class="lp-instagrid">
				<?php foreach ( $photos as $photo ) : ?>
					<?php if ( ! empty( $photo['url'] ) ) : ?>
						<?php if ( $ig_link ) : ?>
							<a href="<?php echo esc_url( $ig_link ); ?>" target="_blank" rel="noopener noreferrer">
								<img
									src="<?php echo esc_url( (string) $photo['url'] ); ?>"
									alt="<?php echo esc_attr( ! empty( $photo['alt'] ) ? (string) $photo['alt'] : 'Instagram La Piedrera' ); ?>"
									loading="lazy"
								>
							</a>
						<?php else : ?>
							<img
								src="<?php echo esc_url( (string) $photo['url'] ); ?>"
								alt="<?php echo esc_attr( ! empty( $photo['alt'] ) ? (string) $photo['alt'] : 'Instagram La Piedrera' ); ?>"
								loading="lazy"
							>
						<?php endif; ?>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
