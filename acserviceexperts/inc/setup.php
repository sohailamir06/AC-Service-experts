<?php
/**
 * Theme setup: supports, menus, image sizes.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'acserviceexperts', ACSE_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 112,
				'width'       => 400,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		register_nav_menus(
			array(
				'primary' => __( 'Primary menu', 'acserviceexperts' ),
				'footer'  => __( 'Footer services menu', 'acserviceexperts' ),
			)
		);

		// Responsive image sizes used by the templates (WordPress builds srcset automatically).
		add_image_size( 'acse-card', 640, 400, true );  // Post cards: cropped to the same shape.
		add_image_size( 'acse-wide', 1200, 0, false );  // Article images: resized, never cropped (many banners contain text).
	}
);

/** Content width for embeds. */
add_action(
	'after_setup_theme',
	function () {
		$GLOBALS['content_width'] = 820;
	},
	0
);

/** Tag archives list all their posts on one page (they are short and kept out of search results). */
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && $query->is_tag() ) {
			$query->set( 'posts_per_page', -1 );
		}
	}
);

/** Excerpt length/ellipsis. */
add_filter( 'excerpt_length', fn() => 30 );
add_filter( 'excerpt_more', fn() => '&hellip;' );

/** After activation: point the admin to the setup page that imports the site's content. */
add_action(
	'after_switch_theme',
	function () {
		set_transient( 'acse_show_setup_notice', 1, WEEK_IN_SECONDS );
	}
);
