<?php
/**
 * Pie de página global autogestionable.
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_desc    = lapiedrera_get_field( 'lp_footer_description', 'option', '' );
$copyright_text = lapiedrera_get_field( 'lp_footer_copyright', 'option', __( 'Todos los derechos reservados.', 'lapiedrera' ) );
$phone          = lapiedrera_get_field( 'lp_contact_phone', 'option', '' );
$email          = lapiedrera_get_field( 'lp_contact_email', 'option', '' );
$address        = lapiedrera_get_field( 'lp_contact_address', 'option', '' );
$social_links   = lapiedrera_get_field( 'lp_social_links', 'option', array() );
?>

<footer id="colophon" class="lp-footer">
	<div class="lp-container lp-footer__grid">
		<div class="lp-footer__col lp-footer__brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="lp-footer__site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>

			<?php if ( $footer_desc ) : ?>
				<p class="lp-footer__desc"><?php echo nl2br( esc_html( $footer_desc ) ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $social_links ) && is_array( $social_links ) ) : ?>
				<ul class="lp-social-list" aria-label="<?php esc_attr_e( 'Redes sociales', 'lapiedrera' ); ?>">
					<?php foreach ( $social_links as $item ) : ?>
						<?php if ( ! empty( $item['url'] ) && ! empty( $item['network'] ) ) : ?>
							<li>
								<a href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo esc_html( ucfirst( (string) $item['network'] ) ); ?>
								</a>
							</li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<div class="lp-footer__col">
				<h3 class="lp-footer__heading"><?php esc_html_e( 'Navegación', 'lapiedrera' ); ?></h3>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu_class'     => 'lp-menu lp-menu--footer',
						'container'      => false,
						'depth'          => 1,
					)
				);
				?>
			</div>
		<?php endif; ?>

		<?php if ( $phone || $email || $address ) : ?>
			<div class="lp-footer__col">
				<h3 class="lp-footer__heading"><?php esc_html_e( 'Contacto', 'lapiedrera' ); ?></h3>
				<ul class="lp-footer__contact">
					<?php if ( $phone ) : ?>
						<li>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', (string) $phone ) ); ?>">
								<?php echo esc_html( $phone ); ?>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<li>
							<a href="mailto:<?php echo esc_attr( antispambot( (string) $email ) ); ?>">
								<?php echo esc_html( antispambot( (string) $email ) ); ?>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( $address ) : ?>
						<li><?php echo nl2br( esc_html( $address ) ); ?></li>
					<?php endif; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>

	<div class="lp-container lp-footer__bottom">
		<p class="lp-footer__copyright">
			&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php echo esc_html( $copyright_text ); ?>
		</p>

		<?php if ( has_nav_menu( 'legal' ) ) : ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'legal',
					'menu_class'     => 'lp-menu lp-menu--legal',
					'container'      => false,
					'depth'          => 1,
				)
			);
			?>
		<?php endif; ?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
