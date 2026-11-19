<?php
/**
 * Template Name: Byraluxe Shop Page (cart, checkout, account, tracking)
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
bx_ctx( get_queried_object_id() );
get_template_part( 'template-parts/commerce' );
get_footer();
