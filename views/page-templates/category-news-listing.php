<?php
/**
 * Category archive view matching the front-page recent news section.
 *
 * @package CkoTheme
 */
?>
<section class="container recent-news-section reveal">
	<header class="section-heading-row">
		<h1><?php echo esc_html( single_cat_title( '', false ) ); ?></h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="cko-news-grid">
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<?php get_template_part( 'views/template-parts/news-card' ); ?>
			<?php endwhile; ?>
		</div>

		<div class="pagination"><?php the_posts_pagination(); ?></div>
	<?php else : ?>
		<p><?php esc_html_e( 'No posts found.', 'cko-theme' ); ?></p>
	<?php endif; ?>
</section>
