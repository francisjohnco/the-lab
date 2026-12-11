<?php
defined( 'ABSPATH' ) || exit;
/*
 * Version 2.0 page builders. Every word comes from the approved LAB Writer copy
 * in content/copy.json (generated from resources/copy.md and service-pages).
 */

function saj_copy() {
	static $c = null;
	if ( null === $c ) $c = json_decode( (string) file_get_contents( SAJ_DIR . 'content/copy.json' ), true );
	return $c;
}

function saj_p( $list ) {
	$o = '';
	foreach ( (array) $list as $p ) $o .= '<p>' . esc_html( $p ) . '</p>';
	return $o;
}

/* Two buttons used everywhere: the free analysis first, then the call. */
function saj_v2_btns( $dark = true, $rra_href = '{rra}' ) {
	return '<div class="hero-btns rv d3"><a class="btn btn-primary" href="' . $rra_href . '">Get my free Revenue Recovery Analysis ' . saj_icon( 'arrow' ) . '</a><a class="btn ' . ( $dark ? 'btn-ghost' : 'btn-line' ) . '" href="{book}">Book a no-pressure call</a></div>';
}

/* Closing band on hub and service pages. Uses approved Revenue Recovery wording. */
function saj_v2_cta() {
	return '<section class="v2-cta"><div class="wrap rv"><h2>Start with a free Revenue Recovery Analysis</h2><p>The free version scores your visibility, reviews, authority and repeat customers and shows your biggest revenue leak, usually within 24 hours.</p>' . saj_v2_btns( false ) . '</div></section>';
}

/* Silo map: which pages belong to which hub. */
function saj_v2_silos() {
	$trades = array();
	foreach ( saj_trades() as $k => $t ) $trades[] = 'trade-' . $k;
	return array(
		'hub'    => $trades,
		'hub-im' => array( 'svc-local-seo', 'svc-gbp', 'svc-reviews', 'svc-citations' ),
		'hub-web'=> array( 'svc-cwd', 'svc-hosting' ),
		'hub-mc' => array( 'rra' ),
	);
}
function saj_v2_svc_copy_key( $key ) {
	return 0 === strpos( $key, 'trade-' ) ? substr( $key, 6 ) : ( 'rra' === $key ? 'rra' : substr( $key, 4 ) );
}

