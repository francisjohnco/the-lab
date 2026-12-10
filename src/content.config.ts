import { defineCollection } from 'astro:content';
import { glob } from 'astro/loaders';
import { z } from 'astro/zod';

// Permissive on purpose: approved copy must fit these fields without rewording.
const seo = {
  seoTitle: z.string(),
  metaDescription: z.string(),
  ogImage: z.string().optional(),
  noindex: z.boolean().optional(),
  sample: z.boolean().optional(),
};
const faq = z.array(z.object({ question: z.string(), answer: z.string() })).optional();
const row = z.object({
  heading: z.string(),
  image: z.string(),
  alt: z.string(),
  body: z.string(),
  button: z.object({ label: z.string(), href: z.string() }),
  image_side: z.enum(['left', 'right']).optional(),
});

const home = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/home' }),
  schema: z.object({
    ...seo,
    rows: z.array(row),
    socialProof: z.object({
      eyebrow: z.string().optional(),
      heading: z.string(),
      reviews: z.array(z.object({ quote: z.string(), author: z.string(), source: z.string().optional() })).optional(),
      credentials: z.array(z.string()).optional(),
    }).optional(),
    about: z.object({
      eyebrow: z.string().optional(),
      heading: z.string(),
      body: z.string(),
      image: z.string(),
      alt: z.string(),
      achievements: z.array(z.string()).optional(),
    }),
    faqs: faq,
  }),
});

const categories = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/categories' }),
  schema: z.object({
    ...seo,
    order: z.number(),
    eyebrow: z.string(),
    h1: z.string(),
    navLabel: z.string().optional(),
    intro: z.string(),
    image: z.string(),
    alt: z.string(),
    rows: z.array(row),
    faqs: faq,
  }),
});

const services = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/services' }),
  schema: z.object({
    ...seo,
    category: z.string(),
    order: z.number().optional(),
    h1: z.string(),
    intro: z.string(),
    image: z.string(),
    alt: z.string(),
    description: z.string(),
    sections: z.array(z.object({ heading: z.string(), body: z.string() })).min(1),
    faqs: faq,
  }),
});

const pages = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/pages' }),
  schema: z.object({ ...seo, h1: z.string() }),
});

const monthly = z.object({ ...seo, h1: z.string(), intro: z.string().optional(), image: z.string().optional(), alt: z.string().optional(), faqs: faq, date: z.coerce.date().optional() });
const locations = defineCollection({ loader: glob({ pattern: '**/*.md', base: './src/content/locations' }), schema: monthly });
const blog = defineCollection({ loader: glob({ pattern: '**/*.md', base: './src/content/blog' }), schema: monthly });

export const collections = { home, categories, services, pages, locations, blog };
