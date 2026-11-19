<?php
/**
 * Template helpers: content access, escaping, images, links, product cards.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Secure Custom Fields value, safe when the plugin is not active (never declares get_field itself, which
 * would collide with the plugin when it is activated in the same request).
 */
function bx_gf( $selector, $post_id = false, $format = true ) {
	return function_exists( 'get_field' ) ? get_field( $selector, $post_id, $format ) : null;
}

/**
 * Decoded schema.json (field definitions and defaults).
 */
function bx_schema() {
	static $schema = null;
	if ( null === $schema ) {
		$raw    = file_get_contents( BX_DIR . '/inc/data/schema.json' );
		$schema = $raw ? json_decode( $raw, true ) : array();
	}
	return $schema;
}

function bx_ids() {
	$ids = get_option( 'bx_ids', array() );
	return is_array( $ids ) ? $ids : array();
}

/**
 * WP page ID for a theme page key (home, shop, story, ...). WooCommerce pages follow the WooCommerce settings.
 */
function bx_page_id( $key ) {
	$woo = array( 'shop' => 'shop', 'cart' => 'cart', 'checkout' => 'checkout', 'account' => 'myaccount' );
	if ( isset( $woo[ $key ] ) && function_exists( 'wc_get_page_id' ) ) {
		$id = wc_get_page_id( $woo[ $key ] );
		if ( $id > 0 ) {
			return (int) $id;
		}
	}
	if ( 'home' === $key ) {
		$front = (int) get_option( 'page_on_front' );
		if ( $front ) {
			return $front;
		}
	}
	$ids = bx_ids();
	return isset( $ids['pages'][ $key ] ) ? (int) $ids['pages'][ $key ] : 0;
}

function bx_url( $key ) {
	if ( 'home' === $key ) {
		return home_url( '/' );
	}
	$id = bx_page_id( $key );
	return $id ? get_permalink( $id ) : home_url( '/' );
}

/**
 * Current content context (the page whose SCF fields the template reads).
 */
function bx_ctx( $id = null ) {
	if ( null !== $id ) {
		$GLOBALS['bx_ctx'] = (int) $id;
	}
	return isset( $GLOBALS['bx_ctx'] ) ? (int) $GLOBALS['bx_ctx'] : (int) get_queried_object_id();
}

/**
 * Page field: bx_f( 'hero', 'eyebrow' ) reads the SCF field hero_eyebrow of the current page.
 */
function bx_f( $section, $name, $post_id = null ) {
	return bx_gf( $section . '_' . $name, null === $post_id ? bx_ctx() : $post_id );
}

function bx_global_ctx() {
	if ( function_exists( 'acf_add_options_page' ) ) {
		return 'option';
	}
	$ids = bx_ids();
	return isset( $ids['settings_page'] ) ? (int) $ids['settings_page'] : 0;
}

/**
 * Global setting: bx_g( 'contact', 'phone' ).
 */
function bx_g( $section, $name ) {
	$ctx = bx_global_ctx();
	return $ctx ? bx_gf( $section . '_' . $name, $ctx ) : null;
}

function bx_e( $s ) {
	return esc_html( (string) $s );
}

/**
 * Escape text and turn *word* into gold italic <em>.
 */
function bx_acc( $s ) {
	return preg_replace( '/\*([^*]+)\*/', '<em>$1</em>', esc_html( (string) $s ) );
}

/**
 * Accent text from a page field.
 */
function bx_t( $section, $name ) {
	return bx_acc( bx_f( $section, $name ) );
}

function bx_icon( $id, $cls = '' ) {
	$id = preg_replace( '/[^a-z0-9-]/', '', (string) $id );
	if ( '' === $id ) {
		return '';
	}
	return '<svg class="i ' . esc_attr( $cls ) . '" aria-hidden="true"><use href="#' . esc_attr( $id ) . '"/></svg>';
}

/**
 * <img> for an attachment ID. Alt text comes from the Media Library unless $a['alt'] is set.
 */
