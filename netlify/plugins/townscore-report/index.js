// After every successful deploy, tell TownScore the site changed.
// TownScore then reads /site.json from the live site and updates the client's page list,
// so the plan never asks for pages that already exist.
// Never fails the deploy: a report problem is printed, not thrown.
const fs = require('fs');
const path = require('path');

function readConsts() {
  try {
    const s = fs.readFileSync(path.join(process.cwd(), 'src/consts.ts'), 'utf8');
    const pick = (re) => (s.match(re) || [])[1] || '';
    return { client: pick(/client:\s*'([^']*)'/), tsUrl: pick(/townscore:[\s\S]*?url:\s*'([^']+)'/) || 'https://mytownscore.com' };
  } catch { return { client: '', tsUrl: 'https://mytownscore.com' }; }
}

module.exports = {
  async onSuccess({ constants, utils }) {
    const { client, tsUrl } = readConsts();
    if (!client) { console.log('TownScore report skipped. Set townscore.client in src/consts.ts.'); return; }
    if (process.env.CONTEXT && process.env.CONTEXT !== 'production') { console.log(`TownScore report skipped for ${process.env.CONTEXT} deploy.`); return; }
    const url = process.env.URL || process.env.DEPLOY_PRIME_URL || '';
    const body = {
      client, url,
      deployUrl: process.env.DEPLOY_URL || '',
      siteId: constants.SITE_ID || process.env.SITE_ID || '',
      deployId: process.env.DEPLOY_ID || '',
      commit: process.env.COMMIT_REF || '',
      branch: process.env.BRANCH || '',
    };
    try {
      const r = await fetch(`${tsUrl.replace(/\/$/, '')}/ops-api/site/report`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) });
      const t = await r.text();
      console.log(`TownScore report ${r.ok ? 'sent' : 'refused'} (${r.status}) ${t.slice(0, 200)}`);
    } catch (e) {
      console.log('TownScore report could not be sent: ' + e.message);
    }
  },
};
