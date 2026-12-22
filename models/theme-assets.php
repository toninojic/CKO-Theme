<?php
/**
 * Enqueue theme styles/scripts.
 *
 * @package CkoTheme
 */

if ( ! function_exists( 'cko_enqueue_assets' ) ) {
	/**
	 * Enqueue modular CSS and basic JS.
	 */
	function cko_enqueue_assets() {
		$css_files = array(
			'fonts'      => '/assets/css/fonts.css',
			'base'       => '/assets/css/base.css',
			'components' => '/assets/css/components.css',
		);

		foreach ( $css_files as $handle => $path ) {
			wp_enqueue_style(
				'cko-' . $handle,
				CKO_THEME_URI . $path,
				array(),
				CKO_THEME_VERSION
			);
		}

		wp_enqueue_script(
			'cko-theme-js',
			CKO_THEME_URI . '/assets/js/theme.js',
			array(),
			CKO_THEME_VERSION,
			true
		);

		wp_localize_script(
			'cko-theme-js',
			'ckoTheme',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'text'    => array(
					'openMenu'  => cko_t( 'open_menu' ),
					'closeMenu' => cko_t( 'close_menu' ),
					'loadMore'  => cko_t( 'load_more' ),
					'loading'   => cko_t( 'loading' ),
					'pause'     => cko_t( 'pause' ),
					'play'      => cko_t( 'play' ),
				),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'cko_enqueue_assets' );
