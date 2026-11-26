<?php
/**
 * Importador en 1 Clic de la Maqueta Oficial de La Piedrera:
 * - Sube las imágenes base a la Biblioteca de Medios
 * - Crea Categorías de Material y los 4 Productos de muestra
 * - Crea el Formulario de Cotización en Contact Form 7 conectado a Flamingo
 * - Inicializa los ajustes de Header y Footer y el Menú Principal
 * - Crea y asigna la página de Inicio con los 7 bloques reutilizables Gutenberg + ACF
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Muestra un aviso en el Escritorio para cargar toda la maqueta en 1 clic si aún no se ha ejecutado.
 */
function lapiedrera_demo_import_notice(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_GET['lp_demo_done'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		printf(
			'<div class="notice notice-success is-dismissible"><p><strong>%s</strong> %s <a href="%s" class="button button-primary" style="margin-left:8px;" target="_blank">%s</a></p></div>',
			esc_html__( '¡Maqueta cargada con éxito!', 'lapiedrera' ),
			esc_html__( 'Se crearon los productos, categorías, menú, formulario de Contact Form 7, opciones de Header/Footer y la página de Inicio por bloques.', 'lapiedrera' ),
			esc_url( home_url( '/' ) ),
			esc_html__( 'Ver sitio ahora ↗', 'lapiedrera' )
		);
		return;
	}

	if ( get_option( 'lapiedrera_demo_imported' ) ) {
		return;
	}

	$import_url = wp_nonce_url(
		add_query_arg( 'lapiedrera_run_demo_import', '1', admin_url( 'index.php' ) ),
		'lapiedrera_demo_import'
	);

	printf(
		'<div class="notice notice-info"><p><strong>%s</strong> %s <a href="%s" class="button button-primary" style="margin-left:10px;">%s</a></p></div>',
		esc_html__( 'La Piedrera — Maqueta lista para instalar:', 'lapiedrera' ),
		esc_html__( 'Haz clic para cargar automáticamente la página de Inicio con sus 7 bloques reutilizables, los 4 productos iniciales, el menú y el formulario de Contact Form 7.', 'lapiedrera' ),
		esc_url( $import_url ),
		esc_html__( 'Cargar Maqueta Inicial en 1 Clic', 'lapiedrera' )
	);
}
add_action( 'admin_notices', 'lapiedrera_demo_import_notice' );

/**
 * Importa una imagen desde /assets/images/ a la Biblioteca de Medios de WordPress evitando duplicados.
 *
 * @param string $filename Nombre del archivo dentro de /assets/images/.
 * @param string $title    Título descriptivo en la biblioteca.
 * @return int Attachment ID o 0 si falla.
 */
