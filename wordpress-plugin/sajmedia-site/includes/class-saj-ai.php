<?php
defined( 'ABSPATH' ) || exit;

/**
 * Helps AI tools (ChatGPT, Google AI answers, Perplexity) understand the site.
 * Serves /llms.txt: a plain list of what SAJMedia does and what each live page covers,
 * built from the same pages and search descriptions as the site, so it never goes stale.
 */
class SAJ_AI {

	public static function init() {
		add_action( 'parse_request', array( __CLASS__, 'serve' ), 0 );
		add_action( 'wp_head', array( __CLASS__, 'head_link' ), 2 );
	}

	public static function head_link() {
		if ( is_front_page() ) echo '<link rel="alternate" type="text/plain" href="' . esc_url( home_url( '/llms.txt' ) ) . '" title="llms.txt">' . "\n";
	}

	public static function serve() {
		$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
		$home = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
		if ( $home && 0 === strpos( $path, $home ) ) $path = trim( substr( $path, strlen( $home ) ), '/' );
		if ( 'llms.txt' !== $path ) return;
		nocache_headers();
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo self::text(); // phpcs:ignore
		exit;
	}

	private static function line( $key, $p ) {
		$t = SAJ_Installer::target( $key, $p );
		if ( ! $t || 'publish' !== $t->post_status ) return '';
		return '- [' . $p['title'] . '](' . get_permalink( $t ) . '): ' . $p['seo_desc'] . "\n";
	}

	public static function text() {
		$reg = saj_registry();
		$o  = "# SAJMedia Marketing\n\n";
		$o .= '> Marketing agency for home service businesses, located in Sioux Falls, South Dakota and serving ' . implode( ', ', array_slice( saj_towns(), 0, -1 ) ) . ' and ' . implode( '', array_slice( saj_towns(), -1 ) ) . ". Owned by Francis John, who takes every sales call himself.\n\n";
		$o .= "SAJMedia works with home service businesses such as HVAC, plumbing, electrical, roofing, lawn care, cleaning, pest control, painting, windows and siding, flooring, garage door and drain cleaning companies. The work covers the Google Business Profile, Google reviews, local SEO, business citations and websites, run together so owners can see what brings in calls each month. Owners can start with a free Revenue Recovery Analysis that scores visibility, reviews, authority and repeat customers and shows the biggest revenue leak.\n\n";
		$o .= "Contact: " . home_url( '/call/' ) . ( saj_opt( 'email' ) ? ' or ' . saj_opt( 'email' ) : '' ) . "\n\n";
		$groups = array(
			'Home service marketing'     => array_merge( array( 'hub' ), saj_v2_silos()['hub'] ),
			'Internet marketing service' => array_merge( array( 'hub-im' ), saj_v2_silos()['hub-im'] ),
			'Website designer'           => array_merge( array( 'hub-web' ), saj_v2_silos()['hub-web'] ),
			'Marketing consultant'       => array_merge( array( 'hub-mc' ), saj_v2_silos()['hub-mc'] ),
			'More'                       => array( 'locations', 'reviewapp', 'library', 'community' ),
		);
		foreach ( $groups as $h => $keys ) {
			$lines = '';
			foreach ( $keys as $k ) if ( isset( $reg[ $k ] ) ) $lines .= self::line( $k, $reg[ $k ] );
			if ( $lines ) $o .= '## ' . $h . "\n\n" . $lines . "\n";
		}
		return $o;
	}
}
