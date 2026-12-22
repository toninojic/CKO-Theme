<?php
/**
 * Front page controller.
 *
 * @package CkoTheme
 */

/**
 * ID-jevi slika na vrhu. Engleska početna bez svojih slika koristi srpske.
 *
 * @param int $page_id Stranica.
 * @return int[]
 */
function cko_get_front_page_slider_ids( $page_id ) {
	foreach ( array( $page_id, (int) get_option( 'page_on_front' ) ) as $id ) {
		$images = get_post_meta( $id, 'cko_front_page_slider_images', true );
		$images = is_array( $images ) ? array_filter( array_map( 'absint', $images ), 'wp_attachment_is_image' ) : array();
		if ( ! $images && has_post_thumbnail( $id ) ) {
			$images = array( get_post_thumbnail_id( $id ) );
		}
		if ( $images ) {
			return array_slice( array_values( $images ), 0, 7 );
		}
	}
	return array();
}

/**
 * Tri broja. Na engleskoj stranici prazna polja uzimaju broj i ikonicu sa srpske.
 *
 * @param int $page_id Stranica.
 * @return array
 */
function cko_get_impact_items( $page_id ) {
	$own  = get_post_meta( $page_id, 'cko_impact_items', true );
	$base = get_post_meta( (int) get_option( 'page_on_front' ), 'cko_impact_items', true );
	$out  = array();
	for ( $i = 0; $i < 3; $i++ ) {
		$item = wp_parse_args( is_array( $own ) && isset( $own[ $i ] ) ? $own[ $i ] : array(), array( 'title' => '', 'value' => '', 'description' => '', 'icon' => '' ) );
		if ( 'en' === cko_lang() && is_array( $base ) && isset( $base[ $i ] ) ) {
			if ( '' === $item['value'] ) {
				// 20.000 se na engleskom piše 20,000.
				$item['value'] = preg_replace( '/(?<=\d)\.(?=\d{3})/', ',', (string) ( isset( $base[ $i ]['value'] ) ? $base[ $i ]['value'] : '' ) );
			}
			if ( '' === $item['icon'] ) {
				$item['icon'] = (string) ( isset( $base[ $i ]['icon'] ) ? $base[ $i ]['icon'] : '' );
			}
			foreach ( array( 'title', 'description' ) as $k ) {
				$item[ $k ] = '' !== $item[ $k ] ? $item[ $k ] : cko_t( "fp_impact_{$i}_{$k}" );
			}
		}
		$item['shape'] = array( 'dogadjaji', 'mreze', 'ljudi' )[ $i ];
		if ( '' !== $item['value'] ) {
			$out[] = $item;
		}
	}
	return $out;
}

/** Podaci početne. */
function cko_get_front_page_data() {
	$id  = get_queried_object_id();
	$get = function ( $key, $default ) use ( $id ) {
		$value = trim( (string) get_post_meta( $id, $key, true ) );
		return '' !== $value && '#' !== $value ? $value : $default;
	};
	$contact = cko_page_url( 'kontakt' );
	return array(
		'kicker'       => $get( 'cko_hero_kicker', cko_t( 'fp_kicker' ) ),
		'title'        => $get( 'cko_hero_title', cko_t( 'fp_title' ) ),
		'text'         => $get( 'cko_hero_text', cko_t( 'fp_text' ) ),
		'cta_text'     => $get( 'cko_hero_cta_text', cko_t( 'fp_cta' ) ),
		'cta_url'      => $get( 'cko_hero_cta_url', $contact ),
		'slides'       => cko_get_front_page_slider_ids( $id ),
		'impact_title' => $get( 'cko_impact_title', cko_t( 'fp_impact' ) ),
		'impact'       => cko_get_impact_items( $id ),
		'events_title' => $get( 'cko_events_title', cko_t( 'upcoming' ) ),
		'events'       => cko_get_events( true, 4 ),
		'news_title'   => $get( 'cko_recent_news_title', cko_t( 'fp_news' ) ),
		'news_link'    => $get( 'cko_recent_news_link_text', cko_t( 'all_news' ) ),
		'end_title'    => $get( 'cko_cta_title', cko_t( 'fp_cta_title' ) ),
		'end_text'     => $get( 'cko_cta_text', cko_t( 'fp_cta_text' ) ),
		'end_button'   => $get( 'cko_cta_button_text', cko_t( 'fp_cta_button' ) ),
		'end_url'      => $get( 'cko_cta_button_url', $contact ),
	);
}

/** Prikaz početne. */
function cko_render_front_page() {
	get_template_part( 'views/page-templates/front-page-ngo', null, array( 'front' => cko_get_front_page_data() ) );
}
