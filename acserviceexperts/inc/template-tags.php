<?php
/**
 * Template helpers: icons, logo, breadcrumbs, post meta, menu fallbacks.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline SVG icon from the sprite printed in wp_body_open.
 *
 * @param string $name  Icon id without the "i-" prefix.
 * @param string $class Extra classes.
 */
function acse_icon( $name, $class = '' ) {
	return sprintf(
		'<svg class="icon %1$s" aria-hidden="true" focusable="false"><use href="#i-%2$s"></use></svg>',
		esc_attr( $class ),
		esc_attr( $name )
	);
}

/** Prints the SVG sprite once, right after <body>. */
add_action(
	'wp_body_open',
	function () {
		get_template_part( 'template-parts/icons' );
	},
	1
);

/** Site logo: Customizer logo if set, otherwise the theme's logo file. */
function acse_logo( $context = 'header' ) {
	$name = acse_business( 'name' );
	if ( has_custom_logo() ) {
		$img = wp_get_attachment_image(
			get_theme_mod( 'custom_logo' ),
			'medium',
			false,
			array(
				'alt'     => $name,
				'loading' => 'header' === $context ? 'eager' : 'lazy',
			)
		);
	} else {
		$img = sprintf(
			'<img src="%s" alt="%s" width="200" height="56"%s>',
			esc_url( acse_asset( 'images/logo.png' ) ),
			esc_attr( $name ),
			'header' === $context ? '' : ' loading="lazy" decoding="async"'
		);
	}
	printf(
		'<a class="%1$s" href="%2$s" rel="home" aria-label="%3$s">%4$s</a>',
		'header' === $context ? 'site-header__logo' : 'site-footer__logo',
		esc_url( home_url( '/' ) ),
		esc_attr( $name . ' — ' . __( 'Home', 'acserviceexperts' ) ),
		$img // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}

/**
 * Breadcrumb trail as data: [ [label, url|null], ... ]. Shared by the visual breadcrumb and JSON-LD.
 */
function acse_breadcrumb_items() {
	if ( is_front_page() ) {
		return array();
	}
	$items = array( array( __( 'Home', 'acserviceexperts' ), home_url( '/' ) ) );
	$blog  = (int) get_option( 'page_for_posts' );
	$blog_title = $blog ? get_the_title( $blog ) : __( 'Blog', 'acserviceexperts' );

	if ( is_singular( 'post' ) ) {
		$items[] = array( $blog_title, acse_blog_url() );
		$items[] = array( get_the_title(), null );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$items[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$items[] = array( get_the_title(), null );
	} elseif ( is_home() ) {
		$items[] = array( $blog_title, null );
	} elseif ( is_search() ) {
		/* translators: %s: search query. */
		$items[] = array( sprintf( __( 'Search results for “%s”', 'acserviceexperts' ), get_search_query() ), null );
	} elseif ( is_404() ) {
		$items[] = array( __( 'Page not found', 'acserviceexperts' ), null );
	} elseif ( is_archive() ) {
		$items[] = array( $blog_title, acse_blog_url() );
		$items[] = array( wp_strip_all_tags( get_the_archive_title() ), null );
	}
	return $items;
}

/** Visual breadcrumb. */
function acse_breadcrumbs() {
	$items = acse_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}
	echo '<nav aria-label="' . esc_attr__( 'Breadcrumb', 'acserviceexperts' ) . '"><ol class="breadcrumb">';
	foreach ( $items as $item ) {
		if ( $item[1] ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( $item[1] ), esc_html( $item[0] ) );
		} else {
			printf( '<li aria-current="page">%s</li>', esc_html( $item[0] ) );
		}
	}
	echo '</ol></nav>';
}

/** Archive titles: "Tag: AC" without the HTML wrapper WordPress adds. */
add_filter( 'get_the_archive_title_prefix', fn( $prefix ) => is_tag() ? __( 'Tag:', 'acserviceexperts' ) . ' ' : $prefix );

/** Publish date (with machine-readable datetime) for posts. */
function acse_posted_on( $class = 'post-meta' ) {
	printf(
		'<p class="%1$s">%2$s<time datetime="%3$s">%4$s</time></p>',
		esc_attr( $class ),
		acse_icon( 'clock' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
}

/**
 * Plain-text excerpt of about $length characters, cut on a word boundary and ending in "…".
 * Uses the manual excerpt when one is set.
 */
function acse_excerpt( $post = null, $length = 150 ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$text = has_excerpt( $post ) ? $post->post_excerpt : excerpt_remove_blocks( strip_shortcodes( $post->post_content ) );
	$text = trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, 'UTF-8' ) ) );
	if ( mb_strlen( $text ) <= $length ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $length );
	$cut = mb_substr( $cut, 0, (int) mb_strrpos( $cut, ' ' ) );
	return rtrim( $cut, ' ,;:-' ) . '…';
}

