<?php
/**
 * Assets: one minified stylesheet + one deferred script in production,
 * the readable source files when SCRIPT_DEBUG is on.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		// Plus Jakarta Sans (headings, 600/700/800) + Inter (body). Only the weights the CSS uses.
		wp_enqueue_style( 'acse-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap', array(), null );

		if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			$deps = array( 'acse-fonts' );
			foreach ( array( 'tokens', 'base', 'layout', 'components', 'pages', 'content' ) as $part ) {
				wp_enqueue_style( "acse-$part", ACSE_URI . "/assets/css/src/$part.css", $deps, ACSE_VERSION );
				$deps = array( "acse-$part" );
			}
		} else {
			wp_enqueue_style( 'acse-main', ACSE_URI . '/assets/css/main.min.css', array( 'acse-fonts' ), ACSE_VERSION );
		}

		wp_enqueue_script( 'acse-main', ACSE_URI . '/assets/js/main.js', array(), ACSE_VERSION, array( 'strategy' => 'defer', 'in_footer' => false ) );

		if ( is_singular() && apply_filters( 'acse_show_comments', false ) && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/** Preconnect to Google Fonts. */
add_filter(
	'wp_resource_hints',
	function ( $urls, $relation ) {
		if ( 'preconnect' === $relation ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		}
		return $urls;
	},
	10,
	2
);

/** Preload the home hero image (Largest Contentful Paint). */
add_action(
	'wp_head',
	function () {
		if ( is_front_page() ) {
			printf( '<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n", esc_url( acse_business( 'hero_image' ) ) );
		}
	},
	2
);

/** Remove emoji detection script and styles (unused, saves a request) and the generator tag. */
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		remove_action( 'wp_head', 'wp_generator' );
	}
);

/** Block editor: load the theme's fonts and content styles so the editor looks like the site. */
add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap', 'assets/css/editor.css' ) );
	}
);
