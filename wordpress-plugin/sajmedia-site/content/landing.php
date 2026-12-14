<?php
defined( 'ABSPATH' ) || exit;

/* Landing pages for the two free offers. Styles live in assets/saj-landing.css (class prefix rr-). */

function saj_rr_faq( $list ) {
	$h = '[saj_faq]';
	foreach ( $list as $q ) $h .= '[saj_q q="' . esc_attr( $q[0] ) . '"]' . esc_html( $q[1] ) . '[/saj_q]';
	return $h . '[/saj_faq]';
}

/* Free revenue leak check (v2.5.0). The check itself is TownScore's leak.js, loaded only on this page
   (see saj_leak_check_scripts in sajmedia-site.php), so every result also lands in the TownScore leads inbox. */
function saj_build_leak_check() {
	$opts = '';
	for ( $i = 1; $i <= 10; $i++ ) $opts .= '<option value="' . ( $i * 10 ) . '"' . ( 5 === $i ? ' selected' : '' ) . '>' . $i . ( 5 === $i ? ' (not sure? leave it)' : '' ) . '</option>';
	$h  = '<section class="phero z-hero lkx-hero"><div class="wrap"><div class="z-hero-copy">[saj_crumbs current="Revenue leak check"]<h1>Free Revenue Leak Check</h1>';
	$h .= '<p class="lead">See how many people in your town search for what you do and end up calling someone else. Pick your business and add what a typical job brings in. It takes about a minute.</p></div>';
	$h .= '<div class="lkx" id="get-score"><div class="lk-wrap">';
	$h .= '<div class="lk-card" id="lkStep1"><label class="sf-label" for="lkBiz">Your business</label><input class="sf-input lk-big" id="lkBiz" placeholder="Your business name" data-bizpick autocomplete="off"><input type="hidden" id="lkPlace" data-fill="placeId"><input type="hidden" id="lkCity" data-fill="city"><input type="hidden" id="lkPhone" data-fill="phone"><p class="lk-fine">We only use what Google already shows about your business.</p></div>';
	$h .= '<form class="lk-card" id="lkStep2" hidden novalidate><div class="lk-found" id="lkFound"></div><h3 class="lk-h">Two things Google can\'t tell us</h3><div class="score-form-row">';
	$h .= '<div class="sf-group"><label class="sf-label" for="lkJob">What does a typical job bring in?</label><div class="lk-money"><span>$</span><input class="sf-input" id="lkJob" inputmode="decimal" placeholder="450" required></div></div>';
	$h .= '<div class="sf-group"><label class="sf-label" for="lkBook">Out of 10 people who call, how many book?</label><select class="sf-select" id="lkBook">' . $opts . '</select></div></div>';
	$h .= '<h3 class="lk-h">Where should we send your full report?</h3><div class="score-form-row"><div class="sf-group"><label class="sf-label" for="lkName">Your name</label><input class="sf-input" id="lkName" autocomplete="name"></div>';
	$h .= '<div class="sf-group"><label class="sf-label" for="lkEmail">Email</label><input class="sf-input" id="lkEmail" type="email" autocomplete="email" placeholder="you@yourbusiness.com" required></div></div>';
	$h .= '<div class="sf-error" id="lkErr"></div><button type="submit" class="sf-submit">Show me what I\'m missing</button><p class="lk-fine">Free, no credit card. Francis follows up himself, and you can tell him no.</p></form>';
	$h .= '<div class="lk-card lk-scan" id="lkStep3" hidden><div class="lk-radar"><i></i><b></b></div><h3 class="lk-h" id="lkScanT">Checking 25 spots around town</h3><p class="lk-fine" id="lkScanS">Searching Google Maps the way your customers do.</p></div>';
	$h .= '<div class="lk-card lk-res" id="lkStep4" hidden></div>';
	$h .= '<noscript><p class="lk-fine">The leak check needs JavaScript. You can still <a href="{book}">book your Revenue Recovery Plan call</a>.</p></noscript></div></div></div></section>';
	$h .= '<section class="lkx-next"><div class="wrap"><h2>What happens after the check</h2><ol>';
	$h .= '<li><b>You see the leak</b><span>How much of town sees you in the top 3 on Google Maps, and what the rest is worth in jobs.</span></li>';
	$h .= '<li><b>You get your Revenue Recovery Plan</b><span>On a free call, Francis confirms where the money is leaking and which engines would win it back.</span></li>';
	$h .= '<li><b>You pick the speed</b><span>All three packages work toward the same result. More work each month means results tend to come faster.</span></li>';
	$h .= '</ol><a class="btn btn-primary" href="{book}">Get my Revenue Recovery Plan ' . saj_icon( 'arrow' ) . '</a></div></section>';
	return $h;
}

