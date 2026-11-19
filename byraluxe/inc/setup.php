<?php
/**
 * Appearance > Byraluxe Setup: plugin checklist and the one-click "Install Byraluxe Demo" importer.
 *
 * The importer is versioned, resumable and idempotent: records are found by a stable source ID (_bx_source meta)
 * before anything is created, and a post that has been seeded once (_bx_seeded) is never written to again, so
 * client edits (including cleared fields) survive re-runs, theme updates and reactivation.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BX_SETUP_VERSION = '1.0.0';

/* ---------------------------------------------------------------------------------------------
 * Plugins
 * ------------------------------------------------------------------------------------------- */

function bx_plugins() {
	return array(
		'woocommerce'          => array(
			'name'  => 'WooCommerce',
			'file'  => 'woocommerce/woocommerce.php',
			'why'   => __( 'Products, prices, stock, fragrance variations, cart, checkout and orders.', 'byraluxe' ),
			'ready' => class_exists( 'WooCommerce' ),
		),
		'secure-custom-fields' => array(
			'name'  => 'Secure Custom Fields',
			'file'  => 'secure-custom-fields/secure-custom-fields.php',
			'why'   => __( 'The editable headings, text, images and buttons on every page.', 'byraluxe' ),
			'ready' => function_exists( 'acf_add_local_field_group' ),
		),
		'contact-form-7'       => array(
			'name'  => 'Contact Form 7',
			'file'  => 'contact-form-7/wp-contact-form-7.php',
			'why'   => __( 'The contact form and the newsletter form.', 'byraluxe' ),
			'ready' => class_exists( 'WPCF7_ContactForm' ),
		),
	);
}

function bx_deps_ready() {
	foreach ( bx_plugins() as $p ) {
		if ( ! $p['ready'] ) {
			return false;
		}
	}
	return true;
}

/**
 * After WooCommerce or another dependency is activated, return to the setup screen instead of its own wizard.
 */
add_action(
	'activated_plugin',
	function ( $plugin ) {
		foreach ( bx_plugins() as $p ) {
			if ( $p['file'] === $plugin ) {
				delete_transient( '_wc_activation_redirect' );
				set_transient( 'bx_goto_setup', 1, 120 );
			}
		}
	}
);
add_action( 'after_switch_theme', function () {
	set_transient( 'bx_goto_setup', 1, 120 );
} );
add_action(
	'admin_init',
	function () {
		if ( get_transient( 'bx_goto_setup' ) && current_user_can( 'manage_options' ) && ! wp_doing_ajax() ) {
			delete_transient( 'bx_goto_setup' );
			wp_safe_redirect( admin_url( 'themes.php?page=byraluxe-setup' ) );
			exit;
		}
	}
);
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( get_option( 'bx_setup_done' ) || ! current_user_can( 'manage_options' ) || ( $screen && 'appearance_page_byraluxe-setup' === $screen->id ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p><strong>Byraluxe:</strong> ' . esc_html__( 'finish setting up your site.', 'byraluxe' ) . ' <a href="' . esc_url( admin_url( 'themes.php?page=byraluxe-setup' ) ) . '">' . esc_html__( 'Open Byraluxe Setup', 'byraluxe' ) . '</a></p></div>';
	}
);
add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Byraluxe Setup', 'byraluxe' ), __( 'Byraluxe Setup', 'byraluxe' ), 'manage_options', 'byraluxe-setup', 'bx_setup_page' );
	}
);

/* ---------------------------------------------------------------------------------------------
 * Setup screen
 * ------------------------------------------------------------------------------------------- */

function bx_conflicts() {
	$out = array();
	if ( 'page' === get_option( 'show_on_front' ) && get_option( 'page_on_front' ) ) {
		$ids = bx_ids();
		if ( empty( $ids['pages']['home'] ) || (int) $ids['pages']['home'] !== (int) get_option( 'page_on_front' ) ) {
			/* translators: %s page title */
			$out[] = sprintf( __( 'The front page is already set to "%s".', 'byraluxe' ), get_the_title( (int) get_option( 'page_on_front' ) ) );
		}
	}
	$locs = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( array( 'primary_left', 'primary_right', 'mobile', 'footer_shop', 'footer_explore', 'footer_care' ) as $l ) {
		if ( ! empty( $locs[ $l ] ) ) {
			$menu = wp_get_nav_menu_object( $locs[ $l ] );
			if ( $menu && 0 !== strpos( $menu->name, 'Byraluxe ' ) ) {
				/* translators: 1 location, 2 menu name */
				$out[] = sprintf( __( 'The "%1$s" menu location already uses the menu "%2$s".', 'byraluxe' ), $l, $menu->name );
			}
		}
	}
	return $out;
}

function bx_setup_steps() {
	return array(
		'media'    => __( 'Import images into the Media Library', 'byraluxe' ),
		'content'  => __( 'Create product categories and FAQs', 'byraluxe' ),
		'products' => __( 'Create the four products and fragrance variations', 'byraluxe' ),
		'forms'    => __( 'Create the contact and newsletter forms', 'byraluxe' ),
		'pages'    => __( 'Create pages and fill every field', 'byraluxe' ),
		'options'  => __( 'Fill shared settings (logo, footer, contact details)', 'byraluxe' ),
		'menus'    => __( 'Create menus and assign locations', 'byraluxe' ),
		'woo'      => __( 'Connect shop, cart, checkout and account pages', 'byraluxe' ),
		'finish'   => __( 'Finish', 'byraluxe' ),
	);
}

