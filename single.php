<?php
/**
 * Plantilla para entradas individuales (Blog / Noticias).
 *
 * @package Lapiedrera
 */

get_header();
?>

<main id="primary" class="lp-site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'lp-single-article' ); ?>>
			<header class="lp-container lp-single-article__header">
				<p class="lp-single-article__meta">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
						<?php echo esc_html( get_the_date() ); ?>
					</time>
				</p>
				<h1 class="lp-single-article__title"><?php the_title(); ?></h1>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="lp-container lp-single-article__media">
					<?php the_post_thumbnail( 'large' ); ?>
				</div>
			<?php endif; ?>

			<div class="lp-blocks-canvas lp-single-article__content">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
