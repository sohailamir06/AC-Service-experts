<?php
/**
 * Business details used across templates and structured data.
 * Change values here (or with the `acse_business` filter) — never hard-code them in templates.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the business profile.
 *
 * @param string|null $key Optional key to return a single value.
 * @return mixed
 */
function acse_business( $key = null ) {
	static $data = null;

	if ( null === $data ) {
		$data = apply_filters(
			'acse_business',
			array(
				'name'          => 'AC Service Experts',
				'phone_display' => '(786) 284-5955',
				'phone_e164'    => '+17862845955',
				'email'         => 'contact@acserviceexperts.com',
				'street'        => '37 NW 47th St',
				'city'          => 'Miami',
				'region'        => 'FL',
				'postal_code'   => '33127',
				'country'       => 'US',
				'area_served'   => 'Miami Gardens, FL',
				'geo'           => array( 'lat' => 25.816565, 'lng' => -80.198710 ),
				'map_embed'     => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14366.424541463082!2d-80.19870999639696!3d25.816564958008005!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88d9b15afd66d4e9%3A0x2390080881915924!2sAC%20Repair%20Miami%20Gardens!5e0!3m2!1sen!2sin!4v1716799449521!5m2!1sen!2sin',
				'twitter'       => '@acserviceexpert',
				'hero_image'    => acse_asset( 'images/banner-min.jpg' ),
				'about_image'   => acse_asset( 'images/about-us.jpg' ),
				'about_alt'     => 'AC Service Experts technician servicing a rooftop air conditioning unit in Miami Gardens',
				'years'         => '10+',
				'about_short'   => 'AC Service Experts has a rich experience in providing exceptional quality of AC and HVAC services to customers.',
				'disclaimer'    => 'ACserviceexperts.com is exclusively a referral website. All inquiries or requests for work will be referred to a fully qualified AC and Heating repair company fully licensed with the State of Florida.',
				'social'        => array(
					'facebook'  => 'https://www.facebook.com/acserviceexperts/',
					'twitter'   => 'https://twitter.com/acserviceexpert',
					'instagram' => 'https://www.instagram.com/acserviceexpert/',
				),
				// Service pages: slug => [ menu label, icon (assets/images/services), home card text ].
				'services'      => array(
					'ac-blowing-hard-air' => array( 'AC Blowing Hard Air', 'ac-hard-air-1.png', 'It becomes difficult to survive when AC blowing hard air. It gives you hard days in the warm weather. You can’t relax when you notice that the AC blow…' ),
					'ac-leaking-water'    => array( 'AC Leaking Water', 'ac-leaking-1.png', 'The AC dripping water is a big problem and it causes several problems in the functioning when the AC leaks water. Whether the problem occurs in the office or home…' ),
					'ac-coil-cleaning'    => array( 'AC Coil Cleaning', 'ac-coil-1.png', 'AC Service Experts always suggests that every part of the AC system has to be in proper condition so that the AC can function properly. Things become difficult to handle…' ),
					'air-duct-cleaning'   => array( 'Air Duct Cleaning', 'air-duct-1.png', 'We humans hardly pay attention to the significance of the pure air quality and remain busy in doing activities that disrupt air quality. This is not only in polluting the…' ),
					'ac-installation'     => array( 'AC Installation', 'ac-installation-1.png', 'Do you know what is the biggest fault that ruins air circulation? It is when the AC installation process go wrong. Many times, the homeowners don’t give a thought to the…' ),
					'hvac-repair'         => array( 'HVAC Repair', 'hvac-2.png', 'HVAC repair is a thoughtful initiative by AC Service Experts Company in Miami Gardens. It is a service that helps customers to prevent malfunctioning of the HVAC units…' ),
				),
				// Manufacturer logos (assets/images/brands): file name => brand name.
				'brands'        => array(
					'Lennox.png'            => 'Lennox',
					'Carrier.png'           => 'Carrier',
					'honeywell.png'         => 'Honeywell',
					'goodman.png'           => 'Goodman',
					'York.png'              => 'York',
					'amana.png'             => 'Amana',
					'maytag.png'            => 'Maytag',
					'trane.png'             => 'Trane',
					'arcoaire.png'          => 'Arcoaire',
					'Aprilaire.png'         => 'Aprilaire',
					'tempstar.png'          => 'Tempstar',
					'bryant.png'            => 'Bryant',
					'american-standard.png' => 'American Standard',
					'payne.png'             => 'Payne',
					'General_Electric.png'  => 'General Electric',
					'Rheem.png'             => 'Rheem',
					'RUUD.png'              => 'Ruud',
				),
				// Offer coupons on the home page (assets/images/offers): file => alt text.
				'offers'        => array(
					'free-estimate.jpg' => 'Free estimate',
					'99.jpg'            => '$99 offer',
					'free-call.jpg'     => 'Free service call',
					'69.jpg'            => '$69 offer',
				),
				// Promo images in the sidebar and below listings (assets/images/promos): file => alt text.
				'promos'        => array(
					'free-estimate.jpg' => 'Free estimate on a new AC unit',
					'text.jpg'          => 'ACserviceexperts.com is a referral website',
					'before-after.jpg'  => 'Air duct cleaning before and after',
				),
			)
		);
	}

	if ( null === $key ) {
		return $data;
	}
	return isset( $data[ $key ] ) ? $data[ $key ] : null;
}

/** URL of a file in this theme's assets folder. */
function acse_asset( $path ) {
	return ACSE_URI . '/assets/' . ltrim( $path, '/' );
}

/** Logo URL: the Customizer logo when set, otherwise the theme's copy of the logo. */
function acse_logo_url() {
	$id = get_theme_mod( 'custom_logo' );
	$url = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
	return $url ? $url : acse_asset( 'images/logo.png' );
}

/** One-line postal address: "37 NW 47th St, Miami, FL 33127". */
function acse_address_line() {
	$b = acse_business();
	return sprintf( '%s, %s, %s %s', $b['street'], $b['city'], $b['region'], $b['postal_code'] );
}

/** tel: href. */
function acse_tel_href() {
	return 'tel:' . acse_business( 'phone_e164' );
}

/**
 * Post of one post type by slug, or null.
 * (Unlike get_page_by_path(), never returns an attachment that happens to share the slug.)
 */
function acse_get_by_slug( $slug, $type = 'page' ) {
	$found = get_posts(
		array(
			'name'             => $slug,
			'post_type'        => $type,
			'post_status'      => array( 'publish', 'future', 'draft', 'pending', 'private' ),
			'numberposts'      => 1,
			'no_found_rows'    => true,
			'suppress_filters' => true,
		)
	);
	return $found ? $found[0] : null;
}

/** URL of a page by slug, falling back to /slug/ when the page doesn't exist yet. */
function acse_page_url( $slug ) {
	static $cache = array();
	if ( ! isset( $cache[ $slug ] ) ) {
		$page            = acse_get_by_slug( $slug );
		$cache[ $slug ] = $page && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( '/' . trailingslashit( $slug ) );
	}
	return $cache[ $slug ];
}

/** URL of the blog (the "Posts page"). */
function acse_blog_url() {
	$blog = (int) get_option( 'page_for_posts' );
	return $blog ? get_permalink( $blog ) : home_url( '/blog/' );
}
