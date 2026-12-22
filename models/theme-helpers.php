<?php
/**
 * Pomoćne funkcije: meni, navigacija po stranici, pripadnost projektu.
 *
 * @package CkoTheme
 */

/** Ispisuje glavni meni na jeziku stranice. */
function cko_primary_menu() {
	wp_nav_menu(
		array(
			'theme_location' => 'en' === cko_lang() ? 'primary_en' : 'primary',
			'container'      => false,
			'fallback_cb'    => 'cko_primary_menu_fallback',
		)
	);
}

/** Meni koji se sam sastavlja kada u adminu nije napravljen. */
function cko_primary_menu_fallback() {
	$items = array(
		array( cko_t( 'home' ), cko_home_url() ),
		array( cko_t( 'news' ), cko_page_url( 'vesti' ) ),
	);
	$projects = cko_get_projects();
	if ( $projects ) {
		$items[] = array( cko_t( 'projects' ), cko_archive_url( 'cko_project' ), $projects );
	}
	$items[] = array( cko_t( 'events' ), cko_archive_url( 'cko_event' ) );
	$items[] = array( cko_t( 'contact' ), cko_page_url( 'kontakt' ) );

	echo '<ul class="menu">';
	foreach ( $items as $item ) {
		if ( ! $item[1] ) {
			continue;
		}
		$children = isset( $item[2] ) ? $item[2] : array();
		echo '<li class="menu-item' . ( $children ? ' menu-item-has-children' : '' ) . '"><a href="' . esc_url( $item[1] ) . '">' . esc_html( $item[0] ) . '</a>';
		if ( $children ) {
			echo '<ul class="sub-menu">';
			foreach ( $children as $child ) {
				echo '<li class="menu-item"><a href="' . esc_url( get_permalink( $child ) ) . '">' . esc_html( get_the_title( $child ) ) . '</a></li>';
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

add_filter( 'wp_nav_menu_objects', 'cko_add_projects_to_menu', 10, 2 );
/**
 * Pod stavku „Projekti“ dodaje sve objavljene projekte. Dok ih nema, stavka se ne prikazuje.
 *
 * @param array    $items Stavke.
 * @param stdClass $args  Argumenti menija.
 * @return array
 */
function cko_add_projects_to_menu( $items, $args ) {
	if ( ! in_array( $args->theme_location, array( 'primary', 'primary_en' ), true ) ) {
		return $items;
	}
	$projects = cko_get_projects();
	$existing = wp_list_pluck( $items, 'object_id' );
	$out      = array();
	foreach ( $items as $item ) {
		$is_archive = ( 'post_type_archive' === $item->type && 'cko_project' === $item->object )
			|| untrailingslashit( (string) $item->url ) === untrailingslashit( cko_archive_url( 'cko_project' ) );
		if ( ! $is_archive ) {
			$out[] = $item;
			continue;
		}
		if ( ! $projects ) {
			continue;
		}
		$item->classes[] = 'menu-item-has-children';
		$out[]           = $item;
		foreach ( $projects as $n => $project ) {
			if ( in_array( (string) $project->ID, array_map( 'strval', $existing ), true ) ) {
				continue;
			}
			$child                   = clone $item;
			$child->ID               = -1000 - $n;
			$child->db_id            = -1000 - $n;
			$child->menu_item_parent = (string) $item->db_id;
			$child->title            = get_the_title( $project );
			$child->url              = get_permalink( $project );
			$child->object_id        = $project->ID;
			$child->type             = 'post_type';
			$child->classes          = array( 'menu-item' );
			$child->current          = is_singular() && get_queried_object_id() === $project->ID;
			$out[]                   = $child;
		}
	}
	return $out;
}

/**
 * Projekat kome post pripada (samo objavljen).
 *
 * @param int $post_id ID posta.
 * @return WP_Post|null
 */
function cko_get_post_project( $post_id ) {
	$id = absint( get_post_meta( $post_id, 'cko_project_id', true ) );
	return ( $id && 'publish' === get_post_status( $id ) ) ? get_post( $id ) : null;
}

/**
 * Izdvaja međunaslove (H2) i daje im sidra.
 *
 * @param string $html Sadržaj.
 * @return array{0:string,1:array}
 */
function cko_extract_anchors( $html ) {
	$anchors = array();
	$html    = preg_replace_callback(
		'/<h2([^>]*)>(.*?)<\/h2>/is',
		function ( $m ) use ( &$anchors ) {
			$title = trim( wp_strip_all_tags( $m[2] ) );
			if ( '' === $title ) {
				return $m[0];
			}
			if ( preg_match( '/\sid="([^"]+)"/', $m[1], $found ) ) {
				$id    = $found[1];
				$attrs = $m[1];
			} else {
				$id    = sanitize_title( $title ) . '-' . count( $anchors );
				$attrs = $m[1] . ' id="' . esc_attr( $id ) . '"';
			}
			$anchors[] = array(
				'id'    => $id,
				'label' => $title,
			);
			return '<h2' . $attrs . '>' . $m[2] . '</h2>';
		},
		$html
	);
	return array( $html, $anchors );
}

/** Sadržaj stranice sa bočnom navigacijom kada ima više međunaslova. */
function cko_the_content_with_nav() {
	list( $html, $anchors ) = cko_extract_anchors( apply_filters( 'the_content', get_the_content() ) );
	if ( '' === trim( wp_strip_all_tags( $html, true ) ) && false === strpos( $html, '<img' ) ) {
		return;
	}
	$has_nav = count( $anchors ) > 2;
	echo '<div class="prose-layout' . ( $has_nav ? ' has-nav' : '' ) . '">';
	if ( $has_nav ) {
		echo '<nav class="anchor-nav" aria-label="' . esc_attr( cko_t( 'page_nav' ) ) . '"><ul>';
		foreach ( $anchors as $a ) {
			echo '<li><a href="#' . esc_attr( $a['id'] ) . '">' . esc_html( $a['label'] ) . '</a></li>';
		}
		echo '</ul></nav>';
	}
	echo '<div class="entry-content">' . $html . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Boja projekta: pink, orange ili ink.
 *
 * @param int $project_id ID.
 * @return string
 */
function cko_project_color( $project_id ) {
	$color = (string) get_post_meta( $project_id, 'cko_project_color', true );
	return in_array( $color, array( 'pink', 'orange', 'ink' ), true ) ? $color : 'pink';
}
