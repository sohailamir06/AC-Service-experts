<?php
/**
 * Theme bootstrap. Each concern lives in its own file under /inc.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

define( 'ACSE_VERSION', '2.0.0' );
define( 'ACSE_DIR', get_template_directory() );
define( 'ACSE_URI', get_template_directory_uri() );

require ACSE_DIR . '/inc/business.php';      // Business details (phone, address, socials, map, services) — single source of truth.
require ACSE_DIR . '/inc/setup.php';         // Theme supports, menus, image sizes.
require ACSE_DIR . '/inc/enqueue.php';       // Styles, scripts, fonts, preloads, cleanup.
require ACSE_DIR . '/inc/template-tags.php'; // Icons, logo, breadcrumbs, post meta, helpers used by templates.
require ACSE_DIR . '/inc/class-acse-nav-walker.php'; // Accessible dropdown navigation.
require ACSE_DIR . '/inc/seo.php';           // Titles, meta descriptions, Open Graph, canonical, robots, sitemap.
require ACSE_DIR . '/inc/schema.php';        // JSON-LD structured data.
require ACSE_DIR . '/inc/content.php';       // Content filters: heading hierarchy, image attributes.
require ACSE_DIR . '/inc/meta-box.php';      // Per-page SEO title and description fields (hidden when an SEO plugin is active).
require ACSE_DIR . '/inc/quote-form.php';    // "Get a Free Quote" form handler.

if ( is_admin() ) {
	require ACSE_DIR . '/inc/importer.php';  // Appearance → AC Service Experts Setup: imports pages, posts, images, menus.
}
