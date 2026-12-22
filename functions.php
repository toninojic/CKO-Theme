<?php
/**
 * Theme bootstrap.
 *
 * @package CkoTheme
 */

define( 'CKO_THEME_VERSION', '2.1.5' );
define( 'CKO_THEME_DIR', get_template_directory() );
define( 'CKO_THEME_URI', get_template_directory_uri() );

$cko_files = array(
	'models/theme-language',
	'models/theme-content-types',
	'models/theme-support',
	'models/theme-assets',
	'models/theme-helpers',
	'models/theme-settings',
	'models/theme-shortcodes',
	'models/theme-page-meta',
	'models/theme-post-meta',
	'models/theme-admin',
	'models/theme-contact',
	'models/theme-seo',
	'models/theme-consent',
	'controllers/front-page-controller',
	'controllers/page-controller',
	'controllers/blog-controller',
);
foreach ( $cko_files as $cko_file ) {
	require_once CKO_THEME_DIR . '/' . $cko_file . '.php';
}
