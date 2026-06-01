<?php
/**
 * NGO styled front page template.
 *
 * @package CkoTheme
 *
 * @var array $args Template args.
 */

$front = isset( $args['front'] ) ? $args['front'] : array();

$impact_items = ! empty( $front['impact_items'] ) && is_array( $front['impact_items'] ) ? $front['impact_items'] : array();
$slider_images = ! empty( $front['slider_images'] ) && is_array( $front['slider_images'] ) ? $front['slider_images'] : array();

if ( empty( $impact_items ) ) {
	$impact_items = array();
}

$hero_background_url = ! empty( $slider_images[0]['url'] ) ? (string) $slider_images[0]['url'] : (string) $front['hero_image'];
?>
<section class="hero-section reveal" style="<?php echo $hero_background_url ? esc_attr( 'background-image:url(' . esc_url( $hero_background_url ) . ');' ) : ''; ?>">
	<?php if ( ! empty( $slider_images ) ) : ?>
		<div class="hero-slider" data-slider-delay="5000" aria-label="<?php esc_attr_e( 'Front page image slider', 'cko-theme' ); ?>">
			<?php foreach ( $slider_images as $index => $image ) : ?>
				<?php
				$image_url = isset( $image['url'] ) ? (string) $image['url'] : '';
				$image_alt = isset( $image['alt'] ) ? (string) $image['alt'] : '';
				if ( '' === $image_url ) {
					continue;
				}
				?>
				<div class="hero-slider__slide<?php echo 0 === $index ? ' is-active' : ''; ?>" aria-hidden="<?php echo 0 === $index ? 'false' : 'true'; ?>">
					<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" loading="<?php echo 0 === $index ? 'eager' : 'lazy'; ?>">
				</div>
			<?php endforeach; ?>

			<?php if ( count( $slider_images ) > 1 ) : ?>
				<button type="button" class="hero-slider__nav hero-slider__nav--prev" aria-label="<?php esc_attr_e( 'Previous slide', 'cko-theme' ); ?>" data-slider-prev>&lsaquo;</button>
				<button type="button" class="hero-slider__nav hero-slider__nav--next" aria-label="<?php esc_attr_e( 'Next slide', 'cko-theme' ); ?>" data-slider-next>&rsaquo;</button>
				<div class="hero-slider__dots" role="tablist" aria-label="<?php esc_attr_e( 'Slider navigation', 'cko-theme' ); ?>">
					<?php foreach ( $slider_images as $index => $image ) : ?>
						<button type="button" class="hero-slider__dot<?php echo 0 === $index ? ' is-active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Show slide %d', 'cko-theme' ), $index + 1 ) ); ?>" aria-current="<?php echo 0 === $index ? 'true' : 'false'; ?>" data-slider-dot="<?php echo esc_attr( $index ); ?>"></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<div class="hero-overlay"></div>
	<div class="container hero-content">
		<p class="hero-kicker"><?php echo esc_html( $front['hero_kicker'] ); ?></p>
		<h1><?php echo esc_html( $front['hero_title'] ); ?></h1>
		<p class="hero-text"><?php echo esc_html( $front['hero_text'] ); ?></p>
		<a class="hero-cta" href="<?php echo esc_url( $front['hero_cta_url'] ); ?>"><?php echo esc_html( $front['hero_cta_text'] ); ?></a>
	</div>
</section>

<section class="impact-section reveal">
	<div class="container">
		<h2><?php echo esc_html( $front['impact_title'] ); ?></h2>
		<div class="impact-grid">
			<?php foreach ( $impact_items as $item ) : ?>
				<article class="impact-card card">
					<?php if ( ! empty( $item['icon'] ) ) : ?>
						<img src="<?php echo esc_url( $item['icon'] ); ?>" alt="" loading="lazy" />
					<?php endif; ?>
					<?php if ( ! empty( $item['title'] ) ) : ?>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
					<?php endif; ?>
					<strong><?php echo esc_html( isset( $item['value'] ) ? $item['value'] : '' ); ?></strong>
					<?php if ( ! empty( $item['description'] ) ) : ?>
						<span><?php echo esc_html( $item['description'] ); ?></span>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="container content-wrap reveal">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'card frontpage-content' ); ?>>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	<?php endif; ?>
</section>

<section class="container recent-news-section reveal">
	<div class="section-heading-row">
		<h2><?php echo esc_html( $front['recent_news_title'] ); ?></h2>
		<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php echo esc_html( $front['recent_news_link_text'] ); ?></a>
	</div>
	<?php echo do_shortcode( '[cko_latest_news posts_per_page="6"]' ); ?>
</section>

<section class="container cta-band reveal">
	<div class="cta-band__inner">
		<h2><?php echo esc_html( $front['cta_title'] ); ?></h2>
		<p><?php echo esc_html( $front['cta_text'] ); ?></p>
		<a class="hero-cta" href="<?php echo esc_url( $front['cta_button_url'] ); ?>"><?php echo esc_html( $front['cta_button_text'] ); ?></a>
	</div>
</section>
