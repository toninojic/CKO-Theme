<?php
/**
 * Spisak vesti (kategorije, arhive).
 *
 * @package CkoTheme
 */

$heading = is_home() || is_front_page() ? cko_t( 'news' ) : wp_strip_all_tags( is_category() || is_tag() ? single_term_title( '', false ) : get_the_archive_title() );
?>
<header class="page-head"><div class="container"><h1 class="print"><?php echo esc_html( $heading ); ?></h1><?php the_archive_description( '<div class="page-lead">', '</div>' ); ?></div></header>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="news-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'views/template-parts/news-card' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination( array( 'prev_text' => '‹', 'next_text' => '›' ) ); ?>
		<?php else : ?>
			<p class="empty-note"><?php echo esc_html( cko_t( 'no_posts' ) ); ?></p>
		<?php endif; ?>
	</div>
</section>
