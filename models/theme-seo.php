<?php
/**
 * SEO: naslovi, opisi, slika za deljenje, jezici i podaci za Google.
 *
 * Kad je Yoast aktivan, samo dopunjava ono što u Yoastu nije ručno upisano.
 * Kad nije, sama tema ispisuje osnovne oznake.
 *
 * @package CkoTheme
 */

/** Arhiva projekata ili događaja: tip, ili prazno. */
function cko_current_archive() {
	foreach ( array( 'cko_project', 'cko_event' ) as $type ) {
		if ( is_post_type_archive( $type ) ) {
			return $type;
		}
	}
	return '';
}

/** Naslov za početnu i arhive; prazno ako ga određuje sadržaj. */
function cko_seo_title() {
	if ( cko_is_front() ) {
		return cko_t( 'org' ) . ' | KRITI.CKO';
	}
	$type = cko_current_archive();
	return $type ? cko_t( 'cko_project' === $type ? 'projects' : 'events' ) . ' | ' . cko_t( 'org' ) : '';
}

/** Opis stranice, iz postojećeg sadržaja. */
function cko_seo_description() {
	if ( cko_is_front() ) {
		$text = trim( (string) get_post_meta( get_queried_object_id(), 'cko_hero_text', true ) );
		return cko_t( 'org' ) . ', Niš. ' . ( $text ? $text : cko_t( 'fp_text' ) ) . ' ' . cko_t( 'seo_front' );
	}
	$type = cko_current_archive();
	if ( $type ) {
		return cko_t( 'cko_project' === $type ? 'seo_projects' : 'seo_events' );
	}
	if ( ! is_singular() ) {
		return '';
	}
	if ( cko_is_contact_page() ) {
		return cko_t( 'seo_contact' );
	}
	$post = get_queried_object();
	if ( has_shortcode( $post->post_content, 'cko_latest_news' ) ) {
		return cko_t( 'seo_news' );
	}
	$text = $post->post_excerpt ? $post->post_excerpt : $post->post_content;
	$text = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( strip_shortcodes( excerpt_remove_blocks( $text ) ) ), ENT_QUOTES, 'UTF-8' ) ) );
	if ( 'cko_event' === $post->post_type ) {
		$e    = cko_get_event( $post->ID );
		$text = trim( $e['when'] . ( $e['location'] ? ', ' . $e['location'] : '' ) . '. ' . $text );
	}
	if ( mb_strlen( $text ) <= 155 ) {
		return $text;
	}
	return rtrim( preg_replace( '/\s+\S*$/u', '', mb_substr( $text, 0, 154 ) ), ' ,.;:' ) . '…';
}

/** Slika za deljenje: istaknuta slika, a za početnu i ostalo slika sa logoom. */
function cko_seo_image() {
	if ( is_singular() && ! cko_is_front() && has_post_thumbnail( get_queried_object_id() ) ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id( get_queried_object_id() ), 'large' );
		if ( $src ) {
			return array( 'url' => $src[0], 'width' => $src[1], 'height' => $src[2] );
		}
	}
	return array( 'url' => CKO_THEME_URI . '/assets/images/deljenje.png', 'width' => 1200, 'height' => 630 );
}

/** Kanonska adresa arhiva; bez ovoga bi engleska arhiva pokazivala na srpsku. */
function cko_seo_canonical() {
	$type = cko_current_archive();
	return $type ? cko_archive_url( $type ) : '';
}

/** Stranice koje ne treba da budu u pretrazi. */
function cko_seo_noindex() {
	return is_author() || is_date() || ( is_post_type_archive( 'cko_event' ) && ! cko_get_events( true, 1 ) && ! cko_get_events( false, 1 ) );
}

/**
 * Da li je polje ručno upisano u Yoastu za ovu stranicu.
 *
 * @param string $key Yoast ključ.
 * @return bool
 */
function cko_yoast_has( $key ) {
	return is_singular() && '' !== trim( (string) get_post_meta( get_queried_object_id(), '_yoast_wpseo_' . $key, true ) );
}

// Dopuna Yoasta.
foreach ( array( 'wpseo_title', 'wpseo_opengraph_title' ) as $cko_hook ) {
	add_filter(
		$cko_hook,
		function ( $title ) {
			$own = cko_yoast_has( 'title' ) ? '' : cko_seo_title();
			return $own ? $own : $title;
		}
	);
}
foreach ( array( 'wpseo_metadesc', 'wpseo_opengraph_desc' ) as $cko_hook ) {
	add_filter(
		$cko_hook,
		function ( $desc ) {
			return cko_yoast_has( 'metadesc' ) || ( $desc && ! cko_is_front() ) ? $desc : cko_seo_description();
		}
	);
}
foreach ( array( 'wpseo_canonical', 'wpseo_opengraph_url' ) as $cko_hook ) {
	add_filter(
		$cko_hook,
		function ( $url ) {
			$own = cko_seo_canonical();
			return $own ? $own : $url;
		}
	);
}
add_filter(
	'wpseo_frontend_presentation',
	function ( $presentation ) {
		if ( ! cko_yoast_has( 'opengraph-image' ) ) {
			$presentation->open_graph_images = array( cko_seo_image() );
		}
		return $presentation;
	}
);
add_filter(
	'wpseo_og_locale',
	function () {
		return 'en' === cko_lang() ? 'en_GB' : 'sr_RS';
	}
);
add_filter(
	'wpseo_robots',
	function ( $robots ) {
		return cko_seo_noindex() ? 'noindex, follow' : $robots;
	}
);
add_filter(
	'wpseo_schema_webpage',
	function ( $data ) {
		$data['inLanguage'] = 'en' === cko_lang() ? 'en' : 'sr-Latn';
		return $data;
	}
);
add_filter(
	'wpseo_schema_organization',
	function ( $data ) {
		return array_merge( $data, cko_organization_data() );
	}
);

