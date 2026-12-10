# The LAB starter, SAJMedia edition

Read this before touching anything. These rules come from DoubleStack LAB (SETUP.md, STARTER.md, the Content Writer and Content Ranker skills) plus SAJMedia's additions.

## The order, every client, no exceptions

1. Research first. Voice of Customer research and Geographic research come before anything else. If the client's research is in Notion, pull it into `resources/` first (one file per item below). The build refuses to run until these exist:
   - `resources/voc.md` Voice of Customer research, with a Sources section
   - `resources/geo.md` Geographic research, with a Sources section
   - `resources/gbp-structure.md` primary category, additional categories, services under each
   - `resources/copy.md` the approved copy for every page, written with the Content Writer skill
   Nice to have when Francis has them, not required: `resources/interview-transcript.md` (the client interview) and `resources/business-profile.md` (the filled Business Profile Template).
2. Fill `src/consts.ts` with the business facts exactly as they appear on the Google profile (from `business-profile.md` when there is one). `primaryCategory` is the exact Google profile wording.
3. Put the approved copy into `src/content`. Delete every sample file.
4. `npm run build`. It runs the research gate, builds, then checks every rule below. Fix every failure it prints.
5. Push. Netlify deploys, then tells TownScore, which reads `/site.json` and updates the client's page list.
6. Only after the site is live and indexed does anyone touch the Google profile.

## Rules the build checks for you

- Homepage H1 is the exact primary category. Category pages use the reworded phrase, never the exact one.
  Allowed deviation (Williamsburg Kitchen & Bath): when people search a different phrase than the primary category,
  set `homeH1` to that phrase and `primaryHub` to the category hub that carries the primary category keyword.
  Example: homepage H1 "Kitchen & Bath Remodeler", primary category keyword "Kitchen Remodeling" on /kitchen-remodeling/.
  Only use it when the research shows people search that phrase, and note why in BUILD-NOTES.md.
- The main menu lists service categories only, plus one Locations hub. Never individual services, towns or landmarks.
- One H1 per page. Titles under 60 characters and unique. Meta descriptions 150 to 160 characters and unique.
- Canonical on every page, og:image on every page.
- LocalBusiness JSON-LD on the homepage only.
- The homepage links only to category pages. Category and service pages link only inside their own category (no links between silos).
- Location pages never link to other location pages. They may link to landmark pages inside that town
  (a Williamsburg location page can link to a William & Mary landmark page).
- Exactly 5 FAQs on every page that has FAQs (Content Writer rule). No question repeats on the site.
- The thank-you page is noindex, not linked, not in the sitemap.
- robots.txt is three lines ending with the sitemap.
- Zero JavaScript files. No em dashes or en dashes in the copy.
- The TownScore tracker is on every page of a client site (`townscore.trackerKey`).

## Rules the build cannot check

- Claude never writes the copy. Copy comes from `resources/copy.md` word for word. If a field is missing, ask; never fill it in.
- One keyword per page, never shared between pages.
- No invented numbers, reviews, licenses or claims. Flag anything that cannot be verified.
- Every client site looks different from the last one. Change the palette and fonts in `src/styles/global.css` only.
- Write what changed and why in `BUILD-NOTES.md` after each session.

## Files

- `src/consts.ts` business facts and the TownScore connection (`client`, `trackerKey`).
- `src/content/` home, categories, services, pages, locations, blog. Schema in `src/content.config.ts`.
- `src/pages/site.json.ts` the manifest TownScore reads. Do not remove it.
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
- Tech stack: Claude Code is the recommendation. WordPress, Webflow and Duda are fine. Wix tends to perform worse.
  SAJMedia's WordPress clients get the same rules checked through SAJMedia Connect and the TownScore Live site tab.
