<?php
/**
 * Pomoć uredniku: prečice na kontrolnoj tabli i kolone u spiskovima.
 *
 * @package CkoTheme
 */

add_action(
	'wp_dashboard_setup',
	function () {
		wp_add_dashboard_widget( 'cko_help', 'Šta želiš da uradiš?', 'cko_render_dashboard_help', null, null, 'normal', 'high' );
	}
);

/** Prečice. */
function cko_render_dashboard_help() {
	$front = (int) get_option( 'page_on_front' );
	$en    = cko_get_translation_id( $front );
	$links = array(
		array( 'Dodaj vest ili obaveštenje', admin_url( 'post-new.php' ), 'U kutiji „Gde se objavljuje“ biraš projekat i vrstu.', 'edit_posts' ),
		array( 'Najavi događaj', admin_url( 'post-new.php?post_type=cko_event' ), 'Upiši datum, vreme, mesto i link za prijavu.', 'edit_posts' ),
		array( 'Dodaj projekat', admin_url( 'post-new.php?post_type=cko_project' ), 'Dobija svoju stranicu, blog i mesto u meniju.', 'edit_posts' ),
		array( 'Uredi početnu (srpski)', get_edit_post_link( $front, 'raw' ), 'Naslov, slike, brojevi i poziv na dnu.', 'edit_pages' ),
		array( 'Uredi početnu (engleski)', $en ? get_edit_post_link( $en, 'raw' ) : '', 'Prazna polja prikazuju ugrađen prevod.', 'edit_pages' ),
		array( 'Promeni kontakt i mreže', admin_url( 'admin.php?page=cko-settings' ), 'Email, telefon i linkovi u dnu sajta.', 'edit_pages' ),
	);
	echo '<ul>';
	foreach ( $links as $l ) {
		if ( $l[1] && current_user_can( $l[3] ) ) {
			printf( '<li style="margin-bottom:12px"><a class="button button-primary" href="%s">%s</a><br><span class="description">%s</span></li>', esc_url( $l[1] ), esc_html( $l[0] ), esc_html( $l[2] ) );
		}
	}
	echo '</ul>';
}

foreach ( array( 'post', 'page', 'cko_project', 'cko_event' ) as $cko_type ) {
	add_filter(
		"manage_{$cko_type}_posts_columns",
		function ( $columns ) use ( $cko_type ) {
			$new = array( 'cko_lang' => 'Jezik' );
			if ( 'post' === $cko_type ) {
				$new = array( 'cko_project' => 'Projekat' ) + $new;
			}
			if ( 'cko_event' === $cko_type ) {
				$new = array( 'cko_when' => 'Kada' ) + $new;
			}
			$pos = array_search( 'title', array_keys( $columns ), true ) + 1;
			return array_slice( $columns, 0, $pos, true ) + $new + array_slice( $columns, $pos, null, true );
		}
	);
	add_action(
		"manage_{$cko_type}_posts_custom_column",
		function ( $column, $id ) {
			if ( 'cko_lang' === $column ) {
				echo 'en' === cko_get_page_language( $id ) ? 'Engleski' : 'Srpski';
				echo get_post_meta( $id, 'cko_alt_lang_page_id', true ) ? '' : '<br><span class="description">bez prevoda</span>';
			} elseif ( 'cko_project' === $column ) {
				$p = absint( get_post_meta( $id, 'cko_project_id', true ) );
				echo $p ? esc_html( get_the_title( $p ) ) : 'Opšta vest';
				echo 'notice' === get_post_meta( $id, 'cko_post_kind', true ) ? '<br><span class="description">obaveštenje</span>' : '';
			} elseif ( 'cko_when' === $column ) {
				$e = cko_get_event( $id );
				echo $e['date'] ? esc_html( $e['when'] ) . ( $e['is_over'] ? '<br><span class="description">prošao</span>' : '' ) : '<strong>Nema datuma</strong>';
			}
		},
		10,
		2
	);
}

// Svuda klasičan editor: jednostavniji je za unos, a polja su odmah ispod teksta.
add_filter( 'use_block_editor_for_post_type', '__return_false', 100 );
add_filter( 'use_block_editor_for_post', '__return_false', 100 );

// Yoast, Jetpack i tema zajedno dodaju mnogo kolona. Uz fiksne širine naslovu ne
// ostane mesta, pa se širine ovde računaju prema sadržaju.
add_action(
	'admin_head-edit.php',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->post_type, cko_translatable_types(), true ) ) {
			return;
		}
		?>
<style>
@media screen and (min-width: 783px) {
	.wp-list-table.fixed { table-layout: auto; }
	.wp-list-table .column-title { width: 30%; min-width: 190px; }
	.wp-list-table .column-cko_project, .wp-list-table .column-cko_when { min-width: 90px; }
	.wp-list-table .column-cko_lang { min-width: 85px; }
	.wp-list-table .column-date { min-width: 120px; }
}
</style>
		<?php
	}
);
