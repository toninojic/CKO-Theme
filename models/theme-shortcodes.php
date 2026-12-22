<?php
/**
 * Lista vesti: shortcode [cko_latest_news] i dugme „Prikaži još“.
 *
 * @package CkoTheme
 */

/**
 * Upit za postove.
 *
 * @param array $f per_page, page, lang, project, kind (blog|notice|'').
 * @return WP_Query
 */
function cko_news_query( $f ) {
	$meta = array( 'relation' => 'AND', cko_lang_meta_query( $f['lang'] ) );
	if ( ! empty( $f['project'] ) ) {
		$meta[] = array( 'key' => 'cko_project_id', 'value' => (int) $f['project'] );
	}
	if ( 'notice' === $f['kind'] ) {
		$meta[] = array( 'key' => 'cko_post_kind', 'value' => 'notice' );
	} elseif ( 'blog' === $f['kind'] ) {
		$meta[] = array(
			'relation' => 'OR',
			array( 'key' => 'cko_post_kind', 'compare' => 'NOT EXISTS' ),
			array( 'key' => 'cko_post_kind', 'value' => 'notice', 'compare' => '!=' ),
		);
	}
	return new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'posts_per_page'      => $f['per_page'],
			'paged'               => $f['page'],
			'meta_query'          => $meta,
		)
	);
}

/**
 * Kartice za upit.
 *
 * @param WP_Query $query Upit.
 * @return string
 */
function cko_render_news_cards( $query ) {
	ob_start();
	while ( $query->have_posts() ) {
		$query->the_post();
		get_template_part( 'views/template-parts/news-card' );
	}
	wp_reset_postdata();
	return ob_get_clean();
}

/**
 * Mreža vesti sa dugmetom za još.
 *
 * @param array $f Filteri, vidi cko_news_query().
 * @return string
 */
function cko_render_news_grid( $f ) {
	$f     = wp_parse_args( $f, array( 'per_page' => 6, 'page' => 1, 'lang' => cko_lang(), 'project' => 0, 'kind' => '' ) );
	$query = cko_news_query( $f );
	if ( ! $query->have_posts() ) {
		return '<p class="empty-note">' . esc_html( cko_t( 'no_posts' ) ) . '</p>';
	}
	$html = '<div class="cko-news" data-page="1" data-per-page="' . esc_attr( $f['per_page'] ) . '" data-lang="' . esc_attr( $f['lang'] ) . '" data-project="' . esc_attr( $f['project'] ) . '" data-kind="' . esc_attr( $f['kind'] ) . '">';
	$html .= '<div class="news-grid">' . cko_render_news_cards( $query ) . '</div>';
	if ( $query->max_num_pages > 1 ) {
		$html .= '<button type="button" class="button cko-load-more">' . esc_html( cko_t( 'load_more' ) ) . '</button>';
	}
	return $html . '</div>';
}

add_shortcode(
	'cko_latest_news',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'posts_per_page' => 6 ), $atts, 'cko_latest_news' );
		return cko_render_news_grid( array( 'per_page' => max( 1, min( 24, absint( $atts['posts_per_page'] ) ) ) ) );
	}
);

add_action( 'wp_ajax_cko_load_more_posts', 'cko_ajax_load_more_posts' );
add_action( 'wp_ajax_nopriv_cko_load_more_posts', 'cko_ajax_load_more_posts' );
/** Još vesti. Samo čita objavljene postove, pa radi i na keširanim stranicama. */
function cko_ajax_load_more_posts() {
	// phpcs:disable WordPress.Security.NonceVerification
	$f = array(
		'page'     => isset( $_POST['page'] ) ? max( 1, absint( $_POST['page'] ) ) : 1,
		'per_page' => isset( $_POST['posts_per_page'] ) ? max( 1, min( 24, absint( $_POST['posts_per_page'] ) ) ) : 6,
		'lang'     => isset( $_POST['lang'] ) && 'en' === $_POST['lang'] ? 'en' : 'sr',
		'project'  => isset( $_POST['project'] ) ? absint( $_POST['project'] ) : 0,
		'kind'     => isset( $_POST['kind'] ) && 'blog' === $_POST['kind'] ? 'blog' : '',
	);
	// phpcs:enable
	$GLOBALS['cko_ajax_lang'] = $f['lang'];
	$query                    = cko_news_query( $f );
	wp_send_json_success(
		array(
			'html'     => cko_render_news_cards( $query ),
			'has_more' => $f['page'] < (int) $query->max_num_pages,
		)
	);
}
