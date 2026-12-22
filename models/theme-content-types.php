<?php
/**
 * Projekti i događaji.
 *
 * @package CkoTheme
 */

add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'cko_lang';
		return $vars;
	}
);

add_action( 'init', 'cko_register_content_types' );
/** Registruje projekte i događaje i njihove engleske adrese. */
function cko_register_content_types() {
	register_post_type(
		'cko_project',
		array(
			'labels'        => array(
				'name'               => 'Projekti',
				'singular_name'      => 'Projekat',
				'add_new'            => 'Dodaj projekat',
				'add_new_item'       => 'Novi projekat',
				'edit_item'          => 'Uredi projekat',
				'all_items'          => 'Svi projekti',
				'view_item'          => 'Pogledaj projekat',
				'search_items'       => 'Pretraži projekte',
				'not_found'          => 'Još nema projekata.',
				'featured_image'     => 'Naslovna slika projekta',
				'set_featured_image' => 'Izaberi naslovnu sliku',
				'archives'           => 'Projekti (stranica sa svim projektima)',
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => 'projekti',
			'rewrite'       => array( 'slug' => 'projekti', 'with_front' => false ),
			'menu_icon'     => 'dashicons-portfolio',
			'menu_position' => 6,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
		)
	);

	register_post_type(
		'cko_event',
		array(
			'labels'        => array(
				'name'               => 'Događaji',
				'singular_name'      => 'Događaj',
				'add_new'            => 'Dodaj događaj',
				'add_new_item'       => 'Novi događaj',
				'edit_item'          => 'Uredi događaj',
				'all_items'          => 'Svi događaji',
				'view_item'          => 'Pogledaj događaj',
				'search_items'       => 'Pretraži događaje',
				'not_found'          => 'Još nema događaja.',
				'featured_image'     => 'Slika događaja',
				'set_featured_image' => 'Izaberi sliku',
				'archives'           => 'Događaji (stranica sa svim događajima)',
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => 'dogadjaji',
			'rewrite'       => array( 'slug' => 'dogadjaji', 'with_front' => false ),
			'menu_icon'     => 'dashicons-calendar-alt',
			'menu_position' => 7,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		)
	);

	add_rewrite_rule( '^en/projects/?$', 'index.php?post_type=cko_project&cko_lang=en', 'top' );
	add_rewrite_rule( '^en/events/?$', 'index.php?post_type=cko_event&cko_lang=en', 'top' );

	// ZIP zamena teme ne pokreće aktivaciju, pa se adrese osvežavaju po verziji.
	if ( get_option( 'cko_rewrite_version' ) !== CKO_THEME_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'cko_rewrite_version', CKO_THEME_VERSION );
	}
}

add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}
		$lang = 'en' === $query->get( 'cko_lang' ) ? 'en' : 'sr';
		if ( $query->is_post_type_archive( 'cko_project' ) ) {
			$query->set( 'meta_query', array( cko_lang_meta_query( $lang ) ) );
			$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
			$query->set( 'posts_per_page', -1 );
		} elseif ( $query->is_category() || $query->is_tag() || $query->is_home() || $query->is_date() || $query->is_author() ) {
			$query->set( 'meta_query', array( cko_lang_meta_query( $lang ) ) );
		}
	}
);

/**
 * Objavljeni projekti na jeziku.
 *
 * @param string $lang sr|en.
 * @return WP_Post[]
 */
function cko_get_projects( $lang = '' ) {
	return get_posts(
		array(
			'post_type'   => 'cko_project',
			'numberposts' => -1,
			'orderby'     => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'meta_query'  => array( cko_lang_meta_query( $lang ) ),
		)
	);
}

/**
 * Događaji: predstojeći (najraniji prvi) ili prošli (najnoviji prvi).
 *
 * @param bool $upcoming Predstojeći ili prošli.
 * @param int  $limit    Najviše koliko.
 * @return WP_Post[]
 */
function cko_get_events( $upcoming = true, $limit = -1 ) {
	return get_posts(
		array(
			'post_type'   => 'cko_event',
			'numberposts' => $limit,
			'meta_query'  => array(
				'relation' => 'AND',
				'last_day' => array(
					'key'     => 'cko_event_last_day',
					'value'   => cko_now()->format( 'Y-m-d' ),
					'compare' => $upcoming ? '>=' : '<',
				),
				'start'    => array( 'key' => 'cko_event_date' ),
				'hour'     => array( 'key' => 'cko_event_time' ),
				cko_lang_meta_query(),
			),
			'orderby'     => array(
				'start' => $upcoming ? 'ASC' : 'DESC',
				'hour'  => 'ASC',
			),
		)
	);
}

/**
 * Podaci jednog događaja.
 *
 * @param int $id ID.
 * @return array<string,string|bool>
 */
function cko_get_event( $id ) {
	$out = array();
	foreach ( array( 'date', 'time', 'end_date', 'location', 'link', 'last_day' ) as $k ) {
		$out[ $k ] = (string) get_post_meta( $id, 'cko_event_' . $k, true );
	}
	$out['is_over'] = $out['last_day'] && $out['last_day'] < cko_now()->format( 'Y-m-d' );
	$when           = cko_format_date( $out['date'] );
	if ( $out['end_date'] && $out['end_date'] > $out['date'] ) {
		$when = cko_format_date( $out['date'], substr( $out['date'], 0, 4 ) !== substr( $out['end_date'], 0, 4 ) ) . ' – ' . cko_format_date( $out['end_date'] );
	}
	if ( $out['time'] ) {
		$when .= ' ' . cko_t( 'at' ) . ' ' . $out['time'];
	}
	$out['when'] = $when;
	return $out;
}

/**
 * Sada, po vremenu u Srbiji. Sajt podešen na UTC inače bi kasnio sat ili dva.
 *
 * @return DateTimeImmutable
 */
function cko_now() {
	return new DateTimeImmutable( 'now', cko_timezone() );
}

/** Vremenska zona događaja. */
function cko_timezone() {
	return in_array( wp_timezone_string(), array( 'UTC', '+00:00' ), true ) ? new DateTimeZone( 'Europe/Belgrade' ) : wp_timezone();
}
