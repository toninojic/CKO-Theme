<?php
/**
 * Vest, blog ili obaveštenje.
 *
 * @package CkoTheme
 */

while ( have_posts() ) :
	the_post();
	$project = cko_get_post_project( get_the_ID() );
	$back    = $project ? get_permalink( $project ) : cko_page_url( 'vesti' );
	?>
	<article>
		<header class="page-head">
			<div class="container">
				<?php if ( $project ) : ?><a class="project-tag color-ink" href="<?php echo esc_url( get_permalink( $project ) ); ?>"><?php echo esc_html( get_the_title( $project ) ); ?></a><?php endif; ?>
				<h1 class="print"><?php the_title(); ?></h1>
				<p class="page-lead"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( cko_format_date( get_the_date( 'Y-m-d' ) ) ); ?></time></p>
			</div>
		</header>
		<div class="section">
			<div class="container post-body">
				<?php if ( has_post_thumbnail() ) : ?><figure class="post-image"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
				<?php if ( $back ) : ?><p class="post-back"><a href="<?php echo esc_url( $back ); ?>"><?php echo esc_html( $project ? cko_t( 'project_blog' ) . ': ' . get_the_title( $project ) : cko_t( 'back_news' ) ); ?></a></p><?php endif; ?>
			</div>
		</div>
	</article>
	<?php
endwhile;
