<?php
/**
 * Plugin Name: SAJMedia Site
 * Description: SAJMedia website: homepage, four category hubs mirroring the Google Business Profile, 19 service pages, redirects from old pages, daily article publishing and live Google rating. Adds the "SAJMedia Design (full page)" template.
 * Version: 2.5.8
 * Author:      SAJMedia
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License:     GPL-2.0+
 */

defined( 'ABSPATH' ) || exit;

define( 'SAJ_VER', '2.5.8' );
define( 'SAJ_FILE', __FILE__ );
define( 'SAJ_DIR', plugin_dir_path( __FILE__ ) );
define( 'SAJ_URL', plugin_dir_url( __FILE__ ) );
define( 'SAJ_TEMPLATE', 'saj-page.php' );

/* ───────── Settings ───────── */
function saj_defaults() {
	return array(
		'phone'         => '',
		'email'         => 'sajmediaco@gmail.com',
		'hours'         => '7:00 am to 5:00 pm',
		'days'          => 'Monday to Friday',
		'book_url'      => '/call/',
		'pricing_url'   => '/pricing/',
		'calc_url'      => '/revenue-calculator/',
		'hub_url'       => '/home-service-marketing/',
		'rra_url'       => '/revenue-leak-check/',
		'redirects_on'  => 1,
		'founder_photo' => '',
		'linkedin'      => '',
		'facebook'      => '',
		'logo_mode'     => 'auto',
		'logo_url'      => '',
		'logo_h'        => 52,
		'dequeue_theme' => 1,
		'old_links'     => 1,
		'article_cta'   => 1,
		'noindex'       => array(),
		'review_count'  => 0,
		'review_rating' => '',
		'gplaces_key'   => '',
		'place_id'      => '',
		'pub_on'        => 1,
		'pub_hour'      => 9,
		'gbp_on'        => 1,
		'gbp_day'       => 5,
		'gbp_hour'      => 9,
		'gbp_send'      => 'auto',
		'riq_site'      => '3rev4a2rn688',
		'riq_src'       => 'https://mytownscore.com/t.js',
	);
}
function saj_settings() {
	static $s = null;
	if ( null === $s ) {
		$saved = get_option( 'saj_settings', array() );
		$s     = wp_parse_args( is_array( $saved ) ? $saved : array(), saj_defaults() );
	}
	return $s;
}
function saj_opt( $key ) {
	$s = saj_settings();
	return isset( $s[ $key ] ) ? $s[ $key ] : '';
}
function saj_phone() { return trim( (string) saj_opt( 'phone' ) ); }
function saj_tel() {
	$d = preg_replace( '/\D+/', '', saj_phone() );
	return $d ? 'tel:' . ( strlen( $d ) === 10 ? '+1' . $d : '+' . $d ) : '';
}
function saj_url( $path ) {
	if ( preg_match( '#^(https?:|tel:|mailto:|\#)#', $path ) ) return $path;
	return home_url( '/' . ltrim( $path, '/' ) );
}

/* RevenueIQ website tracker (visits, phone taps, form sends) on every front end page.
   Mandatory on every site SAJMedia builds. Logged in editors are skipped so your own visits do not count. */
add_action( 'wp_footer', 'saj_revenueiq_tracker', 99 );

/* SiteGround Speed Optimizer's "Combine JavaScript" folds the tracker into its combined file, where it can no
   longer find its own site key, so no visit is ever counted. Keep TownScore's tracker out of the combined file. */
add_filter( 'sgo_javascript_combine_excluded_external_paths', function ( $paths ) {
	$paths   = (array) $paths;
	$paths[] = 'mytownscore.com';
	return array_values( array_unique( $paths ) );
} );

/* The site key also goes in a meta tag, which speed plugins never combine, so the tracker can always find it. */
add_action( 'wp_head', function () {
	if ( is_admin() || current_user_can( 'edit_posts' ) ) return;
	$raw = (string) saj_opt( 'riq_site' );
	$key = preg_match( '/data-site\s*=\s*["\']?([A-Za-z0-9_-]+)/', $raw, $m ) ? $m[1] : preg_replace( '/[^A-Za-z0-9_-]/', '', $raw );
	if ( $key ) echo '<meta name="townscore-site" content="' . esc_attr( $key ) . '">' . "\n";
}, 2 );

/* 2.3.2: pasting the whole tracker line in 2.3.1 and earlier saved an empty key, which switched the tracker off.
   Put SAJMedia's key back once. Anyone can still clear it on purpose afterwards. */
