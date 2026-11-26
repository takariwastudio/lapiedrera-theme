<?php
/**
 * Renderizado del Bloque: Catálogo Rápido de Materiales.
 *
 * @var array $block     Configuración del bloque.
 * @var bool  $is_preview True dentro del editor Gutenberg.
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow      = (string) lapiedrera_get_field( 'eyebrow', false, 'Catálogo rápido' );
$title        = (string) lapiedrera_get_field( 'title', false, 'Encuentra lo que necesitas.' );
$description  = (string) lapiedrera_get_field( 'description', false, 'Productos destacados. Revisa sus características y consulta disponibilidad antes de ir a buscar tu material.' );
$show_filters = (bool) lapiedrera_get_field( 'show_filters', false, true );
$source_mode  = (string) lapiedrera_get_field( 'source_mode', false, 'all' );
$posts_limit  = (int) lapiedrera_get_field( 'posts_limit', false, 8 );
$btn_label    = (string) lapiedrera_get_field( 'btn_label', false, '◎ Ver ficha' );

$query_args = array(
	'post_type'      => 'lp_product',
	'post_status'    => 'publish',
	'posts_per_page' => $posts_limit > 0 ? $posts_limit : 8,
	'orderby'        => array(
		'menu_order' => 'ASC',
		'date'       => 'ASC',
	),
);

if ( 'manual' === $source_mode ) {
	$selected_ids = lapiedrera_get_field( 'selected_products', false, array() );
	if ( ! empty( $selected_ids ) && is_array( $selected_ids ) ) {
		$query_args['post__in']       = array_map( 'absint', $selected_ids );
		$query_args['orderby']        = 'post__in';
		$query_args['posts_per_page'] = count( $query_args['post__in'] );
	}
} elseif ( 'featured' === $source_mode ) {
	$query_args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		array(
			'key'   => 'lp_prod_featured',
			'value' => '1',
		),
	);
}

$products   = get_posts( $query_args );
$categories = array();
$items      = array();

$default_badge_colors = array(
	'marmol'            => '#171717',
	'piedras-naturales' => '#777777',
	'cuarzo'            => '#d8c2ae',
	'porcelanato'       => '#bd5032',
);

foreach ( $products as $prod ) {
	$terms     = get_the_terms( $prod->ID, 'lp_product_cat' );
	$cat_slugs = array();
	$main_cat  = null;

	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$cat_slugs[]               = $term->slug;
			$categories[ $term->slug ] = $term->name;
			if ( null === $main_cat ) {
				$main_cat = $term;
			}
		}
	}

	$badge_bg   = '#171717';
	$badge_text = '#ffffff';
	$cat_name   = '';

	if ( $main_cat ) {
		$cat_name  = $main_cat->name;
		$saved_bg  = lapiedrera_get_field( 'lp_cat_badge_bg', 'lp_product_cat_' . $main_cat->term_id, '' );
		$saved_txt = lapiedrera_get_field( 'lp_cat_badge_text', 'lp_product_cat_' . $main_cat->term_id, '' );
		if ( $saved_bg ) {
			$badge_bg = (string) $saved_bg;
		} elseif ( isset( $default_badge_colors[ $main_cat->slug ] ) ) {
			$badge_bg = $default_badge_colors[ $main_cat->slug ];
		}
		if ( $saved_txt ) {
			$badge_text = (string) $saved_txt;
		}
	}

	$photo_url = get_the_post_thumbnail_url( $prod->ID, 'medium_large' );
	if ( ! $photo_url ) {
		$photo_url = (string) get_post_meta( $prod->ID, 'lp_prod_fallback_img', true );
	}
	if ( ! $photo_url ) {
		$photo_url = LAPIEDRERA_URI . '/assets/images/product-marmol.jpg';
	}

	$sku          = (string) get_post_meta( $prod->ID, 'lp_prod_sku', true );
	$price        = (string) get_post_meta( $prod->ID, 'lp_prod_price', true );
	$unit         = (string) get_post_meta( $prod->ID, 'lp_prod_unit', true );
	$stock_status = (string) get_post_meta( $prod->ID, 'lp_prod_stock_status', true );
	$stock_label  = (string) get_post_meta( $prod->ID, 'lp_prod_stock_label', true );
	$format       = (string) get_post_meta( $prod->ID, 'lp_prod_format', true );
	$summary      = (string) get_post_meta( $prod->ID, 'lp_prod_summary', true );

	$pdf_field = lapiedrera_get_field( 'lp_prod_pdf', $prod->ID, null );
	$pdf_url   = '';
	if ( is_array( $pdf_field ) && ! empty( $pdf_field['url'] ) ) {
		$pdf_url = (string) $pdf_field['url'];
	} elseif ( is_numeric( $pdf_field ) && (int) $pdf_field > 0 ) {
		$resolved = wp_get_attachment_url( (int) $pdf_field );
		$pdf_url  = $resolved ? (string) $resolved : '';
	} elseif ( is_string( $pdf_field ) && '' !== $pdf_field ) {
		$pdf_url = $pdf_field;
	} else {
		$raw_pdf_id = (int) get_post_meta( $prod->ID, 'lp_prod_pdf', true );
		if ( $raw_pdf_id > 0 ) {
			$resolved = wp_get_attachment_url( $raw_pdf_id );
			$pdf_url  = $resolved ? (string) $resolved : '';
		}
	}

	$items[] = array(
		'title'        => get_the_title( $prod->ID ),
		'photo_url'    => $photo_url,
		'cat_slugs'    => implode( '|', $cat_slugs ),
		'cat_name'     => $cat_name,
		'badge_bg'     => $badge_bg,
		'badge_text'   => $badge_text,
		'sku'          => $sku,
		'price'        => $price,
		'unit'         => $unit ? $unit : '/M2 IVA incluido',
		'stock_status' => $stock_status ? $stock_status : 'available',
		'stock_label'  => $stock_label ? $stock_label : 'Disponible',
		'format'       => $format,
		'summary'      => $summary,
		'pdf_url'      => $pdf_url,
	);
}
?>
<section <?php echo lapiedrera_block_attrs( $block, 'lp-section lp-catalog-section', 'productos' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-lp-catalog>
	<div class="lp-wrap">
		<?php if ( $eyebrow ) : ?>
			<div class="lp-eyebrow"><?php echo esc_html( $eyebrow ); ?></div>
		<?php endif; ?>

		<div class="lp-sectionhead">
			<div>
				<?php if ( $title ) : ?>
					<h2><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( $description ) : ?>
					<p class="lp-muted"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $show_filters && ! empty( $categories ) ) : ?>
			<div class="lp-filters" role="tablist" aria-label="<?php esc_attr_e( 'Filtrar por material', 'lapiedrera' ); ?>">
				<button type="button" class="active" data-lp-filter="all"><?php esc_html_e( 'Todos', 'lapiedrera' ); ?></button>
				<?php foreach ( $categories as $slug => $name ) : ?>
					<button type="button" data-lp-filter="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $name ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( ! empty( $items ) ) : ?>
		<div class="lp-catalog">
			<?php foreach ( $items as $item ) : ?>
				<article class="lp-card" data-lp-cat="<?php echo esc_attr( $item['cat_slugs'] ); ?>">
					<div class="lp-card__photo" style="background-image: url('<?php echo esc_url( $item['photo_url'] ); ?>');">
						<?php if ( $item['cat_name'] ) : ?>
							<span style="background-color: <?php echo esc_attr( $item['badge_bg'] ); ?>; color: <?php echo esc_attr( $item['badge_text'] ); ?>;">
								<?php echo esc_html( $item['cat_name'] ); ?>
							</span>
						<?php endif; ?>
					</div>

					<div class="lp-card__details">
						<?php if ( $item['sku'] ) : ?>
							<small>◇ <?php echo esc_html( $item['sku'] ); ?></small>
						<?php endif; ?>

						<h3><?php echo esc_html( $item['title'] ); ?></h3>

						<?php if ( $item['price'] ) : ?>
							<div class="lp-card__price">
								<strong><?php echo esc_html( $item['price'] ); ?></strong>
								<small><?php echo esc_html( $item['unit'] ); ?></small>
							</div>
						<?php endif; ?>

						<p class="lp-stock lp-stock--<?php echo esc_attr( $item['stock_status'] ); ?>">
							● <?php echo esc_html( $item['stock_label'] ); ?>
						</p>

						<div class="lp-card__actions">
							<button
								type="button"
								class="lp-card__btn-light"
								data-lp-detail-btn
								data-title="<?php echo esc_attr( $item['title'] ); ?>"
								data-sku="<?php echo esc_attr( $item['sku'] ); ?>"
								data-price="<?php echo esc_attr( $item['price'] ); ?>"
								data-unit="<?php echo esc_attr( $item['unit'] ); ?>"
								data-format="<?php echo esc_attr( $item['format'] ); ?>"
								data-summary="<?php echo esc_attr( $item['summary'] ); ?>"
								data-cat-name="<?php echo esc_attr( $item['cat_name'] ); ?>"
								data-pdf="<?php echo esc_url( $item['pdf_url'] ); ?>"
							>
								<?php echo esc_html( $btn_label ); ?>
							</button>
							<?php if ( ! empty( $item['pdf_url'] ) ) : ?>
								<a
									href="<?php echo esc_url( $item['pdf_url'] ); ?>"
									class="lp-card__btn-pdf"
									target="_blank"
									rel="noopener noreferrer"
									title="<?php esc_attr_e( 'Descargar Ficha Técnica en PDF', 'lapiedrera' ); ?>"
								>
									<?php esc_html_e( 'PDF ↗', 'lapiedrera' ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	<?php elseif ( $is_preview ) : ?>
		<div class="lp-wrap">
			<p class="lp-block-placeholder">
				<?php esc_html_e( 'Aún no hay materiales publicados en Productos. Usa el importador de maqueta o añade materiales en el menú Productos.', 'lapiedrera' ); ?>
			</p>
		</div>
	<?php endif; ?>

	<dialog class="lp-modal">
		<h2 data-lp-modal-title></h2>
		<p data-lp-modal-body></p>
		<div class="lp-modal__actions">
			<a href="#contacto" class="lp-btn lp-btn--accent" data-lp-modal-quote>
				<?php esc_html_e( 'Cotizar este material ↗', 'lapiedrera' ); ?>
			</a>
			<a href="#" class="lp-btn lp-btn--outline" data-lp-modal-pdf target="_blank" rel="noopener noreferrer" hidden>
				<?php esc_html_e( 'Ficha técnica PDF ↗', 'lapiedrera' ); ?>
			</a>
			<button type="button" onclick="this.closest('dialog').close()">
				<?php esc_html_e( 'Cerrar', 'lapiedrera' ); ?>
			</button>
		</div>
	</dialog>
</section>