function bx_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$plugins = bx_plugins();
	$ready   = bx_deps_ready();
	$report  = get_option( 'bx_setup_report', array() );
	$done    = get_option( 'bx_setup_done' );
	$conf    = $ready ? bx_conflicts() : array();
	$mods    = defined( 'DISALLOW_FILE_MODS' ) && DISALLOW_FILE_MODS;
	?>
<div class="wrap">
	<h1>Byraluxe Setup</h1>
	<p><?php esc_html_e( 'Two short steps: add the three plugins, then click "Install Byraluxe Demo". It fills every page, menu, product and editable field. You can run it again safely: it never duplicates content and never overwrites what you have edited.', 'byraluxe' ); ?></p>

	<h2><?php esc_html_e( '1. Plugins', 'byraluxe' ); ?></h2>
	<table class="widefat striped" style="max-width:860px"><tbody>
	<?php foreach ( $plugins as $slug => $p ) : ?>
		<?php
		$installed = file_exists( WP_PLUGIN_DIR . '/' . $p['file'] );
		?>
		<tr>
			<td><strong><?php echo esc_html( $p['name'] ); ?></strong><br><span class="description"><?php echo esc_html( $p['why'] ); ?></span></td>
			<td style="width:260px">
				<?php if ( $p['ready'] ) : ?>
					<span style="color:#00a32a">&#10003; <?php esc_html_e( 'Installed and active', 'byraluxe' ); ?></span>
				<?php elseif ( $installed ) : ?>
					<a class="button button-primary" href="<?php echo esc_url( wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $p['file'] ) ), 'activate-plugin_' . $p['file'] ) ); ?>"><?php esc_html_e( 'Activate', 'byraluxe' ); ?></a>
				<?php elseif ( $mods || ! current_user_can( 'install_plugins' ) ) : ?>
					<span class="description"><?php esc_html_e( 'Your host does not allow installing plugins from the dashboard. Ask your host or developer to install and activate it, then return here.', 'byraluxe' ); ?></span>
				<?php else : ?>
					<a class="button button-primary" href="<?php echo esc_url( wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=' . $slug ), 'install-plugin_' . $slug ) ); ?>"><?php esc_html_e( 'Install now', 'byraluxe' ); ?></a>
				<?php endif; ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</tbody></table>
	<?php if ( ! $ready ) : ?>
		<p class="description"><?php esc_html_e( 'After installing a plugin, click Activate. This screen reopens automatically and the next step appears when all three are active.', 'byraluxe' ); ?></p>
	<?php endif; ?>

	<h2><?php esc_html_e( '2. Install Byraluxe Demo', 'byraluxe' ); ?></h2>
	<?php if ( ! $ready ) : ?>
		<p><em><?php esc_html_e( 'Available once the three plugins above are active.', 'byraluxe' ); ?></em></p>
	<?php else : ?>
		<?php if ( $conf ) : ?>
			<div class="notice notice-info inline"><p><strong><?php esc_html_e( 'Existing settings found. They will be left as they are:', 'byraluxe' ); ?></strong></p><ul style="list-style:disc;margin-left:20px"><?php foreach ( $conf as $c ) { echo '<li>' . esc_html( $c ) . '</li>'; } ?></ul>
			<p><label><input type="checkbox" id="bx-force"> <?php esc_html_e( 'Replace these with the Byraluxe homepage and menus', 'byraluxe' ); ?></label></p></div>
		<?php endif; ?>
		<p><button type="button" class="button button-primary button-hero" id="bx-run"><?php echo $done ? esc_html__( 'Run Byraluxe setup again (safe)', 'byraluxe' ) : esc_html__( 'Install Byraluxe Demo', 'byraluxe' ); ?></button></p>
		<ol id="bx-steps" style="max-width:860px">
			<?php foreach ( bx_setup_steps() as $id => $label ) : ?>
				<li data-step="<?php echo esc_attr( $id ); ?>"><span class="bx-s" style="display:inline-block;min-width:90px;font-weight:600;color:#787c82"><?php esc_html_e( 'waiting', 'byraluxe' ); ?></span> <?php echo esc_html( $label ); ?></li>
			<?php endforeach; ?>
		</ol>
		<pre id="bx-log" style="max-width:860px;max-height:240px;overflow:auto;background:#f6f7f7;border:1px solid #dcdcde;padding:10px;display:none"></pre>
		<?php if ( $done ) : ?>
			<p><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View your site', 'byraluxe' ); ?></a>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=byraluxe-settings' ) ); ?>"><?php esc_html_e( 'Edit shared content', 'byraluxe' ); ?></a></p>
		<?php endif; ?>
		<?php if ( $report ) : ?>
			<h3><?php esc_html_e( 'Last setup report', 'byraluxe' ); ?></h3>
			<pre style="max-width:860px;max-height:260px;overflow:auto;background:#f6f7f7;border:1px solid #dcdcde;padding:10px"><?php echo esc_html( implode( "\n", array_map( 'strval', (array) $report ) ) ); ?></pre>
		<?php endif; ?>
		<script>
		(function () {
			var steps = <?php echo wp_json_encode( array_keys( bx_setup_steps() ) ); ?>, btn = document.getElementById('bx-run'), box = document.getElementById('bx-log'), force = document.getElementById('bx-force');
			var ajax = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>, nonce = <?php echo wp_json_encode( wp_create_nonce( 'bx_setup' ) ); ?>, token = String(Date.now());
			function st(id, text, color) { var li = document.querySelector('[data-step="' + id + '"] .bx-s'); if (li) { li.textContent = text; li.style.color = color || '#787c82'; } }
			function log(lines) { if (!lines || !lines.length) return; box.style.display = 'block'; box.textContent += lines.join('\n') + '\n'; box.scrollTop = box.scrollHeight; }
			function fail(id, msg) { st(id, 'stopped', '#d63638'); log(['STOPPED: ' + msg + ' Click the button again; setup resumes where it stopped.']); btn.disabled = false; }
			function run(i, off) {
				if (i >= steps.length) { btn.disabled = false; btn.textContent = 'Run Byraluxe setup again (safe)'; log(['Setup finished. Reload this page to see the report.']); return; }
				var id = steps[i]; st(id, 'running…', '#2271b1');
				var fd = new FormData(); fd.append('action', 'bx_setup_step'); fd.append('_wpnonce', nonce); fd.append('step', id); fd.append('offset', off); fd.append('token', token); fd.append('force', force && force.checked ? '1' : '0');
				fetch(ajax, { method: 'POST', credentials: 'same-origin', body: fd }).then(function (r) { return r.json(); }).then(function (r) {
					if (!r || !r.success) { fail(id, (r && r.data && r.data.message) || 'Unexpected response.'); return; }
					log(r.data.log);
					if (r.data.done) { st(id, 'done', '#00a32a'); run(i + 1, 0); } else { st(id, 'running… ' + r.data.progress, '#2271b1'); run(i, r.data.next); }
				}).catch(function () { fail(id, 'The request failed or timed out.'); });
			}
			btn.addEventListener('click', function () { btn.disabled = true; box.textContent = ''; run(0, 0); });
		})();
		</script>
	<?php endif; ?>
