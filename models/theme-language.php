<?php
/**
 * Srpski / engleski: jezik sadržaja, tekstovi teme, prekidač jezika.
 *
 * @package CkoTheme
 */

/** Tipovi sadržaja koji imaju jezik i prevod. */
function cko_translatable_types() {
	return array( 'page', 'post', 'cko_project', 'cko_event' );
}

/**
 * Tekst teme na jeziku stranice.
 *
 * @param string $key  Ključ.
 * @param string $lang sr|en, podrazumevano jezik stranice.
 * @return string
 */
function cko_t( $key, $lang = '' ) {
	static $strings = null;
	if ( null === $strings ) {
		$strings = array(
			'home'             => array( 'O nama', 'About us' ),
			'news'             => array( 'Vesti', 'News' ),
			'projects'         => array( 'Projekti', 'Projects' ),
			'events'           => array( 'Događaji', 'Events' ),
			'contact'          => array( 'Kontakt', 'Contact' ),
			'skip'             => array( 'Pređi na sadržaj', 'Skip to content' ),
			'main_nav'         => array( 'Glavna navigacija', 'Main navigation' ),
			'page_nav'         => array( 'Sadržaj stranice', 'On this page' ),
			'open_menu'        => array( 'Otvori meni', 'Open menu' ),
			'close_menu'       => array( 'Zatvori meni', 'Close menu' ),
			'switch_lang'      => array( 'Switch to English', 'Prebaci na srpski' ),
			'read_more'        => array( 'Pročitaj više', 'Read more' ),
			'load_more'        => array( 'Prikaži još', 'Show more' ),
			'loading'          => array( 'Učitavam…', 'Loading…' ),
			'all_news'         => array( 'Sve vesti', 'All news' ),
			'all_events'       => array( 'Svi događaji', 'All events' ),
			'no_posts'         => array( 'Još nema objava.', 'Nothing published here yet.' ),
			'upcoming'         => array( 'Najava događaja', 'Upcoming events' ),
			'past'             => array( 'Prošli događaji', 'Past events' ),
			'no_events'        => array( 'Trenutno nema najavljenih događaja. Prati nas na mrežama da saznaš za sledeći.', 'No events are planned right now. Follow us to hear about the next one.' ),
			'no_projects'      => array( 'Uskoro predstavljamo nove projekte.', 'New projects are coming soon.' ),
			'sign_up'          => array( 'Prijavi se', 'Sign up' ),
			'event_over'       => array( 'Ovaj događaj je završen.', 'This event has ended.' ),
			'when'             => array( 'Kada', 'When' ),
			'where'            => array( 'Gde', 'Where' ),
			'at'               => array( 'u', 'at' ),
			'about_project'    => array( 'O projektu', 'About the project' ),
			'notices'          => array( 'Obaveštenja', 'Notices' ),
			'notice'           => array( 'Obaveštenje', 'Notice' ),
			'project_blog'     => array( 'Blog projekta', 'Project blog' ),
			'finished'         => array( 'Završen projekat', 'Finished project' ),
			'view_project'     => array( 'Pogledaj projekat', 'View project' ),
			'back_news'        => array( 'Nazad na vesti', 'Back to news' ),
			'follow'           => array( 'Prati nas', 'Follow us' ),
			'name'             => array( 'Ime', 'Name' ),
			'email'            => array( 'Email', 'Email' ),
			'phone'            => array( 'Telefon', 'Phone' ),
			'message'          => array( 'Poruka', 'Message' ),
			'send'             => array( 'Pošalji poruku', 'Send message' ),
			'write_us'         => array( 'Piši nam', 'Write to us' ),
			'form_ok'          => array( 'Poruka je poslata. Javljamo ti se uskoro.', 'Message sent. We will get back to you soon.' ),
			'form_invalid'     => array( 'Poruka nije poslata. Upiši ime, ispravnu email adresu i poruku, pa pošalji ponovo.', 'Message not sent. Enter your name, a valid email address and a message, then send it again.' ),
			'form_fail'        => array( 'Poruka nije poslata zbog greške na serveru. Pokušaj ponovo malo kasnije.', 'Message not sent because of a server error. Try again a little later.' ),
			'form_wait'        => array( 'Poslato je previše poruka za kratko vreme. Pokušaj ponovo za sat vremena.', 'Too many messages were sent in a short time. Try again in an hour.' ),
			'not_found'        => array( 'Ova stranica ne postoji', 'This page does not exist' ),
			'not_found_text'   => array( 'Možda je premeštena ili je adresa pogrešno upisana.', 'It may have moved, or the address was typed incorrectly.' ),
			'to_home'          => array( 'Idi na početnu', 'Go to the home page' ),
			'show_slide'       => array( 'Prikaži sliku %d', 'Show image %d' ),
			'pause'            => array( 'Pauziraj slike', 'Pause images' ),
			'play'             => array( 'Pokreni slike', 'Play images' ),
			'org'              => array( 'Centar za kritičko obrazovanje', 'Centre for Critical Education' ),
			'cookies'          => array( 'Kolačići', 'Cookies' ),
			'cookies_text'     => array( 'Koristimo Google Analytics da vidimo koje stranice se čitaju. Kolačiće postavlja samo ako prihvatiš, a sajt radi i bez njih.', 'We use Google Analytics to see which pages are read. It sets cookies only if you accept, and the site works without them.' ),
			'cookies_yes'      => array( 'Prihvatam', 'Accept' ),
			'cookies_no'       => array( 'Ne prihvatam', 'Decline' ),
			'privacy'          => array( 'Politika privatnosti', 'Privacy policy' ),
			'seo_front'        => array( 'Radionice, tribine, svirke, izložbe i obrazovni programi.', 'Workshops, panels, gigs, exhibitions and educational programmes.' ),
			'seo_projects'     => array( 'Projekti Centra za kritičko obrazovanje iz Niša, sa obaveštenjima i blogom svakog projekta.', 'Projects by the Centre for Critical Education in Niš, each with its own notices and blog.' ),
			'seo_events'       => array( 'Najavljeni i prošli događaji Centra za kritičko obrazovanje iz Niša.', 'Upcoming and past events by the Centre for Critical Education in Niš.' ),
			'seo_news'         => array( 'Vesti, obaveštenja i blog Centra za kritičko obrazovanje iz Niša.', 'News, notices and blog posts from the Centre for Critical Education in Niš.' ),
			'seo_contact'      => array( 'Kontakt Centra za kritičko obrazovanje iz Niša: forma za poruke i društvene mreže.', 'Contact the Centre for Critical Education in Niš: message form and social media.' ),
			// Početna, kada polje u adminu nije popunjeno.
			'fp_kicker'        => array( '', 'Niš, Serbia' ),
			'fp_title'         => array( 'Centar za kritičko obrazovanje', 'Centre for Critical Education' ),
			'fp_text'          => array( 'Obrazovanje i kultura za pravednije društvo!', 'Education and culture for a fairer society!' ),
			'fp_cta'           => array( 'Pridruži se', 'Join us' ),
			'fp_impact'        => array( 'Šta smo do sada uradili?', 'What have we done so far?' ),
			'fp_news'          => array( 'Poslednje vesti', 'Latest news' ),
			'fp_cta_title'     => array( 'Pridruži nam se', 'Join us' ),
			'fp_cta_text'      => array( 'Imaš ideju, pitanje ili želiš da učestvuješ? Piši nam.', 'Have an idea, a question, or want to take part? Write to us.' ),
			'fp_cta_button'    => array( 'Piši nam', 'Write to us' ),
			'fp_impact_0_title' => array( '', 'We have held over' ),
			'fp_impact_0_description' => array( '', 'events: workshops, talks, panels, gigs, exhibitions and educational programmes.' ),
			'fp_impact_1_title' => array( '', 'Our content reaches over' ),
			'fp_impact_1_description' => array( '', 'people on social media.' ),
			'fp_impact_2_title' => array( '', 'We have worked directly with over' ),
			'fp_impact_2_description' => array( '', 'young people from Niš and across the Western Balkans.' ),
		);
	}
	$lang = $lang ? $lang : cko_lang();
	return isset( $strings[ $key ] ) ? $strings[ $key ][ 'en' === $lang ? 1 : 0 ] : '';
}

