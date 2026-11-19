<?php
/**
 * FAQs page: groups come from FAQs > FAQ groups, questions from FAQs.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
bx_page_hero( true );
$bx_groups = get_terms(
	array(
		'taxonomy'   => 'bx_faq_group',
		'hide_empty' => true,
		'orderby'    => 'term_id',
	)
);
?>
<section class="faq section"><div class="wrap faq__grid"><div>
	<?php if ( ! is_wp_error( $bx_groups ) ) : ?>
		<?php
		foreach ( $bx_groups as $g ) :
			$ids = get_posts(
				array(
					'post_type'      => 'bx_faq',
					'post_status'    => 'publish',
					'posts_per_page' => 100,
					'orderby'        => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
					'fields'         => 'ids',
					'tax_query'      => array( array( 'taxonomy' => 'bx_faq_group', 'terms' => $g->term_id ) ), // phpcs:ignore
				)
			);
			?>
			<h2 class="eyebrow" style="margin:0 0 20px"><?php echo esc_html( $g->name ); ?></h2><div class="acc" style="margin-bottom:48px"><?php bx_faq_items( $ids ); ?></div>
		<?php endforeach; ?>
	<?php endif; ?>
</div>
<?php bx_help_card( 'help', '' ); ?></div></section>
<?php
$bx_qa = array();
foreach ( get_posts( array( 'post_type' => 'bx_faq', 'post_status' => 'publish', 'posts_per_page' => 100, 'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ) ) ) as $bx_q ) {
	$bx_qa[] = array(
		'@type'          => 'Question',
		'name'           => get_the_title( $bx_q ),
		'acceptedAnswer' => array( '@type' => 'Answer', 'text' => (string) bx_gf( 'answer', $bx_q->ID ) ),
	);
}
if ( $bx_qa ) {
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $bx_qa ) ) . '</script>'; // phpcs:ignore
}
