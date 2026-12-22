<?php
/**
 * Kontakt.
 *
 * @package CkoTheme
 */

$status   = isset( $_GET['poruka'] ) ? sanitize_key( $_GET['poruka'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$messages = array( 'ok' => 'form_ok', 'invalid' => 'form_invalid', 'fail' => 'form_fail', 'wait' => 'form_wait' );
while ( have_posts() ) :
	the_post();
	$text = trim( wp_strip_all_tags( get_the_content() ) );
	?>
	<header class="page-head"><div class="container"><h1 class="print"><?php the_title(); ?></h1></div></header>
	<section class="section">
		<div class="container contact-grid">
			<div class="contact-info">
				<?php if ( $text && $text !== get_the_title() ) : ?><div class="entry-content"><?php the_content(); ?></div><?php endif; ?>
				<dl>
					<?php if ( cko_setting( 'email' ) ) : ?>
						<dt><?php echo esc_html( cko_t( 'email' ) ); ?></dt><dd><a href="mailto:<?php echo esc_attr( antispambot( cko_setting( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( cko_setting( 'email' ) ) ); ?></a></dd>
					<?php endif; ?>
					<?php if ( cko_setting( 'phone' ) ) : ?>
						<dt><?php echo esc_html( cko_t( 'phone' ) ); ?></dt><dd><a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', cko_setting( 'phone' ) ) ); ?>"><?php echo esc_html( cko_setting( 'phone' ) ); ?></a></dd>
					<?php endif; ?>
					<?php if ( cko_social_links() ) : ?>
						<dt><?php echo esc_html( cko_t( 'follow' ) ); ?></dt>
						<?php foreach ( cko_social_links() as $name => $url ) : ?>
							<dd><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $name ); ?></a></dd>
						<?php endforeach; ?>
					<?php endif; ?>
				</dl>
			</div>
			<form class="contact-form" id="forma" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<h2><?php echo esc_html( cko_t( 'write_us' ) ); ?></h2>
				<?php if ( isset( $messages[ $status ] ) ) : ?><p class="form-status is-<?php echo esc_attr( $status ); ?>" role="status"><?php echo esc_html( cko_t( $messages[ $status ] ) ); ?></p><?php endif; ?>
				<input type="hidden" name="action" value="cko_contact">
				<input type="hidden" name="cko_page" value="<?php the_ID(); ?>">
				<p><label for="cko-name"><?php echo esc_html( cko_t( 'name' ) ); ?></label><input id="cko-name" name="cko_name" autocomplete="name" maxlength="120" required></p>
				<p><label for="cko-email"><?php echo esc_html( cko_t( 'email' ) ); ?></label><input id="cko-email" type="email" name="cko_email" autocomplete="email" required></p>
				<p class="form-trap" aria-hidden="true"><label>Website<input name="cko_website" tabindex="-1" autocomplete="off"></label></p>
				<p><label for="cko-message"><?php echo esc_html( cko_t( 'message' ) ); ?></label><textarea id="cko-message" name="cko_message" rows="6" maxlength="5000" required></textarea></p>
				<button class="button" type="submit"><?php echo esc_html( cko_t( 'send' ) ); ?></button>
			</form>
		</div>
	</section>
	<?php
endwhile;
