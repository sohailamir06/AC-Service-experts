<?php
/**
 * Appearance → AC Service Experts Setup.
 *
 * Imports the site's content shipped in demo-content/: the pages (Home, About, 6 services, Contact, Blog),
 * all blog posts with their tags and dates, every image (into the Media Library, at the same
 * /wp-content/uploads/YYYY/MM/ paths the live site uses), featured images, menus and reading/permalink settings.
 *
 * Safe to run more than once and on a site that already has content: anything that already exists
 * (same slug, or same image file) is kept as it is unless "Update existing" is ticked.
 * The work runs in small AJAX steps so it never hits the server's time limit.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

/** Folder with content.json and uploads/. */
function acse_import_dir() {
	return ACSE_DIR . '/demo-content';
}

/** Parsed content.json (cached per request). */
function acse_import_data() {
	static $data = null;
	if ( null === $data ) {
		$file = acse_import_dir() . '/content.json';
		$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		if ( ! is_array( $data ) ) {
			$data = array( 'pages' => array(), 'posts' => array(), 'images' => array() );
		}
	}
	return $data;
}

/* -------------------------------------------------------------------------
 * Admin page and notice
 * ---------------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_theme_page(
			__( 'AC Service Experts Setup', 'acserviceexperts' ),
			__( 'AC Service Experts Setup', 'acserviceexperts' ),
			'manage_options',
			'acse-setup',
			'acse_render_setup_page'
		);
	}
);

/** Notice after activation (and until the import has run) pointing to the setup page. */
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) || get_option( 'acse_import_done' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->id, array( 'themes', 'dashboard' ), true ) ) {
			return;
		}
		if ( ! get_transient( 'acse_show_setup_notice' ) && 'themes' !== $screen->id ) {
			return;
		}
		printf(
			'<div class="notice notice-info"><p><strong>%1$s</strong> %2$s</p><p><a class="button button-primary" href="%3$s">%4$s</a></p></div>',
			esc_html__( 'AC Service Experts theme is active.', 'acserviceexperts' ),
			esc_html__( 'Import the website content (pages, blog posts, images and menus) in one click.', 'acserviceexperts' ),
			esc_url( admin_url( 'themes.php?page=acse-setup' ) ),
			esc_html__( 'Go to AC Service Experts Setup', 'acserviceexperts' )
		);
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'appearance_page_acse-setup' !== $hook ) {
			return;
		}
		$data = acse_import_data();
		wp_enqueue_script( 'acse-importer', ACSE_URI . '/assets/js/importer.js', array(), ACSE_VERSION, true );
		wp_localize_script(
			'acse-importer',
			'acseImport',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'acse_import' ),
				'images'  => count( $data['images'] ),
				'posts'   => count( $data['posts'] ),
				'i18n'    => array(
					'running' => __( 'Importing… please keep this page open.', 'acserviceexperts' ),
					'done'    => __( 'Done! Your site is ready.', 'acserviceexperts' ),
					'failed'  => __( 'The import stopped because of an error. You can safely run it again; finished items are skipped.', 'acserviceexperts' ),
					'images'  => __( 'Images', 'acserviceexperts' ),
					'pages'   => __( 'Pages', 'acserviceexperts' ),
					'posts'   => __( 'Blog posts', 'acserviceexperts' ),
					'settings' => __( 'Menus and settings', 'acserviceexperts' ),
				),
			)
		);
	}
);

/** Counts what already exists, for the status table. */
function acse_import_status() {
	$data   = acse_import_data();
	$pages  = 0;
	$posts  = 0;
	$images = 0;
	foreach ( $data['pages'] as $p ) {
		$pages += acse_get_by_slug( $p['slug'] ) ? 1 : 0;
	}
	foreach ( $data['posts'] as $p ) {
		$posts += acse_get_by_slug( $p['slug'], 'post' ) ? 1 : 0;
	}
	foreach ( $data['images'] as $rel ) {
		$images += acse_import_attachment_id( $rel ) ? 1 : 0;
	}
	return compact( 'pages', 'posts', 'images' );
}

