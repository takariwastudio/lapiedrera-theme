<?php
/**
 * Cabecera global autogestionable desde "Header y Footer" (ACF Options) — Mobile-First.
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$show_topbar   = (bool) lapiedrera_get_field( 'lp_topbar_enable', 'option', true );
$topbar_text   = lapiedrera_get_field( 'lp_topbar_text', 'option', 'MATERIALES PARA PROYECTOS REALES · ATENCIÓN DIRECTA' );
$topbar_bg     = lapiedrera_get_field( 'lp_topbar_bg', 'option', '#c55839' );
$header_logo   = lapiedrera_get_field( 'lp_header_logo', 'option', null );
$address       = lapiedrera_get_field( 'lp_contact_address', 'option', 'Arturo Prat 1550, Lampa – Santiago – Chile' );
$email         = lapiedrera_get_field( 'lp_contact_email', 'option', 'contacto@lapiedrera.cl' );
$phones        = lapiedrera_get_field( 'lp_contact_phones', 'option', array() );
$nav_sticky    = (bool) lapiedrera_get_field( 'lp_header_sticky', 'option', true );
$header_cta    = lapiedrera_get_field(
	'lp_header_cta',
	'option',
	array(
		'title'  => 'Cotizar ahora',
		'url'    => '#contacto',
		'target' => '',
	)
);

// Respaldo de teléfonos por defecto si aún no se han guardado en Opciones.
if ( empty( $phones ) || ! is_array( $phones ) ) {
	$phones = array(
		array( 'number' => '+56 9 8862 8746' ),
		array( 'number' => '+56 9 8854 8799' ),
	);
}

$logo_url = LAPIEDRERA_URI . '/assets/images/logo-dark.png';
$logo_alt = get_bloginfo( 'name' );
if ( is_array( $header_logo ) && ! empty( $header_logo['url'] ) ) {
	$logo_url = $header_logo['url'];
	$logo_alt = ! empty( $header_logo['alt'] ) ? $header_logo['alt'] : $logo_alt;
} elseif ( has_custom_logo() ) {
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	$custom_src     = wp_get_attachment_image_src( $custom_logo_id, 'full' );
	if ( ! empty( $custom_src[0] ) ) {
		$logo_url = $custom_src[0];
	}
}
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

<?php if ( $show_topbar && $topbar_text ) : ?>
	<div class="lp-top" style="background-color: <?php echo esc_attr( (string) $topbar_bg ); ?>;">
		<?php echo esc_html( (string) $topbar_text ); ?>
	</div>
<?php endif; ?>

<header id="masthead" class="lp-wrap lp-header">
	<a class="lp-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $logo_alt ); ?>">
	</a>

	<div class="lp-header__contact">
		<?php if ( $address ) : ?>
			<span><b>📍</b> <?php echo esc_html( (string) $address ); ?></span>
		<?php endif; ?>

		<?php if ( $email ) : ?>
			<a href="mailto:<?php echo esc_attr( antispambot( (string) $email ) ); ?>">
				<b>✉</b> <?php echo esc_html( antispambot( (string) $email ) ); ?>
			</a>
		<?php endif; ?>

		<?php if ( ! empty( $phones ) ) : ?>
			<span class="phones">
				<b>☎</b>
				<?php
				$phone_links = array();
				foreach ( $phones as $item ) {
					if ( empty( $item['number'] ) ) {
						continue;
					}
					$raw_num       = (string) $item['number'];
					$clean_tel     = preg_replace( '/[^0-9+]/', '', $raw_num );
					$phone_links[] = '<a href="tel:' . esc_attr( (string) $clean_tel ) . '">' . esc_html( $raw_num ) . '</a>';
				}
				echo implode( ' | ', $phone_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</span>
		<?php endif; ?>
	</div>
</header>

<nav class="lp-nav<?php echo $nav_sticky ? ' is-sticky' : ''; ?>" aria-label="<?php esc_attr_e( 'Navegación principal', 'lapiedrera' ); ?>">
	<button class="lp-mobile-toggle" type="button" aria-expanded="false" aria-controls="lp-navlinks">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
			<path d="M3 6h18M3 12h18M3 18h18"/>
		</svg>
		<?php esc_html_e( 'Menú', 'lapiedrera' ); ?>
	</button>

	<div class="lp-navlinks" id="lp-navlinks">
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'lp-nav__menu',
					'container'      => false,
					'depth'          => 1,
				)
			);
		} else {
			?>
			<ul id="primary-menu" class="lp-nav__menu">
				<li><a href="<?php echo esc_url( home_url( '/#productos' ) ); ?>">Productos</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#trabajos' ) ); ?>">Trabajos</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#ubicacion' ) ); ?>">Ubicación</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#instagram' ) ); ?>">Instagram</a></li>
			</ul>
			<?php
		}
		?>

		<?php if ( is_array( $header_cta ) && ! empty( $header_cta['url'] ) && ! empty( $header_cta['title'] ) ) : ?>
			<a
				class="lp-btn lp-btn--accent"
				href="<?php echo esc_url( (string) $header_cta['url'] ); ?>"
				<?php echo ! empty( $header_cta['target'] ) ? 'target="' . esc_attr( (string) $header_cta['target'] ) . '" rel="noopener"' : ''; ?>
			>
				<?php echo esc_html( (string) $header_cta['title'] ); ?>
			</a>
		<?php endif; ?>
	</div>
</nav>
