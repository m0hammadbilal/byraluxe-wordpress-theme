<?php
/**
 * Shop page when WooCommerce is not driving the archive.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_template_part( 'template-parts/shop', null, array( 'ids' => bx_all_products() ) );