function acse_render_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$data   = acse_import_data();
	$status = acse_import_status();
	$done   = get_option( 'acse_import_done' );
	$rows   = array(
		array( __( 'Pages', 'acserviceexperts' ), __( 'Home, About Us, 6 service pages, Contact, Blog', 'acserviceexperts' ), $status['pages'], count( $data['pages'] ) ),
		array( __( 'Blog posts', 'acserviceexperts' ), __( 'With their original dates, tags and featured images', 'acserviceexperts' ), $status['posts'], count( $data['posts'] ) ),
		array( __( 'Images', 'acserviceexperts' ), __( 'Added to the Media Library at their original /wp-content/uploads/ paths', 'acserviceexperts' ), $status['images'], count( $data['images'] ) ),
	);
	?>
	<div class="wrap acse-setup">
		<h1><?php esc_html_e( 'AC Service Experts Setup', 'acserviceexperts' ); ?></h1>
		<p style="max-width:760px"><?php esc_html_e( 'Imports the website content that ships with this theme. Anything that already exists on this site (same page or post slug, same image file) is kept as it is, so it is safe to run on a live site and to run more than once.', 'acserviceexperts' ); ?></p>

		<?php if ( $done ) : ?>
			<div class="notice notice-success inline"><p>
				<?php
				/* translators: %s: date and time. */
				printf( esc_html__( 'Content was imported on %s.', 'acserviceexperts' ), esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $done ) ) );
				?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank"><?php esc_html_e( 'View site', 'acserviceexperts' ); ?></a>
			</p></div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Content in this theme', 'acserviceexperts' ); ?></h2>
		<table class="widefat striped" style="max-width:760px">
			<thead><tr><th><?php esc_html_e( 'Content', 'acserviceexperts' ); ?></th><th><?php esc_html_e( 'Details', 'acserviceexperts' ); ?></th><th><?php esc_html_e( 'Already on this site', 'acserviceexperts' ); ?></th></tr></thead>
			<tbody>
				<?php foreach ( $rows as $row ) : ?>
					<tr><td><strong><?php echo esc_html( $row[0] ); ?></strong></td><td><?php echo esc_html( $row[1] ); ?></td><td><?php echo esc_html( $row[2] . ' / ' . $row[3] ); ?></td></tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<form id="acse-import-form" style="max-width:760px;margin-top:24px">
			<h2><?php esc_html_e( 'What to import', 'acserviceexperts' ); ?></h2>
			<fieldset>
				<p><label><input type="checkbox" name="images" checked> <?php esc_html_e( 'Images into the Media Library (and set featured images)', 'acserviceexperts' ); ?></label></p>
				<p><label><input type="checkbox" name="pages" checked> <?php esc_html_e( 'Pages: Home, About Us, the 6 service pages, Contact and Blog', 'acserviceexperts' ); ?></label></p>
				<p><label><input type="checkbox" name="posts" checked> <?php esc_html_e( 'Blog posts with tags', 'acserviceexperts' ); ?></label></p>
				<p><label><input type="checkbox" name="menus" checked> <?php esc_html_e( 'Menus: create the main menu and the footer services menu and assign them', 'acserviceexperts' ); ?></label></p>
				<p><label><input type="checkbox" name="reading" checked> <?php esc_html_e( 'Settings: site title, Home as the front page, Blog as the posts page (10 posts per page)', 'acserviceexperts' ); ?></label></p>
				<p><label><input type="checkbox" name="permalinks" checked> <?php esc_html_e( 'Permalinks: "Post name" (/sample-post/), the URL format the live site uses', 'acserviceexperts' ); ?></label></p>
				<p><label><input type="checkbox" name="samples" checked> <?php esc_html_e( 'Move the WordPress sample content ("Hello world!" post and "Sample Page") to the trash', 'acserviceexperts' ); ?></label></p>
				<p><label><input type="checkbox" name="overwrite"> <strong><?php esc_html_e( 'Update existing pages and posts', 'acserviceexperts' ); ?></strong> — <?php esc_html_e( 'replace the text of pages and posts that already exist with the version in this theme. Leave unticked to keep your current text.', 'acserviceexperts' ); ?></label></p>
			</fieldset>
			<p><button type="submit" class="button button-primary button-hero"><?php esc_html_e( 'Import content', 'acserviceexperts' ); ?></button></p>
		</form>

		<div id="acse-import-progress" hidden style="max-width:760px">
			<p id="acse-import-message"></p>
			<progress id="acse-import-bar" max="100" value="0" style="width:100%;height:20px"></progress>
			<ul id="acse-import-log" style="max-height:320px;overflow:auto;background:#fff;border:1px solid #dcdcde;padding:8px 12px;font-family:monospace;font-size:12px"></ul>
		</div>
	</div>
	<?php
}

