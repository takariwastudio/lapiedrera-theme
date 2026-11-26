<?php
/**
 * Configuración de Advanced Custom Fields PRO (ACF Pro):
 * - Sincronización automática vía acf-json/
 * - Páginas de Opciones del Tema (Header, Footer, Contacto/Redes)
 * - Campos globales base autogestionables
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
 * Registra páginas de opciones globales del tema en ACF Pro.
 */
function lapiedrera_register_acf_options_pages(): void {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => __( 'Ajustes de La Piedrera', 'lapiedrera' ),
			'menu_title' => __( 'La Piedrera', 'lapiedrera' ),
			'menu_slug'  => 'lapiedrera-settings',
			'capability' => 'edit_theme_options',
			'icon_url'   => 'dashicons-admin-customizer',
			'position'   => 59,
			'redirect'   => true,
		)
	);

	acf_add_options_sub_page(
		array(
			'page_title'  => __( 'Ajustes de Cabecera (Header)', 'lapiedrera' ),
			'menu_title'  => __( 'Cabecera', 'lapiedrera' ),
			'parent_slug' => 'lapiedrera-settings',
			'menu_slug'   => 'lapiedrera-header-settings',
		)
	);

	acf_add_options_sub_page(
		array(
			'page_title'  => __( 'Ajustes de Pie de Página (Footer)', 'lapiedrera' ),
			'menu_title'  => __( 'Pie de Página', 'lapiedrera' ),
			'parent_slug' => 'lapiedrera-settings',
			'menu_slug'   => 'lapiedrera-footer-settings',
		)
	);

	acf_add_options_sub_page(
		array(
			'page_title'  => __( 'Contacto y Redes Sociales', 'lapiedrera' ),
			'menu_title'  => __( 'Contacto y Redes', 'lapiedrera' ),
			'parent_slug' => 'lapiedrera-settings',
			'menu_slug'   => 'lapiedrera-contact-settings',
		)
	);
}
add_action( 'acf/init', 'lapiedrera_register_acf_options_pages' );

/**
 * Registra campos globales iniciales para que Header, Footer y Contacto sean autogestionables desde el primer día.
 */
function lapiedrera_register_global_acf_fields(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	// Cabecera.
	acf_add_local_field_group(
		array(
			'key'      => 'group_lapiedrera_header',
			'title'    => __( 'Configuración de Cabecera', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'           => 'field_lp_header_cta',
					'label'         => __( 'Botón de Acción (CTA)', 'lapiedrera' ),
					'name'          => 'lp_header_cta',
					'type'          => 'link',
					'return_format' => 'array',
					'instructions'  => __( 'Opcional. Muestra un botón destacado a la derecha del menú principal.', 'lapiedrera' ),
				),
				array(
					'key'           => 'field_lp_header_sticky',
					'label'         => __( 'Cabecera fija al hacer scroll', 'lapiedrera' ),
					'name'          => 'lp_header_sticky',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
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

	// Pie de página.
	acf_add_local_field_group(
		array(
			'key'      => 'group_lapiedrera_footer',
			'title'    => __( 'Configuración de Pie de Página', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'   => 'field_lp_footer_description',
					'label' => __( 'Descripción breve bajo el logo', 'lapiedrera' ),
					'name'  => 'lp_footer_description',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'         => 'field_lp_footer_copyright',
					'label'       => __( 'Texto de Copyright', 'lapiedrera' ),
					'name'        => 'lp_footer_copyright',
					'type'        => 'text',
					'placeholder' => 'Todos los derechos reservados.',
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

	// Contacto y Redes Sociales.
	acf_add_local_field_group(
		array(
			'key'      => 'group_lapiedrera_contact',
			'title'    => __( 'Datos Globales de Contacto y Redes', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'   => 'field_lp_contact_phone',
					'label' => __( 'Teléfono', 'lapiedrera' ),
					'name'  => 'lp_contact_phone',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_lp_contact_whatsapp',
					'label' => __( 'Enlace o número de WhatsApp', 'lapiedrera' ),
					'name'  => 'lp_contact_whatsapp',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_lp_contact_email',
					'label' => __( 'Correo electrónico visible', 'lapiedrera' ),
					'name'  => 'lp_contact_email',
					'type'  => 'email',
				),
				array(
					'key'   => 'field_lp_contact_address',
					'label' => __( 'Dirección física', 'lapiedrera' ),
					'name'  => 'lp_contact_address',
					'type'  => 'textarea',
					'rows'  => 2,
				),
				array(
					'key'          => 'field_lp_social_links',
					'label'        => __( 'Redes Sociales', 'lapiedrera' ),
					'name'         => 'lp_social_links',
					'type'         => 'repeater',
					'button_label' => __( 'Añadir red social', 'lapiedrera' ),
					'layout'       => 'table',
					'sub_fields'   => array(
						array(
							'key'     => 'field_lp_social_network',
							'label'   => __( 'Red', 'lapiedrera' ),
							'name'    => 'network',
							'type'    => 'select',
							'choices' => array(
								'instagram' => 'Instagram',
								'facebook'  => 'Facebook',
								'linkedin'  => 'LinkedIn',
								'youtube'   => 'YouTube',
								'tiktok'    => 'TikTok',
								'x'         => 'X / Twitter',
							),
						),
						array(
							'key'   => 'field_lp_social_url',
							'label' => __( 'URL', 'lapiedrera' ),
							'name'  => 'url',
							'type'  => 'url',
						),
					),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'lapiedrera-contact-settings',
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
