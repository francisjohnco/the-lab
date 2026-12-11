<?php
defined( 'ABSPATH' ) || exit;

/**
 * Same menu on every page. The SAJMedia pages draw their menu from
 * SAJ_Template::items(). This copies that exact list into a WordPress menu
 * called "SAJMedia Main Menu" and puts it in every menu spot your theme has,
 * so blog posts and older pages show the same links. Your old menu
 * assignments are saved and Restore puts them back.
 */
class SAJ_Menu {

	const NAME = 'SAJMedia Main Menu';

	public static function init() {
		add_action( 'transition_post_status', array( __CLASS__, 'maybe_refresh' ), 20, 3 );
	}

	public static function on() { return (bool) get_option( 'saj_menu_on' ); }

	public static function locations() {
		$out = array();
		foreach ( get_registered_nav_menus() as $loc => $label ) if ( 'saj_primary' !== $loc ) $out[ $loc ] = $label;
		return $out;
	}

	/** Builds (or rebuilds) the WordPress menu from the plugin list. Only live links are added. */
	public static function build() {
		$m = wp_get_nav_menu_object( self::NAME );
		if ( $m ) {
			foreach ( (array) wp_get_nav_menu_items( $m->term_id ) as $it ) wp_delete_post( $it->ID, true );
			$id = (int) $m->term_id;
		} else {
			$id = wp_create_nav_menu( self::NAME );
			if ( is_wp_error( $id ) ) return 0;
		}
		$add = function ( $title, $url, $parent = 0 ) use ( $id ) {
			return (int) wp_update_nav_menu_item( $id, 0, array( 'menu-item-title' => $title, 'menu-item-url' => saj_url( $url ), 'menu-item-type' => 'custom', 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent ) );
		};
		foreach ( SAJ_Template::items() as $i ) {
			$kids = array();
			if ( ! empty( $i[2] ) ) foreach ( $i[2] as $k ) if ( saj_link_ok( $k[1] ) ) $kids[] = $k;
			if ( ! saj_link_ok( $i[1] ) && ! $kids ) continue;
			$top = $add( $i[0], saj_link_ok( $i[1] ) ? $i[1] : $kids[0][1] );
			foreach ( $kids as $k ) $add( $k[0], $k[1], $top );
		}
		$cta = SAJ_Template::cta();
		$add( $cta[0], $cta[1] );
		return (int) $id;
	}

	public static function apply() {
		$id = self::build();
		if ( ! $id ) return 0;
		$locs = (array) get_theme_mod( 'nav_menu_locations', array() );
		if ( ! self::on() ) update_option( 'saj_menu_snap', $locs, false );
		$n = 0;
		foreach ( self::locations() as $loc => $label ) { $locs[ $loc ] = $id; $n++; }
		set_theme_mod( 'nav_menu_locations', $locs );
		update_option( 'saj_menu_on', 1 );
		if ( function_exists( 'sg_cachepress_purge_cache' ) ) sg_cachepress_purge_cache();
		return $n;
	}

	public static function restore() {
		$snap = get_option( 'saj_menu_snap' );
		if ( is_array( $snap ) ) set_theme_mod( 'nav_menu_locations', $snap );
		delete_option( 'saj_menu_snap' );
		delete_option( 'saj_menu_on' );
		if ( function_exists( 'sg_cachepress_purge_cache' ) ) sg_cachepress_purge_cache();
	}

	/* A new page going live (like a free tool) is added to the shared menu automatically. */
	public static function maybe_refresh( $new, $old, $post ) {
		if ( ! self::on() || 'page' !== $post->post_type || ( 'publish' !== $new && 'publish' !== $old ) ) return;
		if ( $new === $old ) return;
		self::build();
	}
}
