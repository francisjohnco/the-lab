<?php
defined( 'ABSPATH' ) || exit;

/**
 * 2.5.4: site-wide clean-up from the plan task "Fix H1s, long titles, dashes and utility pages".
 *
 * 1. No em or en dashes in what visitors read. Page and article text and titles are cleaned as they
 *    are shown; nothing saved in WordPress is changed, so turning this off restores the old text.
 *    " word — word " becomes "word, word" and number ranges like 3–5 become "3 to 5".
 * 2. Exactly one H1 on every page and article. A second H1 (from the theme or an old post) is shown as
 *    an H2. Pages listed in h1_pages() that have none get their first heading in the page body as the H1.
 */
class SAJ_Cleanup {

	public static function init() {
		if ( is_admin() ) return;
		add_filter( 'the_content', array( __CLASS__, 'html' ), 100 );
		add_filter( 'the_excerpt', array( __CLASS__, 'html' ), 100 );
		add_filter( 'the_title', array( __CLASS__, 'text' ), 100 );
		add_filter( 'single_post_title', array( __CLASS__, 'text' ), 100 );
		add_filter( 'document_title', array( __CLASS__, 'text' ), 100 );
		add_filter( 'pre_get_document_title', array( __CLASS__, 'text' ), 100 );
		foreach ( array( 'wpseo_title', 'wpseo_opengraph_title', 'rank_math/frontend/title', 'surerank_final_title', 'aioseo_title' ) as $f ) add_filter( $f, array( __CLASS__, 'text' ), 100 );
		add_action( 'template_redirect', array( __CLASS__, 'buffer' ), 99 );
	}

	/* Pages that have no H1 today (TownScore page check, December 2026). */
	public static function h1_pages() { return apply_filters( 'saj_h1_pages', array( 'about', 'pricing', 'revenue-calculator', 'website-terms' ) ); }

	public static function text( $s ) {
		if ( ! is_string( $s ) || '' === $s ) return $s;
		$s = str_replace( array( '&#8212;', '&mdash;', '&#x2014;' ), "\u{2014}", $s );
		$s = str_replace( array( '&#8211;', '&ndash;', '&#x2013;' ), "\u{2013}", $s );
		if ( false === strpos( $s, "\u{2014}" ) && false === strpos( $s, "\u{2013}" ) ) return $s;
		$orig = $s;
		$s = preg_replace( '/(\d)\s*\x{2013}\s*(\d)/u', '$1 to $2', $s );
		$s = preg_replace( '/\s*[\x{2014}\x{2013}]\s*(?=[\.\?\!:;,]|$)/u', '', $s );
		$s = preg_replace( '/\s*[\x{2014}\x{2013}]\s*/u', ', ', $s );
		$s = preg_replace( '/,\s*,/', ',', (string) $s );
		return ( null === $s || '' === $s ) ? $orig : $s;
	}

	/* Only text between tags is changed, never attributes, scripts or styles. */
	public static function html( $html ) {
		if ( ! is_string( $html ) || '' === $html ) return $html;
		$parts = preg_split( '#(<script\b.*?</script>|<style\b.*?</style>|<[^>]+>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
		foreach ( $parts as $i => $p ) if ( '' !== $p && '<' !== $p[0] ) $parts[ $i ] = self::text( $p );
		return implode( '', $parts );
	}

	private static $want_h1 = false;

	/* 2.5.5: utility pages (thank-you, login, citegrid and the rest in SAJ_Redirects::hidden_slugs()).
	   SureRank prints its own robots tag, so the wp_robots filter alone left them index, follow.
	   On those pages every robots meta tag in the finished page is set to noindex, follow. */
	private static $hide = false;

	public static function buffer() {
		if ( is_feed() || is_embed() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) return;
		if ( ! is_singular() && ! is_home() ) return;
		self::$want_h1 = is_page( self::h1_pages() );
		self::$hide    = class_exists( 'SAJ_Redirects' ) && is_page( SAJ_Redirects::hidden_slugs() );
		if ( self::$hide && ! headers_sent() ) header( 'X-Robots-Tag: noindex, follow', true );
		ob_start( array( __CLASS__, 'one_h1' ) );
	}

	public static function one_h1( $html ) {
		if ( false === stripos( $html, '<body' ) ) return $html;
		if ( self::$hide ) {
			$tag  = '<meta name="robots" content="noindex, follow" />';
			$html = preg_replace( '#<meta\s+[^>]*name=["\']robots["\'][^>]*>#i', $tag, $html, -1, $n );
			if ( ! $n ) $html = preg_replace( '#<head\b[^>]*>#i', '$0' . "\n" . $tag, $html, 1 );
		}
		$count = preg_match_all( '#<h1\b#i', $html );
		if ( $count > 1 ) {
			$n = 0;
			$html = preg_replace_callback( '#<h1\b([^>]*)>(.*?)</h1>#is', function ( $m ) use ( &$n ) {
				$n++;
				return 1 === $n ? $m[0] : '<h2' . $m[1] . '>' . $m[2] . '</h2>';
			}, $html );
		} elseif ( 0 === $count && self::$want_h1 ) {
			$start = false;
			foreach ( array( 'entry-content', '<main' ) as $mark ) { $start = stripos( $html, $mark ); if ( false !== $start ) break; }
			if ( false !== $start && preg_match( '#<h([2-3])\b([^>]*)>(.*?)</h\1>#is', $html, $m, PREG_OFFSET_CAPTURE, $start ) ) {
				$new  = '<h1' . $m[2][0] . '>' . $m[3][0] . '</h1>';
				$html = substr_replace( $html, $new, $m[0][1], strlen( $m[0][0] ) );
			}
		}
		return self::body_dashes( $html );
	}

	/* 2.5.8: text that never passes through the_content (calculator blocks, theme parts, widgets) still had
	   dashes, for example on /revenue-calculator/. The visible text of the whole body is cleaned the same way.
	   Tags, attributes, scripts and styles are left alone. If anything goes wrong the page is sent unchanged. */
	public static function body_dashes( $html ) {
		$b = stripos( $html, '<body' );
		$e = strripos( $html, '</body>' );
		if ( false === $b || false === $e || $e <= $b ) return $html;
		$body = substr( $html, $b, $e - $b );
		if ( false === strpos( $body, "\u{2014}" ) && false === strpos( $body, "\u{2013}" )
			&& false === stripos( $body, '&#8212;' ) && false === stripos( $body, '&#8211;' )
			&& false === stripos( $body, '&mdash;' ) && false === stripos( $body, '&ndash;' ) ) return $html;
		$clean = self::html( $body );
		if ( ! is_string( $clean ) || '' === $clean ) return $html;
		return substr( $html, 0, $b ) . $clean . substr( $html, $e );
	}
}