function saj_build_review_app() {
	$arrow = saj_icon( 'arrow' );
	$faq = array(
		array( 'Is the review app really free?', 'Yes. The manual version of the RankAPro review app is free. You request it, we build it for your business, then we call you to set it up and show you how to use it. There is no contract and nothing to pay.' ),
		array( 'How do I send review requests with it?', 'You choose how to reach each customer. Send a text message, send an email, or show a QR code they can scan with their phone camera. Each one takes them straight to the place to leave your Google review.' ),
		array( 'What does manual mean?', 'You decide when to send each request. Nothing goes out on its own. Many owners send the request right after finishing a job, while the customer is happy and the work is fresh in their mind.' ),
		array( 'Is there a version that sends requests automatically?', 'Yes. Automated review requests are part of our paid plans. The free app is the manual version, so you can start building reviews today and decide later if you want it automated.' ),
		array( 'How long does setup take?', 'We build the app after you request it, then call you to set it up together and walk you through sending your first request. The call usually takes just a few minutes.' ),
		array( 'Do I need any technical skills?', 'No. If you can send a text message, you can use the app. We set it up for you and show you how it works on the call, and you can reach out any time you have a question.' ),
		array( 'Is asking for reviews allowed by Google?', 'Yes. Google allows businesses to ask customers for reviews. What it does not allow is paying for reviews, offering rewards for them, or only asking happy customers. The app sends the same request to every customer you choose, which keeps you within the rules.' ),
		array( 'Why do Google reviews matter so much?', 'Reviews are often what a homeowner looks at first when comparing two companies. A steady flow of recent, honest reviews helps you get chosen, and reviews are also one of the signals that can help your business show up in Google Maps.' ),
		array( 'What kinds of businesses can use it?', 'Any local business that wants more Google reviews, and it fits home service businesses especially well, like HVAC, plumbing, roofing, cleaning, landscaping and garage door companies, where customers decide based on trust.' ),
		array( 'Do I need a Google Business Profile?', 'Yes, the app sends customers to your Google Business Profile to leave a review, so you need a verified profile. If you do not have one set up yet, tell us on the form and we will point you in the right direction.' ),
		array( 'What happens after I submit the form?', 'We build your app and then call you to set it up. On the call we show you how to send a request by text, email and QR code, and answer any questions you have.' ),
	);
	$h  = '<div class="rr">';
	$h .= '<section class="rr-hero"><div class="wrap rr-hero__in"><div>';
	$h .= '<span class="eyebrow rv">Free RankAPro review app</span>';
	$h .= '<h1 class="rr-h1 rv d1">Get more Google reviews with a <em>free review app</em></h1>';
	$h .= '<p class="rr-lede rv d2">Ask every customer for a Google review by text, email or QR code. Request it, we build it for your business, then we call you to set it up and show you how it works.</p>';
	$h .= '<div class="rv d3"><a class="btn btn-primary rr-btn" href="#request">Request my free app ' . $arrow . '</a></div>';
	$h .= '<div class="rr-free rv d3"><span><i>&#10003;</i>Free, no contract</span><span><i>&#10003;</i>We set it up for you</span><span><i>&#10003;</i>Text, email or QR code</span></div></div>';
	$h .= '<div class="rr-app rv d2"><div class="rr-phone"><div class="rr-screen"><div class="rr-mh">Messages</div><div class="rr-bub rr-out">Thanks for choosing us today! Would you leave us a quick Google review?</div><div class="rr-link">&#9733; Leave a Google review</div><div class="rr-bub rr-in">Done! Great work today</div></div></div>';
	$h .= '<div class="rr-qr"><div class="rr-qrc" aria-hidden="true"><span>QR</span></div><b>Scan to review</b></div>';
	$h .= '<div class="rr-mail"><small>Email</small><b>How did we do?</b><span>&#9733;&#9733;&#9733;&#9733;&#9733;</span></div></div>';
	$h .= '</div></section>';

	$h .= '<section class="sec"><div class="wrap"><div class="rr-head"><span class="eyebrow rv">Three ways to ask</span><h2 class="rv d1">Reach every customer <em>the way they like</em></h2><p class="rv d2">Some customers answer texts, some live in their inbox, and some are standing right in front of you. The app covers all three.</p></div><div class="rr-eng rr-eng--3">';
	foreach ( array( array( '01', 'By text', 'Send a short message with your review link right after the job. Most people read texts within minutes.' ), array( '02', 'By email', 'Send a friendly email with a one tap review button, good for customers who prefer email.' ), array( '03', 'By QR code', 'Show the code on your phone, a card or an invoice. They scan it with their camera and leave a review on the spot.' ) ) as $i => $x ) {
		$h .= '<div class="rr-card rv' . ( $i ? ' d' . $i : '' ) . '"><span class="rr-n">' . $x[0] . '</span><h3>' . $x[1] . '</h3><p class="rr-q" style="font-weight:500;color:var(--muted)">' . $x[2] . '</p></div>';
	}
	$h .= '</div></div></section>';

	$h .= '<section class="sec cream"><div class="wrap"><div class="rr-head rr-center"><span class="eyebrow rv">How it works</span><h2 class="rv d1">Free, and we <em>set it up for you</em></h2></div><div class="rr-steps">';
	$h .= '<div class="rr-st rv"><i>1</i><b>Request it</b><p>Fill out the short form with your business details.</p></div>';
	$h .= '<div class="rr-st rv d1"><i>2</i><b>We build it</b><p>We set up the app with your business name and your Google review link.</p></div>';
	$h .= '<div class="rr-st rv d2"><i>3</i><b>We call you</b><p>We walk you through it and you send your first request together.</p></div></div></div></section>';

	$h .= '<section class="sec dark" id="request"><div class="wrap rr-formsec"><div><span class="eyebrow rv">Free review app</span><h2 class="rr-fh rv d1">More reviews start with asking every customer</h2><p class="rv d2 rr-fp">The free app makes it easy to ask, every time. Request it and we will take it from there.</p>';
	$h .= '<div class="rr-you rv d3"><img src="' . esc_url( SAJ_URL . 'assets/francis.jpg' ) . '" alt="Francis, founder of SAJMedia" width="64" height="64" loading="lazy"><div><b>Francis, SAJMedia</b><small>We will call you to set it up</small></div></div></div>';
	$h .= '[saj_lead_form type="reviewapp"]</div></section>';

	$h .= '<section class="sec"><div class="wrap"><div class="rr-head rr-center"><span class="eyebrow rv">Questions</span><h2 class="rv d1">About the free review app</h2></div>' . saj_rr_faq( $faq ) . '</div></section>';
	return $h . '</div>';
}
