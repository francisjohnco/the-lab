<?php
defined( 'ABSPATH' ) || exit;
/* Builds the install content for the hub, trade and library pages. */

function saj_cta_html( $title = 'Start with a free Revenue Recovery Analysis', $text = 'The free version scores your visibility, reviews, authority and repeat customers and shows your biggest revenue leak, usually within 24 hours.', $top = false ) {
	return '<section class="cta' . ( $top ? ' top' : '' ) . '" id="book"><div class="wrap"><div class="cta-box rv">
<div><h2>' . esc_html( $title ) . '</h2><p>' . esc_html( $text ) . '</p>
<div class="cta-btns"><a class="btn btn-primary" href="{rra}">Get my free analysis ' . saj_icon( 'arrow' ) . '</a><a class="btn btn-ghost" href="{book}">Book a no-pressure call</a></div></div>
<div class="info">
<div><i>' . saj_icon( 'pin' ) . '</i><span><b>Sioux Falls, SD</b>Serving Sioux Falls to Brandon, Harrisburg and Tea</span></div>
<div><i>' . saj_icon( 'clock' ) . '</i><span><b>{days}</b>{hours}</span></div>
<div><i>' . saj_icon( 'mail' ) . '</i><span><b>Email</b>{email}</span></div>
</div></div></div></section>';
}

