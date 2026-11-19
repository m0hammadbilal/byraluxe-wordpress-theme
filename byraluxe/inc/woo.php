<?php
/**
 * WooCommerce integration: drawer/quick-view AJAX, product data for scripts, store filters.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BX_MAX_QTY = 20;

/**
 * Product data the scripts need (quick view, search suggestions). No secrets.
 */
function bx_products_js() {
	$out = array();
	foreach ( bx_all_products() as $id ) {
		$d = bx_prod( $id );
		if ( ! $d ) {
			continue;
		}
		$variants = null;
		if ( $d['variants'] ) {
			$variants = array();
			foreach ( $d['variants'] as $v ) {
				$variants[] = array( 'id' => $v['id'], 'label' => $v['label'], 'note' => $v['note'], 'vid' => $v['vid'], 'stock' => $v['stock'] );
			}
		}
		$out[ $d['slug'] ] = array(
			'id'       => $d['slug'],
			'pid'      => $d['id'],
			'name'     => $d['name'],
			'price'    => $d['price'],
			'money'    => bx_money( $d['price'] ),
			'size'     => $d['size'],
			'short'    => $d['short'],
			'lead'     => $d['lead'],
			'tagline'  => $d['tagline'],
			'img'      => bx_img_url( $d['img'] ),
			'alt'      => (string) get_post_meta( $d['img'], '_wp_attachment_image_alt', true ),
			'url'      => $d['url'],
			'stock'    => $d['in_stock'],
			'variants' => $variants,
		);
	}
	return $out;
}

/**
 * window.BX configuration, printed before the store script.
 */
function bx_js_config() {
	$woo = class_exists( 'WooCommerce' );
	$cfg = array(
		'home'     => home_url( '/' ),
		'wc'       => $woo ? WC_AJAX::get_endpoint( '%%endpoint%%' ) : '',
		'nonce'    => wp_create_nonce( 'bx_cart' ),
		'cart'     => bx_url( 'cart' ),
		'checkout' => bx_url( 'checkout' ),
		'shop'     => bx_url( 'shop' ),
		'max'      => BX_MAX_QTY,
		'products' => $woo ? (object) bx_products_js() : (object) array(),
		'labels'   => array(
			'bagEmptyTitle'  => (string) ( bx_g( 'labels', 'bag_empty_title' ) ?: 'Your bag is empty' ),
			'bagEmptyText'   => (string) ( bx_g( 'labels', 'bag_empty_text' ) ?: '' ),
			'bagEmptyButton' => (string) ( bx_g( 'labels', 'bag_empty_button' ) ?: 'Shop the collection' ),
			'addLabel'       => (string) ( bx_g( 'labels', 'add_label' ) ?: 'Add to bag' ),
			'qvMore'         => (string) ( bx_g( 'labels', 'qv_more' ) ?: 'Full details' ),
		),
	);
	return 'window.BX=' . wp_json_encode( $cfg ) . ';';
}

/**
 * Cart payload shared by the drawer and cart widgets.
 */
function bx_cart_payload() {
	$lines = array();
	$count = 0;
	$sub   = 0;
	if ( function_exists( 'WC' ) && WC()->cart ) {
		foreach ( WC()->cart->get_cart() as $key => $item ) {
			$parent = (int) $item['product_id'];
			$d      = bx_prod( $parent );
			if ( ! $d ) {
				continue;
			}
			$variant = '';
			if ( ! empty( $item['variation_id'] ) ) {
				$v = wc_get_product( $item['variation_id'] );
				if ( $v ) {
					$attrs   = array_values( $v->get_variation_attributes( false ) );
					$label   = isset( $attrs[0] ) ? (string) $attrs[0] : '';
					$note    = trim( (string) $v->get_description() );
					$variant = $label . ( $note ? ' (' . strtolower( $note ) . ')' : '' );
				}
			}
			$qty     = (int) $item['quantity'];
			$unit    = (float) $item['data']->get_price();
			$count  += $qty;
			$lines[] = array(
				'key'     => $key,
				'slug'    => $d['slug'],
				'name'    => $d['name'],
				'url'     => $d['url'],
				'img'     => bx_img_url( $d['img'] ),
				'alt'     => (string) get_post_meta( $d['img'], '_wp_attachment_image_alt', true ),
				'meta'    => '' !== $d['size'] ? $d['size'] : $d['short'],
				'variant' => $variant,
				'qty'     => $qty,
				'total'   => bx_money( $unit * $qty ),
			);
		}
		$sub = (float) WC()->cart->get_subtotal();
	}
	return array(
		'lines'    => $lines,
		'count'    => $count,
		'subtotal' => bx_money( $sub ),
	);
}

function bx_ajax_fail( $message ) {
	wp_send_json( array( 'ok' => false, 'message' => $message ) + bx_cart_payload() );
}

function bx_ajax_cart() {
	wp_send_json( array( 'ok' => true ) + bx_cart_payload() );
}
add_action( 'wc_ajax_bx_cart', 'bx_ajax_cart' );

