<?php
/**
 * Single product page. Price, stock, categories, variations and the main gallery come from WooCommerce;
 * copy, benefits, ingredients and editorial images come from the product's Secure Custom Fields.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	$bx_d = bx_prod( get_the_ID() );
	if ( ! $bx_d ) {
		continue;
	}
	if ( function_exists( 'WC' ) && WC()->structured_data ) {
		WC()->structured_data->generate_product_data();
	}
	$bx_thumbs = array_values( array_filter( array_merge( array( $bx_d['img'] ), $bx_d['gallery'] ) ) );
	$bx_alt0   = $bx_thumbs ? (string) get_post_meta( $bx_thumbs[0], '_wp_attachment_image_alt', true ) : $bx_d['name'];
	$bx_others = array_values( array_diff( bx_all_products(), array( $bx_d['id'] ) ) );
	$bx_frag   = ! empty( $bx_d['variants'] );
	$bx_add    = esc_html( (string) ( bx_g( 'labels', 'add_label' ) ?: __( 'Add to bag', 'byraluxe' ) ) );
	?>
<div class="wrap"><nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'byraluxe' ); ?>" style="padding-top:28px"><ol class="crumbs"><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'byraluxe' ); ?></a></li><li><a href="<?php echo esc_url( bx_url( 'shop' ) ); ?>"><?php esc_html_e( 'Shop', 'byraluxe' ); ?></a></li><li aria-current="page"><?php echo esc_html( $bx_d['name'] ); ?></li></ol></nav></div>
<section class="wrap pdp">
	<div class="gallery">
		<div class="thumbs" role="group" aria-label="<?php esc_attr_e( 'Product images', 'byraluxe' ); ?>">
			<?php foreach ( $bx_thumbs as $i => $tid ) : ?>
				<button class="thumb" type="button" aria-label="<?php /* translators: %d image number */ echo esc_attr( sprintf( __( 'Show image %d', 'byraluxe' ), $i + 1 ) ); ?>" aria-current="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-src="<?php echo esc_url( bx_img_url( $tid ) ); ?>" data-alt="<?php echo esc_attr( (string) get_post_meta( $tid, '_wp_attachment_image_alt', true ) ); ?>"><?php echo bx_img( $tid, array( 'alt' => '', 'width' => 84, 'height' => 84, 'no-srcset' => true ) ); // phpcs:ignore ?></button>
			<?php endforeach; ?>
		</div>
		<div class="stage" aria-label="<?php esc_attr_e( 'Product image, click to zoom', 'byraluxe' ); ?>"><?php echo $bx_thumbs ? bx_img( $bx_thumbs[0], array( 'loading' => false, 'fetchpriority' => 'high', 'sizes' => '(min-width: 900px) 50vw, 100vw' ) ) : ''; // phpcs:ignore ?><span class="stage__hint"><?php echo bx_icon( 'i-search', 'i--sm' ); // phpcs:ignore ?> <?php esc_html_e( 'Click to zoom', 'byraluxe' ); ?></span></div>
	</div>
	<div class="pinfo">
		<?php if ( $bx_d['tagline'] ) : ?><div class="tl"><?php foreach ( $bx_d['tagline'] as $t ) { echo '<span>' . esc_html( $t ) . '</span>'; } // phpcs:ignore ?></div><?php endif; ?>
		<h1 class="display"><?php echo esc_html( $bx_d['name'] ); ?></h1>
		<div class="pinfo__price"><strong><?php echo esc_html( bx_money( $bx_d['price'] ) ); ?></strong><?php if ( $bx_d['on_sale'] && $bx_d['regular'] > $bx_d['price'] ) : ?><s><?php echo esc_html( bx_money( $bx_d['regular'] ) ); ?></s><?php endif; ?><span><?php echo esc_html( '' !== $bx_d['size'] ? $bx_d['size'] : $bx_d['short'] ); ?></span></div>
		<?php if ( $bx_d['hook'] ) : ?><p class="pinfo__hook display"><?php echo esc_html( $bx_d['hook'] ); ?></p><?php endif; ?>
		<?php if ( $bx_d['body'] ) : ?><p class="lead"><?php echo esc_html( $bx_d['body'] ); ?></p><?php endif; ?>
		<?php if ( $bx_d['closing'] ) : ?><p class="pinfo__closing"><?php echo esc_html( $bx_d['closing'] ); ?></p><?php endif; ?>
		<?php if ( $bx_d['free'] ) : ?><div class="freepills"><?php foreach ( $bx_d['free'] as $f ) { echo '<span class="pill">' . bx_icon( 'i-check' ) . esc_html( $f ) . '</span>'; } // phpcs:ignore ?></div><?php endif; ?>
		<?php if ( $bx_frag ) : ?>
			<fieldset class="frag" id="frag" data-frag><legend><?php echo esc_html( (string) ( bx_g( 'labels', 'choose_label' ) ?: __( 'Choose fragrance', 'byraluxe' ) ) ); ?></legend><div class="frag__opts">
				<?php foreach ( $bx_d['variants'] as $v ) : ?>
					<label class="frag__opt"><input type="radio" name="frag" value="<?php echo esc_attr( $v['id'] ); ?>" data-vid="<?php echo esc_attr( $v['vid'] ); ?>"<?php echo $v['stock'] ? '' : ' disabled'; ?>><span><b><?php echo esc_html( $v['label'] ); ?></b><small><?php echo esc_html( $v['note'] ); ?></small></span></label>
				<?php endforeach; ?>
			</div><p class="err" id="frag-err" role="alert"></p></fieldset>
		<?php endif; ?>
		<?php if ( $bx_d['in_stock'] ) : ?>
			<div class="buyrow" data-buy-anchor><div class="qty" data-qty role="group" aria-label="<?php esc_attr_e( 'Quantity', 'byraluxe' ); ?>"><button type="button" data-dec aria-label="<?php esc_attr_e( 'Decrease quantity', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-minus' ); // phpcs:ignore ?></button><output id="pqty" aria-live="polite">1</output><button type="button" data-inc aria-label="<?php esc_attr_e( 'Increase quantity', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-plus' ); // phpcs:ignore ?></button></div>
				<button class="btn btn--dark btn--block" type="button" data-add="<?php echo esc_attr( $bx_d['slug'] ); ?>" data-qty-from="#pqty"<?php echo $bx_frag ? ' data-frag-from="#frag"' : ''; ?> data-open><?php echo $bx_add; // phpcs:ignore ?> <?php echo bx_arrow(); // phpcs:ignore ?></button></div>
			<div class="buybtns"><button class="btn btn--gold btn--block" type="button" data-buy-now="<?php echo esc_attr( $bx_d['slug'] ); ?>"<?php echo $bx_frag ? ' data-frag-from="#frag"' : ''; ?>><?php esc_html_e( 'Buy now', 'byraluxe' ); ?> <?php echo bx_arrow(); // phpcs:ignore ?></button></div>
		<?php else : ?>
			<div class="buyrow" data-buy-anchor><button class="btn btn--dark btn--block" type="button" disabled><?php esc_html_e( 'Sold out', 'byraluxe' ); ?></button></div>
		<?php endif; ?>
		<div class="pacc">
			<?php if ( $bx_d['benefits'] ) : ?><details open><summary><?php esc_html_e( 'Benefits', 'byraluxe' ); ?><?php echo bx_icon( 'i-plus' ); // phpcs:ignore ?></summary><div class="pacc__b"><div><ul class="bl"><?php foreach ( $bx_d['benefits'] as $b ) { echo '<li>' . bx_icon( $b['icon'] ) . '<div><b>' . esc_html( $b['title'] ) . '</b><span>' . esc_html( $b['text'] ) . '</span></div></li>'; } // phpcs:ignore ?></ul></div></div></details><?php endif; ?>
			<?php if ( $bx_d['ings'] ) : ?><details><summary><?php esc_html_e( 'Key ingredients', 'byraluxe' ); ?><?php echo bx_icon( 'i-plus' ); // phpcs:ignore ?></summary><div class="pacc__b"><div><ul class="bl"><?php foreach ( $bx_d['ings'] as $b ) { echo '<li>' . bx_icon( $b['icon'] ) . '<div><b>' . esc_html( $b['title'] ) . '</b><span>' . esc_html( $b['text'] ) . '</span></div></li>'; } // phpcs:ignore ?></ul></div></div></details><?php endif; ?>
			<?php if ( $bx_d['use_text'] ) : ?><details><summary><?php echo esc_html( $bx_d['use_title'] ); ?><?php echo bx_icon( 'i-plus' ); // phpcs:ignore ?></summary><div class="pacc__b"><div><p><?php echo esc_html( $bx_d['use_text'] ); ?></p></div></div></details><?php endif; ?>
			<?php if ( $bx_d['flyer'] ) : ?><details><summary><?php esc_html_e( 'Full product sheet', 'byraluxe' ); ?><?php echo bx_icon( 'i-plus' ); // phpcs:ignore ?></summary><div class="pacc__b"><div><button class="sheetbtn" type="button" data-lightbox="<?php echo esc_url( bx_img_url( $bx_d['flyer'] ) ); ?>" data-alt="<?php echo esc_attr( $bx_d['name'] ); ?>"><?php echo bx_img( $bx_d['flyer'], array( 'sizes' => '(min-width: 900px) 45vw, 90vw' ) ); // phpcs:ignore ?><span><?php esc_html_e( 'View full size', 'byraluxe' ); ?></span></button></div></div></details><?php endif; ?>
		</div>
	</div>
</section>
<?php if ( $bx_others ) : ?>
<section class="related section bg-ivory"><div class="wrap"><div class="sec-head"><h2 class="display h2"><?php esc_html_e( 'Complete the', 'byraluxe' ); ?> <em><?php esc_html_e( 'ritual.', 'byraluxe' ); ?></em></h2><a class="link" href="<?php echo esc_url( bx_url( 'shop' ) ); ?>"><?php esc_html_e( 'Shop all', 'byraluxe' ); ?> <?php echo bx_arrow(); // phpcs:ignore ?></a></div><div class="shopgrid" style="grid-template-columns:repeat(3,1fr)"><?php foreach ( $bx_others as $oid ) { echo bx_pcard( $oid, false ); } // phpcs:ignore ?></div></div></section>
<?php endif; ?>
<?php if ( $bx_d['in_stock'] ) : ?>
<div class="stickybuy" aria-label="<?php esc_attr_e( 'Quick add to bag', 'byraluxe' ); ?>"><div><b><?php echo esc_html( $bx_d['name'] ); ?></b><span><?php echo esc_html( bx_money( $bx_d['price'] ) ); ?></span></div><button class="btn btn--dark" type="button" data-add="<?php echo esc_attr( $bx_d['slug'] ); ?>"<?php echo $bx_frag ? ' data-frag-from="#frag" data-frag-scroll' : ''; ?>><?php echo $bx_add; // phpcs:ignore ?></button></div>
<?php endif; ?>
	<?php
endwhile;
get_footer();