/**
 * Jezik jednog sadržaja.
 *
 * @param int $post_id ID.
 * @return string sr|en
 */
function cko_get_page_language( $post_id ) {
	$lang = (string) get_post_meta( $post_id, 'cko_page_language', true );
	if ( in_array( $lang, array( 'sr', 'en' ), true ) ) {
		return $lang;
	}
	$slug = (string) get_post_field( 'post_name', $post_id );
	return ( 'english' === $slug || '-en' === substr( $slug, -3 ) ) ? 'en' : 'sr';
}

/** Jezik trenutne stranice. */
function cko_lang() {
	if ( wp_doing_ajax() ) {
		return isset( $GLOBALS['cko_ajax_lang'] ) ? $GLOBALS['cko_ajax_lang'] : 'sr';
	}
	if ( ! did_action( 'wp' ) ) {
		return 'sr';
	}
	if ( is_singular( cko_translatable_types() ) ) {
		return cko_get_page_language( get_queried_object_id() );
	}
	return 'en' === get_query_var( 'cko_lang' ) ? 'en' : 'sr';
}

/**
 * Objavljen prevod sadržaja (0 ako ga nema).
 *
 * @param int $post_id ID.
 * @return int
 */
function cko_get_translation_id( $post_id ) {
	$alt = absint( get_post_meta( $post_id, 'cko_alt_lang_page_id', true ) );
	if ( ! $alt ) {
		$linked = get_posts(
			array(
				'post_type'      => cko_translatable_types(),
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => 'cko_alt_lang_page_id',
				'meta_value'     => $post_id,
			)
		);
		$alt = $linked ? (int) $linked[0] : 0;
	}
	return ( $alt && 'publish' === get_post_status( $alt ) && cko_get_page_language( $alt ) !== cko_get_page_language( $post_id ) ) ? $alt : 0;
}

