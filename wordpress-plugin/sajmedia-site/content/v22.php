<?php
defined( 'ABSPATH' ) || exit;
/*
 * Version 2.2 layouts for hub, service and town pages. Same approved words as 2.1,
 * new design: one animated picture per page that shows what the page sells, then
 * calm sections that change rhythm as you scroll. No identical card grids.
 */

/* Real Google reviews, word for word (resources/voc.md). */
function saj_v22_reviews() {
	return array(
		array( 'Francis was very professional, knowledgeable, and wanted what was best for me and my business. He did not pressure me into a product I didn’t want or feel comfortable with.', 'Ryan Jurrens' ),
		array( 'Francis was super helpful in helping me identify best ways to optimize my Google ranking!', 'Daniel Brunz' ),
		array( 'They took my ideas and desires and translated them into reality with precision.', 'Brandon Smith' ),
		array( 'Francis was very knowledgeable. He took the time to go over everything and explain in detail how everything works. It was a pleasure working with him.', 'Corey Thorson' ),
		array( 'It was great working with Francis! He knows how to help get your business on the map!', 'eli K' ),
		array( 'Francis was professional and friendly. He thoroughly explained his services and gave me different options. I did not feel pressured, and I would recommend checking them out.', 'denis kilimnik' ),
		array( 'They will work hard to represent you well by bringing to life the heart and soul of your business and services.', 'Sue McComber' ),
	);
}
function saj_v22_quote( $i, $cls = '' ) {
	$r = saj_v22_reviews();
	$r = $r[ $i % count( $r ) ];
	return '<figure class="z-quote ' . $cls . '"><blockquote>' . esc_html( $r[0] ) . '</blockquote><figcaption><span class="z-stars" aria-label="5 stars">' . str_repeat( saj_icon( 'star' ), 5 ) . '</span>' . esc_html( $r[1] ) . ' on Google</figcaption></figure>';
}

/* Markdown bits used in the town copy: **bold** and [text](/url/). */
function saj_v22_md( $t ) {
	$t = esc_html( $t );
	$t = preg_replace( '/\*\*(.+?)\*\*/', '<strong>$1</strong>', $t );
	return preg_replace( '/\[([^\]]+)\]\((\/[^)\s]*)\)/', '<a href="$2">$1</a>', $t );
}
function saj_v22_paras( $list ) {
	$o = '';
	foreach ( (array) $list as $p ) {
		if ( preg_match_all( '/^- (.*)$/m', $p, $m ) && substr( ltrim( $p ), 0, 2 ) === '- ' ) {
			$o .= '<ul>';
			foreach ( $m[1] as $li ) $o .= '<li>' . saj_v22_md( $li ) . '</li>';
			$o .= '</ul>';
		} else {
			$o .= '<p>' . saj_v22_md( $p ) . '</p>';
		}
	}
	return $o;
}