</div>
	<?php
}

/* ---------------------------------------------------------------------------------------------
 * AJAX runner
 * ------------------------------------------------------------------------------------------- */

function bx_ajax_setup_step() {
	check_ajax_referer( 'bx_setup' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'Not allowed.' ) );
	}
	if ( ! bx_deps_ready() ) {
		wp_send_json_error( array( 'message' => 'WooCommerce, Secure Custom Fields and Contact Form 7 must be active first.' ) );
	}
	$token = isset( $_POST['token'] ) ? sanitize_text_field( wp_unslash( $_POST['token'] ) ) : '';
	$lock  = get_transient( 'bx_setup_lock' );
	if ( $lock && $lock !== $token ) {
		wp_send_json_error( array( 'message' => 'Another setup run is in progress (it is locked for two minutes).' ) );
	}
	set_transient( 'bx_setup_lock', $token, 120 );
	$step   = isset( $_POST['step'] ) ? sanitize_key( wp_unslash( $_POST['step'] ) ) : '';
	$offset = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;
	$force  = ! empty( $_POST['force'] ) && '1' === $_POST['force'];
	$fn     = 'bx_step_' . $step;
	if ( ! array_key_exists( $step, bx_setup_steps() ) || ! function_exists( $fn ) ) {
		delete_transient( 'bx_setup_lock' );
		wp_send_json_error( array( 'message' => 'Unknown step.' ) );
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore
	}
	try {
		$res = $fn( $offset, $force );
	} catch ( Throwable $e ) {
		delete_transient( 'bx_setup_lock' );
		wp_send_json_error( array( 'message' => $step . ': ' . $e->getMessage() ) );
	}
	if ( ! empty( $res['log'] ) ) {
		$report = (array) get_option( 'bx_setup_report', array() );
		if ( 0 === $offset && 'media' === $step ) {
			$report = array( 'Run started ' . gmdate( 'Y-m-d H:i:s' ) . ' UTC' );
		}
		update_option( 'bx_setup_report', array_slice( array_merge( $report, $res['log'] ), -200 ), false );
	}
	if ( 'finish' === $step ) {
		delete_transient( 'bx_setup_lock' );
	}
	wp_send_json_success( $res );
}
add_action( 'wp_ajax_bx_setup_step', 'bx_ajax_setup_step' );

/* ---------------------------------------------------------------------------------------------
 * Importer helpers
 * ------------------------------------------------------------------------------------------- */

function bx_set_id( $group, $key, $id ) {
	$ids                   = bx_ids();
	$ids[ $group ][ $key ] = (int) $id;
	update_option( 'bx_ids', $ids, false );
}

function bx_find_by_source( $source, $post_type ) {
	$found = get_posts(
		array(
			'post_type'      => $post_type,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_bx_source', // phpcs:ignore
			'meta_value'     => $source, // phpcs:ignore
			'no_found_rows'  => true,
		)
	);
	return $found ? (int) $found[0] : 0;
}

function bx_media_id( $file ) {
	if ( ! $file || ! is_string( $file ) ) {
		return 0;
	}
	$ids = bx_ids();
	if ( ! empty( $ids['media'][ $file ] ) && get_post( $ids['media'][ $file ] ) ) {
		return (int) $ids['media'][ $file ];
	}
	$id = bx_find_by_source( 'media:' . $file, 'attachment' );
	if ( $id ) {
		bx_set_id( 'media', $file, $id );
	}
	return $id;
}

function bx_limit_sizes( $sizes ) {
	return array_intersect_key( $sizes, array_flip( array( 'thumbnail', 'medium', 'large' ) ) );
}

