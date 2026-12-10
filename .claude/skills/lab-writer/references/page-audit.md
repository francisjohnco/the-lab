# Single-Page Audit Playbook (Content Ranker)

Audit, score, and improve a **single local service business web page** against a weighted 10-category Helpful Content & E-E-A-T rubric (100 points total) plus a Local SEO & AI Visibility Check.

**Scope Note:** This mode evaluates an **entire page** at once—not an isolated section or single row of copy. Load `references/content-ranker-rubric.md` before scoring so every score is calibrated and defensible.

## Core Principle

Google does not penalize a topic for being commonly covered. It devalues content with no reason to exist beyond ranking: no first-hand experience, no original value, no synthesis, no point of view. The single most common failure in local SEO content is dropping in town names to look local without actually being local. This audit measures whether the page has a genuine reason to exist and shows exactly how to fix every gap.

## Workflow

### Step 1: Get the Actual Live Content

Scoring requires the real body copy, not headings alone.

- Fetch the URL if provided. Be aware that fetch tools can serve stale cached versions or miss JavaScript-rendered sections. If the user says the page was recently updated and the fetched content does not reflect it, ask the user to paste the page's full text or HTML (or select-all copy from the live page).
- **Never score from a screenshot alone.** Headings are visible in screenshots, but full body copy, alt text, links, and metadata usually are not.
- Note whether you are reviewing **live HTML** (which allows checking Title Tags, Meta Descriptions, URL slugs, heading tags, and schema) or **plain pasted text** (in which case HTML-only items in the Local SEO & AI Visibility table are marked `Needs HTML` rather than penalized).

### Step 2: Check Available Project Files (Graceful Fallback)

Before scoring, inspect the conversation or project files for the five grounding documents. Read every file that is present and list any that are missing at the top of the report. **Do not stop if files are missing**—proceed with the audit and note how missing files limit the H1/GBP check or rewrite grounding.

Expected project files:
1. **Voice of Customer (VoC) research:** Exact customer quotes, frustrations, fears, desires, and objections. Grounds rewrites in real buyer language.
2. **Client interview transcript:** Authoritative source for the substance of the work—differentiators, process, owner's voice, and real operations.
3. **Business profile:** Physical address, service areas, hours, and core NAP details.
4. **Geographic Research document:** Verified place-and-fact pairs for each community in the service area. Grounds local-relevance fixes in real facts.
5. **GBP Categories and Services document:** Official primary category, secondary categories, and individual services. Used for the H1/GBP alignment check and section-heading consistency check.

### Step 3: Check H1 & Service Alignment Against GBP (LAB Writer Rules)

Before scoring, check the page's H1 and section headings against the **GBP Categories and Services document** (if available), using **LAB Writer's page-type rules**:

- **Always note H1/GBP status in the report:** Explicitly state whether the H1 matches a GBP service category or service, or note that the GBP document was unavailable so it could not be checked.
- **Score using LAB Writer's page-type rules (not a blind penalty):**
  - **Homepage:** H1 should match the **Primary GBP Service Category** word-for-word (+ city/state).
  - **Dedicated Primary Service Category Page:** Intentionally uses a **casual, high-intent search rewording** (e.g., *"Family Dentistry in [City]"* instead of *"Dentist in [City]"*) to prevent keyword cannibalization with the homepage. Do **not** flag this as an error.
  - **Secondary Service Category Pages & Individual Service Pages:** H1 should match the corresponding **official GBP category or service name** word-for-word (clarified by purpose when needed, e.g., *"Peptide Therapy for Weight Loss in [City], [State]"*).
  - **Offer, Location, Landmark, or Custom Pages:** Legitimate strategic deviations from exact GBP names are acceptable when driven by clear buyer intent or positioning. Note the divergence gently rather than auto-penalizing.
- **Section Headings & Services Listed:** Section headings and services mentioned on the page should generally align with the GBP list. A service not listed on GBP is not automatically wrong (it may simply not have been added to GBP yet), but flag it as a helpful consistency note.
- **Voice & Substance:** The client interview transcript remains authoritative for differentiators, process, and the owner's voice across the rest of the page.

### Step 4: Score All 10 Categories & Run the Local SEO & AI Visibility Check

