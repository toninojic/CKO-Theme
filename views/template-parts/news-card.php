<?php
/**
 * Kartica vesti.
 *
 * @package CkoTheme
 */

$project = cko_get_post_project( get_the_ID() );
?>
<article <?php post_class( 'news-card' ); ?>>
	<a class="news-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium_large', array( 'alt' => '' ) ); ?>
		<?php else : ?>
			<span class="face-arch"></span>
		<?php endif; ?>
	</a>
	<?php if ( $project ) : ?>
		<a class="project-tag color-<?php echo esc_attr( cko_project_color( $project->ID ) ); ?>" href="<?php echo esc_url( get_permalink( $project ) ); ?>"><?php echo esc_html( get_the_title( $project ) ); ?></a>
	<?php endif; ?>
	<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<p class="news-meta"><?php echo esc_html( ( 'notice' === get_post_meta( get_the_ID(), 'cko_post_kind', true ) ? cko_t( 'notice' ) . ', ' : '' ) . cko_format_date( get_the_date( 'Y-m-d' ) ) ); ?></p>
	<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
</article>
