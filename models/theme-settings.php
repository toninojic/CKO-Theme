<?php
/**
 * CKO podešavanja: kontakt podaci, društvene mreže.
 *
 * @package CkoTheme
 */

/** Polja podešavanja: ključ => [naziv, tip, uputstvo]. */
function cko_settings_fields() {
	return array(
		'email'      => array( 'Email adresa', 'email', 'Prikazuje se na stranici Kontakt i u dnu sajta.' ),
		'phone'      => array( 'Telefon', 'text', 'Na primer: +381 60 123 4567' ),
		'form_email' => array( 'Gde stižu poruke sa forme', 'email', 'Ako je prazno, poruke stižu na email adresu iznad. Ako ni ona nije upisana, stižu administratoru sajta.' ),
		'instagram'  => array( 'Instagram', 'url', 'Ceo link ka profilu.' ),
		'facebook'   => array( 'Facebook', 'url', 'Ceo link ka stranici. Mreže koje ostaviš prazne se ne prikazuju.' ),
		'youtube'    => array( 'YouTube', 'url', '' ),
		'tiktok'     => array( 'TikTok', 'url', '' ),
		'linkedin'   => array( 'LinkedIn', 'url', '' ),
	);
}

/**
 * Jedno podešavanje.
 *
 * @param string $key Ključ.
 * @return string
 */
function cko_setting( $key ) {
	$all = get_option( 'cko_settings', array() );
	if ( 'instagram' === $key && ! isset( $all['instagram'] ) ) {
		return 'https://www.instagram.com/kriti.cko/';
	}
	return isset( $all[ $key ] ) ? (string) $all[ $key ] : '';
}

/** Popunjene društvene mreže: naziv => link. */
function cko_social_links() {
	$out = array();
	foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'tiktok' => 'TikTok', 'linkedin' => 'LinkedIn' ) as $key => $label ) {
		if ( cko_setting( $key ) ) {
			$out[ $label ] = cko_setting( $key );
		}
	}
	return $out;
}

add_action(
	'admin_init',
	function () {
		register_setting( 'cko_settings', 'cko_settings', array( 'sanitize_callback' => 'cko_sanitize_settings' ) );
	}
);
add_filter(
	'option_page_capability_cko_settings',
	function () {
		return 'edit_pages';
	}
);

/**
 * Čisti vrednosti pre čuvanja.
 *
 * @param mixed $input Unos.
 * @return array
 */
function cko_sanitize_settings( $input ) {
	$out = array();
	foreach ( cko_settings_fields() as $key => $field ) {
		$value       = is_array( $input ) && isset( $input[ $key ] ) ? trim( (string) $input[ $key ] ) : '';
		$out[ $key ] = 'url' === $field[1] ? esc_url_raw( $value ) : ( 'email' === $field[1] ? sanitize_email( $value ) : sanitize_text_field( $value ) );
	}
	return $out;
}

add_action(
	'admin_menu',
	function () {
		add_menu_page( 'Kontakt i mreže', 'Kontakt i mreže', 'edit_pages', 'cko-settings', 'cko_render_settings_page', 'dashicons-phone', 8 );
	}
);

/** Stranica podešavanja. */
function cko_render_settings_page() {
	?>
	<div class="wrap">
		<h1>Kontakt i mreže</h1>
		<?php settings_errors(); ?>
		<p>Ovo što upišeš ovde prikazuje se na stranici Kontakt i u dnu svake stranice, na oba jezika.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'cko_settings' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( cko_settings_fields() as $key => $field ) : ?>
					<tr>
						<th scope="row"><label for="cko-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field[0] ); ?></label></th>
						<td>
							<input class="regular-text" id="cko-<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( $field[1] ); ?>" name="cko_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( cko_setting( $key ) ); ?>">
							<?php if ( $field[2] ) : ?><p class="description"><?php echo esc_html( $field[2] ); ?></p><?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button( 'Sačuvaj' ); ?>
		</form>
	</div>
	<?php
}
