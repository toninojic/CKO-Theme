<?php
/**
 * Svi događaji: najavljeni pa prošli.
 *
 * @package CkoTheme
 */

$upcoming = cko_get_events( true );
$past     = cko_get_events( false, 30 );
?>
<header class="page-head is-orange"><div class="container"><h1 class="print"><?php echo esc_html( cko_t( 'events' ) ); ?></h1></div></header>
<section class="section">
	<div class="container">
		<?php if ( $upcoming ) : ?>
			<?php get_template_part( 'views/template-parts/event-list', null, array( 'events' => $upcoming ) ); ?>
		<?php else : ?>
			<p class="empty-note"><?php echo esc_html( cko_t( 'no_events' ) ); ?></p>
		<?php endif; ?>
		<?php if ( $past ) : ?>
			<h2 class="past-title"><?php echo esc_html( cko_t( 'past' ) ); ?></h2>
			<?php get_template_part( 'views/template-parts/event-list', null, array( 'events' => $past ) ); ?>
		<?php endif; ?>
	</div>
</section>