/**
 * Početna strana na jeziku.
 *
 * @param string $lang sr|en.
 * @return string
 */
function cko_home_url( $lang = '' ) {
	$lang = $lang ? $lang : cko_lang();
	if ( 'en' === $lang ) {
		$en = cko_get_translation_id( (int) get_option( 'page_on_front' ) );
		if ( $en ) {
			return get_permalink( $en );
		}
	}
	return home_url( '/' );
}

/**
 * Stranica po slugu, na jeziku stranice.
 *
 * @param string $slug Slug srpske stranice.
 * @param string $lang sr|en.
 * @return string
 */
function cko_page_url( $slug, $lang = '' ) {
	$lang = $lang ? $lang : cko_lang();
	$page = get_page_by_path( $slug );
	if ( ! $page || 'publish' !== $page->post_status ) {
		return '';
	}
	if ( 'en' === $lang ) {
		$en = cko_get_translation_id( $page->ID );
		return $en ? get_permalink( $en ) : '';
	}
	return get_permalink( $page );
}

/**
 * Arhiva projekata ili događaja na jeziku.
 *
 * @param string $type Tip sadržaja.
 * @param string $lang sr|en.
 * @return string
 */
function cko_archive_url( $type, $lang = '' ) {
	$lang = $lang ? $lang : cko_lang();
	if ( 'en' === $lang ) {
		return home_url( 'cko_project' === $type ? '/en/projects/' : '/en/events/' );
	}
	return (string) get_post_type_archive_link( $type );
}

/** Da li je ovo početna (srpska ili njen engleski prevod). */
function cko_is_front() {
	return is_front_page() || ( is_page() && 'en' === cko_lang() && get_queried_object_id() === cko_get_translation_id( (int) get_option( 'page_on_front' ) ) );
}