add_action( 'init', function () {
	if ( get_option( 'saj_riq_fix_232' ) ) return;
	update_option( 'saj_riq_fix_232', 1, false );
	$s = get_option( 'saj_settings', array() );
	if ( is_array( $s ) && isset( $s['riq_site'] ) && '' === trim( (string) $s['riq_site'] ) ) {
		$s['riq_site'] = saj_defaults()['riq_site'];
		if ( empty( $s['riq_src'] ) ) $s['riq_src'] = 'https://mytownscore.com/t.js';
		update_option( 'saj_settings', $s );
		if ( function_exists( 'sg_cachepress_purge_cache' ) ) sg_cachepress_purge_cache();
	}
} );

/* 2.5.0: the free revenue leak check (TownScore's leak.js) on /revenue-leak-check/ only. Its buttons go to the booking page. */
add_action( 'wp_footer', 'saj_leak_check_scripts', 20 );
function saj_leak_check_scripts() {
	if ( is_admin() || ! is_singular( 'page' ) || 'leakcheck' !== get_post_meta( get_the_ID(), '_saj_page', true ) ) return;
	$base = untrailingslashit( (string) apply_filters( 'saj_townscore_url', 'https://mytownscore.com' ) );
	echo "\n" . '<script src="' . esc_url( $base . '/bizpick.js' ) . '" defer></script>'; // phpcs:ignore
	echo "\n" . '<script src="' . esc_url( $base . '/leak.js' ) . '" data-api="' . esc_url( $base ) . '" data-book="' . esc_url( saj_url( saj_opt( 'book_url' ) ) ) . '" data-book-label="Get my Revenue Recovery Plan" data-map-label="Talk through my results" data-source="sajmedia" defer></script>' . "\n"; // phpcs:ignore
}

/* 2.5.0: the main button used to open the Revenue Recovery Analysis page. Point a saved old address at the leak check once. */
add_action( 'init', function () {
	if ( get_option( 'saj_rra_fix_250' ) ) return;
	update_option( 'saj_rra_fix_250', 1, false );
	$s = get_option( 'saj_settings', array() );
	if ( is_array( $s ) && isset( $s['rra_url'] ) && false !== strpos( (string) $s['rra_url'], 'revenue-recovery-analysis' ) ) {
		$s['rra_url'] = '/revenue-leak-check/';
		update_option( 'saj_settings', $s );
	}
} );

