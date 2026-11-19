<?php
/**
 * Template Name: Byraluxe Home
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
bx_ctx( get_queried_object_id() );
get_template_part( 'template-parts/home' );
get_footer();
