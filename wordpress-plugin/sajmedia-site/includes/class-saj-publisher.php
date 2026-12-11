<?php
defined( 'ABSPATH' ) || exit;

/**
 * Daily publisher. Articles are installed as drafts in a queue.
 * Once a day it publishes the next one, so the site gets a steady stream of
 * genuinely new content. Live pages are never unpublished or re-dated.
 */
class SAJ_Publisher {

	const HOOK = 'saj_daily_publish';

	public static function init() {
		add_action( self::HOOK, array( __CLASS__, 'run' ) );
		add_action( 'init', array( __CLASS__, 'schedule' ) );
	}

	/* Next run at the chosen hour in the site's time zone. */
	public static function next_time() {
		$tz   = wp_timezone();
		$now  = new DateTime( 'now', $tz );
		$at   = new DateTime( 'today', $tz );
		$at->setTime( max( 0, min( 23, (int) saj_opt( 'pub_hour' ) ) ), 5 );
		if ( $at <= $now ) $at->modify( '+1 day' );
		return $at->getTimestamp();
	}

	public static function schedule( $force = false ) {
		$next = wp_next_scheduled( self::HOOK );
		if ( $force && $next ) { wp_clear_scheduled_hook( self::HOOK ); $next = false; }
		if ( ! $next ) wp_schedule_event( self::next_time(), 'daily', self::HOOK );
	}

	public static function queue( $limit = -1 ) {
		return get_posts( array(
			'post_type' => 'post', 'post_status' => array( 'draft', 'future', 'pending' ), 'numberposts' => $limit,
			'meta_key' => '_saj_queue', 'orderby' => 'meta_value_num', 'order' => 'ASC',
		) );
	}

	public static function published_count() {
		$q = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'meta_key' => '_saj_article', 'posts_per_page' => 1, 'fields' => 'ids' ) );
		return (int) $q->found_posts;
	}

	/* Cron entry point. Publishes at most one article per calendar day. */
	public static function run() {
		if ( ! saj_opt( 'pub_on' ) ) return;
		$today = wp_date( 'Y-m-d' );
		if ( get_option( 'saj_pub_last_day' ) === $today ) return;
		$r = self::publish_next();
		if ( $r ) update_option( 'saj_pub_last_day', $today, false );
	}

	/* Publish the next queued article now. Returns the post ID or 0. */
	public static function publish_next() {
		$next = self::queue( 1 );
		if ( ! $next ) return 0;
		$p = $next[0];
		$now = current_time( 'mysql' );
		wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'publish', 'post_date' => $now, 'post_date_gmt' => get_gmt_from_date( $now ), 'edit_date' => true ) );
		delete_post_meta( $p->ID, '_saj_queue' );
		$log = (array) get_option( 'saj_pub_log', array() );
		array_unshift( $log, array( 'id' => $p->ID, 'title' => $p->post_title, 'time' => time() ) );
		update_option( 'saj_pub_log', array_slice( $log, 0, 30 ), false );
		SAJ_Reviews::purge();
		return $p->ID;
	}
}