function bx_import_media( $file ) {
	$existing = bx_media_id( $file );
	if ( $existing ) {
		return $existing;
	}
	$src = BX_DIR . '/assets/img/' . $file;
	if ( ! file_exists( $src ) ) {
		return new WP_Error( 'missing', 'Missing theme image ' . $file );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( $file );
	if ( ! $tmp || ! copy( $src, $tmp ) ) {
		return new WP_Error( 'copy', 'Could not copy ' . $file );
	}
	add_filter( 'intermediate_image_sizes_advanced', 'bx_limit_sizes' );
	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, ucwords( str_replace( array( '-', '_' ), ' ', pathinfo( $file, PATHINFO_FILENAME ) ) ) );
	remove_filter( 'intermediate_image_sizes_advanced', 'bx_limit_sizes' );
	if ( is_wp_error( $id ) ) {
		if ( file_exists( $tmp ) ) {
			wp_delete_file( $tmp );
		}
		return $id;
	}
	$s = bx_schema();
	update_post_meta( $id, '_bx_source', 'media:' . $file );
	update_post_meta( $id, '_wp_attachment_image_alt', isset( $s['alts'][ $file ] ) ? $s['alts'][ $file ] : '' );
	bx_set_id( 'media', $file, $id );
	return $id;
}

function bx_post_id_from_slug( $slug ) {
	if ( ! $slug ) {
		return 0;
	}
	if ( 0 === strpos( $slug, 'faq-' ) ) {
		return bx_find_by_source( 'faq:' . $slug, 'bx_faq' );
	}
	return bx_find_by_source( 'product:' . $slug, 'product' );
}

/**
 * Replace {tokens} in a URL or number default.
 */
function bx_resolve( $s ) {
	if ( ! is_string( $s ) || false === strpos( $s, '{' ) ) {
		return $s;
	}
	return preg_replace_callback(
		'/\{([a-z0-9:_-]+)\}/',
		function ( $m ) {
			$t = $m[1];
			if ( 0 === strpos( $t, 'cf7:' ) ) {
				$ids = bx_ids();
				$k   = substr( $t, 4 );
				return isset( $ids['forms'][ $k ] ) ? (string) $ids['forms'][ $k ] : '';
			}
			if ( 'year' === $t ) {
				return '{year}';
			}
			return bx_url( $t );
		},
		$s
	);
}

/**
 * Convert a schema default into a value update_field() accepts.
 */
function bx_seed_value( $f, $default ) {
	switch ( $f['type'] ) {
		case 'image':
			return $default ? bx_media_id( $default ) : '';
		case 'link':
			if ( is_array( $default ) ) {
				return array( 'title' => (string) ( $default['title'] ?? '' ), 'url' => bx_resolve( (string) ( $default['url'] ?? '' ) ), 'target' => (string) ( $default['target'] ?? '' ) );
			}
			return array( 'title' => '', 'url' => '', 'target' => '' );
		case 'relationship':
			return array_values( array_filter( array_map( 'bx_post_id_from_slug', (array) $default ) ) );
		case 'post_object':
			return $default ? bx_post_id_from_slug( $default ) : '';
		case 'number':
			$v = bx_resolve( (string) $default );
			return '' === $v ? '' : (int) $v;
		case 'repeater':
			$rows = array();
			foreach ( (array) $default as $row ) {
				$r = array();
				foreach ( $f['sub'] as $sub ) {
					$r[ $sub['name'] ] = bx_seed_value( $sub, array_key_exists( $sub['name'], (array) $row ) ? $row[ $sub['name'] ] : ( $sub['default'] ?? '' ) );
				}
				$rows[] = $r;
			}
			return $rows;
		default:
			return is_string( $default ) || is_numeric( $default ) ? (string) $default : '';
	}
}

/**
 * Seed all fields of one section list onto a post (or 'option'). $values overrides schema defaults.
 */
function bx_seed_fields( $sections, $prefix, $flat, $post_id, $values = array() ) {
	$n = 0;
	foreach ( $sections as $sec ) {
		foreach ( $sec['fields'] as $f ) {
			if ( ! empty( $f['readonly'] ) ) {
				continue;
			}
			$default = array_key_exists( $f['name'], $values ) ? $values[ $f['name'] ] : ( $f['default'] ?? '' );
			$value   = bx_seed_value( $f, $default );
			$key     = 'field_' . $prefix . '_' . ( $flat ? '' : $sec['key'] . '_' ) . $f['name'];
			update_field( $key, $value, $post_id );
			++$n;
		}
	}
	return $n;
}

/* ---------------------------------------------------------------------------------------------
 * Steps. Each returns array( 'done' => bool, 'next' => int, 'progress' => string, 'log' => string[] ).
 * ------------------------------------------------------------------------------------------- */

function bx_step_media( $offset ) {
	$s     = bx_schema();
	$files = array_merge( $s['media'], array( 'favicon.png' ) );
	$chunk = 5;
	$log   = array();
	foreach ( array_slice( $files, $offset, $chunk ) as $f ) {
		$had = bx_media_id( $f );
		$id  = bx_import_media( $f );
		if ( is_wp_error( $id ) ) {
			$log[] = 'Image ' . $f . ': ' . $id->get_error_message();
		} elseif ( ! $had ) {
			$log[] = 'Imported ' . $f;
		}
	}
	$next = $offset + $chunk;
	if ( $next >= count( $files ) ) {
		$icon = bx_media_id( 'favicon.png' );
		if ( $icon && ! get_option( 'site_icon' ) ) {
			update_option( 'site_icon', $icon );
		}
		$log[] = 'Images ready (' . count( $files ) . ').';
		return array( 'done' => true, 'next' => 0, 'progress' => '', 'log' => $log );
	}
	return array( 'done' => false, 'next' => $next, 'progress' => min( $next, count( $files ) ) . ' / ' . count( $files ), 'log' => $log );
}

