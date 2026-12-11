// Bundles the app and service worker, and writes the icon sprite the templates inline.
import { build } from 'esbuild';
import { readFileSync, writeFileSync, mkdirSync } from 'node:fs';

mkdirSync('assets/dist', { recursive: true });

await build({
  entryPoints: { app: 'assets/src/js/app.js', sw: 'assets/src/js/sw.js', 'theme-init': 'assets/src/js/theme-init.js' },
  outdir: 'assets/dist',
  bundle: true,
  minify: true,
  format: 'iife',
  target: ['es2020', 'safari14'],
  legalComments: 'none',
});

const icons = [
  'layout-dashboard', 'calendar-days', 'users', 'handshake', 'shield-check', 'settings', 'message-square-text',
  'scroll-text', 'log-out', 'plus', 'x', 'search', 'chevron-left', 'chevron-right', 'check', 'lock', 'clock',
  'user-round', 'phone', 'mail', 'key-round', 'smartphone', 'download', 'flag', 'ellipsis', 'pencil', 'ban',
  'eye', 'bell', 'calendar', 'info', 'triangle-alert', 'circle-check', 'mountain', 'sun', 'sunrise',
  'trash-2', 'send', 'refresh-cw', 'eye-off', 'arrow-right', 'link', 'user-plus', 'save', 'wifi-off',
  'circle-user', 'ticket', 'sparkles', 'filter', 'moon', 'monitor', 'upload', 'camera', 'wallet', 'calendar-x', 'book-open', 'life-buoy', 'file-spreadsheet', 'external-link', 'shield', 'image',
  'truck', 'bed', 'hotel', 'badge-check', 'log-in', 'building-2', 'clipboard-list', 'door-open', 'user-check', 'arrow-left', 'calendar-check', 'chart-column', 'arrow-right-left', 'footprints'
];
let out = '<?php defined( \'ABSPATH\' ) || exit; ?>\n<svg xmlns="http://www.w3.org/2000/svg" class="hidden" aria-hidden="true">\n';
for (const name of icons) {
  let svg;
  try { svg = readFileSync(`node_modules/lucide-static/icons/${name}.svg`, 'utf8'); } catch { console.warn('missing icon', name); continue; }
  const inner = svg.replace(/^[\s\S]*?<svg[^>]*>/, '').replace(/<\/svg>\s*$/, '').replace(/\s+/g, ' ').trim();
  out += `<symbol id="i-${name}" viewBox="0 0 24 24">${inner}</symbol>\n`;
}
out += '</svg>\n';
mkdirSync('template-parts/layout', { recursive: true });
writeFileSync('template-parts/layout/sprite.php', out);
console.log('built js and sprite');
