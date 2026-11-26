<?php
/**
 * Cabecera global del sitio.
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_sticky  = (bool) lapiedrera_get_field( 'lp_header_sticky', 'option', true );
$header_cta = lapiedrera_get_field( 'lp_header_cta', 'option', null );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary">
	<?php esc_html_e( 'Saltar al contenido', 'lapiedrera' ); ?>
</a>

<header id="masthead" class="lp-header<?php echo $is_sticky ? ' is-sticky' : ''; ?>">
	<div class="lp-container lp-header__inner">
		<div class="lp-header__brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="lp-header__site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<button
			type="button"
			class="lp-header__toggle"
			aria-controls="primary-menu-wrap"
			aria-expanded="false"
			aria-label="<?php esc_attr_e( 'Abrir menú de navegación', 'lapiedrera' ); ?>"
		>
			<span class="lp-header__toggle-bar"></span>
			<span class="lp-header__toggle-bar"></span>
			<span class="lp-header__toggle-bar"></span>
		</button>

		<div id="primary-menu-wrap" class="lp-header__nav-wrap">
			<nav class="lp-header__nav" aria-label="<?php esc_attr_e( 'Navegación principal', 'lapiedrera' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'lp-menu lp-menu--primary',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>

			<?php if ( is_array( $header_cta ) && ! empty( $header_cta['url'] ) && ! empty( $header_cta['title'] ) ) : ?>
				<div class="lp-header__actions">
					<a
						href="<?php echo esc_url( $header_cta['url'] ); ?>"
						class="lp-btn lp-btn--primary"
						<?php echo ! empty( $header_cta['target'] ) ? 'target="' . esc_attr( $header_cta['target'] ) . '" rel="noopener"' : ''; ?>
					>
						<?php echo esc_html( $header_cta['title'] ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</header>
