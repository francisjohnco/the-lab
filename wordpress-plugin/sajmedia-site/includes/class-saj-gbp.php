<?php
defined( 'ABSPATH' ) || exit;

/**
 * Weekly Google Business Profile posts.
 *
 * Each post lives in the "GBP Posts" category as a short page with its image,
 * message and one button to the real destination. These pages are noindexed and
 * kept out of the blog, feeds and sitemaps, so they never count as thin content.
 *
 * Once a week the next post in the queue is published. A few minutes later the
 * plugin checks whether Post to Google My Business already sent it to Google.
 * If not, it asks that plugin to send it, so each post goes to Google exactly once.
 */
class SAJ_GBP {

	const HOOK    = 'saj_gbp_weekly';
	const HANDOFF = 'saj_gbp_handoff';
	const CAT     = 'gbp-posts';

	public static function init() {
		add_action( self::HOOK, array( __CLASS__, 'run' ) );
		add_action( self::HANDOFF, array( __CLASS__, 'handoff' ) );
		add_action( 'init', array( __CLASS__, 'schedule' ) );
		add_filter( 'wp_robots', array( __CLASS__, 'robots' ) );
		add_action( 'wp_head', array( __CLASS__, 'robots_meta' ), 1 );
		add_filter( 'wpseo_robots', array( __CLASS__, 'robots_str' ) );
		add_filter( 'rank_math/frontend/robots', array( __CLASS__, 'robots_arr' ) );
		add_action( 'pre_get_posts', array( __CLASS__, 'hide' ) );
		add_filter( 'wp_sitemaps_posts_query_args', array( __CLASS__, 'sitemap_args' ), 10, 2 );
		add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', array( __CLASS__, 'sitemap_ids' ) );
		add_filter( 'the_content', array( __CLASS__, 'content' ), 30 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ), 30 );
	}

	public static function posts() {
		static $p = null;
		if ( null === $p ) $p = include SAJ_DIR . 'content/gbp.php';
		return $p;
	}

	public static function is_gbp( $id = 0 ) {
		$id = $id ? $id : get_the_ID();
		return $id && (bool) get_post_meta( $id, '_saj_gbp', true );
	}

	private static function on_gbp_page() {
		return is_singular( 'post' ) && self::is_gbp( get_queried_object_id() );
	}

	/* ------------------------------------------------------------ hidden from search */

	public static function robots( $r ) {
		if ( self::on_gbp_page() ) { $r['noindex'] = true; $r['follow'] = true; unset( $r['index'], $r['max-image-preview'] ); }
		return $r;
	}
	public static function robots_meta() {
		if ( self::on_gbp_page() && ! function_exists( 'wp_robots' ) ) echo "<meta name=\"robots\" content=\"noindex, follow\">\n";
	}
	public static function robots_str( $s ) { return self::on_gbp_page() ? 'noindex, follow' : $s; }
	public static function robots_arr( $a ) { if ( self::on_gbp_page() ) { $a['index'] = 'noindex'; $a['follow'] = 'follow'; } return $a; }

	public static function cat_id() {
		$t = get_term_by( 'slug', self::CAT, 'category' );
		return $t ? (int) $t->term_id : 0;
	}

	/* Keep these short posts off the blog, archives, search, feeds and sitemaps. */
	public static function hide( $q ) {
		if ( is_admin() || ! $q->is_main_query() ) return;
		if ( $q->is_category( self::CAT ) ) return;
		if ( $q->is_home() || $q->is_archive() || $q->is_search() || $q->is_feed() ) {
			$c = self::cat_id();
			if ( $c ) $q->set( 'category__not_in', array_merge( (array) $q->get( 'category__not_in' ), array( $c ) ) );
		}
	}
	public static function sitemap_args( $args, $type ) {
		$c = self::cat_id();
		if ( 'post' === $type && $c ) $args['category__not_in'] = array( $c );
		return $args;
	}
	public static function sitemap_ids( $ids ) {
		$q = get_posts( array( 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_saj_gbp' ) );
		return array_merge( (array) $ids, $q );
	}

	/* --------------------------------------------------------------------- page */

	public static function target( $id ) {
		$url = get_post_meta( $id, '_saj_gbp_url', true );
		$fb  = get_post_meta( $id, '_saj_gbp_fallback', true );
		if ( $url && 0 !== strpos( $url, 'http' ) && ! saj_link_ok( $url ) && $fb ) $url = $fb;
		return saj_url( $url ? $url : '/' );
	}

	public static function content( $html ) {
		if ( ! in_the_loop() || ! is_main_query() || ! self::on_gbp_page() || get_the_ID() !== get_queried_object_id() ) return $html;
		$id  = get_the_ID();
		$btn = get_post_meta( $id, '_saj_gbp_button', true );
		$out  = '<div class="saj-gbp">' . $html;
		$out .= '<p class="saj-gbp__go"><a class="saj-blk__btn" href="' . esc_url( self::target( $id ) ) . '">' . esc_html( $btn ? $btn : 'Learn more' ) . ' &rarr;</a></p>';
		$out .= '<p class="saj-gbp__more">From <a href="' . esc_url( home_url( '/' ) ) . '">SAJMedia</a>, local marketing for home service businesses in Sioux Falls.</p></div>';
		return $out;
	}

	public static function assets() {
		if ( self::on_gbp_page() ) wp_enqueue_style( 'saj-blocks', SAJ_URL . 'assets/saj-blocks.css', array(), SAJ_VER );
	}

	/* ---------------------------------------------------------------- installer */

	/** Adds any missing posts to the queue as drafts, each with its image as the featured image. */
	public static function install() {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$cat = self::cat_id();
		if ( ! $cat ) {
			$t = wp_insert_term( 'GBP Posts', 'category', array( 'slug' => self::CAT, 'description' => 'Short weekly posts shared to the SAJMedia Google Business Profile. Hidden from the blog and from search.' ) );
			$cat = is_wp_error( $t ) ? 0 : (int) $t['term_id'];
		}
		$have = array();
		foreach ( get_posts( array( 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => -1, 'meta_key' => '_saj_gbp' ) ) as $p ) $have[ get_post_meta( $p->ID, '_saj_gbp', true ) ] = $p->ID;
		$max = 0;
		foreach ( self::queue() as $q ) $max = max( $max, (int) get_post_meta( $q->ID, '_saj_gbp_queue', true ) );
		$n = 0;
		kses_remove_filters();
		foreach ( self::posts() as $k => $g ) {
			if ( isset( $have[ $k ] ) ) continue;
			$id = wp_insert_post( wp_slash( array(
				'post_type' => 'post', 'post_status' => 'draft', 'post_title' => $g['title'], 'post_name' => $k,
				'post_content' => '<p>' . esc_html( $g['text'] ) . '</p>', 'post_excerpt' => $g['text'],
				'post_category' => $cat ? array( $cat ) : array(), 'comment_status' => 'closed', 'ping_status' => 'closed',
			) ), true );
			if ( is_wp_error( $id ) ) continue;
			update_post_meta( $id, '_saj_gbp', $k );
			update_post_meta( $id, '_saj_gbp_type', $g['type'] );
			update_post_meta( $id, '_saj_gbp_url', $g['url'] );
			update_post_meta( $id, '_saj_gbp_fallback', $g['fallback'] );
			update_post_meta( $id, '_saj_gbp_button', $g['button'] );
			update_post_meta( $id, '_saj_gbp_queue', ++$max );
			$src = SAJ_DIR . 'assets/gbp/' . $g['image'];
			if ( file_exists( $src ) ) {
				$tmp = wp_tempnam( $g['image'] );
				if ( $tmp && copy( $src, $tmp ) ) {
					$att = media_handle_sideload( array( 'name' => $g['image'], 'tmp_name' => $tmp ), $id, $g['title'] );
					if ( is_wp_error( $att ) ) @unlink( $tmp ); // phpcs:ignore
					else { set_post_thumbnail( $id, $att ); update_post_meta( $att, '_wp_attachment_image_alt', $g['title'] ); }
				}
			}
			SAJ_SEO::set( $id, $g['title'] . ' | SAJMedia', wp_trim_words( $g['text'], 24, '' ), '' );
			$n++;
		}
		kses_init_filters();
		return $n;
	}

	/* --------------------------------------------------------------- scheduling */

	public static function queue( $limit = -1 ) {
		return get_posts( array( 'post_type' => 'post', 'post_status' => array( 'draft', 'pending', 'future' ), 'numberposts' => $limit, 'meta_key' => '_saj_gbp_queue', 'orderby' => 'meta_value_num', 'order' => 'ASC' ) );
	}

	public static function next_time() {
		$tz  = wp_timezone();
		$now = new DateTime( 'now', $tz );
		$day = max( 0, min( 6, (int) saj_opt( 'gbp_day' ) ) );
		$at  = new DateTime( 'today', $tz );
		$at->setTime( max( 0, min( 23, (int) saj_opt( 'gbp_hour' ) ) ), 10 );
		$diff = ( $day - (int) $at->format( 'w' ) + 7 ) % 7;
		if ( $diff ) $at->modify( '+' . $diff . ' days' );
		if ( $at <= $now ) $at->modify( '+7 days' );
		return $at->getTimestamp();
	}

	/* Checks daily, publishes only on the chosen weekday. Daily checks recover from missed runs. */
	public static function schedule( $force = false ) {
		$next = wp_next_scheduled( self::HOOK );
		if ( $force && $next ) { wp_clear_scheduled_hook( self::HOOK ); $next = false; }
		if ( ! $next ) {
			$t = self::next_time();
			wp_schedule_event( $t - 6 * DAY_IN_SECONDS > time() ? $t - 6 * DAY_IN_SECONDS : $t, 'daily', self::HOOK );
		}
	}

	public static function run() {
		if ( ! saj_opt( 'gbp_on' ) ) return;
		$now = new DateTime( 'now', wp_timezone() );
		if ( (int) $now->format( 'w' ) !== (int) saj_opt( 'gbp_day' ) ) return;
		if ( (int) $now->format( 'G' ) < (int) saj_opt( 'gbp_hour' ) ) return;
		$week = $now->format( 'o-W' );
		if ( get_option( 'saj_gbp_last_week' ) === $week ) return;
		if ( self::publish_next() ) update_option( 'saj_gbp_last_week', $week, false );
	}

	public static function publish_next() {
		$next = self::queue( 1 );
		if ( ! $next ) return 0;
		$p = $next[0];
		$now = current_time( 'mysql' );
		wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'publish', 'post_date' => $now, 'post_date_gmt' => get_gmt_from_date( $now ), 'edit_date' => true ) );
		delete_post_meta( $p->ID, '_saj_gbp_queue' );
		update_post_meta( $p->ID, '_saj_gbp_status', 'Published, waiting to check Google' );
		self::log( $p->ID, 'Published on the website' );
		wp_schedule_single_event( time() + 5 * MINUTE_IN_SECONDS, self::HANDOFF, array( $p->ID ) );
		if ( function_exists( 'sg_cachepress_purge_cache' ) ) sg_cachepress_purge_cache();
		return $p->ID;
	}

	/* ------------------------------------------------------- send to Google */

	public static function pgmb() {
		global $post_to_google_my_business;
		if ( ! isset( $post_to_google_my_business ) || ! is_object( $post_to_google_my_business ) ) return null;
		if ( method_exists( $post_to_google_my_business, 'is_loaded' ) && ! $post_to_google_my_business->is_loaded() ) return null;
		if ( ! method_exists( $post_to_google_my_business, 'get_autopost_factory' ) ) return null;
		$f = $post_to_google_my_business->get_autopost_factory();
		return ( $f && method_exists( $f, 'create_autopost' ) ) ? $f : null;
	}

	/** Google posts that Post to Google My Business already made for this WordPress post. */
	public static function existing( $id ) {
		$types = array_filter( get_post_types(), function ( $t ) { return false !== strpos( $t, 'mbp' ) || false !== strpos( $t, 'pgmb' ) || false !== strpos( $t, 'subpost' ); } );
		if ( ! $types ) return null; // cannot tell
		return count( get_posts( array( 'post_type' => array_values( $types ), 'post_status' => 'any', 'post_parent' => $id, 'numberposts' => 5, 'fields' => 'ids' ) ) );
	}

	public static function handoff( $id ) {
		$mode = saj_opt( 'gbp_send' );
		if ( 'off' === $mode ) { self::status( $id, 'Not sent, sending is turned off in Settings' ); return; }
		$have = self::existing( $id );
		if ( $have ) { self::status( $id, 'Sent to Google by your Post to Google My Business auto-post' ); return; }
		if ( 'plugin' === $mode ) { self::status( $id, null === $have ? 'Left to your auto-post plugin' : 'Your auto-post plugin did not send this one' ); return; }
		$f = self::pgmb();
		if ( ! $f ) { self::status( $id, 'Not sent. Post to Google My Business is not active or not connected' ); return; }
		try {
			$f->create_autopost( $id );
			self::status( $id, 'Sent to Post to Google My Business, check its Created posts list' );
		} catch ( Throwable $e ) {
			self::status( $id, 'Not sent. Post to Google My Business said: ' . $e->getMessage() );
		}
	}

	public static function send_now( $id ) {
		$f = self::pgmb();
		if ( ! $f ) return 'Post to Google My Business is not active or not connected.';
		try { $f->create_autopost( $id ); self::status( $id, 'Sent by hand from the Google posts tab' ); return 'Sent to Post to Google My Business. Check its Created posts list in a minute.'; }
		catch ( Throwable $e ) { return 'Post to Google My Business said: ' . $e->getMessage(); }
	}

	private static function status( $id, $msg ) {
		update_post_meta( $id, '_saj_gbp_status', $msg );
		self::log( $id, $msg );
	}

	private static function log( $id, $msg ) {
		$log = (array) get_option( 'saj_gbp_log', array() );
		array_unshift( $log, array( 'id' => (int) $id, 'msg' => $msg, 'time' => time() ) );
		update_option( 'saj_gbp_log', array_slice( $log, 0, 40 ), false );
	}
}
