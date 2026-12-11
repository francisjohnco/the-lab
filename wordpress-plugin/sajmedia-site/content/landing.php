<?php
defined( 'ABSPATH' ) || exit;

/* Landing pages for the two free offers. Styles live in assets/saj-landing.css (class prefix rr-). */

function saj_rr_faq( $list ) {
	$h = '[saj_faq]';
	foreach ( $list as $q ) $h .= '[saj_q q="' . esc_attr( $q[0] ) . '"]' . esc_html( $q[1] ) . '[/saj_q]';
	return $h . '[/saj_faq]';
}

function saj_build_rra() {
	$arrow = saj_icon( 'arrow' );
	$meter = function ( $name, $v, $leak = false ) {
		return '<div class="rr-m' . ( $leak ? ' is-leak' : '' ) . '"><div class="rr-mt"><span>' . $name . '</span><em>' . ( $leak ? '<span class="rr-flag">Biggest leak</span>' : '' ) . '<span data-rr-count="' . $v . '">0</span></em></div><div class="rr-bar"><i data-rr-w="' . $v . '"></i></div></div>';
	};
	$mini = function ( $v, $leak = false ) {
		return '<div class="rr-mini"><svg viewBox="0 0 58 58" aria-hidden="true"><circle cx="29" cy="29" r="24" fill="none" stroke="#e3efe9" stroke-width="6"/><circle class="rr-mv" cx="29" cy="29" r="24" fill="none" stroke="' . ( $leak ? '#ff7a59' : 'url(#rr-g)' ) . '" stroke-width="6" stroke-linecap="round" data-rr-to="' . $v . '"/></svg><span data-rr-count="' . $v . '">0</span></div>';
	};
	$card = function ( $n, $name, $q, $items, $sign, $v, $leak, $d ) use ( $mini ) {
		$li = '';
		foreach ( $items as $i ) $li .= '<li>' . $i . '</li>';
		return '<div class="rr-card rv ' . $d . '">' . $mini( $v, $leak ) . '<span class="rr-n">' . $n . '</span><h3>' . $name . '</h3><p class="rr-q">' . $q . '</p><ul>' . $li . '</ul><p class="rr-sym"><b>Leak sign</b>' . $sign . '</p></div>';
	};
	$faq = array(
		array( 'Is the Revenue Recovery Analysis really free?', 'Yes. There is no cost and no contract. We run the analysis, send you the results and walk through them with you. If you want help fixing what we find, we can talk about that, but you are free to take the results and act on them yourself or with anyone else.' ),
		array( 'How fast will I get my results?', 'Usually within 24 hours, based on availability. If we are booked up we will tell you when to expect it. Once it is ready we reach out to set up a short call so Francis can walk you through your scores and the biggest leak.' ),
		array( 'What do you need from me to run it?', 'Your name, business name, phone, email, website and trade. An average job value helps us make the revenue estimate more accurate, but it is optional. We do not need logins or access to any of your accounts for the free analysis.' ),
		array( 'What are the four engines you score?', 'Visibility is whether people find you on Google and Maps. Authority is whether your website and content convince them to choose you. Reputation is whether your reviews earn their trust. Retention is whether past customers come back and send referrals. Revenue leaks when any of the four is weak.' ),
		array( 'How is the monthly leak estimate calculated?', 'We estimate how many potential customers you are losing at your weakest engine, then multiply by a typical close rate and your average job value. The estimate is conservative, and the math is shown in the report so you can check every number and adjust it to what you know about your business.' ),
		array( 'Is the estimate a guarantee of what I will earn?', 'No. It is an estimate based on what we can see from the outside and a few assumptions we show you. Its job is to point you at the biggest problem and give a sense of what it may be costing you, not to promise a result.' ),
		array( 'What kinds of businesses is this for?', 'It is built for local home service businesses, like HVAC, plumbing, electrical, roofing, landscaping, cleaning, pest control, painting, flooring, garage door and drain companies. If your customers find you on Google and call you to their home, the four engines apply to you.' ),
		array( 'Do I have to be in Sioux Falls?', 'No. We are based in Sioux Falls and know this market well, but the analysis works for local businesses anywhere, because the four engines are the same in every town. We look at your own service area and your own competitors.' ),
		array( 'Will you try to sell me something on the call?', 'The call is about your results. We explain your scores, the biggest leak and the first three moves. If you ask about working together we are happy to talk about it, but there is no pressure and the results are yours either way.' ),
		array( 'What happens after the analysis?', 'You get a score for each engine, your biggest leak, the revenue math and three moves in order. Many owners fix the first move themselves. Others ask us to help. Either way you will know exactly where to put your time and money next.' ),
		array( 'Can I request it more than once?', 'Yes. Many owners run it again a few months after making changes to see how their scores moved. Just submit the form again and mention that it is a follow up so we can compare against your last results.' ),
	);

	$h  = '<div class="rr"><svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs><linearGradient id="rr-g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#12908a"/><stop offset="1" stop-color="#14f29c"/></linearGradient></defs></svg>';
	$h .= '<section class="rr-hero"><div class="wrap rr-hero__in"><div>';
	$h .= '<span class="eyebrow rv">Free Revenue Recovery Analysis</span>';
	$h .= '<h1 class="rr-h1 rv d1">Find exactly where your business is <em>leaking revenue</em></h1>';
	$h .= '<p class="rr-lede rv d2">We score the four engines that bring in every local customer, visibility, authority, reputation and retention, then show you the one leak costing you the most and what to fix first.</p>';
	$h .= '<div class="rv d3"><a class="btn btn-primary rr-btn" href="#request">Get my free analysis ' . $arrow . '</a></div>';
	$h .= '<div class="rr-free rv d3"><span><i>&#10003;</i>Free, no contract</span><span><i>&#10003;</i>Results in about 24 hours</span><span><i>&#10003;</i>Walk through it with Francis</span></div></div>';
	$h .= '<div class="rr-inst rv d2" data-rr-fire><span class="rr-sample">Sample report</span><div class="rr-ih"><div><b>Revenue Recovery Analysis</b><small>Example plumbing company</small></div><span class="rr-live"><i></i>Scanning</span></div>';
	$h .= '<div class="rr-gauge"><div class="rr-ring"><svg viewBox="0 0 160 160" aria-hidden="true"><circle class="rr-trk" cx="80" cy="80" r="70" fill="none" stroke-width="14"/><circle class="rr-val" cx="80" cy="80" r="70" fill="none" stroke-width="14" data-rr-to="58"/></svg><div class="rr-ct"><div><b data-rr-count="58">0</b><small>Overall score</small></div></div></div>';
	$h .= '<div class="rr-leak"><small>Estimated monthly leak</small><b>$<span data-rr-count="3120" data-rr-fmt="1">0</span> <span class="rr-mo">/mo</span></b><p>Most of it from <strong>Reputation</strong>. Fix this first.</p></div></div>';
	$h .= '<div class="rr-meters">' . $meter( 'Visibility', 71 ) . $meter( 'Authority', 64 ) . $meter( 'Reputation', 32, true ) . $meter( 'Retention', 55 ) . '</div></div>';
	$h .= '</div></section>';

	$h .= '<section class="sec"><div class="wrap"><div class="rr-head"><span class="eyebrow rv">Where the money goes</span><h2 class="rv d1">Every customer passes through four engines. <em>Revenue leaks between them.</em></h2><p class="rv d2">A homeowner searches, finds you, compares you, calls, and maybe comes back next year. Lose them at any step and the job goes to someone else, usually without you ever knowing.</p></div>';
	$h .= '<div class="rr-pipe rv"><svg viewBox="0 0 1100 215" aria-hidden="true"><defs><linearGradient id="rr-pg" gradientUnits="userSpaceOnUse" x1="110" y1="0" x2="990" y2="0"><stop offset="0" stop-color="#12908a"/><stop offset="1" stop-color="#14f29c"/></linearGradient></defs>';
	$h .= '<path d="M110 80 H990" stroke="#d6e8df" stroke-width="56" stroke-linecap="round"/><path d="M110 80 H990" stroke="url(#rr-pg)" stroke-width="30" stroke-linecap="round" opacity=".9"/><path class="rr-flow" d="M110 80 H990" stroke="#fff" stroke-width="4" stroke-linecap="round" opacity=".7" fill="none"/>';
	$h .= '<g fill="#0c302c"><circle cx="110" cy="80" r="34"/><circle cx="330" cy="80" r="34"/><circle cx="550" cy="80" r="34"/><circle cx="770" cy="80" r="34"/><circle cx="990" cy="80" r="34"/></g>';
	$h .= '<g fill="#14f29c" font-family="Source Sans 3, sans-serif" font-weight="800" font-size="26" text-anchor="middle"><text x="110" y="89">&#8981;</text><text x="330" y="89">1</text><text x="550" y="89">2</text><text x="770" y="89">3</text><text x="990" y="89">4</text></g>';
	$h .= '<g fill="#ff7a59"><path class="rr-drip" d="M220 112 q8 12 0 20 q-8 -8 0 -20z"/><path class="rr-drip" style="animation-delay:.8s" d="M440 112 q8 12 0 20 q-8 -8 0 -20z"/><path class="rr-drip" style="animation-delay:.3s" d="M654 112 q10 15 0 25 q-10 -10 0 -25z"/><path class="rr-drip" style="animation-delay:1.4s" d="M668 112 q8 12 0 20 q-8 -8 0 -20z"/><path class="rr-drip" style="animation-delay:1.1s" d="M880 112 q8 12 0 20 q-8 -8 0 -20z"/></g>';
	$h .= '<g font-family="Inter, sans-serif" font-size="15" font-weight="600" fill="#c2462a" text-anchor="middle"><text x="220" y="200">Never found</text><text x="440" y="200">Picked a competitor</text><text x="660" y="200">Did not trust you</text><text x="880" y="200">Never came back</text></g></svg>';
	$h .= '<div class="rr-stages"><div><i>&#8981;</i><b>Search</b><small>Someone needs you</small></div><div><i>1</i><b>Visibility</b><small>Do they find you</small><em>Leak, never found</em></div><div><i>2</i><b>Authority</b><small>Do they choose you</small><em>Leak, picked a competitor</em></div><div><i>3</i><b>Reputation</b><small>Do they trust you</small><em>Leak, did not trust you</em></div><div><i>4</i><b>Retention</b><small>Do they come back</small><em>Leak, never came back</em></div></div></div></div></section>';

	$h .= '<section class="sec cream"><div class="wrap"><div class="rr-head"><span class="eyebrow rv">What we score</span><h2 class="rv d1">Four engines, <em>one clear answer</em></h2><p class="rv d2">Each engine gets a score out of 100, based on what we can see from the outside, the same way your customers see you.</p></div><div class="rr-eng" data-rr-fire>';
	$h .= $card( '01', 'Visibility', 'Do people find you?', array( 'Where you show up on Google Maps across your area', 'Google Business Profile completeness', 'Name, address and phone consistency' ), 'Calls dry up outside your own neighborhood.', 71, false, '' );
	$h .= $card( '02', 'Authority', 'Do they choose you?', array( 'Website speed and click to call on phones', 'A real page for each main service', 'Photos of real jobs and clear answers' ), 'Visitors look around, then call someone else.', 64, false, 'd1' );
	$h .= $card( '03', 'Reputation', 'Do they trust you?', array( 'Review count and rating next to the top three', 'How recent your reviews are', 'Whether you reply to them' ), 'You get compared and lose to fewer, newer reviews.', 32, true, 'd2' );
	$h .= $card( '04', 'Retention', 'Do they come back?', array( 'Follow up after the job', 'Seasonal reminders and repeat work', 'Referral asks' ), 'Past customers hire someone else next time.', 55, false, 'd3' );
	$h .= '</div></div></section>';

	$h .= '<section class="sec dark"><div class="wrap"><div class="rr-head"><span class="eyebrow rv">The math, shown</span><h2 class="rv d1">We put a number on the leak</h2><p class="rv d2">Every analysis includes a conservative estimate of what the biggest leak costs you each month, with the math shown so you can check it.</p></div>';
	$h .= '<div class="rr-math rv" data-rr-fire><div class="rr-tile"><b data-rr-count="12">0</b><small>Calls a month going to competitors</small></div><span class="rr-op">&times;</span><div class="rr-tile"><b><span data-rr-count="40">0</span>%</b><small>Your usual close rate</small></div><span class="rr-op">&times;</span><div class="rr-tile"><b>$<span data-rr-count="650">0</span></b><small>Average job</small></div><span class="rr-op">=</span><div class="rr-tile is-res"><b>$<span data-rr-count="3120" data-rr-fmt="1">0</span></b><small>Revenue leaking every month</small></div></div>';
	$h .= '<p class="rr-note rv">Example numbers only. Your analysis uses your own trade, average job and close rate.</p></div></section>';

	$h .= '<section class="sec"><div class="wrap rr-get"><div class="rr-report rv"><div class="rr-sheet rr-s1"></div><div class="rr-sheet rr-s2"><h4>Revenue Recovery scorecard</h4><div class="rr-row"><span>Visibility</span><em>71</em></div><div class="rr-row"><span>Authority</span><em>64</em></div><div class="rr-row is-leak"><span>Reputation</span><em>32</em></div><div class="rr-row"><span>Retention</span><em>55</em></div><span class="rr-pill">Fix first, Reputation</span></div></div>';
	$h .= '<div><div class="rr-head" style="margin-bottom:30px"><span class="eyebrow rv">What you get</span><h2 class="rv d1">A clear picture, <em>not a sales pitch</em></h2></div><div class="rr-list">';
	foreach ( array( array( 'A score for each engine', 'Where you are strong and where you are weak, out of 100.' ), array( 'Your biggest leak', 'The one engine costing you the most right now.' ), array( 'The revenue math', 'A conservative monthly estimate with every number shown.' ), array( 'What to fix first', 'Three moves in order, that you can do yourself or with anyone.' ) ) as $i => $x ) {
		$h .= '<div class="rr-li rv' . ( $i ? ' d' . $i : '' ) . '"><i>' . ( $i + 1 ) . '</i><div><b>' . $x[0] . '</b><p>' . $x[1] . '</p></div></div>';
	}
	$h .= '</div></div></div></section>';

	$h .= '<section class="sec cream"><div class="wrap"><div class="rr-head rr-center"><span class="eyebrow rv">How it works</span><h2 class="rv d1">Three steps, <em>no cost</em></h2></div><div class="rr-steps">';
	$h .= '<div class="rr-st rv"><i>1</i><b>Request it</b><p>Tell us your business name, website and trade. It takes two minutes.</p></div>';
	$h .= '<div class="rr-st rv d1"><i>2</i><b>We score your engines</b><p>Usually within 24 hours, based on availability. We look at your profile, website, reviews and follow up the way customers see them.</p></div>';
	$h .= '<div class="rr-st rv d2"><i>3</i><b>Walk through it together</b><p>Francis goes over your results on a short call and answers your questions.</p></div></div></div></section>';

	$h .= '<section class="sec dark" id="request"><div class="wrap rr-formsec"><div><span class="eyebrow rv">Free analysis</span><h2 class="rr-fh rv d1">Stop guessing where your customers go</h2><p class="rv d2 rr-fp">Most owners know something is off but not what. This shows you, in plain numbers, and it is free.</p>';
	$h .= '<div class="rr-you rv d3"><img src="' . esc_url( SAJ_URL . 'assets/francis.jpg' ) . '" alt="Francis, founder of SAJMedia" width="64" height="64" loading="lazy"><div><b>Francis, SAJMedia</b><small>Local marketing for home service businesses</small></div></div></div>';
	$h .= '[saj_lead_form type="rra"]</div></section>';

	$h .= '<section class="sec"><div class="wrap"><div class="rr-head rr-center"><span class="eyebrow rv">Questions</span><h2 class="rv d1">About the free analysis</h2></div>' . saj_rr_faq( $faq ) . '</div></section>';
	return $h . '</div>';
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
