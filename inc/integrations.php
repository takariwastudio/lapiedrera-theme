<?php
/**
 * Integraciones con Contact Form 7, Flamingo y WP Mail SMTP.
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Contact Form 7: Desactiva las etiquetas <p> y <br> automáticas para maquetación limpia en bloques.
 */
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/**
 * Rellena automáticamente cualquier campo select de ACF llamado `cf7_form_id` con los formularios
 * publicados de Contact Form 7, facilitando su selección dentro de bloques Gutenberg reutilizables.
 *
 * @param array<string, mixed> $field Configuración del campo ACF.
 * @return array<string, mixed>
 */
function lapiedrera_populate_cf7_forms_in_acf( array $field ): array {
	$field['choices'] = array();

	if ( ! post_type_exists( 'wpcf7_contact_form' ) ) {
		$field['choices'][''] = __( 'Activa Contact Form 7 para elegir un formulario', 'lapiedrera' );
		return $field;
	}

	$forms = get_posts(
		array(
			'post_type'      => 'wpcf7_contact_form',
			'posts_per_page' => 100,
			'post_status'    => 'publish',
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);

	if ( empty( $forms ) ) {
		$field['choices'][''] = __( 'No hay formularios creados aún en Contact Form 7', 'lapiedrera' );
		return $field;
	}

	foreach ( $forms as $form ) {
		$field['choices'][ (string) $form->ID ] = sprintf( '%s (#%d)', $form->post_title, $form->ID );
	}

	return $field;
}
add_filter( 'acf/load_field/name=cf7_form_id', 'lapiedrera_populate_cf7_forms_in_acf' );

/**
 * Helper para renderizar un formulario de Contact Form 7 a partir de su ID en cualquier bloque ACF.
 *
 * @param int|string $form_id ID del formulario CF7.
 * @return string HTML renderizado del formulario.
 */
function lapiedrera_render_cf7_form( $form_id ): string {
	$form_id = absint( $form_id );
	if ( ! $form_id || ! shortcode_exists( 'contact-form-7' ) ) {
		return '';
	}

	return do_shortcode( sprintf( '[contact-form-7 id="%d"]', $form_id ) );
}

/**
 * Flamingo: Asegura que los permisos de visualización de mensajes estén disponibles para Editores
 * además de Administradores (útil en sitios autogestionables por el cliente).
 *
 * @param array<string, string> $caps Mapa de capacidades de Flamingo.
 * @return array<string, string>
 */
function lapiedrera_flamingo_editor_caps( array $caps ): array {
	foreach ( $caps as $key => $cap ) {
		if ( str_starts_with( $key, 'flamingo_' ) ) {
			$caps[ $key ] = 'edit_pages';
		}
	}
	return $caps;
}
add_filter( 'flamingo_map_meta_cap', 'lapiedrera_flamingo_editor_caps' );
