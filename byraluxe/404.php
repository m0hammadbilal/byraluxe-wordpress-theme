<?php
/**
 * 404 page. Content comes from Byraluxe Settings > 404 page.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<section class="e404"><?php echo bx_img( bx_g( 'e404', 'image' ), array( 'alt' => '', 'no-srcset' => true ) ); // phpcs:ignore ?><p class="eyebrow"><?php echo bx_e( bx_g( 'e404', 'eyebrow' ) ?: '404' ); ?></p><h1 class="display h1"><?php echo bx_acc( bx_g( 'e404', 'heading' ) ?: __( 'This page has *slipped away.*', 'byraluxe' ) ); // phpcs:ignore ?></h1><p class="lead"><?php echo bx_e( bx_g( 'e404', 'text' ) ); ?></p><?php echo bx_link( bx_g( 'e404', 'button' ), 'btn btn--dark', true ); // phpcs:ignore ?></section>
<?php
get_footer();