function bx_img( $id, $a = array() ) {
	$id = (int) $id;
	if ( ! $id ) {
		return '';
	}
	$src = wp_get_attachment_image_src( $id, 'full' );
	if ( ! $src ) {
		return '';
	}
	$alt = array_key_exists( 'alt', $a ) ? $a['alt'] : get_post_meta( $id, '_wp_attachment_image_alt', true );
	unset( $a['alt'] );
	$attrs = array(
		'src'    => $src[0],
		'alt'    => (string) $alt,
		'width'  => $src[1],
		'height' => $src[2],
	);
	$srcset = wp_get_attachment_image_srcset( $id, 'full' );
	if ( $srcset && empty( $a['no-srcset'] ) ) {
		$attrs['srcset'] = $srcset;
		$attrs['sizes']  = isset( $a['sizes'] ) ? $a['sizes'] : '100vw';
	}
	unset( $a['no-srcset'], $a['sizes'] );
	if ( ! array_key_exists( 'loading', $a ) ) {
		$a['loading'] = 'lazy';
	}
	$attrs = $a + $attrs;
	$out   = '<img';
	foreach ( $attrs as $k => $v ) {
		if ( false === $v || null === $v ) {
			continue;
		}
		$out .= ' ' . esc_attr( $k ) . '="' . ( 'src' === $k ? esc_url( $v ) : esc_attr( $v ) ) . '"';
	}
	return $out . '>';
}

/**
 * Hero-style image: eager, high priority.
 */
function bx_img_hero( $id, $a = array() ) {
	return bx_img( $id, $a + array( 'loading' => false, 'fetchpriority' => 'high' ) );
}

function bx_img_url( $id ) {
	return $id ? (string) wp_get_attachment_url( (int) $id ) : '';
}

function bx_arrow() {
	return bx_icon( 'i-arrow' );
}

/**
 * Anchor from a SCF link field (array with url, title, target). Empty when there is no URL or label.
 */
function bx_link( $l, $class = '', $arrow = false, $extra = '' ) {
	if ( ! is_array( $l ) || empty( $l['url'] ) || ( empty( $l['title'] ) && ! $extra ) ) {
		return '';
	}
	$target = ! empty( $l['target'] ) ? ' target="' . esc_attr( $l['target'] ) . '" rel="noopener"' : '';
	return '<a' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . ' href="' . esc_url( $l['url'] ) . '"' . $target . '>' . esc_html( $l['title'] ?? '' ) . ( $arrow ? ' ' . bx_arrow() : '' ) . $extra . '</a>';
}

function bx_money( $n ) {
	$sym = html_entity_decode( function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '$' );
	$n   = (float) $n;
	return $sym . ( floor( $n ) === $n ? number_format( $n, 0 ) : number_format( $n, 2 ) );
}

/**
 * Rows of a repeater (always an array).
 */
function bx_rows( $section, $name, $post_id = null ) {
	$v = bx_f( $section, $name, $post_id );
	return is_array( $v ) ? $v : array();
}

/**
 * Marquee strip.
 */
function bx_rows_global( $section, $name ) {
	$v = bx_g( $section, $name );
	return is_array( $v ) ? $v : array();
}

/**
 * Marquee strip.
 */
function bx_marquee( $items, $light = false, $rev = false ) {
	if ( empty( $items ) ) {
		return '';
	}
	$labels = array();
	$group  = '';
	foreach ( array( 0, 1 ) as $round ) {
		foreach ( $items as $it ) {
			if ( 0 === $round ) {
				$labels[] = $it['text'];
			}
			$group .= '<span class="marquee__item">' . bx_icon( $it['icon'], 'marquee__ic' ) . '<span>' . esc_html( $it['text'] ) . '</span></span>';
		}
	}
	$g1 = '<div class="marquee__group" aria-hidden="false">' . $group . '</div>';
	$g2 = '<div class="marquee__group" aria-hidden="true">' . $group . '</div>';
	return '<section tabindex="0" class="marquee' . ( $light ? ' marquee--light' : '' ) . ( $rev ? ' marquee--rev' : '' ) . '" aria-label="' . esc_attr( implode( ', ', $labels ) ) . '"><div class="marquee__track">' . $g1 . $g2 . '</div></section>';
}

/**
 * Normalised data for a product (WooCommerce + editorial SCF fields).
 */
