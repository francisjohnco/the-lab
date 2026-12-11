<?php
defined( 'ABSPATH' ) || exit;

class SAJ_Shortcodes {

	private static $q = array();

	public static function init() {
		foreach ( array( 'saj_rating', 'saj_trades', 'saj_articles', 'saj_all_articles', 'saj_faq', 'saj_q', 'saj_crumbs' ) as $tag ) {
			add_shortcode( $tag, array( __CLASS__, substr( $tag, 4 ) ) );
		}
	}

	private static function clean( $c ) {
		$c = trim( (string) $c );
		$c = preg_replace( '#^(?:\s*</p>|\s*<br\s*/?>)+#i', '', $c );
		$c = preg_replace( '#(?:<p>\s*|<br\s*/?>\s*)+$#i', '', $c );
		return trim( $c );
	}

	/* Google rating line. Prints nothing until there is a real number. */
	public static function rating( $atts ) {
		$a = shortcode_atts( array( 'style' => 'hero' ), $atts );
		if ( ! SAJ_Reviews::has() ) return '';
		$r = SAJ_Reviews::get();
		$txt = '<span class="stars" aria-hidden="true">&#9733;</span> <b>' . esc_html( SAJ_Reviews::rating_text() ) . '</b> on Google from ' . (int) $r['count'] . ' reviews';
		if ( 'hero' === $a['style'] ) return '<span><i class="live" aria-hidden="true"></i>' . $txt . '</span>';
		return '<p class="small">' . $txt . '</p>';
	}

	/* Trade tiles. style="dark" (on dark sections) or "light". */
	public static function trades( $atts ) {
		$a = shortcode_atts( array( 'style' => 'dark', 'exclude' => '' ), $atts );
		$out = '<div class="trades' . ( 'light' === $a['style'] ? ' trades--light' : '' ) . '">';
		$i = 0;
		foreach ( saj_trades() as $key => $t ) {
			if ( $key === $a['exclude'] ) continue;
			$d = ' d' . ( ( $i++ % 4 ) + 1 );
			$url = saj_trade_url( $t );
			$inner = '<i>' . saj_icon( $t['icon'] ) . '</i><div><b>' . esc_html( $t['name'] ) . '</b><span class="more">' . esc_html( $t['link'] ) . ' ' . saj_icon( 'arrow' ) . '</span></div>';
			if ( saj_link_ok( $url ) ) $out .= '<a class="trade rv' . $d . '" href="' . esc_url( saj_url( $url ) ) . '">' . $inner . '</a>';
			else $out .= '<div class="trade rv' . $d . '">' . $inner . '</div>';
		}
		return $out . '</div>';
	}

	private static function art_card( $p, $kicker = '' ) {
		$ex = get_the_excerpt( $p );
		return '<a class="art rv" href="' . esc_url( get_permalink( $p ) ) . '">' . ( $kicker ? '<span class="k">' . esc_html( $kicker ) . '</span>' : '' ) . '<h3>' . esc_html( get_the_title( $p ) ) . '</h3><p>' . esc_html( wp_trim_words( $ex, 24 ) ) . '</p><span class="more">Read the article ' . saj_icon( 'arrow' ) . '</span></a>';
	}