/* ───────── Homepage ───────── */
function saj_v2_home() {
	$c  = saj_copy();
	$i  = function ( $n ) { return saj_icon( $n ); };
	$hd = $c['home_desc'];
	$hubs = array(
		'Marketing agency'          => array( '{hub}', 'Home service marketing' ),
		'Internet marketing service'=> array( '/internet-marketing-service/', 'Internet marketing' ),
		'Website designer'          => array( '/website-designer/', 'Website design' ),
		'Marketing consultant'      => array( '/marketing-consultant/', 'Marketing consulting' ),
	);

	$h  = '<section class="hero v2-hero"><div class="wrap"><div>';
	$h .= '<p class="chip rv">Know what\'s worth paying for.</p>';
	$h .= '<h1 class="v2-h1 rv d1">Marketing agency</h1>';
	$h .= '<p class="display rv d1">You shouldn\'t keep paying for marketing that <em>doesn\'t make your phone ring.</em></p>';
	$h .= '<ul class="v2-where rv d2"><li>' . $i( 'pin' ) . 'Located in Sioux Falls, South Dakota</li><li>' . $i( 'arrow' ) . 'Serving Sioux Falls to Brandon, Harrisburg and Tea</li></ul>';
	$h .= saj_v2_btns( true );
	$h .= '</div>';
	$h .= '<div class="visual rv d2" aria-hidden="true"><div class="phone"><div class="screen">
<div class="s-top"><div class="s-search">' . $i( 'search' ) . 'furnace repair near me</div></div>
<div class="s-map"><span class="pin" style="left:22%;top:52%"></span><span class="pin" style="left:68%;top:28%"></span><span class="pin me" style="left:44%;top:30%"></span><span class="pin" style="left:80%;top:62%"></span></div>
<div class="list"><div class="item me"><h5>Your Company <span class="badge">TOP 3</span></h5><div class="r"><b>&#9733;&#9733;&#9733;&#9733;&#9733;</b> Heating contractor, open now</div></div>
<div class="item dim"><h5>Competitor A</h5><div class="r"><b>&#9733;&#9733;&#9733;&#9733;</b> Heating contractor</div></div>
<div class="item dim"><h5>Competitor B</h5><div class="r"><b>&#9733;&#9733;&#9733;</b> HVAC contractor</div></div></div>
</div></div>
<div class="float f1"><i>' . $i( 'phone' ) . '</i><div><b>New call</b><small>from Google Maps</small></div></div>
<div class="float f2"><i>' . $i( 'star' ) . '</i><div><b>New 5 star review</b><small>after the job</small></div></div></div>';
	$h .= '</div></section>';

	// Our services: the four Google profile categories.
	$h .= '<section class="sec" id="services"><div class="wrap"><div class="sec-head"><h2 class="rv">Our services</h2><p class="rv d1">Four ways in, matched to how your Google profile is set up.</p></div><div class="v2-cards">';
	$n = 0;
	foreach ( $hubs as $name => $link ) {
		if ( empty( $hd[ $name ] ) ) continue;
		$paras = $hd[ $name ]['paras'];
		$h .= '<article class="v2-card rv d' . ( ++$n ) . '"><h3><a href="' . $link[0] . '">' . esc_html( $name ) . '</a></h3>';
		$h .= '<p class="v2-pain">' . esc_html( $paras[0] ) . '</p>';
		// Split a trailing review quote into its own block.
		$body = isset( $paras[1] ) ? $paras[1] : '';
		$quote = '';
		if ( preg_match( '/^(.*?)\s((?:Daniel Brunz put it this way|Brandon Smith said I|Ryan Jurrens wrote,).*)$/u', $body, $m ) ) { $body = $m[1]; $quote = $m[2]; }
		$h .= '<p class="v2-fix">' . esc_html( $body ) . '</p>';
		if ( $quote ) $h .= '<p class="v2-q">' . esc_html( $quote ) . '</p>';
		$h .= '<a class="more" href="' . $link[0] . '">' . esc_html( $link[1] ) . ' ' . $i( 'arrow' ) . '</a></article>';
	}
	$h .= '</div></div></section>';

	// Everything working together.
	$h .= '<section class="sec dark v2-sys"><div class="wrap"><div class="rv"><h2>Work with me, and your Google profile, your reviews, your website and your past customers all start working together to bring in calls.</h2><p class="sub">Plenty of agencies sell you one of these. Each one makes the others work harder.</p></div>';
	$h .= '<div class="v2-emap rv d2" aria-hidden="true"><svg viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M22 18 C 40 30, 45 40, 50 50"/><path d="M78 18 C 60 30, 55 40, 50 50"/><path d="M22 82 C 40 70, 45 60, 50 50"/><path d="M78 82 C 60 70, 55 60, 50 50"/></svg>';
	$h .= '<div class="node n1"><b>Visibility</b>Google profile and website</div><div class="node n2"><b>Reputation</b>Reviews after every job</div><div class="node n3"><b>Authority</b>Job photos and local mentions</div><div class="node n4"><b>Retention</b>Past customers come back</div>';
	$h .= '<div class="ring"><div>' . $i( 'phone' ) . 'Calls</div></div></div></div></section>';

	// Reviews (word for word from Google).
	$revs = array(
		array( 'Francis was professional and friendly. He thoroughly explained his services and gave me different options. I did not feel pressured, and I would recommend checking them out.', 'denis kilimnik' ),
		array( 'Francis was very knowledgeable. He took the time to go over everything and explain in detail how everything works. It was a pleasure working with him.', 'Corey Thorson' ),
		array( 'It was great working with Francis! He knows how to help get your business on the map!', 'eli K' ),
	);
	$h .= '<section class="sec cream" id="reviews"><div class="wrap"><div class="sec-head"><h2 class="rv">What owners say about working with Francis</h2>[saj_rating style="line"]</div><div class="v2-revs">';
	foreach ( $revs as $k => $r ) $h .= '<figure class="v2-rev rv d' . ( $k + 1 ) . '"><p>"' . esc_html( $r[0] ) . '"</p><figcaption>' . esc_html( $r[1] ) . ', Google review</figcaption></figure>';
	$h .= '</div></div></section>';

	// Local network.
	$h .= '<section class="sec v2-net"><div class="wrap"><h2 class="rv">Work with me, and Sioux Falls websites start talking about your business.</h2><p class="rv d1">Press releases, spotlights and homeowner guides from a local network I run. Every plan gets some of it, and Known in Town and Own Your Town get the most.</p><div class="v2-sites rv d2">';
	foreach ( array( 'Sioux Falls Business Network', 'Sioux Falls Go', 'Sioux Falls Roofs', 'Sioux Falls Window Guide', 'Sioux Falls Flooring', 'Sioux Falls Revamp', 'Community Recommends' ) as $s ) $h .= '<span>' . esc_html( $s ) . '</span>';
	$h .= '</div></div></section>';

	// Areas we serve.
	$h .= saj_v2_areas( 'h2' );

	// Second call to action, Francis's words.
	$h .= '<section class="v2-band"><div class="wrap rv"><p>Most owners don\'t have a rich daddy to bail them out of a bad marketing year.</p><a class="btn btn-dark" href="{book}">Book a no-pressure call</a></div></section>';

	// Close with the full Impact Hook.
	$h .= '<section class="sec dark v2-close" id="about"><div class="wrap"><img class="rv" src="{founder_photo}" alt="Francis John, owner of SAJMedia" width="600" height="600" loading="lazy"><div class="rv d1"><h2 class="v2-cityh">Marketing agency in Sioux Falls, South Dakota</h2><p class="v2-hook">You shouldn\'t keep paying for marketing that doesn\'t make your phone ring. I\'ll show you what to fix and what to stop paying for, even if you never hire me.</p>' . saj_v2_btns( true ) . '</div></div></section>';
	return $h;
}

