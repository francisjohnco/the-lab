# the-lab build notes

## v1.0.0

Starter built from STARTER.md with SAJMedia additions: research gate, rule check on every build, site manifest at /site.json, TownScore deploy report, TownScore tracker, 5 FAQs per page.

## v1.0.1

The interview and the business profile are optional now. The gate notes when they are missing but still builds.

## v1.1.0

Menu lists service categories only, plus one Locations hub (/locations/) when location pages exist. The hub reads its copy from src/content/pages/locations.md.
Homepage H1 deviation option (homeH1 and primaryHub in src/consts.ts), from the Williamsburg Kitchen & Bath example.
Rule check now also fails a menu with anything but categories and the Locations hub, and location pages that link to other location pages.

## v1.2.0

LAB Writer v1.0 replaces the Content Writer and Content Ranker. The skill ships in .claude/skills/lab-writer. Meta descriptions now under 155 characters (120 floor). The research gate also needs resources/strategy-brief.md with the locked Impact Hook, and notes when used-local-facts.md is missing.

## SFBN Site 1.0.7 (Dec 16 2026)

Join page: SFBN Member price $79 a month, read from TownScore. Reserved seats can lock in $49.99 a month if claimed within 30 days (switch and numbers in the Office, SFBN News desk). Reserve, Claim and SAJMedia client side by side. New perk: sponsor a Sioux Falls Go article of your choice. Rank A Pro marked free. Seat board: Appliance repair added, Dentist opens into 8 practice areas. Member office untouched.

## SFBN Site 1.0.8 (Dec 16 2026)

Seat sign-ups go to TownScore signed with the SAJMedia Connect key (connect/seat), which sets the business up on its own: Rank A Pro with the Google review link matched from the place they picked, Premium for 30 days then the free app, a TownScore record, and a free map plus AI answers check for the Revenue Recovery Strategy prep. Falls back to the plain lead, then email. Join page lists 1 month of Rank A Pro Premium and the free strategy session; the thank-you screen links to the booking page. Homepage hero unchanged.

## SFBN Site 1.0.9 (Dec 16 2026)

The free Revenue Recovery Plan replaces the strategy session wording: where revenue is leaking, the 2 steps to take, which engine to turn on, an estimate of what is left on the table. No research runs at sign-up; it starts when they book. Everything in 1.0.8.

## SFBN Site 1.0.10 (Dec 16 2026)

Reserved seats include a press release. How a reserved seat works is said the same way everywhere: held as long as nobody else in the industry asks; a business that asks can only claim it, never reserve it; the holder is told first and gets 7 days to decide. A second business trying to reserve a reserved seat is asked to claim instead, and TownScore emails the holder. Everything in 1.0.9.

## SFBN Site 1.0.11 (Dec 16 2026)

A business that claims a reserved seat sees that the holder gets 7 days, nothing is charged while they wait, and they will hear the outcome. Everything in 1.0.10.

## SFBN Site 1.0.12 (Dec 16 2026)

A member who leaves the directory (for example a reserved seat someone else claimed) gets their old member page forwarded (301) to their own news in the SFBN Newsroom, never to the business that took the seat. Their press releases stay live, their member office closes, and a member who comes back gets their page back. Everything in 1.0.11.

## SFBN Site 1.0.13 (Dec 16 2026)

After paying through the Stripe checkout links ($79, or $49.99 lock-in), members land on a welcome screen on the join page. Everything in 1.0.12.

## SFBN Site 1.0.14 (Dec 16 2026)

New Start your membership page at /start-membership/ (noindex): seat from ?seat=, lock-in rate from ?rate=lock, everything included, and a button to the Stripe checkout. The join thank-you screen links to it for claims and offers the lock-in to reserved seats. Everything in 1.0.13.

## SFBN Site 1.0.15 (Dec 16 2026)

Ready for the Google Business Profile: one name everywhere (site title now Sioux Falls Business Network, not SF Professional Network), a real Contact page (email siouxfallsbusinessnetwork@gmail.com, Sioux Falls SD, a note form that goes to TownScore leads) and a real About page (Francis, his member photo, what the network does), replacing the theme template text. LocalBusiness business details on the homepage only, with the email and Sioux Falls as the area served. No phone or hours yet: Francis has not set them. Everything in 1.0.14.

## SFBN Site 1.0.16 (Dec 17 2026)

Two service pages matching the Google profile services: /business-referral-network/ and /local-business-promotion/. Each has one H1, its own title and meta, 5 FAQs, a Try it free box (reserve your seat), and describes other groups in general terms, never by name. Meetings: members decide later, no weekly requirement claimed. Linked from the footer (with About), not the top menu. Everything in 1.0.15.