function lapiedrera_import_theme_asset( string $filename, string $title ): int {
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'posts_per_page' => 1,
			'post_status'    => 'inherit',
			'meta_key'       => '_lapiedrera_asset_file', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $filename, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'fields'         => 'ids',
		)
	);

	if ( ! empty( $existing[0] ) ) {
		return (int) $existing[0];
	}

	$source_path = LAPIEDRERA_DIR . '/assets/images/' . $filename;
	if ( ! file_exists( $source_path ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$contents = file_get_contents( $source_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( false === $contents ) {
		return 0;
	}

	$upload = wp_upload_bits( $filename, null, $contents );
	if ( ! empty( $upload['error'] ) || empty( $upload['file'] ) ) {
		return 0;
	}

	$filetype   = wp_check_filetype( $upload['file'], null );
	$attachment = array(
		'post_mime_type' => $filetype['type'],
		'post_title'     => $title,
		'post_content'   => '',
		'post_status'    => 'inherit',
	);

	$attach_id = wp_insert_attachment( $attachment, $upload['file'] );
	if ( is_wp_error( $attach_id ) || ! $attach_id ) {
		return 0;
	}

	$attach_data = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
	wp_update_attachment_metadata( $attach_id, $attach_data );
	update_post_meta( $attach_id, '_lapiedrera_asset_file', $filename );
	update_post_meta( $attach_id, '_wp_attachment_image_alt', $title );

	return (int) $attach_id;
}

/**
 * Ejecuta la importación completa cuando el administrador pulsa el botón.
 */
function lapiedrera_handle_demo_import(): void {
	if (
		empty( $_GET['lapiedrera_run_demo_import'] ) ||
		empty( $_GET['_wpnonce'] ) ||
		! current_user_can( 'manage_options' )
	) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'lapiedrera_demo_import' ) ) {
		return;
	}

	// 1. Subir imágenes clave de la maqueta a la Biblioteca de Medios
	$hero_img_id  = lapiedrera_import_theme_asset( 'hero-bg.jpg', 'Portada La Piedrera' );
	$logo_dark_id = lapiedrera_import_theme_asset( 'logo-dark.png', 'La Piedrera Logo Oscuro' );
	$logo_lite_id = lapiedrera_import_theme_asset( 'logo-light.png', 'La Piedrera Logo Claro' );

	$work_ids = array_values(
		array_filter(
			array(
				lapiedrera_import_theme_asset( 'work-1.jpg', 'Cubiertas y cocinas' ),
				lapiedrera_import_theme_asset( 'work-2.jpg', 'Terminaciones interiores' ),
				lapiedrera_import_theme_asset( 'work-3.jpg', 'Muros y revestimientos' ),
			)
		)
	);

	$insta_ids = array_values(
		array_filter(
			array(
				lapiedrera_import_theme_asset( 'insta-1.jpg', 'Proyecto de interiorismo 1' ),
				lapiedrera_import_theme_asset( 'insta-2.jpg', 'Proyecto de interiorismo 2' ),
				lapiedrera_import_theme_asset( 'insta-3.jpg', 'Proyecto de interiorismo 3' ),
				lapiedrera_import_theme_asset( 'insta-4.jpg', 'Proyecto de interiorismo 4' ),
			)
		)
	);

	// 2. Crear Categorías de Material con sus colores de etiqueta
	$cat_defs = array(
		'marmol'            => array( 'name' => 'Mármol', 'bg' => '#171717' ),
		'piedras-naturales' => array( 'name' => 'Piedras naturales', 'bg' => '#777777' ),
		'cuarzo'            => array( 'name' => 'Cuarzo', 'bg' => '#d8c2ae' ),
		'porcelanato'       => array( 'name' => 'Porcelanato', 'bg' => '#bd5032' ),
	);

	$term_ids = array();
	foreach ( $cat_defs as $slug => $info ) {
		$term = term_exists( $slug, 'lp_product_cat' );
		if ( ! $term ) {
			$term = wp_insert_term( $info['name'], 'lp_product_cat', array( 'slug' => $slug ) );
		}
		if ( ! is_wp_error( $term ) && ! empty( $term['term_id'] ) ) {
			$tid               = (int) $term['term_id'];
			$term_ids[ $slug ] = $tid;
			if ( function_exists( 'update_field' ) ) {
				update_field( 'field_lp_cat_badge_bg', $info['bg'], 'lp_product_cat_' . $tid );
				update_field( 'field_lp_cat_badge_text', '#ffffff', 'lp_product_cat_' . $tid );
			} else {
				update_term_meta( $tid, 'lp_cat_badge_bg', $info['bg'] );
				update_term_meta( $tid, 'lp_cat_badge_text', '#ffffff' );
			}
		}
	}

	// 3. Crear los 4 Productos de muestra si no existen aún
	$existing_products = get_posts(
		array(
			'post_type'      => 'lp_product',
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'fields'         => 'ids',
		)
	);

	if ( empty( $existing_products ) ) {
		$demo_products = array(
			array(
				'title'  => 'MÁRMOL NATIVO MIEL 46X46 (2.58XCJ) 2DA.(ST)',
				'cat'    => 'marmol',
				'img'    => 'product-marmol.jpg',
				'sku'    => 'CERPIE350004 · ALBER',
				'price'  => '$4.490',
				'format' => 'Formato 46 × 46 cm (2.58 m² por caja)',
				'order'  => 1,
			),
			array(
				'title'  => 'PIEDRA NATURAL ÁRTICA 46X46 (2.58XCJ) 2DA.(ST)',
				'cat'    => 'piedras-naturales',
				'img'    => 'product-piedra-artica.jpg',
				'sku'    => 'CERPIE350004 · ALBER',
				'price'  => '$4.490',
				'format' => 'Formato 46 × 46 cm (2.58 m² por caja)',
				'order'  => 2,
			),
			array(
				'title'  => 'CUARZO AMALFI 46X46 (2.58XCJ) 2DA.(ST)',
				'cat'    => 'cuarzo',
				'img'    => 'product-cuarzo.jpg',
				'sku'    => 'CERPIE350004 · ALBER',
				'price'  => '$4.990',
				'format' => 'Formato 46 × 46 cm (2.58 m² por caja)',
				'order'  => 3,
			),
			array(
				'title'  => 'PORCELANATO GIZA 46X46 (2.58XCJ) 2DA.(ST)',
				'cat'    => 'porcelanato',
				'img'    => 'product-porcelanato.jpg',
				'sku'    => 'CERPIE350004 · ALBER',
				'price'  => '$4.490',
				'format' => 'Formato 46 × 46 cm (2.58 m² por caja)',
				'order'  => 4,
			),
		);

		foreach ( $demo_products as $p ) {
			$pid = wp_insert_post(
				array(
					'post_type'   => 'lp_product',
					'post_title'  => $p['title'],
					'post_status' => 'publish',
					'menu_order'  => $p['order'],
				)
			);

			if ( $pid && ! is_wp_error( $pid ) ) {
				if ( ! empty( $term_ids[ $p['cat'] ] ) ) {
					wp_set_object_terms( $pid, array( $term_ids[ $p['cat'] ] ), 'lp_product_cat' );
				}

				$thumb_id = lapiedrera_import_theme_asset( $p['img'], $p['title'] );
				if ( $thumb_id ) {
					set_post_thumbnail( $pid, $thumb_id );
				}

				update_post_meta( $pid, 'lp_prod_sku', $p['sku'] );
				update_post_meta( $pid, 'lp_prod_price', $p['price'] );
				update_post_meta( $pid, 'lp_prod_unit', '/M2 IVA incluido' );
				update_post_meta( $pid, 'lp_prod_stock_status', 'available' );
				update_post_meta( $pid, 'lp_prod_stock_label', 'Disponible' );
				update_post_meta( $pid, 'lp_prod_featured', '1' );
				update_post_meta( $pid, 'lp_prod_format', $p['format'] );
				update_post_meta( $pid, 'lp_prod_summary', 'Disponibilidad por confirmar en sala de ventas.' );
			}
		}
	}

	// 4. Crear Formulario de Cotización en Contact Form 7 + etiquetas Flamingo
	$cf7_id = 0;
	if ( post_type_exists( 'wpcf7_contact_form' ) ) {
		$existing_cf7 = get_posts(
			array(
				'post_type'      => 'wpcf7_contact_form',
				'posts_per_page' => 1,
				'post_status'    => 'publish',
				'meta_key'       => '_lapiedrera_default_cf7', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'fields'         => 'ids',
			)
		);

		if ( ! empty( $existing_cf7[0] ) ) {
			$cf7_id = (int) $existing_cf7[0];
		} else {
			$form_template = implode(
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

			$cf7_id = wp_insert_post(
				array(
					'post_type'   => 'wpcf7_contact_form',
					'post_title'  => 'Solicitud de Cotización — La Piedrera',
					'post_status' => 'publish',
				)
			);

			if ( $cf7_id && ! is_wp_error( $cf7_id ) ) {
				update_post_meta( $cf7_id, '_form', $form_template );
				update_post_meta(
					$cf7_id,
					'_mail',
					array(
						'active'             => true,
						'subject'            => 'Nueva cotización web: [nombre] ([material])',
						'sender'             => get_bloginfo( 'name' ) . ' <contacto@lapiedrera.cl>',
						'recipient'          => 'contacto@lapiedrera.cl',
						'body'               => "Nombre: [nombre]\nTeléfono: [telefono]\nCorreo electrónico: [correo]\nTipo de cliente: [cliente]\nMaterial buscado: [material]\n\nDetalle del proyecto:\n[proyecto]",
						'additional_headers' => 'Reply-To: [correo]',
						'attachments'        => '',
						'use_html'           => false,
						'exclude_blank'      => false,
					)
				);
				update_post_meta(
					$cf7_id,
					'_additional_settings',
					"flamingo_email: \"[correo]\"\nflamingo_name: \"[nombre]\"\nflamingo_subject: \"Cotización: [material] — [cliente]\""
				);
				update_post_meta( $cf7_id, '_lapiedrera_default_cf7', '1' );
			}
		}
	}

	// 5. Inicializar opciones globales de Header y Footer (ACF Options)
	if ( function_exists( 'update_field' ) ) {
		update_field( 'field_lp_topbar_enable', 1, 'option' );
		update_field( 'field_lp_topbar_text', 'MATERIALES PARA PROYECTOS REALES · ATENCIÓN DIRECTA', 'option' );
		update_field( 'field_lp_topbar_bg', '#c55839', 'option' );
		if ( $logo_dark_id ) {
			update_field( 'field_lp_header_logo', $logo_dark_id, 'option' );
		}
		update_field( 'field_lp_contact_address', 'Arturo Prat 1550, Lampa – Santiago – Chile', 'option' );
		update_field( 'field_lp_contact_email', 'contacto@lapiedrera.cl', 'option' );
		update_field(
			'field_lp_contact_phones',
			array(
				array( 'number' => '+56 9 8862 8746' ),
				array( 'number' => '+56 9 8854 8799' ),
			),
			'option'
		);
		update_field(
			'field_lp_header_cta',
			array(
				'title'  => 'Cotizar ahora',
				'url'    => '#contacto',
				'target' => '',
			),
			'option'
		);
		update_field( 'field_lp_header_sticky', 1, 'option' );

		if ( $logo_lite_id ) {
			update_field( 'field_lp_footer_logo', $logo_lite_id, 'option' );
		}
		update_field( 'field_lp_instagram_url', '#instagram', 'option' );
		update_field( 'field_lp_footer_tagline', 'La piedra que necesitas, sin complicaciones.', 'option' );
		update_field( 'field_lp_footer_copyright', 'Propuesta conceptual · 2026 · Cinco Siete Estudio', 'option' );
	} else {
		update_option( 'options_lp_topbar_enable', 1 );
		update_option( 'options_lp_topbar_text', 'MATERIALES PARA PROYECTOS REALES · ATENCIÓN DIRECTA' );
		update_option( 'options_lp_topbar_bg', '#c55839' );
		update_option( 'options_lp_contact_address', 'Arturo Prat 1550, Lampa – Santiago – Chile' );
		update_option( 'options_lp_contact_email', 'contacto@lapiedrera.cl' );
	}

	// 6. Crear Menú Principal de Navegación si no está asignado
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) ) {
		$menu_name = 'Menú Principal La Piedrera';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		$menu_id   = $menu_obj ? (int) $menu_obj->term_id : (int) wp_create_nav_menu( $menu_name );

		if ( $menu_id > 0 && ! $menu_obj ) {
			$nav_items = array(
				'Productos' => '#productos',
				'Trabajos'  => '#trabajos',
				'Ubicación' => '#ubicacion',
				'Instagram' => '#instagram',
			);
			foreach ( $nav_items as $label => $url ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'  => $label,
						'menu-item-url'    => $url,
						'menu-item-status' => 'publish',
						'menu-item-type'   => 'custom',
					)
				);
			}
		}

		if ( $menu_id > 0 ) {
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	// 7. Construir Página de Inicio con los 7 Bloques Reutilizables Gutenberg + ACF
	$blocks = array(
		array(
			'blockName' => 'acf/lp-hero',
			'attrs'     => array(
				'name'  => 'acf/lp-hero',
				'align' => 'full',
				'mode'  => 'preview',
				'data'  => array(
					'eyebrow'   => 'La piedra que necesitas, sin complicaciones',
					'_eyebrow'  => 'field_hero_eyebrow',
					'title'     => "COTIZA TU\nMATERIAL AQUÍ",
					'_title'    => 'field_hero_title',
					'subtitle'  => 'Rápido, con stock y atención personalizada',
					'_subtitle' => 'field_hero_subtitle',
					'text_url'  => '#contacto',
					'_text_url' => 'field_hero_text_url',
					'bg_image'  => $hero_img_id ? $hero_img_id : '',
					'_bg_image' => 'field_hero_bg_image',
				),
			),
		),
		array(
			'blockName' => 'acf/lp-catalog',
			'attrs'     => array(
				'name'   => 'acf/lp-catalog',
				'align'  => 'full',
				'anchor' => 'productos',
				'mode'   => 'preview',
				'data'   => array(
					'eyebrow'       => 'Catálogo rápido',
					'_eyebrow'      => 'field_cat_eyebrow',
					'title'         => 'Encuentra lo que necesitas.',
					'_title'        => 'field_cat_title',
					'description'   => 'Productos destacados. Revisa sus características y consulta disponibilidad antes de ir a buscar tu material.',
					'_description'  => 'field_cat_desc',
					'show_filters'  => 1,
					'_show_filters' => 'field_cat_show_filters',
					'source_mode'   => 'all',
					'_source_mode'  => 'field_cat_source_mode',
					'posts_limit'   => 8,
					'_posts_limit'  => 'field_cat_posts_limit',
					'btn_label'     => '◎ Ver ficha',
					'_btn_label'    => 'field_cat_btn_label',
				),
			),
		),
		array(
			'blockName' => 'acf/lp-cta-banner',
			'attrs'     => array(
				'name'  => 'acf/lp-cta-banner',
				'align' => 'full',
				'mode'  => 'preview',
				'data'  => array(
					'heading'   => 'Cuéntanos qué necesita tu obra.',
					'_heading'  => 'field_cta_heading',
					'bg_color'  => '#c55839',
					'_bg_color' => 'field_cta_bg_color',
					'button'    => array(
						'title'  => 'Solicitar cotización ↗',
						'url'    => '#contacto',
						'target' => '',
					),
					'_button'   => 'field_cta_button',
				),
			),
		),
		array(
			'blockName' => 'acf/lp-works',
			'attrs'     => array(
				'name'   => 'acf/lp-works',
				'align'  => 'full',
				'anchor' => 'trabajos',
				'mode'   => 'preview',
				'data'   => array(
					'eyebrow'      => 'Aplicaciones reales',
					'_eyebrow'     => 'field_works_eyebrow',
					'title'        => 'Materiales puestos en obra.',
					'_title'       => 'field_works_title',
					'description'  => 'Galería visual referencial de terminaciones, superficies y proyectos.',
					'_description' => 'field_works_desc',
					'gallery'      => $work_ids,
					'_gallery'     => 'field_works_gallery',
					'bg_color'     => '#efe9e1',
					'_bg_color'    => 'field_works_bg_color',
				),
			),
		),
		array(
			'blockName' => 'acf/lp-contact',
			'attrs'     => array(
				'name'   => 'acf/lp-contact',
				'align'  => 'full',
				'anchor' => 'contacto',
				'mode'   => 'preview',
				'data'   => array(
					'eyebrow'         => 'Contacto y cotizaciones',
					'_eyebrow'        => 'field_contact_eyebrow',
					'title'           => "¿Qué material\nnecesitas?",
					'_title'          => 'field_contact_title',
					'description'     => 'Déjanos los datos de tu proyecto y el material que buscas. Te ayudaremos a revisar disponibilidad y opciones.',
					'_description'    => 'field_contact_desc',
					'highlight_text'  => 'Atención cercana, clara y resolutiva.',
					'_highlight_text' => 'field_contact_highlight',
					'footnote'        => 'Tu consulta llega directamente a nuestro equipo y queda registrada para respuesta rápida.',
					'_footnote'       => 'field_contact_footnote',
					'cf7_form_id'     => $cf7_id ? (string) $cf7_id : '',
					'_cf7_form_id'    => 'field_contact_cf7_id',
				),
			),
		),
		array(
			'blockName' => 'acf/lp-visit',
			'attrs'     => array(
				'name'   => 'acf/lp-visit',
				'align'  => 'full',
				'anchor' => 'ubicacion',
				'mode'   => 'preview',
				'data'   => array(
					'eyebrow'        => 'Visítanos',
					'_eyebrow'       => 'field_visit_eyebrow',
					'title'          => "Ven a conocer\nlos materiales.",
					'_title'         => 'field_visit_title',
					'description'    => 'Consulta por muestras, formatos y disponibilidad antes de tu visita.',
					'_description'   => 'field_visit_desc',
					'schedule_note'  => 'Dirección y horarios pendientes de confirmación.',
					'_schedule_note' => 'field_visit_note',
					'maps_button'    => array(
						'title'  => 'Consultar cómo llegar ↗',
						'url'    => 'https://www.google.com/maps/search/?api=1&query=Arturo+Prat+1550+Lampa+Santiago+Chile',
						'target' => '_blank',
					),
					'_maps_button'   => 'field_visit_button',
					'map_embed_url'  => 'https://maps.google.com/maps?q=Lampa%2C%20Santiago%2C%20Chile&t=k&z=16&output=embed',
					'_map_embed_url' => 'field_visit_embed_url',
					'map_caption'    => 'Vista referencial de Lampa · ubicación por confirmar.',
					'_map_caption'   => 'field_visit_map_caption',
				),
			),
		),
		array(
			'blockName' => 'acf/lp-instagram',
			'attrs'     => array(
				'name'   => 'acf/lp-instagram',
				'align'  => 'full',
				'anchor' => 'instagram',
				'mode'   => 'preview',
				'data'   => array(
					'eyebrow'         => 'Comunidad y oficio',
					'_eyebrow'        => 'field_ig_eyebrow',
					'title'           => 'La Piedrera en Instagram.',
					'_title'          => 'field_ig_title',
					'description'     => 'Procesos, nuevos materiales, consejos y proyectos. Imágenes referenciales.',
					'_description'    => 'field_ig_desc',
					'profile_button'  => array(
						'title'  => 'Instagram · enlace por confirmar',
						'url'    => '',
						'target' => '',
					),
					'_profile_button' => 'field_ig_button',
					'photos'          => $insta_ids,
					'_photos'         => 'field_ig_photos',
				),
			),
		),
	);

	$serialized_blocks = '';
	foreach ( $blocks as $b ) {
		$serialized_blocks .= serialize_block(
			array(
				'blockName'    => $b['blockName'],
				'attrs'        => $b['attrs'],
				'innerBlocks'  => array(),
				'innerHTML'     => '',
				'innerContent' => array(),
			)
		) . "\n\n";
	}

	$front_page_id = (int) get_option( 'page_on_front' );
	if ( $front_page_id > 0 && get_post( $front_page_id ) ) {
		wp_update_post(
			array(
				'ID'           => $front_page_id,
				'post_title'   => 'Inicio',
				'post_content' => wp_slash( $serialized_blocks ),
				'post_status'  => 'publish',
			)
		);
	} else {
		$front_page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_title'   => 'Inicio',
				'post_name'    => 'inicio',
				'post_content' => wp_slash( $serialized_blocks ),
				'post_status'  => 'publish',
			)
		);
	}

	if ( $front_page_id && ! is_wp_error( $front_page_id ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $front_page_id );
	}

	update_option( 'blogdescription', 'Materiales para proyectos reales' );
	update_option( 'lapiedrera_demo_imported', '1' );

	wp_safe_redirect( add_query_arg( 'lp_demo_done', '1', admin_url( 'index.php' ) ) );
	exit;
}
add_action( 'admin_init', 'lapiedrera_handle_demo_import' );