/** Podaci za prekidač jezika. */
function cko_get_language_toggle() {
	$lang  = cko_lang();
	$other = 'en' === $lang ? 'sr' : 'en';
	$url   = cko_home_url( $other );

	if ( is_singular( cko_translatable_types() ) ) {
		$alt  = cko_get_translation_id( get_queried_object_id() );
		$type = get_post_type();
		if ( $alt ) {
			$url = 'sr' === $other && (int) get_option( 'page_on_front' ) === $alt ? home_url( '/' ) : get_permalink( $alt );
		} elseif ( in_array( $type, array( 'cko_project', 'cko_event' ), true ) ) {
			$url = cko_archive_url( $type, $other );
		} elseif ( 'post' === $type && cko_page_url( 'vesti', $other ) ) {
			$url = cko_page_url( 'vesti', $other );
		}
	} elseif ( is_post_type_archive( array( 'cko_project', 'cko_event' ) ) ) {
		$url = cko_archive_url( is_post_type_archive( 'cko_project' ) ? 'cko_project' : 'cko_event', $other );
	}

	return array(
		'current' => strtoupper( $lang ),
		'target'  => strtoupper( $other ),
		'url'     => $url,
	);
}

/**
 * Uslov za upit: samo sadržaj na jeziku. Sadržaj bez oznake je srpski.
 *
 * @param string $lang sr|en.
 * @return array
 */
function cko_lang_meta_query( $lang = '' ) {
	$lang = $lang ? $lang : cko_lang();
	if ( 'en' === $lang ) {
		return array(
			'key'   => 'cko_page_language',
			'value' => 'en',
		);
	}
	return array(
		'relation' => 'OR',
		array(
			'key'     => 'cko_page_language',
			'compare' => 'NOT EXISTS',
		),
		array(
			'key'     => 'cko_page_language',
			'value'   => 'en',
			'compare' => '!=',
		),
	);
}

/**
 * Datum ispisan na jeziku stranice.
 *
 * @param string $ymd    YYYY-MM-DD.
 * @param bool   $year   Sa godinom.
 * @return string
 */
function cko_format_date( $ymd, $year = true ) {
	$p = array_map( 'intval', explode( '-', $ymd ) );
	if ( 3 !== count( $p ) || ! checkdate( $p[1], $p[2], $p[0] ) ) {
		return '';
	}
	$month = cko_month_name( $p[1] );
	return 'en' === cko_lang()
		? $p[2] . ' ' . $month . ( $year ? ' ' . $p[0] : '' )
		: $p[2] . '. ' . $month . ( $year ? ' ' . $p[0] . '.' : '' );
}

/**
 * Ime meseca.
 *
 * @param int $m 1-12.
 * @return string
 */
function cko_month_name( $m ) {
	$sr = array( 'januar', 'februar', 'mart', 'april', 'maj', 'jun', 'jul', 'avgust', 'septembar', 'oktobar', 'novembar', 'decembar' );
	$en = array( 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December' );
	return 'en' === cko_lang() ? $en[ $m - 1 ] : $sr[ $m - 1 ];
}

add_filter(
	'language_attributes',
	function ( $output ) {
		return is_admin() ? $output : preg_replace( '/lang="[^"]*"/', 'lang="' . ( 'en' === cko_lang() ? 'en' : 'sr-Latn' ) . '"', $output );
	}
);

add_action(
	'wp_head',
	function () {
		if ( ! is_singular( cko_translatable_types() ) ) {
			return;
		}
		$id  = get_queried_object_id();
		$alt = cko_get_translation_id( $id );
		if ( ! $alt ) {
			return;
		}
		foreach ( array( $id, $alt ) as $one ) {
			printf( '<link rel="alternate" hreflang="%s" href="%s">' . "\n", esc_attr( 'en' === cko_get_page_language( $one ) ? 'en' : 'sr' ), esc_url( get_permalink( $one ) ) );
		}
	}
);

// Naslov u kartici browsera na engleskim stranicama.
add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( is_404() ) {
			$parts['title'] = cko_t( 'not_found' );
		} elseif ( cko_is_front() ) {
			return array( 'title' => cko_t( 'org' ), 'tagline' => 'KRITI.CKO' );
		} elseif ( is_post_type_archive( array( 'cko_project', 'cko_event' ) ) ) {
			$parts['title'] = cko_t( is_post_type_archive( 'cko_project' ) ? 'projects' : 'events' );
		}
		if ( 'en' === cko_lang() && isset( $parts['site'] ) ) {
			$parts['site'] = cko_t( 'org' );
		}
		return $parts;
	}
);
