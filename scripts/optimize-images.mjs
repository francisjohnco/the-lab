// npm run images  Converts photos in public/images to WebP at 1400px wide and 1600 for heroes, and cleans SVGs.
import fs from 'node:fs';
import path from 'node:path';
import sharp from 'sharp';
import { optimize } from 'svgo';
const dir = path.join(process.cwd(), 'public/images');
for (const f of fs.existsSync(dir) ? fs.readdirSync(dir) : []) {
  const p = path.join(dir, f);
  const ext = path.extname(f).toLowerCase();
  if (['.jpg', '.jpeg', '.png'].includes(ext)) {
    const out = p.slice(0, -ext.length) + '.webp';
    const width = /hero/i.test(f) ? 1600 : 1400;
    await sharp(p).rotate().resize({ width, withoutEnlargement: true }).webp({ quality: 78 }).toFile(out);
    fs.unlinkSync(p);
    console.log(`${f} -> ${path.basename(out)}`);
  } else if (ext === '.svg') {
    fs.writeFileSync(p, optimize(fs.readFileSync(p, 'utf8'), { multipass: true }).data);
    console.log(`${f} cleaned`);
  }
}
