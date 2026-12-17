<?php
defined( 'ABSPATH' ) || exit;

/**
 * Old sajmedia.co links go to their new page with a permanent (301) redirect.
 * Works on SiteGround without a redirect plugin. Links inside pages and
 * articles are also rewritten to the new address, so visitors and Google
 * never take an extra hop.
 */
class SAJ_Redirects {

	/* Old path => new path. Add any older page found on the live site here. */
	public static function map() {
		$map = array(
			'internet-marketing-sioux-falls'                    => '/internet-marketing-service/',
			'digital-marketing-sioux-falls'                     => '/internet-marketing-service/',
			'marketing-services'                                => '/',
			'local-seo-services'                                => '/internet-marketing-service/local-seo/',
			'google-business-profile-optimization-sioux-falls'  => '/internet-marketing-service/google-business-profile-optimization/',
			'google-reviews'                                    => '/internet-marketing-service/google-review-management/',
			'business-citation-sioux-falls'                     => '/internet-marketing-service/business-citation-services/',
			'sioux-falls-website-services'                      => '/website-designer/',
			'local-starter-website-package'                     => '/website-designer/contractor-website-design/',
			'local-pro-website-package'                         => '/website-designer/contractor-website-design/',
			'marketing-consulting'                              => '/marketing-consultant/',
			'revenue-recovery-analysis'                         => '/marketing-consultant/revenue-recovery-plan/',
			'marketing-consultant/revenue-recovery-analysis'    => '/marketing-consultant/revenue-recovery-plan/',
			'landscaping-marketing'                             => '/home-service-marketing/landscaping-and-lawn-care-marketing/',
			'window-siding-marketing'                           => '/home-service-marketing/window-and-siding-marketing/',
			// found on the live site in December 2026 with no redirect yet
			'local-authority-marketing-system'                  => '/website-designer/',
			// 2.5.4: the old 17 question FAQ page, retired under the keyword map approved December 14, 2026
			'sioux-falls-digital-marketing-local-seo-faqs'      => '/internet-marketing-service/',
			// 2.5.6: Francis took the pricing page down Dec 17, 2026 (placeholder copy, not wanted live).
			// The page goes to draft on the next admin visit and can be published again from Pages.
			'pricing'                                           => '/marketing-consultant/revenue-recovery-plan/',
		);
		// pages Francis points somewhere from the settings screen (old pages with no new home)
		foreach ( (array) get_option( 'saj_extra_redirects', array() ) as $o => $n ) $map[ trim( preg_replace( '#[^a-z0-9/_-]#', '', strtolower( (string) $o ) ), '/' ) ] = '/' . trim( (string) $n, '/' ) . ( trim( (string) $n, '/' ) ? '/' : '' );
		foreach ( array( 'hvac-marketing', 'plumber-marketing', 'electrician-marketing', 'roofing-marketing', 'cleaning-business-marketing', 'pest-control-marketing', 'painting-contractor-marketing', 'flooring-marketing', 'garage-door-marketing', 'drain-cleaning-marketing' ) as $s ) {
			$map[ $s ] = '/home-service-marketing/' . $s . '/';
		}
		return apply_filters( 'saj_redirect_map', $map );
	}

	public static function init() {
		add_action( 'template_redirect', array( __CLASS__, 'go' ), 1 );
		add_action( 'admin_init', array( __CLASS__, 'retire' ) );
		// utility pages that must stay out of Google: noindex and out of every sitemap
		add_filter( 'wp_robots', array( __CLASS__, 'robots' ) );
		add_filter( 'wp_sitemaps_posts_query_args', array( __CLASS__, 'sitemap_args' ), 10, 2 );
		add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', array( __CLASS__, 'hidden_ids' ) );
		add_filter( 'rank_math/sitemap/posts_to_exclude', array( __CLASS__, 'hidden_ids' ) );
		add_filter( 'aioseo_sitemap_exclude_posts', array( __CLASS__, 'hidden_ids' ) );
		add_filter( 'the_content', array( __CLASS__, 'links' ), 99 );
	}

	private static function on() { return (bool) saj_opt( 'redirects_on' ); }

	public static function go() {
		if ( ! self::on() || is_admin() ) return;
		$req  = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore
		$home = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
		$path = trim( $req, '/' );
		if ( $home && 0 === strpos( $path, $home ) ) $path = trim( substr( $path, strlen( $home ) ), '/' );
		$map = self::map();
		if ( ! isset( $map[ $path ] ) ) return;
		$to = $map[ $path ];
		if ( trim( $to, '/' ) === $path ) return;
		if ( ! saj_link_ok( $to ) ) return; // never send people to a page that is not live yet
		$qs = isset( $_SERVER['QUERY_STRING'] ) ? (string) wp_unslash( $_SERVER['QUERY_STRING'] ) : ''; // phpcs:ignore
		wp_safe_redirect( saj_url( $to ) . ( $qs ? '?' . $qs : '' ), 301, 'SAJMedia' );
		exit;
	}

	/* Rewrites old internal links in page and article content to the new address. */
	public static function links( $html ) {
		if ( ! self::on() || false === strpos( $html, 'href' ) ) return $html;
		$map  = self::map();
		$home = untrailingslashit( home_url() );
		return preg_replace_callback( '#href="((?:' . preg_quote( $home, '#' ) . ')?/([a-z0-9-]+)/?)(\#[^"]*)?"#i', function ( $m ) use ( $map ) {
			$slug = strtolower( $m[2] );
			if ( ! isset( $map[ $slug ] ) || ! saj_link_ok( $map[ $slug ] ) ) return $m[0];
			return 'href="' . esc_url( saj_url( $map[ $slug ] ) ) . ( isset( $m[3] ) ? $m[3] : '' ) . '"';
		}, $html );
	}

