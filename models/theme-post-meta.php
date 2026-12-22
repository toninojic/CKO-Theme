<?php
/**
 * Polja u adminu za jezik, postove, projekte i događaje.
 *
 * @package CkoTheme
 */

add_action( 'add_meta_boxes', 'cko_register_content_boxes' );
/** Kutije sa poljima. */
function cko_register_content_boxes() {
	add_meta_box( 'cko-language-settings', 'Jezik i prevod', 'cko_render_language_box', cko_translatable_types(), 'side', 'high' );
	add_meta_box( 'cko-post-place', 'Gde se objavljuje', 'cko_render_post_box', 'post', 'side', 'high' );
	add_meta_box( 'cko-project-fields', 'Podaci o projektu', 'cko_render_project_box', 'cko_project', 'normal', 'high' );
	add_meta_box( 'cko-event-fields', 'Podaci o događaju', 'cko_render_event_box', 'cko_event', 'normal', 'high' );
}

/** Nonce polje, jednom po kutiji. */
function cko_box_nonce() {
	wp_nonce_field( 'cko_save_content', 'cko_content_nonce', false );
}

/**
 * Jezik i prevod.
 *
 * @param WP_Post $post Sadržaj.
 */
function cko_render_language_box( $post ) {
	cko_box_nonce();
	$lang    = cko_get_page_language( $post->ID );
	$alt     = absint( get_post_meta( $post->ID, 'cko_alt_lang_page_id', true ) );
	$choices = get_posts(
		array(
			'post_type'   => $post->post_type,
			'post_status' => array( 'publish', 'draft', 'private', 'pending', 'future' ),
			'numberposts' => 200,
			'orderby'     => 'title',
			'order'       => 'ASC',
			'exclude'     => array( $post->ID ),
		)
	);
	?>
	<p>
		<label for="cko_page_language"><strong>Na kom jeziku je ovaj tekst?</strong></label>
		<select id="cko_page_language" name="cko_page_language" class="widefat">
			<option value="sr" <?php selected( $lang, 'sr' ); ?>>Srpski</option>
			<option value="en" <?php selected( $lang, 'en' ); ?>>Engleski</option>
		</select>
	</p>
	<p>
		<label for="cko_alt_lang_page_id"><strong>Isti tekst na drugom jeziku</strong></label>
		<select id="cko_alt_lang_page_id" name="cko_alt_lang_page_id" class="widefat">
			<option value="0">Nema prevoda</option>
			<?php foreach ( $choices as $choice ) : ?>
				<option value="<?php echo esc_attr( $choice->ID ); ?>" <?php selected( $alt, $choice->ID ); ?>><?php echo esc_html( ( $choice->post_title ? $choice->post_title : 'Bez naslova' ) . ' (' . ( 'en' === cko_get_page_language( $choice->ID ) ? 'engleski' : 'srpski' ) . ')' ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php if ( $alt && get_post( $alt ) ) : ?>
		<p><a class="button" href="<?php echo esc_url( (string) get_edit_post_link( $alt ) ); ?>">Otvori prevod</a></p>
	<?php elseif ( 'auto-draft' !== $post->post_status ) : ?>
		<p><a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=cko_translate&post=' . $post->ID ), 'cko_translate_' . $post->ID ) ); ?>">Napravi <?php echo 'en' === $lang ? 'srpsku' : 'englesku'; ?> verziju</a></p>
		<p class="description">Prvo sačuvaj izmene. Pravi se kopija kao draft, u njoj prevedeš tekst i objaviš je.</p>
	<?php else : ?>
		<p class="description">Kad sačuvaš tekst, ovde se pojavljuje dugme za pravljenje prevoda.</p>
		<?php
	endif;
}

add_action( 'admin_post_cko_translate', 'cko_make_translation' );
/** Pravi kopiju kao draft na drugom jeziku i povezuje ih. */
function cko_make_translation() {
	$id   = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
	$post = get_post( $id );
	check_admin_referer( 'cko_translate_' . $id );
	if ( ! $post || ! in_array( $post->post_type, cko_translatable_types(), true ) || ! current_user_can( 'edit_post', $id ) ) {
		wp_die( 'Nemaš dozvolu za ovo.' );
	}
	$existing = absint( get_post_meta( $id, 'cko_alt_lang_page_id', true ) );
	if ( $existing && get_post( $existing ) ) {
		wp_safe_redirect( get_edit_post_link( $existing, 'raw' ) );
		exit;
	}
	$lang = 'en' === cko_get_page_language( $id ) ? 'sr' : 'en';
	$new  = wp_insert_post(
		wp_slash(
			array(
				'post_type'     => $post->post_type,
				'post_status'   => 'draft',
				'post_title'    => $post->post_title . ' (' . strtoupper( $lang ) . ')',
				'post_content'  => $post->post_content,
				'post_excerpt'  => $post->post_excerpt,
				'menu_order'    => $post->menu_order,
				'post_category' => 'post' === $post->post_type ? wp_get_post_categories( $id ) : array(),
			)
		),
		true
	);
	if ( is_wp_error( $new ) ) {
		wp_die( esc_html( $new->get_error_message() ) );
	}
	foreach ( get_post_meta( $id ) as $key => $values ) {
		if ( ( 0 === strpos( $key, 'cko_' ) || '_thumbnail_id' === $key ) && ! in_array( $key, array( 'cko_page_language', 'cko_alt_lang_page_id' ), true ) ) {
			update_post_meta( $new, $key, wp_slash( maybe_unserialize( $values[0] ) ) );
		}
	}
	$project = absint( get_post_meta( $id, 'cko_project_id', true ) );
	if ( $project ) {
		$translated = absint( get_post_meta( $project, 'cko_alt_lang_page_id', true ) );
		update_post_meta( $new, 'cko_project_id', $translated ? $translated : $project );
	}
	update_post_meta( $new, 'cko_page_language', $lang );
	update_post_meta( $new, 'cko_alt_lang_page_id', $id );
	update_post_meta( $id, 'cko_page_language', 'en' === $lang ? 'sr' : 'en' );
	update_post_meta( $id, 'cko_alt_lang_page_id', $new );
	wp_safe_redirect( get_edit_post_link( $new, 'raw' ) );
	exit;
}

/**
 * Projekat i vrsta posta.
 *
 * @param WP_Post $post Post.
 */
function cko_render_post_box( $post ) {
	cko_box_nonce();
	$project  = absint( get_post_meta( $post->ID, 'cko_project_id', true ) );
	$kind     = get_post_meta( $post->ID, 'cko_post_kind', true );
	$projects = get_posts( array( 'post_type' => 'cko_project', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
	?>
	<p>
		<label for="cko_project_id"><strong>Projekat</strong></label>
		<select id="cko_project_id" name="cko_project_id" class="widefat">
			<option value="0">Opšta vest, bez projekta</option>
			<?php foreach ( $projects as $p ) : ?>
				<option value="<?php echo esc_attr( $p->ID ); ?>" <?php selected( $project, $p->ID ); ?>><?php echo esc_html( $p->post_title . ( 'en' === cko_get_page_language( $p->ID ) ? ' (engleski)' : '' ) ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="cko_post_kind"><strong>Vrsta</strong></label>
		<select id="cko_post_kind" name="cko_post_kind" class="widefat">
			<option value="blog" <?php selected( $kind, 'blog' ); ?>>Vest ili blog</option>
			<option value="notice" <?php selected( $kind, 'notice' ); ?>>Obaveštenje</option>
		</select>
	</p>
	<p class="description">Tekst se vidi na stranici projekta, a uz to i u opštim Vestima sa imenom projekta.</p>
	<?php
}

/**
 * Projekat.
 *
 * @param WP_Post $post Projekat.
 */
function cko_render_project_box( $post ) {
	cko_box_nonce();
	$color = get_post_meta( $post->ID, 'cko_project_color', true );
	?>
	<ol style="margin-top:0">
		<li>Naslov iznad je ime projekta, a tekst je njegov opis.</li>
		<li>Naslovnu sliku izaberi u kutiji „Naslovna slika projekta“.</li>
		<li>Kratak opis za spisak projekata upiši u polje „Excerpt“.</li>
		<li>Kad klikneš Publish, projekat se sam pojavljuje u meniju pod „Projekti“.</li>
		<li>Blog i obaveštenja dodaješ kao običan post, a u kutiji „Gde se objavljuje“ izabereš ovaj projekat.</li>
	</ol>
	<p>
		<label for="cko_project_color"><strong>Boja projekta</strong></label><br>
		<select id="cko_project_color" name="cko_project_color">
			<?php foreach ( array( 'pink' => 'Roze', 'orange' => 'Narandžasta', 'ink' => 'Crna' ) as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $color, $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p><label><input type="checkbox" name="cko_project_finished" value="1" <?php checked( get_post_meta( $post->ID, 'cko_project_finished', true ), '1' ); ?>> Projekat je završen</label></p>
	<input type="hidden" name="cko_project_box" value="1">
	<?php
}

/**
 * Događaj.
 *
 * @param WP_Post $post Događaj.
 */
function cko_render_event_box( $post ) {
	cko_box_nonce();
	$fields = array(
		'date'     => array( 'Datum', 'date', 'Obavezno. Bez datuma se događaj ne prikazuje na sajtu.' ),
		'time'     => array( 'Vreme početka', 'time', '' ),
		'end_date' => array( 'Poslednji dan', 'date', 'Samo ako događaj traje više dana.' ),
		'location' => array( 'Mesto', 'text', 'Na primer: Omladinski centar, Niš' ),
		'link'     => array( 'Link za prijavu', 'url', 'Ako ga upišeš, pojavljuje se dugme „Prijavi se“.' ),
	);
	echo '<table class="form-table" role="presentation">';
	foreach ( $fields as $key => $f ) {
		printf(
			'<tr><th scope="row"><label for="cko_event_%1$s">%2$s</label></th><td><input class="regular-text" style="max-width:100%%" type="%3$s" id="cko_event_%1$s" name="cko_event_%1$s" value="%4$s">%5$s</td></tr>',
			esc_attr( $key ),
			esc_html( $f[0] ),
			esc_attr( $f[1] ),
			esc_attr( get_post_meta( $post->ID, 'cko_event_' . $key, true ) ),
			$f[2] ? '<p class="description">' . esc_html( $f[2] ) . '</p>' : ''
		);
	}
	echo '</table><p class="description">Prošli događaji se sami sklanjaju sa početne i prelaze u „Prošli događaji“.</p>';
}

add_action( 'save_post', 'cko_save_content_fields', 10, 2 );
/**
 * Čuva jezik, projekat i događaj.
 *
 * @param int     $id   ID.
 * @param WP_Post $post Sadržaj.
 */
function cko_save_content_fields( $id, $post ) {
	if ( ! isset( $_POST['cko_content_nonce'], $_POST['post_ID'] ) || (int) $_POST['post_ID'] !== $id
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cko_content_nonce'] ) ), 'cko_save_content' )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| ! in_array( $post->post_type, cko_translatable_types(), true )
		|| ! current_user_can( 'edit_post', $id ) ) {
		return;
	}

	if ( isset( $_POST['cko_page_language'] ) ) {
		update_post_meta( $id, 'cko_page_language', 'en' === $_POST['cko_page_language'] ? 'en' : 'sr' );
	}
	if ( isset( $_POST['cko_alt_lang_page_id'] ) ) {
		$alt = absint( $_POST['cko_alt_lang_page_id'] );
		$old = absint( get_post_meta( $id, 'cko_alt_lang_page_id', true ) );
		if ( $old && $old !== $alt && absint( get_post_meta( $old, 'cko_alt_lang_page_id', true ) ) === $id ) {
			delete_post_meta( $old, 'cko_alt_lang_page_id' );
		}
		if ( $alt && get_post_type( $alt ) === $post->post_type ) {
			update_post_meta( $id, 'cko_alt_lang_page_id', $alt );
			if ( ! get_post_meta( $alt, 'cko_alt_lang_page_id', true ) && current_user_can( 'edit_post', $alt ) ) {
				update_post_meta( $alt, 'cko_alt_lang_page_id', $id );
			}
		} else {
			delete_post_meta( $id, 'cko_alt_lang_page_id' );
		}
	}

	if ( 'post' === $post->post_type && isset( $_POST['cko_project_id'], $_POST['cko_post_kind'] ) ) {
		$project = absint( $_POST['cko_project_id'] );
		if ( $project && 'cko_project' === get_post_type( $project ) ) {
			update_post_meta( $id, 'cko_project_id', $project );
		} else {
			delete_post_meta( $id, 'cko_project_id' );
		}
		update_post_meta( $id, 'cko_post_kind', 'notice' === $_POST['cko_post_kind'] ? 'notice' : 'blog' );
	}

	if ( 'cko_project' === $post->post_type && isset( $_POST['cko_project_box'] ) ) {
		$color = isset( $_POST['cko_project_color'] ) ? sanitize_key( $_POST['cko_project_color'] ) : 'pink';
		update_post_meta( $id, 'cko_project_color', in_array( $color, array( 'pink', 'orange', 'ink' ), true ) ? $color : 'pink' );
		update_post_meta( $id, 'cko_project_finished', empty( $_POST['cko_project_finished'] ) ? '' : '1' );
	}

	if ( 'cko_event' === $post->post_type && isset( $_POST['cko_event_date'] ) ) {
		$get  = function ( $key ) {
			return isset( $_POST[ 'cko_event_' . $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'cko_event_' . $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		};
		$day  = function ( $value ) {
			return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
		};
		$date = $day( $get( 'date' ) );
		$end  = $day( $get( 'end_date' ) );
		$end  = $end > $date ? $end : '';
		update_post_meta( $id, 'cko_event_date', $date );
		update_post_meta( $id, 'cko_event_end_date', $end );
		update_post_meta( $id, 'cko_event_last_day', $end ? $end : $date );
		update_post_meta( $id, 'cko_event_time', preg_match( '/^\d{2}:\d{2}$/', $get( 'time' ) ) ? $get( 'time' ) : '' );
		update_post_meta( $id, 'cko_event_location', $get( 'location' ) );
		update_post_meta( $id, 'cko_event_link', esc_url_raw( $get( 'link' ) ) );
	}
}
