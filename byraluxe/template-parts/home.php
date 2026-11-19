<?php
/**
 * Home page sections. Every heading, text, image and button is a Secure Custom Fields value on the Home page.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$bx_word = (int) bx_g( 'brand', 'logo_word' );
$bx_mark = (int) bx_g( 'brand', 'logo_mark' );
$bx_ids_of = function ( $section, $name ) {
	$v = bx_f( $section, $name );
	return is_array( $v ) ? $v : array();
};
?>
<section class="hero" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
	<div class="hero__media">
		<div class="hero__half hero__half--l"><?php echo bx_img_hero( bx_f( 'hero', 'img_left' ), array( 'sizes' => '50vw' ) ); // phpcs:ignore ?></div>
		<div class="hero__half hero__half--r"><?php echo bx_img_hero( bx_f( 'hero', 'img_right' ), array( 'sizes' => '50vw' ) ); // phpcs:ignore ?></div>
	</div>
	<div class="hero__shade"></div><div class="hero__seam"></div>
	<div class="hero__content">
		<div class="hero__logo">
			<?php echo bx_img( $bx_mark, array( 'class' => 'mark', 'alt' => '', 'loading' => false, 'no-srcset' => true ) ); // phpcs:ignore ?>
			<?php echo bx_img( $bx_word, array( 'class' => 'word', 'loading' => false, 'no-srcset' => true ) ); // phpcs:ignore ?>
		</div>
		<div class="hero__copy">
			<p class="eyebrow"><?php echo bx_e( bx_f( 'hero', 'eyebrow' ) ); ?></p>
			<h1 class="display" data-gsplit><?php echo bx_t( 'hero', 'heading' ); // phpcs:ignore ?></h1>
			<div class="hero__cta"><?php echo bx_link( bx_f( 'hero', 'cta1' ), 'btn btn--gold', true ); // phpcs:ignore ?><?php echo bx_link( bx_f( 'hero', 'cta2' ), 'btn btn--ghost' ); // phpcs:ignore ?></div>
		</div>
	</div>
	<span class="hero__cue" aria-hidden="true"></span>
</section>

<?php $bx_circ = $bx_ids_of( 'circles', 'products' ); ?>
<?php if ( $bx_circ ) : ?>
<section class="circles" aria-labelledby="circ-h">
	<div class="wrap"><h2 class="sr-only" id="circ-h"><?php echo bx_e( bx_f( 'circles', 'sr_heading' ) ); ?></h2>
		<div class="circles__row">
		<?php
		foreach ( $bx_circ as $bx_pid ) :
			$d = bx_prod( $bx_pid );
			if ( ! $d ) {
				continue;
			}
			?>
			<a class="circle" href="<?php echo esc_url( $d['url'] ); ?>" data-reveal><span class="circle__img"><?php echo bx_img( $d['circle'], array( 'alt' => '', 'sizes' => '300px' ) ); // phpcs:ignore ?></span><span class="circle__label"><?php echo esc_html( str_replace( 'Crushed Pearl ', '', $d['name'] ) ); ?></span><span class="circle__sub"><?php echo esc_html( $d['tagline'][0] ?? '' ); ?></span></a>
		<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php echo bx_marquee( bx_rows( 'marquee1', 'items' ) ); // phpcs:ignore ?>

<section class="about section" aria-labelledby="about-h">
	<div class="wrap about__grid">
		<div class="about__head"><p class="eyebrow"><?php echo bx_e( bx_f( 'about', 'eyebrow' ) ); ?></p><h2 class="display h2" id="about-h" data-split><?php echo bx_t( 'about', 'heading' ); // phpcs:ignore ?></h2></div>
		<div class="about__a">
			<div class="frame" data-img><?php echo bx_img( bx_f( 'about', 'img_a' ), array( 'data-parallax' => '5', 'sizes' => '(min-width: 900px) 40vw, 90vw' ) ); // phpcs:ignore ?></div>
			<div class="badge" aria-hidden="true"><svg class="ring" viewBox="0 0 100 100"><defs><path id="circ" d="M50,50 m-39,0 a39,39 0 1,1 78,0 a39,39 0 1,1 -78,0"/></defs><text><textPath href="#circ" textLength="240" lengthAdjust="spacing"><?php echo esc_html( (string) bx_f( 'about', 'badge' ) ); ?></textPath></text></svg><?php echo bx_icon( (string) bx_f( 'about', 'badge_icon' ) ); // phpcs:ignore ?></div>
		</div>
		<div class="about__b"><div class="frame" data-img><?php echo bx_img( bx_f( 'about', 'img_b' ), array( 'sizes' => '(min-width: 900px) 40vw, 90vw' ) ); // phpcs:ignore ?></div></div>
		<div class="about__text" data-reveal>
			<p class="lead"><?php echo bx_e( bx_f( 'about', 'text' ) ); ?></p>
			<?php echo bx_link( bx_f( 'about', 'button' ), 'btn btn--dark', true ); // phpcs:ignore ?>
		</div>
	</div>
</section>
<div class="fillband" aria-hidden="true"><p class="fillband__txt"><?php echo bx_e( bx_f( 'about', 'band' ) ); ?></p></div>

<?php $bx_feat = $bx_ids_of( 'featured', 'products' ); ?>
<section class="featured section" aria-labelledby="feat-h">
	<div class="wrap">
		<div class="sec-head"><div><p class="eyebrow" data-reveal><?php echo bx_e( bx_f( 'featured', 'eyebrow' ) ); ?></p><h2 class="display h2" id="feat-h" data-split style="margin-top:18px"><?php echo bx_t( 'featured', 'heading' ); // phpcs:ignore ?></h2></div>
			<div class="sec-head__r"><?php echo bx_link( bx_f( 'featured', 'link' ), 'link', true ); // phpcs:ignore ?><div style="display:flex;gap:10px"><button class="round-btn" type="button" data-prev aria-label="<?php esc_attr_e( 'Previous products', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-chev-l' ); // phpcs:ignore ?></button><button class="round-btn" type="button" data-next aria-label="<?php esc_attr_e( 'Next products', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-chev-r' ); // phpcs:ignore ?></button></div></div></div>
		<div class="carousel" data-carousel><div class="track" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Featured products', 'byraluxe' ); ?>"><?php foreach ( $bx_feat as $bx_pid ) { echo bx_pcard( $bx_pid ); } // phpcs:ignore ?></div></div>
	</div>
</section>

<?php
$bx_sp  = bx_prod( (int) bx_f( 'spotlight', 'product' ) );
$bx_spb = bx_rows( 'spotlight', 'benefits' );
if ( $bx_sp ) :
	?>
<section class="spot section dark" aria-labelledby="spot-h">
	<div class="wrap spot__grid">
		<div class="spot__media" data-reveal><div class="frame"><?php echo bx_img( bx_f( 'spotlight', 'image' ), array( 'data-parallax' => '4', 'sizes' => '(min-width: 900px) 50vw, 90vw' ) ); // phpcs:ignore ?></div></div>
		<div class="spot__text">
			<p class="eyebrow"><?php echo bx_e( bx_f( 'spotlight', 'eyebrow' ) ); ?></p>
			<h2 class="display h2" id="spot-h" data-split><?php echo bx_t( 'spotlight', 'heading' ); // phpcs:ignore ?></h2>
			<p class="lead"><?php echo bx_e( bx_f( 'spotlight', 'lead' ) ); ?></p>
			<div class="mini-benefits">
				<?php foreach ( $bx_spb as $b ) : ?>
					<div class="mb"><?php echo bx_icon( $b['icon'] ); // phpcs:ignore ?><div><h3><?php echo esc_html( $b['title'] ); ?></h3><p><?php echo esc_html( $b['text'] ); ?></p></div></div>
				<?php endforeach; ?>
			</div>
			<div class="spot__cta"><a class="btn btn--gold" href="<?php echo esc_url( $bx_sp['url'] ); ?>"><?php echo esc_html( (string) bx_f( 'spotlight', 'button_label' ) ); ?> <?php echo bx_arrow(); // phpcs:ignore ?></a><?php echo bx_price_html( $bx_sp ); // phpcs:ignore ?></div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
$bx_pill = function ( $n ) {
	$id  = (int) bx_f( 'statement', 'pill' . $n );
	$url = bx_img_url( $id );
	if ( ! $url ) {
		return '';
	}
	return '<span class="pillimg" style="background-image:url(' . esc_url( $url ) . ')" role="img" aria-label="' . esc_attr( get_post_meta( $id, '_wp_attachment_image_alt', true ) ) . '"></span>';
};
?>
<section class="statement section" aria-label="<?php esc_attr_e( 'Byraluxe statement', 'byraluxe' ); ?>"><div class="wrap"><p class="display" data-reveal><?php echo bx_t( 'statement', 'part1' ); // phpcs:ignore ?> <?php echo $bx_pill( 1 ); // phpcs:ignore ?> <?php echo bx_t( 'statement', 'part2' ); // phpcs:ignore ?> <?php echo $bx_pill( 2 ); // phpcs:ignore ?> <?php echo bx_t( 'statement', 'part3' ); // phpcs:ignore ?> <?php echo $bx_pill( 3 ); // phpcs:ignore ?> <?php echo bx_t( 'statement', 'part4' ); // phpcs:ignore ?></p></div></section>

<?php
$bx_steps = array();
foreach ( bx_rows( 'ritual', 'steps' ) as $st ) {
	$pd = bx_prod( (int) $st['product'] );
	if ( $pd ) {
		$bx_steps[] = array( 'p' => $pd, 'n' => $st['number'], 'verb' => $st['verb'], 'line' => $st['line'] );
	}
}
if ( $bx_steps ) :
	?>
<section class="ritual section dark" id="ritual" aria-labelledby="rit-h">
	<div class="wrap ritual__grid">
		<div class="ritual__list" data-ritual>
			<p class="eyebrow"><?php echo bx_e( bx_f( 'ritual', 'eyebrow' ) ); ?></p>
			<h2 class="display h2" id="rit-h" data-split><?php echo bx_t( 'ritual', 'heading' ); // phpcs:ignore ?></h2>
			<?php foreach ( $bx_steps as $s ) : ?>
				<div class="ritem" data-name="<?php echo esc_attr( $s['p']['name'] ); ?>" data-thumb="<?php echo esc_url( bx_img_url( $s['p']['img'] ) ); ?>"><button class="ritem__btn" type="button" aria-expanded="false"><span class="ritem__n"><?php echo esc_html( $s['n'] ); ?></span><span class="ritem__t"><?php echo esc_html( $s['verb'] ); ?></span><span class="ritem__go"><?php echo bx_icon( 'i-arrow' ); // phpcs:ignore ?></span></button><div class="ritem__more"><div><span class="ritem__prod"><?php echo esc_html( $s['p']['name'] ); ?></span><p><?php echo esc_html( $s['line'] ); ?> <a class="link" style="margin-left:10px" href="<?php echo esc_url( $s['p']['url'] ); ?>"><?php esc_html_e( 'View', 'byraluxe' ); ?> <?php echo bx_icon( 'i-arrow' ); // phpcs:ignore ?></a></p></div></div><span class="ritem__rule"></span></div>
			<?php endforeach; ?>
			<?php if ( bx_f( 'ritual', 'note' ) ) : ?><p class="note" style="margin-top:22px;color:rgba(245,237,224,.6)"><?php echo bx_e( bx_f( 'ritual', 'note' ) ); ?></p><?php endif; ?>
		</div>
		<div class="ritual__stage">
			<?php foreach ( $bx_steps as $s ) : ?>
				<div class="rimg"><?php echo bx_img( $s['p']['ritual'], array( 'sizes' => '(min-width: 900px) 40vw, 90vw' ) ); // phpcs:ignore ?></div>
			<?php endforeach; ?>
			<div class="rchip"><img src="<?php echo esc_url( bx_img_url( $bx_steps[0]['p']['img'] ) ); ?>" alt="" width="40" height="40"><b><?php echo esc_html( $bx_steps[0]['p']['name'] ); ?></b></div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php $bx_panels = bx_rows( 'panels', 'items' ); ?>
<?php if ( $bx_panels ) : ?>
<section class="panels" aria-label="<?php esc_attr_e( 'Ingredients', 'byraluxe' ); ?>">
	<?php foreach ( $bx_panels as $pn ) : ?>
		<?php $bx_pl = is_array( $pn['button'] ) ? $pn['button'] : array(); ?>
		<a class="panel" href="<?php echo esc_url( $bx_pl['url'] ?? '#' ); ?>"><?php echo bx_img( $pn['image'], array( 'alt' => '', 'sizes' => '(min-width: 900px) 33vw, 100vw' ) ); // phpcs:ignore ?><?php echo bx_icon( $pn['icon'], 'i-top' ); // phpcs:ignore ?><h3><?php echo esc_html( $pn['title'] ); ?>,<br><em><?php echo esc_html( $pn['accent'] ); ?>.</em></h3><span class="btn btn--ghost btn--sm"><?php echo esc_html( $bx_pl['title'] ?? '' ); ?></span></a>
	<?php endforeach; ?>
</section>
<?php endif; ?>

<section class="whysec section dark dark--soft" aria-labelledby="why-h">
	<div class="wrap">
		<div class="sec-head"><div><p class="eyebrow" data-reveal><?php echo bx_e( bx_f( 'why', 'eyebrow' ) ); ?></p><h2 class="display h2" id="why-h" data-split style="margin-top:18px"><?php echo bx_t( 'why', 'heading' ); // phpcs:ignore ?></h2></div></div>
		<div class="why__grid">
			<?php foreach ( bx_rows( 'why', 'items' ) as $k => $w ) : ?>
				<div class="why" data-reveal style="--d:<?php echo esc_attr( $k * 0.06 ); ?>s"><span class="why__ic"><?php echo bx_icon( $w['icon'] ); // phpcs:ignore ?></span><h3><?php echo esc_html( $w['title'] ); ?></h3><p><?php echo esc_html( $w['text'] ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php echo bx_marquee( bx_rows( 'marquee2', 'items' ), true, true ); // phpcs:ignore ?>

<?php $bx_notes = bx_rows( 'notes', 'items' ); ?>
<section class="notes section" aria-labelledby="notes-h">
	<div class="wrap">
		<div class="sec-head"><div><p class="eyebrow" data-reveal><?php echo bx_e( bx_f( 'notes', 'eyebrow' ) ); ?></p><h2 class="display h2" id="notes-h" data-split style="margin-top:18px"><?php echo bx_t( 'notes', 'heading' ); // phpcs:ignore ?></h2></div>
			<div class="sec-head__r"><span class="counter" data-count aria-live="polite">1 / <?php echo (int) count( $bx_notes ); ?></span><div style="display:flex;gap:10px"><button class="round-btn" type="button" data-prev aria-label="<?php esc_attr_e( 'Previous', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-chev-l' ); // phpcs:ignore ?></button><button class="round-btn" type="button" data-next aria-label="<?php esc_attr_e( 'Next', 'byraluxe' ); ?>"><?php echo bx_icon( 'i-chev-r' ); // phpcs:ignore ?></button></div></div></div>
		<div class="carousel" data-carousel><div class="track" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Product notes', 'byraluxe' ); ?>">
			<?php
			foreach ( $bx_notes as $n ) :
				$pd = bx_prod( (int) $n['product'] );
				if ( ! $pd ) {
					continue;
				}
				?>
				<article class="rnote"><div class="note__img"><?php echo bx_img( $pd['note_img'], array( 'sizes' => '(min-width: 900px) 25vw, 70vw' ) ); // phpcs:ignore ?></div><div class="note__card"><div class="note__src"><?php echo bx_icon( $n['icon'] ); // phpcs:ignore ?><span><?php echo esc_html( $n['source'] ); ?></span></div><p class="note__q"><?php echo bx_acc( $n['quote'] ); // phpcs:ignore ?></p><div class="note__chips"><?php foreach ( array_slice( $pd['ings'], 0, 3 ) as $ing ) { echo '<span>' . bx_icon( $ing['icon'] ) . esc_html( $ing['title'] ) . '</span>'; } // phpcs:ignore ?></div><a class="note__prod" href="<?php echo esc_url( $pd['url'] ); ?>"><?php echo bx_img( $pd['img'], array( 'alt' => '', 'width' => 46, 'height' => 46, 'no-srcset' => true ) ); // phpcs:ignore ?><span><b><?php echo esc_html( $pd['name'] ); ?></b><span><?php echo esc_html( bx_money( $pd['price'] ) ); ?></span></span><?php echo bx_icon( 'i-arrow-ur', 'i--sm' ); // phpcs:ignore ?></a></div></article>
			<?php endforeach; ?>
		</div></div>
	</div>
</section>

<section class="faq section" id="faq" aria-labelledby="faq-h">
	<div class="wrap faq__grid">
		<div><p class="eyebrow" data-reveal><?php echo bx_e( bx_f( 'faq', 'eyebrow' ) ); ?></p><h2 class="display h2" id="faq-h" data-split style="margin:18px 0 36px"><?php echo bx_t( 'faq', 'heading' ); // phpcs:ignore ?></h2>
			<div class="acc"><?php bx_faq_items( $bx_ids_of( 'faq', 'faqs' ), true ); ?></div>
			<p style="margin-top:28px"><?php echo bx_link( bx_f( 'faq', 'link' ), 'link', true ); // phpcs:ignore ?></p></div>
		<?php bx_help_card( 'faq' ); ?>
	</div>
</section>

<?php $bx_mos = bx_rows( 'mosaic', 'images' ); ?>
<?php if ( $bx_mos ) : ?>
<section class="mosaic" aria-label="<?php esc_attr_e( 'Inside the world of Byraluxe', 'byraluxe' ); ?>">
	<?php foreach ( array_slice( $bx_mos, 0, 4 ) as $m ) { echo '<figure class="mt">' . bx_img( $m['image'], array( 'sizes' => '25vw' ) ) . '</figure>'; } // phpcs:ignore ?>
	<div class="mosaic__c"><?php echo bx_icon( (string) bx_f( 'mosaic', 'icon' ), 'i--lg' ); // phpcs:ignore ?><h2><?php echo bx_e( bx_f( 'mosaic', 'heading' ) ); ?></h2><p><?php echo bx_e( bx_f( 'mosaic', 'text' ) ); ?></p><?php echo bx_link( bx_f( 'mosaic', 'button' ), 'btn btn--dark btn--sm' ); // phpcs:ignore ?></div>
	<?php foreach ( array_slice( $bx_mos, 4, 4 ) as $m ) { echo '<figure class="mt">' . bx_img( $m['image'], array( 'sizes' => '25vw' ) ) . '</figure>'; } // phpcs:ignore ?>
</section>
<?php endif; ?>

<section class="closing section dark" aria-labelledby="close-h">
	<div class="wrap closing__in">
		<?php echo bx_img( $bx_mark, array( 'class' => 'closing__mark', 'alt' => '', 'no-srcset' => true ) ); // phpcs:ignore ?>
		<h2 class="display h1" id="close-h" data-split><?php echo bx_t( 'closing', 'heading' ); // phpcs:ignore ?></h2>
		<div class="closing__row"><?php echo bx_link( bx_f( 'closing', 'cta1' ), 'btn btn--gold', true ); // phpcs:ignore ?><?php echo bx_link( bx_f( 'closing', 'cta2' ), 'btn btn--ghost' ); // phpcs:ignore ?></div>
	</div>
</section>
