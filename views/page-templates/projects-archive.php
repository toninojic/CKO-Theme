<?php
/**
 * Svi projekti.
 *
 * @package CkoTheme
 */

?>
<header class="page-head"><div class="container"><h1 class="print"><?php echo esc_html( cko_t( 'projects' ) ); ?></h1></div></header>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="project-list">
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<article class="project-row color-<?php echo esc_attr( cko_project_color( get_the_ID() ) ); ?>">
						<div class="arch-window"><?php echo has_post_thumbnail() ? get_the_post_thumbnail( null, 'large', array( 'alt' => '' ) ) : '<span class="face-arch"></span>'; ?></div>
						<div>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php if ( get_post_meta( get_the_ID(), 'cko_project_finished', true ) ) : ?><p class="project-state"><?php echo esc_html( cko_t( 'finished' ) ); ?></p><?php endif; ?>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 40 ) ); ?></p>
							<a class="button" href="<?php the_permalink(); ?>"><?php echo esc_html( cko_t( 'view_project' ) ); ?></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
		<?php else : ?>
			<p class="empty-note"><?php echo esc_html( cko_t( 'no_projects' ) ); ?></p>
		<?php endif; ?>
	</div>
</section>
