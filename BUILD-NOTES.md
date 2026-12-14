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
