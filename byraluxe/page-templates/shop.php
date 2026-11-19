<?php
/**
 * Template Name: Byraluxe Shop
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
bx_ctx( get_queried_object_id() );
get_template_part( 'template-parts/shop-page' );
get_footer();
