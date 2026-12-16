<?php
defined( 'ABSPATH' ) || exit;

/*
 * Community Recommends: local businesses and resources SAJMedia likes.
 * The hub page lists every feature. Each feature is its own page with a
 * header built around that business. Add a business by adding an entry below.
 * Styles: assets/saj-community.css (class prefix cr-).
 */

function saj_community_features() {
	return array(

	'sioux-falls-roofs' => array(
		'name'     => 'Sioux Falls Roofs',
		'url'      => 'https://siouxfallsroofs.com/',
		'domain'   => 'siouxfallsroofs.com',
		'kind'     => 'Homeowner roofing guide',
		'tagline'  => 'Plain roofing answers, written for Sioux Falls homes and Sioux Falls weather.',
		'blurb'    => 'An independent roofing guide that helps Sioux Falls homeowners understand hail damage, insurance claims and roof costs before anyone sells them a roof.',
		'colors'   => array( 'bg' => '#12241a', 'bg2' => '#2a4d39', 'accent' => '#b5652d', 'soft' => '#a9c9b4' ),
		'mark'     => 'roof',
		'owned'    => true,
		'glance'   => array(
			array( 'What it is', 'An independent roofing guide for homeowners, not a roofing company' ),
			array( 'Best for', 'After a hail storm, during an insurance claim, or with a roofing quote in hand' ),
			array( 'Covers', 'Storm and hail, insurance claims, replacement costs, materials, winter upkeep and hiring a roofer' ),
			array( 'Cost', 'Free to read' ),
			array( 'Where', 'Sioux Falls and the surrounding towns' ),
		),
		'seo_title' => 'Community Recommend: Sioux Falls Roofs | SAJMedia',
		'seo_desc'  => 'Why we recommend Sioux Falls Roofs, an independent roofing guide that helps Sioux Falls homeowners with hail damage, insurance claims and roof costs.',
		'keyword'   => 'sioux falls roofs',
		'article'   => <<<'ART'
<p class="cr-lede">Every spring the same thing happens in Sioux Falls. A storm rolls through, hail bounces off the driveway, and by the next afternoon there are strangers knocking on doors offering free roof inspections. Most homeowners have no idea whether their roof is damaged, what their insurance actually covers or how to tell a good roofer from a storm chaser. That is the gap <a href="https://siouxfallsroofs.com/">Sioux Falls Roofs</a> was built to fill, and it is why it is the first business we are featuring in Community Recommends.</p>

<h2>What Sioux Falls Roofs is</h2>
<p>Sioux Falls Roofs is an independent roofing guide for homeowners. It is not a roofing company. It does not sell roofs and it does not do inspections. Its whole job is to explain roofing in plain language so you understand what your roof needs before you talk to anyone who wants to sell you one.</p>
<p>Everything on the site is written for this area. That matters more than it sounds. A roofing article written for Florida or Arizona will not tell you about ice dams, attic frost, wind and hail deductibles in South Dakota, or what a hail season here actually looks like. Sioux Falls Roofs does.</p>

<h2>What you will find there</h2>
<p>The guides are organized around the moments when homeowners actually need help. If a storm just came through, the storm and hail guides walk you through the first few days, how to spot damage from the ground and how wind damage differs from hail damage. If you are dealing with your insurance company, the <a href="https://siouxfallsroofs.com/hail-damage-insurance-claim-guide/">hail damage insurance claim guide</a> explains the process, the difference between actual cash value and replacement cost coverage, and what to do if a claim is denied.</p>
<p>If you already have a quote, there are guides on what a <a href="https://siouxfallsroofs.com/roof-replacement-cost-sioux-falls/">roof replacement costs in Sioux Falls</a>, how to compare quotes line by line, what roof warranties really cover and which red flags to watch for when hiring a roofer. There are also guides on materials, from standard asphalt shingles to impact resistant shingles and metal roofing, and on the winter problems that show up here every year.</p>
<p>If you are not sure where to start, the <a href="https://siouxfallsroofs.com/complete-sioux-falls-roofing-guide/">Complete Sioux Falls Roofing Guide</a> pulls it all together in one place.</p>

<blockquote class="cr-pull">The goal is simple. Know what your roof needs before anyone sells you one.</blockquote>

<h2>Why we like it</h2>
<p>We work with home service businesses every day, and the best ones share something. They would rather educate a customer than pressure one. Sioux Falls Roofs takes that same approach and applies it to homeowners. It answers the questions people are too embarrassed to ask a salesperson, and it does it without a sales pitch.</p>
<p>Our favorite part is the roof check on the homepage. You answer two quick questions, such as whether hail just hit or water is coming in, and it gives you your next three steps. It is the kind of thing that turns a stressful afternoon into a short to do list.</p>
<p>We also like that it is honest about what it is not. It tells you to confirm details with your own insurance policy, it explains how to verify a roofer, and when you are ready to hire, it points you to its <a href="https://siouxfallsroofs.com/best-sioux-falls-roofers/">Sioux Falls roofer guide</a> rather than burying a contractor name in every paragraph.</p>

<p>And it does not hide the uncomfortable parts. There is a guide on what to do when an insurance company denies a roof claim, another on spotting storm chaser contractors, and plain explanations of the fine print in roofing warranties. Those are the pages people need most and the ones a sales driven website would rather skip.</p>

<h2>Who it is for</h2>
<p>Sioux Falls Roofs is for homeowners in Sioux Falls, Brandon, Harrisburg, Tea and the surrounding towns who want to make a good decision about their roof. That includes people who just had a storm, people who just got a surprisingly high quote, and people who simply want to keep a roof they already paid for in good shape for as long as possible. Landlords and anyone buying or selling a home will find it useful too.</p>

<h2>Full disclosure</h2>
<p>We want to be upfront. SAJMedia built and maintains Sioux Falls Roofs, along with a few other homeowner guides like Sioux Falls Window Guide, Sioux Falls Flooring and Sioux Falls Revamp. We are featuring it here because we believe in what it does for homeowners, and we would rather you hear that from us directly. The other businesses in Community Recommends are independent local businesses we simply think you should know about.</p>

<h2>Take a look</h2>
<p>If you own a home in Sioux Falls, bookmark <a href="https://siouxfallsroofs.com/">Sioux Falls Roofs</a> now. The best time to learn about hail claims is before the next storm, not the morning after.</p>
ART
,
		'faqs' => array(
			array( 'Is Sioux Falls Roofs a roofing company?', 'No. Sioux Falls Roofs is an independent roofing guide for homeowners. It does not sell roofs or do inspections. It explains roofing topics in plain language so homeowners can make better decisions.' ),
			array( 'Does Sioux Falls Roofs cost anything to use?', 'No. Every guide on the site is free to read, and there is no account or sign up needed.' ),
			array( 'What topics does Sioux Falls Roofs cover?', 'Storm and hail damage, insurance claims, roof replacement costs, roofing materials, winter problems like ice dams, roof maintenance and how to hire a roofer you can trust.' ),
			array( 'Is the information specific to Sioux Falls?', 'Yes. The guides are written for Sioux Falls homes and weather, including hail season, wind and hail deductibles in South Dakota and winter issues like ice dams.' ),
			array( 'Can Sioux Falls Roofs help me after a hail storm?', 'Yes. Its storm guides cover the first days after a hail storm, how to spot damage from the ground and how to handle door to door storm chasers.' ),
			array( 'Does it help with roof insurance claims?', 'Yes. Its insurance guides explain the claim process, actual cash value versus replacement cost coverage, deductibles and what to do if a claim is denied. It also reminds you to confirm details with your own policy.' ),
			array( 'Will it tell me what a new roof costs?', 'It has a guide to roof replacement costs in Sioux Falls and another on comparing quotes line by line, so you can tell whether a quote is reasonable.' ),
			array( 'Can it help me find a roofer?', 'Yes. When you are ready to hire, its Sioux Falls roofer guide and its tips on choosing a roofing contractor help you compare options and avoid red flags.' ),
			array( 'What is the roof check?', 'It is a short tool on the Sioux Falls Roofs homepage. You answer two quick questions about your situation and it gives you your next three steps.' ),
			array( 'Who runs Sioux Falls Roofs?', 'It is built and maintained by SAJMedia, a Sioux Falls local marketing company. We say so openly because we would rather you hear it from us.' ),
			array( 'How do I get to Sioux Falls Roofs?', 'Visit siouxfallsroofs.com. A good first stop is the Complete Sioux Falls Roofing Guide, or the roof check on the homepage if something just happened to your roof.' ),
		),
	),

	'605-drain-solutions' => array(
		'name'     => '605 Drain Solutions',
		'url'      => 'https://605drainsolutions.com/',
		'domain'   => '605drainsolutions.com',
		'kind'     => 'Drain cleaning and drain equipment rental',
		'tagline'  => 'Flat price drain cleaning, or the same machines to rent and do it yourself.',
		'blurb'    => 'A Sioux Falls drain company that will clear the clog for a flat price, or rent you the machine with a video that shows you how.',
		'colors'   => array( 'bg' => '#0f2233', 'bg2' => '#1f4560', 'accent' => '#2f8fc4', 'soft' => '#a7cbe0' ),
		'mark'     => 'drain',
		'owned'    => false,
		'mock'     => array(
			'small' => 'Drain cleaning and rentals in Sioux Falls', 'line' => 'Clear the clog for a flat price,', 'em' => 'or rent the machine and do it yourself.',
			'check_k' => 'Pick your way', 'check_b' => 'Done for you, or done yourself.', 'chips' => array( 'Single drain $140', 'Main line $190', 'Rent a machine' ),
		),
		'glance'   => array(
			array( 'What it is', 'Drain cleaning and drain equipment rental in Sioux Falls' ),
			array( 'Best for', 'A clogged sink, tub, toilet or main sewer line, done for you or done yourself' ),
			array( 'Covers', 'Kitchen, bathroom, shower, laundry and floor drains, main sewer lines, commercial and rental properties' ),
			array( 'Cost', '$140 flat for a single interior drain, $190 flat for a main line up to 100 feet, rentals priced on their site' ),
			array( 'Where', 'Sioux Falls and nearby towns' ),
		),
		'seo_title' => 'Community Recommend, 605 Drain Solutions | SAJMedia',
		'seo_desc'  => 'Why we recommend 605 Drain Solutions in Sioux Falls, flat price drain cleaning or rent the same machine with a how to video and clear it yourself.',
		'keyword'   => '605 drain solutions',
		'article'   => <<<'ART'
<p class="cr-lede">A clogged drain never picks a good day. The kitchen sink stops on a Sunday, or the basement floor drain starts backing up the night before company comes. Most people in Sioux Falls have two choices at that point, and both feel like a gamble. Pay someone and hope the bill is fair, or rent a machine and hope you can figure it out. <a href="https://605drainsolutions.com/">605 Drain Solutions</a> takes the guessing out of both.</p>

<h2>What 605 Drain Solutions is</h2>
<p>605 Drain Solutions is a drain cleaning and drain equipment rental business in Sioux Falls, run by Jeff Mootz. Their crew will clear the drain for you at a flat price. Or you can rent the same kind of machine and clear it yourself.</p>

<h2>What you will find there</h2>
<p>On the done for you side, any single interior drain is $140 flat, and a main sewer line up to 100 feet is $190 flat. The price is set before they start, and you pay once the water is running again. They also clear drains for restaurants, businesses, commercial housing and property managers.</p>
<p>On the do it yourself side, they rent drain snakes for sinks and tubs, a toilet auger, and a 100 foot machine for the main line with a hitch carrier and a ramp. Every rental comes with a step by step video for that exact machine. Their <a href="https://605drainsolutions.com/how-to-instructions/">how to page</a> has the videos in one place, so you can watch before you pick anything up.</p>

<blockquote class="cr-pull">Have them clear it at a price set up front, or rent the machine and watch the video first.</blockquote>

<h2>Why we like it</h2>
<p>605 Drain Solutions is a top tier drain solution option in our community. We like highlighting excellent local services so our customers can find them when they need them. When a drain backs up, you can choose to have their crew clear it at a price set up front, or rent the machine and watch the video for it first.</p>

<h2>Who it is for</h2>
<p>Homeowners in Sioux Falls, Brandon, Harrisburg, Tea and the towns around them with a slow or backed up drain. Handy people who would rather do it themselves but have never run a drain machine. Landlords and property managers with more than one unit to keep running.</p>

<h2>Full disclosure</h2>
<p>605 Drain Solutions is a SAJMedia client. We help them with their website and Google profile. We are featuring them because we think Sioux Falls should know about them, and we would rather you hear about the relationship from us.</p>

<h2>Take a look</h2>
<p>If a drain is acting up, start at <a href="https://605drainsolutions.com/">605drainsolutions.com</a>. Watch the video for the machine you need, or call <a href="tel:+16052156356">(605) 215-6356</a> and have them clear it.</p>
ART
,
		'faqs' => array(
			array( 'What does 605 Drain Solutions do?', 'They clear clogged drains in Sioux Falls homes and businesses for a flat price, and they rent drain machines to people who want to clear the clog themselves.' ),
			array( 'Is the price set before they start?', 'Yes. A single interior drain is $140 flat and a main sewer line up to 100 feet is $190 flat. They quote the job before the work starts, and you pay once the water is running.' ),
			array( 'Do the rental machines come with instructions?', 'Every rental comes with a step by step video for that exact machine. Their how to page keeps all of the videos together, so you can watch the one you need before pickup.' ),
			array( 'Which machine do I need for a toilet clog?', 'A toilet auger. It reaches the clog through the bowl without scratching the porcelain. If several drains in the house are backing up at once, the problem is more likely the main line.' ),
			array( 'Is SAJMedia connected to 605 Drain Solutions?', 'Yes. 605 Drain Solutions is a SAJMedia client, and we help with their website and Google profile. We say so because you should know it when you read a recommendation.' ),
		),
	),

	);
}

