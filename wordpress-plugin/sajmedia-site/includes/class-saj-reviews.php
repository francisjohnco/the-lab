<?php
defined( 'ABSPATH' ) || exit;

/**
 * Keeps the Google review count and rating on every page current.
 * If a Google API key and Place ID are saved, the numbers are pulled from Google once a day.
 * Otherwise the numbers typed into settings are used.
 * Pages use the tokens {reviews} and {rating}, replaced when the page is shown.
 */
class SAJ_Reviews {

	const HOOK = 'saj_reviews_refresh';

	public static function init() {
		add_action( self::HOOK, array( __CLASS__, 'refresh' ) );
		add_action( 'init', array( __CLASS__, 'schedule' ) );
		add_filter( 'the_content', array( __CLASS__, 'tokens' ), 99 );
	}

	public static function schedule() {
		if ( saj_opt( 'gplaces_key' ) && saj_opt( 'place_id' ) && ! wp_next_scheduled( self::HOOK ) ) wp_schedule_event( time() + 600, 'daily', self::HOOK );
	}

	/* True when there is a real number to show. Nothing is shown until there is. */
	public static function has() {
		$r = self::get();
		return $r['count'] > 0 && $r['rating'] > 0;
	}

	public static function live() {
		$l = get_option( 'saj_reviews_live' );
		return ( is_array( $l ) && ! empty( $l['count'] ) ) ? $l : null;
	}

	/* Current numbers: Google when connected, otherwise the manual numbers from settings. */
	public static function get() {
		$use_live = saj_opt( 'gplaces_key' ) && saj_opt( 'place_id' );
		$l = $use_live ? self::live() : null;
		if ( $l ) return array( 'count' => (int) $l['count'], 'rating' => (float) $l['rating'], 'source' => 'google', 'time' => (int) $l['time'] );
		return array( 'count' => max( 0, (int) saj_opt( 'review_count' ) ), 'rating' => (float) saj_opt( 'review_rating' ), 'source' => 'manual', 'time' => 0 );
	}

	public static function rating_text() {
		$r = self::get();
		return number_format( round( $r['rating'], 1 ), 1 );
	}

	public static function tokens( $html ) {
		if ( false === strpos( $html, '{reviews}' ) && false === strpos( $html, '{rating}' ) ) return $html;
		$r = self::get();
		if ( ! self::has() ) return $html;
		return str_replace( array( '{reviews}', '{rating}' ), array( (string) $r['count'], self::rating_text() ), $html );
	}

	/* Pull rating and review count from Google. Returns true or a WP_Error. */
	public static function refresh() {
		$key = trim( (string) saj_opt( 'gplaces_key' ) );
		$pid = trim( (string) saj_opt( 'place_id' ) );
		if ( ! $key || ! $pid ) return new WP_Error( 'saj_setup', 'Add a Google API key and Place ID to turn on automatic updates.' );

		$res = wp_remote_get( 'https://places.googleapis.com/v1/places/' . rawurlencode( $pid ), array(
			'timeout' => 15,
			'headers' => array( 'X-Goog-Api-Key' => $key, 'X-Goog-FieldMask' => 'rating,userRatingCount' ),
		) );
		if ( is_wp_error( $res ) ) return self::fail( $res->get_error_message() );
		$body = json_decode( wp_remote_retrieve_body( $res ), true );
		$code = (int) wp_remote_retrieve_response_code( $res );
		if ( 200 !== $code ) {
			$m = isset( $body['error']['message'] ) ? $body['error']['message'] : 'Google returned error ' . $code;
			return self::fail( $m );
		}
		if ( empty( $body['userRatingCount'] ) || ! isset( $body['rating'] ) ) return self::fail( 'Google did not return a review count for this Place ID.' );

		$old = self::live();
		$new = array( 'count' => (int) $body['userRatingCount'], 'rating' => (float) $body['rating'], 'time' => time() );
		update_option( 'saj_reviews_live', $new, false );
		delete_option( 'saj_reviews_error' );
		if ( ! $old || $old['count'] !== $new['count'] || abs( $old['rating'] - $new['rating'] ) > 0.001 ) self::purge();
		return true;
	}

	private static function fail( $msg ) {
		update_option( 'saj_reviews_error', array( 'msg' => $msg, 'time' => time() ), false );
		return new WP_Error( 'saj_google', $msg );
	}

	/* Cached pages hold the old number, so clear the cache when the number changes. */
	public static function purge() {
		if ( function_exists( 'sg_cachepress_purge_cache' ) ) sg_cachepress_purge_cache();
		if ( function_exists( 'rocket_clean_domain' ) ) rocket_clean_domain();
		if ( function_exists( 'w3tc_flush_all' ) ) w3tc_flush_all();
		do_action( 'litespeed_purge_all' );
	}
}
