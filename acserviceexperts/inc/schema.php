<?php
/**
 * JSON-LD structured data: HVACBusiness, WebSite, BreadcrumbList, BlogPosting, Service.
 * Skipped when an SEO plugin is active (they output their own graph), except for the
 * HVACBusiness node, which plugins don't produce by default. Filter `acse_schema_graph` to adjust.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_head',
	function () {
		$b     = acse_business();
		$home  = home_url( '/' );
		$graph = array();

		$business_id = $home . '#business';
		$graph[]     = array(
			'@type'        => 'HVACBusiness',
			'@id'          => $business_id,
			'name'         => $b['name'],
			'url'          => $home,
			'logo'         => acse_logo_url(),
			'image'        => $b['hero_image'],
			'telephone'    => $b['phone_e164'],
			'email'        => $b['email'],
			'description'  => $b['about_short'],
			'address'      => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $b['street'],
				'addressLocality' => $b['city'],
				'addressRegion'   => $b['region'],
				'postalCode'      => $b['postal_code'],
				'addressCountry'  => $b['country'],
			),
			'geo'          => array(
				'@type'     => 'GeoCoordinates',
				'latitude'  => $b['geo']['lat'],
				'longitude' => $b['geo']['lng'],
			),
			'areaServed'   => $b['area_served'],
			'openingHoursSpecification' => array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
				'opens'     => '00:00',
				'closes'    => '23:59',
			),
			'sameAs'       => array_values( $b['social'] ),
		);

		if ( ! acse_seo_plugin_active() ) {
			$graph[] = array(
				'@type'     => 'WebSite',
				'@id'       => $home . '#website',
				'url'       => $home,
				'name'      => $b['name'],
				'publisher' => array( '@id' => $business_id ),
			);

			$crumbs = acse_breadcrumb_items();
			if ( count( $crumbs ) > 1 ) {
				$list = array();
				foreach ( $crumbs as $i => $crumb ) {
					$entry = array(
						'@type'    => 'ListItem',
						'position' => $i + 1,
						'name'     => $crumb[0],
					);
					if ( $crumb[1] ) {
						$entry['item'] = $crumb[1];
					}
					$list[] = $entry;
				}
				$graph[] = array(
					'@type'           => 'BreadcrumbList',
					'itemListElement' => $list,
				);
			}

			if ( is_singular( 'post' ) ) {
				$post    = get_queried_object();
				$article = array(
					'@type'            => 'BlogPosting',
					'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
					'datePublished'    => get_the_date( DATE_W3C, $post ),
					'dateModified'     => get_the_modified_date( DATE_W3C, $post ),
					'mainEntityOfPage' => get_permalink( $post ),
					'author'           => array( '@id' => $business_id ),
					'publisher'        => array( '@id' => $business_id ),
					'description'      => acse_meta_description(),
				);
				if ( has_post_thumbnail( $post ) ) {
					$article['image'] = get_the_post_thumbnail_url( $post, 'full' );
				}
				$graph[] = $article;
			}

			if ( acse_is_service_page() ) {
				$graph[] = array(
					'@type'       => 'Service',
					'name'        => wp_strip_all_tags( get_the_title() ),
					'serviceType' => $b['services'][ get_post_field( 'post_name', get_queried_object_id() ) ][0],
					'url'         => get_permalink(),
					'provider'    => array( '@id' => $business_id ),
					'areaServed'  => $b['area_served'],
				);
			}
		}

		$graph = apply_filters( 'acse_schema_graph', $graph );
		if ( ! $graph ) {
			return;
		}

		echo '<script type="application/ld+json">' . wp_json_encode(
			array(
				'@context' => 'https://schema.org',
				'@graph'   => $graph,
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
		) . "</script>\n";
	},
	20
);