/* ------------------------------------------------------------------ helpers */

function saj_cr_mark( $mark, $c ) {
	if ( 'roof' === $mark ) {
		return '<svg viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="11" fill="' . esc_attr( $c['accent'] ) . '"/><path d="M8 22 L20 11 L32 22" fill="none" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.5 20.5 V30 H27.5 V20.5" fill="none" stroke="#fff" stroke-width="3" stroke-linejoin="round"/></svg>';
	}
	if ( 'drain' === $mark ) {
		return '<svg viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="11" fill="' . esc_attr( $c['accent'] ) . '"/><path d="M20 9 C20 9 12 18.5 12 23.5 A8 8 0 0 0 28 23.5 C28 18.5 20 9 20 9Z" fill="#fff"/></svg>';
	}
	return '<svg viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="11" fill="' . esc_attr( $c['accent'] ) . '"/><circle cx="20" cy="20" r="8" fill="#fff"/></svg>';
}

function saj_cr_style( $c ) {
	return '--cr-bg:' . $c['bg'] . ';--cr-bg2:' . $c['bg2'] . ';--cr-ac:' . $c['accent'] . ';--cr-soft:' . $c['soft'];
}

function saj_cr_slug( $key ) { return 'community-recommends-' . $key; }

/* ---------------------------------------------------------------------- hub */

