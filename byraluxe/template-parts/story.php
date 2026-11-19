<?php
/**
 * Our Story.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$bx_fourids = bx_f( 'four', 'products' );
?>
<section class="storyhero"><?php echo bx_img_hero( bx_f( 'hero', 'image' ), array( 'alt' => '' ) ); // phpcs:ignore ?><div class="wrap storyhero__in"><p class="eyebrow"><?php echo bx_e( bx_f( 'hero', 'eyebrow' ) ); ?></p><h1 class="display h1" data-split><?php echo bx_t( 'hero', 'heading' ); // phpcs:ignore ?></h1><p class="lead"><?php echo bx_e( bx_f( 'hero', 'lead' ) ); ?></p></div></section>
<section class="section bg-cream"><div class="wrap split">
	<div class="split__media"><div class="frame" data-img><?php echo bx_img( bx_f( 'why', 'image' ), array( 'data-parallax' => '5', 'sizes' => '(min-width: 900px) 45vw, 90vw' ) ); // phpcs:ignore ?></div></div>
	<div class="split__text"><p class="eyebrow"><?php echo bx_e( bx_f( 'why', 'eyebrow' ) ); ?></p><h2 class="display h2" data-split><?php echo bx_t( 'why', 'heading' ); // phpcs:ignore ?></h2>
		<p class="lead lead--story"><?php echo bx_e( bx_f( 'why', 'text' ) ); ?></p></div>
</div></section>
<section class="section bg-ivory story-words"><div class="wrap"><div class="story-cols">
	<p class="lead lead--story" data-reveal><?php echo bx_e( bx_f( 'words', 'p1' ) ); ?></p>
	<div data-reveal><p class="story-big display"><?php echo bx_t( 'words', 'big' ); // phpcs:ignore ?></p><p class="lead lead--story"><?php echo bx_e( bx_f( 'words', 'p2' ) ); ?></p>
	<div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:8px"><?php echo bx_link( bx_f( 'words', 'cta1' ), 'btn btn--dark', true ); // phpcs:ignore ?><?php echo bx_link( bx_f( 'words', 'cta2' ), 'btn btn--ghost-ink' ); // phpcs:ignore ?></div></div>
</div></div></section>
<section class="section bg-ivory"><div class="wrap"><div class="sec-head"><div><p class="eyebrow"><?php echo bx_e( bx_f( 'care', 'eyebrow' ) ); ?></p><h2 class="display h2" style="margin-top:18px" data-split><?php echo bx_t( 'care', 'heading' ); // phpcs:ignore ?></h2></div></div>
	<div class="pillars"><?php foreach ( bx_rows( 'care', 'items' ) as $p ) : ?><div class="pillar" data-reveal><?php echo bx_icon( $p['icon'] ); // phpcs:ignore ?><h3><?php echo esc_html( $p['title'] ); ?></h3><p><?php echo esc_html( $p['text'] ); ?></p></div><?php endforeach; ?></div></div></section>
<section class="section bg-cream"><div class="wrap split split--rev">
	<div class="split__media"><div class="frame" data-img><?php echo bx_img( bx_f( 'signature', 'image' ), array( 'sizes' => '(min-width: 900px) 45vw, 90vw' ) ); // phpcs:ignore ?></div></div>
	<div class="split__text"><p class="eyebrow"><?php echo bx_e( bx_f( 'signature', 'eyebrow' ) ); ?></p><h2 class="display h2" data-split><?php echo bx_t( 'signature', 'heading' ); // phpcs:ignore ?></h2><p class="lead"><?php echo bx_e( bx_f( 'signature', 'text' ) ); ?></p><?php echo bx_link( bx_f( 'signature', 'link' ), 'link', true ); // phpcs:ignore ?></div>
</div></section>
<section class="section dark"><div class="wrap"><div class="sec-head"><h2 class="display h2" data-split><?php echo bx_t( 'four', 'heading' ); // phpcs:ignore ?></h2></div><div class="fourrow"><?php foreach ( (array) $bx_fourids as $bx_pid ) { echo bx_pcard( $bx_pid ); } // phpcs:ignore ?></div></div></section>
