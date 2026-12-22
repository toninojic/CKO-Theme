<?php
/**
 * Baner za kolačiće.
 *
 * Analitiku u celosti podešava i ubacuje plugin Site Kit by Google. Tema samo
 * prenosi izbor sa banera: bez pristanka nema kolačića, a posle odbijanja nema
 * ni merenja. Izbor se čuva u browseru posetioca, pa radi i na keširanim
 * stranicama.
 *
 * @package CkoTheme
 */

/** Analytics oznaka iz plugina Site Kit, ili prazno. */
function cko_site_kit_ga_id() {
	if ( ! defined( 'GOOGLESITEKIT_VERSION' ) || ! in_array( 'analytics-4', (array) get_option( 'googlesitekit_active_modules', array() ), true ) ) {
		return '';
	}
	$settings = (array) get_option( 'googlesitekit_analytics-4_settings', array() );
	return ! empty( $settings['measurementID'] ) ? (string) $settings['measurementID'] : '';
}

add_action( 'wp_head', 'cko_render_consent_defaults', 1 );
/** Početno stanje kolačića; mora da stoji pre skripte koju ubacuje Site Kit. */
function cko_render_consent_defaults() {
	$id = cko_site_kit_ga_id();
	if ( ! $id ) {
		return;
	}
	?>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
(function () {
	var choice = '';
	try {
		var saved = JSON.parse(localStorage.getItem('cko_consent'));
		if (saved && Date.now() - saved.time < 31536000000) choice = saved.choice;
	} catch (e) {}
	if (choice === 'no') window['ga-disable-<?php echo esc_js( $id ); ?>'] = true;
	gtag('consent', 'default', { analytics_storage: choice === 'yes' ? 'granted' : 'denied', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied' });
})();
</script>
	<?php
}

add_action( 'wp_footer', 'cko_render_cookie_banner', 5 );
/** Baner; prikazuje ga theme.js kad izbor još nije napravljen. */
function cko_render_cookie_banner() {
	$ga = cko_site_kit_ga_id();
	?>
	<section class="cookie-banner" id="kolacici" aria-label="<?php echo esc_attr( cko_t( 'cookies' ) ); ?>" data-ga="<?php echo esc_attr( $ga ); ?>" hidden>
		<p><?php echo esc_html( cko_t( 'cookies_text' ) ); ?>
			<?php if ( get_privacy_policy_url() ) : ?><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php echo esc_html( cko_t( 'privacy' ) ); ?></a><?php endif; ?>
		</p>
		<div class="cookie-actions">
			<button type="button" class="button" data-consent="yes"><?php echo esc_html( cko_t( 'cookies_yes' ) ); ?></button>
			<button type="button" class="button" data-consent="no"><?php echo esc_html( cko_t( 'cookies_no' ) ); ?></button>
		</div>
	</section>
	<?php
}
