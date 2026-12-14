# sajmedia.co redirect map (WordPress)

Rule from Francis (December 10, 2026): the site is WordPress, and every old link must redirect to its new page when a page is replaced. All redirects are permanent (301). Old posts and articles keep their URLs.

New page structure mirrors the Google profile: each category is a hub page, and its services are child pages under it.

| Old URL | New URL | Why |
|---|---|---|
| /hvac-marketing/ | /home-service-marketing/hvac-marketing/ | moves under its hub |
| /plumber-marketing/ | /home-service-marketing/plumber-marketing/ | moves under its hub |
| /electrician-marketing/ | /home-service-marketing/electrician-marketing/ | moves under its hub |
| /roofing-marketing/ | /home-service-marketing/roofing-marketing/ | moves under its hub |
| /landscaping-marketing/ | /home-service-marketing/landscaping-and-lawn-care-marketing/ | moves, slug matches the service name |
| /cleaning-business-marketing/ | /home-service-marketing/cleaning-business-marketing/ | moves under its hub |
| /pest-control-marketing/ | /home-service-marketing/pest-control-marketing/ | moves under its hub |
| /painting-contractor-marketing/ | /home-service-marketing/painting-contractor-marketing/ | moves under its hub |
| /window-siding-marketing/ | /home-service-marketing/window-and-siding-marketing/ | moves, slug matches the service name |
| /flooring-marketing/ | /home-service-marketing/flooring-marketing/ | moves under its hub |
| /garage-door-marketing/ | /home-service-marketing/garage-door-marketing/ | moves under its hub |
| /drain-cleaning-marketing/ | /home-service-marketing/drain-cleaning-marketing/ | moves under its hub |
| /internet-marketing-sioux-falls/ | /internet-marketing-service/ | replaced by the category hub |
| /digital-marketing-sioux-falls/ | /internet-marketing-service/ | replaced by the category hub |
| /marketing-services/ | / | old services overview, homepage now routes to every category |
| /local-seo-services/ | /internet-marketing-service/local-seo/ | replaced |
| /google-business-profile-optimization-sioux-falls/ | /internet-marketing-service/google-business-profile-optimization/ | replaced |
| /google-reviews/ | /internet-marketing-service/google-review-management/ | replaced |
| /business-citation-sioux-falls/ | /internet-marketing-service/business-citation-services/ | replaced |
| /sioux-falls-website-services/ | /website-designer/ | replaced by the category hub |
| /local-starter-website-package/ | /website-designer/contractor-website-design/ | old package retired |
| /local-pro-website-package/ | /website-designer/contractor-website-design/ | old package retired |
| /marketing-consulting/ | /marketing-consultant/ | replaced by the category hub |
| /revenue-recovery-analysis/ | /marketing-consultant/revenue-recovery-plan/ | renamed Revenue Recovery Plan (December 11) |
| /marketing-consultant/revenue-recovery-analysis/ | /marketing-consultant/revenue-recovery-plan/ | renamed; Francis changed the page address in WordPress December 14 |

Stay where they are: /, /home-service-marketing/, /pricing/, /call/, /contact/, /free-review-app/, /home-service-marketing-articles/, /community-recommends/ and every article.

Before launch:
- Pull the live list of published pages from WordPress and add any old page not listed here, so nothing 404s.
- Redirects live in the plugin, so they work on SiteGround without a separate redirect plugin. If Yoast or Rank Math already has a redirect for one of these URLs, remove the old one so they don't loop.
- After launch, test every old URL once and confirm it lands on the new page in one hop.

## Added in sajmedia-site 2.5.1 (keyword map approved by Francis, December 14, 2026)

Posts stay in WordPress but redirect and drop out of the sitemaps. Per-page Search Console clicks could not be checked (Search Console is not connected in Windsor, and TownScore only has site totals: 10 clicks in November for the whole site).

| Old URL | New URL | Why |
|---|---|---|
| /local-seo-in-sioux-falls-how-businesses-actually-win-google/ | /internet-marketing-service/local-seo/ | competed for local SEO Sioux Falls |
| /everything-you-need-to-know-about-local-seo/ | /internet-marketing-service/local-seo/ | same topic as the service page |
| /how-to-master-home-services-marketing-in-sioux-falls/ | /home-service-marketing/ | competed with the hub |
| /sioux-falls-web-design-that-works/ | /website-designer/ | competed with the hub |
| /why-old-school-seo-isnt-enough-anymore/ | /ai-seo-shift/ | same topic |
| /why-social-proof-matters-and-how-to-harness-its-power-for-maximum-impact/ | /ways-to-use-social-proof-statistics-boost-revneue/ | two posts on one topic |
| /how-sioux-falls-small-businesses-can-dominate-local-marketing/ | / | dated 2025, broad |
| /the-one-marketing-strategy-you-cant-ignore-in-2025/ | /blog/ | dated 2025 |
| /the-real-estate-marketing-shift-thats-separating-top-agents-from-the-rest/ | /blog/ | off plan |
| /how-to-market-your-holistic-health-practice/ | /blog/ | off plan |
| /why-biological-dentists-partner-with-sajmedia/ | /blog/ | off plan |
| /local-marketing-playbook-for-professional-services-in-sioux-falls/ | /blog/ | off plan |
| /how-to-grow-your-business-with-the-power-of-reciprocity/ | /blog/ | off plan |
| /marketing-for-home-watch-companies/ | /home-service-marketing/ | removed page still getting visits |
| /what-is-positioning/ | /blog/ | removed page still getting visits |
| /wordpress-website-maintenance-services/ | /website-designer/website-hosting-and-care/ | removed page still getting visits |