function bx_prod( $post ) {
	static $cache = array();
	$id = is_object( $post ) ? (int) $post->ID : (int) $post;
	if ( ! $id || ! function_exists( 'wc_get_product' ) ) {
		return null;
	}
	if ( isset( $cache[ $id ] ) ) {
		return $cache[ $id ];
	}
	$p = wc_get_product( $id );
	if ( ! $p || 'publish' !== get_post_status( $id ) ) {
		return null;
	}
	$words = array();
	foreach ( (array) bx_gf( 'tagline', $id ) as $r ) {
		if ( ! empty( $r['word'] ) ) {
			$words[] = $r['word'];
		}
	}
	$free = array();
	foreach ( (array) bx_gf( 'free_from', $id ) as $r ) {
		if ( ! empty( $r['label'] ) ) {
			$free[] = $r['label'];
		}
	}
	$variants = array();
	if ( $p->is_type( 'variable' ) ) {
		foreach ( $p->get_children() as $vid ) {
			$v = wc_get_product( $vid );
			if ( ! $v || 'publish' !== get_post_status( $vid ) ) {
				continue;
			}
			$attrs = array_values( $v->get_variation_attributes( false ) );
			$label = isset( $attrs[0] ) ? (string) $attrs[0] : '';
			$variants[] = array(
				'id'    => sanitize_title( $label ),
				'label' => $label,
				'note'  => $v->get_description(),
				'vid'   => (int) $vid,
				'stock' => $v->is_in_stock(),
			);
		}
	}
	$cats = wp_get_post_terms( $id, 'product_cat', array( 'fields' => 'slugs' ) );
	$hook = (string) bx_gf( 'hook', $id );
	$body = (string) bx_gf( 'body', $id );
	$d    = array(
		'id'       => $id,
		'slug'     => $p->get_slug(),
		'name'     => $p->get_name(),
		'url'      => get_permalink( $id ),
		'wc'       => $p,
		'price'    => (float) $p->get_price(),
		'regular'  => (float) $p->get_regular_price(),
		'on_sale'  => $p->is_on_sale(),
		'in_stock' => $p->is_in_stock(),
		'cats'     => is_wp_error( $cats ) ? array() : $cats,
		'tagline'  => $words,
		'badge'    => (string) bx_gf( 'badge', $id ),
		'size'     => (string) bx_gf( 'size_label', $id ),
		'short'    => (string) bx_gf( 'short_line', $id ),
		'hook'     => $hook,
		'body'     => $body,
		'closing'  => (string) bx_gf( 'closing', $id ),
		'lead'     => trim( $hook . ' ' . $body ),
		'free'     => $free,
		'benefits' => (array) bx_gf( 'benefits', $id ),
		'ings'     => (array) bx_gf( 'ingredients', $id ),
		'use_title' => (string) bx_gf( 'use_title', $id ),
		'use_text' => (string) bx_gf( 'use_text', $id ),
		'img'      => (int) $p->get_image_id(),
		'gallery'  => array_map( 'intval', $p->get_gallery_image_ids() ),
		'life'     => (int) bx_gf( 'img_life', $id ),
		'flyer'    => (int) bx_gf( 'img_flyer', $id ),
		'circle'   => (int) bx_gf( 'img_circle', $id ),
		'note_img' => (int) bx_gf( 'img_note', $id ),
		'ritual'   => (int) bx_gf( 'img_ritual', $id ),
		'step_n'   => (string) bx_gf( 'step_number', $id ),
		'step_v'   => (string) bx_gf( 'step_verb', $id ),
		'variants' => $variants,
	);
	$cache[ $id ] = $d;
	return $d;
}

/**
 * All published products in menu order.
 */
function bx_all_products() {
	$ids = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	return $ids;
}

/**
 * Price markup: current price, plus the regular price struck through while on sale.
 */
function bx_price_html( $d ) {
	$s = '<span class="price">' . esc_html( bx_money( $d['price'] ) ) . '</span>';
	if ( $d['on_sale'] && $d['regular'] > $d['price'] ) {
		$s .= ' <s class="note">' . esc_html( bx_money( $d['regular'] ) ) . '</s>';
	}
	return $s;
}

/**
 * Product card (shop grid, carousel, related, story).
 */