function bx_step_content() {
	$log = array();
	foreach ( array( 'body' => 'Body', 'skin' => 'Skin', 'underarm' => 'Underarm' ) as $slug => $name ) {
		if ( ! get_term_by( 'slug', $slug, 'product_cat' ) ) {
			$r = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
			if ( is_wp_error( $r ) ) {
				throw new Exception( 'Category ' . $name . ': ' . $r->get_error_message() );
			}
			$log[] = 'Created category ' . $name;
		}
	}
	$group = get_term_by( 'slug', 'the-products', 'bx_faq_group' );
	if ( ! $group ) {
		$r     = wp_insert_term( 'The products', 'bx_faq_group', array( 'slug' => 'the-products' ) );
		$group = is_wp_error( $r ) ? null : get_term( $r['term_id'], 'bx_faq_group' );
		$log[] = 'Created FAQ group The products';
	}
	$faqs = json_decode( (string) file_get_contents( BX_DIR . '/inc/data/faqs.json' ), true );
	foreach ( (array) $faqs as $q ) {
		$id = bx_find_by_source( 'faq:' . $q['slug'], 'bx_faq' );
		if ( ! $id ) {
			$id = wp_insert_post( array( 'post_type' => 'bx_faq', 'post_status' => 'publish', 'post_title' => $q['q'], 'menu_order' => (int) $q['menu_order'] ), true );
			if ( is_wp_error( $id ) ) {
				throw new Exception( 'FAQ: ' . $id->get_error_message() );
			}
			update_post_meta( $id, '_bx_source', 'faq:' . $q['slug'] );
			$log[] = 'Created FAQ: ' . $q['q'];
		}
		if ( ! get_post_meta( $id, '_bx_seeded', true ) ) {
			update_field( 'field_bx_faq_answer', $q['a'], $id );
			if ( $group ) {
				wp_set_object_terms( $id, (int) $group->term_id, 'bx_faq_group' );
			}
			update_post_meta( $id, '_bx_seeded', BX_SETUP_VERSION );
		}
	}
	return array( 'done' => true, 'next' => 0, 'progress' => '', 'log' => $log );
}

function bx_step_products() {
	$list = json_decode( (string) file_get_contents( BX_DIR . '/inc/data/products.json' ), true );
	$s    = bx_schema();
	$log  = array();
	foreach ( (array) $list as $pj ) {
		$id = bx_find_by_source( 'product:' . $pj['slug'], 'product' );
		if ( ! $id ) {
			$id = bx_create_product( $pj );
			update_post_meta( $id, '_bx_source', 'product:' . $pj['slug'] );
			$log[] = 'Created product ' . $pj['name'] . ( $pj['attribute'] ? ' with ' . count( $pj['attribute']['options'] ) . ' fragrance variations' : '' );
		}
		// Make sure the variations exist (a resumed run may have stopped between the product and its variations).
		if ( $pj['attribute'] ) {
			$added = bx_ensure_variations( $id, $pj );
			if ( $added ) {
				$log[] = 'Added ' . $added . ' missing variation(s) to ' . $pj['name'];
			}
		}
		if ( ! get_post_meta( $id, '_bx_seeded', true ) ) {
			bx_seed_fields( $s['product']['sections'], 'bx_product', true, $id, $pj['scf'] );
			update_post_meta( $id, '_bx_seeded', BX_SETUP_VERSION );
			$log[] = 'Filled editable fields for ' . $pj['name'];
		}
	}
	return array( 'done' => true, 'next' => 0, 'progress' => '', 'log' => $log );
}

function bx_create_product( $pj ) {
	$cat = get_term_by( 'slug', $pj['category'], 'product_cat' );
	$p   = $pj['attribute'] ? new WC_Product_Variable() : new WC_Product_Simple();
	$p->set_name( $pj['name'] );
	$p->set_slug( $pj['slug'] );
	$p->set_status( 'publish' );
	$p->set_catalog_visibility( 'visible' );
	$p->set_menu_order( (int) $pj['menu_order'] );
	$p->set_manage_stock( false );
	$p->set_stock_status( 'instock' );
	$p->set_description( trim( $pj['scf']['hook'] . ' ' . $pj['scf']['body'] ) );
	$p->set_short_description( $pj['scf']['body'] );
	if ( $cat ) {
		$p->set_category_ids( array( (int) $cat->term_id ) );
	}
	$p->set_image_id( bx_media_id( $pj['img'] ) );
	$p->set_gallery_image_ids( array_values( array_filter( array_map( 'bx_media_id', $pj['gallery'] ) ) ) );
	if ( $pj['attribute'] ) {
		$attr = new WC_Product_Attribute();
		$attr->set_id( 0 );
		$attr->set_name( $pj['attribute']['name'] );
		$attr->set_options( $pj['attribute']['options'] );
		$attr->set_position( 0 );
		$attr->set_visible( true );
		$attr->set_variation( true );
		$p->set_attributes( array( $attr ) );
	} else {
		$p->set_regular_price( (string) $pj['price'] );
	}
	$id = $p->save();
	if ( ! $id ) {
		throw new Exception( 'Could not save product ' . $pj['name'] );
	}
	return $id;
}

