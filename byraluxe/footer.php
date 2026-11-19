<?php
/**
 * Footer, bag drawer, quick view, lightbox, search dialog, toast.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$bx_ids     = bx_ids();
$bx_phone   = (string) bx_g( 'contact', 'phone' );
$bx_tel     = (string) bx_g( 'contact', 'phone_tel' );
$bx_addr    = (string) bx_g( 'contact', 'address' );
$bx_email   = (string) bx_g( 'contact', 'email' );
$bx_hours   = (string) bx_g( 'contact', 'hours' );
$bx_word    = (int) bx_g( 'brand', 'logo_word' );
$bx_copy    = str_replace( '{year}', gmdate( 'Y' ), (string) bx_g( 'footer', 'copyright' ) );
$bx_note    = (string) bx_g( 'footer', 'footer_note' );
$bx_news    = isset( $bx_ids['forms']['newsletter'] ) ? (int) $bx_ids['forms']['newsletter'] : 0;
$bx_shopfb  = array( __( 'All products', 'byraluxe' ) => bx_url( 'shop' ) );
$bx_expfb   = array( __( 'Our Story', 'byraluxe' ) => bx_url( 'story' ), __( 'Ingredients & Philosophy', 'byraluxe' ) => bx_url( 'ingredients' ), __( 'FAQs', 'byraluxe' ) => bx_url( 'faqs' ), __( 'Contact', 'byraluxe' ) => bx_url( 'contact' ) );
$bx_carefb  = array( __( 'My Account', 'byraluxe' ) => bx_url( 'account' ), __( 'Order Tracking', 'byraluxe' ) => bx_url( 'tracking' ), __( 'Your Bag', 'byraluxe' ) => bx_url( 'cart' ) );
foreach ( bx_all_products() as $bx_pid ) {
	$bx_pd = bx_prod( $bx_pid );
	if ( $bx_pd ) {
		$bx_shopfb[ $bx_pd['name'] ] = $bx_pd['url'];
	}
}
?>
</main>
<footer class="site-footer">
	<?php $bx_perks = bx_rows_global( 'footer', 'perks' ); ?>
	<?php if ( $bx_perks ) : ?>
	<div class="perks wrap" style="padding-inline:0;max-width:var(--max)">
		<?php foreach ( $bx_perks as $bx_perk ) : ?>
			<div class="perk"><?php echo bx_icon( $bx_perk['icon'] ); // phpcs:ignore ?><h2><?php echo esc_html( $bx_perk['title'] ); ?></h2><p><?php echo esc_html( $bx_perk['text'] ); ?></p></div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<div class="wrap footer-main">
		<div><h2><?php echo esc_html( (string) bx_g( 'footer', 'col_shop' ) ); ?></h2><ul><?php bx_menu( 'footer_shop', 'BX_Walker_Li', '%3$s', $bx_shopfb ); ?></ul></div>
		<div><h2><?php echo esc_html( (string) bx_g( 'footer', 'col_explore' ) ); ?></h2><ul><?php bx_menu( 'footer_explore', 'BX_Walker_Li', '%3$s', $bx_expfb ); ?></ul></div>
		<div><h2><?php echo esc_html( (string) bx_g( 'footer', 'col_care' ) ); ?></h2><ul><?php bx_menu( 'footer_care', 'BX_Walker_Li', '%3$s', $bx_carefb ); ?></ul>
			<p class="footer-addr">
				<?php if ( $bx_phone ) : ?><a href="tel:<?php echo esc_attr( $bx_tel ); ?>"><?php echo esc_html( $bx_phone ); ?></a><br><?php endif; ?>
				<?php if ( $bx_email ) : ?><a href="mailto:<?php echo esc_attr( $bx_email ); ?>"><?php echo esc_html( $bx_email ); ?></a><br><?php endif; ?>
				<?php if ( $bx_addr ) : ?><?php esc_html_e( 'Mailing address:', 'byraluxe' ); ?><br><?php echo nl2br( esc_html( $bx_addr ) ); // phpcs:ignore ?><?php endif; ?>
				<?php if ( $bx_hours ) : ?><br><?php echo esc_html( $bx_hours ); ?><?php endif; ?>
			</p></div>
		<div class="footer-news">
			<h2><?php echo esc_html( (string) bx_g( 'footer', 'news_heading' ) ); ?></h2>
			<p><?php echo esc_html( (string) bx_g( 'footer', 'news_text' ) ); ?></p>
			<?php echo bx_cf7( $bx_news ); // phpcs:ignore ?>
		</div>
	</div>
	<?php if ( $bx_word ) : ?><div class="footer-mark"><div class="wrap"><?php echo bx_img( $bx_word, array( 'alt' => '', 'no-srcset' => true ) ); // phpcs:ignore ?></div></div><?php endif; ?>
	<div class="wrap footer-bottom"><span><?php echo esc_html( $bx_copy ); ?></span><?php if ( $bx_note ) : ?><span><?php echo esc_html( $bx_note ); ?></span><?php endif; ?></div>
</footer>
<div class="scrim" id="scrim"></div>
<aside class="drawer" id="drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Your bag', 'byraluxe' ); ?>" aria-hidden="true">
	<div class="drawer__head"><h2><?php echo esc_html( (string) ( bx_g( 'labels', 'bag_title' ) ?: __( 'Your bag', 'byraluxe' ) ) ); ?></h2><button class="icon-btn" type="button" data-drawer-close aria-label="<?php esc_attr_e( 'Close bag', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-close' ); // phpcs:ignore ?></button></div>
	<div class="drawer__body" id="drawer-body"></div>
	<div class="drawer__foot" id="drawer-foot" hidden>
		<div class="drawer__row"><span><?php esc_html_e( 'Subtotal', 'byraluxe' ); ?></span><strong id="drawer-sub"></strong></div>
		<?php if ( bx_g( 'labels', 'bag_note' ) ) : ?><p class="note"><?php echo esc_html( (string) bx_g( 'labels', 'bag_note' ) ); ?></p><?php endif; ?>
		<a class="btn btn--dark btn--block" href="<?php echo esc_url( bx_url( 'checkout' ) ); ?>"><?php echo esc_html( (string) ( bx_g( 'labels', 'bag_checkout' ) ?: __( 'Checkout', 'byraluxe' ) ) ); ?></a>
		<a class="link" style="justify-self:center" href="<?php echo esc_url( bx_url( 'cart' ) ); ?>"><?php echo esc_html( (string) ( bx_g( 'labels', 'bag_view' ) ?: __( 'View full bag', 'byraluxe' ) ) ); ?></a>
	</div>
</aside>
<dialog class="qv" id="qv" aria-labelledby="qv-title">
	<div class="qv__grid"><div class="qv__img"><img src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" alt="" width="900" height="900"></div>
		<div class="qv__body"><button class="icon-btn qv__close" type="button" data-qv-close aria-label="<?php esc_attr_e( 'Close quick view', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-close' ); // phpcs:ignore ?></button>
			<p class="eyebrow" id="qv-tags"></p><h2 id="qv-title"></h2><p class="lead" id="qv-lead"></p><p class="price" id="qv-price"></p>
			<fieldset class="frag qv__frag" id="qv-frag" hidden><legend><?php echo esc_html( (string) ( bx_g( 'labels', 'choose_label' ) ?: __( 'Choose fragrance', 'byraluxe' ) ) ); ?></legend><div class="frag__opts" id="qv-frag-opts"></div><p class="err" id="qv-err" role="alert"></p></fieldset>
			<div style="display:flex;gap:12px;flex-wrap:wrap"><button class="btn btn--dark" type="button" id="qv-add"><?php echo esc_html( (string) ( bx_g( 'labels', 'add_label' ) ?: __( 'Add to bag', 'byraluxe' ) ) ); ?> <?php echo bx_arrow(); // phpcs:ignore ?></button><a class="btn btn--ghost-ink" id="qv-more" href="<?php echo esc_url( bx_url( 'shop' ) ); ?>"><?php echo esc_html( (string) ( bx_g( 'labels', 'qv_more' ) ?: __( 'Full details', 'byraluxe' ) ) ); ?></a></div></div></div>
</dialog>
<div class="lb" id="lb" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Product sheet', 'byraluxe' ); ?>"><button class="round-btn" type="button" aria-label="<?php esc_attr_e( 'Close', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-close' ); // phpcs:ignore ?></button><img src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" alt="" width="900" height="1300"></div>
<dialog class="srch" id="search" aria-label="<?php esc_attr_e( 'Search the store', 'byraluxe' ); ?>"><form method="dialog" class="srch__form" role="search"><?php echo bx_icon( 'i-search' ); // phpcs:ignore ?><input id="search-q" type="search" placeholder="<?php echo esc_attr( (string) ( bx_g( 'labels', 'search_placeholder' ) ?: __( 'Search products and pages', 'byraluxe' ) ) ); ?>" autocomplete="off" aria-label="<?php esc_attr_e( 'Search products and pages', 'byraluxe' ); ?>"><button class="icon-btn" value="close" aria-label="<?php esc_attr_e( 'Close search', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-close' ); // phpcs:ignore ?></button></form><ul class="srch__res" id="search-res" aria-live="polite"></ul></dialog>
<div class="toast" id="toast" role="status" aria-live="polite"><?php echo bx_icon( 'i-check' ); // phpcs:ignore ?><span></span></div>
<?php wp_footer(); ?>
</body>
</html>