function bx_pcard( $post, $reveal = true, $eager = false ) {
	$d = bx_prod( $post );
	if ( ! $d ) {
		return '';
	}
	$img   = bx_img( $d['img'], array( 'sizes' => '(min-width: 900px) 30vw, 90vw', 'loading' => $eager ? false : 'lazy', 'fetchpriority' => $eager ? 'high' : null ) );
	$add   = $d['variants']
		? '<button class="btn btn--sm" type="button" data-qv="' . esc_attr( $d['slug'] ) . '">' . esc_html( bx_g( 'labels', 'choose_label' ) ?: 'Choose fragrance' ) . ' ' . bx_arrow() . '</button>'
		: ( $d['in_stock']
			? '<button class="btn btn--sm" type="button" data-add="' . esc_attr( $d['slug'] ) . '">' . esc_html( bx_g( 'labels', 'add_label' ) ?: 'Add to bag' ) . ' ' . bx_arrow() . '</button>'
			: '<button class="btn btn--sm" type="button" disabled>' . esc_html__( 'Sold out', 'byraluxe' ) . '</button>' );
	$tag   = '' !== $d['badge'] ? '<span class="tag">' . esc_html( $d['badge'] ) . '</span>' : '';
	$tl    = $d['tagline'] ? implode( ' &middot; ', array_map( 'esc_html', $d['tagline'] ) ) : '';
	$note  = '' !== $d['size'] ? $d['size'] : $d['short'];
	/* translators: %s product name */
	$wish  = sprintf( __( 'Save %s to wishlist', 'byraluxe' ), $d['name'] );
	/* translators: %s product name */
	$qv    = sprintf( __( 'Quick view %s', 'byraluxe' ), $d['name'] );
	/* translators: %s product name */
	$view  = sprintf( __( '%s, view details', 'byraluxe' ), $d['name'] );
	return '<article class="pcard" data-cat="' . esc_attr( implode( ' ', $d['cats'] ) ) . '"' . ( $reveal ? ' data-reveal' : '' ) . '>'
		. '<div class="pcard__media">' . $tag
		. '<button class="wish" type="button" data-wish="' . esc_attr( $d['slug'] ) . '" aria-pressed="false" aria-label="' . esc_attr( $wish ) . '">' . bx_icon( 'i-heart' ) . '</button>'
		. '<a href="' . esc_url( $d['url'] ) . '" aria-label="' . esc_attr( $view ) . '">' . $img . '</a>'
		. '<div class="pcard__actions">' . $add . '<button class="btn btn--sm qvb" type="button" data-qv="' . esc_attr( $d['slug'] ) . '" aria-label="' . esc_attr( $qv ) . '">' . bx_icon( 'i-search' ) . '</button></div></div>'
		. '<div><h3><a href="' . esc_url( $d['url'] ) . '">' . esc_html( $d['name'] ) . '</a></h3><p class="pcard__tl">' . $tl . '</p></div>'
		. '<div class="pcard__row">' . bx_price_html( $d ) . '<span class="note">' . esc_html( $note ) . '</span></div></article>';
}

/**
 * Page hero used by inner pages.
 */
function bx_page_hero( $center = false ) {
	?>
<section class="page-hero<?php echo $center ? ' page-hero--center' : ''; ?>"><div class="wrap page-hero__in">
	<?php if ( $center ) : ?>
		<p class="eyebrow"><?php echo bx_e( bx_f( 'hero', 'eyebrow' ) ); ?></p><h1 class="display h1" data-split><?php echo bx_t( 'hero', 'heading' ); ?></h1>
		<?php if ( bx_f( 'hero', 'lead' ) ) : ?><p class="lead" data-reveal><?php echo bx_e( bx_f( 'hero', 'lead' ) ); ?></p><?php endif; ?>
	<?php else : ?>
		<div><p class="eyebrow"><?php echo bx_e( bx_f( 'hero', 'eyebrow' ) ); ?></p><h1 class="display h1" data-split><?php echo bx_t( 'hero', 'heading' ); ?></h1></div>
		<?php if ( bx_f( 'hero', 'lead' ) ) : ?><p class="lead" data-reveal><?php echo bx_e( bx_f( 'hero', 'lead' ) ); ?></p><?php endif; ?>
	<?php endif; ?>
</div></section>
	<?php
}

/**
 * Help card (image, heading, text, button).
 */