/* -------------------------------------------------------------------------
 * AJAX steps
 * ---------------------------------------------------------------------- */

add_action(
	'wp_ajax_acse_import_step',
	function () {
		check_ajax_referer( 'acse_import', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to import content.', 'acserviceexperts' ) ), 403 );
		}
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		}
		wp_raise_memory_limit( 'image' );

		$step      = isset( $_POST['step'] ) ? sanitize_key( wp_unslash( $_POST['step'] ) ) : '';
		$offset    = isset( $_POST['offset'] ) ? max( 0, (int) $_POST['offset'] ) : 0;
		$limit     = isset( $_POST['limit'] ) ? max( 1, min( 20, (int) $_POST['limit'] ) ) : 5;
		$overwrite = ! empty( $_POST['overwrite'] );
		$opts      = array();
		foreach ( array( 'menus', 'reading', 'permalinks', 'samples' ) as $key ) {
			$opts[ $key ] = ! empty( $_POST[ $key ] );
		}

		switch ( $step ) {
			case 'images':
				$log = acse_import_images( $offset, $limit );
				break;
			case 'pages':
				$log = acse_import_pages( $overwrite );
				break;
			case 'posts':
				$log = acse_import_posts( $offset, $limit, $overwrite );
				break;
			case 'settings':
				$log = acse_import_settings( $opts );
				break;
			default:
				wp_send_json_error( array( 'message' => 'Unknown step.' ), 400 );
		}
		wp_send_json_success( array( 'log' => $log ) );
	}
);

/** Attachment ID for an uploads-relative path ("2020/01/logo.png"), or 0. */
function acse_import_attachment_id( $rel ) {
	global $wpdb;
	static $cache = array();
	if ( empty( $cache[ $rel ] ) ) {
		// Images imported by this theme carry their original path in _acse_source; images already on the site match on _wp_attached_file.
		$cache[ $rel ] = (int) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->prepare(
				"SELECT m.post_id FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id AND p.post_type = 'attachment'
				WHERE m.meta_key IN ( '_acse_source', '_wp_attached_file' ) AND m.meta_value = %s
				ORDER BY ( m.meta_key = '_acse_source' ) DESC LIMIT 1",
				$rel
			)
		);
	}
	return $cache[ $rel ];
}

/** Copies images into uploads (same relative paths) and registers them in the Media Library. */
function acse_import_images( $offset, $limit ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$data    = acse_import_data();
	$uploads = wp_get_upload_dir();
	$log     = array();

	foreach ( array_slice( $data['images'], $offset, $limit ) as $rel ) {
		if ( acse_import_attachment_id( $rel ) ) {
			$log[] = "= image $rel (already in the Media Library)";
			continue;
		}
		$source = acse_import_dir() . '/uploads/' . $rel;
		$target = trailingslashit( $uploads['basedir'] ) . $rel;
		if ( ! file_exists( $target ) ) {
			if ( ! file_exists( $source ) ) {
				$log[] = "! image $rel is missing from the theme";
				continue;
			}
			wp_mkdir_p( dirname( $target ) );
			if ( ! copy( $source, $target ) ) {
				$log[] = "! could not copy $rel into the uploads folder (check its permissions)";
				continue;
			}
		}
		$type  = wp_check_filetype( $target );
		$title = preg_replace( '/\.[^.]+$/', '', wp_basename( $rel ) );
		$id    = wp_insert_attachment(
			array(
				'guid'           => trailingslashit( $uploads['baseurl'] ) . $rel,
				'post_mime_type' => $type['type'],
				'post_title'     => $title,
				// Attachments share the slug namespace with pages: "hvac-repair.jpg" must not take the /hvac-repair/ page URL.
				'post_name'      => sanitize_title( $title ) . '-image',
				'post_status'    => 'inherit',
			),
			$target,
			0,
			true
		);
		if ( is_wp_error( $id ) ) {
			$log[] = "! image $rel: " . $id->get_error_message();
			continue;
		}
		// Remember the original path: WordPress may rename the main file (e.g. "-scaled" for very large photos).
		update_post_meta( $id, '_acse_source', $rel );
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $target ) );
		$log[] = "+ image $rel";
	}
	return $log;
}