## SFBN Site 1.0.17 (Dec 17 2026)
- Referrals between members. Any member page has a "Send a referral" card that opens a short form: customer name, phone or email, what they need, how soon. The receiving member gets an email with the customer and three buttons (I reached out, We won the job, Not a fit). The sender is told every step. Unanswered referrals get one reminder after 2 days. Customer details stay in WordPress; TownScore only logs who sent what to whom and the outcome.
- Member back office: a Referrals card with received, won, work from referrals in dollars, and sent, with the status of each.
- Resources: a /resources/ hub and a new article page for TownScore articles, kept apart from the press releases in the Newsroom. Header photo with credit, contents list, byline, read time, Article and breadcrumb schema, related guides. Newsroom no longer lists articles.

## SFBN Site 1.0.18 (Dec 17 2026)
- Member Showcase at /showcase/ (members only, noindex). Claimed members post a short video (recorded on their phone and uploaded, or a YouTube, Vimeo or Loom link), one line about who they help, what they solve, and an optional offer with details and fine print. They choose who can claim it (members only, or members plus family and friends through a private share link) and how long it runs (1 week to 90 days). Claims email the owner the person's details and email the person the offer with a claim code. The owner sees every claim in their office and can mark it used.
- Reserved seats can watch and claim, but posting is locked with a "Claim my seat" button. A seat counts as reserved when its newest sign-up was a reserve; Francis can switch any seat between claimed and reserved from that member's office (only he sees the switch). Francis gets an email for every new showcase with a "Take it down" link.
- Member office: a jump bar at the top (Referrals, Showcase, Your news, Media kit, Edit profile), so the media kit is one tap away.

## SFBN Site 1.0.19 (Dec 17 2026)
- Leaner seat board, 13 tiles instead of 21. New groups that open into their own seats: Home services (plumber, drain service, HVAC, electrician, appliance repair, cleaning, pest control, landscaping, home watch service), Construction (general contractor, remodeling, roofing, painting, flooring, concrete, siding and windows), Automotive (auto repair, auto body, tires, auto detailing, towing) and Health and wellness (chiropractor, massage therapy, physical therapy, med spa, hair salon, personal training). Law firm and Dentist stay groups. Handyman, Marketing, Real estate, Mortgage, Insurance, Accounting and Music studio are single seats. Seat names inside the groups did not change, so members keep their seats. Each group says what one seat is (trade, practice area, specialty). Typing "lawyer" in the seat check still finds Law firm only.
- Top menu: Seats, Members, Newsroom, Guides (the /resources/ hub) and the Check your seat button. Community and Member sign in moved to the phone menu and the footer.
- Join page leads with Reserve: "Test drive it free", the form says Reserve your seat, and on phones the form comes before the benefits list. The benefits box no longer shows a price; the $79 price stays on the Claim choice and in the questions.
- Member pages: the floating triangles from the other pages replace ProNetwork's static squares at the top. ProNetwork draws that part, so the script finds the tiled background around the member's name and swaps it; check the look after install.

## SFBN Site 1.0.20 (Dec 17 2026)
- Three more on the seat board (16 tiles): Pet care (pet grooming, veterinarian, pet supplies and accessories), Photography and events (photography, videography, event planning, event venue) and Coffee shop as a single seat. Everything in 1.0.19.

## SFBN Site 1.0.21 (Dec 17 2026)
- Real Terms of Use (/terms-and-conditions/, was "ENTER YOUR SITE TERMS AND CONDITIONS HERE") and a new Privacy Policy (/privacy-policy/, did not exist), so Google's profile review finds both. Built on SAJMedia Marketing's Website Terms of Use, rewritten for this site: seats, reserve and claim rules, $79 monthly through Stripe, what the sign-up, contact, referral and Showcase forms collect, who it is shared with (SAJMedia, TownScore, Rank A Pro, Stripe, Google, Sioux Falls Go). Footer shows Privacy and Terms.
- Francis to confirm: Amphibia LLC as the company behind SFBN; cancel any time by email with no refund for a partial month; a refund of the unused month if we end a membership that was not the member's fault; answering privacy requests within 30 days.
- Phone menu trimmed to Seats, Members, Newsroom, Guides, Member sign in and Join the network. Contact and Community stay in the footer.
- Member pages: also clears square grids drawn on a layer inside the top band or on the page behind it (1.0.20 added the triangles but the squares still showed).

