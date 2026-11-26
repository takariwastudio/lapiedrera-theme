<?php
/**
 * Sistema modular de Bloques Reutilizables para Gutenberg + ACF Pro:
 * - Categoría "La Piedrera — Bloques"
 * - Auto-descubrimiento de /blocks/{slug}/block.json
 * - Definición programática de todos los grupos de campos ACF de los 7 bloques reutilizables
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

		if ( str_starts_with( $folder_name, '_' ) ) {
			continue;
		}

		$block_dir = dirname( $json_file );

		if ( file_exists( $block_dir . '/style.css' ) ) {
			wp_register_style(
				'lapiedrera-block-' . $folder_name,
				LAPIEDRERA_URI . '/blocks/' . $folder_name . '/style.css',
				array( 'lapiedrera-base' ),
				LAPIEDRERA_VERSION
			);
		}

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
 * Helper para generar atributos HTML consistentes (id, class) en plantillas render.php de bloques ACF.
 *
 * @param array<string, mixed> $block          Datos del bloque entregados por ACF.
 * @param string               $extra_classes  Clases CSS adicionales del bloque.
 * @param string               $default_anchor ID por defecto si el usuario no especificó otro en Avanzado -> Ancla HTML.
 * @return string Atributos HTML escapados.
 */
function lapiedrera_block_attrs( array $block, string $extra_classes = '', string $default_anchor = '' ): string {
	$classes = array( 'lp-block' );

	if ( '' !== $extra_classes ) {
		$classes[] = $extra_classes;
	}

	if ( ! empty( $block['className'] ) ) {
		$classes[] = (string) $block['className'];
	}

	if ( ! empty( $block['align'] ) ) {
		$classes[] = 'align' . (string) $block['align'];
	}

	$anchor = ! empty( $block['anchor'] ) ? (string) $block['anchor'] : $default_anchor;
	$id_str = '' !== $anchor ? 'id="' . esc_attr( $anchor ) . '" ' : '';

	return $id_str . 'class="' . esc_attr( trim( implode( ' ', array_filter( $classes ) ) ) ) . '"';
}

/**
 * Convierte saltos de línea de un textarea en <br> escapando el texto de forma segura.
 *
 * @param string $text Texto plano con posibles saltos de línea.
 * @return string HTML seguro con <br>.
 */
function lapiedrera_nl2br_title( string $text ): string {
	$lines = preg_split( '/\r\n|\r|\n/', trim( $text ) );
	if ( ! $lines ) {
		return esc_html( $text );
	}
	return implode( '<br/>', array_map( 'esc_html', $lines ) );
}

/**
 * Registra los grupos de campos ACF Pro para los 7 bloques reutilizables de La Piedrera.
 */
