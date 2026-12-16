<?php
defined( 'ABSPATH' ) || exit;
/*
 * Install source for every page this plugin manages.
 * kind: home | hub | trade | library
 * After install, pages can be edited in WordPress like any other page.
 */
require_once SAJ_DIR . 'content/builders.php';
require_once SAJ_DIR . 'content/v2.php';
require_once SAJ_DIR . 'content/v22.php';

$c = saj_copy();
$cat = function ( $k ) use ( $c ) { return $c['cats'][ $k ]; };
$svc = function ( $k ) use ( $c ) { return $c['services'][ $k ]; };

$pages = array(
	'home' => array(
		'title' => 'Home', 'nav' => 'Homepage', 'slug' => 'home', 'kind' => 'home',
		'seo_title' => 'Marketing Agency in Sioux Falls, SD | SAJMedia',
		'seo_desc'  => 'Marketing for home service businesses in Sioux Falls, SD. Find out what is worth paying for and get more calls from your own Google profile.',
		'keyword'   => 'marketing agency sioux falls',
		'content'   => saj_v2_home(),
	),
);
/* Hubs first, so their pages exist before the pages that sit under them. */
$hubs = array(
	'hub'     => array( 'hsm', 'home-service-marketing', 'Home Service Marketing', 'home service marketing' ),
	'hub-im'  => array( 'im', 'internet-marketing-service', 'Internet Marketing Service', 'internet marketing service sioux falls' ),
	'hub-web' => array( 'web', 'website-designer', 'Website Designer', 'website designer sioux falls' ),
	'hub-mc'  => array( 'mc', 'marketing-consultant', 'Marketing Consultant', 'marketing consultant sioux falls' ),
);
foreach ( $hubs as $hk => $h ) {
	$cc = $cat( $h[0] );
	$pages[ $hk ] = array(
		'title' => $h[2], 'nav' => $h[2], 'slug' => $h[1], 'kind' => 'hub',
		'seo_title' => $cc['title'], 'seo_desc' => $cc['meta'], 'keyword' => $h[3],
		'content'   => saj_v22_hub( $hk, $h[0] ),
	);
}
$slugs = saj_v2_slugs();
foreach ( saj_v2_silos() as $hk => $keys ) {
	foreach ( $keys as $key ) {
		$sc = $svc( saj_v2_svc_copy_key( $key ) );
		$name = preg_replace( '/ in Sioux Falls, SD$/', '', $sc['h1'] );
		$entry = array(
			'title' => $name, 'nav' => $name, 'slug' => $slugs[ $key ], 'parent' => $hk, 'kind' => 'rra' === $key ? 'landing' : ( 0 === strpos( $key, 'trade-' ) ? 'trade' : 'service' ),
			'seo_title' => $sc['title'], 'seo_desc' => $sc['meta'], 'keyword' => strtolower( $name ),
			'content'   => saj_v22_service( $key, $hk, $hubs[ $hk ][2], '/' . $hubs[ $hk ][1] . '/' ),
		);
		if ( 0 === strpos( $key, 'trade-' ) ) $entry['trade'] = substr( $key, 6 );
		$pages[ $key ] = $entry;
	}
}
$pages['locations'] = array(
	'title' => 'Locations', 'nav' => 'Locations', 'slug' => 'locations', 'kind' => 'locations',
	'seo_title' => 'Areas We Serve Around Sioux Falls, SD | SAJMedia',
	'seo_desc'  => 'SAJMedia works with home service businesses in Sioux Falls, Brandon, Harrisburg, Tea, Hartford, Dell Rapids, Canton, Lennox and nearby towns.',
	'keyword'   => 'marketing agency near sioux falls',
	'content'   => saj_v22_locations(),
);
/* Town pages under Locations (LAB location page format, resources/location-pages.md). */
foreach ( $c['towns'] as $tslug => $tw ) {
	$pages[ 'town-' . $tslug ] = array(
		'title' => $tw['name'], 'nav' => $tw['name'], 'slug' => $tslug, 'parent' => 'locations', 'kind' => 'town',
		'seo_title' => $tw['title'], 'seo_desc' => $tw['meta'], 'keyword' => 'marketing agency ' . strtolower( $tw['name'] ),
		'content'   => saj_v22_town( $tslug ),
	);
}
$pages['library'] = array(
	'title' => 'Home Service Marketing Articles', 'nav' => 'Articles library', 'slug' => 'home-service-marketing-articles', 'kind' => 'library',
	'seo_title' => 'Marketing Guides for Home Service Businesses | SAJMedia',
	'seo_desc'  => 'Plain English guides on Google Business Profile, reviews, local SEO and websites for contractors and home service companies. New guides every week.',
	'keyword'   => 'marketing guides for home service',
	'content'   => saj_build_library(),
);
require_once SAJ_DIR . 'content/landing.php';
$pages['leakcheck'] = array(
	'title' => 'Free Revenue Leak Check', 'nav' => 'Revenue leak check', 'slug' => 'revenue-leak-check', 'kind' => 'landing',
	'seo_title' => 'Free Revenue Leak Check | SAJMedia',
	'seo_desc'  => 'See what your spots on Google Maps cost you in jobs. The free revenue leak check for Sioux Falls home service businesses takes about a minute.',
	'keyword'   => 'revenue leak check',
	'content'   => saj_build_leak_check(),
);
$pages['reviewapp'] = array(
	'title' => 'Free Review App', 'nav' => 'Free Review App', 'slug' => 'free-review-app', 'kind' => 'landing',
	'seo_title' => 'Free Review App for Google Reviews | SAJMedia',
	'seo_desc'  => 'Ask customers for Google reviews by text, email or QR code with the free RankAPro review app. We build it and call to set it up. No cost, no contract.',
	'keyword'   => 'free review app',
	'content'   => saj_build_review_app(),
);
require_once SAJ_DIR . 'content/community.php';
$pages['community'] = array(
	'title' => 'Community Recommends', 'nav' => 'Community Recommends', 'slug' => 'community-recommends', 'kind' => 'community',
	'seo_title' => 'Community Recommends, Sioux Falls Favorites | SAJMedia',
	'seo_desc'  => 'Sioux Falls businesses and resources we think locals should know about, and why we recommend each one. No one pays for a spot on this page.',
	'keyword'   => 'sioux falls businesses we recommend',
	'content'   => saj_build_community_hub(),
);
foreach ( saj_community_features() as $key => $b ) {
	$pages[ 'cr-' . $key ] = array(
		'title' => 'Community Recommend, ' . $b['name'], 'nav' => 'Feature: ' . $b['name'], 'slug' => saj_cr_slug( $key ), 'kind' => 'feature',
		'seo_title' => $b['seo_title'], 'seo_desc' => $b['seo_desc'], 'keyword' => $b['keyword'],
		'content'   => saj_build_community_feature( $key ),
	);
}
/* 2.5.4: thank-you page for the lead forms. Noindex, out of the sitemaps, not linked anywhere.
   Successful form sends land here, so it can be the form goal in Google Analytics and TownScore. */
$pages['thanks'] = array(
	'title' => 'Thank You', 'nav' => 'Thank you (form goal)', 'slug' => 'thank-you', 'kind' => 'landing',
	'seo_title' => 'Thank You | SAJMedia Marketing',
	'seo_desc'  => 'Thanks for reaching out to SAJMedia Marketing. Your request is in, and we will be in touch to walk you through the next step for your business.',
	'keyword'   => '',
	'content'   => '<section class="sec"><div class="wrap" style="max-width:760px;text-align:center;padding:72px 0"><h1>Thanks, your request is in</h1><p>We have your details and will be in touch to walk you through the next step.</p><p><a class="btn btn-primary" href="/">Back to the homepage</a> <a class="btn" href="/home-service-marketing-articles/">Read the marketing guides</a></p></div></section>',
);
return $pages;