/* Towns list plus a Google map. Used on the homepage and the Locations page. */
function saj_v2_areas( $tag = 'h2', $link = true ) {
	$h  = '<section class="sec cream v2-areas" id="areas"><div class="wrap"><' . $tag . ' class="rv">Areas we serve</' . $tag . '><p class="lede rv d1">Home service businesses in Sioux Falls and the towns around it. Clients outside the area are welcome too.</p><div class="v2-agrid"><div><ul class="v2-towns rv d1">';
	foreach ( saj_towns() as $k => $t ) $h .= '<li' . ( 0 === $k ? ' class="hq"' : '' ) . '>' . esc_html( $t ) . '</li>';
	$h .= '</ul>' . ( $link ? '<a class="more" href="/locations/">See all locations ' . saj_icon( 'arrow' ) . '</a>' : '' ) . '</div>';
	$h .= '<div class="v2-map rv d2"><iframe title="Map of Sioux Falls, South Dakota" src="https://www.google.com/maps?q=Sioux+Falls,+SD&amp;z=9&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div></div></div></section>';
	return $h;
}

/* ───────── Category hub ───────── */
function saj_v2_hub( $hub_key, $copy_key ) {
	$c    = saj_copy();
	$cat  = $c['cats'][ $copy_key ];
	$reg_slugs = saj_v2_child_urls( $hub_key );
	$h  = '<section class="phero"><div class="wrap"><div>[saj_crumbs current="' . esc_attr( $cat['intro_h'] ) . '"]';
	$h .= '<h1 class="rv d1">' . esc_html( $cat['h1'] ) . '</h1><p class="lead rv d2">' . esc_html( $cat['hook'] ) . '</p>' . saj_v2_btns( true ) . '</div></div></section>';
	$h .= '<section class="sec"><div class="wrap v2-intro"><h2 class="rv">' . esc_html( ucfirst( $cat['intro_h'] ) ) . '</h2><div class="prose rv d1">' . saj_p( $cat['intro'] ) . '</div></div></section>';
	$h .= '<section class="sec cream"><div class="wrap">' . ( $cat['list_h'] ? '<h2 class="rv v2-listh">' . esc_html( $cat['list_h'] ) . '</h2>' : '' ) . '<div class="v2-svcs">';
	foreach ( $cat['descs'] as $k => $d ) {
		$url = isset( $reg_slugs[ $k ] ) ? $reg_slugs[ $k ] : '';
		$h .= '<article class="v2-svc rv d' . ( ( $k % 3 ) + 1 ) . '"><h3>' . ( $url ? '<a href="' . esc_attr( $url ) . '">' . esc_html( $d[0] ) . '</a>' : esc_html( $d[0] ) ) . '</h3>' . saj_p( $d[1] );
		if ( $url ) $h .= '<a class="more" href="' . esc_attr( $url ) . '">' . esc_html( $d[0] ) . ' ' . saj_icon( 'arrow' ) . '</a>';
		$h .= '</article>';
	}
	$h .= '</div></div></section>';
	return $h . saj_v2_cta();
}

