<?php
/**
 * Kontakt forma.
 *
 * Forma je javna i keširana, pa umesto nonce-a štite skriveno polje i ograničenje po adresi.
 *
 * @package CkoTheme
 */

add_action( 'admin_post_nopriv_cko_contact', 'cko_handle_contact' );
add_action( 'admin_post_cko_contact', 'cko_handle_contact' );

/** Obrada poslate forme. */
function cko_handle_contact() {
	// phpcs:disable WordPress.Security.NonceVerification
	$page_id = isset( $_POST['cko_page'] ) ? absint( $_POST['cko_page'] ) : 0;
	$back    = $page_id && 'publish' === get_post_status( $page_id ) ? get_permalink( $page_id ) : home_url( '/' );
	$name    = isset( $_POST['cko_name'] ) ? sanitize_text_field( wp_unslash( $_POST['cko_name'] ) ) : '';
	$email   = isset( $_POST['cko_email'] ) ? sanitize_email( wp_unslash( $_POST['cko_email'] ) ) : '';
	$message = isset( $_POST['cko_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['cko_message'] ) ) : '';
	$trap    = ! empty( $_POST['cko_website'] );
	// phpcs:enable

	$limit_key = 'cko_form_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$sent      = (int) get_transient( $limit_key );

	if ( $trap ) {
		$status = 'ok';
	} elseif ( '' === $name || ! is_email( $email ) || '' === $message ) {
		$status = 'invalid';
	} elseif ( $sent >= 5 ) {
		$status = 'wait';
	} else {
		set_transient( $limit_key, $sent + 1, HOUR_IN_SECONDS );
		$to     = cko_setting( 'form_email' ) ? cko_setting( 'form_email' ) : ( cko_setting( 'email' ) ? cko_setting( 'email' ) : get_option( 'admin_email' ) );
		$body   = "Ime: $name\nEmail: $email\n\n" . mb_substr( $message, 0, 5000 );
		$status = wp_mail( $to, 'Poruka sa sajta: ' . $name, $body, array( 'Reply-To: ' . $email ) ) ? 'ok' : 'fail';
	}

	wp_safe_redirect( add_query_arg( 'poruka', $status, $back ) . '#forma' );
	exit;
}