## SFBN Site 1.0.22 (Dec 17 2026)
- Member sign in comes off the phone menu; it stays in the footer. Phone menu: Seats, Members, Newsroom, Guides and Join the network.
- Custom home builder added to the Construction group.
- Terms and Privacy name SAJMedia Marketing only (Amphibia LLC removed, per Francis).
- Price kept where people decide (the Claim choice, the comparison, the questions, the Start your membership page and the Terms). It is already off the homepage and the benefits box.

## Articles saved Dec 17 2026
- Business Networking Groups in Sioux Falls Compared (for Dec 29) and Best Value Business Network in Sioux Falls, Our Take (opinion, for Jan 5) saved to TownScore for Francis to approve. Copies in resources/drafts.

## Google profile draft saved Dec 17 2026
- Saved to TownScore for Francis to approve: primary category Business networking company (no additional categories yet), five services matched to live pages (/join/, /business-referral-network/, /local-business-promotion/, /newsroom/, /members/), service area Sioux Falls, Brandon, Harrisburg, Tea, Hartford, Lennox, Dell Rapids, Canton, and a 684 character business description. No rule flags.
- Address is hidden in the draft only until Francis gives the street address, phone, hours and who comes there. Once he does, the site (contact page, footer, homepage LocalBusiness details) and the draft get the same name, address and phone before anything goes to Google.
- The website plan from the draft needs one new page, the category hub at /business-networking-company/. Its copy has to be written with LAB Writer and approved first.
- Still open from earlier: research and brief approval, the TownScore tracker on the WordPress site, and three old plugin zips (1.0.16, 1.0.17, 1.0.19) still waiting in the Office that 1.0.22 already includes.

## Dec 17 2026, later
- Francis confirmed SFBN stays a service area business on Google: the street address is on the Google profile for verification but hidden, and never goes on the site or in the schema. Hours on the Google profile are 9 to 3 (days to confirm).
- Francis approved the strategy brief and the Google profile draft in chat. They still need his tap in the Office, since the tools here cannot approve.
- Category page copy drafted for his OK: resources/drafts/page-business-networking-group.md (/business-networking-company/, H1 Business Networking Group in Sioux Falls, SD).

## SFBN Site 1.0.23 (Dec 17 2026)
- Sioux Falls only (Francis: no towns outside Sioux Falls). The homepage map drops Dell Rapids, Brandon, Hartford, Tea, Harrisburg, Lennox and Canton and shows Sioux Falls on the Big Sioux River.
- Phone 605-799-7953 and hours Monday to Friday, 9 a.m. to 3 p.m., the same as the Google profile: on the Contact page, in the footer, and in the homepage LocalBusiness details (telephone and opening hours). Still no street address anywhere; it stays a service area business.
- Google profile draft saved again with Sioux Falls as the only town and the description changed to match. Category page draft: the Brandon, Harrisburg and Tea question replaced with a Sioux Falls only one.
- Francis confirmed the member rating bar is 4.8 or better, as the site already says. The 4.7 in the strategy brief is out of date.

