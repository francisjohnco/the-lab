import { SITE } from '../consts';
import { allRoutes } from '../lib/routes';
export async function GET() {
  const urls = (await allRoutes()).filter((r) => !r.noindex);
  const body = `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${urls.map((r) => `  <url><loc>${SITE.url}${r.url}</loc></url>`).join('\n')}\n</urlset>\n`;
  return new Response(body, { headers: { 'Content-Type': 'application/xml' } });
}