1. **Score Categories 1–10** using `references/content-ranker-rubric.md`.
   - Use whole points only (no half points) from 0 to each category's weight (total 100).
   - Ground every category justification in **quoted sentences and concrete elements** from the page.
   - **Be calibrated and honest:** Typical competent local service pages land in the **50s to 60s**. Above **80** is substantially better than the local norm. Low-to-mid 80s is genuinely strong. **90s** are rare and fully earned. Score the page, not the owner—never inflate scores for a client or prospect.
   - Visible on-page SEO and AI-extractability signals (doorway city swaps, crammed multi-service pages, answer-first FAQs, visible NAP/hours consistency, heading hierarchy, top-of-page entity statement, descriptive link anchors, working GBP links) directly impact Categories 3, 4, 6, 8, and 9 as defined in `references/content-ranker-rubric.md`.
2. **Complete the Local SEO & AI Visibility Check Table:**
   - Evaluate all 7 items below and mark each `Pass`, `Flag`, or `Needs HTML` (for HTML-only items when only plain text was provided):
     1. **Title Tag, Meta Description & URL Slug** *(HTML-only — does not dock the 100-pt content score if HTML is unavailable)*: Core service + primary city in `<title>` (under 60 chars), compelling meta description (under 155 chars), clean URL slug.
     2. **H1 / GBP Alignment & Heading Hierarchy**: Single H1 evaluated under LAB Writer's page-type rules; logical, descriptive H2/H3s (not generic "Our Services" / "About Us" labels).
     3. **Service-Page Architecture & Cannibalization / Doorway Risk**: Dedicated focus on one core service/intent (not cramming multiple distinct GBP services onto one generic page); no doorway city-swap template patterns or homepage cannibalization.
     4. **AI Search (GEO) Extractability**: Clear, plain-English entity statement near the top (who the business is, what they do, where they work) plus concise, self-contained, answer-first FAQ answers AI assistants can cite.
     5. **Crawlable NAP, Hours & GBP Links**: Name, Address (for brick-and-mortar), Phone, and Hours appear as crawlable text matching the Business Profile/GBP; "Get Directions" or review links actually point to the GBP listing.
     6. **Local Schema Markup (Page-Type Aware)** *(HTML-only — does not dock the 100-pt content score if HTML is unavailable)*:
        - **Homepage (or dedicated physical branch page for multi-location businesses):** Check for `LocalBusiness` (most specific subtype), address, hours, `areaServed`, `sameAs` links, and a stable `@id`, with zero contradiction against on-page text.
        - **Inner Service, Category, Location, or Offer Pages:** Do **not** flag the absence of `LocalBusiness` schema (duplicating full `LocalBusiness` markup on every inner page is unnecessary). Check only for page-specific schema where relevant—such as `Service` (referencing the homepage `LocalBusiness` `provider` via `@id`), `FAQPage` (when FAQs visibly appear on the page), and `BreadcrumbList`—and verify zero contradiction against on-page text.
     7. **Internal Linking & Descriptive Anchors**: Links cleanly to parent category page, related services/locations, and reviews/testimonials page using descriptive anchors instead of "click here" or "learn more."

### Step 5: Produce the Audit Report & LAB-Voiced Improvements

Always use this exact report structure:

