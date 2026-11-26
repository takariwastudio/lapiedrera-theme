<?php
/**
 * Configuración inicial y soportes del tema.
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configura las capacidades del tema y menús de navegación.
 */
function lapiedrera_setup(): void {
	load_theme_textdomain( 'lapiedrera', LAPIEDRERA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/base.css', 'assets/css/editor.css' ) );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menú Principal', 'lapiedrera' ),
			'footer'  => __( 'Menú Pie de Página', 'lapiedrera' ),
			'legal'   => __( 'Menú Legal', 'lapiedrera' ),
		)
	);
}
add_action( 'after_setup_theme', 'lapiedrera_setup' );

/**
 * Permite subida segura de archivos SVG únicamente a administradores.
 *
 * @param array<string, string> $mimes Tipos MIME permitidos.
 * @return array<string, string>
 */
function lapiedrera_allow_svg_uploads( array $mimes ): array {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
}
add_filter( 'upload_mimes', 'lapiedrera_allow_svg_uploads' );
