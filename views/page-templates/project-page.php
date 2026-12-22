<?php
/**
 * Projekat: opis, obaveštenja i blog.
 *
 * @package CkoTheme
 */

while ( have_posts() ) :
	the_post();
	$project_id = get_the_ID();
	$notices    = cko_news_query( array( 'per_page' => 5, 'page' => 1, 'lang' => cko_lang(), 'project' => $project_id, 'kind' => 'notice' ) );
	?>
	<header class="project-head color-<?php echo esc_attr( cko_project_color( $project_id ) ); ?>">
		<div class="container hero-inner">
			<div class="hero-copy">
				<?php if ( get_post_meta( $project_id, 'cko_project_finished', true ) ) : ?><p class="hero-place"><?php echo esc_html( cko_t( 'finished' ) ); ?></p><?php endif; ?>
				<h1 class="print"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?><p class="hero-text"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			</div>
			<div class="hero-arch"><div class="arch-window"><?php echo has_post_thumbnail() ? get_the_post_thumbnail( null, 'large', array( 'loading' => 'eager' ) ) : '<span class="face-arch"></span>'; ?></div></div>
		</div>
	</header>
	<?php if ( $notices->have_posts() ) : ?>
		<section class="section notices">
			<div class="container">
				<h2><?php echo esc_html( cko_t( 'notices' ) ); ?></h2>
				<ul>
					<?php while ( $notices->have_posts() ) : ?>
						<?php $notices->the_post(); ?>
						<li><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( cko_format_date( get_the_date( 'Y-m-d' ) ) ); ?></time><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
					<?php endwhile; ?>
				</ul>
			</div>
		</section>
		<?php wp_reset_postdata(); ?>
	<?php endif; ?>
	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="section"><div class="container"><?php cko_the_content_with_nav(); ?></div></section>
	<?php endif; ?>
	<section class="section news-section">
		<div class="container">
			<h2><?php echo esc_html( cko_t( 'project_blog' ) ); ?></h2>
			<?php echo cko_render_news_grid( array( 'project' => $project_id, 'kind' => 'blog' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</section>
	<?php
endwhile;