/** Primary menu fallback (used until a menu is assigned in Appearance → Menus). */
function acse_primary_menu_fallback() {
	$services = acse_business( 'services' );
	echo '<ul class="nav__list">';
	printf( '<li class="nav__item"><a class="nav__link" href="%s"%s>%s</a></li>', esc_url( home_url( '/' ) ), is_front_page() ? ' aria-current="page"' : '', esc_html__( 'Home', 'acserviceexperts' ) );
	printf( '<li class="nav__item"><a class="nav__link" href="%s"%s>%s</a></li>', esc_url( acse_page_url( 'about' ) ), is_page( 'about' ) ? ' aria-current="page"' : '', esc_html__( 'About Us', 'acserviceexperts' ) );
	echo '<li class="nav__item nav__item--has-sub" data-dropdown><button class="nav__link" type="button" aria-expanded="false" aria-controls="sub-menu-1">' . esc_html__( 'Services', 'acserviceexperts' ) . ' ' . acse_icon( 'chevron' ) . '</button><ul class="nav__sub" id="sub-menu-1">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	foreach ( array_reverse( $services, true ) as $slug => $service ) {
		printf( '<li><a href="%s"%s>%s</a></li>', esc_url( acse_page_url( $slug ) ), is_page( $slug ) ? ' aria-current="page"' : '', esc_html( $service[0] ) );
	}
	echo '</ul></li>';
	printf( '<li class="nav__item"><a class="nav__link" href="%s"%s>%s</a></li>', esc_url( acse_blog_url() ), is_home() ? ' aria-current="page"' : '', esc_html__( 'Blog', 'acserviceexperts' ) );
	printf( '<li class="nav__item"><a class="nav__link" href="%s"%s>%s</a></li>', esc_url( acse_page_url( 'contact' ) ), is_page( 'contact' ) ? ' aria-current="page"' : '', esc_html__( 'Contact', 'acserviceexperts' ) );
	echo '</ul>';
}

/** Footer services list fallback. */
function acse_footer_menu_fallback() {
	echo '<ul class="footer-links">';
	foreach ( array_reverse( acse_business( 'services' ), true ) as $slug => $service ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( acse_page_url( $slug ) ), esc_html( $service[0] ) );
	}
	echo '</ul>';
}

/** Whether the current page is one of the service pages. */
function acse_is_service_page() {
	if ( ! is_page() ) {
		return false;
	}
	return array_key_exists( get_post_field( 'post_name', get_queried_object_id() ), acse_business( 'services' ) );
}

/** Call-to-action phone button. */
function acse_call_button( $label = null, $classes = 'btn btn--call' ) {
	printf(
		'<a class="%1$s" href="%2$s">%3$s %4$s</a>',
		esc_attr( $classes ),
		esc_attr( acse_tel_href() ),
		acse_icon( 'phone' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		esc_html( $label ? $label : __( 'Call 24/7', 'acserviceexperts' ) )
	);
}

/** URL of the "Get Quote" target (the quote form on the contact page). */
function acse_quote_url() {
	return acse_page_url( 'contact' ) . '#quote';
}

/** Row of promo images (blog, archives, contact). */
function acse_promo_row() {
	echo '<ul class="promo-row" data-reveal aria-label="' . esc_attr__( 'Current offers', 'acserviceexperts' ) . '">';
	foreach ( acse_business( 'promos' ) as $file => $alt ) {
		printf(
			'<li><a class="offer-card" href="%1$s"><img src="%2$s" alt="%3$s" width="340" height="200" loading="lazy" decoding="async"></a></li>',
			esc_attr( acse_tel_href() ),
			esc_url( acse_asset( 'images/promos/' . $file ) ),
			esc_attr( $alt )
		);
	}
	echo '</ul>';
}
