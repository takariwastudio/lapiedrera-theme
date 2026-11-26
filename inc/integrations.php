<?php
/**
 * Integraciones con Contact Form 7, Flamingo y WP Mail SMTP:
 * - Limpieza de <p> y <br> automáticos en CF7
 * - Selector dinámico de formularios CF7 en bloques ACF (cf7_form_id)
 * - Inyección automática de Categorías de Material reales en el select [select material] de CF7
 * - Acceso de Editores a los registros de Flamingo
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Contact Form 7: Desactiva las etiquetas <p> y <br> automáticas para maquetación exacta a la maqueta.
 */
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/**
 * Rellena automáticamente cualquier campo select de ACF llamado `cf7_form_id` con los formularios
 * publicados de Contact Form 7.
 *
 * @param array<string, mixed> $field Configuración del campo ACF.
 * @return array<string, mixed>
 */
function lapiedrera_populate_cf7_forms_in_acf( array $field ): array {
	$field['choices'] = array(
		'' => __( '— Usar primer formulario disponible automáticamente —', 'lapiedrera' ),
	);

	if ( ! post_type_exists( 'wpcf7_contact_form' ) ) {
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

	foreach ( $forms as $form ) {
		$field['choices'][ (string) $form->ID ] = sprintf( '%s (#%d)', $form->post_title, $form->ID );
	}

	return $field;
}
add_filter( 'acf/load_field/name=cf7_form_id', 'lapiedrera_populate_cf7_forms_in_acf' );

/**
 * Alimenta dinámicamente el desplegable `material` en Contact Form 7 con las Categorías de Material
 * creadas en Productos -> Categorías, manteniendo sincronizado el catálogo con el formulario.
 *
 * @param array<string, mixed> $scanned_tag Etiqueta CF7 escaneada.
 * @return array<string, mixed>
 */
function lapiedrera_dynamic_cf7_material_options( array $scanned_tag ): array {
	if ( empty( $scanned_tag['name'] ) || 'material' !== $scanned_tag['name'] ) {
		return $scanned_tag;
	}

	if ( ! taxonomy_exists( 'lp_product_cat' ) ) {
		return $scanned_tag;
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'lp_product_cat',
			'hide_empty' => false,
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return $scanned_tag;
	}

	$values = array( '' );
	$labels = array( __( 'Material que buscas', 'lapiedrera' ) );

	foreach ( $terms as $term ) {
		$values[] = $term->name;
		$labels[] = $term->name;
	}

	$values[] = __( 'Otro / Varios materiales', 'lapiedrera' );
	$labels[] = __( 'Otro / Varios materiales', 'lapiedrera' );

	$scanned_tag['raw_values'] = $values;
	$scanned_tag['values']     = $values;
	$scanned_tag['labels']     = $labels;

	return $scanned_tag;
}
add_filter( 'wpcf7_form_tag', 'lapiedrera_dynamic_cf7_material_options', 10, 1 );

/**
 * Helper para renderizar un formulario de Contact Form 7 a partir de su ID (o el primero publicado si se omite).
 *
 * @param int|string $form_id ID del formulario CF7.
 * @return string HTML renderizado del formulario.
 */
function lapiedrera_render_cf7_form( $form_id = 0 ): string {
	if ( ! shortcode_exists( 'contact-form-7' ) ) {
		return '';
	}

	$form_id = absint( $form_id );
	if ( ! $form_id && post_type_exists( 'wpcf7_contact_form' ) ) {
		$latest = get_posts(
			array(
				'post_type'      => 'wpcf7_contact_form',
				'posts_per_page' => 1,
				'post_status'    => 'publish',
				'fields'         => 'ids',
			)
		);
		if ( ! empty( $latest[0] ) ) {
			$form_id = (int) $latest[0];
		}
	}

	if ( ! $form_id ) {
		return '';
	}

	return do_shortcode( sprintf( '[contact-form-7 id="%d"]', $form_id ) );
}

/**
 * Flamingo: Permite que Editores también consulten las cotizaciones recibidas en el panel.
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

/**
 * Migra automáticamente en instalaciones existentes el formulario base de Contact Form 7
 * para separar "Teléfono *" y "Correo electrónico *" (conservando el destinatario actual).
 */
function lapiedrera_maybe_upgrade_cf7_split_fields(): void {
	if ( '1' === get_option( 'lapiedrera_cf7_split_v2' ) ) {
		return;
	}

	if ( ! post_type_exists( 'wpcf7_contact_form' ) ) {
		return;
	}

	$forms = get_posts(
		array(
			'post_type'      => 'wpcf7_contact_form',
			'posts_per_page' => 10,
			'post_status'    => 'publish',
		)
	);

	if ( empty( $forms ) ) {
		return;
	}

	$updated_any = false;

	foreach ( $forms as $form ) {
		$current_form = (string) get_post_meta( $form->ID, '_form', true );
		$is_default   = '1' === (string) get_post_meta( $form->ID, '_lapiedrera_default_cf7', true );

		if ( ! $is_default && ! str_contains( $current_form, '[text* contacto' ) ) {
			continue;
		}

		$new_form = implode(
			"\n",
			array(
				'[text* nombre placeholder "Nombre y apellido *"]',
				'[tel* telefono placeholder "Teléfono *"]',
				'[email* correo placeholder "Correo electrónico *"]',
				'[select cliente first_as_label "¿Qué tipo de cliente eres?" "Particular" "Empresa" "Profesional"]',
				'[select material first_as_label "Material que buscas" "Mármol" "Piedras naturales" "Cuarzo" "Porcelanato"]',
				'[textarea proyecto placeholder "Cuéntanos las medidas, cantidad o aplicación de tu proyecto"]',
				'[submit "Solicitar cotización ↗"]',
			)
		);

		update_post_meta( $form->ID, '_form', $new_form );

		$mail = get_post_meta( $form->ID, '_mail', true );
		if ( ! is_array( $mail ) ) {
			$mail = array();
		}

		$mail['body']               = "Nombre: [nombre]\nTeléfono: [telefono]\nCorreo electrónico: [correo]\nTipo de cliente: [cliente]\nMaterial buscado: [material]\n\nDetalle del proyecto:\n[proyecto]";
		$mail['additional_headers'] = 'Reply-To: [correo]';
		update_post_meta( $form->ID, '_mail', $mail );

		update_post_meta(
			$form->ID,
			'_additional_settings',
			"flamingo_email: \"[correo]\"\nflamingo_name: \"[nombre]\"\nflamingo_subject: \"Cotización: [material] — [cliente]\""
		);

		$updated_any = true;
	}

	if ( $updated_any ) {
		update_option( 'lapiedrera_cf7_split_v2', '1' );
	}
}
add_action( 'init', 'lapiedrera_maybe_upgrade_cf7_split_fields', 20 );