function bx_ensure_variations( $product_id, $pj ) {
	$parent = wc_get_product( $product_id );
	if ( ! $parent || ! $parent->is_type( 'variable' ) ) {
		return 0;
	}
	$have = array();
	foreach ( $parent->get_children() as $vid ) {
		$v = wc_get_product( $vid );
		if ( $v ) {
			$have[] = (string) array_values( $v->get_variation_attributes( false ) )[0];
		}
	}
	$added = 0;
	foreach ( $pj['attribute']['options'] as $i => $label ) {
		if ( in_array( $label, $have, true ) ) {
			continue;
		}
		$v = new WC_Product_Variation();
		$v->set_parent_id( $product_id );
		$v->set_attributes( array( sanitize_title( $pj['attribute']['name'] ) => $label ) );
		$v->set_regular_price( (string) $pj['price'] );
		$v->set_description( $pj['attribute']['notes'][ $i ] );
		$v->set_status( 'publish' );
		$v->set_manage_stock( false );
		$v->set_stock_status( 'instock' );
		$v->save();
		++$added;
	}
	if ( $added ) {
		WC_Product_Variable::sync( $product_id );
		wc_delete_product_transients( $product_id );
	}
	return $added;
}

function bx_make_form( $key, $title, $form, $mail ) {
	$ids = bx_ids();
	if ( ! empty( $ids['forms'][ $key ] ) && get_post( $ids['forms'][ $key ] ) ) {
		return array( (int) $ids['forms'][ $key ], false );
	}
	$id = bx_find_by_source( 'cf7:' . $key, 'wpcf7_contact_form' );
	if ( $id ) {
		bx_set_id( 'forms', $key, $id );
		return array( $id, false );
	}
	$cf    = WPCF7_ContactForm::get_template( array( 'title' => $title ) );
	$props = $cf->get_properties();
	$props['form'] = $form;
	$props['mail'] = array_merge( (array) $props['mail'], $mail );
	$cf->set_properties( $props );
	$id = $cf->save();
	if ( ! $id ) {
		throw new Exception( 'Could not create the form ' . $title );
	}
	update_post_meta( $id, '_bx_source', 'cf7:' . $key );
	bx_set_id( 'forms', $key, $id );
	return array( (int) $id, true );
}

function bx_step_forms() {
	$log   = array();
	$admin = get_option( 'admin_email' );
	$contact = '<div class="form"><fieldset><legend>Send a message</legend>'
		. '<div class="row2"><div class="field"><label for="c-name">Name</label>[text* your-name id:c-name autocomplete:name]</div><div class="field"><label for="c-email">Email</label>[email* your-email id:c-email autocomplete:email]</div></div>'
		. '<div class="field"><label for="c-topic">Topic</label>[select* your-topic id:c-topic "A product question" "An order" "Something else"]</div>'
		. '<div class="field"><label for="c-msg">Message</label>[textarea* your-message id:c-msg minlength:10]</div></fieldset>'
		. '[submit class:btn class:btn--dark "Send message"]</div>';
	list( $id, $new ) = bx_make_form(
		'contact',
		'Byraluxe Contact',
		$contact,
		array(
			'recipient'          => $admin,
			'subject'            => 'Byraluxe contact: [your-topic] from [your-name]',
			'sender'             => '[_site_title] <wordpress@' . wp_parse_url( home_url(), PHP_URL_HOST ) . '>',
			'body'               => "From: [your-name] <[your-email]>\nTopic: [your-topic]\n\nMessage:\n[your-message]\n\n-- \nSent from the contact form on [_site_title] ([_site_url])",
			'additional_headers' => 'Reply-To: [your-email]',
			'use_html'           => 0,
		)
	);
	$log[] = ( $new ? 'Created' : 'Found' ) . ' contact form #' . $id . ' (mail goes to ' . $admin . ')';
	$news = '<div class="field-inline"><label class="sr-only" for="nl-email">Email address</label>[email* your-email id:nl-email autocomplete:email placeholder "Your email address"][submit class:btn class:btn--gold "Join the list"]</div>';
	list( $id2, $new2 ) = bx_make_form(
		'newsletter',
		'Byraluxe Newsletter',
		$news,
		array(
			'recipient'          => $admin,
			'subject'            => 'Byraluxe newsletter sign-up',
			'sender'             => '[_site_title] <wordpress@' . wp_parse_url( home_url(), PHP_URL_HOST ) . '>',
			'body'               => "[your-email] asked to join the Byraluxe list.\n\n-- \nSent from the newsletter form on [_site_title] ([_site_url])",
			'additional_headers' => 'Reply-To: [your-email]',
			'use_html'           => 0,
		)
	);
	$log[] = ( $new2 ? 'Created' : 'Found' ) . ' newsletter form #' . $id2 . ' (sign-ups are emailed to ' . $admin . ')';
	return array( 'done' => true, 'next' => 0, 'progress' => '', 'log' => $log );
}

/**
 * A page is safe to reuse when it is empty or holds WooCommerce's own default blocks/shortcode.
 */
function bx_page_is_default( $post ) {
	$c = trim( wp_strip_all_tags( preg_replace( '/<!--.*?-->/s', '', (string) $post->post_content ) ) );
	return '' === $c || false !== strpos( (string) $post->post_content, 'woocommerce' ) || preg_match( '/^\[[a-z_]+\]$/', $c );
}

