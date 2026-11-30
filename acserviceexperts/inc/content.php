<?php
/**
 * Content filters. They change markup only, never the words.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

/**
 * Heading hierarchy fix for post/page content.
 *
 * The template prints the page title as the only <h1>, so headings inside the content:
 *  - never use <h1> (demoted to <h2>);
 *  - never skip a level (e.g. an <h2> followed by <h4>/<h5> becomes <h3>/<h4>).
 * Text, classes and ids are untouched. Disable with: add_filter( 'acse_fix_heading_levels', '__return_false' );
 */
function acse_fix_heading_levels( $content ) {
	if ( ! apply_filters( 'acse_fix_heading_levels', true ) || is_admin() || is_feed() || false === stripos( $content, '<h' ) ) {
		return $content;
	}

	$previous = 1; // The page <h1>.
	return preg_replace_callback(
		'#<h([1-6])(\b[^>]*)>(.*?)</h\1>#is',
		function ( $m ) use ( &$previous ) {
			$level    = (int) $m[1];
			$fixed    = max( 2, min( $level, $previous + 1 ) );
			$previous = $fixed;
			return sprintf( '<h%1$d%2$s>%3$s</h%1$d>', $fixed, $m[2], $m[3] );
		},
		$content
	);
}
add_filter( 'the_content', 'acse_fix_heading_levels', 20 );

/**
 * Featured image attributes: fall back to the post title when an image has no alt text,
 * and let the browser decode off the main thread.
 */
add_filter(
	'wp_get_attachment_image_attributes',
	function ( $attr, $attachment ) {
		if ( empty( $attr['alt'] ) ) {
			$parent = $attachment->post_parent ? get_the_title( $attachment->post_parent ) : '';
			$in_loop = in_the_loop() ? get_the_title() : '';
			$attr['alt'] = wp_strip_all_tags( $in_loop ? $in_loop : ( $parent ? $parent : $attachment->post_title ) );
		}
		if ( empty( $attr['decoding'] ) ) {
			$attr['decoding'] = 'async';
		}
		return $attr;
	},
	10,
	2
);

/** Wrap embeds/tables in a scroll container so they never break the layout on phones. */
add_filter(
	'the_content',
	function ( $content ) {
		return preg_replace( '#(<table\b.*?</table>)#is', '<div class="table-scroll">$1</div>', $content );
	},
	30
);
