<?php
/**
 * Footer template.
 *
 * @package CkoTheme
 */

$cko_prefix = 'en' === cko_lang() ? 'footer-en-' : 'footer-';
$cko_social = cko_social_links();
?>
</main>
<footer class="site-footer">
	<div class="container footer-grid">
		<img class="footer-logo" src="<?php echo esc_url( CKO_THEME_URI . '/assets/images/logo-uspravni.png' ); ?>" width="583" height="771" alt="KRITI CKO" loading="lazy">
		<nav class="footer-menu" aria-label="Footer">
			<?php cko_primary_menu(); ?>
		</nav>
		<?php if ( cko_setting( 'email' ) || cko_setting( 'phone' ) ) : ?>
			<div>
				<h2 class="footer-title"><?php echo esc_html( cko_t( 'contact' ) ); ?></h2>
				<ul>
					<?php if ( cko_setting( 'email' ) ) : ?><li><a href="mailto:<?php echo esc_attr( antispambot( cko_setting( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( cko_setting( 'email' ) ) ); ?></a></li><?php endif; ?>
					<?php if ( cko_setting( 'phone' ) ) : ?><li><a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', cko_setting( 'phone' ) ) ); ?>"><?php echo esc_html( cko_setting( 'phone' ) ); ?></a></li><?php endif; ?>
				</ul>
			</div>
		<?php endif; ?>
		<?php if ( $cko_social ) : ?>
			<div>
				<h2 class="footer-title"><?php echo esc_html( cko_t( 'follow' ) ); ?></h2>
				<ul>
					<?php foreach ( $cko_social as $cko_name => $cko_url ) : ?>
						<li><a href="<?php echo esc_url( $cko_url ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $cko_name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
	<?php if ( is_active_sidebar( $cko_prefix . '1' ) || is_active_sidebar( $cko_prefix . '2' ) || is_active_sidebar( $cko_prefix . '3' ) ) : ?>
		<div class="container footer-widgets">
			<?php for ( $cko_i = 1; $cko_i <= 3; $cko_i++ ) : ?>
				<?php if ( is_active_sidebar( $cko_prefix . $cko_i ) ) : ?><div><?php dynamic_sidebar( $cko_prefix . $cko_i ); ?></div><?php endif; ?>
			<?php endfor; ?>
		</div>
	<?php endif; ?>
	<div class="container footer-bottom">
		<p>&copy; <?php echo esc_html( current_time( 'Y' ) . ' ' . cko_t( 'org' ) ); ?></p>
		<button type="button" class="cookie-open"><?php echo esc_html( cko_t( 'cookies' ) ); ?></button>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
