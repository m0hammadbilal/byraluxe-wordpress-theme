<?php
/**
 * Front page: the Home sections.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
bx_ctx( bx_page_id( 'home' ) ?: get_queried_object_id() );
get_template_part( 'template-parts/home' );
get_footer();
