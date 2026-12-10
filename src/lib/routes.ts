// One list of every indexable page. The sitemap and the site manifest both read it,
// so they can never disagree.
import { getCollection } from 'astro:content';
export type Route = { url: string; type: string; category?: string; noindex?: boolean; sample?: boolean; data: any };
export async function allRoutes(): Promise<Route[]> {
  const out: Route[] = [];
  const home = await getCollection('home');
  for (const h of home) out.push({ url: '/', type: 'home', sample: h.data.sample, data: h.data });
  for (const c of await getCollection('categories')) out.push({ url: `/${c.id}/`, type: 'category', category: c.id, noindex: c.data.noindex, sample: c.data.sample, data: c.data });
  for (const s of await getCollection('services')) out.push({ url: `/${s.data.category}/${s.id}/`, type: 'service', category: s.data.category, noindex: s.data.noindex, sample: s.data.sample, data: s.data });
  for (const p of await getCollection('pages')) out.push({ url: `/${p.id}/`, type: p.id === 'locations' ? 'locations' : 'page', noindex: p.id === 'thank-you' || p.data.noindex, sample: p.data.sample, data: p.data });
  for (const l of await getCollection('locations')) out.push({ url: `/locations/${l.id}/`, type: 'location', noindex: l.data.noindex, sample: l.data.sample, data: l.data });
  for (const b of await getCollection('blog')) out.push({ url: `/blog/${b.id}/`, type: 'blog', noindex: b.data.noindex, sample: b.data.sample, data: b.data });
  return out;
}
