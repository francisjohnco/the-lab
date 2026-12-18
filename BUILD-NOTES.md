# sajmedia build notes

Started 2026-12-10 from the-lab.


## December 11, 2026, sajmedia-site 2.5.0
- Main button is now the free revenue leak check (/revenue-leak-check/, TownScore's leak.js, results land in the TownScore inbox marked "on sajmedia.co"). Second button everywhere is "Get my Revenue Recovery Plan" and opens /call/.
- Revenue Recovery Analysis renamed Revenue Recovery Plan: page moved to /marketing-consultant/revenue-recovery-plan/ with 301s from both old addresses. Page copy rewritten as a DRAFT for Francis; the $249 deep analysis is no longer on the page.
- Marketing consultant hero picture is now the leaking pipe (three leaks get fixed, booked jobs fill).
- Google profile draft in TownScore updated to match: service name, page, keyword, and the description's last sentence (713 characters).


## December 14, 2026, sajmedia-site 2.5.1
- Revenue Recovery Plan page: 2.5.0 was installed but the page never took its new address (the "Update all pages" button refreshes wording only, not addresses). Francis changed the slug in WordPress to revenue-recovery-plan; the new address loads and 2.5.0's redirect covers the old one.
- 2.5.1 adds the 50 FAQs Francis approved December 14 (copy.md, last section) to the homepage, the four category pages and the five town pages. They are added when the page is shown, right before the closing call to action, in the service page FAQ style with FAQPage schema. Saved page content is not changed, so "Install everything" is not needed. Facts logged in used-local-facts.md.
- wordpress-plugin/sajmedia-site was still the 2.3.4 source while 2.5.0 ran live. It now matches 2.5.1 exactly, and plugin/sajmedia-site-v2.5.1.zip is the upload file.
- Keyword map approved December 14: digital marketing Sioux Falls stays on /internet-marketing-service/ and the old 17 question FAQ page is retired; the 13 old off plan or competing posts redirect (unless Search Console shows clicks); the direct mail post stays; SEO Sioux Falls is left to the local SEO page until the next clean heat map.
- 2.5.1 also carries the approved redirects: 13 old posts plus 3 removed pages that still got visits (list in resources/redirects.md). Posts stay in WordPress, redirect 301 and are left out of the sitemaps.
- Checked live December 14: /marketing-consultant/revenue-recovery-plan/ loads and the old address leads to it (its search title still reads "Revenue Recovery Analysis for Home Service Businesses"; approved title is "Revenue Recovery Plan for Home Service Businesses"). FAQs show on /locations/tea/ and /internet-marketing-service/ (5 each). The redirects were not live yet (/how-to-market-your-holistic-health-practice/ still loads), so the 2.5.1 zip with the redirects still has to be uploaded. Sitemap resent from TownScore.
- 2.5.2 (December 14): same as 2.5.1 with the redirects, given a new version number so WordPress accepts it over the first 2.5.1 upload (which had the FAQs but not the redirects). The 2.5.1 zip is removed so only one current file exists.
- 2.5.2 uploaded December 14. Checked live: old posts redirect (real estate post serves the blog, local SEO post serves the Local SEO page), FAQs show on Brandon and Website designer (5 each). The holistic health redirect and the Revenue Recovery Plan title could not be rechecked from here (the check tool only had its earlier saved copy).

## December 14, 2026, posting
- Google posts restarted: first written post live today, then one a day Dec 15 to 24 from the plugin queue (scheduled task). Facebook: 6 posts scheduled for Dec 16 to 30, three a week. Full list in resources/social-schedule.md.
- The morning TownScore run now works all four engines (Visibility, Reputation, Authority, Retention), may post already approved content through Windsor, and commits notes to the client branch.

## December 15, 2026, morning run
- Google posts Dec 25 to 31 drafted for Francis's OK at the end of resources/social-schedule.md (7 text posts, 179 to 212 characters). Not scheduled. Jan 1 to 19 already covered.
- Review request text and Rank A Pro steps drafted: resources/drafts/review-requests-rank-a-pro.md.
- Community Recommends feature for 605 Drain Solutions drafted: resources/drafts/community-recommends-605-drain-solutions.md. Needs Francis's one real reason. Building it needs plugin 2.5.3 (the feature header picture is hard coded for Sioux Falls Roofs).
- Name, address, phone and hours check against the Google profile (Windsor, Dec 15): Google has SAJMedia Marketing, 2301 S Willow Ave, Sioux Falls 57105, (605) 799-7953, Mon to Fri 7 am to 5 pm. Plugin defaults match the hours (7:00 am to 5:00 pm, Monday to Friday). Schema leaves out the street address on purpose (brief, Dec 10) while Google still shows it (Francis's call, Dec 13). Schema has no openingHours. Phone and Facebook link are WordPress settings and the live site could not be read from here, so not confirmed. Google profile website is https://sajmedia.co/ with tracking tags, which redirects to www; changing it to https://www.sajmedia.co/ saves the redirect.
- Sioux Falls Go listing had hours 9 to 5 and the non www address; corrected and live Dec 16 after Francis's OK.
- Google reviews checked: no new SAJMedia reviews, 9 total at 5.0.

## December 16, 2026
- Francis approved the 7 Google posts for Dec 25 to 31; the scheduled task "SAJMedia daily Google post" now runs Dec 15 to 31 and turns itself off after Dec 31.
- Google profile check: description, 20 services, 12 towns and 4 categories match the approved draft. Task done.
- Community Recommends 605: Francis gave his reason (top tier drain option, we highlight excellent local services so customers find them). Kept SAJMedia hosting 605; the reverse task is dropped.
- Sioux Falls Go listing fixes for 605 and SAJMedia merged and live after his OK.
- sajmedia-site 2.5.3: Community Recommends feature for 605 Drain Solutions at /community-recommends-605-drain-solutions/ (Francis approved Dec 16). The feature header picture now comes from each feature (Sioux Falls Roofs unchanged), plus a water drop mark for 605. After install, tap "Install everything" once so the new page is created. The 2.5.2 zip is removed so only the current file exists.
- Sioux Falls Go spotlight for 605 published Dec 16 (siouxfallsgo.com/guides/spotlight-605-drain-solutions/).

## December 16, 2026, sajmedia-site 2.5.4 (replaces 2.5.3, which was never installed)
Plan task "Fix H1s, long titles, dashes and utility pages", from the TownScore page check of Dec 14. Francis asked for every Claude task done.
- Exactly one H1: a second H1 (the /blog/ page and old posts) shows as an H2. /about/, /pricing/, /revenue-calculator/ and /website-terms/ had none; their first heading in the page body becomes the H1. Done as the page is shown, nothing saved changes.
- No em or en dashes in what visitors read: page and article text and titles are cleaned as they are shown (" word, word", ranges "3 to 5"). Saved text is untouched.
- Search titles tab: new list for 7 pages and 15 articles (titles under 60, no "Sioux Falls Marketing Agency | SAJMedia Marketing" suffix, descriptions 120 to 154). The tab now handles articles too, and an empty description keeps the current one. Francis taps "Apply all new titles"; each can be restored. Old entries for retired pages removed.
- Hidden from Google and the sitemaps: /registration/ and the new /thank-you/ join /login/, /change/ and /citegrid/.
- New /thank-you/ page (noindex, not linked). Form requests land there once it exists, so it can be the form goal.
- Old 17 question FAQ page /sioux-falls-digital-marketing-local-seo-faqs/ redirects to /internet-marketing-service/ (keyword map approved Dec 14).
- FAQs trimmed to 5 on /free-review-app/ and the Sioux Falls Roofs feature (were 11), keeping existing answers word for word. Community Recommends titles lose their colons and the hub title is under 60.
- LocalBusiness schema gets opening hours Monday to Friday 7 to 5, matching the Google profile.
- The downtown Sioux Falls article gets a link from the Home Service Marketing and Internet Marketing Service hubs once it is published (Dec 19).
- 605 Drain Solutions feature (from 2.5.3) is in this version but stays hidden until Dec 30, 2026, per Francis (spaced two weeks after its Sioux Falls Go spotlight). Install everything after Dec 30 creates its page.
- After install: tap Install everything once (thank-you page, FAQ trims), then Search titles, Apply all new titles.
- Not done here, needs Francis: a privacy policy page (WordPress Settings, Privacy can start one), /in-the-press/ has 4 FAQs (needs one more or none), the article /local-seo-for-home-services/ has a cut-off title in WordPress ("Local SEO for Home Service Businesses (Why Your Last"), and the phone number setting if it is meant to show on the site and in the schema.
- Sioux Falls Go spotlight for SAJMedia drafted (resources/drafts/sfgo-spotlight-sajmedia.md), held for spacing, suggested Dec 23.

## December 16, 2026, second morning run
- Search Console: TownScore roadmap still shows the property as https://sajmedia.co/ and the only sitemap send is Dec 13, so the sitemap is not yet in the www property. 3 of 30 pages indexed. Francis taps Send sitemap to Google, then the one week indexing check starts (task plan-8 marked working).
- Facebook queue checked: 9 posts scheduled Dec 16 to Jan 7. Next week of Facebook posts to draft before Jan 7.
- Google reviews checked through Windsor: no new reviews in December.

## December 17, 2026, morning run
- WordPress check: SAJMedia Site 2.5.4 is installed and active (sent Dec 16). The old 2.5.3 zip still sits in the WordPress tab as waiting; approving it would roll the site back to 2.5.3, so it should be left alone or dismissed.
- Live pages read Dec 17: /thank-you/ and /login/ are still index, follow; /login/ still has the long title suffix; /pricing/ has one H1 but it is the template text "Write a short headline" with other placeholder text on the page; /about/ came back as an older stored copy with no H1. The 2.5.4 follow-up taps (Install everything, then Search titles, Apply all new titles) look not done yet.
- /pricing/ needs real headline copy from Francis or a LAB Writer session; not filled in here.
- Search Console: property still https://sajmedia.co/ and last sitemap send is still Dec 13. 3 of 30 pages indexed.
- Google reviews: none new. Google posts live Dec 14, 15, 16; Dec 17 post not out yet at the time of the check.

## December 17, 2026, sajmedia-site 2.5.5
- Francis ran Install everything and Apply all new titles for 2.5.4. Checked live: post titles are short (for example How Plumbers Win More Emergency Calls from Google), pricing now has one H1.
- Found: thank-you, login and citegrid still said index, follow. SureRank prints its own robots tag, so the wp_robots filter in 2.5.4 never reached the page. 2.5.5 rewrites the robots tag to noindex, follow on every utility page in SAJ_Redirects::hidden_slugs() and sends an X-Robots-Tag header. Tested on sample pages.
- Still open: the pricing page H1 is the Kadence template text "Write a short headline" (the 2.5.4 H1 fix promoted the first heading, which is placeholder). The page needs real headline and plan copy from Francis; nothing is filled in here.
- 2.5.5 installed by Francis Dec 17 and cache cleared. Checked live: /thank-you/, /login/ and /citegrid/ now read noindex, follow. The 2.5.3 zip is still listed as waiting in TownScore and should not be approved.

## December 17, 2026, sajmedia-site 2.5.6
- Francis took the pricing page down (it had template placeholder copy and he does not want pricing live right now). /pricing/ now 301 redirects to /marketing-consultant/revenue-recovery-plan/, his pick. The page goes to draft on the next WordPress admin visit (old content kept, can be published again from Pages), which also drops it from the sitemap.
- Footer "Pricing" link is skipped: the footer no longer lists any page that is in the redirect map.
- The two Google post landing buttons that fell back to /pricing/ now fall back to the Revenue Recovery Plan.
- Plumber marketing FAQ, Francis's approved wording: "Our plans start at $299 a month. On a free growth call we will tell you which one fits your goals." (dropped "every plan is listed on our pricing page").
- SFBN note: Francis installed sfbn-site 1.0.18, the newest. 1.0.17, 1.0.16, 1.0.13, 1.0.11 and 1.0.10 are still listed as waiting and should not be approved.
- 2.5.6 installed by Francis Dec 17. Checked live: /pricing/ lands on the Revenue Recovery Plan, footer has no Pricing link.
- Plan task 6 is finished except the privacy step: /privacy-policy/ and /privacy/ do not load and nothing links to a privacy page. Needs a real privacy policy from Francis (not written here, it is legal text).

## December 17, 2026, sajmedia-site 2.5.7
- Francis asked where his privacy and terms pages went. Found: /website-terms/ is still live (Website Terms of Use, last updated 2/12/2022, with a Privacy Policy & Security section). /privacy-policy/ does not load. Nothing in the plugin deleted or drafted either page.
- Cause: the plugin footer (since 2.0) replaced the theme footer and only linked Privacy when WordPress Settings, Privacy has a page set (it does not), and never linked the terms page.
- 2.5.7 footer legal line: Privacy (from Settings, Privacy, or a live /privacy-policy/ or /privacy/ page) and Website terms. With no separate privacy page it shows one link, "Terms and privacy", to /website-terms/.
- Francis to check Pages for a draft or trashed Privacy Policy page; if found and published, the footer picks it up by itself.

## December 18, 2026, morning run, sajmedia-site 2.5.8
- TownScore's Dec 17 site read (after 2.5.7) shows no H1 or title length notes left. Login, change, registration, citegrid and thank-you no longer show in the page list. 2.5.7 confirmed installed and active.
- One flag left from plan task 6: /revenue-calculator/ still has an em or en dash. That text never passes through the_content (calculator block or theme part), so the 2.5.4 clean-up missed it.
- 2.5.8 cleans the visible text of the whole page body the same way (word, word and 3 to 5). Tags, attributes, scripts and styles are left alone; if anything fails the page goes out unchanged. Tested locally with PHP. Nothing visible changes except dashes, so no mockup needed.
- Other duplicate title notes in the read come from the 13 old posts that now redirect (TownScore reads the page they land on). Not real duplicates.
- The 2.5.3 zip is still listed as waiting in TownScore. Do not approve it; it would roll the site back.
- Downtown article: TownScore lists it as draft for Dec 19, not scheduled. Francis to confirm in WordPress Posts that it shows Scheduled for Dec 19.