/* URLs of a hub's child pages, in the same order as its service descriptions. */
function saj_v2_child_urls( $hub_key ) {
	$hubs = array( 'hub' => 'home-service-marketing', 'hub-im' => 'internet-marketing-service', 'hub-web' => 'website-designer', 'hub-mc' => 'marketing-consultant' );
	$slugs = saj_v2_slugs();
	$out = array();
	foreach ( saj_v2_silos()[ $hub_key ] as $key ) $out[] = '/' . $hubs[ $hub_key ] . '/' . $slugs[ $key ] . '/';
	return $out;
}
function saj_v2_slugs() {
	$s = array( 'svc-local-seo' => 'local-seo', 'svc-gbp' => 'google-business-profile-optimization', 'svc-reviews' => 'google-review-management', 'svc-citations' => 'business-citation-services', 'svc-cwd' => 'contractor-website-design', 'svc-hosting' => 'website-hosting-and-care', 'rra' => 'revenue-recovery-analysis' );
	foreach ( saj_trades() as $k => $t ) $s[ 'trade-' . $k ] = $t['slug'];
	return $s;
}

/* ───────── Service page ───────── */
function saj_v2_service( $key, $hub_key, $hub_name, $hub_url ) {
	$c  = saj_copy();
	$s  = $c['services'][ saj_v2_svc_copy_key( $key ) ];
	$short = preg_replace( '/ in Sioux Falls, SD$/', '', $s['h1'] );
	$h  = '<section class="phero"><div class="wrap"><div>[saj_crumbs parent="' . esc_attr( $hub_name ) . '" parent_url="' . esc_attr( $hub_url ) . '" current="' . esc_attr( $short ) . '"]';
	$h .= '<h1 class="rv d1">' . esc_html( $s['h1'] ) . '</h1><p class="lead rv d2">' . esc_html( $s['sub'] ) . '</p>' . saj_v2_btns( true, 'rra' === $key ? '#request' : '{rra}' ) . '</div>';
	if ( 'rra' === $key ) $h .= saj_v2_sample_report();
	$h .= '</div></section>';
	foreach ( $s['sections'] as $k => $sec ) {
		$h .= '<section class="v2-row' . ( $k % 2 ? ' alt' : '' ) . '"><div class="wrap"><h2 class="rv">' . esc_html( $sec[0] ) . '</h2><div class="prose rv d1">' . saj_p( $sec[1] ) . '</div></div></section>';
	}
	if ( 'rra' === $key ) $h .= '<section class="sec cream" id="request"><div class="wrap v2-form">[saj_lead_form type="rra"]</div></section>';
	$h .= '<section class="sec"><div class="wrap"><div class="sec-head center"><h2 class="rv">' . esc_html( $s['faq_title'] ) . '</h2></div>[saj_faq]';
	foreach ( $s['faqs'] as $q ) $h .= '[saj_q q="' . esc_attr( $q[0] ) . '"]' . implode( '<br><br>', array_map( 'esc_html', $q[1] ) ) . '[/saj_q]';
	$h .= '[/saj_faq]</div></section>';
	// Related pages, only inside this category (LAB silo rule).
	$urls = saj_v2_child_urls( $hub_key );
	$names = array();
	foreach ( $c['cats'][ array( 'hub' => 'hsm', 'hub-im' => 'im', 'hub-web' => 'web', 'hub-mc' => 'mc' )[ $hub_key ] ]['descs'] as $d ) $names[] = $d[0];
	$self = array_search( $key, saj_v2_silos()[ $hub_key ], true );
	$h .= '<section class="sec sec--tight cream v2-rel"><div class="wrap"><h2 class="rv">More in ' . esc_html( strtolower( $hub_name ) ) . '</h2><div class="v2-chips rv d1"><a href="' . esc_attr( $hub_url ) . '">' . esc_html( $hub_name ) . '</a>';
	foreach ( $urls as $k => $u ) if ( $k !== $self ) $h .= '<a href="' . esc_attr( $u ) . '">' . esc_html( $names[ $k ] ) . '</a>';
	$h .= '</div></div></section>';
	return $h . saj_v2_cta();
}

