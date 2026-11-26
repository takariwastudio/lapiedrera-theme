<?php
/**
 * Pie de página global autogestionable desde "Header y Footer" (ACF Options) — Mobile-First.
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_logo   = lapiedrera_get_field( 'lp_footer_logo', 'option', null );
$footer_line_1 = lapiedrera_get_field( 'lp_footer_tagline', 'option', 'La piedra que necesitas, sin complicaciones.' );
$footer_line_2 = lapiedrera_get_field( 'lp_footer_copyright', 'option', 'Propuesta conceptual · ' . gmdate( 'Y' ) . ' · La Piedrera' );
$instagram_url = lapiedrera_get_field( 'lp_instagram_url', 'option', '#instagram' );
$social_links  = lapiedrera_get_field( 'lp_social_links', 'option', array() );

$logo_url = LAPIEDRERA_URI . '/assets/images/logo-light.png';
$logo_alt = get_bloginfo( 'name' );
if ( is_array( $footer_logo ) && ! empty( $footer_logo['url'] ) ) {
	$logo_url = $footer_logo['url'];
	$logo_alt = ! empty( $footer_logo['alt'] ) ? $footer_logo['alt'] : $logo_alt;
}
?>

<footer id="colophon" class="lp-footer">
	<div class="lp-wrap">
		<a class="lp-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $logo_alt ); ?>">
		</a>

		<div class="lp-footer__socials">
			<?php if ( ! empty( $social_links ) && is_array( $social_links ) ) : ?>
				<?php foreach ( $social_links as $social ) : ?>
					<?php if ( ! empty( $social['url'] ) ) : ?>
						<?php
						$icon_url = LAPIEDRERA_URI . '/assets/images/icon-instagram.png';
						if ( ! empty( $social['icon'] ) && is_array( $social['icon'] ) && ! empty( $social['icon']['url'] ) ) {
							$icon_url = $social['icon']['url'];
						}
						$label = ! empty( $social['label'] ) ? (string) $social['label'] : 'Instagram';
						?>
						<a
							class="lp-footer__social-link"
							href="<?php echo esc_url( (string) $social['url'] ); ?>"
							aria-label="<?php echo esc_attr( $label ); ?>"
							<?php echo str_starts_with( (string) $social['url'], 'http' ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
						>
							<img src="<?php echo esc_url( $icon_url ); ?>" alt="<?php echo esc_attr( $label ); ?>">
						</a>
					<?php endif; ?>
				<?php endforeach; ?>
			<?php elseif ( $instagram_url ) : ?>
				<a
					class="lp-footer__social-link"
					href="<?php echo esc_url( (string) $instagram_url ); ?>"
					aria-label="Instagram"
					<?php echo str_starts_with( (string) $instagram_url, 'http' ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
				>
					<img src="<?php echo esc_url( LAPIEDRERA_URI . '/assets/images/icon-instagram.png' ); ?>" alt="Instagram">
				</a>
			<?php endif; ?>
		</div>

		<?php if ( $footer_line_1 || $footer_line_2 ) : ?>
			<p class="lp-footer__copy">
				<?php if ( $footer_line_1 ) : ?>
					<?php echo esc_html( (string) $footer_line_1 ); ?>
				<?php endif; ?>
				<?php if ( $footer_line_1 && $footer_line_2 ) : ?>
					<br>
				<?php endif; ?>
				<?php if ( $footer_line_2 ) : ?>
					<?php echo esc_html( (string) $footer_line_2 ); ?>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
