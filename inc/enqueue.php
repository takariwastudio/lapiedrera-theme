<?php
/**
 * Carga de fuentes (Montserrat + Poppins), hojas de estilo y scripts en frontend y editor.
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve la URL de Google Fonts para Montserrat y Poppins usada en la maqueta.
 *
 * @return string
 */
function lapiedrera_google_fonts_url(): string {
	return 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap';
}

/**
 * Añade preconnect para optimizar la carga de Google Fonts.
 *
 * @param array<int, mixed> $urls          URLs existentes.
 * @param string            $relation_type Tipo de relación.
 * @return array<int, mixed>
 */
function lapiedrera_resource_hints( array $urls, string $relation_type ): array {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'lapiedrera_resource_hints', 10, 2 );

/**
 * Encola recursos del frontend.
 */
function lapiedrera_enqueue_assets(): void {
	wp_enqueue_style(
		'lapiedrera-fonts',
		lapiedrera_google_fonts_url(),
		array(),
		null
	);

	wp_enqueue_style(
		'lapiedrera-base',
		LAPIEDRERA_URI . '/assets/css/base.css',
		array( 'lapiedrera-fonts' ),
		LAPIEDRERA_VERSION
	);

	wp_enqueue_style(
		'lapiedrera-style',
		get_stylesheet_uri(),
		array( 'lapiedrera-base' ),
		LAPIEDRERA_VERSION
	);

	wp_enqueue_script(
		'lapiedrera-main',
		LAPIEDRERA_URI . '/assets/js/main.js',
		array(),
		LAPIEDRERA_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'lapiedrera_enqueue_assets' );

/**
 * Encola fuentes y estilos de fidelidad visual dentro del editor Gutenberg.
 */
function lapiedrera_enqueue_editor_assets(): void {
	wp_enqueue_style(
		'lapiedrera-editor-fonts',
		lapiedrera_google_fonts_url(),
		array(),
		null
	);
}
add_action( 'enqueue_block_editor_assets', 'lapiedrera_enqueue_editor_assets' );
