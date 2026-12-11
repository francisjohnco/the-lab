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
			'revenue-recovery-analysis'                         => '/marketing-consultant/revenue-recovery-analysis/',
			'landscaping-marketing'                             => '/home-service-marketing/landscaping-and-lawn-care-marketing/',
			'window-siding-marketing'                           => '/home-service-marketing/window-and-siding-marketing/',
		);
		foreach ( array( 'hvac-marketing', 'plumber-marketing', 'electrician-marketing', 'roofing-marketing', 'cleaning-business-marketing', 'pest-control-marketing', 'painting-contractor-marketing', 'flooring-marketing', 'garage-door-marketing', 'drain-cleaning-marketing' ) as $s ) {
			$map[ $s ] = '/home-service-marketing/' . $s . '/';
		}
		return apply_filters( 'saj_redirect_map', $map );
	}

	public static function init() {
		add_action( 'template_redirect', array( __CLASS__, 'go' ), 1 );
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
