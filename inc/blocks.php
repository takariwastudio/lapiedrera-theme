<?php
/**
 * Sistema modular de Bloques Reutilizables para Gutenberg + ACF Pro.
 *
 * Escanea automáticamente cada carpeta en /blocks/{slug}/block.json (ignorando carpetas
 * que comiencen con guion bajo como _base-template) y las registra en WordPress.
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra la categoría personalizada de bloques "La Piedrera" al inicio del insertador de Gutenberg.
 *
 * @param array<int, array<string, mixed>> $categories Categorías existentes.
 * @return array<int, array<string, mixed>>
 */
function lapiedrera_register_block_category( array $categories ): array {
	array_unshift(
		$categories,
		array(
			'slug'  => 'lapiedrera-blocks',
			'title' => __( 'La Piedrera — Bloques', 'lapiedrera' ),
			'icon'  => 'layout',
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'lapiedrera_register_block_category', 10, 1 );

/**
 * Auto-registra todos los bloques ubicados en /blocks/{nombre-bloque}/block.json.
 */
function lapiedrera_register_blocks(): void {
	$blocks_dir = LAPIEDRERA_DIR . '/blocks';
	if ( ! is_dir( $blocks_dir ) ) {
		return;
	}

	$block_json_files = glob( $blocks_dir . '/*/block.json' );
	if ( empty( $block_json_files ) ) {
		return;
	}

	foreach ( $block_json_files as $json_file ) {
		$folder_name = basename( dirname( $json_file ) );

		// Ignorar carpetas plantilla o deshabilitadas que empiecen por "_".
		if ( str_starts_with( $folder_name, '_' ) ) {
			continue;
		}

		$block_dir = dirname( $json_file );

		// Si existe style.css propio del bloque, registrarlo con versión del tema.
		if ( file_exists( $block_dir . '/style.css' ) ) {
			wp_register_style(
				'lapiedrera-block-' . $folder_name,
				LAPIEDRERA_URI . '/blocks/' . $folder_name . '/style.css',
				array( 'lapiedrera-base' ),
				LAPIEDRERA_VERSION
			);
		}

		// Si existe script.js propio del bloque, registrarlo con carga diferida.
		if ( file_exists( $block_dir . '/script.js' ) ) {
			wp_register_script(
				'lapiedrera-block-' . $folder_name,
				LAPIEDRERA_URI . '/blocks/' . $folder_name . '/script.js',
				array(),
				LAPIEDRERA_VERSION,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}

		register_block_type( $block_dir );
	}
}
add_action( 'init', 'lapiedrera_register_blocks', 5 );

/**
 * Helper para generar atributos HTML consistentes (id, class, align, colores) en plantillas render.php de bloques ACF.
 *
 * @param array<string, mixed> $block         Datos del bloque entregados por ACF.
 * @param string               $extra_classes Clases CSS adicionales del bloque.
 * @return string Atributos HTML escapados listos para imprimir en la etiqueta raíz.
 */
function lapiedrera_block_attrs( array $block, string $extra_classes = '' ): string {
	$classes = array();

	if ( '' !== $extra_classes ) {
		$classes[] = $extra_classes;
	}

	if ( ! empty( $block['className'] ) ) {
		$classes[] = $block['className'];
	}

	if ( ! empty( $block['align'] ) ) {
		$classes[] = 'align' . $block['align'];
	}

	if ( ! empty( $block['backgroundColor'] ) ) {
		$classes[] = 'has-background';
		$classes[] = 'has-' . $block['backgroundColor'] . '-background-color';
	}

	if ( ! empty( $block['textColor'] ) ) {
		$classes[] = 'has-text-color';
		$classes[] = 'has-' . $block['textColor'] . '-color';
	}

	$id_attr = '';
	if ( ! empty( $block['anchor'] ) ) {
		$id_attr = 'id="' . esc_attr( $block['anchor'] ) . '" ';
	}

	$class_attr = 'class="' . esc_attr( trim( implode( ' ', array_filter( $classes ) ) ) ) . '"';

	return $id_attr . $class_attr;
}
