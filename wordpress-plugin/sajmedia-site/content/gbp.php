<?php
defined( 'ABSPATH' ) || exit;

/*
 * Weekly Google Business Profile posts, in publishing order.
 * Rotation: service spotlight, helpful tip, offer. Three offers take turns.
 * No phone numbers anywhere (Google rejects posts that include one).
 * 'url' is where the button on the post page sends people. 'fallback' is used
 * if that page is not live yet when the post publishes.
 */
return array(

'gbp-local-seo' => array(
	'type' => 'service', 'image' => 'gbp-01-local-seo.jpg',
	'title' => 'Local SEO for Sioux Falls Home Service Companies',
	'text'  => 'When a homeowner in Sioux Falls searches for a plumber, roofer or HVAC company, the businesses that show up first get the calls. Local SEO is how you earn that spot, with a strong Google profile, consistent listings and pages built for the work you want more of.',
	'button' => 'See how local SEO works', 'url' => '/internet-marketing-service/local-seo/', 'fallback' => '/internet-marketing-service/',
),

'gbp-painters-spring' => array(
	'type' => 'tip', 'image' => 'gbp-02-painters-spring.jpg',
	'title' => 'Painters, Get Booked Before Spring',
	'text'  => 'Winter is when homeowners plan spring projects. Painting contractors who post recent work, ask for reviews and keep their Google profile active now are the ones with a full schedule in April. Our guide covers what to do this month.',
	'button' => 'Read the guide', 'url' => '/painters-get-booked-before-spring/', 'fallback' => '/home-service-marketing-articles/',
),

'gbp-offer-rra-1' => array(
	'type' => 'offer', 'offer' => 'rra', 'image' => 'gbp-03-revenue-recovery.jpg',
	'title' => 'Free Revenue Recovery Analysis',
	'text'  => 'Where is your business losing customers? We score your visibility, authority, reputation and retention, then show you the biggest revenue leak and what to fix first. It is free, and we walk through the results with you.',
	'button' => 'Get my free analysis', 'url' => '/marketing-consultant/revenue-recovery-analysis/', 'fallback' => '/call/',
),

'gbp-reviews' => array(
	'type' => 'service', 'image' => 'gbp-04-google-reviews.jpg',
	'title' => 'More Google Reviews, the Right Way',
	'text'  => 'Reviews are often the deciding factor when a homeowner compares two contractors. We help Sioux Falls home service businesses ask every customer at the right moment, reply to every review and keep a steady stream coming in, without breaking Google rules.',
	'button' => 'See our review system', 'url' => '/internet-marketing-service/google-review-management/', 'fallback' => '/internet-marketing-service/',
),

'gbp-football' => array(
	'type' => 'tip', 'image' => 'gbp-05-website-football.jpg',
	'title' => 'Your Website Is the Football, Not the Team',
	'text'  => 'An NFL ball costs about $160. The players cost millions. Your website works the same way, essential but not what wins. Our new guide shows the four positions that actually bring in local customers, and where to start this week.',
	'button' => 'Read the guide', 'url' => '/your-website-is-the-football/', 'fallback' => '/home-service-marketing-articles/',
),

'gbp-offer-review-app-1' => array(
	'type' => 'offer', 'offer' => 'reviewapp', 'image' => 'gbp-06-free-review-app.jpg',
	'title' => 'Free Review App for Local Businesses',
	'text'  => 'Ask for Google reviews by text, email or QR code with our free review app. Request it, we set it up for your business, then we call you to show you how it works. No cost and no contract.',
	'button' => 'Request the free app', 'url' => '/free-review-app/', 'fallback' => '/internet-marketing-service/google-review-management/',
),

'gbp-websites' => array(
	'type' => 'service', 'image' => 'gbp-07-websites.jpg',
	'title' => 'Websites Built to Get Calls',
	'text'  => 'Most contractor websites look fine and still do not get calls. We build Sioux Falls home service websites around what homeowners need on a phone, a clear service list, real project photos, fast pages and a tap to call button on every screen.',
	'button' => 'See website options', 'url' => '/website-designer/', 'fallback' => '/pricing/',
),

'gbp-plumber-emergency' => array(
	'type' => 'tip', 'image' => 'gbp-08-plumber-emergency.jpg',
	'title' => 'Winning Emergency Calls From Google',
	'text'  => 'Frozen pipe season means urgent searches. Plumbers who show up first, with accurate hours and fresh reviews, win those calls in minutes. Our guide covers the setup that matters most when homeowners need help right now.',
	'button' => 'Read the guide', 'url' => '/plumber-emergency-calls-google/', 'fallback' => '/home-service-marketing-articles/',
),

'gbp-offer-growth-1' => array(
	'type' => 'offer', 'offer' => 'growth', 'image' => 'gbp-09-growth-strategy.jpg',
	'title' => 'Free Growth Strategy Call',
	'text'  => 'Not sure what your business needs next, more calls, more reviews or a better website? Book a free 20 minute growth strategy call. We look at where you show up today and the fastest path to more booked jobs.',
	'button' => 'Book a no-pressure call', 'url' => '/call/', 'fallback' => '/pricing/',
),

'gbp-citations' => array(
	'type' => 'service', 'image' => 'gbp-10-citations.jpg',
	'title' => 'Consistent Listings Everywhere',
	'text'  => 'If your business name, address or phone number is different across directories, Google gets less confident about showing you. We clean up and build citations for Sioux Falls home service companies so every listing matches.',
	'button' => 'Learn about citations', 'url' => '/internet-marketing-service/business-citation-services/', 'fallback' => '/internet-marketing-service/local-seo/',
),

'gbp-landscaping-calendar' => array(
	'type' => 'tip', 'image' => 'gbp-11-landscaping-calendar.jpg',
	'title' => 'A Marketing Calendar for Lawn and Landscape',
	'text'  => 'The landscapers with a full spring schedule started marketing in February. Our seasonal calendar shows what to promote each month, from early booking specials to fall cleanups, so you are never scrambling when the season hits.',
	'button' => 'Read the guide', 'url' => '/landscaping-seasonal-marketing-calendar/', 'fallback' => '/home-service-marketing-articles/',
),

'gbp-offer-rra-2' => array(
	'type' => 'offer', 'offer' => 'rra', 'image' => 'gbp-12-revenue-recovery.jpg',
	'title' => 'Find Where Your Revenue Is Leaking',
	'text'  => 'Most owners know something is off but not what. Our free Revenue Recovery Analysis scores the four engines behind every local customer and puts a number on the biggest leak, with the math shown. Results within 24 hours, based on availability.',
	'button' => 'Get my free analysis', 'url' => '/marketing-consultant/revenue-recovery-analysis/', 'fallback' => '/call/',
),

);