	/* Old pages that were replaced: once the new page is live, the old one moves to draft (not the trash),
	   so it drops out of WordPress and SEO plugin sitemaps. The redirect keeps working, so rankings carry over.
	   Runs once per plugin version; pages this plugin built are never touched. */
	public static function retire() {
		if ( ! current_user_can( 'edit_pages' ) || get_option( 'saj_retired_ver' ) === SAJ_VER || ! self::on() ) return;
		update_option( 'saj_retired_ver', SAJ_VER, false );
		$done = (array) get_option( 'saj_retired', array() );
		foreach ( self::map() as $old => $new ) {
			$p = get_page_by_path( $old ); if ( ! $p || 'publish' !== $p->post_status || get_post_meta( $p->ID, '_saj_page', true ) ) continue;
			if ( ! saj_link_ok( $new ) ) continue;
			wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'draft' ) );
			update_post_meta( $p->ID, '_saj_retired', current_time( 'mysql' ) );
			$done[ $p->ID ] = '/' . $old . '/';
		}
		update_option( 'saj_retired', $done, false );
		if ( function_exists( 'sg_cachepress_purge_cache' ) ) sg_cachepress_purge_cache();
	}

	/* Utility pages (logins, password change, internal tools) by slug. */
	public static function hidden_slugs() { return apply_filters( 'saj_hidden_slugs', array( 'change', 'citegrid', 'login', 'registration', 'thank-you', 'account', 'my-account', 'reset-password', 'lost-password' ) ); }
	public static function hidden_ids( $ids = array() ) {
		$ids = (array) $ids;
		foreach ( self::hidden_slugs() as $slug ) { $p = get_page_by_path( $slug ); if ( $p ) $ids[] = (int) $p->ID; }
		return array_values( array_unique( array_map( 'intval', $ids ) ) );
	}
	public static function robots( $r ) {
		if ( is_page() && in_array( (int) get_queried_object_id(), self::hidden_ids(), true ) ) { $r['noindex'] = true; $r['follow'] = true; unset( $r['max-image-preview'] ); }
		return $r;
	}
	public static function sitemap_args( $args, $type ) {
		if ( 'page' === $type ) $args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), self::hidden_ids() );
		return $args;
	}

	/* Published pages that are not built by this plugin, not an article, not a kept page and not redirected:
	   old pages that still need a new home. Shown on the settings screen with a suggested target. */
	public static function orphans() {
		$keep = array( 'pricing', 'call', 'contact', 'free-review-app', 'home-service-marketing-articles', 'community-recommends', 'about', 'blog', 'privacy-policy', 'privacy', 'terms', 'terms-of-service', 'terms-and-conditions', 'thank-you', 'thanks', 'sample-page' );
		$map  = self::map(); $out = array();
		// pages the settings point at (calculator, booking, pricing, the analysis) are in use
		foreach ( array( 'calc_url', 'book_url', 'pricing_url', 'rra_url', 'hub_url' ) as $k ) { $u = trim( (string) wp_parse_url( (string) saj_opt( $k ), PHP_URL_PATH ), '/' ); if ( $u ) $keep[] = $u; }
		$pages = get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'numberposts' => 300, 'meta_query' => array( array( 'key' => '_saj_page', 'compare' => 'NOT EXISTS' ) ) ) );
		foreach ( $pages as $p ) {
			$path = trim( (string) get_page_uri( $p ), '/' );
			if ( isset( $map[ $path ] ) || in_array( $path, $keep, true ) || in_array( $p->post_name, self::hidden_slugs(), true ) || (int) get_option( 'page_on_front' ) === $p->ID || (int) get_option( 'page_for_posts' ) === $p->ID ) continue;
			$out[] = array( 'id' => $p->ID, 'path' => '/' . $path . '/', 'title' => get_the_title( $p ), 'suggest' => self::suggest( $path . ' ' . $p->post_title ) );
		}
		return $out;
	}
	/* Best matching new page by shared words (website, seo, google, review, citation, consult, trade names). */
	public static function suggest( $text ) {
		$t = strtolower( $text ); $best = '/'; $score = 0;
		foreach ( saj_registry() as $key => $pg ) {
			if ( empty( $pg['slug'] ) || ( isset( $pg['kind'] ) && in_array( $pg['kind'], array( 'town' ), true ) ) ) continue;
			$words = array_filter( preg_split( '/[^a-z]+/', strtolower( $pg['slug'] . ' ' . ( $pg['title'] ?? '' ) ) ), function ( $w ) { return strlen( $w ) > 3 && ! in_array( $w, array( 'sioux', 'falls', 'marketing', 'service', 'services' ), true ); } );
			$n = 0; foreach ( array_unique( $words ) as $w ) if ( false !== strpos( $t, $w ) ) $n++;
			if ( $n > $score ) { $score = $n; $best = SAJ_Installer::path( $pg ); }
		}
		return '/' . trim( $best, '/' ) . ( '/' === $best ? '' : '/' );
	}

	/* Status rows for the settings screen. */
	public static function rows() {
		$out = array();
		foreach ( self::map() as $old => $new ) {
			$p = get_page_by_path( $old );
			$out[] = array( '/' . $old . '/', $new, saj_link_ok( $new ), $p && 'publish' === $p->post_status ? $p->ID : 0 );
		}
		return $out;
	}
}
