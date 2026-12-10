// @ts-check
import { defineConfig } from 'astro/config';
import { SITE } from './src/consts.ts';

export default defineConfig({
  site: SITE.url,
  output: 'static',
  trailingSlash: 'always',
  build: { format: 'directory' },
});
