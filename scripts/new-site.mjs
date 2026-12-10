// npm run new-site -- client-name
// Copies the-lab into ../client-name, resets it for a client, and creates a private GitHub repo.
import fs from 'node:fs';
import path from 'node:path';
import { execSync } from 'node:child_process';

const name = (process.argv[2] || '').trim();
if (!/^[a-z0-9][a-z0-9-]{1,60}$/.test(name)) { console.error('Usage: npm run new-site -- client-name (lowercase letters, numbers and dashes)'); process.exit(1); }
const src = process.cwd();
const dest = path.resolve(src, '..', name);
if (fs.existsSync(dest)) { console.error(`${dest} already exists.`); process.exit(1); }
const skip = new Set(['node_modules', 'dist', '.astro', '.git', '.netlify']);
fs.cpSync(src, dest, { recursive: true, filter: (p) => !skip.has(path.basename(p)) });
const pkg = JSON.parse(fs.readFileSync(path.join(dest, 'package.json'), 'utf8'));
pkg.name = name; fs.writeFileSync(path.join(dest, 'package.json'), JSON.stringify(pkg, null, 2) + '\n');
fs.writeFileSync(path.join(dest, 'BUILD-NOTES.md'), `# ${name} build notes\n\nStarted ${new Date().toISOString().slice(0, 10)} from the-lab.\n\n`);
const sh = (c) => execSync(c, { cwd: dest, stdio: 'inherit' });
sh('git init -q -b main && git add -A && git commit -qm "Start from the-lab"');
if (process.env.LAB_NO_GITHUB) console.log('Skipped GitHub (LAB_NO_GITHUB set).');
else try { sh(`gh repo create ${name} --private --source . --push`); }
catch { console.log('\nGitHub repo was not created (is gh signed in?). The site folder is ready; push it when you can.'); }
console.log(`\nReady: ${dest}\nNext: put the research in resources/, fill src/consts.ts, replace the sample content.\nThe build will refuse to run until the research is in.`);