/* ───────── The four pictures. CSS does the motion; nothing here is a real result. ───────── */
function saj_v22_visual( $hub_key, $query = '' ) {
	if ( 'hub' === $hub_key ) {
		$q = $query ? $query : 'plumber near me';
		$row = function ( $cls, $inner ) { return '<li class="' . $cls . '">' . $inner . '</li>'; };
		$bars = '<span class="z-sk w1"></span><span class="z-sk w2"></span>';
		$h  = '<div class="z-vis z-phone" aria-hidden="true"><div class="z-ph"><div class="z-ph-notch"></div><div class="z-q">' . saj_icon( 'search' ) . '<span>' . esc_html( $q ) . '</span></div><div class="z-mapstrip"><i></i><i></i><i></i></div><ol class="z-res">';
		$h .= $row( 'c1', $bars ) . $row( 'c2', $bars ) . $row( 'c3', $bars );
		$h .= $row( 'you', '<b>Your company</b><span class="z-st">5.0 ' . str_repeat( saj_icon( 'star' ), 5 ) . '</span><span class="z-call">' . saj_icon( 'phone' ) . 'Call</span>' );
		$h .= '</ol></div><div class="z-toast">' . saj_icon( 'phone' ) . '<span><b>Incoming call</b>From Google Maps</span></div></div>';
		return $h;
	}
	if ( 'hub-im' === $hub_key ) {
		$h = '<div class="z-vis z-heat" aria-hidden="true"><div class="z-heat-map"><svg class="z-roads" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0 38 L100 30"/><path d="M0 72 L100 66"/><path d="M34 0 L40 100"/><path d="M70 0 L64 100"/><path d="M0 100 L100 0" class="thin"/></svg><div class="z-grid">';
		for ( $y = 0; $y < 7; $y++ ) {
			for ( $x = 0; $x < 7; $x++ ) {
				$d     = max( abs( $x - 3 ), abs( $y - 3 ) );
				$before = min( 20, 9 + $d * 3 + ( ( $x + $y ) % 3 ) );
				$after  = 1 + (int) floor( $d / 2 ) + ( 3 === $d && ( $x + $y ) % 2 ? 1 : 0 );
				$h .= '<span style="--d:' . ( $d * 0.35 + ( ( $x * 7 + $y ) % 5 ) * 0.06 ) . 's" class="g' . min( $after, 4 ) . '"><i>' . ( $before >= 20 ? '20+' : $before ) . '</i><b>' . $after . '</b></span>';
			}
		}
		$h .= '</div><span class="z-pin">' . saj_icon( 'pin' ) . '</span></div><p class="z-cap">Example map rank grid. Each dot is a spot in town and the rank you show up at there.</p></div>';
		return $h;
	}
	if ( 'hub-web' === $hub_key ) {
		$h  = '<div class="z-vis z-web" aria-hidden="true"><div class="z-win"><div class="z-bar"><i></i><i></i><i></i><span>yourcompany.com</span></div><div class="z-page"><span class="z-sk h"></span><span class="z-sk w2"></span><span class="z-sk w1"></span><span class="z-btn">' . saj_icon( 'phone' ) . 'Tap to call</span><span class="z-tap"></span><div class="z-tiles"><i></i><i></i><i></i></div></div></div>';
		$h .= '<div class="z-track"><b>Website tracker</b><div><span>Visits</span><em class="z-n n1"></em></div><div><span>Phone taps</span><em class="z-n n2"></em></div><div><span>Form fills</span><em class="z-n n3"></em></div><small>Example numbers</small></div></div>';
		return $h;
	}
	// Marketing consultant: the bills, marked up.
	$lines = array( array( 'Lead site membership', 'Drop', 'drop' ), array( 'Paid ads', 'Fix', 'fix' ), array( 'Directory listing', 'Drop', 'drop' ), array( 'Google Business Profile', 'Keep', 'keep' ), array( 'Website', 'Fix', 'fix' ) );
	$h = '<div class="z-vis z-bill" aria-hidden="true"><div class="z-paper"><div class="z-ph2"><b>What you pay for each month</b><small>Example review</small></div><ul>';
	foreach ( $lines as $k => $l ) $h .= '<li style="--i:' . $k . '"><span>' . esc_html( $l[0] ) . '</span><em class="z-stamp ' . $l[2] . '">' . esc_html( $l[1] ) . '</em></li>';
	$h .= '</ul></div></div>';
	return $h;
}

function saj_v22_hero( $crumbs, $h1, $lead, $visual, $btns ) {
	return '<section class="phero z-hero"><div class="wrap"><div class="z-hero-copy">' . $crumbs . '<h1>' . esc_html( $h1 ) . '</h1><p class="lead">' . esc_html( $lead ) . '</p>' . $btns . '</div>' . $visual . '</div></section>';
}

function saj_v22_btns( $rra_href = '{rra}' ) {
	return str_replace( ' rv d3', '', saj_v2_btns( true, $rra_href ) );
}

function saj_v22_cta() {
	return '<section class="z-cta"><div class="wrap"><div><h2>Start with a free Revenue Recovery Analysis</h2><p>The free version scores your visibility, reviews, authority and repeat customers and shows your biggest revenue leak, usually within 24 hours.</p></div>' . str_replace( ' rv d3', '', saj_v2_btns( false ) ) . '</div></section>';
}

/* ───────── Category hub ───────── */
function saj_v22_hub( $hub_key, $copy_key ) {
	$c    = saj_copy();
	$cat  = $c['cats'][ $copy_key ];
	$urls = saj_v2_child_urls( $hub_key );
	$qi   = array( 'hub' => 0, 'hub-im' => 1, 'hub-web' => 2, 'hub-mc' => 5 )[ $hub_key ];

	$h  = saj_v22_hero( '[saj_crumbs current="' . esc_attr( $cat['intro_h'] ) . '"]', $cat['h1'], $cat['hook'], saj_v22_visual( $hub_key ), saj_v22_btns() );
	$h .= '<section class="z-intro"><div class="wrap"><h2>' . esc_html( ucfirst( $cat['intro_h'] ) ) . '</h2><div class="z-prose">' . saj_p( $cat['intro'] ) . '</div>' . saj_v22_quote( $qi, 'z-side' ) . '</div></section>';

	$h .= '<section class="z-index' . ( count( $cat['descs'] ) > 6 ? ' is-long' : '' ) . '"><div class="wrap">' . ( $cat['list_h'] ? '<h2>' . esc_html( $cat['list_h'] ) . '</h2>' : '' ) . '<ul>';
	foreach ( $cat['descs'] as $k => $d ) {
		$url  = isset( $urls[ $k ] ) ? $urls[ $k ] : '';
		$icon = '';
		if ( 'hub' === $hub_key ) {
			$tk = array_keys( saj_trades() );
			if ( isset( $tk[ $k ] ) ) $icon = '<span class="z-ico">' . saj_icon( saj_trades()[ $tk[ $k ] ]['icon'] ) . '</span>';
		}
		$h .= '<li>' . ( $url ? '<a href="' . esc_attr( $url ) . '">' : '<div>' ) . $icon . '<h3>' . esc_html( $d[0] ) . '</h3><div class="z-d">' . saj_p( array_slice( $d[1], 0, 2 ) ) . '</div><span class="z-go">' . saj_icon( 'arrow' ) . '</span>' . ( $url ? '</a>' : '</div>' ) . '</li>';
	}
	$h .= '</ul></div></section>';
	return $h . saj_v22_cta();
}

