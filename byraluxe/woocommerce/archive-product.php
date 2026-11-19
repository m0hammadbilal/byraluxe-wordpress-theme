<?php
/**
 * WooCommerce shop and category archive.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
bx_ctx( bx_page_id( 'shop' ) );
global $wp_query;
get_template_part( 'template-parts/shop', null, array( 'ids' => wp_list_pluck( (array) $wp_query->posts, 'ID' ) ) );
get_footer();
