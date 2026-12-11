<?php
defined( 'ABSPATH' ) || exit;

/**
 * Small blocks added to pages that keep the theme's design:
 * 1. "Marketing for your trade" links at the end of the existing service pages,
 *    so the old pages pass visitors (and link value) to the new industry pages.
 * 2. A call to action at the end of every SAJMedia article.
 */
class SAJ_Blocks {

	public static function old_pages() {
		return array(
			'internet-marketing-sioux-falls', 'digital-marketing-sioux-falls', 'marketing-services', 'local-seo-services',
			'google-business-profile-optimization-sioux-falls', 'google-reviews', 'business-citation-sioux-falls',
			'marketing-consulting', 'sioux-falls-website-services', 'local-starter-website-package', 'local-pro-website-package', 'pricing',
		);
	}

	public static function init() {
		add_filter( 'the_content', array( __CLASS__, 'append' ), 20 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ), 30 );
		add_filter( 'post_thumbnail_html', array( __CLASS__, 'thumb' ), 10, 2 );
	}

	/* The header image is already at the top of the article, so the theme's
	   featured image is hidden on that article's own page (it still shows in
	   cards, feeds and link previews). */
	public static function thumb( $html, $post_id ) {
		if ( is_singular() && (int) $post_id === (int) get_queried_object_id() && get_post_meta( $post_id, '_saj_hide_thumb', true ) ) return '';
		return $html;
	}

	private static function where() {
		if ( is_admin() || ! is_singular() || SAJ_Template::is_saj() ) return '';
		$p = get_queried_object();
		if ( ! $p ) return '';
		if ( 'page' === $p->post_type && saj_opt( 'old_links' ) && in_array( $p->post_name, self::old_pages(), true ) ) return 'old';
		if ( 'post' === $p->post_type && saj_opt( 'article_cta' ) && get_post_meta( $p->ID, '_saj_article', true ) ) return 'article';
		return '';
	}

	public static function assets() {
		if ( ! self::where() ) return;
		wp_enqueue_style( 'saj-blocks', SAJ_URL . 'assets/saj-blocks.css', array(), SAJ_VER );
	}

	public static function append( $html ) {
		if ( ! in_the_loop() || ! is_main_query() ) return $html;
		$w = self::where();
		if ( 'old' === $w ) return $html . self::trade_links();
		if ( 'article' === $w ) return $html . self::article_cta();
		return $html;
	}

	private static function trade_links() {
		$tiles = '';
		foreach ( saj_trades() as $t ) {
			$url = saj_trade_url( $t );
			if ( ! saj_link_ok( $url ) ) continue;
			$tiles .= '<a class="saj-blk__t" href="' . esc_url( saj_url( $url ) ) . '"><i>' . saj_icon( $t['icon'] ) . '</i><span>' . esc_html( $t['name'] ) . '</span></a>';
		}
		if ( ! $tiles ) return '';
		$hub = saj_opt( 'hub_url' );
		return '<aside class="saj-blk" aria-label="Marketing by industry"><div class="saj-blk__head"><span class="saj-blk__k">Industries we serve</span><h2>Marketing built for your trade</h2><p>See how we market companies like yours, the searches we target and the Google Business Profile setup we use.</p></div><div class="saj-blk__grid">' . $tiles . '</div>'
			. ( saj_link_ok( $hub ) ? '<a class="saj-blk__all" href="' . esc_url( saj_url( $hub ) ) . '">See all home service industries &rarr;</a>' : '' ) . '</aside>';
	}

	private static function article_cta() {
		$id    = get_the_ID();
		$key   = get_post_meta( $id, '_saj_trade', true );
		$t     = saj_trades();
		$trade = isset( $t[ $key ] ) ? $t[ $key ] : null;
		$title = $trade ? 'Want more ' . saj_trade_lc( $key ) . ' calls from Google?' : 'Want more calls from Google?';
		$out   = '<aside class="saj-blk saj-blk--cta"><span class="saj-blk__k">Free Revenue Recovery Analysis</span><h2>' . esc_html( $title ) . '</h2><p>The free version scores your visibility, reviews, authority and repeat customers and shows your biggest revenue leak, usually within 24 hours.</p><div class="saj-blk__btns"><a class="saj-blk__btn" href="' . esc_url( saj_url( saj_opt( 'rra_url' ) ) ) . '">Find my revenue leaks</a><a class="saj-blk__link" href="' . esc_url( saj_url( saj_opt( 'book_url' ) ) ) . '">Book a no-pressure call</a>';
		if ( $trade && saj_link_ok( saj_trade_url( $trade ) ) ) $out .= '<a class="saj-blk__link" href="' . esc_url( saj_url( saj_trade_url( $trade ) ) ) . '">' . esc_html( saj_trade_title( $trade ) ) . ' &rarr;</a>';
		return $out . '</div></aside>';
	}
}
