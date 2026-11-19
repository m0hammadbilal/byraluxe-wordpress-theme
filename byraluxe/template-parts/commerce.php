<?php
/**
 * Cart, checkout, account and tracking: page hero (SCF) plus the WooCommerce shortcode in the page content.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
bx_page_hero();
while ( have_posts() ) :
	the_post();
	?>
<section class="wrap commerce entry-content"><?php the_content(); ?></section>
	<?php
endwhile;