function bx_step_pages( $offset, $force ) {
	$s      = bx_schema();
	$log    = array();
	$woo    = array( 'shop' => 'woocommerce_shop_page_id', 'cart' => 'woocommerce_cart_page_id', 'checkout' => 'woocommerce_checkout_page_id', 'account' => 'woocommerce_myaccount_page_id' );
	$ids    = bx_ids();
	// 1. Create or reuse every page.
	foreach ( $s['pages'] as $key => $page ) {
		$id = ! empty( $ids['pages'][ $key ] ) && get_post( $ids['pages'][ $key ] ) ? (int) $ids['pages'][ $key ] : bx_find_by_source( 'page:' . $key, 'page' );
		if ( ! $id && isset( $woo[ $key ] ) ) {
			$wid = (int) get_option( $woo[ $key ] );
			if ( $wid > 0 && get_post( $wid ) && bx_page_is_default( get_post( $wid ) ) ) {
				$id = $wid;
				$log[] = 'Reusing the existing ' . $page['title'] . ' page (#' . $id . ').';
			} elseif ( $wid > 0 && get_post( $wid ) ) {
				$log[] = 'CONFLICT: the ' . $page['title'] . ' page assigned in WooCommerce has custom content, so a new page was created and left unassigned unless you tick "replace".';
			}
		}
		if ( ! $id ) {
			$existing = get_page_by_path( $page['slug'] );
			if ( $existing && ! get_post_meta( $existing->ID, '_bx_source', true ) ) {
				if ( bx_page_is_default( $existing ) ) {
					$id = (int) $existing->ID;
					$log[] = 'Reusing the empty page /' . $page['slug'] . '/ (#' . $id . ').';
				} else {
					$log[] = 'CONFLICT: /' . $page['slug'] . '/ already exists with your own content. It was left alone; a new page was created next to it.';
				}
			}
		}
		if ( ! $id ) {
			$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $page['title'], 'post_name' => $page['slug'], 'post_content' => isset( $page['content'] ) ? $page['content'] : '' ), true );
			if ( is_wp_error( $id ) ) {
				throw new Exception( 'Page ' . $page['title'] . ': ' . $id->get_error_message() );
			}
			$log[] = 'Created page ' . $page['title'];
		}
		bx_set_id( 'pages', $key, $id );
		update_post_meta( $id, '_bx_source', 'page:' . $key );
		$ids['pages'][ $key ] = $id;
		if ( ! get_post_meta( $id, '_bx_seeded', true ) ) {
			update_post_meta( $id, '_wp_page_template', $page['template'] );
			if ( ! empty( $page['content'] ) ) {
				$post = get_post( $id );
				if ( bx_page_is_default( $post ) && false === strpos( $post->post_content, $page['content'] ) ) {
					wp_update_post( array( 'ID' => $id, 'post_content' => $page['content'] ) );
					$log[] = 'Set the classic WooCommerce content on ' . $page['title'] . ' (needed for the theme styling).';
				}
			}
		}
	}
	// 2. Seed every field once (all pages exist now, so internal links resolve).
	foreach ( $s['pages'] as $key => $page ) {
		$id = (int) $ids['pages'][ $key ];
		if ( get_post_meta( $id, '_bx_seeded', true ) ) {
			continue;
		}
		$n = bx_seed_fields( $page['sections'], bx_page_prefix( $key ), false, $id );
		update_post_meta( $id, '_bx_seeded', BX_SETUP_VERSION );
		$log[] = 'Filled ' . $n . ' fields on ' . $page['title'];
	}
	// 3. Front page.
	$home      = (int) $ids['pages']['home'];
	$cur_front = (int) get_option( 'page_on_front' );
	if ( 'page' !== get_option( 'show_on_front' ) || ! $cur_front || $cur_front === $home || $force ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
		$log[] = 'Home page set as the front page.';
	} else {
		$log[] = 'CONFLICT: the front page was left as "' . get_the_title( $cur_front ) . '". Tick "replace" and run setup again to use the Byraluxe Home page.';
	}
	return array( 'done' => true, 'next' => 0, 'progress' => '', 'log' => $log );
}

function bx_step_options() {
	$s   = bx_schema();
	$log = array();
	$ctx = 'option';
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		$ids = bx_ids();
		$pid = ! empty( $ids['settings_page'] ) && get_post( $ids['settings_page'] ) ? (int) $ids['settings_page'] : 0;
		if ( ! $pid ) {
			$pid = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'private', 'post_title' => 'Byraluxe Settings', 'post_name' => 'byraluxe-settings' ), true );
			if ( is_wp_error( $pid ) ) {
				throw new Exception( 'Settings page: ' . $pid->get_error_message() );
			}
			$ids['settings_page'] = $pid;
			update_option( 'bx_ids', $ids, false );
			$log[] = 'Your Secure Custom Fields version has no options pages, so shared settings live on the private page "Byraluxe Settings" (Pages menu).';
		}
		$ctx = $pid;
	}
	if ( ! get_option( 'bx_global_seeded' ) ) {
		bx_seed_fields( $s['global']['sections'], 'bx_global', false, $ctx );
		update_option( 'bx_global_seeded', BX_SETUP_VERSION, false );
		$log[] = 'Filled shared settings (logo, footer, contact details, labels, 404).';
	}
	$name = (string) get_option( 'blogname' );
	if ( in_array( $name, array( '', 'WordPress', 'My WordPress Website', 'My Blog' ), true ) ) {
		update_option( 'blogname', 'Byraluxe' );
		$log[] = 'Site title set to Byraluxe.';
	}
	return array( 'done' => true, 'next' => 0, 'progress' => '', 'log' => $log );
}