function saj_build_trade( $key, $t ) {
	$lc = 'hvac' === $key ? 'HVAC' : strtolower( $t['name'] );
	$chk = saj_icon( 'check' );
	$h  = '<section class="phero"><div class="wrap"><div>';
	$h .= '[saj_crumbs parent="Industries" parent_url="/home-service-marketing/" current="' . esc_attr( $t['name'] ) . ' marketing"]';
	$h .= '<span class="eyebrow rv">' . esc_html( $t['name'] ) . ' marketing</span>';
	$h .= '<h1 class="rv d1">' . esc_html( $t['h1'] ) . ' <em>' . esc_html( $t['em'] ) . '</em></h1>';
	$h .= '<p class="lead rv d2">' . esc_html( $t['lede'] ) . '</p>';
	$h .= '<div class="hero-btns rv d3"><a class="btn btn-primary" href="{book}">Get My Free Growth Plan ' . saj_icon( 'arrow' ) . '</a><a class="btn btn-ghost" href="{pricing}">See plans and pricing</a></div>';
	$h .= '</div><div class="pcard rv d2"><h3>What you get</h3><ul>';
	foreach ( $t['card'] as $c ) $h .= '<li>' . $chk . esc_html( $c ) . '</li>';
	$h .= '</ul></div></div></section>';

	// Problems
	$h .= '<section class="sec cream"><div class="wrap"><div class="sec-head"><span class="eyebrow rv">Why it is different</span><h2 class="rv d1">What makes ' . esc_html( $lc ) . ' marketing its own thing</h2></div><div class="pains">';
	foreach ( $t['pains'] as $i => $p ) $h .= '<div class="pain rv d' . ( $i + 1 ) . '"><span class="n">0' . ( $i + 1 ) . '</span><h3>' . esc_html( $p[0] ) . '</h3><p>' . esc_html( $p[1] ) . '</p></div>';
	$h .= '</div></div></section>';

	// Searches
	$h .= '<section class="sec sec--tight dark"><div class="wrap"><div class="sec-head"><span class="eyebrow rv">What homeowners search</span><h2 class="rv d1">Be the answer to these searches</h2><p class="rv d2">These are the kinds of things people type when they need a company like yours. We build your website and profile so you show up for them.</p></div><ul class="searches">';
	foreach ( $t['searches'] as $i => $s ) $h .= '<li class="rv d' . ( ( $i % 4 ) + 1 ) . '">' . saj_icon( 'search' ) . esc_html( $s ) . '</li>';
	$h .= '</ul></div></section>';

	// Approach + aside
	$h .= '<section class="sec"><div class="wrap cols"><div><span class="eyebrow rv">Our approach</span><h2 class="rv d1" style="font-size:clamp(32px,4vw,46px);font-weight:800;margin:16px 0 24px">How we market ' . esc_html( $lc ) . ' companies</h2><div class="prose rv d2">' . $t['body'] . '</div>';
	$h .= '<div class="steps steps--light" style="grid-template-columns:1fr;margin-top:34px">';
	foreach ( $t['plan'] as $i => $p ) $h .= '<div class="step rv"><div class="num">0' . ( $i + 1 ) . '</div><h3>' . esc_html( $p[0] ) . '</h3><p>' . esc_html( $p[1] ) . '</p></div>';
	$h .= '</div></div><aside class="aside">';
	$h .= '<div class="box box--dark rv"><h3>Free growth call</h3><p>We will look at how your ' . esc_html( $lc ) . ' business shows up on Google today and what to fix first.</p><a class="btn btn-primary" href="{book}">Book a call ' . saj_icon( 'arrow' ) . '</a></div>';
	$h .= '<div class="box rv d1"><h3>Plans from $299 a month</h3><p>Every plan and setup fee is listed up front.</p><a class="btn btn-line" href="{pricing}">Compare plans</a></div>';
	$h .= '<div class="box rv d2"><h3>See what you are missing</h3><p>Estimate the revenue that slips away when customers cannot find you.</p><a class="btn btn-line" href="{calc}">Open the calculator</a></div>';
	$h .= '</aside></div></section>';

	// GBP categories
	$h .= '<section class="sec sec--tight cream"><div class="wrap split" style="align-items:start"><div><span class="eyebrow rv">Google Business Profile</span><h2 class="rv d1">Categories to check for ' . esc_html( $lc ) . ' companies</h2><p class="rv d2" style="color:var(--muted);font-size:17px;margin-top:16px">Your primary category is one of the strongest signals for showing up in the map pack. These are the ones we usually review with ' . esc_html( $lc ) . ' clients. Only pick categories for work you actually do.</p></div><div><ul class="gbp">';
	foreach ( $t['gbp'] as $i => $g ) $h .= '<li class="rv d' . ( ( $i % 4 ) + 1 ) . '">' . saj_icon( 'map' ) . '<div><b>' . esc_html( $g[0] ) . '</b><span>' . esc_html( $g[1] ) . '</span></div></li>';
	$h .= '</ul><p class="small rv">Google updates its category list from time to time, so we confirm the exact names inside your profile before making changes.</p></div></div></section>';

	// Articles (only shows once published)
	$h .= '[saj_articles trade="' . $key . '" limit="3" kicker="Guides" title="Marketing guides for ' . esc_attr( $lc ) . ' companies"]';

	// FAQ
	$h .= '<section class="sec"><div class="wrap"><div class="sec-head center"><span class="eyebrow rv">Questions</span><h2 class="rv d1">' . esc_html( $t['name'] ) . ' marketing questions</h2></div>[saj_faq]';
	foreach ( $t['faq'] as $q ) $h .= '[saj_q q="' . esc_attr( $q[0] ) . '"]' . esc_html( $q[1] ) . '[/saj_q]';
	$h .= '[/saj_faq]</div></section>';

	// Other trades
	$h .= '<section class="sec sec--tight dark ind"><div class="wrap"><div class="sec-head"><span class="eyebrow rv">Other industries</span><h2 class="rv d1">We also help these trades</h2></div>[saj_trades exclude="' . $key . '"]</div></section>';

	$h .= saj_cta_html( 'Ready for more ' . $lc . ' calls?', 'Book a free 20 minute call. We will look at where your business shows up today and the fastest path to more booked jobs.', true );
	return $h;
}

