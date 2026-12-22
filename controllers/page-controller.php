<?php
/**
 * Static page controller.
 *
 * @package CkoTheme
 */

/** Da li je stranica Kontakt (ili njen prevod). */
function cko_is_contact_page() {
	return is_page_template( 'template-kontakt.php' ) || is_page( array( 'kontakt', 'contact', 'kontaktiraj-nas' ) );
}

/** Obična stranica, kontakt ili engleska početna. */
function cko_render_page_content() {
	if ( cko_is_front() ) {
		cko_render_front_page();
	} elseif ( cko_is_contact_page() ) {
		get_template_part( 'views/page-templates/contact-page' );
	} else {
		get_template_part( 'views/page-templates/default-page' );
	}
}
