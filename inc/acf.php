<?php
/**
 * Configuración de Advanced Custom Fields PRO (ACF Pro):
 * - Sincronización automática vía acf-json/
 * - Apartado exclusivo "Header y Footer" autogestionable (Cabecera, Pie de Página y Contacto)
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ruta de guardado automático de grupos de campos ACF en JSON dentro del repositorio.
 *
 * @return string
 */
function lapiedrera_acf_json_save_point(): string {
	return LAPIEDRERA_DIR . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'lapiedrera_acf_json_save_point' );

/**
 * Ruta de carga automática de archivos JSON de ACF versionados en el tema.
 *
 * @param array<int, string> $paths Rutas existentes.
 * @return array<int, string>
 */
function lapiedrera_acf_json_load_point( array $paths ): array {
	unset( $paths[0] );
	$paths[] = LAPIEDRERA_DIR . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/load_json', 'lapiedrera_acf_json_load_point' );

/**
 * Registra el apartado "Header y Footer" en el menú lateral de WordPress.
 */
function lapiedrera_register_acf_options_pages(): void {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => __( 'Header, Footer y Datos Globales — La Piedrera', 'lapiedrera' ),
			'menu_title' => __( 'Header y Footer', 'lapiedrera' ),
			'menu_slug'  => 'lapiedrera-settings',
			'capability' => 'edit_theme_options',
			'icon_url'   => 'dashicons-layout',
			'position'   => 26,
			'redirect'   => true,
		)
	);

	acf_add_options_sub_page(
		array(
			'page_title'  => __( 'Cabecera y Barra Superior (Header)', 'lapiedrera' ),
			'menu_title'  => __( 'Cabecera (Header)', 'lapiedrera' ),
			'parent_slug' => 'lapiedrera-settings',
			'menu_slug'   => 'lapiedrera-header-settings',
			'update_button' => __( 'Guardar Cabecera', 'lapiedrera' ),
		)
	);

	acf_add_options_sub_page(
		array(
			'page_title'  => __( 'Pie de Página y Redes (Footer)', 'lapiedrera' ),
			'menu_title'  => __( 'Pie de Página (Footer)', 'lapiedrera' ),
			'parent_slug' => 'lapiedrera-settings',
			'menu_slug'   => 'lapiedrera-footer-settings',
			'update_button' => __( 'Guardar Footer', 'lapiedrera' ),
		)
	);
}
add_action( 'acf/init', 'lapiedrera_register_acf_options_pages' );

/**
 * Registra todos los campos ACF para autogestionar Header y Footer fieles a la maqueta.
 */
