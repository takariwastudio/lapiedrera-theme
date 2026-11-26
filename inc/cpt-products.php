<?php
/**
 * Custom Post Type "Productos" y Taxonomía "Categorías de Material" para autogestionar
 * el Catálogo Rápido y alimentar dinámicamente filtros, fichas modales y formulario CF7.
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra el CPT `lp_product` y la taxonomía `lp_product_cat`.
 */
function lapiedrera_register_products_cpt(): void {
	register_taxonomy(
		'lp_product_cat',
		array( 'lp_product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Categorías de Material', 'lapiedrera' ),
				'singular_name' => __( 'Categoría de Material', 'lapiedrera' ),
				'search_items'  => __( 'Buscar categorías', 'lapiedrera' ),
				'all_items'     => __( 'Todas las categorías', 'lapiedrera' ),
				'edit_item'     => __( 'Editar categoría', 'lapiedrera' ),
				'update_item'   => __( 'Actualizar categoría', 'lapiedrera' ),
				'add_new_item'  => __( 'Añadir nueva categoría', 'lapiedrera' ),
				'new_item_name' => __( 'Nombre de nueva categoría', 'lapiedrera' ),
				'menu_name'     => __( 'Categorías', 'lapiedrera' ),
			),
			'hierarchical'      => true,
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => false,
		)
	);

	register_post_type(
		'lp_product',
		array(
			'labels'              => array(
				'name'                  => __( 'Productos', 'lapiedrera' ),
				'singular_name'         => __( 'Producto', 'lapiedrera' ),
				'menu_name'             => __( 'Productos', 'lapiedrera' ),
				'add_new'               => __( 'Añadir nuevo', 'lapiedrera' ),
				'add_new_item'          => __( 'Añadir nuevo material / producto', 'lapiedrera' ),
				'edit_item'             => __( 'Editar producto', 'lapiedrera' ),
				'new_item'              => __( 'Nuevo producto', 'lapiedrera' ),
				'view_item'             => __( 'Ver producto', 'lapiedrera' ),
				'search_items'          => __( 'Buscar productos', 'lapiedrera' ),
				'not_found'             => __( 'No hay productos cargados todavía.', 'lapiedrera' ),
				'featured_image'        => __( 'Foto del Material', 'lapiedrera' ),
				'set_featured_image'    => __( 'Asignar foto del material', 'lapiedrera' ),
				'remove_featured_image' => __( 'Quitar foto del material', 'lapiedrera' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'menu_position'       => 25,
			'menu_icon'           => 'dashicons-grid-view',
			'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
			'exclude_from_search' => true,
			'has_archive'         => false,
			'rewrite'             => false,
		)
	);
}
add_action( 'init', 'lapiedrera_register_products_cpt' );

/**
 * Registra los campos ACF para cada Producto y para el color de etiqueta de cada Categoría.
 */
function lapiedrera_register_product_acf_fields(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	// Campos de la Ficha del Producto
	acf_add_local_field_group(
		array(
			'key'      => 'group_lp_product_details',
			'title'    => __( 'Datos del Material y Ficha Técnica', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'           => 'field_lp_prod_sku',
					'label'         => __( 'Código / Marca superior', 'lapiedrera' ),
					'name'          => 'lp_prod_sku',
					'type'          => 'text',
					'placeholder'   => 'CERPIE350004 · ALBER',
					'wrapper'       => array( 'width' => '40' ),
				),
				array(
					'key'           => 'field_lp_prod_price',
					'label'         => __( 'Precio', 'lapiedrera' ),
					'name'          => 'lp_prod_price',
					'type'          => 'text',
					'placeholder'   => '$4.490',
					'wrapper'       => array( 'width' => '30' ),
				),
				array(
					'key'           => 'field_lp_prod_unit',
					'label'         => __( 'Unidad / Impuesto', 'lapiedrera' ),
					'name'          => 'lp_prod_unit',
					'type'          => 'text',
					'default_value' => '/M2 IVA incluido',
					'wrapper'       => array( 'width' => '30' ),
				),
				array(
					'key'           => 'field_lp_prod_stock_status',
					'label'         => __( 'Estado de Disponibilidad', 'lapiedrera' ),
					'name'          => 'lp_prod_stock_status',
					'type'          => 'select',
					'choices'       => array(
						'available' => __( 'Disponible (Verde)', 'lapiedrera' ),
						'check'     => __( 'Consultar stock (Ámbar)', 'lapiedrera' ),
						'out'       => __( 'Agotado / A pedido (Gris)', 'lapiedrera' ),
					),
					'default_value' => 'available',
					'wrapper'       => array( 'width' => '35' ),
				),
				array(
					'key'           => 'field_lp_prod_stock_label',
					'label'         => __( 'Texto de Disponibilidad', 'lapiedrera' ),
					'name'          => 'lp_prod_stock_label',
					'type'          => 'text',
					'default_value' => 'Disponible',
					'wrapper'       => array( 'width' => '35' ),
				),
				array(
					'key'           => 'field_lp_prod_featured',
					'label'         => __( 'Destacado en Catálogo', 'lapiedrera' ),
					'name'          => 'lp_prod_featured',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
					'wrapper'       => array( 'width' => '30' ),
				),
				array(
					'key'           => 'field_lp_prod_format',
					'label'         => __( 'Formato / Rendimiento (Visible en Modal "Ver ficha")', 'lapiedrera' ),
					'name'          => 'lp_prod_format',
					'type'          => 'text',
					'placeholder'   => '46 × 46 cm (2.58 m² por caja)',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_lp_prod_pdf',
					'label'         => __( 'Ficha Técnica en PDF (Opcional)', 'lapiedrera' ),
					'name'          => 'lp_prod_pdf',
					'type'          => 'file',
					'return_format' => 'array',
					'library'       => 'all',
					'mime_types'    => 'pdf',
					'instructions'  => __( 'Opcional. Sube un archivo PDF para habilitar su descarga en el catálogo y en el modal.', 'lapiedrera' ),
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_lp_prod_fallback_img',
					'label'         => __( 'URL Imagen de respaldo (opcional si no tiene Imagen Destacada)', 'lapiedrera' ),
					'name'          => 'lp_prod_fallback_img',
					'type'          => 'text',
					'wrapper'       => array( 'width' => '100' ),
				),
				array(
					'key'           => 'field_lp_prod_summary',
					'label'         => __( 'Notas adicionales en Ficha Modal', 'lapiedrera' ),
					'name'          => 'lp_prod_summary',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'Disponibilidad por confirmar en bodega.',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'lp_product',
					),
				),
			),
		)
	);

	// Color de pastilla para cada Categoría de Material
	acf_add_local_field_group(
		array(
			'key'      => 'group_lp_product_cat_color',
			'title'    => __( 'Estilo Visual de la Etiqueta', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'           => 'field_lp_cat_badge_bg',
					'label'         => __( 'Color de fondo de la etiqueta sobre la foto', 'lapiedrera' ),
					'name'          => 'lp_cat_badge_bg',
					'type'          => 'color_picker',
					'default_value' => '#171717',
				),
				array(
					'key'           => 'field_lp_cat_badge_text',
					'label'         => __( 'Color del texto de la etiqueta', 'lapiedrera' ),
					'name'          => 'lp_cat_badge_text',
					'type'          => 'color_picker',
					'default_value' => '#ffffff',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'taxonomy',
						'operator' => '==',
						'value'    => 'lp_product_cat',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'lapiedrera_register_product_acf_fields' );

/**
 * Columnas informativas rápidas en el listado de Productos del Admin.
 *
 * @param array<string, string> $columns Columnas actuales.
 * @return array<string, string>
 */
function lapiedrera_product_admin_columns( array $columns ): array {
	$new = array();
	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$new['lp_thumb'] = __( 'Foto', 'lapiedrera' );
		}
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['lp_sku']   = __( 'Código / Marca', 'lapiedrera' );
			$new['lp_price'] = __( 'Precio', 'lapiedrera' );
			$new['lp_stock'] = __( 'Estado', 'lapiedrera' );
			$new['lp_pdf']   = __( 'Ficha PDF', 'lapiedrera' );
		}
	}
	return $new;
}
add_filter( 'manage_lp_product_posts_columns', 'lapiedrera_product_admin_columns' );

