<?php
/**
 * Obična stranica.
 *
 * @package CkoTheme
 */

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-head"><div class="container"><h1 class="print"><?php the_title(); ?></h1></div></header>
	<section class="section<?php echo has_shortcode( get_the_content(), 'cko_latest_news' ) ? ' is-wide' : ''; ?>"><div class="container"><?php cko_the_content_with_nav(); ?></div></section>
	<?php
endwhile;
