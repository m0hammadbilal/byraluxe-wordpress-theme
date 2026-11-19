<?php
/**
 * Ingredients and philosophy. Ingredient cards come from each product (Products > Edit Product > Key ingredients).
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$bx_prods = array();
foreach ( bx_all_products() as $bx_pid ) {
	$bx_pd = bx_prod( $bx_pid );
	if ( $bx_pd ) {
		$bx_prods[] = $bx_pd;
	}
}
bx_page_hero();
?>
<section class="section bg-cream"><div class="wrap">
	<div class="ingtabs chips" data-filter-group=".ing" role="group" aria-label="<?php esc_attr_e( 'Filter by product', 'byraluxe' ); ?>"><button class="chip" type="button" data-v="all" aria-pressed="true"><?php esc_html_e( 'All', 'byraluxe' ); ?></button><?php foreach ( $bx_prods as $p ) : ?><button class="chip" type="button" data-v="<?php echo esc_attr( $p['slug'] ); ?>" aria-pressed="false"><?php echo esc_html( $p['name'] ); ?></button><?php endforeach; ?></div>
	<h2 class="sr-only"><?php esc_html_e( 'All ingredients', 'byraluxe' ); ?></h2><p class="sr-only" data-live aria-live="polite"></p>
	<div class="inggrid">
		<?php foreach ( $bx_prods as $p ) : ?>
			<?php foreach ( $p['ings'] as $ing ) : ?>
				<div class="ing" data-cat="<?php echo esc_attr( $p['slug'] ); ?>" data-reveal><?php echo bx_icon( $ing['icon'] ); // phpcs:ignore ?><div><h3><?php echo esc_html( $ing['title'] ); ?></h3><p><?php echo esc_html( $ing['text'] ); ?></p><small><?php echo esc_html( $p['name'] ); ?></small></div></div>
			<?php endforeach; ?>
		<?php endforeach; ?>
	</div>
</div></section>
<section class="section dark" aria-labelledby="sheets-h"><div class="wrap"><div class="sec-head"><div><p class="eyebrow"><?php echo bx_e( bx_f( 'sheets', 'eyebrow' ) ); ?></p><h2 class="display h2" id="sheets-h" style="margin-top:18px" data-split><?php echo bx_t( 'sheets', 'heading' ); // phpcs:ignore ?></h2></div><p class="note" style="color:rgba(245,237,224,.6)"><?php echo bx_e( bx_f( 'sheets', 'note' ) ); ?></p></div>
	<div class="sheets" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Product sheets', 'byraluxe' ); ?>">
		<?php foreach ( $bx_prods as $p ) : ?>
			<?php if ( $p['flyer'] ) : ?><button type="button" data-lightbox="<?php echo esc_url( bx_img_url( $p['flyer'] ) ); ?>" data-alt="<?php echo esc_attr( $p['name'] ); ?>"><?php echo bx_img( $p['flyer'], array( 'sizes' => '340px' ) ); // phpcs:ignore ?><span><?php echo esc_html( $p['name'] ); ?></span></button><?php endif; ?>
		<?php endforeach; ?>
	</div></div></section>
<section class="section bg-ivory"><div class="wrap"><div class="sec-head"><div><p class="eyebrow"><?php echo bx_e( bx_f( 'free', 'eyebrow' ) ); ?></p><h2 class="display h2" style="margin-top:18px" data-split><?php echo bx_t( 'free', 'heading' ); // phpcs:ignore ?></h2></div></div>
	<div class="freerow"><?php foreach ( bx_rows( 'free', 'items' ) as $f ) : ?><div class="freeitem" data-reveal><?php echo bx_icon( $f['icon'] ); // phpcs:ignore ?><b><?php echo esc_html( $f['title'] ); ?></b><span><?php echo esc_html( $f['sub'] ); ?></span></div><?php endforeach; ?></div></div></section>
<section class="section bg-cream"><div class="wrap split"><div class="split__media"><div class="frame" data-img><?php echo bx_img( bx_f( 'philosophy', 'image' ), array( 'sizes' => '(min-width: 900px) 45vw, 90vw' ) ); // phpcs:ignore ?></div></div><div class="split__text"><p class="eyebrow"><?php echo bx_e( bx_f( 'philosophy', 'eyebrow' ) ); ?></p><h2 class="display h2" data-split><?php echo bx_t( 'philosophy', 'heading' ); // phpcs:ignore ?></h2><p class="lead"><?php echo bx_e( bx_f( 'philosophy', 'text' ) ); ?></p><?php echo bx_link( bx_f( 'philosophy', 'button' ), 'btn btn--dark', true ); // phpcs:ignore ?></div></div></section>
