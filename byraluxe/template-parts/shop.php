<?php
/**
 * Shop: hero, category chips, product grid, ritual banner. Expects $args['ids'] (product IDs).
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$bx_ids   = isset( $args['ids'] ) ? (array) $args['ids'] : bx_all_products();
$bx_terms = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		'orderby'    => 'term_id',
	)
);
$bx_cur   = is_tax( 'product_cat' ) ? get_queried_object() : null;
$bx_all   = bx_all_products();
bx_page_hero();
?>
<section class="section--tight" style="padding-top:clamp(36px,5vw,72px);padding-bottom:clamp(64px,8vw,120px)"><div class="wrap">
	<div class="shopbar"><div class="chips" data-filter-group=".shopgrid .pcard" role="group" aria-label="<?php esc_attr_e( 'Filter products', 'byraluxe' ); ?>">
		<a class="chip" href="<?php echo esc_url( bx_url( 'shop' ) ); ?>" data-v="all" aria-pressed="<?php echo $bx_cur ? 'false' : 'true'; ?>"><?php esc_html_e( 'All', 'byraluxe' ); ?> (<?php echo (int) count( $bx_all ); ?>)</a>
		<?php if ( ! is_wp_error( $bx_terms ) ) : ?>
			<?php foreach ( $bx_terms as $t ) : ?>
				<a class="chip" href="<?php echo esc_url( get_term_link( $t ) ); ?>" data-v="<?php echo esc_attr( $t->slug ); ?>" aria-pressed="<?php echo ( $bx_cur && $bx_cur->term_id === $t->term_id ) ? 'true' : 'false'; ?>"><?php echo esc_html( $t->name ); ?></a>
			<?php endforeach; ?>
		<?php endif; ?>
	</div><p class="note" data-live aria-live="polite"><?php echo (int) count( $bx_ids ); ?> <?php esc_html_e( 'products shown', 'byraluxe' ); ?></p></div>
	<h2 class="sr-only"><?php esc_html_e( 'All products', 'byraluxe' ); ?></h2>
	<div class="shopgrid">
		<?php foreach ( $bx_ids as $i => $bx_pid ) { echo bx_pcard( $bx_pid, $i >= 2, $i < 2 ); } // phpcs:ignore ?>
	</div>
	<div class="ritualband"><div class="ritualband__img"><?php echo bx_img( bx_f( 'band', 'image' ), array( 'sizes' => '(min-width: 900px) 55vw, 100vw' ) ); // phpcs:ignore ?></div><div class="ritualband__txt"><p class="eyebrow" style="color:var(--gold)"><?php echo bx_e( bx_f( 'band', 'eyebrow' ) ); ?></p><h2 class="display h2"><?php echo bx_t( 'band', 'heading' ); // phpcs:ignore ?></h2><p class="lead" style="color:rgba(245,237,224,.78)"><?php echo bx_e( bx_f( 'band', 'text' ) ); ?></p><?php echo bx_link( bx_f( 'band', 'button' ), 'btn btn--gold', true ); // phpcs:ignore ?></div></div>
</div></section>