function saj_build_community_hub() {
	$f = saj_community_features();
	$h  = '<div class="cr cr-hub">';
	$h .= '<section class="cr-mast"><div class="wrap"><span class="cr-eyebrow rv">Community Recommends</span>';
	$h .= '<h1 class="rv d1">Sioux Falls businesses and resources <em>we love</em></h1>';
	$h .= '<p class="rv d2">We spend our days helping local businesses get found. Along the way we meet people doing great work. These are the businesses and resources we think Sioux Falls should know about, and why.</p></div></section>';
	$h .= '<section class="cr-list"><div class="wrap"><div class="cr-cards">';
	$i = 0;
	foreach ( $f as $key => $b ) {
		$h .= '<a class="cr-card rv' . ( $i ? ' d' . min( 3, $i ) : '' ) . '" href="/' . saj_cr_slug( $key ) . '/" style="' . esc_attr( saj_cr_style( $b['colors'] ) ) . '">';
		$h .= '<div class="cr-card__top"><span class="cr-card__mark">' . saj_cr_mark( $b['mark'], $b['colors'] ) . '</span><span class="cr-card__kind">' . esc_html( $b['kind'] ) . '</span></div>';
		$h .= '<h2>' . esc_html( $b['name'] ) . '</h2><p>' . esc_html( $b['blurb'] ) . '</p>';
		$h .= '<span class="cr-card__go">Read why we recommend it ' . saj_icon( 'arrow' ) . '</span></a>';
		$i++;
	}
	$h .= '<div class="cr-card cr-card--next rv d1"><span class="cr-card__kind">Coming soon</span><h2>More local favorites</h2><p>We add a new Sioux Falls business here whenever we find one worth telling people about.</p><a class="cr-card__go" href="mailto:{email}?subject=' . rawurlencode( 'Community Recommends suggestion' ) . '">Suggest a business ' . saj_icon( 'arrow' ) . '</a></div>';
	$h .= '</div>';
	$h .= '<div class="cr-why rv"><div><span class="cr-eyebrow">Why we do this</span><h2>Good local businesses deserve to be found</h2></div><p>Community Recommends is not paid placement. No one buys a spot on this page. We feature businesses and resources we genuinely like, and we say so when a feature is something we built ourselves.</p></div>';
	$h .= '</div></section></div>';
	return $h;
}

