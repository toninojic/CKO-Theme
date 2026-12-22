<?php
/**
 * Theme setup and support registration.
 *
 * @package CkoTheme
 */

if ( ! function_exists( 'cko_theme_setup' ) ) {
	/**
	 * Register theme supports.
	 */
	function cko_theme_setup() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );
		add_theme_support(
			'editor-color-palette',
			array(
				array( 'name' => 'Roze', 'slug' => 'roze', 'color' => '#da7fb4' ),
				array( 'name' => 'Narandžasta', 'slug' => 'narandzasta', 'color' => '#f04e23' ),
				array( 'name' => 'Crna', 'slug' => 'crna', 'color' => '#040707' ),
				array( 'name' => 'Bela', 'slug' => 'bela', 'color' => '#ffffff' ),
			)
		);
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

		register_nav_menus(
			array(
				'primary'    => 'Glavni meni (srpski)',
				'primary_en' => 'Glavni meni (engleski)',
			)
		);
	}
}
add_action( 'after_setup_theme', 'cko_theme_setup' );

if ( ! function_exists( 'cko_register_sidebars' ) ) {
	/**
	 * Register widget areas. ID-jevi footer-1/2/3 nose postojeći sadržaj sa live sajta.
	 */
	function cko_register_sidebars() {
		foreach ( array( '' => 'srpski', 'en-' => 'engleski' ) as $prefix => $label ) {
			for ( $i = 1; $i <= 3; $i++ ) {
				register_sidebar(
					array(
						'name'          => sprintf( 'Footer %1$d (%2$s)', $i, $label ),
						'id'            => 'footer-' . $prefix . $i,
						'description'   => 'Dodatni tekst ili linkovi u dnu sajta. Ako je prazno, kolona se ne prikazuje.',
						'before_widget' => '<section class="footer-widget">',
						'after_widget'  => '</section>',
						'before_title'  => '<h3 class="footer-title">',
						'after_title'   => '</h3>',
					)
				);
			}
		}
	}
}
add_action( 'widgets_init', 'cko_register_sidebars' );

// Stara ljubičasta ikonica se menja novom dok neko u adminu ne postavi drugu.
add_filter(
	'get_site_icon_url',
	function ( $url ) {
		return ( ! $url || false !== strpos( $url, 'ljub-bedz' ) ) ? CKO_THEME_URI . '/assets/images/ikonica.png' : $url;
	}
);
