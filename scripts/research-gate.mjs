// Research gate. Nothing gets built for a client until the research exists.
// Runs before every build. The-lab itself (sample content still present) skips the gate.
import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const contentDir = path.join(root, 'src/content');
const files = [];
(function walk(d) { if (!fs.existsSync(d)) return; for (const f of fs.readdirSync(d)) { const p = path.join(d, f); fs.statSync(p).isDirectory() ? walk(p) : f.endsWith('.md') && files.push(p); } })(contentDir);
const samples = files.filter((f) => /^sample:\s*true\s*$/m.test(fs.readFileSync(f, 'utf8')));
const consts = fs.readFileSync(path.join(root, 'src/consts.ts'), 'utf8');
const isTemplate = consts.includes("'Placeholder Business Name'");

if (isTemplate && samples.length) {
  console.log('Research gate skipped. This is the-lab starter (sample content present).');
  process.exit(0);
}

// What each file must hold before a build is allowed, and roughly how much.
const need = [
  ['voc.md', 'Voice of Customer research (trigger moments, customer words, fears, outcomes, sources)', 800],
  ['geo.md', 'Geographic research (towns, neighborhoods, local conditions, sources)', 500],
  ['gbp-structure.md', 'the Google Business Profile structure (primary category, categories, services)', 200],
  ['strategy-brief.md', 'the locked LAB Writer Client Strategy Brief, including the Impact Hook', 150],
  ['copy.md', 'the approved copy for every page', 1000],
];
const problems = [];
// Nice to have, not required: Francis does not always get an interview or a filled template.
for (const f of ['interview-transcript.md', 'business-profile.md']) {
  if (!fs.existsSync(path.join(root, 'resources', f))) console.log(`  note  resources/${f} is not there. Fine to build without it; business facts come from src/consts.ts.`);
}
for (const [file, what, min] of need) {
  const p = path.join(root, 'resources', file);
  if (!fs.existsSync(p)) { problems.push(`resources/${file} is missing. It should hold ${what}.`); continue; }
  const text = fs.readFileSync(p, 'utf8');
  const words = text.split(/\s+/).filter(Boolean).length;
  if (words < min / 5) problems.push(`resources/${file} looks empty (${words} words). It should hold ${what}.`);
  if (/\bTODO\b|\bTBD\b|\[fill in\]/i.test(text)) problems.push(`resources/${file} still has TODO, TBD or [fill in] in it.`);
}
// The brief must carry the locked Impact Hook, since every headline is built from it.
const brief = path.join(root, 'resources/strategy-brief.md');
if (fs.existsSync(brief) && !/impact hook/i.test(fs.readFileSync(brief, 'utf8'))) problems.push('resources/strategy-brief.md has no Impact Hook. Lock it with LAB Writer first.');
if (!fs.existsSync(path.join(root, 'resources/used-local-facts.md'))) console.log('  note  resources/used-local-facts.md is not there yet. Start it so local facts never repeat across pages.');
// Sources must be listed for the two research files.
for (const f of ['voc.md', 'geo.md']) {
  const p = path.join(root, 'resources', f);
  if (fs.existsSync(p) && !/^#+\s*sources/im.test(fs.readFileSync(p, 'utf8'))) problems.push(`resources/${f} has no Sources section. Research must list where it came from.`);
}
// The homepage H1 is the primary category, so it must be written in the profile structure.
const gbp = path.join(root, 'resources/gbp-structure.md');
const cat = (consts.match(/primaryCategory:\s*'([^']+)'/) || [])[1];
if (fs.existsSync(gbp) && cat && !fs.readFileSync(gbp, 'utf8').includes(cat)) problems.push(`primaryCategory in src/consts.ts ("${cat}") does not appear in resources/gbp-structure.md. They must match the Google Business Profile exactly.`);
if (samples.length) problems.push(`Sample content is still in the site: ${samples.map((s) => path.relative(root, s)).join(', ')}. Replace it with approved copy or delete it.`);
if (isTemplate) problems.push('src/consts.ts still has the placeholder business. Fill it from resources/business-profile.md.');

if (problems.length) {
  console.error('\nResearch gate stopped the build.\n');
  for (const p of problems) console.error('  ' + p);
  console.error('\nEvery site starts with Voice of Customer and Geographic research. Finish the research, then build.\n');
  process.exit(1);
}
console.log('Research gate passed.');
