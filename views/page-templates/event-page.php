<?php
/**
 * Jedan događaj.
 *
 * @package CkoTheme
 */

while ( have_posts() ) :
	the_post();
	$e = cko_get_event( get_the_ID() );
	?>
	<header class="page-head is-orange"><div class="container"><h1 class="print"><?php the_title(); ?></h1></div></header>
	<section class="section">
		<div class="container event-page">
			<div class="event-facts">
				<dl>
					<?php if ( $e['date'] ) : ?><dt><?php echo esc_html( cko_t( 'when' ) ); ?></dt><dd><?php echo esc_html( $e['when'] ); ?></dd><?php endif; ?>
					<?php if ( $e['location'] ) : ?><dt><?php echo esc_html( cko_t( 'where' ) ); ?></dt><dd><?php echo esc_html( $e['location'] ); ?></dd><?php endif; ?>
				</dl>
				<?php if ( $e['is_over'] ) : ?>
					<p><?php echo esc_html( cko_t( 'event_over' ) ); ?></p>
				<?php elseif ( $e['link'] ) : ?>
					<a class="button" href="<?php echo esc_url( $e['link'] ); ?>"><?php echo esc_html( cko_t( 'sign_up' ) ); ?></a>
				<?php endif; ?>
				<p><a href="<?php echo esc_url( cko_archive_url( 'cko_event' ) ); ?>"><?php echo esc_html( cko_t( 'all_events' ) ); ?></a></p>
			</div>
			<div class="entry-content">
				<?php
				the_post_thumbnail( 'large' );
				the_content();
				?>
			</div>
		</div>
	</section>
	<?php
endwhile;
