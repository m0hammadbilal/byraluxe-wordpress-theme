<?php
/**
 * Secure Custom Fields: field groups registered in code from inc/data/schema.json.
 * Keys are stable (field_bx_<page>_<section>_<name>) so values survive theme updates.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field key prefix of a page. Cart, Checkout, Account and Tracking share the commerce group.
 */
function bx_page_prefix( $key ) {
	return in_array( $key, array( 'cart', 'checkout', 'account', 'tracking' ), true ) ? 'bx_commerce' : 'bx_' . $key;
}

/**
 * Convert one schema field into an SCF field array.
 */
function bx_field( $f, $key, $name ) {
	$field = array(
		'key'          => $key,
		'label'        => $f['label'],
		'name'         => $name,
		'instructions' => isset( $f['instructions'] ) ? $f['instructions'] : '',
		'required'     => 0,
	);
	switch ( $f['type'] ) {
		case 'textarea':
			if ( ! empty( $f['readonly'] ) ) {
				$field['type']    = 'message';
				$field['message'] = $f['default'];
				$field['esc_html'] = 1;
				break;
			}
			$field += array( 'type' => 'textarea', 'rows' => isset( $f['rows'] ) ? (int) $f['rows'] : 4, 'new_lines' => '' );
			break;
		case 'image':
			$field += array( 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all' );
			break;
		case 'link':
			$field += array( 'type' => 'link', 'return_format' => 'array' );
			break;
		case 'select':
			$choices = array();
			foreach ( $f['choices'] as $c ) {
				$choices[ $c ] = str_replace( 'i-', '', $c );
			}
			$field += array( 'type' => 'select', 'choices' => $choices, 'return_format' => 'value', 'allow_null' => 0, 'ui' => 1 );
			break;
		case 'number':
			$field += array( 'type' => 'number' );
			break;
		case 'relationship':
			$field += array(
				'type'          => 'relationship',
				'post_type'     => (array) $f['post_type'],
				'return_format' => 'id',
				'filters'       => array( 'search' ),
				'elements'      => array( 'featured_image' ),
				'min'           => 0,
				'max'           => '',
			);
			break;
		case 'post_object':
			$field += array( 'type' => 'post_object', 'post_type' => (array) $f['post_type'], 'return_format' => 'id', 'allow_null' => 1, 'multiple' => 0, 'ui' => 1 );
			break;
		case 'repeater':
			$subs      = array();
			$collapsed = '';
			foreach ( $f['sub'] as $sub ) {
				$sub_key = $key . '_' . $sub['name'];
				$subs[]  = bx_field( $sub, $sub_key, $sub['name'] );
				if ( isset( $f['title_from'] ) && $f['title_from'] === $sub['name'] ) {
					$collapsed = $sub_key;
				}
			}
			$field += array(
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => __( 'Add item', 'byraluxe' ),
				'sub_fields'   => $subs,
				'collapsed'    => $collapsed,
				'min'          => isset( $f['min'] ) ? (int) $f['min'] : 0,
				'max'          => isset( $f['max'] ) ? (int) $f['max'] : 0,
			);
			break;
		default:
			$field += array( 'type' => 'text' );
	}
	return $field;
}

/**
 * Sections to fields with tabs. $flat = true keeps field names unprefixed (products).
 */
function bx_build_fields( $sections, $prefix, $flat = false, $placement = 'left' ) {
	$out = array();
	foreach ( $sections as $sec ) {
		$out[] = array(
			'key'       => 'field_' . $prefix . '_' . $sec['key'] . '_tab',
			'label'     => $sec['label'],
			'name'      => '',
			'type'      => 'tab',
			'placement' => $placement,
			'endpoint'  => 0,
		);
		foreach ( $sec['fields'] as $f ) {
			$name  = $flat ? $f['name'] : $sec['key'] . '_' . $f['name'];
			$key   = 'field_' . $prefix . '_' . ( $flat ? '' : $sec['key'] . '_' ) . $f['name'];
			$out[] = bx_field( $f, $key, $name );
		}
	}
	return $out;
}

function bx_register_field_groups() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$s = bx_schema();
	if ( empty( $s['pages'] ) ) {
		return;
	}

	// Editorial pages: one field group per page template, tabs named like the visible sections.
	foreach ( $s['pages'] as $key => $page ) {
		if ( in_array( $key, array( 'checkout', 'account', 'tracking' ), true ) ) {
			continue; // Cart, Checkout, Account and Tracking share one hero group (template commerce.php).
		}
		$prefix   = bx_page_prefix( $key );
		$commerce = 'page-templates/commerce.php' === $page['template'];
		acf_add_local_field_group(
			array(
				'key'            => 'group_' . $prefix,
				/* translators: %s page title */
				'title'          => $commerce ? __( 'Byraluxe: shop page header', 'byraluxe' ) : sprintf( __( 'Byraluxe: %s content', 'byraluxe' ), $page['title'] ),
				'fields'         => bx_build_fields( $page['sections'], $prefix, false, count( $page['sections'] ) > 6 ? 'left' : 'top' ),
				'location'       => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => $page['template'] ) ) ),
				'position'       => 'acf_after_title',
				'style'          => 'default',
				'label_placement' => 'top',
				'instruction_placement' => 'label',
				'hide_on_screen' => $commerce ? array() : array( 'the_content' ),
			)
		);
	}

	// Global settings.
	$ctx_rule = function_exists( 'acf_add_options_page' )
		? array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'byraluxe-settings' ) ) )
		: array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) bx_global_ctx() ) ) );
	if ( function_exists( 'acf_add_options_page' ) ) {
		acf_add_options_page(
			array(
				'page_title'  => __( 'Byraluxe Settings', 'byraluxe' ),
				'menu_title'  => __( 'Byraluxe Settings', 'byraluxe' ),
				'menu_slug'   => 'byraluxe-settings',
				'capability'  => 'edit_pages',
				'position'    => 59,
				'icon_url'    => 'dashicons-star-filled',
				'redirect'    => false,
				'autoload'    => true,
			)
		);
	}
	acf_add_local_field_group(
		array(
			'key'      => 'group_bx_global',
			'title'    => __( 'Byraluxe: shared content', 'byraluxe' ),
			'fields'   => bx_build_fields( $s['global']['sections'], 'bx_global', false, 'left' ),
			'location' => $ctx_rule,
			'style'    => 'default',
		)
	);

	// Products: editorial fields on the standard WooCommerce product screen.
	acf_add_local_field_group(
		array(
			'key'      => 'group_bx_product',
			'title'    => __( 'Byraluxe: product page content', 'byraluxe' ),
			'fields'   => bx_build_fields( $s['product']['sections'], 'bx_product', true, 'left' ),
			'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ) ) ),
			'position' => 'normal',
			'style'    => 'default',
		)
	);

	// FAQs.
	acf_add_local_field_group(
		array(
			'key'      => 'group_bx_faq',
			'title'    => __( 'Answer', 'byraluxe' ),
			'fields'   => array(
				array(
					'key'          => 'field_bx_faq_answer',
					'label'        => __( 'Answer', 'byraluxe' ),
					'name'         => 'answer',
					'type'         => 'textarea',
					'rows'         => 5,
					'new_lines'    => '',
					'instructions' => __( 'Plain text. The question is the title above.', 'byraluxe' ),
				),
			),
			'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'bx_faq' ) ) ),
			'position' => 'acf_after_title',
			'style'    => 'default',
		)
	);
}
add_action( 'acf/init', 'bx_register_field_groups' );

/**
 * Walk a schema field list and return [ field key => default value ] for seeding. Used by the importer.
 */
function bx_schema_key( $prefix, $section, $name, $flat = false ) {
	return 'field_' . $prefix . '_' . ( $flat ? '' : $section . '_' ) . $name;
}