/* The animated sample report from the old Revenue Recovery page, clearly labeled. */
function saj_v2_sample_report() {
	$meter = function ( $name, $v, $leak = false ) {
		return '<div class="rr-m' . ( $leak ? ' is-leak' : '' ) . '"><div class="rr-mt"><span>' . $name . '</span><em>' . ( $leak ? '<span class="rr-flag">Biggest leak</span>' : '' ) . '<span data-rr-count="' . $v . '">0</span></em></div><div class="rr-bar"><i data-rr-w="' . $v . '"></i></div></div>';
	};
	$h  = '<div class="rr-inst rv d2" data-rr-fire><svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs><linearGradient id="rr-g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#12908a"/><stop offset="1" stop-color="#14f29c"/></linearGradient></defs></svg><span class="rr-sample">Sample report</span><div class="rr-ih"><div><b>Revenue Recovery Analysis</b><small>Example plumbing company</small></div><span class="rr-live"><i></i>Scanning</span></div>';
	$h .= '<div class="rr-gauge"><div class="rr-ring"><svg viewBox="0 0 160 160" aria-hidden="true"><circle class="rr-trk" cx="80" cy="80" r="70" fill="none" stroke-width="14"/><circle class="rr-val" cx="80" cy="80" r="70" fill="none" stroke-width="14" data-rr-to="58"/></svg><div class="rr-ct"><div><b data-rr-count="58">0</b><small>Overall score</small></div></div></div>';
	$h .= '<div class="rr-leak"><small>Estimated monthly leak</small><b>$<span data-rr-count="3120" data-rr-fmt="1">0</span> <span class="rr-mo">/mo</span></b><p>Most of it from <strong>Reputation</strong>. Fix this first.</p></div></div>';
	$h .= '<div class="rr-meters">' . $meter( 'Visibility', 71 ) . $meter( 'Authority', 64 ) . $meter( 'Reputation', 32, true ) . $meter( 'Retention', 55 ) . '</div></div>';
	return $h;
}

/* ───────── Locations hub ───────── */
function saj_v2_locations() {
	$h  = '<section class="phero"><div class="wrap"><div>[saj_crumbs current="Locations"]<h1 class="rv d1">Marketing Agency for Sioux Falls and Nearby Towns</h1><p class="lead rv d2">Based in Sioux Falls, working with home service businesses across the towns around it.</p>' . saj_v2_btns( true ) . '</div></div></section>';
	$h .= saj_v2_areas( 'h2', false );
	return $h . saj_v2_cta();
}
