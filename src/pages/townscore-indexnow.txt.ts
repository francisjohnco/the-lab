// IndexNow key file. TownScore tells Bing (which feeds ChatGPT search and Copilot) about every new page the
// moment it goes live, and Bing reads this file to know the ping really comes from this site.
// The key is the TownScore tracker key, which is already public in the tracker on every page.
import type { APIRoute } from 'astro';
import { SITE } from '../consts';

export const GET: APIRoute = () => {
  const key = String(SITE.townscore?.trackerKey || '');
  if (!/^[A-Za-z0-9-]{8,128}$/.test(key)) return new Response('Not found', { status: 404 });
  return new Response(key, { headers: { 'Content-Type': 'text/plain; charset=utf-8' } });
};
