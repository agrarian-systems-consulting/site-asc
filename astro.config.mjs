// @ts-check
import { defineConfig } from 'astro/config';
import mdx from '@astrojs/mdx';
import sitemap from '@astrojs/sitemap';
import tailwind from '@astrojs/tailwind';

export default defineConfig({
  site: 'https://agrarian-systems.org',
  integrations: [
    mdx(),
    sitemap(),
    tailwind({ applyBaseStyles: false }),
  ],
  redirects: {
    '/cours/qgis/': '/qgis-systel-2026/',
    '/cours/qgis/chapitre-1/': '/qgis-systel-2026/chapitre-1/',
    '/cours/qgis/chapitre-2/': '/qgis-systel-2026/chapitre-2/',
    '/cours/qgis/chapitre-3/': '/qgis-systel-2026/chapitre-3/',
    '/cours/qgis/chapitre-4/': '/qgis-systel-2026/chapitre-4/',
    '/projets/diagnostic-des-dynamiques-agraires-7-regions-du-panama-piasi-preparation/': '/projets/chef-de-projet-18-diagnostics-agraires-piasi-au-panama/',
    '/projets/3-diagnostics-agraires-preparatoires-programme-piasi/': '/projets/chef-de-projet-18-diagnostics-agraires-piasi-au-panama/',
    '/projets/formation-action-diagnostic-agraire-comarcas-indigenes-panama/': '/projets/chef-de-projet-18-diagnostics-agraires-piasi-au-panama/',
    '/projets/diagnostics-agraires-nargana-alanje-capitalisation-piasi/': '/projets/chef-de-projet-18-diagnostics-agraires-piasi-au-panama/',
  },
  build: {
    format: 'directory',
  },
});