## SFBN Site 1.0.24 (Dec 17 2026)
- New category page at /business-networking-company/ (H1 Business Networking Group in Sioux Falls, SD), the hub for the Business networking company category, copy from resources/drafts/page-business-networking-group.md as Francis approved it. Links only down to its five service pages and the join page. 5 FAQs, none repeated elsewhere.
- Community Champion profile replaces "premium page" and "premium listing" wording for Sioux Falls Go everywhere (homepage, join page, homepage meta), to match the Google description Francis wrote.
- The plugin's own pages (/business-networking-company/, /business-referral-network/, /local-business-promotion/, /resources/) are added to the WordPress page sitemap. They were missing, which is why TownScore did not count the referral and promotion pages as live.
- Canonical link on every page WordPress leaves without one, and og:image (logo, or the page's photo) plus og:type, og:site_name and og:description on every page.

## SFBN Site 1.0.25 (Dec 17 2026)
- The category page moves to /business-networking-group/. The homepage owns "business networking company" (its H1), so the hub's address uses the reworded search, matching its H1 Business Networking Group in Sioux Falls, SD. /business-networking-company/ forwards there with a 301 (it was never indexed). Sitemap updated. Includes 1.0.24, which can be discarded.
- Google profile draft: hubPages sets the hub to /business-networking-group/, so the TownScore website plan matches. No words Google sees changed.

## SFBN Site 1.0.26 (Dec 17 2026)
- The category page is linked now: "Networking group" leads the top menu and the phone menu (/business-networking-group/), and the homepage has a "What we do" block under the SAJMedia band with the exact category name as its heading (Business networking company), a 62 word summary, an inline link and a button to the category page. Mockups sent to Francis before install. Includes 1.0.25 and 1.0.24.
- Francis approved the homepage What we do text and the 1.0.26 mockups on Dec 17 2026.

## SFBN Site 1.0.27 (Dec 17 2026)
- Google Search Console ownership tag (HTML tag method, property https://siouxfallsbusinessnetwork.com/ under sajmediaco@gmail.com) on every page. Never remove it. Includes 1.0.26.

## Google posts (Dec 17 2026)
- Francis asked for a Google post for every page and every article, daily through Jan 3, then every other day. 21 graphics (1200x900, SFBN colors and fonts) are hosted at https://mytownscore.com/m/sfbn/. First post (the category page) went out Dec 17. The scheduled task "SFBN daily Google post" posts the rest at 10:17 am Chicago time and writes article posts from the live article on the day.

## SFBN Site 1.0.28 (Dec 18 2026)
- SFBN icon as the favicon: the copper and white network triangle on navy (favicon.ico 16/32/48, 32 PNG, 192 and 512 icons) and the full SFBN icon as the phone home screen icon. Replaces the WordPress Site Icon everywhere, including /favicon.ico. Includes 1.0.27.

## SFBN Site 1.0.29 (Dec 18 2026)
- Guides are now by the Sioux Falls Business Network: the byline shows the SFBN icon and name, and the Article schema author is the Organization. Francis asked to leave the author on guides already live, so anything dated before Dec 19 2026 (the two live guides) keeps Francis John.
- Every guide links to the other guides: the first time a guide mentions a topic another live guide covers (BNI, referral groups, networking events, member page, Google rating and so on), that phrase links to it. Up to 4 links, one per guide, never in headings, existing links or Sources. Scheduled guides pick up their links the day they go live, and live guides link to them from then on. The phrase list is ARTICLE_PHRASES in sfbn-site.php; a new guide also links by its TownScore keyword.
- Every guide has a call to action before its questions: "Put your business in front of Sioux Falls", Reserve my seat free and See which seats are open. It applies to the guides already live too, with no change to their text in WordPress.
- AI search ready: all checks pass for the guide pages (indexable, snippet allowed, one H1, links and call to action in the page HTML, no special AI markup).

## SFBN Site 1.0.30 (Dec 18 2026)
Built inside SFBN Site rather than on The Events Calendar plugin: it keeps the site's design, lets claimed members post from their back office and lets Francis approve by email. The Events Calendar plugin is unused and can be turned off.
- Events at /events/ (H1 and keyword: Sioux Falls business network events) and /events/schedule/ (Sioux Falls business network schedule), plus a page per event at /events/{name-date}/. Calendar, list and week by week views, animated header with the next event and a live countdown. Every press release, spotlight and announcement in the SFBN Newsroom shows on its day, past and scheduled, so the calendar is never empty (Francis, Dec 18: SFBN meetings are not set yet).
- Claimed members add events from the back office (reserved seats see it locked). Francis gets an email with Approve and Decline; the host hears back either way. Francis can post as the network and it goes live right away. After an event, the host adds photos and past events stay live.
- Event page: date, time, place, Google map and directions, RSVP link, Add to my calendar (Apple .ics, Google, Outlook), host card, share buttons, and the Sioux Falls forecast for that day from Open-Meteo once it is within 10 days. Event and breadcrumb schema from the same facts the page shows. Events pages are in the sitemap.
- Homepage: a Next event strip under the seat check (the hero is unchanged). With no event set, it shows the newest member spotlight.
- Member email lists (claimed seats only): a signup box on the member page with the member's own headline, consent box, honeypot and a working unsubscribe link. The member is emailed for each signup. Back office: list, joined this month, unsubscribed, a spreadsheet download with Mailchimp style column names, and an optional Zapier or Make link that sends each new signup to any email program. Privacy and Terms updated.
- Sharing: one share bar (Facebook, LinkedIn, X, text, email, copy link, and the phone's own share menu on phones) on every release, event and back office feature. "Share today" card in the back office with the week's features, each member's share count and Top supporters this month. Members get an email for each feature (or a weekly Monday roundup, or none). Each feature email waits for the SFBN Facebook post link (up to 8 hours) so it can say "Like and share our Facebook post". Shares are counted only when a member taps.
- TownScore: lookup/sfbn-fbposts and the MCP tool sfbn_facebook_posts hold the release to Facebook post links that the scheduled check saves.
- AI search ready: all checks pass on the new pages (indexable, snippet allowed, one H1, content and links in the page HTML, Event schema, no special AI markup). The member office and unsubscribe pages are not indexed on purpose.