function lapiedrera_register_blocks_acf_fields(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	// 1. Bloque Hero Principal
	acf_add_local_field_group(
		array(
			'key'      => 'group_block_lp_hero',
			'title'    => __( 'Bloque: Hero Principal', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'           => 'field_hero_eyebrow',
					'label'         => __( 'Antetítulo (Eyebrow)', 'lapiedrera' ),
					'name'          => 'eyebrow',
					'type'          => 'text',
					'default_value' => 'La piedra que necesitas, sin complicaciones',
				),
				array(
					'key'           => 'field_hero_title',
					'label'         => __( 'Título Principal (H1)', 'lapiedrera' ),
					'name'          => 'title',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => "COTIZA TU\nMATERIAL AQUÍ",
					'instructions'  => __( 'Usa Enter para controlar el salto de línea.', 'lapiedrera' ),
				),
				array(
					'key'           => 'field_hero_subtitle',
					'label'         => __( 'Bajada / Subtítulo', 'lapiedrera' ),
					'name'          => 'subtitle',
					'type'          => 'text',
					'default_value' => 'Rápido, con stock y atención personalizada',
				),
				array(
					'key'           => 'field_hero_text_url',
					'label'         => __( 'Enlace del texto del Hero', 'lapiedrera' ),
					'name'          => 'text_url',
					'type'          => 'text',
					'default_value' => '#contacto',
					'instructions'  => __( 'Por defecto enlaza a #contacto. Déjalo vacío si no deseas que el texto sea clicable.', 'lapiedrera' ),
				),
				array(
					'key'           => 'field_hero_bg_image',
					'label'         => __( 'Imagen de fondo', 'lapiedrera' ),
					'name'          => 'bg_image',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
				),
				array(
					'key'           => 'field_hero_cta',
					'label'         => __( 'Botón de acción opcional', 'lapiedrera' ),
					'name'          => 'cta_link',
					'type'          => 'link',
					'return_format' => 'array',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'block',
						'operator' => '==',
						'value'    => 'acf/lp-hero',
					),
				),
			),
		)
	);

	// 2. Bloque Catálogo Rápido
	acf_add_local_field_group(
		array(
			'key'      => 'group_block_lp_catalog',
			'title'    => __( 'Bloque: Catálogo Rápido de Productos', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'           => 'field_cat_eyebrow',
					'label'         => __( 'Antetítulo (Eyebrow)', 'lapiedrera' ),
					'name'          => 'eyebrow',
					'type'          => 'text',
					'default_value' => 'Catálogo rápido',
				),
				array(
					'key'           => 'field_cat_title',
					'label'         => __( 'Título de la Sección', 'lapiedrera' ),
					'name'          => 'title',
					'type'          => 'text',
					'default_value' => 'Encuentra lo que necesitas.',
				),
				array(
					'key'           => 'field_cat_desc',
					'label'         => __( 'Descripción', 'lapiedrera' ),
					'name'          => 'description',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'Productos destacados. Revisa sus características y consulta disponibilidad antes de ir a buscar tu material.',
				),
				array(
					'key'           => 'field_cat_show_filters',
					'label'         => __( 'Mostrar botones de filtro por categoría', 'lapiedrera' ),
					'name'          => 'show_filters',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
				),
				array(
					'key'           => 'field_cat_source_mode',
					'label'         => __( 'Qué productos mostrar', 'lapiedrera' ),
					'name'          => 'source_mode',
					'type'          => 'select',
					'choices'       => array(
						'featured' => __( 'Productos marcados como Destacados', 'lapiedrera' ),
						'all'      => __( 'Todos los productos publicados', 'lapiedrera' ),
						'manual'   => __( 'Elegir productos manualmente', 'lapiedrera' ),
					),
					'default_value' => 'all',
				),
				array(
					'key'               => 'field_cat_posts_limit',
					'label'             => __( 'Cantidad máxima a mostrar', 'lapiedrera' ),
					'name'              => 'posts_limit',
					'type'              => 'number',
					'default_value'     => 8,
					'min'               => 1,
					'max'               => 48,
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_cat_source_mode',
								'operator' => '!=',
								'value'    => 'manual',
							),
						),
					),
				),
				array(
					'key'               => 'field_cat_selected_products',
					'label'             => __( 'Selección manual de productos', 'lapiedrera' ),
					'name'              => 'selected_products',
					'type'              => 'relationship',
					'post_type'         => array( 'lp_product' ),
					'filters'           => array( 'search', 'taxonomy' ),
					'return_format'     => 'id',
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_cat_source_mode',
								'operator' => '==',
								'value'    => 'manual',
							),
						),
					),
				),
				array(
					'key'           => 'field_cat_btn_label',
					'label'         => __( 'Texto del botón de cada tarjeta', 'lapiedrera' ),
					'name'          => 'btn_label',
					'type'          => 'text',
					'default_value' => '◎ Ver ficha',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'block',
						'operator' => '==',
						'value'    => 'acf/lp-catalog',
					),
				),
			),
		)
	);

	// 3. Bloque Franja CTA
	acf_add_local_field_group(
		array(
			'key'      => 'group_block_lp_cta_banner',
			'title'    => __( 'Bloque: Franja CTA', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'           => 'field_cta_heading',
					'label'         => __( 'Frase principal', 'lapiedrera' ),
					'name'          => 'heading',
					'type'          => 'text',
					'default_value' => 'Cuéntanos qué necesita tu obra.',
				),
				array(
					'key'           => 'field_cta_button',
					'label'         => __( 'Botón de acción', 'lapiedrera' ),
					'name'          => 'button',
					'type'          => 'link',
					'return_format' => 'array',
				),
				array(
					'key'           => 'field_cta_bg_color',
					'label'         => __( 'Color de fondo', 'lapiedrera' ),
					'name'          => 'bg_color',
					'type'          => 'color_picker',
					'default_value' => '#c55839',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'block',
						'operator' => '==',
						'value'    => 'acf/lp-cta-banner',
					),
				),
			),
		)
	);

	// 4. Bloque Trabajos / Aplicaciones Reales
	acf_add_local_field_group(
		array(
			'key'      => 'group_block_lp_works',
			'title'    => __( 'Bloque: Trabajos y Aplicaciones Reales', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'           => 'field_works_eyebrow',
					'label'         => __( 'Antetítulo (Eyebrow)', 'lapiedrera' ),
					'name'          => 'eyebrow',
					'type'          => 'text',
					'default_value' => 'Aplicaciones reales',
				),
				array(
					'key'           => 'field_works_title',
					'label'         => __( 'Título', 'lapiedrera' ),
					'name'          => 'title',
					'type'          => 'text',
					'default_value' => 'Materiales puestos en obra.',
				),
				array(
					'key'           => 'field_works_desc',
					'label'         => __( 'Descripción', 'lapiedrera' ),
					'name'          => 'description',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'Galería visual referencial de terminaciones, superficies y proyectos.',
				),
				array(
					'key'           => 'field_works_gallery',
					'label'         => __( 'Galería de Obras (La primera foto ocupa doble ancho)', 'lapiedrera' ),
					'name'          => 'gallery',
					'type'          => 'gallery',
					'return_format' => 'array',
					'preview_size'  => 'medium',
				),
				array(
					'key'           => 'field_works_bg_color',
					'label'         => __( 'Color de fondo', 'lapiedrera' ),
					'name'          => 'bg_color',
					'type'          => 'color_picker',
					'default_value' => '#efe9e1',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'block',
						'operator' => '==',
						'value'    => 'acf/lp-works',
					),
				),
			),
		)
	);

	// 5. Bloque Contacto y Cotizaciones (CF7)
	acf_add_local_field_group(
		array(
			'key'      => 'group_block_lp_contact',
			'title'    => __( 'Bloque: Contacto y Cotizaciones', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'           => 'field_contact_eyebrow',
					'label'         => __( 'Antetítulo (Eyebrow)', 'lapiedrera' ),
					'name'          => 'eyebrow',
					'type'          => 'text',
					'default_value' => 'Contacto y cotizaciones',
				),
				array(
					'key'           => 'field_contact_title',
					'label'         => __( 'Título', 'lapiedrera' ),
					'name'          => 'title',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => "¿Qué material\nnecesitas?",
				),
				array(
					'key'           => 'field_contact_desc',
					'label'         => __( 'Descripción', 'lapiedrera' ),
					'name'          => 'description',
					'type'          => 'textarea',
					'rows'          => 3,
					'default_value' => 'Déjanos los datos de tu proyecto y el material que buscas. Te ayudaremos a revisar disponibilidad y opciones.',
				),
				array(
					'key'           => 'field_contact_highlight',
					'label'         => __( 'Frase destacada en negrita', 'lapiedrera' ),
					'name'          => 'highlight_text',
					'type'          => 'text',
					'default_value' => 'Atención cercana, clara y resolutiva.',
				),
				array(
					'key'           => 'field_contact_footnote',
					'label'         => __( 'Nota secundaria inferior', 'lapiedrera' ),
					'name'          => 'footnote',
					'type'          => 'text',
					'default_value' => 'Tu consulta llega directamente a nuestro equipo y queda registrada para respuesta rápida.',
				),
				array(
					'key'         => 'field_contact_cf7_id',
					'label'       => __( 'Formulario de Contact Form 7', 'lapiedrera' ),
					'name'        => 'cf7_form_id',
					'type'        => 'select',
					'choices'     => array(),
					'allow_null'  => 1,
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'block',
						'operator' => '==',
						'value'    => 'acf/lp-contact',
					),
				),
			),
		)
	);

	// 6. Bloque Visítanos y Mapa
	acf_add_local_field_group(
		array(
			'key'      => 'group_block_lp_visit',
			'title'    => __( 'Bloque: Visítanos / Ubicación', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'           => 'field_visit_eyebrow',
					'label'         => __( 'Antetítulo (Eyebrow)', 'lapiedrera' ),
					'name'          => 'eyebrow',
					'type'          => 'text',
					'default_value' => 'Visítanos',
				),
				array(
					'key'           => 'field_visit_title',
					'label'         => __( 'Título', 'lapiedrera' ),
					'name'          => 'title',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => "Ven a conocer\nlos materiales.",
				),
				array(
					'key'           => 'field_visit_desc',
					'label'         => __( 'Descripción principal', 'lapiedrera' ),
					'name'          => 'description',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'Consulta por muestras, formatos y disponibilidad antes de tu visita.',
				),
				array(
					'key'           => 'field_visit_note',
					'label'         => __( 'Dirección y horarios', 'lapiedrera' ),
					'name'          => 'schedule_note',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'Arturo Prat 1550, Lampa – Santiago – Chile.',
				),
				array(
					'key'           => 'field_visit_button',
					'label'         => __( 'Botón Cómo llegar (Google Maps / Waze)', 'lapiedrera' ),
					'name'          => 'maps_button',
					'type'          => 'link',
					'return_format' => 'array',
				),
				array(
					'key'           => 'field_visit_embed_url',
					'label'         => __( 'URL de Google Maps Embed (iframe src)', 'lapiedrera' ),
					'name'          => 'map_embed_url',
					'type'          => 'url',
					'default_value' => 'https://maps.google.com/maps?q=Arturo+Prat+1550%2C+Lampa%2C+Santiago%2C+Chile&t=k&z=16&output=embed',
				),
				array(
					'key'           => 'field_visit_map_caption',
					'label'         => __( 'Pie de foto bajo el mapa', 'lapiedrera' ),
					'name'          => 'map_caption',
					'type'          => 'text',
					'default_value' => 'Vista satelital de Lampa · Arturo Prat 1550.',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'block',
						'operator' => '==',
						'value'    => 'acf/lp-visit',
					),
				),
			),
		)
	);

	// 7. Bloque Comunidad / Instagram
	acf_add_local_field_group(
		array(
			'key'      => 'group_block_lp_instagram',
			'title'    => __( 'Bloque: Comunidad / Instagram', 'lapiedrera' ),
			'fields'   => array(
				array(
					'key'           => 'field_ig_eyebrow',
					'label'         => __( 'Antetítulo (Eyebrow)', 'lapiedrera' ),
					'name'          => 'eyebrow',
					'type'          => 'text',
					'default_value' => 'Comunidad y oficio',
				),
				array(
					'key'           => 'field_ig_title',
					'label'         => __( 'Título', 'lapiedrera' ),
					'name'          => 'title',
					'type'          => 'text',
					'default_value' => 'La Piedrera en Instagram.',
				),
				array(
					'key'           => 'field_ig_desc',
					'label'         => __( 'Descripción', 'lapiedrera' ),
					'name'          => 'description',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'Procesos, nuevos materiales, consejos y proyectos.',
				),
				array(
					'key'           => 'field_ig_button',
					'label'         => __( 'Botón hacia perfil de Instagram', 'lapiedrera' ),
					'name'          => 'profile_button',
					'type'          => 'link',
					'return_format' => 'array',
				),
				array(
					'key'           => 'field_ig_photos',
					'label'         => __( 'Grilla de Fotos (4 recomendadas)', 'lapiedrera' ),
					'name'          => 'photos',
					'type'          => 'gallery',
					'return_format' => 'array',
					'preview_size'  => 'medium',
				),
				array(
					'key'          => 'field_ig_shortcode',
					'label'        => __( 'Shortcode de Feed en vivo (Opcional)', 'lapiedrera' ),
					'name'         => 'feed_shortcode',
					'type'         => 'text',
					'instructions' => __( 'Si en el futuro instalas un plugin de feed automático de Instagram, pega aquí su shortcode para reemplazar la grilla manual.', 'lapiedrera' ),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'block',
						'operator' => '==',
						'value'    => 'acf/lp-instagram',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'lapiedrera_register_blocks_acf_fields' );