function bx_ajax_add() {
	if ( ! wp_verify_nonce( isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '', 'bx_cart' ) ) {
		bx_ajax_fail( __( 'Your session expired. Please reload the page.', 'byraluxe' ) );
	}
	$pid     = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$vid     = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
	$qty     = isset( $_POST['qty'] ) ? max( 1, absint( $_POST['qty'] ) ) : 1;
	$product = $pid ? wc_get_product( $pid ) : null;
	if ( ! $product || ! $product->is_purchasable() ) {
		bx_ajax_fail( __( 'This product cannot be added right now.', 'byraluxe' ) );
	}
	$attrs = array();
	if ( $product->is_type( 'variable' ) ) {
		$variation = $vid ? wc_get_product( $vid ) : null;
		if ( ! $variation || (int) $variation->get_parent_id() !== $pid ) {
			bx_ajax_fail( __( 'Please choose a fragrance first.', 'byraluxe' ) );
		}
		$attrs = $variation->get_variation_attributes();
	} else {
		$vid = 0;
	}
	$cart    = WC()->cart;
	$cart_id = $cart->generate_cart_id( $pid, $vid, $attrs );
	$key     = $cart->find_product_in_cart( $cart_id );
	if ( $key ) {
		$line = $cart->get_cart_item( $key );
		$cart->set_quantity( $key, min( BX_MAX_QTY, (int) $line['quantity'] + $qty ) );
		$ok = true;
	} else {
		$ok = (bool) $cart->add_to_cart( $pid, min( BX_MAX_QTY, $qty ), $vid, $attrs );
	}
	if ( ! $ok ) {
		$notices = wc_get_notices( 'error' );
		wc_clear_notices();
		$msg = ! empty( $notices[0]['notice'] ) ? wp_strip_all_tags( $notices[0]['notice'] ) : __( 'This product could not be added.', 'byraluxe' );
		bx_ajax_fail( $msg );
	}
	wc_clear_notices();
	wp_send_json( array( 'ok' => true ) + bx_cart_payload() );
}
add_action( 'wc_ajax_bx_add', 'bx_ajax_add' );

function bx_ajax_set() {
	if ( ! wp_verify_nonce( isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '', 'bx_cart' ) ) {
		bx_ajax_fail( __( 'Your session expired. Please reload the page.', 'byraluxe' ) );
	}
	$key = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
	$qty = isset( $_POST['qty'] ) ? absint( $_POST['qty'] ) : 0;
	if ( $key && WC()->cart->get_cart_item( $key ) ) {
		if ( $qty <= 0 ) {
			WC()->cart->remove_cart_item( $key );
		} else {
			WC()->cart->set_quantity( $key, min( BX_MAX_QTY, $qty ) );
		}
	}
	wc_clear_notices();
	wp_send_json( array( 'ok' => true ) + bx_cart_payload() );
}
add_action( 'wc_ajax_bx_set', 'bx_ajax_set' );

/**
 * Live search over products and theme pages.
 */
function bx_ajax_search() {
	$q   = isset( $_GET['q'] ) ? strtolower( trim( sanitize_text_field( wp_unslash( $_GET['q'] ) ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$out = array();
	foreach ( bx_all_products() as $id ) {
		$d = bx_prod( $id );
		if ( ! $d ) {
			continue;
		}
		$hay = strtolower( implode( ' ', array_merge( array( $d['name'], $d['short'], $d['lead'] ), $d['tagline'], $d['cats'], wp_list_pluck( $d['ings'], 'title' ), wp_list_pluck( $d['variants'], 'label' ), wp_list_pluck( $d['variants'], 'note' ) ) ) );
		if ( '' === $q || false !== strpos( $hay, $q ) ) {
			$out[] = array( 't' => $d['name'], 'u' => $d['url'], 'g' => __( 'Product', 'byraluxe' ), 'p' => 1 );
		}
	}
	if ( '' !== $q ) {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				's'              => $q,
				'posts_per_page' => 6,
				'no_found_rows'  => true,
			)
		);
		foreach ( $pages as $pg ) {
			$out[] = array( 't' => get_the_title( $pg ), 'u' => get_permalink( $pg ), 'g' => __( 'Page', 'byraluxe' ), 'p' => 0 );
		}
	}
	wp_send_json( array_slice( $out, 0, 8 ) );
}
add_action( 'wc_ajax_bx_search', 'bx_ajax_search' );

/**
 * Store behaviour.
 */
// The theme styles WooCommerce itself (assets/css/woocommerce.css).
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
add_filter( 'loop_shop_per_page', function () {
	return 24;
} );
add_filter(
	'woocommerce_quantity_input_args',
	function ( $args ) {
		$args['max_value'] = BX_MAX_QTY;
		return $args;
	}
);
add_filter(
	'woocommerce_update_cart_validation',
	function ( $valid, $cart_item_key, $values, $quantity ) {
		return $quantity > BX_MAX_QTY ? false : $valid;
	},
	10,
	4
);
// Contact Form 7: keep our markup (no auto <p>/<br>) and use the theme's styles.
add_filter( 'wpcf7_autop_or_not', '__return_false' );
add_filter( 'wpcf7_load_css', '__return_false' );

/**
 * Footer/newsletter and contact: render a Contact Form 7 form by saved ID.
 */
function bx_cf7( $id ) {
	$id = (int) $id;
	if ( ! $id || ! class_exists( 'WPCF7_ContactForm' ) ) {
		return '';
	}
	return do_shortcode( '[contact-form-7 id="' . $id . '"]' );
}
