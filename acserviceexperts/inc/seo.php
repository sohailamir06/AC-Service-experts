<?php
/**
 * On-page SEO handled by the theme.
 *
 * If Yoast SEO, Rank Math, AIOSEO or SEOPress is active, the theme steps back and lets the plugin
 * output descriptions, Open Graph, canonical and robots tags (no duplicates).
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

/** True when a dedicated SEO plugin is active. */
function acse_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/* -------------------------------------------------------------------------
 * <title>: "Page title | AC Service Experts"
 * ---------------------------------------------------------------------- */
add_filter( 'document_title_separator', fn() => '|' );

add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( is_front_page() ) {
			// Home: lead with the primary service keyword.
			$parts['title'] = apply_filters( 'acse_front_page_title', __( 'AC Repair & Maintenance in Miami Gardens', 'acserviceexperts' ) );
			unset( $parts['tagline'] );
			$parts['site'] = acse_business( 'name' );
		} elseif ( is_singular() && isset( $parts['title'], $parts['site'] ) && mb_strlen( $parts['title'] . ' | ' . $parts['site'] ) > 60 ) {
			// Long post/page titles: drop the brand suffix so Google doesn't truncate the words that matter.
			unset( $parts['site'] );
		}
		return $parts;
	}
);

/** Custom SEO title from the "SEO" box in the editor (replaces the whole <title>). */
add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( is_singular() && ! acse_seo_plugin_active() ) {
			$custom = get_post_meta( get_queried_object_id(), '_acse_seo_title', true );
			if ( $custom ) {
				return esc_html( $custom );
			}
		}
		return $title;
	}
);

/* -------------------------------------------------------------------------
 * Meta description
 * ---------------------------------------------------------------------- */

/** Trims text to ~155 characters on a word boundary. */
function acse_trim_description( $text ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( (string) $text ) ) ) );
	if ( mb_strlen( $text ) <= 158 ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, 155 );
	$cut = mb_substr( $cut, 0, mb_strrpos( $cut, ' ' ) );
	return rtrim( $cut, " ,;:-" ) . '…';
}

/** Best description for the current request. */
function acse_meta_description() {
	$b = acse_business();

	if ( is_front_page() ) {
		$custom = is_page() ? get_post_meta( get_queried_object_id(), '_acse_meta_description', true ) : '';
		return $custom ? $custom : sprintf(
			/* translators: 1: phone number. */
			__( 'AC repair, maintenance, installation and duct cleaning in Miami Gardens for homes and businesses, with 24/7 emergency service. Call %s.', 'acserviceexperts' ),
			$b['phone_display']
		);
	}

	if ( is_singular() ) {
		$id     = get_queried_object_id();
		$custom = get_post_meta( $id, '_acse_meta_description', true );
		if ( $custom ) {
			return $custom;
		}
		$post = get_post( $id );
		$text = has_excerpt( $id ) ? $post->post_excerpt : excerpt_remove_blocks( $post->post_content );
		$text = acse_trim_description( $text );
		if ( mb_strlen( $text ) >= 70 ) {
			return $text;
		}
		// Thin or empty pages (e.g. Contact): a descriptive fallback built from the business details.
		if ( 'contact' === $post->post_name ) {
			/* translators: 1: phone, 2: address. */
			return sprintf( __( 'Contact AC Service Experts 24/7 at %1$s for AC repair and HVAC service. Visit us at %2$s.', 'acserviceexperts' ), $b['phone_display'], acse_address_line() );
		}
		/* translators: 1: page title, 2: phone. */
		return sprintf( __( '%1$s — AC Service Experts, Miami Gardens. 24/7 AC repair and HVAC service. Call %2$s.', 'acserviceexperts' ), wp_strip_all_tags( get_the_title( $id ) ), $b['phone_display'] );
	}

	if ( is_home() ) {
		return __( 'AC and HVAC tips, maintenance advice and repair guides from AC Service Experts in Miami Gardens, FL.', 'acserviceexperts' );
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
		if ( $desc ) {
			return acse_trim_description( $desc );
		}
		/* translators: %s: term name. */
		return sprintf( __( 'Articles about %s from AC Service Experts: AC and HVAC tips and repair advice for homeowners in Miami Gardens, FL.', 'acserviceexperts' ), single_term_title( '', false ) );
	}

	return '';
}

