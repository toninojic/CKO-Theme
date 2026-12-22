<?php
/**
 * Početna.
 *
 * @package CkoTheme
 *
 * @var array $args Template args.
 */

$f = $args['front'];
?>
<section class="hero">
	<div class="container hero-inner">
		<div class="hero-copy">
			<?php if ( $f['kicker'] ) : ?><p class="hero-place"><?php echo esc_html( $f['kicker'] ); ?></p><?php endif; ?>
			<h1 class="print"><?php echo esc_html( $f['title'] ); ?></h1>
			<p class="hero-text"><?php echo esc_html( $f['text'] ); ?></p>
			<?php if ( $f['cta_url'] ) : ?><a class="button" href="<?php echo esc_url( $f['cta_url'] ); ?>"><?php echo esc_html( $f['cta_text'] ); ?></a><?php endif; ?>
		</div>
		<div class="hero-arch"<?php echo count( $f['slides'] ) > 1 ? ' data-slider' : ''; ?>>
			<div class="arch-window">
				<?php foreach ( $f['slides'] as $i => $image_id ) : ?>
					<div class="slide<?php echo 0 === $i ? ' is-active' : ''; ?>"<?php echo 0 === $i ? '' : ' aria-hidden="true"'; ?>>
						<?php echo wp_get_attachment_image( $image_id, 'large', false, array( 'loading' => 0 === $i ? 'eager' : 'lazy', 'sizes' => '(max-width: 900px) 92vw, 46vw' ) ); ?>
					</div>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $f['slides'] ) > 1 ) : ?>
				<div class="slider-controls">
					<button type="button" class="slider-pause" aria-label="<?php echo esc_attr( cko_t( 'pause' ) ); ?>"></button>
					<?php foreach ( $f['slides'] as $i => $image_id ) : ?>
						<button type="button" class="slider-dot<?php echo 0 === $i ? ' is-active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( cko_t( 'show_slide' ), $i + 1 ) ); ?>"></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php if ( $f['impact'] ) : ?>
	<section class="section impact">
		<div class="container">
			<h2><?php echo esc_html( $f['impact_title'] ); ?></h2>
			<div class="impact-grid">
				<?php foreach ( $f['impact'] as $item ) : ?>
					<div class="impact-door">
						<?php if ( ! $item['icon'] || false !== strpos( $item['icon'], 'flaticon.com' ) ) : ?><span class="door-icon is-<?php echo esc_attr( $item['shape'] ); ?>" aria-hidden="true"></span><?php else : ?><img src="<?php echo esc_url( $item['icon'] ); ?>" alt="" width="64" height="64" loading="lazy"><?php endif; ?>
						<p><?php echo esc_html( $item['title'] ); ?> <strong class="print"><?php echo esc_html( $item['value'] ); ?></strong> <?php echo esc_html( $item['description'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( $f['events'] ) : ?>
	<section class="section events-band">
		<div class="container">
			<div class="section-head">
				<h2><?php echo esc_html( $f['events_title'] ); ?></h2>
				<a href="<?php echo esc_url( cko_archive_url( 'cko_event' ) ); ?>"><?php echo esc_html( cko_t( 'all_events' ) ); ?></a>
			</div>
			<?php get_template_part( 'views/template-parts/event-list', null, array( 'events' => $f['events'] ) ); ?>
		</div>
	</section>
<?php endif; ?>

<?php
while ( have_posts() ) :
	the_post();
	if ( trim( wp_strip_all_tags( get_the_content() ) ) && ! ( 'en' === cko_lang() && trim( wp_strip_all_tags( get_the_content() ) ) === get_the_title() ) ) :
		?>
		<section class="section about">
			<div class="container"><?php cko_the_content_with_nav(); ?></div>
		</section>
		<?php
	endif;
endwhile;
?>

<section class="section news-section">
	<div class="container">
		<div class="section-head">
			<h2><?php echo esc_html( $f['news_title'] ); ?></h2>
			<?php if ( cko_page_url( 'vesti' ) ) : ?><a href="<?php echo esc_url( cko_page_url( 'vesti' ) ); ?>"><?php echo esc_html( $f['news_link'] ); ?></a><?php endif; ?>
		</div>
		<?php echo cko_render_news_grid( array( 'per_page' => 6 ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</section>

<section class="call">
	<div class="container call-inner">
		<div>
			<h2 class="print"><?php echo esc_html( $f['end_title'] ); ?></h2>
			<p><?php echo esc_html( $f['end_text'] ); ?></p>
			<?php if ( $f['end_url'] ) : ?><a class="button" href="<?php echo esc_url( $f['end_url'] ); ?>"><?php echo esc_html( $f['end_button'] ); ?></a><?php endif; ?>
		</div>
		<span class="face-arch" aria-hidden="true"></span>
	</div>
</section>