/* ───────── Service page ───────── */
function saj_v22_service( $key, $hub_key, $hub_name, $hub_url ) {
	$c     = saj_copy();
	$s     = $c['services'][ saj_v2_svc_copy_key( $key ) ];
	$short = preg_replace( '/ in Sioux Falls, SD$/', '', $s['h1'] );
	$query = '';
	if ( 0 === strpos( $key, 'trade-' ) ) {
		$t = saj_trades()[ substr( $key, 6 ) ];
		$query = ! empty( $t['searches'][0] ) ? $t['searches'][0] : '';
	}
	$visual = 'rra' === $key ? str_replace( 'rr-inst rv d2', 'rr-inst', saj_v2_sample_report() ) : saj_v22_visual( $hub_key, $query );
	$crumbs = '[saj_crumbs parent="' . esc_attr( $hub_name ) . '" parent_url="' . esc_attr( $hub_url ) . '" current="' . esc_attr( $short ) . '"]';
	$h = saj_v22_hero( $crumbs, $s['h1'], $s['sub'], $visual, saj_v22_btns( 'rra' === $key ? '#request' : '{rra}' ) );

	$seed = abs( crc32( $key ) );
	foreach ( $s['sections'] as $k => $sec ) {
		$t = esc_html( $sec[0] );
		switch ( $k ) {
			case 0: // split, heading stays put while the words scroll
				$h .= '<section class="z-s z-split"><div class="wrap"><h2>' . $t . '</h2><div class="z-prose">' . saj_p( $sec[1] ) . '</div></div></section>';
				break;
			case 1: // words with a real review beside them
				$h .= '<section class="z-s z-withq"><div class="wrap"><div><h2>' . $t . '</h2><div class="z-prose">' . saj_p( $sec[1] ) . '</div></div>' . saj_v22_quote( $seed, 'z-side' ) . '</div></section>';
				break;
			case 2: // dark band
				$h .= '<section class="z-s z-dark"><div class="wrap"><h2>' . $t . '</h2><div class="z-prose">' . saj_p( $sec[1] ) . '</div></div></section>';
				break;
			case 3: // narrow reading column
				$h .= '<section class="z-s z-col"><div class="wrap"><h2>' . $t . '</h2><div class="z-prose">' . saj_p( $sec[1] ) . '</div></div></section>';
				break;
			default: // split on cream, rule on the left
				$h .= '<section class="z-s z-split z-cream"><div class="wrap"><h2>' . $t . '</h2><div class="z-prose">' . saj_p( $sec[1] ) . '</div></div></section>';
		}
	}
	if ( 'rra' === $key ) $h .= '<section class="sec cream" id="request"><div class="wrap v2-form">[saj_lead_form type="rra"]</div></section>';

	$h .= '<section class="z-faq"><div class="wrap"><div class="z-faq-h"><h2>' . esc_html( $s['faq_title'] ) . '</h2><a class="btn btn-line" href="{book}">Book a no-pressure call</a></div><div>[saj_faq]';
	foreach ( $s['faqs'] as $q ) $h .= '[saj_q q="' . esc_attr( $q[0] ) . '"]' . implode( '<br><br>', array_map( 'esc_html', $q[1] ) ) . '[/saj_q]';
	$h .= '[/saj_faq]</div></div></section>';

	// Related pages, only inside this category (LAB silo rule).
	$urls  = saj_v2_child_urls( $hub_key );
	$names = array();
	foreach ( $c['cats'][ array( 'hub' => 'hsm', 'hub-im' => 'im', 'hub-web' => 'web', 'hub-mc' => 'mc' )[ $hub_key ] ]['descs'] as $d ) $names[] = $d[0];
	$self = array_search( $key, saj_v2_silos()[ $hub_key ], true );
	$h .= '<nav class="z-more" aria-label="More in ' . esc_attr( strtolower( $hub_name ) ) . '"><div class="wrap"><h2>More in ' . esc_html( strtolower( $hub_name ) ) . '</h2><ul><li><a href="' . esc_attr( $hub_url ) . '">All of ' . esc_html( strtolower( $hub_name ) ) . '</a></li>';
	foreach ( $urls as $k => $u ) if ( $k !== $self ) $h .= '<li><a href="' . esc_attr( $u ) . '">' . esc_html( $names[ $k ] ) . '</a></li>';
	$h .= '</ul></div></nav>';
	return $h . saj_v22_cta();
}

