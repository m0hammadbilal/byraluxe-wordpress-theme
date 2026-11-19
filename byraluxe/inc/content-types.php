<?php
/**
 * FAQ post type and group taxonomy.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bx_register_types() {
	register_post_type(
		'bx_faq',
		array(
			'labels'              => array(
				'name'          => __( 'FAQs', 'byraluxe' ),
				'singular_name' => __( 'FAQ', 'byraluxe' ),
				'add_new_item'  => __( 'Add new FAQ', 'byraluxe' ),
				'edit_item'     => __( 'Edit FAQ', 'byraluxe' ),
				'menu_name'     => __( 'FAQs', 'byraluxe' ),
				'title_field'   => __( 'Question', 'byraluxe' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-editor-help',
			'menu_position'       => 25,
			'supports'            => array( 'title', 'page-attributes' ),
			'hierarchical'        => false,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'capability_type'     => 'post',
		)
	);
	register_taxonomy(
		'bx_faq_group',
		'bx_faq',
		array(
			'labels'            => array(
				'name'          => __( 'FAQ groups', 'byraluxe' ),
				'singular_name' => __( 'FAQ group', 'byraluxe' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'rewrite'           => false,
		)
	);
}
add_action( 'init', 'bx_register_types' );

// Keep the FAQ title box labelled "Question".
add_filter(
	'enter_title_here',
	function ( $text, $post ) {
		return ( $post && 'bx_faq' === $post->post_type ) ? __( 'Enter the question', 'byraluxe' ) : $text;
	},
	10,
	2
);
