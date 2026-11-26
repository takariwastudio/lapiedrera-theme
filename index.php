<?php
/**
 * Plantilla principal de respaldo (requerida por WordPress).
 *
 * @package Lapiedrera
 */

get_header();
?>

<main id="primary" class="lp-site-main lp-section">
	<div class="lp-container">
		<?php if ( have_posts() ) : ?>
			<div class="lp-posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'lp-post-card' ); ?>>
						<div class="lp-post-card__body">
							<h2 class="lp-post-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<div class="lp-post-card__excerpt">
								<?php the_excerpt(); ?>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No hay contenido disponible todavía.', 'lapiedrera' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
