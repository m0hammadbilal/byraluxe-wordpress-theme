<?php
/**
 * Fallback template (posts, search, anything without a dedicated template).
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<section class="page-hero"><div class="wrap page-hero__in"><div><p class="eyebrow"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p><h1 class="display h1"><?php echo is_search() ? esc_html__( 'Search results', 'byraluxe' ) : esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ?: __( 'Journal', 'byraluxe' ) ); ?></h1></div></div></section>
<section class="wrap" style="padding-block:clamp(36px,5vw,80px)">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'entry' ); ?> style="margin-bottom:40px"><h2 class="display h2"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><div class="lead"><?php the_excerpt(); ?></div></article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="lead"><?php esc_html_e( 'Nothing found.', 'byraluxe' ); ?></p>
	<?php endif; ?>
</section>
<?php
get_footer();