function saj_build_hub() {
	$h  = '<section class="phero"><div class="wrap"><div>[saj_crumbs current="Industries"]';
	$h .= '<span class="eyebrow rv">Industries</span><h1 class="rv d1">Marketing for home service businesses, <em>built trade by trade.</em></h1>';
	$h .= '<p class="lead rv d2">A furnace repair search and a lawn care search behave differently. We build each client a plan around their trade, their services and the neighborhoods they want to work in, so the calls you get are the jobs you want.</p>';
	$h .= '<div class="hero-btns rv d3"><a class="btn btn-primary" href="{book}">Get My Free Growth Plan ' . saj_icon( 'arrow' ) . '</a><a class="btn btn-ghost" href="{pricing}">See plans and pricing</a></div></div>';
	$h .= '<div class="pcard rv d2"><h3>Every plan includes</h3><ul><li>' . saj_icon( 'check' ) . 'Google Business Profile work</li><li>' . saj_icon( 'check' ) . 'Automated review system</li><li>' . saj_icon( 'check' ) . 'Business citations</li><li>' . saj_icon( 'check' ) . 'A real person in Sioux Falls you can call</li></ul></div></div></section>';
	$h .= '<section class="sec cream"><div class="wrap"><div class="sec-head"><span class="eyebrow rv">Pick your trade</span><h2 class="rv d1">Marketing built for your trade</h2><p class="rv d2">Choose your industry to see the searches we target, the Google Business Profile categories we review and how we approach marketing for companies like yours.</p></div>[saj_trades style="light"]<p class="note rv">Don\'t see your trade? If homeowners call you to fix, clean or improve something, <a href="{book}">we can help</a>.</p></div></section>';
	$h .= '<section class="sec dark"><div class="wrap"><div class="sec-head center"><span class="eyebrow rv">How it works</span><h2 class="rv d1">The same proven system, tuned to your trade</h2><p class="rv d2">The 4 Pillars of Local Growth, so homeowners find you, choose you, trust you and come back.</p></div><div class="steps steps--four">';
	$h .= '<div class="step rv d1"><div class="num">01</div><span class="tag">Visibility</span><h3>Get found</h3><p>Local SEO and a Google Business Profile set up for the exact services your trade sells.</p></div>';
	$h .= '<div class="step rv d2"><div class="num">02</div><span class="tag">Authority</span><h3>Get chosen</h3><p>A website and service pages that show your real work and turn searches into calls and booked jobs.</p></div>';
	$h .= '<div class="step rv d3"><div class="num">03</div><span class="tag">Reputation</span><h3>Get trusted</h3><p>An automatic review request after every job, plus consistent business details across the web.</p></div>';
	$h .= '<div class="step rv d4"><div class="num">04</div><span class="tag">Retention</span><h3>Get remembered</h3><p>Follow ups, seasonal reminders and referral asks that turn one job into the next three.</p></div>';
	$h .= '</div></div></section>';
	$h .= '[saj_articles limit="6" kicker="Guides" title="Latest marketing guides" lede="Practical advice for home service owners, written for real businesses, not marketers."]';
	$h .= '<section class="sec"><div class="wrap"><div class="sec-head center"><span class="eyebrow rv">Questions</span><h2 class="rv d1">Common questions</h2></div>[saj_faq]';
	$h .= '[saj_q q="Do you only work with companies in Sioux Falls?"]No. We are based in Sioux Falls and know this market well, but the same system works for home service companies in other cities.[/saj_q]';
	$h .= '[saj_q q="Do you work with more than one company in the same trade?"]Ask us on your growth call. Some plans include a Sioux Falls Business Network membership, and those spots are limited to one business per category.[/saj_q]';
	$h .= '[saj_q q="How is this different from buying leads?"]Lead services sell the same lead to several companies. Your own rankings, profile and reviews bring in calls that belong only to you, and they keep working after the work is done.[/saj_q]';
	$h .= '[/saj_faq]</div></section>';
	$h .= saj_cta_html( 'Ready for more calls from Google?', 'Book a free 20 minute call. We will look at where you show up today, what your competitors are doing, and the fastest path to more booked jobs.', true );
	return $h;
}

function saj_build_library() {
	$h  = '<section class="phero solo"><div class="wrap"><div>[saj_crumbs current="Marketing articles"]';
	$h .= '<span class="eyebrow rv">Guides</span><h1 class="rv d1">Marketing guides for <em>home service owners.</em></h1>';
	$h .= '<p class="lead rv d2">Practical, plain English advice on Google, reviews and websites for contractors and home service companies. New guides are added every week.</p></div></div></section>';
	$h .= '<section class="sec"><div class="wrap">[saj_all_articles]</div></section>';
	$h .= saj_cta_html();
	return $h;
}