/** Replaces the {{home}} / {{uploads}} placeholders and links images to their Media Library entries (for srcset). */
function acse_import_prepare_content( $html ) {
	$uploads = wp_get_upload_dir();
	$html    = preg_replace_callback(
		'#<img\b[^>]*>#i',
		function ( $m ) {
			$tag = $m[0];
			if ( ! preg_match( '#src="\{\{uploads\}\}/([^"]+)"#', $tag, $src ) || false !== strpos( $tag, 'wp-image-' ) ) {
				return $tag;
			}
			$id = acse_import_attachment_id( $src[1] );
			if ( ! $id ) {
				return $tag;
			}
			if ( preg_match( '#\sclass="([^"]*)"#', $tag ) ) {
				return preg_replace( '#\sclass="([^"]*)"#', ' class="$1 wp-image-' . $id . '"', $tag, 1 );
			}
			return preg_replace( '#^<img#i', '<img class="wp-image-' . $id . '"', $tag );
		},
		(string) $html
	);
	return str_replace(
		array( '{{uploads}}', '{{home}}' ),
		array( untrailingslashit( $uploads['baseurl'] ), untrailingslashit( home_url() ) ),
		$html
	);
}

/** Sets the featured image (and its alt text when empty). */
function acse_import_featured( $post_id, $item ) {
	if ( empty( $item['featured'] ) ) {
		return;
	}
	$image = acse_import_attachment_id( $item['featured'] );
	if ( ! $image ) {
		return;
	}
	set_post_thumbnail( $post_id, $image );
	if ( ! empty( $item['featured_alt'] ) && ! get_post_meta( $image, '_wp_attachment_image_alt', true ) ) {
		update_post_meta( $image, '_wp_attachment_image_alt', sanitize_text_field( $item['featured_alt'] ) );
	}
}

/**
 * If an attachment uses $slug (e.g. an image uploaded as "hvac-repair.jpg"), renames it to "$slug-image",
 * otherwise WordPress would give the new page the URL /hvac-repair-2/.
 */
function acse_import_free_slug( $slug ) {
	$found = get_posts(
		array(
			'name'             => $slug,
			'post_type'        => 'attachment',
			'post_status'      => 'inherit',
			'numberposts'      => 1,
			'suppress_filters' => true,
		)
	);
	if ( $found ) {
		wp_update_post( array( 'ID' => $found[0]->ID, 'post_name' => wp_unique_post_slug( $slug . '-image', $found[0]->ID, 'inherit', 'attachment', 0 ) ) );
	}
}

