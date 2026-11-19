<?php
/**
 * Header: announcement bar, navigation, icon sprite.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$bx_hero   = is_front_page();
$bx_word   = (int) bx_g( 'brand', 'logo_word' );
$bx_announce = (string) bx_g( 'header', 'announce' );
$bx_home   = home_url( '/' );
$bx_fb_l   = array( __( 'Shop', 'byraluxe' ) => bx_url( 'shop' ), __( 'Our Story', 'byraluxe' ) => bx_url( 'story' ), __( 'Ingredients', 'byraluxe' ) => bx_url( 'ingredients' ) );
$bx_fb_r   = array( __( 'Ritual', 'byraluxe' ) => $bx_home . '#ritual', __( 'FAQs', 'byraluxe' ) => $bx_home . '#faq', __( 'Contact', 'byraluxe' ) => bx_url( 'contact' ) );
$bx_fb_m   = array( __( 'Home', 'byraluxe' ) => $bx_home ) + $bx_fb_l + $bx_fb_r + array( __( 'My Account', 'byraluxe' ) => bx_url( 'account' ) );
$bx_logo   = static function ( $loading = '' ) use ( $bx_word ) {
	$img = $bx_word ? bx_img( $bx_word, array( 'alt' => get_bloginfo( 'name' ), 'loading' => false, 'no-srcset' => true ) ) : '';
	return $img ? $img : '<span class="brand__text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
};
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php readfile( BX_DIR . '/assets/icons.svg' ); // phpcs:ignore ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'byraluxe' ); ?></a>
<?php if ( $bx_announce ) : ?>
<div class="announce" role="region" aria-label="<?php esc_attr_e( 'Announcement', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-sparkle' ); // phpcs:ignore ?><span><?php echo esc_html( $bx_announce ); ?></span><?php echo bx_icon( 'i-sparkle' ); // phpcs:ignore ?></div>
<?php endif; ?>
<header class="site-header<?php echo $bx_hero ? ' is-over' : ''; ?>" id="top">
	<div class="wrap site-header__in">
		<nav class="nav" aria-label="<?php esc_attr_e( 'Primary', 'byraluxe' ); ?>"><?php bx_menu( 'primary_left', 'BX_Walker_Plain', '%3$s', $bx_fb_l ); ?></nav>
		<a class="brand" href="<?php echo esc_url( $bx_home ); ?>" aria-label="<?php esc_attr_e( 'Byraluxe home', 'byraluxe' ); ?>"><?php echo $bx_logo(); // phpcs:ignore ?></a>
		<div class="hright">
			<nav class="nav" aria-label="<?php esc_attr_e( 'Secondary', 'byraluxe' ); ?>"><?php bx_menu( 'primary_right', 'BX_Walker_Plain', '%3$s', $bx_fb_r ); ?></nav>
			<div class="header-icons">
				<button class="icon-btn" type="button" data-open-search aria-label="<?php esc_attr_e( 'Search', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-search' ); // phpcs:ignore ?></button>
				<a class="icon-btn" href="<?php echo esc_url( bx_url( 'account' ) ); ?>" aria-label="<?php esc_attr_e( 'My account', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-user' ); // phpcs:ignore ?></a>
				<a class="icon-btn" href="<?php echo esc_url( bx_url( 'cart' ) ); ?>" data-open-cart aria-label="<?php esc_attr_e( 'Open bag, 0 items', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-bag' ); // phpcs:ignore ?><span class="bag-count" aria-hidden="true">0</span></a>
				<button class="icon-btn menu-btn" type="button" data-menu aria-label="<?php esc_attr_e( 'Open menu', 'byraluxe' ); ?>" aria-expanded="false" aria-controls="mobile-menu"><?php echo bx_icon( 'i-menu' ); // phpcs:ignore ?></button>
			</div>
		</div>
	</div>
</header>
<div class="mobile-menu" id="mobile-menu" aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'byraluxe' ); ?>">
	<div class="mobile-menu__top"><?php echo $bx_logo(); // phpcs:ignore ?><button class="icon-btn" type="button" data-menu-close aria-label="<?php esc_attr_e( 'Close menu', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-close' ); // phpcs:ignore ?></button></div>
	<nav aria-label="<?php esc_attr_e( 'Mobile', 'byraluxe' ); ?>"><?php bx_menu( 'mobile', 'BX_Walker_Mobile', '%3$s', $bx_fb_m ); ?></nav>
	<div class="mobile-menu__foot"><?php echo bx_icon( 'i-sparkles' ); // phpcs:ignore ?><span class="small-caps"><?php echo esc_html( (string) bx_g( 'header', 'mobile_foot' ) ); ?></span></div>
</div>
<main id="main">