	/* Published articles for one trade. Prints nothing if none are live yet. */
	public static function articles( $atts ) {
		$a = shortcode_atts( array( 'trade' => '', 'limit' => 3, 'title' => '', 'kicker' => 'Guides for you', 'lede' => '' ), $atts );
		$args = array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => (int) $a['limit'], 'meta_key' => '_saj_article', 'orderby' => 'date', 'order' => 'DESC' );
		if ( $a['trade'] ) $args['meta_query'] = array( array( 'key' => '_saj_trade', 'value' => sanitize_key( $a['trade'] ) ) );
		$posts = get_posts( $args );
		if ( ! $posts ) return '';
		$trades = saj_trades();
		$out = '<section class="sec sec--tight cream"><div class="wrap"><div class="sec-head"><span class="eyebrow rv">' . esc_html( $a['kicker'] ) . '</span>';
		if ( $a['title'] ) $out .= '<h2 class="rv d1">' . esc_html( $a['title'] ) . '</h2>';
		if ( $a['lede'] ) $out .= '<p class="rv d2">' . esc_html( $a['lede'] ) . '</p>';
		$out .= '</div><div class="arts">';
		foreach ( $posts as $p ) {
			$tk = get_post_meta( $p->ID, '_saj_trade', true );
			$out .= self::art_card( $p, isset( $trades[ $tk ] ) ? $trades[ $tk ]['name'] : '' );
		}
		return $out . '</div></div></section>';
	}

	/* Articles library page, grouped by trade. */
	public static function all_articles() {
		$out = ''; $any = false;
		$g = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 12, 'meta_key' => '_saj_trade', 'meta_value' => 'growth' ) );
		if ( $g ) {
			$any = true;
			$out .= '<div class="art-group"><h2 class="rv">Growing any home service business</h2><div class="arts">';
			foreach ( $g as $p ) $out .= self::art_card( $p );
			$out .= '</div></div>';
		}
		foreach ( saj_trades() as $key => $t ) {
			$posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 12, 'meta_key' => '_saj_trade', 'meta_value' => $key ) );
			if ( ! $posts ) continue;
			$any = true;
			$url = saj_trade_url( $t );
			$out .= '<div class="art-group"><h2 class="rv">' . esc_html( $t['name'] ) . ( saj_link_ok( $url ) ? '<a href="' . esc_url( saj_url( $url ) ) . '">' . esc_html( $t['link'] ) . ' &rarr;</a>' : '' ) . '</h2><div class="arts">';
			foreach ( $posts as $p ) $out .= self::art_card( $p );
			$out .= '</div></div>';
		}
		if ( ! $any ) $out = '<p class="note">New guides are published every week. Check back soon.</p>';
		return $out;
	}

	public static function faq( $atts, $content = '' ) {
		self::$q = array();
		do_shortcode( self::clean( $content ) );
		SAJ_Template::$faq = array_merge( SAJ_Template::$faq, self::$q );
		$out = '<div class="faq">';
		foreach ( self::$q as $i => $q ) {
			$out .= '<div class="qa rv"><button class="qa__q" type="button" aria-expanded="false">' . esc_html( $q[0] ) . '<i aria-hidden="true"></i></button><div class="qa__a"><div><p>' . wp_kses_post( $q[1] ) . '</p></div></div></div>';
		}
		return $out . '</div>';
	}
	public static function q( $atts, $content = '' ) {
		$a = shortcode_atts( array( 'q' => '' ), $atts );
		self::$q[] = array( $a['q'], self::clean( $content ) );
		return '';
	}

	/* Breadcrumbs plus BreadcrumbList schema. */
	public static function crumbs( $atts ) {
		$a = shortcode_atts( array( 'parent' => '', 'parent_url' => '', 'current' => '' ), $atts );
		$list = array( array( 'Home', '/' ) );
		if ( $a['parent'] ) $list[] = array( $a['parent'], $a['parent_url'] );
		$list[] = array( $a['current'] ? $a['current'] : get_the_title(), (string) wp_parse_url( get_permalink(), PHP_URL_PATH ) );
		SAJ_Template::$crumbs = $list;
		$out = '<ol class="crumbs rv">';
		$last = count( $list ) - 1;
		foreach ( $list as $k => $c ) {
			$out .= '<li>' . ( $k < $last && saj_link_ok( $c[1] ) ? '<a href="' . esc_url( saj_url( $c[1] ) ) . '">' . esc_html( $c[0] ) . '</a>' : '<span aria-current="page">' . esc_html( $c[0] ) . '</span>' ) . '</li>';
		}
		return $out . '</ol>';
	}
}
