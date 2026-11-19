<?php
/**
 * Default single post template.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	?>
<section class="page-hero"><div class="wrap page-hero__in"><div><p class="eyebrow"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p><h1 class="display h1"><?php the_title(); ?></h1></div></div></section>
<section class="wrap commerce entry-content"><?php the_content(); ?></section>
	<?php
endwhile;
get_footer();
