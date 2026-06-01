<?php
/**
 * Reusable news card template.
 *
 * @package CkoTheme
 */

$post_url   = get_permalink();
$post_title = get_the_title();
?>
<article <?php post_class( 'cko-news-card card reveal' ); ?>>
	<a class="cko-news-thumb" href="<?php echo esc_url( $post_url ); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php echo wp_kses_post( get_the_post_thumbnail( get_the_ID(), 'medium_large' ) ); ?>
		<?php else : ?>
			<span class="cko-news-placeholder"></span>
		<?php endif; ?>
	</a>
	<div class="cko-news-content">
		<h3><a href="<?php echo esc_url( $post_url ); ?>"><?php echo esc_html( $post_title ); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
		<a class="cko-news-readmore" href="<?php echo esc_url( $post_url ); ?>"><?php esc_html_e( 'Pročitaj više', 'cko-theme' ); ?></a>
	</div>
</article>
