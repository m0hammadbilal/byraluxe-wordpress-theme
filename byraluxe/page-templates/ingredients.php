<?php
/**
 * Template Name: Byraluxe Ingredients
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
bx_ctx( get_queried_object_id() );
get_template_part( 'template-parts/ingredients' );
get_footer();