```markdown
# Content Audit: [Business Name]

Page reviewed: [URL or Page Title]
Input reviewed: [Live HTML / Pasted Full Text]
Rubric: Content Ranker Helpful Content Score (10 weighted categories, 100 total) + Local SEO & AI Visibility Check
Date: [date]

## Project files used in this audit
- Available: [list available files]
- Missing: [list missing files, or "None"]
- Impact note: [Briefly state if missing files limit the H1/GBP check or make rewrites direction-setting rather than ready-to-use.]

## Score Summary
| # | Category | Score |
|---|----------|-------|
| 1 | First-Hand Experience and Specificity | X / 15 |
| 2 | Original Value and Point of View | X / 13 |
| 3 | Genuine Local Relevance | X / 12 |
| 4 | Search Intent Match and Completeness | X / 11 |
| 5 | Trust and Credibility Signals | X / 10 |
| 6 | Accuracy and Internal Consistency | X / 9 |
| 7 | Pricing and Decision Transparency | X / 8 |
| 8 | Clarity, Structure, and Readability | X / 8 |
| 9 | Conversion Clarity and User Experience | X / 7 |
| 10 | Social Proof and Verifiability | X / 7 |
| | **Total** | **XX / 100** |

## Local SEO & AI Visibility Check
| Check | Status | Notes |
|-------|--------|-------|
| Title Tag, Meta Description & URL Slug | Pass / Flag / Needs HTML | ... |
| H1 / GBP Alignment & Heading Hierarchy | Pass / Flag | ... |
| Service-Page Architecture & Cannibalization / Doorway Risk | Pass / Flag | ... |
| AI Search (GEO) Extractability | Pass / Flag | ... |
| Crawlable NAP, Hours & GBP Links | Pass / Flag | ... |
| Local Schema Markup | Pass / Flag / Needs HTML | ... |
| Internal Linking & Descriptive Anchors | Pass / Flag | ... |

## Category Detail
[One concise subsection per category (1 through 10). State the score, then justify it with quoted evidence and specific elements from the page.]

## Overall Assessment
[2–4 sentences: what the score means relative to the local norm, where points cluster, and the single highest-leverage area to fix.]

## Recommended Improvements
[Two tiers, covering EVERY low-scoring rubric item and EVERY Flagged item from the Local SEO & AI Visibility Check table.]

### Tier 1: Janitorial & Technical Fixes
[Typos, contradictions, broken FAQ answers, NAP/copyright/service-area mismatches, stock-photo asset-ID filenames, Title/Meta/Schema fixes (page-type aware), broken GBP links, vague anchor text. Explain WHY each matters and show the exact fix.]

### Tier 2: Substantive Content & SEO Improvements
[High-leverage rewrites targeting the heaviest categories and structural/AI-visibility gaps. For each item: explain what is holding it back, quote the actual Before text, and write a concrete After rewrite in LAB voice.]
```

## Rules for Recommended Improvements (LAB-Aligned Rewrites)

Every fix in **Recommended Improvements** must explain *how* to improve the item and show the concrete rewritten version—never vague advice like "make it more specific."

1. **Follow LAB Writer Step 2 Core Copywriting Rules on Every Rewrite:**
   - Plainspoken owner's voice (passes the Read-Aloud Test).
   - Reader-focused (not owner-as-narrator), literal plain English, short scannable paragraphs, unique merits over disqualifiers.
   - Zero AI virtue words (*honest, genuine, transparent, authentic, seamless, tailored, elevate, comprehensive, peace of mind, trusted, premier*), zero robotic AI crutches (*"without the hassle/guesswork/sales push"*, *"From X to Y, [City] families..."*, *"It's not just X, it's Y"*), zero truism openers, and **zero em-dashes**.
   - Pass the **Competitor Swap Test**: if a competitor could copy-paste the rewritten sentence unchanged, it is not specific enough.
2. **Ground Every Rewrite in Available Project Files (Never Fabricate):**
   - Customer language and emotional resonance → pull from **VoC research**.
   - Local relevance → pull from **Geographic Research** (verified place-and-fact pairs only).
   - Differentiators, process, and voice → pull from **Client Interview transcript**.
   - Category/service naming → align with **GBP Categories and Services** using LAB page-type rules.
   - Never invent customer quotes, local facts, prices, or business specifics. If a rewrite needs a missing fact (e.g., exact price range, technician name, local housing detail), insert a clearly marked `[Placeholder: ...]` and tell the user what real detail to drop in. When project files are missing, state plainly that rewrites are direction-setting.

## Key Audit Lessons to Apply

- **Geo-Stuffing Test & "Areas We Serve" Exemption:** Town names dropped into running body copy with nothing local attached score low. Real local conditions tied to a specific consequence (climate, housing stock, soil, permits, common systems) score high. However, a clearly labeled service-area list (*"Areas We Serve," "Service Areas,"* contact/footer list) is **exempt** from geo-stuffing and counts as a positive local-relevance signal.
- **Information-Gain Test:** For each section, ask whether it would be missing from the top ten competitor pages. Dictionary definitions and generic boilerplate score low in Category 2.
- **Janitorial Errors Compound:** A copyright year contradicting company age, mismatched service-area lists, or a pasted FAQ mismatch signal unproofed content and bleed trust.
- **Stock Photos Undercut Experience:** Real completed local work photos are one of the strongest E-E-A-T signals. Flag stock photos (especially filenames still carrying stock-library asset IDs) and prescribe real project photos with descriptive filenames, provenance alt text, and visible neighborhood + year captions.
- **Map Pack Rankings Note:** If asked why a lower-scoring page outranks a higher-scoring page in the Map Pack, explain Google's three confirmed local factors: **relevance, distance, and prominence** (reviews, citations, profile age). Content feeds relevance, which is one lever among several.
