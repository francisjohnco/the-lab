<?php
defined( 'ABSPATH' ) || exit;

/**
 * Writes search titles and descriptions to whichever SEO plugin the site uses
 * (SureRank, Yoast, Rank Math, SEOPress or All in One SEO). If none is active,
 * this plugin prints the title and description itself.
 * Every change keeps a snapshot so it can be restored exactly.
 */
class SAJ_SEO {

	private static $metas = array(
		'surerank' => array( 'surerank_settings_general' ),
		'yoast'    => array( '_yoast_wpseo_title', '_yoast_wpseo_metadesc', '_yoast_wpseo_focuskw' ),
		'rankmath' => array( 'rank_math_title', 'rank_math_description', 'rank_math_focus_keyword' ),
		'seopress' => array( '_seopress_titles_title', '_seopress_titles_desc' ),
	);

	public static function init() {
		add_filter( 'pre_get_document_title', array( __CLASS__, 'fallback_title' ), 99 );
		add_action( 'wp_head', array( __CLASS__, 'fallback_desc' ), 2 );
		add_filter( 'wp_robots', array( __CLASS__, 'robots' ) );
	}

	public static function active() {
		static $a = null;
		if ( null !== $a ) return $a;
		$plugins = (array) get_option( 'active_plugins', array() );
		if ( is_multisite() ) $plugins = array_merge( $plugins, array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) ) );
		$map = array( 'surerank/' => 'surerank', 'wordpress-seo/' => 'yoast', 'wordpress-seo-premium/' => 'yoast', 'seo-by-rank-math/' => 'rankmath', 'wp-seopress/' => 'seopress', 'all-in-one-seo-pack/' => 'aioseo', 'all-in-one-seo-pack-pro/' => 'aioseo' );
		$a = array();
		foreach ( $plugins as $p ) foreach ( $map as $k => $v ) if ( 0 === strpos( $p, $k ) && ! in_array( $v, $a, true ) ) $a[] = $v;
		return $a;
	}

	public static function names() {
		$n = array( 'surerank' => 'SureRank', 'yoast' => 'Yoast SEO', 'rankmath' => 'Rank Math', 'seopress' => 'SEOPress', 'aioseo' => 'All in One SEO' );
		$out = array();
		foreach ( self::active() as $a ) $out[] = $n[ $a ];
		return $out ? implode( ', ', $out ) : 'none found (SAJMedia Site prints titles itself)';
	}

	private static function aioseo_table() {
		global $wpdb;
		$t = $wpdb->prefix . 'aioseo_posts';
		return $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $t ) ) === $t ? $t : '';
	}

	/* Current title and description as the visitor's SEO plugin sees them. */
	public static function get( $id ) {
		foreach ( self::active() as $a ) {
			switch ( $a ) {
				case 'surerank':
					$m = get_post_meta( $id, 'surerank_settings_general', true );
					if ( is_array( $m ) && ( ! empty( $m['page_title'] ) || ! empty( $m['page_description'] ) ) ) return array( (string) @$m['page_title'], (string) @$m['page_description'] );
					break;
				case 'yoast':
					$t = get_post_meta( $id, '_yoast_wpseo_title', true ); $d = get_post_meta( $id, '_yoast_wpseo_metadesc', true );
					if ( $t || $d ) return array( (string) $t, (string) $d );
					break;
				case 'rankmath':
					$t = get_post_meta( $id, 'rank_math_title', true ); $d = get_post_meta( $id, 'rank_math_description', true );
					if ( $t || $d ) return array( (string) $t, (string) $d );
					break;
				case 'seopress':
					$t = get_post_meta( $id, '_seopress_titles_title', true ); $d = get_post_meta( $id, '_seopress_titles_desc', true );
					if ( $t || $d ) return array( (string) $t, (string) $d );
					break;
				case 'aioseo':
					$tb = self::aioseo_table();
					if ( $tb ) {
						global $wpdb;
						$r = $wpdb->get_row( $wpdb->prepare( "SELECT title, description FROM $tb WHERE post_id = %d", $id ), ARRAY_A );
						if ( $r && ( $r['title'] || $r['description'] ) ) return array( (string) $r['title'], (string) $r['description'] );
					}
					break;
			}
		}
		return array( (string) get_post_meta( $id, '_saj_seo_title', true ), (string) get_post_meta( $id, '_saj_seo_desc', true ) );
	}

	public static function snapshot( $id ) {
		$snap = array( 'meta' => array(), 'aioseo' => null );
		foreach ( self::$metas as $keys ) foreach ( $keys as $k ) {
			$snap['meta'][ $k ] = metadata_exists( 'post', $id, $k ) ? get_post_meta( $id, $k, true ) : null;
		}
		foreach ( array( '_saj_seo_title', '_saj_seo_desc' ) as $k ) $snap['meta'][ $k ] = metadata_exists( 'post', $id, $k ) ? get_post_meta( $id, $k, true ) : null;
		$tb = self::aioseo_table();
		if ( $tb ) {
			global $wpdb;
			$snap['aioseo'] = $wpdb->get_row( $wpdb->prepare( "SELECT title, description FROM $tb WHERE post_id = %d", $id ), ARRAY_A );
		}
		return $snap;
	}

	public static function restore( $id, $snap ) {
		if ( ! is_array( $snap ) || empty( $snap['meta'] ) ) return;
		foreach ( $snap['meta'] as $k => $v ) {
			if ( null === $v ) delete_post_meta( $id, $k );
			else update_post_meta( $id, $k, $v );
		}
		$tb = self::aioseo_table();
		if ( $tb ) {
			global $wpdb;
			if ( $snap['aioseo'] ) $wpdb->update( $tb, $snap['aioseo'], array( 'post_id' => $id ) );
			else $wpdb->update( $tb, array( 'title' => null, 'description' => null ), array( 'post_id' => $id ) );
		}
		clean_post_cache( $id );
	}

	public static function set( $id, $title, $desc, $kw = '' ) {
		update_post_meta( $id, '_saj_seo_title', $title );
		update_post_meta( $id, '_saj_seo_desc', $desc );
		foreach ( self::active() as $a ) {
			switch ( $a ) {
				case 'surerank':
					$m = get_post_meta( $id, 'surerank_settings_general', true );
					if ( ! is_array( $m ) ) $m = array();
					$m['page_title'] = $title; $m['page_description'] = $desc;
					if ( $kw ) $m['focus_keyword'] = $kw;
					update_post_meta( $id, 'surerank_settings_general', $m );
					break;
				case 'yoast':
					update_post_meta( $id, '_yoast_wpseo_title', $title );
					update_post_meta( $id, '_yoast_wpseo_metadesc', $desc );
					if ( $kw ) update_post_meta( $id, '_yoast_wpseo_focuskw', $kw );
					break;
				case 'rankmath':
					update_post_meta( $id, 'rank_math_title', $title );
					update_post_meta( $id, 'rank_math_description', $desc );
					if ( $kw ) update_post_meta( $id, 'rank_math_focus_keyword', $kw );
					break;
				case 'seopress':
					update_post_meta( $id, '_seopress_titles_title', $title );
					update_post_meta( $id, '_seopress_titles_desc', $desc );
					break;
				case 'aioseo':
					$tb = self::aioseo_table();
					if ( $tb ) {
						global $wpdb;
						$exists = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $tb WHERE post_id = %d", $id ) );
						if ( $exists ) $wpdb->update( $tb, array( 'title' => $title, 'description' => $desc ), array( 'post_id' => $id ) );
						else $wpdb->insert( $tb, array( 'post_id' => $id, 'title' => $title, 'description' => $desc, 'created' => current_time( 'mysql', 1 ), 'updated' => current_time( 'mysql', 1 ) ) );
					}
					break;
			}
		}
		clean_post_cache( $id );
	}

	/* Only used when no SEO plugin is active. */
	public static function fallback_title( $t ) {
		if ( self::active() || ! is_singular() ) return $t;
		$mine = get_post_meta( get_queried_object_id(), '_saj_seo_title', true );
		return $mine ? $mine : $t;
	}
	public static function fallback_desc() {
		if ( self::active() || ! is_singular() ) return;
		$d = get_post_meta( get_queried_object_id(), '_saj_seo_desc', true );
		if ( $d ) echo '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
	}

	/* Pages listed under "Hide from Google" get noindex, follow. */
	public static function robots( $r ) {
		$list = (array) saj_opt( 'noindex' );
		if ( ! $list || ! is_singular() ) return $r;
		$post = get_queried_object();
		if ( $post && in_array( $post->post_name, $list, true ) ) { $r['noindex'] = true; $r['follow'] = true; unset( $r['index'], $r['max-image-preview'] ); }
		return $r;
	}
}