// Sitemap: bez stranica autora i bez praznih arhiva.
add_filter( 'wpseo_sitemap_exclude_author', '__return_empty_array' );
add_filter(
	'wpseo_sitemap_post_type_archive_link',
	function ( $link, $type ) {
		if ( ! in_array( $type, array( 'cko_project', 'cko_event' ), true ) ) {
			return $link;
		}
		$count = wp_count_posts( $type );
		return $count && $count->publish ? $link : false;
	},
	10,
	2
);
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( cko_seo_noindex() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);

/** Podaci o organizaciji. */
function cko_organization_data() {
	return array_filter(
		array(
			'name'          => 'Centar za kritičko obrazovanje',
			'alternateName' => array( 'KRITI.CKO', 'CKO', 'Centre for Critical Education' ),
			'sameAs'        => array_values( cko_social_links() ),
			'address'       => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Niš',
				'addressCountry'  => 'RS',
			),
		)
	);
}

add_action( 'wp_head', 'cko_seo_head', 2 );
/** Oznake u zaglavlju. */
function cko_seo_head() {
	if ( is_404() ) {
		return;
	}
	$type = cko_current_archive();
	if ( $type ) {
		foreach ( array( 'sr', 'en' ) as $lang ) {
			printf( '<link rel="alternate" hreflang="%s" href="%s">' . "\n", esc_attr( $lang ), esc_url( cko_archive_url( $type, $lang ) ) );
		}
	}

	if ( is_singular( 'cko_event' ) ) {
		$id = get_queried_object_id();
		$e  = cko_get_event( $id );
		if ( $e['date'] ) {
			$start = new DateTimeImmutable( $e['date'] . ' ' . ( $e['time'] ? $e['time'] : '00:00' ), cko_timezone() );
			cko_print_json_ld(
				array_filter(
					array(
						'@context'    => 'https://schema.org',
						'@type'       => 'Event',
						'name'        => wp_strip_all_tags( get_the_title( $id ) ),
						'startDate'   => $e['time'] ? $start->format( 'c' ) : $e['date'],
						'endDate'     => $e['end_date'],
						'description' => cko_seo_description(),
						'image'       => cko_seo_image()['url'],
						'url'         => get_permalink( $id ),
						'location'    => $e['location'] ? array( '@type' => 'Place', 'name' => $e['location'], 'address' => $e['location'] ) : '',
						'organizer'   => array( '@type' => 'Organization', 'name' => 'Centar za kritičko obrazovanje', 'url' => home_url( '/' ) ),
					)
				)
			);
		}
	}

	if ( defined( 'WPSEO_VERSION' ) ) {
		return;
	}
	$desc  = cko_seo_description();
	$image = cko_seo_image();
	$url   = cko_seo_canonical();
	if ( $url ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	$og = array(
		'og:type'         => is_singular( 'post' ) ? 'article' : 'website',
		'og:locale'       => 'en' === cko_lang() ? 'en_GB' : 'sr_RS',
		'og:site_name'    => cko_t( 'org' ),
		'og:title'        => wp_get_document_title(),
		'og:description'  => $desc,
		'og:url'          => $url ? $url : ( is_singular() ? get_permalink( get_queried_object_id() ) : '' ),
		'og:image'        => $image['url'],
		'og:image:width'  => $image['width'],
		'og:image:height' => $image['height'],
	);
	foreach ( array_filter( $og ) as $property => $content ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	if ( cko_is_front() ) {
		cko_print_json_ld( array( '@context' => 'https://schema.org', '@type' => 'Organization', 'url' => home_url( '/' ), 'logo' => CKO_THEME_URI . '/assets/images/ikonica.png' ) + cko_organization_data() );
	}
}

/**
 * Ispis JSON-LD.
 *
 * @param array $data Podaci.
 */
function cko_print_json_ld( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}

add_action( 'template_redirect', 'cko_hide_empty_projects' );
/** Dok nema projekata, stranica sa spiskom vodi na početnu. */
function cko_hide_empty_projects() {
	if ( is_post_type_archive( 'cko_project' ) && ! is_feed() && ! cko_get_projects() ) {
		wp_safe_redirect( cko_home_url(), 302 );
		exit;
	}
}

add_action( 'template_redirect', 'cko_redirect_old_pages' );
/**
 * Stare adrese koje Google još pamti vode na početnu, trajno (301).
 *
 * Važi samo dok adresa ne postoji: ako se sadržaj ponovo objavi, prikazuje se on.
 */
function cko_redirect_old_pages() {
	if ( is_404() ) {
		$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );
		$old  = array( 'underground', 'underground-vesti', 'underground-en', 'niski-alternativni-blog', 'hello-world', 'category/niski-alternativni-blog' );
		if ( in_array( $path, $old, true ) ) {
			wp_safe_redirect( cko_home_url( 'underground-en' === $path ? 'en' : 'sr' ), 301 );
			exit;
		}
	} elseif ( ( is_category() || is_tag() ) && ! have_posts() && ! is_paged() ) {
		// Prazna kategorija: privremeno, jer može opet da dobije postove. Ukinuti blog: trajno.
		wp_safe_redirect( home_url( '/' ), is_category( 'niski-alternativni-blog' ) ? 301 : 302 );
		exit;
	}
}