function bx_help_card( $section, $prefix = 'help_', $style = '' ) {
	$img = (int) bx_f( $section, $prefix . 'image' );
	echo '<div class="helpcard"' . ( $style ? ' style="' . esc_attr( $style ) . '"' : '' ) . '>' . bx_img( $img, array( 'alt' => '' ) ); // phpcs:ignore
	echo '<h2>' . bx_e( bx_f( $section, $prefix . 'heading' ) ) . '</h2><p>' . bx_e( bx_f( $section, $prefix . 'text' ) ) . '</p>';
	echo bx_link( bx_f( $section, $prefix . 'button' ), 'btn btn--cream' ); // phpcs:ignore
	echo '</div>';
}

/**
 * FAQ accordion item list (one <details> per FAQ post ID).
 */
function bx_faq_items( $ids, $open_first = false ) {
	$i = 0;
	foreach ( (array) $ids as $fid ) {
		$fid = is_object( $fid ) ? $fid->ID : (int) $fid;
		if ( ! $fid || 'publish' !== get_post_status( $fid ) ) {
			continue;
		}
		echo '<details' . ( $open_first && 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( get_the_title( $fid ) ) . bx_icon( 'i-plus' ) . '</summary><div class="acc__a"><div><p>' . esc_html( (string) bx_gf( 'answer', $fid ) ) . '</p></div></div></details>';
		++$i;
	}
}

/**
 * Walkers: bare links for the header, numbered links for the mobile menu.
 */
class BX_Walker_Plain extends Walker_Nav_Menu {
	public function start_lvl( &$output, $depth = 0, $args = null ) {} // phpcs:ignore
	public function end_lvl( &$output, $depth = 0, $args = null ) {} // phpcs:ignore
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {} // phpcs:ignore
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) { // phpcs:ignore
		if ( $depth > 0 ) {
			return;
		}
		$current = ( in_array( 'current-menu-item', (array) $data_object->classes, true ) && false === strpos( (string) $data_object->url, '#' ) ) ? ' aria-current="page"' : '';
		$output .= '<a href="' . esc_url( $data_object->url ) . '"' . $current . '>' . esc_html( $data_object->title ) . '</a>';
	}
}

class BX_Walker_Li extends BX_Walker_Plain {
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) { // phpcs:ignore
		if ( $depth > 0 ) {
			return;
		}
		$output .= '<li><a href="' . esc_url( $data_object->url ) . '">' . esc_html( $data_object->title ) . '</a></li>';
	}
}

class BX_Walker_Mobile extends BX_Walker_Plain {
	private $n = 0;
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) { // phpcs:ignore
		if ( $depth > 0 ) {
			return;
		}
		++$this->n;
		$output .= '<a href="' . esc_url( $data_object->url ) . '"><span>' . sprintf( '%02d', $this->n ) . '</span>' . esc_html( $data_object->title ) . '</a>';
	}
}

/**
 * Menu with a sensible fallback when no menu is assigned yet.
 */
function bx_menu( $location, $walker = 'BX_Walker_Plain', $wrap = '%3$s', $fallback = array() ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'items_wrap'     => $wrap,
				'walker'         => new $walker(),
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		return;
	}
	$i = 0;
	foreach ( $fallback as $label => $url ) {
		++$i;
		if ( 'BX_Walker_Mobile' === $walker ) {
			echo '<a href="' . esc_url( $url ) . '"><span>' . sprintf( '%02d', $i ) . '</span>' . esc_html( $label ) . '</a>';
		} elseif ( 'BX_Walker_Li' === $walker ) {
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
		} else {
			echo '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
		}
	}
}

/**
 * Meta description and Open Graph tags (the title comes from the title-tag filter below).
 */
function bx_social_meta() {
	$ctx   = bx_seo_ctx();
	$desc  = $ctx ? (string) bx_gf( 'seo_description', $ctx ) : '';
	$title = wp_get_document_title();
	$og    = (int) bx_g( 'brand', 'og_image' );
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:type" content="website"><meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $og ) {
		echo '<meta property="og:image" content="' . esc_url( bx_img_url( $og ) ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}

function bx_seo_ctx() {
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return bx_page_id( 'shop' );
	}
	if ( is_singular( 'page' ) ) {
		return (int) get_queried_object_id();
	}
	return 0;
}

function bx_document_title( $title ) {
	$ctx = bx_seo_ctx();
	if ( $ctx ) {
		$t = (string) bx_gf( 'seo_title', $ctx );
		if ( '' !== $t ) {
			return $t;
		}
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'bx_document_title' );
