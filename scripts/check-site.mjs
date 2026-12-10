// Rule check. Reads the finished site in dist and checks every LAB rule.
// Any failure stops the deploy with a plain reason. Runs after every build.
import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const dist = path.join(root, 'dist');
const consts = fs.readFileSync(path.join(root, 'src/consts.ts'), 'utf8');
const primary = (consts.match(/primaryCategory:\s*'([^']+)'/) || [])[1] || '';
const siteUrl = ((consts.match(/url:\s*'([^']+)'/) || [])[1] || '').replace(/\/$/, '');
const tracker = (consts.match(/trackerKey:\s*'([^']*)'/) || [])[1] || '';
const isTemplate = consts.includes("'Placeholder Business Name'");

const fails = [];
const warns = [];
const fail = (page, msg) => fails.push(`${page}  ${msg}`);
const warn = (page, msg) => warns.push(`${page}  ${msg}`);
const decode = (s) => s.replace(/&amp;/g, '&').replace(/&#39;|&#x27;/g, "'").replace(/&quot;/g, '"').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/<[^>]+>/g, '').trim();

if (!fs.existsSync(dist)) { console.error('No dist folder. Build first.'); process.exit(1); }
const html = [];
const js = [];
(function walk(d) { for (const f of fs.readdirSync(d)) { const p = path.join(d, f); if (fs.statSync(p).isDirectory()) walk(p); else if (f.endsWith('.html')) html.push(p); else if (f.endsWith('.js')) js.push(p); } })(dist);
if (js.length) fail('site', `ships JavaScript files (${js.map((f) => path.relative(dist, f)).join(', ')}). LAB sites are zero JS.`);

const urlOf = (f) => { const r = '/' + path.relative(dist, f).replace(/\\/g, '/'); return r === '/404.html' ? '/404' : r.replace(/index\.html$/, ''); };
const pages = html.map((f) => ({ url: urlOf(f), src: fs.readFileSync(f, 'utf8') }));
const titles = new Map();
const metas = new Map();
const sitemap = fs.existsSync(path.join(dist, 'sitemap.xml')) ? fs.readFileSync(path.join(dist, 'sitemap.xml'), 'utf8') : '';
const robots = fs.existsSync(path.join(dist, 'robots.txt')) ? fs.readFileSync(path.join(dist, 'robots.txt'), 'utf8') : '';

// Category of a URL: first path segment, for category and service pages.
const manifest = fs.existsSync(path.join(dist, 'site.json')) ? JSON.parse(fs.readFileSync(path.join(dist, 'site.json'), 'utf8')) : { pages: [] };
const typeOf = new Map(manifest.pages.map((p) => [p.url, p]));
const categoryUrls = new Set(manifest.pages.filter((p) => p.type === 'category').map((p) => p.url));
// Optional homepage deviation (Williamsburg example): homepage H1 is the phrase people search,
// and the primary category keyword lives on the named category hub instead.
const homeH1 = manifest.homeH1 || '';
const primaryHub = manifest.primaryHub || '';
if (homeH1 && !primaryHub) fail('src/consts.ts', 'homeH1 is set, so primaryHub must name the category hub that carries the primary category keyword.');
if (primaryHub && !categoryUrls.has(`/${primaryHub}/`)) fail('src/consts.ts', `primaryHub "${primaryHub}" is not a category page.`);
if (homeH1) console.log(`  note  Homepage H1 deviation in use: "${homeH1}", primary category keyword on /${primaryHub}/.`);

for (const { url, src } of pages) {
  const is404 = url === '/404';
  const info = typeOf.get(url) || {};
  const noindex = /<meta name="robots" content="noindex"/.test(src);
  const h1s = [...src.matchAll(/<h1[^>]*>([\s\S]*?)<\/h1>/g)].map((m) => decode(m[1]));
  if (h1s.length !== 1) fail(url, `has ${h1s.length} H1 tags. Every page needs exactly one.`);
  if (url === '/' && !homeH1 && h1s[0] !== primary) fail(url, `H1 is "${h1s[0]}" but must be the exact primary category "${primary}".`);
  if (url === '/' && homeH1 && h1s[0] !== homeH1) fail(url, `H1 is "${h1s[0]}" but homeH1 in src/consts.ts says "${homeH1}".`);
  if (info.type === 'category' && h1s[0] === primary && url !== `/${primaryHub}/`) fail(url, 'category page H1 repeats the primary category word for word. Use the reworded phrase.');

  // Main menu: service categories and one Locations hub only (LAB quick tip). Never individual services, towns or landmarks.
  const nav = (src.match(/<nav[\s\S]*?<\/nav>/) || [''])[0];
  const navBad = [...nav.matchAll(/href="([^"]+)"/g)].map((m) => m[1]).filter((h) => !['/', '/locations/', '/#about', '/#contact'].includes(h) && !categoryUrls.has(h));
  if (navBad.length) fail(url, `main menu links to ${[...new Set(navBad)].join(', ')}. The menu lists service categories and one Locations hub only.`);

  const title = decode((src.match(/<title>([\s\S]*?)<\/title>/) || [])[1] || '');
  if (!title) fail(url, 'has no title.');
  else {
    if (title.length > 60) fail(url, `title is ${title.length} characters. Keep it under 60: "${title}".`);
    if (!is404) { if (titles.has(title)) fail(url, `title is the same as ${titles.get(title)}.`); else titles.set(title, url); }
  }
  const meta = decode((src.match(/<meta name="description" content="([^"]*)"/) || [])[1] || '');
  if (!is404) {
    if (!meta) fail(url, 'has no meta description.');
    else if (meta.length < 120 || meta.length > 154) fail(url, `meta description is ${meta.length} characters. LAB Writer wants it under 155, and 120 or more so it is not thin.`);
    if (meta) { if (metas.has(meta)) fail(url, `meta description is the same as ${metas.get(meta)}.`); else metas.set(meta, url); }
    const canon = (src.match(/<link rel="canonical" href="([^"]+)"/) || [])[1];
    if (!canon) fail(url, 'has no canonical link.');
    else if (canon !== siteUrl + url) fail(url, `canonical is ${canon} but should be ${siteUrl + url}.`);
  }
  if (!/<meta property="og:image" content="[^"]+"/.test(src)) fail(url, 'has no og:image.');
  const ld = (src.match(/application\/ld\+json/g) || []).length;
  if (url === '/' && ld !== 1) fail(url, 'needs exactly one LocalBusiness JSON-LD block.');
  if (url !== '/' && ld) fail(url, 'has JSON-LD. Schema goes on the homepage only.');

  // Links inside the main content only (header and footer menus are allowed to link anywhere).
  const main = (src.match(/<main[\s\S]*?<\/main>/) || [''])[0];
  const links = [...main.matchAll(/href="(\/[^"#]*)/g)].map((m) => m[1]).filter((h) => !/\.(webp|jpg|png|svg|pdf)$/.test(h));
  if (links.some((h) => h.startsWith('/thank-you'))) fail(url, 'links to the thank-you page.');
  if (url === '/') {
    const bad = links.filter((h) => h !== '/' && !categoryUrls.has(h));
    if (bad.length) fail(url, `homepage content links to ${[...new Set(bad)].join(', ')}. The homepage links only to category pages.`);
  }
  if (info.type === 'category' || info.type === 'service') {
    const own = '/' + info.category + '/';
    const bad = links.filter((h) => h !== '/' && !h.startsWith(own) && !['/privacy-policy/', '/terms/'].includes(h));
    if (bad.length) fail(url, `links outside its own category: ${[...new Set(bad)].join(', ')}. Same-category links only.`);
  }

  if (info.type === 'location') {
    const bad = links.filter((h) => /^\/locations\/[^/]+\//.test(h) && h !== url);
    if (bad.length) fail(url, `links to other location pages: ${[...new Set(bad)].join(', ')}. Location pages never link to each other (landmark pages inside the town are fine).`);
  }

  if (!is404 && ['home', 'category', 'service', 'location', 'blog'].includes(info.type)) {
    const faqs = (main.match(/<details>\s*<summary>/g) || []).length;
    if (faqs && faqs !== 5) fail(url, `has ${faqs} FAQs. Every page gets exactly 5 (LAB Writer).`);
    if (!faqs) warn(url, 'has no FAQs. Pages get 5.');
  }

  if (url === '/thank-you/' && !noindex) fail(url, 'must be noindex.');
  if (noindex && sitemap.includes(`${siteUrl}${url}<`)) fail(url, 'is noindex but is in the sitemap.');
  if (!noindex && !is404 && !sitemap.includes(`<loc>${siteUrl}${url}</loc>`)) fail(url, 'is missing from the sitemap.');
  if (!isTemplate && !src.includes('/t.js')) fail(url, 'has no TownScore tracker. Add the trackerKey in src/consts.ts.');
  if (/—|–/.test(decode(main))) fail(url, 'has an em dash or en dash in the copy.');
}
if (robots.trim().split('\n').length !== 3 || !robots.includes('Sitemap:')) fail('robots.txt', 'must be exactly three lines ending with the sitemap.');
if (isTemplate) warn('site', 'This is the-lab starter. Tracker and research checks are relaxed.');

for (const w of warns) console.log('  note  ' + w);
if (fails.length) {
  console.error(`\nRule check failed. ${fails.length} problem${fails.length > 1 ? 's' : ''} to fix before this site can deploy.\n`);
  for (const f of fails) console.error('  ' + f);
  console.error('');
  process.exit(1);
}
console.log(`Rule check passed. ${pages.length} pages checked.`);