/* Favicon and phone home screen icon (the S mark) when WordPress has no Site Icon set. */
add_action( 'wp_head', function () {
	if ( has_site_icon() ) return;
	echo '<link rel="icon" type="image/png" href="' . esc_url( SAJ_URL . 'assets/favicon.png' ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( SAJ_URL . 'assets/apple-touch-icon.png' ) . '">' . "\n";
}, 3 );
function saj_revenueiq_tracker() {
	if ( is_admin() || current_user_can( 'edit_posts' ) ) return;
	$raw = (string) saj_opt( 'riq_site' );
	// Accept the whole script tag too: take the key out of data-site="...".
	if ( preg_match( '/data-site\s*=\s*["\']?([A-Za-z0-9_-]+)/', $raw, $mm ) ) $raw = $mm[1];
	$key = preg_replace( '/[^A-Za-z0-9_-]/', '', $raw );
	$src = esc_url( (string) saj_opt( 'riq_src' ) );
	if ( ! $key || ! $src ) return;
	echo "\n" . '<script src="' . $src . '" data-site="' . esc_attr( $key ) . '" defer></script>' . "\n"; // phpcs:ignore
}

/* Booking page: every booking and form sent there also lands in the TownScore leads inbox.
   Calendly bookings send the invitee link, and TownScore looks up the name and email with your Calendly token.
   Any other form on the page (not our own forms, which already send their leads) is copied as it is sent. */
add_action( 'wp_footer', 'saj_booking_capture', 98 );
function saj_booking_capture() {
	if ( is_admin() ) return;
	$book = (string) wp_parse_url( saj_url( saj_opt( 'book_url' ) ), PHP_URL_PATH );
	$here = (string) wp_parse_url( home_url( add_query_arg( array() ) ), PHP_URL_PATH );
	if ( ! $book || untrailingslashit( $book ) !== untrailingslashit( $here ) ) return;
	$api = esc_url( untrailingslashit( (string) apply_filters( 'saj_townscore_url', 'https://mytownscore.com' ) ) . '/ops-api/' );
	?>
<script>
(function () {
  var API = <?php echo wp_json_encode( $api ); ?>, sent = {};
  function send(path, data) {
    var body = JSON.stringify(data), url = API + path;
    if (sent[url + body]) return; sent[url + body] = 1;
    try { if (navigator.sendBeacon && navigator.sendBeacon(url, new Blob([body], { type: 'text/plain' }))) return; } catch (e) {}
    try { fetch(url, { method: 'POST', body: body, keepalive: true, mode: 'no-cors' }); } catch (e) {}
  }
  window.addEventListener('message', function (e) {
    if (!/calendly\.com$/.test((function () { try { return new URL(e.origin).hostname; } catch (x) { return ''; } })())) return;
    var d = e.data || {};
    if (d.event === 'calendly.event_scheduled' && d.payload && d.payload.invitee) send('lead/calendly', { invitee: d.payload.invitee.uri, event: d.payload.event && d.payload.event.uri, page: location.href });
  });
  document.addEventListener('submit', function (e) {
    var f = e.target; if (!f || !f.querySelector || f.querySelector('[name="saj_type"]') || f.getAttribute('role') === 'search') return;
    var get = function (re, type, not) { var els = f.querySelectorAll('input,textarea,select'); for (var i = 0; i < els.length; i++) { var el = els[i], n = (el.name || el.id || '') + ' ' + (el.getAttribute('placeholder') || '') + ' ' + (el.getAttribute('autocomplete') || ''); if (el.type === 'hidden' || el.type === 'password') continue; if (not && not.test(n)) continue; if ((type && el.type === type) || re.test(n)) { if (el.value) return el.value; } } return ''; };
    var email = get(/e-?mail/i, 'email'), phone = get(/phone|tel/i, 'tel');
    if (!email && !phone) return;
    var msg = ''; f.querySelectorAll('textarea').forEach(function (t) { if (t.value) msg += t.value + '\n'; });
    send('lead', { source: 'book', name: get(/name|first|last/i, '', /business|company|organi|user|e-?mail/i).slice(0, 120), email: email, phone: phone, business: get(/business|company|organi/i), website: get(/website|url|site/i), message: msg.slice(0, 2000), summary: 'Booking page form on ' + location.hostname, link: location.href });
  }, true);
})();
</script>
	<?php
}

/* Page registry (install source for pages) */
function saj_registry() {
	static $r = null;
	if ( null === $r ) $r = include SAJ_DIR . 'content/pages.php';
	return $r;
}
/* Trade data (shared by trade pages, hub, homepage grid and articles) */
function saj_trades() {
	static $t = null;
	if ( null === $t ) $t = include SAJ_DIR . 'content/trades.php';
	return $t;
}
/* Trade name for use inside a sentence (HVAC stays capitalized). */
function saj_trade_lc( $key ) {
	$t = saj_trades();
	if ( ! isset( $t[ $key ] ) ) return '';
	return 'hvac' === $key ? 'HVAC' : strtolower( $t[ $key ]['name'] );
}
/* Page and menu title for a trade, e.g. "Window and Siding Marketing". */
/* Towns in the service area, used on the homepage, Locations page and schema. */
function saj_towns() {
	return array( 'Sioux Falls', 'Brandon', 'Harrisburg', 'Tea', 'Hartford', 'Dell Rapids', 'Canton', 'Lennox', 'Crooks', 'Baltic', 'Renner', 'Worthing' );
}
/* Trade pages live under the Home Service Marketing hub (v2.0). */
function saj_trade_url( $t ) {
	return '/home-service-marketing/' . $t['slug'] . '/';
}
function saj_trade_title( $t ) {
	$map = array( 'cleaning-business-marketing' => 'Cleaning Business Marketing', 'painting-contractor-marketing' => 'Painting Contractor Marketing', 'drain-cleaning-marketing' => 'Drain Cleaning Marketing', 'plumber-marketing' => 'Plumber Marketing', 'electrician-marketing' => 'Electrician Marketing', 'garage-door-marketing' => 'Garage Door Marketing', 'window-and-siding-marketing' => 'Window and Siding Marketing', 'landscaping-and-lawn-care-marketing' => 'Landscaping and Lawn Care Marketing' );
	if ( isset( $map[ $t['slug'] ] ) ) return $map[ $t['slug'] ];
	return str_replace( array( 'Hvac', ' And ' ), array( 'HVAC', ' and ' ), ucwords( $t['name'] ) ) . ' Marketing';
}
/* Article registry */
function saj_articles() {
	static $a = null;
	if ( null === $a ) {
		$a = array();
		foreach ( glob( SAJ_DIR . 'content/articles/*.php' ) as $f ) {
			$list = include $f;
			if ( is_array( $list ) ) $a = array_merge( $a, $list );
		}
	}
	return $a;
}

/*
 * A link is shown as a link only if the address is the homepage, an anchor,
 * an outside address, or a published page or post on this site. Anything else
 * renders as plain text for visitors, so staged publishing never creates a 404.
 * Editors still see links so previews look complete.
 */
function saj_link_ok( $url ) {
	static $cache = array();
	if ( isset( $cache[ $url ] ) ) return $cache[ $url ];
	if ( preg_match( '#^(https?:|tel:|mailto:|\#)#', $url ) && 0 !== strpos( $url, home_url() ) ) return $cache[ $url ] = true;
	$path = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
	$home_path = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
	if ( $home_path && 0 === strpos( $path, $home_path ) ) $path = trim( substr( $path, strlen( $home_path ) ), '/' );
	if ( '' === $path ) return $cache[ $url ] = true;
	$ok   = false;
	$page = get_page_by_path( $path );
	if ( $page && 'publish' === $page->post_status ) $ok = true;
	if ( ! $ok ) {
		$posts = get_posts( array( 'name' => basename( $path ), 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( $posts ) $ok = true;
	}
	if ( ! $ok ) $ok = current_user_can( 'edit_pages' );
	return $cache[ $url ] = $ok;
}

/* ───────── Icons (24px line icons) ───────── */
function saj_icon( $name ) {
	$p = array(
		'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'down'   => '<path d="M6 9l6 6 6-6"/>',
		'phone'  => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
		'check'  => '<path d="M5 12l5 5 9-10"/>',
		'shield' => '<path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
		'ring'   => '<path d="M15.5 3.5a7 7 0 0 1 5 5M15 7.5a3 3 0 0 1 1.5 1.5"/><path d="M21 16.4v2.6a2 2 0 0 1-2.2 2A18 18 0 0 1 3 5.2 2 2 0 0 1 5 3h2.6a2 2 0 0 1 2 1.6c.1.9.4 1.8.7 2.6a2 2 0 0 1-.5 2l-1.1 1.1a15 15 0 0 0 5.6 5.6l1.1-1.1a2 2 0 0 1 2-.5c.8.3 1.7.6 2.6.7a2 2 0 0 1 1.6 2z"/>',
		'cycle'  => '<path d="M20 11a8 8 0 0 0-14.3-4.9L4 8M4 3v5h5M4 13a8 8 0 0 0 14.3 4.9L20 16M20 21v-5h-5"/>',
		'x'      => '<path d="M6 6l12 12M18 6L6 18"/>',
		'pin'    => '<path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.6"/>',
		'star'   => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
		'globe'  => '<rect x="3" y="4" width="18" height="14" rx="2.5"/><path d="M3 8.5h18M8 21h8M12 18v3"/>',
		'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
		'clock'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M3.5 6.5l8.5 6.5 8.5-6.5"/>',
		'map'    => '<path d="M9 4 3 6v14l6-2 6 2 6-2V4l-6 2zM9 4v14M15 6v14"/>',
		'chat'   => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
		'doc'    => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/>',
		'link'   => '<path d="M10 14a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1M14 10a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1"/>',
		'hvac'   => '<path d="M12 3v18M4.2 7.5l15.6 9M4.2 16.5l15.6-9M9.5 4.5 12 6.5l2.5-2M9.5 19.5 12 17.5l2.5 2"/>',
		'pipe'   => '<path d="M4 4h6v6h6a4 4 0 0 1 4 4v6M4 4v6M14 20h8"/>',
		'bolt'   => '<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>',
		'roof'   => '<path d="M2 12 12 4l10 8M5 10v10h14V10M10 20v-5h4v5"/>',
		'leaf'   => '<path d="M5 21c0-9 5-15 15-16-1 10-7 15-15 16zM5 21l8-8"/>',
		'spark'  => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8zM19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8z"/>',
		'bug'    => '<rect x="7" y="7" width="10" height="13" rx="5"/><path d="M12 7V4M9 4l1.5 2M15 4l-1.5 2M3 11h4M17 11h4M3 17h4M17 17h4"/>',
		'brush'  => '<rect x="3" y="3" width="15" height="6" rx="1.5"/><path d="M18 6h3v5h-9v3M10 14h4v7h-4z"/>',
		'window' => '<rect x="4" y="3" width="16" height="18" rx="1.5"/><path d="M12 3v18M4 12h16"/>',
		'floor'  => '<path d="M3 6h8v6H3zM11 6h10v6H11zM3 12h12v6H3zM15 12h6v6h-6z"/>',
		'garage' => '<path d="M3 21V9l9-5 9 5v12M7 21v-9h10v9M7 15h10M7 18h10"/>',
		'drop'   => '<path d="M12 3s7 7.5 7 12a7 7 0 0 1-14 0c0-4.5 7-12 7-12z"/>',
	);
	$inner = isset( $p[ $name ] ) ? $p[ $name ] : $p['arrow'];
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $inner . '</svg>';
}

require_once SAJ_DIR . 'includes/class-saj-seo.php';
require_once SAJ_DIR . 'includes/class-saj-reviews.php';
require_once SAJ_DIR . 'includes/class-saj-template.php';
require_once SAJ_DIR . 'includes/class-saj-shortcodes.php';
require_once SAJ_DIR . 'includes/class-saj-blocks.php';
require_once SAJ_DIR . 'includes/class-saj-publisher.php';
require_once SAJ_DIR . 'includes/class-saj-installer.php';
require_once SAJ_DIR . 'includes/class-saj-leads.php';
require_once SAJ_DIR . 'includes/class-saj-gbp.php';
require_once SAJ_DIR . 'includes/class-saj-menu.php';
require_once SAJ_DIR . 'includes/class-saj-admin.php';
require_once SAJ_DIR . 'includes/class-saj-redirects.php';
require_once SAJ_DIR . 'includes/class-saj-ai.php';
require_once SAJ_DIR . 'includes/class-saj-cleanup.php';

SAJ_SEO::init();
SAJ_Reviews::init();
SAJ_Template::init();
SAJ_Shortcodes::init();
SAJ_Blocks::init();
SAJ_Publisher::init();
SAJ_Leads::init();
SAJ_GBP::init();
SAJ_Menu::init();
SAJ_Redirects::init();
SAJ_AI::init();
SAJ_Cleanup::init();
if ( is_admin() ) SAJ_Admin::init();

/* 2.5.1: five approved FAQs on the homepage, the four category pages and the five town pages.
   Added when the page is shown, right before the closing call to action, in the same style as the
   service page FAQs. [saj_faq] also adds them to the FAQPage schema. Nothing saved in WordPress changes,
   and a page that already has its own FAQ section is left alone. */
function saj_page_faq_key() {
	if ( ! is_singular( 'page' ) || ! in_the_loop() || ! is_main_query() || get_the_ID() !== get_queried_object_id() ) return '';
	if ( is_front_page() ) return 'home';
	return (string) get_post_meta( get_the_ID(), '_saj_page', true );
}
add_filter( 'the_content', function ( $html ) {
	static $list = null;
	$key = saj_page_faq_key();
	if ( '' === $key || false !== strpos( $html, '[saj_faq]' ) || false !== strpos( $html, 'class="z-faq"' ) ) return $html;
	if ( null === $list ) $list = include SAJ_DIR . 'content/faqs.php';
	if ( empty( $list[ $key ] ) ) return $html;
	$f   = $list[ $key ];
	$sec = '<section class="z-faq"><div class="wrap"><div class="z-faq-h"><h2>' . esc_html( $f['title'] ) . '</h2><a class="btn btn-line" href="{book}">Get my Revenue Recovery Plan</a></div><div>[saj_faq]';
	foreach ( $f['faqs'] as $q ) $sec .= '[saj_q q="' . esc_attr( $q[0] ) . '"]' . esc_html( $q[1] ) . '[/saj_q]';
	$sec .= '[/saj_faq]</div></div></section>';
	foreach ( array( '<section class="z-cta">', '<section class="v2-band">', '<section class="sec dark v2-close"' ) as $at ) {
		$pos = strrpos( $html, $at );
		if ( false !== $pos ) return substr( $html, 0, $pos ) . $sec . substr( $html, $pos );
	}
	return $html . $sec;
}, 9 );

/* 2.5.1: old posts and removed pages redirected under the keyword map Francis approved on December 14, 2026.
   They compete with a service page, are off plan, or no longer exist. Posts stay in WordPress but
   redirect (301) and drop out of the sitemaps. The redirect only turns on when its target is live. */
function saj_redirects_251() {
	return array(
		'local-seo-in-sioux-falls-how-businesses-actually-win-google'                   => '/internet-marketing-service/local-seo/',
		'everything-you-need-to-know-about-local-seo'                                   => '/internet-marketing-service/local-seo/',
		'how-to-master-home-services-marketing-in-sioux-falls'                          => '/home-service-marketing/',
		'sioux-falls-web-design-that-works'                                             => '/website-designer/',
		'why-old-school-seo-isnt-enough-anymore'                                        => '/ai-seo-shift/',
		'why-social-proof-matters-and-how-to-harness-its-power-for-maximum-impact'      => '/ways-to-use-social-proof-statistics-boost-revneue/',
		'how-sioux-falls-small-businesses-can-dominate-local-marketing'                 => '/',
		'the-one-marketing-strategy-you-cant-ignore-in-2025'                            => '/blog/',
		'the-real-estate-marketing-shift-thats-separating-top-agents-from-the-rest'     => '/blog/',
		'how-to-market-your-holistic-health-practice'                                   => '/blog/',
		'why-biological-dentists-partner-with-sajmedia'                                 => '/blog/',
		'local-marketing-playbook-for-professional-services-in-sioux-falls'             => '/blog/',
		'how-to-grow-your-business-with-the-power-of-reciprocity'                       => '/blog/',
		// removed pages still getting visits in December 2026
		'marketing-for-home-watch-companies'                                            => '/home-service-marketing/',
		'what-is-positioning'                                                           => '/blog/',
		'wordpress-website-maintenance-services'                                        => '/website-designer/website-hosting-and-care/',
	);
}
add_filter( 'saj_redirect_map', function ( $map ) {
	foreach ( saj_redirects_251() as $old => $new ) if ( ! isset( $map[ $old ] ) ) $map[ $old ] = $new;
	return $map;
} );
function saj_redirected_post_ids( $ids = array() ) {
	static $found = null;
	if ( null === $found ) {
		$found = array();
		foreach ( saj_redirects_251() as $old => $new ) {
			if ( ! saj_link_ok( $new ) ) continue;
			$p = get_posts( array( 'name' => $old, 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ) );
			if ( $p ) $found[] = (int) $p[0];
		}
	}
	return array_values( array_unique( array_merge( array_map( 'intval', (array) $ids ), $found ) ) );
}
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', 'saj_redirected_post_ids' );
add_filter( 'rank_math/sitemap/posts_to_exclude', 'saj_redirected_post_ids' );
add_filter( 'aioseo_sitemap_exclude_posts', 'saj_redirected_post_ids' );
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $type ) {
	if ( 'post' === $type ) $args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), saj_redirected_post_ids() );
	return $args;
}, 10, 2 );