/* ------------------------------------------------------------------ feature */

function saj_build_community_feature( $key ) {
	$f = saj_community_features();
	$b = $f[ $key ];
	$c = $b['colors'];
	$h  = '<div class="cr cr-feat" style="' . esc_attr( saj_cr_style( $c ) ) . '">';
	$h .= '<section class="cr-hero"><div class="cr-hero__sky" aria-hidden="true"></div><div class="wrap cr-hero__in"><div class="cr-hero__copy">';
	$h .= '<nav class="cr-crumbs rv" aria-label="Breadcrumb"><a href="/">SAJMedia</a><span>/</span><a href="/community-recommends/">Community Recommends</a><span>/</span>' . esc_html( $b['name'] ) . '</nav>';
	$h .= '<span class="cr-badge rv"><i>' . saj_icon( 'star' ) . '</i>Community Recommend</span>';
	$h .= '<h1 class="rv d1"><span class="cr-h1-mark">' . saj_cr_mark( $b['mark'], $c ) . '</span>' . esc_html( $b['name'] ) . '</h1>';
	$h .= '<p class="cr-tag rv d2">' . esc_html( $b['tagline'] ) . '</p>';
	$h .= '<div class="cr-btns rv d3"><a class="cr-btn" href="' . esc_url( $b['url'] ) . '" target="_blank" rel="noopener">Visit ' . esc_html( $b['domain'] ) . ' ' . saj_icon( 'arrow' ) . '</a><a class="cr-btn cr-btn--line" href="#cr-story">Why we recommend it</a></div></div>';
	$h .= '<div class="cr-browser rv d2" aria-hidden="true"><div class="cr-browser__bar"><i></i><i></i><i></i><span>' . esc_html( $b['domain'] ) . '</span></div><div class="cr-browser__body">';
	$h .= '<div class="cr-site__nav"><span class="cr-site__logo">' . saj_cr_mark( $b['mark'], $c ) . '<b>' . esc_html( $b['name'] ) . '</b></span><span class="cr-site__links"><i></i><i></i><i></i></span><span class="cr-site__cta"></span></div>';
	$m  = isset( $b['mock'] ) ? $b['mock'] : array(
		'small' => 'Sioux Falls roofing help for homeowners', 'line' => 'Know what your roof needs', 'em' => 'before anyone sells you one.',
		'check_k' => 'Roof check', 'check_b' => 'Two questions. Your next three steps.', 'chips' => array( 'Hail just hit', 'Water coming in', 'Quote in hand' ),
	);
	$h .= '<div class="cr-site__hero"><small>' . esc_html( $m['small'] ) . '</small><b>' . esc_html( $m['line'] ) . ' <em>' . esc_html( $m['em'] ) . '</em></b></div>';
	$h .= '<div class="cr-site__check"><small>' . esc_html( $m['check_k'] ) . '</small><b>' . esc_html( $m['check_b'] ) . '</b><div>';
	foreach ( $m['chips'] as $chip ) $h .= '<span>' . esc_html( $chip ) . '</span>';
	$h .= '</div></div>';
	if ( 'roof' === $b['mark'] ) $h .= '<svg class="cr-site__roofs" viewBox="0 0 400 80" preserveAspectRatio="none"><path d="M0 80 L40 46 L80 80 L140 30 L200 80 L250 52 L300 80 L350 40 L400 80Z" fill="rgba(255,255,255,.06)"/><path d="M190 80 V58 L240 26 L290 58 V80" fill="none" stroke="#fff" stroke-width="3" opacity=".8"/></svg>';
	$h .= '</div></div></div><svg class="cr-hero__roofline" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0 90 L120 40 L240 90 L380 20 L520 90 L640 52 L760 90 L920 26 L1080 90 L1200 48 L1320 90 L1440 60 L1440 90Z" fill="#fbf8f3"/></svg></section>';

	$h .= '<section class="cr-body" id="cr-story"><div class="wrap cr-body__in"><article class="cr-article rv">' . $b['article'] . '</article>';
	$h .= '<aside class="cr-side"><div class="cr-glance rv d1"><span class="cr-glance__k">At a glance</span><div class="cr-glance__name">' . saj_cr_mark( $b['mark'], $c ) . '<b>' . esc_html( $b['name'] ) . '</b></div><dl>';
	foreach ( $b['glance'] as $g ) $h .= '<dt>' . esc_html( $g[0] ) . '</dt><dd>' . esc_html( $g[1] ) . '</dd>';
	$h .= '</dl><a class="cr-btn cr-btn--full" href="' . esc_url( $b['url'] ) . '" target="_blank" rel="noopener">Visit ' . esc_html( $b['domain'] ) . ' ' . saj_icon( 'arrow' ) . '</a>';
	if ( ! empty( $b['owned'] ) ) $h .= '<p class="cr-glance__note">Built and maintained by SAJMedia.</p>';
	$h .= '</div><div class="cr-from rv d2"><span class="cr-glance__k">From SAJMedia</span><p>We help Sioux Falls home service businesses get found on Google and chosen by customers.</p><a href="/">See what we do ' . saj_icon( 'arrow' ) . '</a></div></aside></div></section>';

	$h .= '<section class="cr-faqsec"><div class="wrap"><div class="cr-faqhead"><span class="cr-eyebrow rv">Questions</span><h2 class="rv d1">About ' . esc_html( $b['name'] ) . '</h2></div>[saj_faq]';
	foreach ( $b['faqs'] as $q ) $h .= '[saj_q q="' . esc_attr( $q[0] ) . '"]' . esc_html( $q[1] ) . '[/saj_q]';
	$h .= '[/saj_faq]</div></section>';

	$h .= '<section class="cr-more"><div class="wrap"><div class="cr-more__in rv"><div><span class="cr-eyebrow">Community Recommends</span><h2>More Sioux Falls businesses we love</h2></div><a class="cr-btn cr-btn--dark" href="/community-recommends/">See all recommendations ' . saj_icon( 'arrow' ) . '</a></div></div></section>';
	return $h . '</div>';
}