/**
 * Añade enlace en Apariencia -> Cargar Maqueta por si desean volver a sincronizar el contenido inicial.
 */
function lapiedrera_register_demo_submenu(): void {
	add_theme_page(
		__( 'Cargar Maqueta Inicial', 'lapiedrera' ),
		__( 'Cargar Maqueta', 'lapiedrera' ),
		'manage_options',
		'lapiedrera-demo',
		'lapiedrera_render_demo_submenu_page'
	);
}
add_action( 'admin_menu', 'lapiedrera_register_demo_submenu' );

/**
 * Renderiza la pantalla Apariencia -> Cargar Maqueta.
 */
function lapiedrera_render_demo_submenu_page(): void {
	$import_url = wp_nonce_url(
		add_query_arg( 'lapiedrera_run_demo_import', '1', admin_url( 'index.php' ) ),
		'lapiedrera_demo_import'
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'La Piedrera — Cargar o Restaurar Maqueta Inicial', 'lapiedrera' ); ?></h1>
		<p><?php esc_html_e( 'Esta herramienta crea (o actualiza) la página de Inicio con los 7 bloques reutilizables, el formulario de Contact Form 7, los 4 productos base, el menú principal y las opciones de Header y Footer.', 'lapiedrera' ); ?></p>
		<p>
			<a href="<?php echo esc_url( $import_url ); ?>" class="button button-primary button-hero">
				<?php esc_html_e( 'Ejecutar carga de maqueta ahora', 'lapiedrera' ); ?>
			</a>
		</p>
	</div>
	<?php
}