function bx_menu_item( $menu_id, $label, $spec ) {
	$args = array( 'menu-item-title' => $label, 'menu-item-status' => 'publish' );
	if ( 'url' === $spec[0] ) {
		$args += array( 'menu-item-type' => 'custom', 'menu-item-url' => bx_resolve( $spec[1] ) );
	} else {
		$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => $spec[0], 'menu-item-object-id' => (int) $spec[1] );
	}
	wp_update_nav_menu_item( $menu_id, 0, $args );
}

function bx_step_menus( $offset, $force ) {
	$ids  = bx_ids();
	$page = function ( $k ) use ( $ids ) {
		return array( 'page', (int) ( $ids['pages'][ $k ] ?? 0 ) );
	};
	$prod = array();
	foreach ( bx_all_products() as $pid ) {
		$prod[ get_the_title( $pid ) ] = array( 'product', $pid );
	}
	$defs = array(
		'Byraluxe Primary Left'   => array( 'primary_left', array( 'Shop' => $page( 'shop' ), 'Our Story' => $page( 'story' ), 'Ingredients' => $page( 'ingredients' ) ) ),
		'Byraluxe Primary Right'  => array( 'primary_right', array( 'Ritual' => array( 'url', '{home}#ritual' ), 'FAQs' => array( 'url', '{home}#faq' ), 'Contact' => $page( 'contact' ) ) ),
		'Byraluxe Mobile'         => array( 'mobile', array( 'Home' => array( 'url', '{home}' ), 'Shop' => $page( 'shop' ), 'Our Story' => $page( 'story' ), 'Ingredients' => $page( 'ingredients' ), 'Ritual' => array( 'url', '{home}#ritual' ), 'FAQs' => array( 'url', '{home}#faq' ), 'Contact' => $page( 'contact' ), 'My Account' => $page( 'account' ) ) ),
		'Byraluxe Footer Shop'    => array( 'footer_shop', array( 'All products' => $page( 'shop' ) ) + $prod ),
		'Byraluxe Footer Explore' => array( 'footer_explore', array( 'Our Story' => $page( 'story' ), 'Ingredients & Philosophy' => $page( 'ingredients' ), 'FAQs' => $page( 'faqs' ), 'Contact' => $page( 'contact' ) ) ),
		'Byraluxe Footer Care'    => array( 'footer_care', array( 'My Account' => $page( 'account' ), 'Order Tracking' => $page( 'tracking' ), 'Your Bag' => $page( 'cart' ) ) ),
	);
	$log  = array();
	$locs = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $defs as $name => $def ) {
		$menu = wp_get_nav_menu_object( $name );
		if ( ! $menu ) {
			$mid = wp_create_nav_menu( $name );
			if ( is_wp_error( $mid ) ) {
				throw new Exception( 'Menu ' . $name . ': ' . $mid->get_error_message() );
			}
			foreach ( $def[1] as $label => $spec ) {
				bx_menu_item( $mid, $label, $spec );
			}
			$log[] = 'Created menu ' . $name;
			$menu  = wp_get_nav_menu_object( $mid );
		}
		$loc = $def[0];
		if ( empty( $locs[ $loc ] ) || ! wp_get_nav_menu_object( $locs[ $loc ] ) || $force ) {
			$locs[ $loc ] = $menu->term_id;
			$log[]        = 'Assigned "' . $name . '" to ' . $loc;
		} elseif ( (int) $locs[ $loc ] !== (int) $menu->term_id ) {
			$log[] = 'CONFLICT: the ' . $loc . ' location keeps its existing menu (tick "replace" to use ' . $name . ').';
		}
	}
	set_theme_mod( 'nav_menu_locations', $locs );
	return array( 'done' => true, 'next' => 0, 'progress' => '', 'log' => $log );
}

function bx_step_woo( $offset, $force ) {
	$ids = bx_ids();
	$log = array();
	$map = array( 'shop' => 'woocommerce_shop_page_id', 'cart' => 'woocommerce_cart_page_id', 'checkout' => 'woocommerce_checkout_page_id', 'account' => 'woocommerce_myaccount_page_id' );
	foreach ( $map as $key => $opt ) {
		$want = (int) ( $ids['pages'][ $key ] ?? 0 );
		$cur  = (int) get_option( $opt );
		if ( ! $want ) {
			continue;
		}
		if ( $cur === $want ) {
			continue;
		}
		if ( $cur <= 0 || ! get_post( $cur ) || $force ) {
			update_option( $opt, $want );
			$log[] = 'WooCommerce ' . $key . ' page set to #' . $want;
		} else {
			$log[] = 'CONFLICT: WooCommerce already uses page #' . $cur . ' for ' . $key . '; left unchanged.';
		}
	}
	flush_rewrite_rules( false );
	$log[] = 'Currency, taxes, shipping zones and payment gateways were not touched. Set them in WooCommerce > Settings.';
	return array( 'done' => true, 'next' => 0, 'progress' => '', 'log' => $log );
}

function bx_step_finish() {
	update_option( 'bx_setup_done', BX_SETUP_VERSION, false );
	update_option( 'bx_setup_time', time(), false );
	return array( 'done' => true, 'next' => 0, 'progress' => '', 'log' => array( 'Setup complete at ' . gmdate( 'Y-m-d H:i:s' ) . ' UTC.' ) );
}
