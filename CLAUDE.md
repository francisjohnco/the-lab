# The LAB starter, SAJMedia edition

Read this before touching anything. These rules come from DoubleStack LAB (SETUP.md, STARTER.md and the LAB Writer skill v1.0, which replaced the Content Writer and Content Ranker) plus SAJMedia's additions. LAB Writer lives in `.claude/skills/lab-writer` and every client repo gets a copy.

## The order, every client, no exceptions

1. Research first. Voice of Customer research and Geographic research come before anything else. If the client's research is in Notion, pull it into `resources/` first (one file per item below). The build refuses to run until these exist:
   - `resources/voc.md` Voice of Customer research, with a Sources section
   - `resources/geo.md` Geographic research, with a Sources section
   - `resources/gbp-structure.md` primary category, additional categories, services under each
   - `resources/strategy-brief.md` the locked LAB Writer Client Strategy Brief: business model, service area, ideal client, main VoC pain point, Secret Sauce Benefit, the locked Impact Hook, GBP structure, primary CTA. Saved so every session writes from the same brief.
   - `resources/copy.md` the approved copy for every page, written with LAB Writer in its recommended order (Impact Hook, Kicker, Homepage Hero, category hub descriptions, category pages, service descriptions, service pages, location and landmark pages)
   Nice to have when Francis has them, not required: `resources/interview-transcript.md` (the client interview) and `resources/business-profile.md` (the filled Business Profile Template).
2. Fill `src/consts.ts` with the business facts exactly as they appear on the Google profile (from `business-profile.md` when there is one). `primaryCategory` is the exact Google profile wording.
3. Put the approved copy into `src/content`. Delete every sample file.
4. `npm run build`. It runs the research gate, builds, then checks every rule below. Fix every failure it prints.
5. Push. Netlify deploys, then tells TownScore, which reads `/site.json` and updates the client's page list.
   The website build card in TownScore ticks each planned page itself when it sees it live. Nobody marks the site done:
   the package sets what goes live at launch, then the plan adds pages month by month, then the 30% heat map rule.