register_deactivation_hook( __FILE__, function () {
	wp_clear_scheduled_hook( SAJ_Reviews::HOOK );
	wp_clear_scheduled_hook( SAJ_Publisher::HOOK );
} );

/* 2.5.4: the downtown Sioux Falls article (TownScore schedules it for Dec 19, 2026) is linked from the
   Home Service Marketing and Internet Marketing Service hubs, right above their FAQs, once it is published.
   Until then nothing shows. */
function saj_downtown_article() {
	static $url = null;
	if ( null !== $url ) return $url;
	$url = '';
	$ids = get_posts( array( 'name' => 'downtown-sioux-falls-marketing', 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( ! $ids ) $ids = get_posts( array( 's' => 'Downtown Sioux Falls Marketing That Gets You Found', 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( $ids ) $url = get_permalink( $ids[0] );
	return $url;
}
add_filter( 'the_content', function ( $html ) {
	if ( ! in_array( saj_page_faq_key(), array( 'hub', 'hub-im' ), true ) ) return $html;
	$url = saj_downtown_article();
	if ( ! $url || false !== strpos( $html, $url ) ) return $html;
	$box = '<section class="sec saj-read"><div class="wrap"><p><strong>Marketing downtown?</strong> Read our guide, <a href="' . esc_url( $url ) . '">Downtown Sioux Falls Marketing That Gets You Found Block by Block</a>.</p></div></section>';
	$pos = strpos( $html, '<section class="z-faq">' );
	return false !== $pos ? substr( $html, 0, $pos ) . $box . substr( $html, $pos ) : $html . $box;
}, 10 );