/**
 * Renderiza valores de columnas personalizadas en WP Admin > Productos.
 *
 * @param string $column  Nombre de columna.
 * @param int    $post_id ID del producto.
 */
function lapiedrera_render_product_admin_column( string $column, int $post_id ): void {
	if ( 'lp_thumb' === $column ) {
		if ( has_post_thumbnail( $post_id ) ) {
			echo get_the_post_thumbnail( $post_id, array( 48, 48 ), array( 'style' => 'border-radius:4px;object-fit:cover;' ) );
		} else {
			$fallback = (string) get_post_meta( $post_id, 'lp_prod_fallback_img', true );
			if ( $fallback ) {
				echo '<img src="' . esc_url( $fallback ) . '" alt="" width="48" height="48" style="border-radius:4px;object-fit:cover;">';
			} else {
				echo '—';
			}
		}
	} elseif ( 'lp_sku' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, 'lp_prod_sku', true ) );
	} elseif ( 'lp_price' === $column ) {
		echo '<strong>' . esc_html( (string) get_post_meta( $post_id, 'lp_prod_price', true ) ) . '</strong>';
	} elseif ( 'lp_stock' === $column ) {
		$label = (string) get_post_meta( $post_id, 'lp_prod_stock_label', true );
		echo esc_html( $label ? $label : 'Disponible' );
	} elseif ( 'lp_pdf' === $column ) {
		$pdf_id = (int) get_post_meta( $post_id, 'lp_prod_pdf', true );
		$pdf_url = $pdf_id ? wp_get_attachment_url( $pdf_id ) : '';
		if ( $pdf_url ) {
			echo '<a href="' . esc_url( $pdf_url ) . '" target="_blank" rel="noopener">📄 PDF</a>';
		} else {
			echo '—';
		}
	}
}
add_action( 'manage_lp_product_posts_custom_column', 'lapiedrera_render_product_admin_column', 10, 2 );