6. Get found. In TownScore, tap Send sitemap to Google on the website build card (needs the client's Google connection).
   TownScore pings Bing and AI search for every new page by itself (IndexNow, key file `/townscore-indexnow.txt`)
   and checks Google every morning for each page. Only pages Google still has not indexed after a week need a hand:
   tap Inspect next to the page and Request indexing in Search Console. Google allows no app to do that step.
7. Only after the site is live and indexed does anyone touch the Google profile.

## Rules the build checks for you

- Homepage H1 is the exact primary category. Category pages use the reworded phrase, never the exact one.
  Allowed deviation (Williamsburg Kitchen & Bath): when people search a different phrase than the primary category,
  set `homeH1` to that phrase and `primaryHub` to the category hub that carries the primary category keyword.
  Example: homepage H1 "Kitchen & Bath Remodeler", primary category keyword "Kitchen Remodeling" on /kitchen-remodeling/.
  Only use it when the research shows people search that phrase, and note why in BUILD-NOTES.md.
- The main menu lists service categories only, plus one Locations hub. Never individual services, towns or landmarks.
- One H1 per page. Titles under 60 characters and unique. Meta descriptions under 155 characters (LAB Writer), at least 120, and unique.
- Canonical on every page, og:image on every page.
- LocalBusiness JSON-LD on the homepage only.
- The homepage links only to category pages. Category and service pages link only inside their own category (no links between silos).
- Location pages never link to other location pages. They may link to landmark pages inside that town
  (a Williamsburg location page can link to a William & Mary landmark page).
- Exactly 5 FAQs on every page that has FAQs (LAB Writer service pages: Top 5 FAQs, answer first, up to 125 words). No question repeats on the site.
- The thank-you page is noindex, not linked, not in the sitemap.
- robots.txt is three lines ending with the sitemap.
- Zero JavaScript files. No em dashes or en dashes in the copy.
- The TownScore tracker is on every page of a client site (`townscore.trackerKey`).

## The same steps on WordPress plugin sites (learned on SFBN, Dec 17 2026)

Every project runs the order above. These are the parts the Astro build checks for itself but a WordPress site does not, so check them by hand every time:
- The primary category's hub page gets the reworded search as its address and H1 (SFBN: /business-networking-group/, "Business Networking Group in Sioux Falls, SD"), never the homepage's words. Set it in the Google profile draft with hubPages; TownScore flags a hub that reuses the homepage's words.
- The hub is linked: first in the main menu, and a block on the homepage headed with the exact Google category name, a 50 to 75 word summary, an inline link and a button to the hub.
- Pages a plugin draws itself (no WordPress page behind them) go into the WordPress sitemap, or Google and TownScore never see them. Canonical and og:image on every page, plugin pages included.
- Service area business: the street address stays hidden on Google and never goes on the site or in the schema. Phone and hours match the Google profile exactly on the Contact page, the footer and the homepage LocalBusiness details.
- Before Francis installs anything new he can see (a page, a section, an Office screen), send phone and desktop mockups made from the real code and styles.
- One plugin version waits at a time: each new zip includes the one before, and the note says which older ones to discard.
- Heat map searches: the main search is the primary category plus the city. Every extra search is its own paid scan of 169 spots, so keep extras to the 1 or 2 service searches that matter most (the Office fills in 2 and asks before scanning). Skip ones nobody types into Google Maps, like press releases.
- Search Console: Francis can connect it himself as a partner with any Google account that is an Owner or Full user on the property (Set up, Google sign in tile). Then pick the property, Read the site again, Send sitemap.

## Rules the build cannot check

- Claude never writes the copy in the build step. Copy comes from `resources/copy.md` word for word. If a field is missing, ask; never fill it in. New copy is written in a separate LAB Writer session and approved before it goes into copy.md.
- LAB Writer rules that apply everywhere: no em dashes, no AI virtue words (honest, genuine, transparent, seamless, tailored, trusted, premier and the like), no truism openers, no "without the hassle" style cliches, no invented stats, owner voice that passes the read aloud test.
- Keep `resources/used-local-facts.md`: every local fact used on a page or post, so no fact repeats across the site.
- Posts: Facebook 30 to 65 words with the page link in the body (page promotion) or 40 to 80 words (standalone); Google updates 100 to 300 characters. No emojis or hashtags. GBP business description 650 to 725 characters, 750 max.
- One keyword per page, never shared between pages.
- No invented numbers, reviews, licenses or claims. Flag anything that cannot be verified.
- Every client site looks different from the last one. Change the palette and fonts in `src/styles/global.css` only.
- Write what changed and why in `BUILD-NOTES.md` after each session.

## Files

- `src/consts.ts` business facts and the TownScore connection (`client`, `trackerKey`).
- `src/content/` home, categories, services, pages, locations, blog. Schema in `src/content.config.ts`.
- `src/pages/site.json.ts` the manifest TownScore reads. Do not remove it.
- `src/pages/townscore-indexnow.txt.ts` the IndexNow key file (the TownScore tracker key). Do not remove it.
- `scripts/research-gate.mjs`, `scripts/check-site.mjs` the two gates. Never weaken them to get a build through.
- `netlify/plugins/townscore-report` reports each production deploy to TownScore. It never fails a deploy.

## Commands

- `npm run new-site -- client-name` copy this starter into `../client-name` and make a private GitHub repo
- `npm run images` convert photos in `public/images` to WebP
- `npm run build` gate, build, check
- `npm run check` check an existing build again

## References

- LAB template: https://lab.doublestack.net
- LAB example built for real (H1 deviation, categories only in the menu, one Locations hub): https://williamsburgkitchenandbath.com
- The LAB Checklist (Google Doc from DoubleStack) walks the whole process step by step.
- Changing a business name or moving the business: follow `docs/change-business-name.md` in order. The Google profile is always the last step.
- Tech stack: Claude Code is the recommendation. WordPress, Webflow and Duda are fine. Wix tends to perform worse.
  SAJMedia's WordPress clients get the same rules checked through SAJMedia Connect and the TownScore Live site tab.

## Articles and SAJMedia Connect (every site from now on)

- Every WordPress client site gets SAJMedia Connect 1.5.0 or newer at launch (download it from the client's WordPress tab in the
  Local Lead Nest back office). It lets TownScore send plugin updates and approved articles to the site, and clear the cache.
- Articles are written in a Claude chat with LAB Writer, then saved with the TownScore tool `save_article`. TownScore checks them
  (title under 60, meta 120 to 154, exactly 5 FAQs, one keyword per page, no repeated FAQ, no dashes) and they wait for Francis.
  Francis approves in the Office (Today, or Do the work, Articles) and the article goes to WordPress scheduled for 9 am on its day.
  Nothing is published without his tap. Never paste articles into WordPress by hand and never ship a plugin just for an article.
- Article markdown format: `# Title`, then `**Keyword:**`, `**Address:**`, `**SEO title:**`, `**Meta description:**`, `**Publish:**`
  lines, `---`, the body with `##` sections, a questions section with 5 bold questions each followed by its answer, and `## Sources`.
- Two articles a month on Own Your Town. After launch wait about a week, then pick each article's area from the red spots on the heat map.
- Netlify (this starter) sites do not use SAJMedia Connect: an approved article goes into `src/content/blog` word for word and is pushed.