/** Creates or updates one page/post. Returns [ id, 'created'|'updated'|'kept' ]. */
function acse_import_item( $item, $type, $overwrite, $extra = array() ) {
	$existing = acse_get_by_slug( $item['slug'], $type );
	if ( $existing && ! $overwrite ) {
		if ( ! has_post_thumbnail( $existing ) ) {
			acse_import_featured( $existing->ID, $item );
		}
		return array( $existing->ID, 'kept' );
	}

	$postarr = array_merge(
		array(
			'post_type'    => $type,
			'post_status'  => 'publish',
			'post_title'   => wp_slash( $item['title'] ),
			'post_name'    => $item['slug'],
			'post_content' => wp_slash( acse_import_prepare_content( $item['content'] ) ),
		),
		$extra
	);
	acse_import_free_slug( $item['slug'] );
	if ( $existing ) {
		$postarr['ID'] = $existing->ID;
		$id            = wp_update_post( $postarr, true );
	} else {
		$id = wp_insert_post( $postarr, true );
	}
	if ( is_wp_error( $id ) ) {
		return array( 0, $id->get_error_message() );
	}

	acse_import_featured( $id, $item );
	if ( ! empty( $item['meta_description'] ) ) {
		update_post_meta( $id, '_acse_meta_description', sanitize_textarea_field( $item['meta_description'] ) );
	}
	if ( ! empty( $item['seo_title'] ) ) {
		update_post_meta( $id, '_acse_seo_title', sanitize_text_field( $item['seo_title'] ) );
	}
	return array( $id, $existing ? 'updated' : 'created' );
}

function acse_import_pages( $overwrite ) {
	$log = array();
	$ids = array();
	foreach ( acse_import_data()['pages'] as $i => $page ) {
		list( $id, $result ) = acse_import_item( $page, 'page', $overwrite, array( 'menu_order' => $i ) );
		$ids[ $page['slug'] ] = $id;
		$log[]                = ( $id ? ( 'kept' === $result ? '= ' : '+ ' ) : '! ' ) . "page /{$page['slug']}/ ($result)";
	}
	update_option( 'acse_import_page_ids', $ids, false );
	return $log;
}

function acse_import_posts( $offset, $limit, $overwrite ) {
	$log = array();
	foreach ( array_slice( acse_import_data()['posts'], $offset, $limit ) as $post ) {
		$gmt   = gmdate( 'Y-m-d H:i:s', strtotime( $post['date'] ) );
		$extra = array(
			'post_date_gmt'  => $gmt,
			'post_date'      => get_date_from_gmt( $gmt ),
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		);
		list( $id, $result ) = acse_import_item( $post, 'post', $overwrite, $extra );
		if ( $id && 'kept' !== $result ) {
			$terms = array();
			foreach ( $post['tags'] as $tag ) {
				$term = term_exists( $tag['slug'], 'post_tag' );
				if ( ! $term ) {
					$term = wp_insert_term( $tag['name'], 'post_tag', array( 'slug' => $tag['slug'] ) );
				}
				if ( ! is_wp_error( $term ) && $term ) {
					$terms[] = (int) $term['term_id'];
				}
			}
			wp_set_post_terms( $id, $terms, 'post_tag' );
		}
		$log[] = ( $id ? ( 'kept' === $result ? '= ' : '+ ' ) : '! ' ) . "post /{$post['slug']}/ ($result)";
	}
	return $log;
}

/** Creates a nav menu with the given items unless a menu with that name exists. Returns the menu ID. */
function acse_import_menu( $name, $items ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		return array( $menu->term_id, false );
	}
	$menu_id = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return array( 0, false );
	}
	foreach ( $items as $item ) {
		$parent = wp_update_nav_menu_item( $menu_id, 0, $item['args'] );
		foreach ( isset( $item['children'] ) ? $item['children'] : array() as $child ) {
			wp_update_nav_menu_item( $menu_id, 0, array_merge( $child, array( 'menu-item-parent-id' => $parent ) ) );
		}
	}
	return array( $menu_id, true );
}

/** Menu item args for a page by slug (custom link fallback if the page is missing). */
function acse_import_menu_page( $slug, $title ) {
	$page = acse_get_by_slug( $slug );
	if ( $page ) {
		return array(
			'menu-item-title'     => $title,
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $page->ID,
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
		);
	}
	return array(
		'menu-item-title'  => $title,
		'menu-item-url'    => home_url( "/$slug/" ),
		'menu-item-type'   => 'custom',
		'menu-item-status' => 'publish',
	);
}

