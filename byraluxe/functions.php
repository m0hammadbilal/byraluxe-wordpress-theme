<?php
/**
 * Byraluxe theme bootstrap.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BX_VER', '1.0.0' );
define( 'BX_DIR', get_template_directory() );
define( 'BX_URI', get_template_directory_uri() );

require_once BX_DIR . '/inc/helpers.php';
require_once BX_DIR . '/inc/content-types.php';
require_once BX_DIR . '/inc/fields.php';
require_once BX_DIR . '/inc/woo.php';
require_once BX_DIR . '/inc/setup.php';

/**
 * Theme supports and menus.
 */
function bx_after_setup_theme() {
	load_theme_textdomain( 'byraluxe', BX_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus(
		array(
			'primary_left'   => __( 'Primary left', 'byraluxe' ),
			'primary_right'  => __( 'Primary right', 'byraluxe' ),
			'mobile'         => __( 'Mobile menu', 'byraluxe' ),
			'footer_shop'    => __( 'Footer: Shop', 'byraluxe' ),
			'footer_explore' => __( 'Footer: Explore', 'byraluxe' ),
			'footer_care'    => __( 'Footer: Customer care', 'byraluxe' ),
		)
	);
}
add_action( 'after_setup_theme', 'bx_after_setup_theme' );

/**
 * Front-end assets.
 */
function bx_enqueue() {
	$a = BX_URI . '/assets';
	$d = BX_DIR . '/assets';
	$v = function ( $rel ) use ( $d ) {
		$f = $d . $rel;
		return file_exists( $f ) ? (string) filemtime( $f ) : BX_VER;
	};
	wp_enqueue_style( 'bx-fonts', $a . '/css/fonts.css', array(), $v( '/css/fonts.css' ) );
	wp_enqueue_style( 'bx-base', $a . '/css/base.css', array( 'bx-fonts' ), $v( '/css/base.css' ) );
	wp_enqueue_style( 'bx-home', $a . '/css/home.css', array( 'bx-base' ), $v( '/css/home.css' ) );
	wp_enqueue_style( 'bx-pages', $a . '/css/pages.css', array( 'bx-home' ), $v( '/css/pages.css' ) );
	wp_enqueue_style( 'bx-woo', $a . '/css/woocommerce.css', array( 'bx-pages' ), $v( '/css/woocommerce.css' ) );

	$defer = array( 'strategy' => 'defer', 'in_footer' => true );
	wp_enqueue_script( 'bx-gsap', $a . '/vendor/gsap.min.js', array(), '3.12.5', $defer );
	wp_enqueue_script( 'bx-scrolltrigger', $a . '/vendor/ScrollTrigger.min.js', array( 'bx-gsap' ), '3.12.5', $defer );
	wp_enqueue_script( 'bx-lenis', $a . '/vendor/lenis.min.js', array(), '1.1.13', $defer );
	wp_enqueue_script( 'bx-store', $a . '/js/store.js', array(), $v( '/js/store.js' ), $defer );
	wp_enqueue_script( 'bx-app', $a . '/js/app.js', array( 'bx-gsap', 'bx-scrolltrigger', 'bx-lenis', 'bx-store' ), $v( '/js/app.js' ), $defer );

	wp_add_inline_script( 'bx-store', bx_js_config(), 'before' );
}
add_action( 'wp_enqueue_scripts', 'bx_enqueue' );

/**
 * Early inline script: hero intro gate, font preloads, favicon fallbacks.
 */
function bx_head() {
	$f = BX_URI . '/assets/fonts/';
	echo '<meta name="theme-color" content="#080808">' . "\n";
	foreach ( array( 'CormorantGaramond-normal-300.woff2', 'CormorantGaramond-italic-300.woff2', 'Jost-normal-300.woff2' ) as $font ) {
		echo '<link rel="preload" href="' . esc_url( $f . $font ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
	echo "<script>document.documentElement.className+=' js'+(matchMedia('(prefers-reduced-motion: reduce)').matches?'':' hero-intro');setTimeout(function(){document.documentElement.classList.remove('hero-intro')},6000)</script>\n";
	bx_social_meta();
}
add_action( 'wp_head', 'bx_head', 1 );

/**
 * Body classes: the home page header sits over the hero.
 */
function bx_body_class( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'has-hero';
	}
	return $classes;
}
add_filter( 'body_class', 'bx_body_class' );

/**
 * Word-split headings on the server (same markup the script used to create, so no layout shift).
 */
function bx_split_all( $html ) {
	if ( false === strpos( $html, 'data-split' ) && false === strpos( $html, 'data-gsplit' ) ) {
		return $html;
	}
	$out_html = preg_replace_callback(
		'/<(h1|h2|h3|p)\b([^>]*\bdata-g?split\b[^>]*)>([\s\S]*?)<\/\1>/',
		function ( $m ) {
			$i     = 0;
			$parts = preg_split( '/(<[^>]+>)/', $m[3], -1, PREG_SPLIT_DELIM_CAPTURE );
			$out   = '';
			foreach ( $parts as $seg ) {
				if ( '' !== $seg && '<' === $seg[0] ) {
					$out .= $seg;
					continue;
				}
				foreach ( preg_split( '/(\s+)/', $seg, -1, PREG_SPLIT_DELIM_CAPTURE ) as $t ) {
					if ( '' === $t ) {
						continue;
					}
					if ( preg_match( '/^\s+$/', $t ) ) {
						$out .= ' ';
					} else {
						$out .= '<span class="w"><span style="--i:' . ( $i++ ) . '">' . $t . '</span></span>';
					}
				}
			}
			return '<' . $m[1] . $m[2] . '>' . $out . '</' . $m[1] . '>';
		},
		$html
	);
	return null === $out_html ? $html : $out_html;
}
function bx_start_buffer() {
	if ( ! is_admin() && ! wp_doing_ajax() && ! is_feed() ) {
		ob_start( 'bx_split_all' );
	}
}
add_action( 'template_redirect', 'bx_start_buffer', 0 );
