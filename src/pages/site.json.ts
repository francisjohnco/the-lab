// The site manifest. TownScore reads this after every deploy so the plan knows what already exists.
import { SITE } from '../consts';
import { allRoutes } from '../lib/routes';
export async function GET() {
  const routes = await allRoutes();
  const pages = routes.map((r) => ({
    url: r.url, type: r.type, category: r.category || null,
    title: r.data.seoTitle, meta: r.data.metaDescription,
    h1: r.type === 'home' ? (SITE.homeH1 || SITE.primaryCategory) : r.data.h1,
    faqs: (r.data.faqs || []).length, noindex: !!r.noindex, sample: !!r.sample,
  }));
  const body = {
    generator: 'the-lab', version: 1, builtAt: new Date().toISOString(),
    client: SITE.townscore.client || null, url: SITE.url, business: SITE.businessName,
    primaryCategory: SITE.primaryCategory, homeH1: SITE.homeH1 || null, primaryHub: SITE.primaryHub || null, phone: SITE.phone, serviceArea: SITE.serviceArea,
    tracker: !!SITE.townscore.trackerKey,
    counts: { pages: pages.length, categories: pages.filter((p) => p.type === 'category').length, services: pages.filter((p) => p.type === 'service').length, locations: pages.filter((p) => p.type === 'location').length, blog: pages.filter((p) => p.type === 'blog').length },
    pages,
  };
  return new Response(JSON.stringify(body, null, 2), { headers: { 'Content-Type': 'application/json' } });
}