function lapiedrera_register_global_acf_fields(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	// 1. Cabecera (Header) + Datos de Contacto Superiores
	acf_add_local_field_group(
		array(
			'key'      => 'group_lapiedrera_header',
			'title'    => __( 'Cabecera (Topbar, Logo, Contacto y Navegación)', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'           => 'field_lp_topbar_enable',
					'label'         => __( 'Mostrar cintillo superior (Topbar)', 'lapiedrera' ),
					'name'          => 'lp_topbar_enable',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
					'wrapper'       => array( 'width' => '30' ),
				),
				array(
					'key'           => 'field_lp_topbar_text',
					'label'         => __( 'Texto del cintillo superior', 'lapiedrera' ),
					'name'          => 'lp_topbar_text',
					'type'          => 'text',
					'default_value' => 'MATERIALES PARA PROYECTOS REALES · ATENCIÓN DIRECTA',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_lp_topbar_bg',
					'label'         => __( 'Color del cintillo', 'lapiedrera' ),
					'name'          => 'lp_topbar_bg',
					'type'          => 'color_picker',
					'default_value' => '#c55839',
					'wrapper'       => array( 'width' => '20' ),
				),
				array(
					'key'           => 'field_lp_header_logo',
					'label'         => __( 'Logo Cabecera (Fondo claro)', 'lapiedrera' ),
					'name'          => 'lp_header_logo',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'instructions'  => __( 'Si se deja vacío, utiliza el logo oficial oscuro incluido en el tema.', 'lapiedrera' ),
					'wrapper'       => array( 'width' => '40' ),
				),
				array(
					'key'           => 'field_lp_contact_address',
					'label'         => __( 'Dirección visible en cabecera', 'lapiedrera' ),
					'name'          => 'lp_contact_address',
					'type'          => 'text',
					'default_value' => 'Arturo Prat 1550, Lampa – Santiago – Chile',
					'wrapper'       => array( 'width' => '60' ),
				),
				array(
					'key'           => 'field_lp_contact_email',
					'label'         => __( 'Correo electrónico', 'lapiedrera' ),
					'name'          => 'lp_contact_email',
					'type'          => 'email',
					'default_value' => 'contacto@lapiedrera.cl',
					'wrapper'       => array( 'width' => '40' ),
				),
				array(
					'key'          => 'field_lp_contact_phones',
					'label'        => __( 'Teléfonos de atención', 'lapiedrera' ),
					'name'         => 'lp_contact_phones',
					'type'         => 'repeater',
					'button_label' => __( 'Añadir teléfono', 'lapiedrera' ),
					'layout'       => 'table',
					'wrapper'      => array( 'width' => '60' ),
					'sub_fields'   => array(
						array(
							'key'         => 'field_lp_phone_item',
							'label'       => __( 'Número', 'lapiedrera' ),
							'name'        => 'number',
							'type'        => 'text',
							'placeholder' => '+56 9 8862 8746',
						),
					),
				),
				array(
					'key'           => 'field_lp_header_cta',
					'label'         => __( 'Botón destacado del menú (CTA)', 'lapiedrera' ),
					'name'          => 'lp_header_cta',
					'type'          => 'link',
					'return_format' => 'array',
					'instructions'  => __( 'Ej: "Cotizar ahora" apuntando a #contacto.', 'lapiedrera' ),
					'wrapper'       => array( 'width' => '60' ),
				),
				array(
					'key'           => 'field_lp_header_sticky',
					'label'         => __( 'Mantener barra de menú fija al hacer scroll', 'lapiedrera' ),
					'name'          => 'lp_header_sticky',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
					'wrapper'       => array( 'width' => '40' ),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'lapiedrera-header-settings',
					),
				),
			),
		)
	);

	// 2. Pie de página (Footer) y Redes Sociales
	acf_add_local_field_group(
		array(
			'key'      => 'group_lapiedrera_footer',
			'title'    => __( 'Pie de Página (Logo claro, Redes y Textos legales)', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'           => 'field_lp_footer_logo',
					'label'         => __( 'Logo Pie de Página (Versión blanca sobre fondo oscuro)', 'lapiedrera' ),
					'name'          => 'lp_footer_logo',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'instructions'  => __( 'Si se deja vacío, utiliza el logo oficial blanco incluido en el tema.', 'lapiedrera' ),
					'wrapper'       => array( 'width' => '40' ),
				),
				array(
					'key'           => 'field_lp_instagram_url',
					'label'         => __( 'Enlace rápido a Instagram (por defecto)', 'lapiedrera' ),
					'name'          => 'lp_instagram_url',
					'type'          => 'text',
					'default_value' => '#instagram',
					'wrapper'       => array( 'width' => '60' ),
				),
				array(
					'key'           => 'field_lp_footer_tagline',
					'label'         => __( 'Frase superior derecha', 'lapiedrera' ),
					'name'          => 'lp_footer_tagline',
					'type'          => 'text',
					'default_value' => 'La piedra que necesitas, sin complicaciones.',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_lp_footer_copyright',
					'label'         => __( 'Línea inferior (Copyright / Créditos)', 'lapiedrera' ),
					'name'          => 'lp_footer_copyright',
					'type'          => 'text',
					'default_value' => '2026 · La Piedrera · Todos los derechos reservados',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_lp_social_links',
					'label'        => __( 'Iconos de Redes Sociales personalizados (opcional)', 'lapiedrera' ),
					'name'         => 'lp_social_links',
					'type'         => 'repeater',
					'button_label' => __( 'Añadir icono social', 'lapiedrera' ),
					'instructions' => __( 'Si agregas filas aquí, reemplazarán el icono de Instagram por defecto.', 'lapiedrera' ),
					'layout'       => 'table',
					'sub_fields'   => array(
						array(
							'key'   => 'field_lp_social_label',
							'label' => __( 'Nombre de la red', 'lapiedrera' ),
							'name'  => 'label',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_lp_social_url',
							'label' => __( 'Enlace (URL)', 'lapiedrera' ),
							'name'  => 'url',
							'type'  => 'text',
						),
						array(
							'key'           => 'field_lp_social_icon',
							'label'         => __( 'Icono PNG/SVG (30x30)', 'lapiedrera' ),
							'name'          => 'icon',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'thumbnail',
						),
					),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'lapiedrera-footer-settings',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'lapiedrera_register_global_acf_fields' );

/**
 * Helper seguro para obtener valores de opciones o campos incluso si ACF Pro aún no se ha activado.
 *
 * @param string     $selector Nombre del campo.
 * @param int|string $post_id  ID del post u 'option'.
 * @param mixed      $fallback Valor por defecto.
 * @return mixed
 */
function lapiedrera_get_field( string $selector, $post_id = false, $fallback = null ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $fallback;
	}
	$value = get_field( $selector, $post_id );
	return ( null !== $value && false !== $value && '' !== $value ) ? $value : $fallback;
}
