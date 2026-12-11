<?php
defined( 'ABSPATH' ) || exit;
/*
 * One entry per home service trade. Drives the trade pages, the industries hub,
 * the homepage grid, menus and article grouping.
 * gbp: Google Business Profile categories worth checking for that trade.
 */
return array(

'hvac' => array(
	'name' => 'HVAC', 'slug' => 'hvac-marketing', 'icon' => 'hvac', 'link' => 'HVAC marketing',
	'seo_title' => 'HVAC Marketing in Sioux Falls | More Calls for HVAC Companies',
	'seo_desc'  => 'HVAC marketing that fills the schedule in every season. Local SEO, Google Business Profile, reviews and websites for heating and cooling companies. Free growth call.',
	'keyword'   => 'hvac marketing',
	'h1' => 'HVAC marketing that keeps your trucks busy', 'em' => 'in every season.',
	'lede' => 'When a furnace quits in January, homeowners call whoever Google shows first. We help heating and cooling companies in Sioux Falls and beyond be that company, then turn the calls into maintenance customers who come back every year.',
	'card' => array( 'Rank for furnace, AC and heat pump searches', 'Google Business Profile built for HVAC', 'Review system that runs after every job', 'Website made to book service calls' ),
	'pains' => array(
		array( 'Feast or famine', 'Phones ring nonstop during the first cold snap and go quiet in spring and fall. Your marketing should work hardest when demand is lowest.' ),
		array( 'Emergency searches go to the map', 'Someone with no heat does not scroll. They call one of the three companies in the map pack, so that is where you need to be.' ),
		array( 'Lead services eat your margin', 'Shared leads get sold to four other companies. Your own rankings and reviews bring in calls that belong only to you.' ),
	),
	'searches' => array( 'furnace repair near me', 'ac repair sioux falls', 'hvac company near me', 'heat pump installation', 'furnace not blowing hot air', 'hvac maintenance plan' ),
	'plan' => array(
		array( 'Own the emergency searches', 'Service pages for furnace repair, AC repair and replacement, each tied to the matching service on your Google Business Profile.' ),
		array( 'Fill the shoulder seasons', 'Content and posts that promote tune ups, maintenance plans and replacements during the months when repair calls slow down.' ),
		array( 'Turn jobs into reviews', 'Every finished call triggers a simple review request, so your rating keeps climbing without you having to remember.' ),
	),
	'gbp' => array(
		array( 'HVAC contractor', 'Usually the best primary category' ),
		array( 'Heating contractor', 'For furnace and boiler work' ),
		array( 'Air conditioning contractor', 'For cooling installs and repair' ),
		array( 'Furnace repair service', 'If repair is a big share of your calls' ),
	),
	'body' => '<p>Most HVAC companies do not have a marketing problem. They have a timing problem. The phone rings off the hook during the first hard freeze and the first heat wave, and then everyone scrambles for work in April and October. Good HVAC marketing smooths that out.</p><p>We start with the searches that make you money right away: furnace repair, AC repair, no heat and system replacement. Each one gets a page that answers the homeowner\'s question, shows your service area and makes calling you the obvious next step. Then we use the slow months to sell what keeps you steady, like maintenance agreements and planned replacements, so next winter starts with a full calendar.</p>',
	'faq' => array(
		array( 'How long does HVAC SEO take to work?', 'Google Business Profile changes and review growth often show movement within the first couple of months. Ranking a website page for competitive searches like furnace repair usually takes longer, often several months, depending on your competition and how established your site already is.' ),
		array( 'Should my HVAC company run Google ads too?', 'Ads can fill gaps quickly, especially during slow seasons, but they stop the moment you stop paying. We focus first on rankings, your profile and reviews, because those keep working. If ads make sense for your goals, we will tell you.' ),
		array( 'Do you work with HVAC companies outside Sioux Falls?', 'Yes. We are based in Sioux Falls and know the local market well, and the same system works for heating and cooling companies in other cities.' ),
	),
),

'plumbing' => array(
	'name' => 'Plumbing', 'slug' => 'plumber-marketing', 'icon' => 'pipe', 'link' => 'Plumber marketing',
	'seo_title' => 'Plumber Marketing and SEO | Get More Plumbing Calls',
	'seo_desc'  => 'Marketing for plumbers that wins the urgent "plumber near me" calls. Local SEO, Google Business Profile, reviews and websites for plumbing companies. Free growth call.',
	'keyword'   => 'plumber marketing',
	'h1' => 'Plumber marketing that wins', 'em' => 'the call that matters.',
	'lede' => 'A burst pipe or a backed up drain is a call made in a hurry. We help plumbing companies show up first, look trustworthy at a glance and make it easy to call before the homeowner tries the next listing.',
	'card' => array( 'Rank for emergency and repair searches', 'Google Business Profile set up for plumbers', 'More five star reviews after every job', 'Pages for water heaters, drains and repipes' ),
	'pains' => array(
		array( 'Urgent calls are won in seconds', 'Homeowners with water on the floor pick from the first few results. If your profile is weak or your number is hard to find, the call goes elsewhere.' ),
		array( 'Every job looks the same online', 'A clogged sink and a water heater replacement are very different jobs. If your website lumps them together, you rank for neither.' ),
		array( 'Reviews decide the tie', 'When two plumbers sit side by side on the map, the one with more recent reviews and replies usually gets the call.' ),
	),
	'searches' => array( 'plumber near me', 'emergency plumber', 'water heater replacement', 'clogged drain', 'sump pump repair', 'leaking pipe repair' ),
	'plan' => array(
		array( 'One page per money service', 'Water heaters, drains, sewer lines, sump pumps and repipes each get their own page, written the way homeowners describe the problem.' ),
		array( 'A profile built for urgency', 'Correct categories, services, hours and photos, plus a clear call button, so your listing earns the click in a stressful moment.' ),
		array( 'Steady review growth', 'An automatic request after every job and help replying to reviews, so your rating and review count keep moving.' ),
	),
	'gbp' => array(
		array( 'Plumber', 'The standard primary category' ),
		array( 'Drainage service', 'If drain and sewer work is a big part of your business' ),
		array( 'Water heater installation service', 'Check that it appears in your category list' ),
		array( 'Septic system service', 'Only if you actually offer it' ),
	),
	'body' => '<p>Plumbing is one of the most competitive trades on Google because almost every call is urgent. That cuts both ways. The plumber who shows up first and looks trustworthy gets the job without a bidding war, and everyone else never hears about it.</p><p>Our plumber marketing focuses on three things: showing up in the map pack for "plumber near me" style searches, ranking separate pages for your best paying services, and building a review profile that makes the decision easy. We also make sure your phone number, hours and service area are consistent everywhere online, because mismatched details quietly hold back local rankings.</p>',
	'faq' => array(
		array( 'Can you help me rank for "plumber near me"?', '"Near me" results come mostly from the map pack, which is driven by your Google Business Profile, your distance from the searcher, your reviews and your website. We work on every part you can control. Nobody can guarantee a position, and you should be wary of anyone who does.' ),
		array( 'Should I list emergency service on my profile?', 'Only if you actually answer the phone after hours. Listing hours you do not keep leads to missed calls and bad reviews. If you do offer it, we make sure it is clear on your profile and website.' ),
		array( 'What does plumber marketing cost?', 'Our plans start at $299 a month, and every plan is listed on our pricing page. On a free growth call we will tell you which one fits your goals.' ),
	),
),

'electrical' => array(
	'name' => 'Electrical', 'slug' => 'electrician-marketing', 'icon' => 'bolt', 'link' => 'Electrician marketing',
	'seo_title' => 'Electrician Marketing and SEO | More Calls for Electricians',
	'seo_desc'  => 'Marketing for electricians that brings in panel upgrades, EV chargers and service calls. Local SEO, Google Business Profile, reviews and websites. Free growth call.',
	'keyword'   => 'electrician marketing',
	'h1' => 'Electrician marketing for the jobs', 'em' => 'you actually want.',
	'lede' => 'Homeowners searching for an electrician want someone licensed, careful and on time. We help electrical contractors prove that online and rank for the higher value work, like panel upgrades, EV chargers and generators.',
	'card' => array( 'Rank for panel, EV charger and repair searches', 'Google Business Profile built for electricians', 'Reviews that show you are safe and reliable', 'Website that turns visits into estimates' ),
	'pains' => array(
		array( 'Small calls crowd out big ones', 'If all your marketing says is "electrician," you get outlet repairs. Specific pages bring in the panel upgrades and remodel work.' ),
		array( 'Trust is everything', 'People are letting you work on something that can burn their house down. Licensing, reviews and real photos matter more than clever slogans.' ),
		array( 'New services, no visibility', 'EV chargers, generators and smart home work are growing fast, but most electricians never build pages for them.' ),
	),
	'searches' => array( 'electrician near me', 'panel upgrade cost', 'ev charger installation', 'whole house generator installer', 'outlet not working', 'licensed electrician sioux falls' ),
	'plan' => array(
		array( 'Pages for high value work', 'Panel upgrades, EV chargers, generators, lighting and remodel wiring each get a page that explains the job and invites an estimate.' ),
		array( 'Proof you can be trusted', 'License and insurance details, real project photos and reviews that mention clean, careful work, all where homeowners will see them.' ),
		array( 'A profile that matches your services', 'Categories and services on your Google Business Profile that line up with your website, so Google understands what you do.' ),
	),
	'gbp' => array(
		array( 'Electrician', 'The standard primary category' ),
		array( 'Electrical installation service', 'For install focused work' ),
		array( 'Lighting contractor', 'If lighting design or installs are a focus' ),
		array( 'Electric vehicle charging station contractor', 'Check that it appears in your category list' ),
	),
	'body' => '<p>Electricians often get stuck marketing themselves as "an electrician" and nothing more. Google takes that literally, and you end up ranking for small repair calls while the larger jobs go to whoever bothered to explain them.</p><p>We build your online presence around the work you want more of. If panel upgrades and EV chargers are your best jobs, those get their own pages, their own services on your Google Business Profile and their own review requests. Homeowners researching a big project find a clear explanation from you, not a generic page, and that is usually what earns the estimate.</p>',
	'faq' => array(
		array( 'Do I need separate pages for each electrical service?', 'For your main money services, yes. A page about panel upgrades can rank for panel upgrade searches. A single services page that lists twenty things rarely ranks for any of them.' ),
		array( 'Should I show my license number online?', 'Showing your license and insurance status builds trust, and some states have rules about advertising electrical work. Check your state requirements and we will display it the way you prefer.' ),
		array( 'How do you get more reviews for electricians?', 'We set up an automatic text or email after each job with a direct link to your Google review form. Asking every customer, every time, is what makes the count grow.' ),
	),
),

'roofing' => array(
	'name' => 'Roofing', 'slug' => 'roofing-marketing', 'icon' => 'roof', 'link' => 'Roofer marketing',
	'seo_title' => 'Roofing Marketing and SEO | More Roofing Leads, Less Waste',
	'seo_desc'  => 'Roofing marketing that builds trust before the first inspection. Local SEO, Google Business Profile, reviews and project photo strategy for roofers. Free growth call.',
	'keyword'   => 'roofing marketing',
	'h1' => 'Roofing marketing that earns trust', 'em' => 'before the inspection.',
	'lede' => 'A new roof is one of the biggest checks a homeowner writes. We help roofing companies show they are local, established and easy to work with, so you are the call after the storm and the first quote they take seriously.',
	'card' => array( 'Rank for roof repair and replacement searches', 'Project photos that sell on Google', 'Reviews that mention real jobs', 'Website built for inspections and estimates' ),
	'pains' => array(
		array( 'Storm chasers muddy the water', 'After hail, out of town crews flood the area. Homeowners want proof that you are local and will still be here when the warranty matters.' ),
		array( 'Long decision cycles', 'People research for weeks on a replacement. If you only market to emergency repairs, you miss the planned projects.' ),
		array( 'Photos are the sales pitch', 'Most roofers have hundreds of great project photos sitting on a phone. Put on your profile and website, they do the selling for you.' ),
	),
	'searches' => array( 'roofer near me', 'roof replacement cost', 'hail damage roof repair', 'roof leak repair', 'metal roofing contractor', 'roof inspection sioux falls' ),
	'plan' => array(
		array( 'Show you are local and established', 'Consistent business details everywhere, a real address and service area, and a story that separates you from storm chasers.' ),
		array( 'Pages for repair, replacement and storms', 'Separate pages for leaks, full replacements, hail and wind damage, and insurance claim help, written for each stage of the decision.' ),
		array( 'Photos and reviews that prove it', 'A steady stream of project photos on your Google Business Profile and reviews that name the work you did.' ),
	),
	'gbp' => array(
		array( 'Roofing contractor', 'The standard primary category' ),
		array( 'Gutter cleaning service', 'Only if you offer gutter work' ),
		array( 'Siding contractor', 'If you also do siding' ),
		array( 'Skylight contractor', 'Check that it appears in your category list' ),
	),
	'body' => '<p>Roofing marketing has two jobs. It needs to be there the week a storm rolls through, and it needs to be convincing during the weeks a homeowner spends researching a planned replacement. Most roofing websites only do one of those.</p><p>We build both. Repair and storm pages are written for urgency, with a clear way to request an inspection. Replacement pages are written for the researcher, covering materials, what affects the price range and how insurance claims usually work. Underneath it all, your Google Business Profile stays active with fresh project photos and reviews, which is what homeowners check before they ever call.</p>',
	'faq' => array(
		array( 'How do roofers compete with storm chasers online?', 'Consistency and proof. A verified local profile, years of reviews from real neighbors, project photos with local landmarks and a website that explains your warranty all signal that you are staying put.' ),
		array( 'Should I put prices on my roofing website?', 'Exact prices are hard for roofing, but explaining what drives the cost and giving typical ranges helps homeowners trust you and filters out people who are not ready. We can help you decide what to share.' ),
		array( 'How often should I post photos on my Google Business Profile?', 'Regularly. A few real project photos every week or two keeps your profile active and gives homeowners proof of recent work.' ),
	),
),

'landscaping' => array(
	'name' => 'Landscaping', 'slug' => 'landscaping-and-lawn-care-marketing', 'icon' => 'leaf', 'link' => 'Lawn care marketing',
	'seo_title' => 'Landscaping and Lawn Care Marketing | Fill Your Route',
	'seo_desc'  => 'Marketing for landscapers and lawn care companies that fills routes with recurring customers. Local SEO, Google Business Profile, reviews and websites. Free growth call.',
	'keyword'   => 'landscaping marketing',
	'h1' => 'Landscaping marketing that fills', 'em' => 'your route, not just your phone.',
	'lede' => 'The best lawn care customer is the one on your route every week, close to your other stops. We help landscaping and lawn care companies win more of those customers and plan marketing around the seasons.',
	'card' => array( 'Rank for lawn care, landscaping and snow searches', 'Google Business Profile built for your service area', 'Reviews from recurring customers', 'Website that books estimates and plans' ),
	'pains' => array(
		array( 'Short, intense seasons', 'Spring signups and fall cleanups happen in a few busy weeks. If people cannot find you then, they sign with someone else for the year.' ),
		array( 'Scattered customers cost money', 'A job across town eats drive time. Good local marketing brings in customers near the routes you already run.' ),
		array( 'One time jobs do not build a business', 'Recurring mowing, fertilizing and snow plans are where the steady money is. Your website should sell those, not just quotes.' ),
	),
	'searches' => array( 'lawn care near me', 'landscaping company', 'lawn mowing service', 'spring cleanup', 'snow removal service', 'sod installation' ),
	'plan' => array(
		array( 'Market ahead of each season', 'Spring signups promoted in late winter, fall cleanup in late summer and snow plans before the first flake.' ),
		array( 'Target the neighborhoods you serve', 'Service area settings and pages that focus on the parts of town where your routes already run.' ),
		array( 'Sell the plan, not the visit', 'Clear packages for weekly mowing, treatment programs and seasonal plans, with an easy way to sign up.' ),
	),
	'gbp' => array(
		array( 'Landscaper', 'For design and install focused companies' ),
		array( 'Lawn care service', 'For mowing and treatment focused companies' ),
		array( 'Snow removal service', 'If you plow or shovel in winter' ),
		array( 'Landscape designer', 'Only if you offer design work' ),
	),
	'body' => '<p>Landscaping and lawn care run on seasons, and so should the marketing. Homeowners decide who will mow their lawn for the year in a short window each spring. Snow removal contracts get signed before the first storm. Miss those windows and you spend the season chasing one time jobs.</p><p>We plan your marketing on a calendar. Your Google Business Profile posts and website pages promote the right service a few weeks before demand hits. We focus your visibility on the neighborhoods where you already have customers, because a full route makes more money than a scattered one. And we make it simple for homeowners to sign up for recurring plans online.</p>',
	'faq' => array(
		array( 'When should a lawn care company start marketing for spring?', 'Earlier than most do. Homeowners start looking in late winter, before the grass greens up. Profile posts and page updates should be live by then.' ),
		array( 'Can I target specific neighborhoods?', 'Your Google Business Profile service area and your website content can focus on the areas you want. Rankings depend partly on distance, so we concentrate efforts where you can realistically win.' ),
		array( 'Should snow removal have its own page?', 'Yes, if you offer it. Snow searches happen in a different season with different words, and a dedicated page can rank for them.' ),
	),
),

'cleaning' => array(
	'name' => 'House cleaning', 'slug' => 'cleaning-business-marketing', 'icon' => 'spark', 'link' => 'Cleaning marketing',
	'seo_title' => 'Cleaning Business Marketing | Get Recurring Cleaning Clients',
	'seo_desc'  => 'Marketing for house cleaning companies that brings in recurring clients who trust you in their home. Local SEO, Google Business Profile and reviews. Free growth call.',
	'keyword'   => 'cleaning business marketing',
	'h1' => 'Cleaning business marketing that brings', 'em' => 'recurring clients.',
	'lede' => 'Letting someone into your home is personal. We help house cleaning companies show the people behind the business, earn trust online and turn first cleans into weekly and biweekly clients.',
	'card' => array( 'Rank for house cleaning and deep cleaning searches', 'Google Business Profile with real team photos', 'Reviews that talk about trust and quality', 'Website that books recurring cleans' ),
	'pains' => array(
		array( 'Trust comes before price', 'Homeowners want to know who is coming into their home. Faces, names and reviews matter more than a coupon.' ),
		array( 'One time cleans do not pay the bills', 'Move out and deep cleans are great, but recurring clients are what keep your team busy every week.' ),
		array( 'Booking friction loses clients', 'If getting a quote takes three emails, people book the company with the simple form.' ),
	),
	'searches' => array( 'house cleaning near me', 'maid service', 'deep cleaning service', 'move out cleaning', 'recurring cleaning service', 'house cleaners sioux falls' ),
	'plan' => array(
		array( 'Put your team front and center', 'Real photos, short bios and clear notes about background checks and insurance, if you have them, on your website and profile.' ),
		array( 'Lead with recurring service', 'Pages and offers that turn a first deep clean into a weekly or biweekly schedule.' ),
		array( 'Make booking easy', 'A short quote form, clear service areas and fast replies, so interested people become booked clients.' ),
	),
	'gbp' => array(
		array( 'House cleaning service', 'The usual primary category for residential cleaning' ),
		array( 'Janitorial service', 'For office and building cleaning' ),
		array( 'Commercial cleaning service', 'If you clean businesses' ),
		array( 'Carpet cleaning service', 'Only if you offer it' ),
	),
	'body' => '<p>Cleaning companies win online the same way they win in person: by being trustworthy, consistent and easy to work with. The difference is that online, a homeowner decides in a couple of minutes based on your reviews, your photos and how simple it looks to book.</p><p>We help you show the people behind your business, collect reviews that mention the things clients care about, and build pages for each type of cleaning you offer. Most importantly, we design your website and offers around recurring service, because a client who books every two weeks is worth far more than one who books once.</p>',
	'faq' => array(
		array( 'Should a cleaning business show prices online?', 'Many do well showing starting prices or price ranges by home size. It sets expectations and brings in clients who are a better fit. We can help you test what works for you.' ),
		array( 'How do I get clients to switch to recurring cleaning?', 'Make it the default option. Offer a simple plan after the first clean, explain the benefit clearly and make signing up a single step.' ),
		array( 'Do photos of my team really matter?', 'Yes. People want to know who is coming into their home. Real photos of your team usually build more trust than stock photos of spotless kitchens.' ),
	),
),

'pest' => array(
	'name' => 'Pest control', 'slug' => 'pest-control-marketing', 'icon' => 'bug', 'link' => 'Pest control marketing',
	'seo_title' => 'Pest Control Marketing and SEO | More Calls and Service Plans',
	'seo_desc'  => 'Pest control marketing that wins urgent calls and turns them into yearly service plans. Local SEO, Google Business Profile, reviews and websites. Free growth call.',
	'keyword'   => 'pest control marketing',
	'h1' => 'Pest control marketing that turns', 'em' => 'one call into a yearly plan.',
	'lede' => 'Nobody searches for pest control until they find something they do not want to see. We help pest control companies get that urgent call, and then keep the customer on a service plan for years.',
	'card' => array( 'Rank for each pest people search for', 'Google Business Profile built for pest control', 'Reviews that mention fast, effective service', 'Website that sells quarterly plans' ),
	'pains' => array(
		array( 'People search by the pest', 'Homeowners type "mice in walls" or "wasp nest removal," not "pest control company." You need pages for the pests in your area.' ),
		array( 'Seasonal spikes', 'Ants in spring, wasps in summer, rodents in fall. Marketing should follow the pests, not stay the same all year.' ),
		array( 'One time treatments leave money behind', 'The real value is in recurring plans. Your website should make the plan the obvious choice.' ),
	),
	'searches' => array( 'pest control near me', 'exterminator near me', 'mice in house', 'wasp nest removal', 'bed bug treatment', 'ant control' ),
	'plan' => array(
		array( 'A page for every common pest', 'Mice, ants, spiders, wasps, bed bugs and more, each with signs, risks and how you handle it.' ),
		array( 'Follow the pest calendar', 'Profile posts and seasonal updates timed to when each pest shows up in your area.' ),
		array( 'Sell the service plan', 'Clear plan options on your website and a follow up after every one time treatment.' ),
	),
	'gbp' => array(
		array( 'Pest control service', 'The standard primary category' ),
		array( 'Wildlife and animal control service', 'Check that it appears in your category list and that you offer it' ),
		array( 'Termite control service', 'Check that it appears in your category list' ),
	),
	'body' => '<p>Pest control searches are specific and emotional. Someone who just saw a mouse run across the kitchen is not looking for a general company overview. They want to know that you deal with mice, how fast you can come and what it will take to get rid of them.</p><p>We build your site around the pests that actually show up in your area, with pages that answer those urgent questions and make calling you easy. Your Google Business Profile follows the seasons, and every one time customer gets a clear path onto a recurring plan. That is how a pest control company grows steadily instead of chasing new calls every month.</p>',
	'faq' => array(
		array( 'Do I need a separate page for each pest?', 'For the pests that drive most of your calls, yes. People search by pest, and a page dedicated to that pest has a much better chance of ranking than a long list on one page.' ),
		array( 'Can you help me rank in more than one town?', 'Yes, within reason. Your Google Business Profile ranks best near your address, so we use your website, service area pages and reviews to help you show up in nearby towns you serve.' ),
		array( 'How do I get more customers on service plans?', 'Make the plan visible and easy, explain why prevention costs less than repeat treatments, and follow up after every one time visit.' ),
	),
),

'painting' => array(
	'name' => 'Painting', 'slug' => 'painting-contractor-marketing', 'icon' => 'brush', 'link' => 'Painter marketing',
	'seo_title' => 'Painting Contractor Marketing | More Estimates for Painters',
	'seo_desc'  => 'Marketing for painting contractors that turns before and after photos into booked estimates. Local SEO, Google Business Profile and reviews. Free growth call.',
	'keyword'   => 'painting contractor marketing',
	'h1' => 'Painting contractor marketing that', 'em' => 'books you out early.',
	'lede' => 'Painting is a visual trade, and homeowners buy with their eyes. We help painting contractors turn finished projects into proof, rank for interior and exterior searches and fill the schedule before the season starts.',
	'card' => array( 'Rank for interior and exterior painting searches', 'Before and after photos on Google', 'Reviews that mention clean, careful crews', 'Estimate form that people actually fill out' ),
	'pains' => array(
		array( 'Great work, no photos online', 'Your best marketing is your finished work. If it lives only on your phone, it is not selling anything.' ),
		array( 'Booked late, slow early', 'Exterior season fills up fast. Painters who market in late winter start spring with a full calendar.' ),
		array( 'Estimates that go nowhere', 'Long or confusing quote forms get abandoned. A simple request with a photo upload gets filled out.' ),
	),
	'searches' => array( 'house painters near me', 'exterior house painting', 'interior painting cost', 'cabinet painting', 'deck staining', 'commercial painting contractor' ),
	'plan' => array(
		array( 'Turn projects into proof', 'Before and after photos on your website and Google Business Profile, organized by job type.' ),
		array( 'Separate pages for each service', 'Interior, exterior, cabinets, decks and commercial work, each written for the people searching for it.' ),
		array( 'Book estimates before the rush', 'Seasonal posts and offers in late winter so exterior jobs are on the calendar before spring.' ),
	),
	'gbp' => array(
		array( 'Painter', 'The standard primary category' ),
		array( 'Painting', 'Check which painting categories appear for you' ),
		array( 'Deck builder', 'Only if you build decks, not just stain them' ),
		array( 'Drywall contractor', 'If you do drywall repair as well' ),
	),
	'body' => '<p>Homeowners hiring a painter want to see the work and trust the crew. They are inviting people into their home for days at a time, and the result will be on their walls for years. A strong photo gallery and reviews that mention tidy, respectful crews do more selling than any slogan.</p><p>We help you organize your finished projects into before and after galleries, post them regularly to your Google Business Profile and build pages for each kind of painting you do. Then we time your marketing so exterior jobs get booked in late winter and interior work fills the colder months.</p>',
	'faq' => array(
		array( 'How many photos should a painter have online?', 'More than most do. Aim for a steady flow of real project photos on your profile and a gallery on your website, grouped by interior, exterior and specialty work.' ),
		array( 'Should my estimate form ask for photos?', 'It helps. Letting homeowners upload a few photos makes quoting faster and shows you are organized. Keep the rest of the form short.' ),
		array( 'Can painting marketing help in the winter?', 'Yes. Winter is a good time to promote interior work and to book exterior projects for spring before your competitors do.' ),
	),
),

'exterior' => array(
	'name' => 'Windows and siding', 'slug' => 'window-and-siding-marketing', 'icon' => 'window', 'link' => 'Exterior marketing',
	'seo_title' => 'Window and Siding Company Marketing | More Quality Leads',
	'seo_desc'  => 'Marketing for window and siding contractors with long buying cycles. Local SEO, Google Business Profile, reviews and project galleries that close bigger jobs. Free growth call.',
	'keyword'   => 'window and siding marketing',
	'h1' => 'Window and siding marketing', 'em' => 'built for big decisions.',
	'lede' => 'New windows and siding are expensive, planned purchases. We help exterior contractors stay in front of homeowners through weeks of research and earn the in home estimate when they are ready.',
	'card' => array( 'Rank for window replacement and siding searches', 'Project galleries that sell the result', 'Reviews about the whole experience', 'Clear financing and warranty information' ),
	'pains' => array(
		array( 'Long research periods', 'Homeowners compare brands, prices and companies for weeks. Your website needs to answer their questions at every step.' ),
		array( 'Price fear', 'Big projects scare people off when there is no context. Explaining what drives cost and what financing options exist keeps them reading.' ),
		array( 'Hard to stand out', 'Many exterior companies sell similar products. Your reviews, photos and process are what make you different.' ),
	),
	'searches' => array( 'window replacement near me', 'siding contractors', 'replacement windows cost', 'vinyl siding installation', 'egress window installation', 'storm damage siding repair' ),
	'plan' => array(
		array( 'Content for every stage', 'Pages on materials, cost factors and what installation looks like, so you are helpful during the research phase.' ),
		array( 'Show the finished result', 'Before and after galleries on your website and Google Business Profile, with the product and neighborhood noted.' ),
		array( 'Make the next step easy', 'A simple way to request an in home estimate, plus clear warranty and financing details if you offer them.' ),
	),
	'gbp' => array(
		array( 'Window installation service', 'For window focused companies' ),
		array( 'Siding contractor', 'For siding focused companies' ),
		array( 'Gutter service', 'Check that it appears in your category list and that you offer it' ),
		array( 'Door supplier', 'Only if you sell and install entry doors' ),
	),
	'body' => '<p>Window and siding projects are not impulse buys. Homeowners read, compare and talk it over for weeks before they invite anyone over. The company that is helpful during that research is usually the one that gets the estimate.</p><p>We build your website into a resource: what affects the price, how different materials hold up in our climate, how long installation takes and what the warranty covers. We pair that with strong project galleries and reviews about the whole experience, not just the product. When the homeowner is finally ready, booking an estimate with you feels like the natural next step.</p>',
	'faq' => array(
		array( 'Should I mention financing on my website?', 'If you offer it, yes. Many homeowners need to spread the cost of a big exterior project, and seeing financing early keeps them from ruling you out. Make sure the details match what your lender actually offers.' ),
		array( 'Do window and siding companies need a blog?', 'Helpful articles that answer real buyer questions can work well for big ticket services. A few strong guides are better than many thin posts.' ),
		array( 'How do I compete with national window brands?', 'By being local and personal. Your reviews from neighbors, your local project photos and a named person who answers questions are things a national brand cannot copy.' ),
	),
),

'flooring' => array(
	'name' => 'Flooring', 'slug' => 'flooring-marketing', 'icon' => 'floor', 'link' => 'Flooring marketing',
	'seo_title' => 'Flooring Marketing | Get Found for Every Floor You Install',
	'seo_desc'  => 'Marketing for flooring installers and stores. Rank for LVP, hardwood, tile and carpet searches with local SEO, Google Business Profile and reviews. Free growth call.',
	'keyword'   => 'flooring marketing',
	'h1' => 'Flooring marketing that gets you found', 'em' => 'for every floor you install.',
	'lede' => 'Homeowners search by the floor they want, not by your company name. We help flooring installers and stores rank for luxury vinyl, hardwood, tile and carpet, and turn browsers into booked estimates.',
	'card' => array( 'Rank for each flooring type you install', 'Google Business Profile for installers or showrooms', 'Reviews that mention the finished floor', 'Website that books measures and estimates' ),
	'pains' => array(
		array( 'One page for everything', 'A single "flooring" page cannot rank for vinyl plank, hardwood refinishing and tile all at once.' ),
		array( 'Browsers, not buyers', 'Many visitors are just looking at styles. Your site needs to move them toward a measure or estimate.' ),
		array( 'Showroom versus install only', 'How Google shows your business depends on whether you have a showroom. Your profile has to match reality.' ),
	),
	'searches' => array( 'flooring installers near me', 'luxury vinyl plank installation', 'hardwood floor refinishing', 'tile installer', 'carpet installation', 'flooring store sioux falls' ),
	'plan' => array(
		array( 'A page for each floor type', 'Luxury vinyl, hardwood, refinishing, tile and carpet, each with photos, typical uses and what to expect.' ),
		array( 'A profile that fits your business', 'Showroom or service area setup on your Google Business Profile, with the right categories for how you actually sell.' ),
		array( 'Turn browsers into estimates', 'Clear calls to book a measure, plus finished project photos that help people picture it in their own home.' ),
	),
	'gbp' => array(
		array( 'Flooring contractor', 'For install focused companies' ),
		array( 'Flooring store', 'Only if you have a showroom customers can visit' ),
		array( 'Tile contractor', 'If tile is a big part of your work' ),
		array( 'Carpet installer', 'If you install carpet' ),
	),
	'body' => '<p>Flooring customers do a lot of looking before they buy. They search for the specific floor they have in mind, look at photos and compare options. If your website treats flooring as one big category, you miss most of those searches.</p><p>We give each floor type you install its own page with real project photos, where it works best and what installation involves. We set up your Google Business Profile to match how you actually do business, whether that is a showroom or install only. And we keep the next step simple, so a homeowner browsing styles on a Sunday night can book a measure in a minute.</p>',
	'faq' => array(
		array( 'Should my flooring business have a storefront listing?', 'Only if customers can actually visit a showroom during posted hours. If you work out of a shop or go to customers, a service area business setup is the right choice under Google\'s guidelines.' ),
		array( 'Do I need pages for each flooring type?', 'Yes, for the types you want more work in. People search for "luxury vinyl plank installation," not "flooring," and a dedicated page gives you a real chance to rank.' ),
		array( 'What photos work best for flooring?', 'Finished rooms with good natural light, close ups that show the texture and before and after shots. Real local projects beat manufacturer photos.' ),
	),
),

'garage' => array(
	'name' => 'Garage doors', 'slug' => 'garage-door-marketing', 'icon' => 'garage', 'link' => 'Garage door marketing',
	'seo_title' => 'Garage Door Company Marketing | Win Repair and Install Calls',
	'seo_desc'  => 'Marketing for garage door companies that wins urgent repair calls and new door installs. Local SEO, Google Business Profile and reviews. Free growth call.',
	'keyword'   => 'garage door marketing',
	'h1' => 'Garage door marketing that wins', 'em' => 'the "won\'t open" call.',
	'lede' => 'A stuck garage door is an urgent problem, and the homeowner calls fast. We help garage door companies show up first for repair searches, look more trustworthy than the competition and sell new door installs too.',
	'card' => array( 'Rank for spring, opener and door repair searches', 'A strong, trustworthy Google Business Profile', 'Reviews that mention fast, honest service', 'Pages that sell new doors and openers' ),
	'pains' => array(
		array( 'Urgent and competitive', 'Garage door repair searches are fast decisions. The top few listings get almost all the calls.' ),
		array( 'Crowded maps', 'Maps for garage door searches are often crowded with listings that may not be legitimate local businesses. Real businesses need to stand out clearly.' ),
		array( 'Repairs that never become installs', 'Many repair customers have old doors. Your marketing should open the conversation about replacement.' ),
	),
	'searches' => array( 'garage door repair near me', 'garage door spring repair', 'garage door opener installation', 'garage door won\'t close', 'new garage door cost', 'garage door company sioux falls' ),
	'plan' => array(
		array( 'Own the repair searches', 'Pages for broken springs, openers, off track doors and cables, each written around the problem homeowners describe.' ),
		array( 'Look clearly legitimate', 'A complete, verified profile, real photos of your trucks and team, and reviews from local customers.' ),
		array( 'Turn repairs into installs', 'Pages and follow ups that help homeowners with older doors understand their replacement options.' ),
	),
	'gbp' => array(
		array( 'Garage door supplier', 'Commonly used by garage door companies' ),
		array( 'Garage door repair service', 'Check that it appears in your category list' ),
		array( 'Door supplier', 'Only if you also sell entry doors' ),
	),
	'body' => '<p>Garage door repair is one of the most urgent home service searches. A car is stuck inside or the house is open to the street, and the homeowner wants someone now. That makes the top of the map pack extremely valuable, and very competitive.</p><p>We help legitimate local garage door companies stand out. That means a complete and accurate Google Business Profile, real photos, steady reviews and pages for each common repair. If you see listings in your area that look fake, Google provides a way to report them, and we can show you how. We also make sure repair customers learn about new doors and openers, because today\'s spring repair is often next year\'s installation.</p>',
	'faq' => array(
		array( 'What can I do about fake garage door listings?', 'Google lets you suggest edits on listings that break its guidelines and offers a business redressal complaint form for more serious cases. Results vary, so the best long term defense is a strong, legitimate profile of your own.' ),
		array( 'Should I list prices for spring repair?', 'Showing a starting price or a clear explanation of what affects the cost builds trust, especially in a market where homeowners worry about being overcharged.' ),
		array( 'How do I get more installation jobs?', 'Build pages for new doors and openers, show finished installs on your profile and follow up with repair customers who have older doors.' ),
	),
),

'drain' => array(
	'name' => 'Drain and sewer', 'slug' => 'drain-cleaning-marketing', 'icon' => 'drop', 'link' => 'Drain service marketing',
	'seo_title' => 'Drain Cleaning Marketing | More Drain and Sewer Calls',
	'seo_desc'  => 'Marketing for drain cleaning and sewer companies. Rank for clogged drain and sewer line searches with local SEO, Google Business Profile and reviews. Free growth call.',
	'keyword'   => 'drain cleaning marketing',
	'h1' => 'Drain cleaning marketing for', 'em' => 'the calls that cannot wait.',
	'lede' => 'Backed up drains and sewer lines do not wait for business hours. We help drain and sewer companies rank for the urgent searches, show clear pricing and win commercial accounts that call again and again.',
	'card' => array( 'Rank for clogged drain and sewer searches', 'Google Business Profile set up as a drainage service', 'Reviews that mention fast, fair service', 'Pages for camera inspections and commercial work' ),
	'pains' => array(
		array( 'Urgent and price sensitive', 'Homeowners with a backup want help fast and worry about the bill. Clear pricing wins their trust and their call.' ),
		array( 'Specialists get lost among plumbers', 'If Google sees you as just another plumber, a focused drain company can get buried. Your profile and pages should say exactly what you do.' ),
		array( 'Commercial accounts are overlooked', 'Restaurants and property managers need regular drain service. Few companies market to them directly.' ),
	),
	'searches' => array( 'drain cleaning near me', 'clogged drain', 'sewer line cleaning', 'main line backup', 'sewer camera inspection', 'hydro jetting service' ),
	'plan' => array(
		array( 'Clear, posted pricing', 'If you offer flat rates, we put them front and center so homeowners can call with confidence.' ),
		array( 'Pages for each drain problem', 'Kitchen drains, main lines, roots, camera inspections and jetting, each with its own page.' ),
		array( 'Go after commercial work', 'Dedicated pages and outreach for restaurants, property managers and other businesses that need routine service.' ),
	),
	'gbp' => array(
		array( 'Drainage service', 'A strong primary category for drain focused companies' ),
		array( 'Plumber', 'If you also offer general plumbing' ),
		array( 'Septic system service', 'Only if you actually offer septic work' ),
	),
	'body' => '<p>Drain and sewer companies sit in a sweet spot: urgent demand, a clear service and customers who are relieved when the problem is gone. The challenge is standing out from general plumbers who also list drain cleaning.</p><p>We position your business as the drain specialist. Your Google Business Profile uses the right categories, your website has a page for every common drain problem and, if you offer flat rates, your pricing is easy to see. We also build pages aimed at restaurants and property managers, because routine commercial maintenance can steady your schedule in a way one time residential calls cannot.</p>',
	'faq' => array(
		array( 'Should a drain cleaning company use "Plumber" as its main category?', 'If drain and sewer work is most of what you do, "Drainage service" is often the better primary category, with "Plumber" as a secondary one if you also offer general plumbing. Pick the category that best describes your core business.' ),
		array( 'Does posting prices really help?', 'For urgent services where people fear a surprise bill, clear pricing often increases calls. It also filters out people looking for the cheapest possible option.' ),
		array( 'How can I get more commercial drain accounts?', 'Build a page for commercial service, show the businesses you already serve if they agree, and offer maintenance plans with predictable pricing.' ),
	),
),

);