/* ───────── Town pages ───────── */
function saj_v22_town( $slug ) {
	$t    = saj_copy()['towns'][ $slug ];
	$map  = '<div class="z-vis z-town"><div class="z-tmap"><iframe title="Map of ' . esc_attr( $t['name'] ) . ', South Dakota" src="https://www.google.com/maps?q=' . rawurlencode( $t['name'] . ', SD' ) . '&amp;z=12&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div></div>';
	$hero = '<section class="phero z-hero"><div class="wrap"><div class="z-hero-copy">[saj_crumbs parent="Locations" parent_url="/locations/" current="' . esc_attr( $t['name'] ) . '"]<h1>' . esc_html( $t['h1'] ) . '</h1><p class="lead">' . esc_html( $t['hero'][0] ) . '</p><p class="z-sublead">' . esc_html( $t['hero'][1] ) . '</p>' . saj_v22_btns() . '</div>' . $map . '</div></section>';
	$h  = $hero;
	$h .= '<section class="z-intro z-proofs"><div class="wrap"><h2>' . esc_html( $t['intro_h'] ) . '</h2><div class="z-prose"><p>' . esc_html( $t['intro'] ) . '</p></div><ul class="z-proof">';
	foreach ( $t['proof'] as $p ) $h .= '<li>' . saj_icon( 'check' ) . '<div><b>' . esc_html( $p[0] ) . '</b>' . ( $p[1] ? '<span>' . esc_html( $p[1] ) . '</span>' : '' ) . '</div></li>';
	$h .= '</ul></div></section>';
	$h .= '<section class="z-svcrows"><div class="wrap"><h2>Our services in ' . esc_html( $t['name'] ) . '</h2>';
	foreach ( $t['rows'] as $r ) $h .= '<article><h3>' . esc_html( $r[0] ) . '</h3><div class="z-prose">' . saj_v22_paras( $r[1] ) . '</div></article>';
	$h .= '</div></section>';
	$h .= '<section class="z-local"><div class="wrap">';
	foreach ( $t['extra'] as $k => $r ) $h .= '<article class="x' . $k . '"><h2>' . esc_html( $r[0] ) . '</h2><div class="z-prose">' . saj_v22_paras( $r[1] ) . '</div></article>';
	$h .= '</div></section>';
	return $h . saj_v22_cta();
}

/* Locations hub: towns with their own page get a link. */
function saj_v22_locations() {
	$towns = saj_copy()['towns'];
	$h  = '<section class="phero z-hero"><div class="wrap"><div class="z-hero-copy">[saj_crumbs current="Locations"]<h1>Marketing Agency for Sioux Falls and Nearby Towns</h1><p class="lead">Based in Sioux Falls, working with home service businesses across the towns around it.</p>' . saj_v22_btns() . '</div><div class="z-vis z-town"><div class="z-tmap"><iframe title="Map of Sioux Falls, South Dakota" src="https://www.google.com/maps?q=Sioux+Falls,+SD&amp;z=9&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div></div></div></section>';
	$h .= '<section class="z-index z-towns"><div class="wrap"><h2>Towns we serve</h2><ul>';
	foreach ( saj_towns() as $name ) {
		$slug = sanitize_title( $name );
		if ( isset( $towns[ $slug ] ) ) {
			$h .= '<li><a href="/locations/' . $slug . '/"><span class="z-ico">' . saj_icon( 'pin' ) . '</span><h3>' . esc_html( $name ) . '</h3><div class="z-d"><p>' . esc_html( $towns[ $slug ]['meta'] ) . '</p></div><span class="z-go">' . saj_icon( 'arrow' ) . '</span></a></li>';
		} else {
			$h .= '<li class="plain"><div><span class="z-ico">' . saj_icon( 'pin' ) . '</span><h3>' . esc_html( $name ) . '</h3><div class="z-d"><p>' . ( 'Sioux Falls' === $name ? 'Home base.' : 'Part of the service area.' ) . '</p></div></div></li>';
		}
	}
	$h .= '</ul></div></section>';
	return $h . saj_v22_cta();
}
