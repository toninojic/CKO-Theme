<?php
/**
 * 404.
 *
 * @package CkoTheme
 */

?>
<section class="call is-404">
	<div class="container call-inner">
		<div>
			<h1 class="print"><?php echo esc_html( cko_t( 'not_found' ) ); ?></h1>
			<p><?php echo esc_html( cko_t( 'not_found_text' ) ); ?></p>
			<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( cko_t( 'to_home' ) ); ?></a>
		</div>
		<span class="face-arch" aria-hidden="true"></span>
	</div>
</section>