/* -------------------------------------------------------------------------
 * Head tags (description, canonical for archives, Open Graph, Twitter, robots)
 * ---------------------------------------------------------------------- */
add_action(
	'wp_head',
	function () {
		if ( acse_seo_plugin_active() ) {
			return;
		}

		$description = acse_meta_description();
		if ( $description ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
		}

		// WordPress core prints rel=canonical for singular views; add it for the blog index and archives.
		$canonical = '';
		if ( is_singular() ) {
			$canonical = wp_get_canonical_url();
		} elseif ( is_home() || is_archive() ) {
			$canonical = get_pagenum_link( max( 1, (int) get_query_var( 'paged' ) ) );
			printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
		}

		// Open Graph / Twitter cards.
		$title = wp_get_document_title();
		$image = acse_business( 'hero_image' );
		if ( is_singular() && has_post_thumbnail() ) {
			$image = get_the_post_thumbnail_url( null, 'acse-wide' );
		}
		$og = array(
			'og:locale'      => str_replace( '-', '_', get_bloginfo( 'language' ) ),
			'og:site_name'   => acse_business( 'name' ),
			'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
			'og:title'       => $title,
			'og:description' => $description,
			'og:url'         => $canonical ? $canonical : home_url( add_query_arg( array() ) ),
			'og:image'       => $image,
		);
		foreach ( $og as $property => $content ) {
			if ( $content ) {
				printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
			}
		}
		if ( is_singular( 'post' ) ) {
			printf( '<meta property="article:published_time" content="%s">' . "\n", esc_attr( get_the_date( DATE_W3C ) ) );
			printf( '<meta property="article:modified_time" content="%s">' . "\n", esc_attr( get_the_modified_date( DATE_W3C ) ) );
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:site" content="@acserviceexpert">' . "\n";
	},
	1
);

/**
 * Robots: keep thin pages out of the index but let crawlers follow their links.
 * Tag archives, search results and 404s → noindex, follow. Filter `acse_noindex_tags` to index tags.
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( acse_seo_plugin_active() ) {
			return $robots;
		}
		$noindex = is_search() || is_404() || is_author() || is_date() || ( is_tag() && apply_filters( 'acse_noindex_tags', true ) );
		if ( $noindex ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
			unset( $robots['max-image-preview'] );
		} else {
			$robots['max-image-preview'] = 'large';
		}
		return $robots;
	}
);

/* -------------------------------------------------------------------------
 * XML sitemap (WordPress core /wp-sitemap.xml) and robots.txt
 * ---------------------------------------------------------------------- */

// Keep noindexed archives out of the sitemap.
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);
add_filter(
	'wp_sitemaps_taxonomies',
	function ( $taxonomies ) {
		if ( apply_filters( 'acse_noindex_tags', true ) ) {
			unset( $taxonomies['post_tag'] );
		}
		unset( $taxonomies['post_format'] );
		return $taxonomies;
	}
);

// Point crawlers at the sitemap from the virtual robots.txt.
add_filter(
	'robots_txt',
	function ( $output, $public ) {
		if ( $public && ! acse_seo_plugin_active() && false === stripos( $output, 'Sitemap:' ) ) {
			$output .= "\nSitemap: " . esc_url_raw( home_url( '/wp-sitemap.xml' ) ) . "\n";
		}
		return $output;
	},
	20,
	2
);

/** Author archives add nothing for a single-author business site: send them to the blog. */
add_action(
	'template_redirect',
	function () {
		if ( is_author() ) {
			$blog = (int) get_option( 'page_for_posts' );
			wp_safe_redirect( $blog ? get_permalink( $blog ) : home_url( '/' ), 301 );
			exit;
		}
	}
);
