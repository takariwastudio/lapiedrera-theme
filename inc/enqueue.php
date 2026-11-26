<?php
/**
 * Carga de hojas de estilo y scripts en frontend y editor.
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Encola recursos del frontend.
 */
function lapiedrera_enqueue_assets(): void {
	wp_enqueue_style(
		'lapiedrera-base',
		LAPIEDRERA_URI . '/assets/css/base.css',
		array(),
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
