<?php
/**
 * Header template.
 *
 * @package CkoTheme
 */

$cko_toggle = cko_get_language_toggle();
$cko_en     = 'EN' === $cko_toggle['current'];
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#040707">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#sadrzaj"><?php echo esc_html( cko_t( 'skip' ) ); ?></a>
<header class="site-header">
	<div class="container header-inner">
		<a class="site-logo" href="<?php echo esc_url( cko_home_url() ); ?>">
			<img src="<?php echo esc_url( CKO_THEME_URI . '/assets/images/logo-horizontal.png' ); ?>" width="917" height="286" alt="<?php echo esc_attr( 'KRITI.CKO, ' . cko_t( 'org' ) ); ?>">
		</a>
		<button class="menu-toggle" type="button" aria-label="<?php echo esc_attr( cko_t( 'open_menu' ) ); ?>" aria-expanded="false" aria-controls="site-nav"><span></span><span></span></button>
		<div class="header-nav" id="site-nav">
			<nav class="primary-nav" aria-label="<?php echo esc_attr( cko_t( 'main_nav' ) ); ?>">
				<?php cko_primary_menu(); ?>
			</nav>
			<a class="language-toggle" href="<?php echo esc_url( $cko_toggle['url'] ); ?>" hreflang="<?php echo esc_attr( strtolower( $cko_toggle['target'] ) ); ?>" aria-label="<?php echo esc_attr( cko_t( 'switch_lang' ) ); ?>">
				<span<?php echo $cko_en ? '' : ' class="is-current"'; ?>>SR</span><span<?php echo $cko_en ? ' class="is-current"' : ''; ?>>EN</span>
			</a>
		</div>
	</div>
</header>
<main class="site-main" id="sadrzaj">