function acse_import_settings( $opts ) {
	$log = array();

	if ( $opts['reading'] ) {
		$home = acse_get_by_slug( 'home' );
		$blog = acse_get_by_slug( 'blog' );
		if ( $home && $blog ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home->ID );
			update_option( 'page_for_posts', $blog->ID );
			$log[] = '+ Home is the front page, Blog is the posts page';
		} else {
			$log[] = '! Home or Blog page not found: import the pages first';
		}
		update_option( 'posts_per_page', 10 );
		$name = get_option( 'blogname' );
		if ( ! $name || in_array( strtolower( $name ), array( 'my wordpress website', 'my blog', 'wordpress' ), true ) ) {
			update_option( 'blogname', acse_business( 'name' ) );
			$log[] = '+ Site title: ' . acse_business( 'name' );
		}
	}

	if ( $opts['menus'] ) {
		$services = array();
		foreach ( array_reverse( acse_business( 'services' ), true ) as $slug => $service ) {
			$services[] = acse_import_menu_page( $slug, $service[0] );
		}
		list( $primary, $created ) = acse_import_menu(
			__( 'AC Service Experts Main Menu', 'acserviceexperts' ),
			array(
				array(
					'args' => array(
						'menu-item-title'  => __( 'Home', 'acserviceexperts' ),
						'menu-item-url'    => home_url( '/' ),
						'menu-item-type'   => 'custom',
						'menu-item-status' => 'publish',
					),
				),
				array( 'args' => acse_import_menu_page( 'about', __( 'About Us', 'acserviceexperts' ) ) ),
				array(
					'args'     => array(
						'menu-item-title'  => __( 'Services', 'acserviceexperts' ),
						'menu-item-url'    => home_url( '/#services' ),
						'menu-item-type'   => 'custom',
						'menu-item-status' => 'publish',
					),
					'children' => $services,
				),
				array( 'args' => acse_import_menu_page( 'blog', __( 'Blog', 'acserviceexperts' ) ) ),
				array( 'args' => acse_import_menu_page( 'contact', __( 'Contact', 'acserviceexperts' ) ) ),
			)
		);
		$log[] = ( $created ? '+ ' : '= ' ) . 'menu "AC Service Experts Main Menu"' . ( $created ? '' : ' (already exists, kept)' );

		$footer_items = array();
		foreach ( $services as $service ) {
			$footer_items[] = array( 'args' => $service );
		}
		list( $footer, $created ) = acse_import_menu( __( 'AC Service Experts Footer Services', 'acserviceexperts' ), $footer_items );
		$log[] = ( $created ? '+ ' : '= ' ) . 'menu "AC Service Experts Footer Services"' . ( $created ? '' : ' (already exists, kept)' );

		$locations = get_theme_mod( 'nav_menu_locations', array() );
		if ( $primary ) {
			$locations['primary'] = $primary;
		}
		if ( $footer ) {
			$locations['footer'] = $footer;
		}
		set_theme_mod( 'nav_menu_locations', $locations );
		$log[] = '+ menus assigned to the Primary and Footer locations';
	}

	if ( $opts['samples'] ) {
		foreach ( array( array( 'hello-world', 'post' ), array( 'sample-page', 'page' ) ) as $sample ) {
			$item = acse_get_by_slug( $sample[0], $sample[1] );
			if ( $item && 'publish' === $item->post_status ) {
				wp_trash_post( $item->ID );
				$log[] = "+ moved /{$sample[0]}/ to the trash";
			}
		}
	}

	if ( $opts['permalinks'] ) {
		if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
			global $wp_rewrite;
			$wp_rewrite->set_permalink_structure( '/%postname%/' );
			$log[] = '+ permalinks set to /%postname%/';
		}
		// Writes .htaccess now. The rules themselves are rebuilt on the next page load: rules built in this
		// request would miss the tag/category URLs, which were registered before the structure changed.
		flush_rewrite_rules();
		delete_option( 'rewrite_rules' );
	}

	update_option( 'acse_import_done', time() );
	delete_transient( 'acse_show_setup_notice' );
	return $log;
}
