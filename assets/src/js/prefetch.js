import { BOOT, prefetchApi } from './lib/api.js';

/**
 * Prefetch the next screen on link hover, keyboard focus or touch.
 * The HTML fetch warms the server caches. The API prefetch stores a very short
 * private copy in sessionStorage for screens that still load their data by API.
 */

const HTML_TTL = 15000;
const API_TTL = 15000;
const htmlSeen = new Map();
const apiSeen = new Map();

/** Short relative path, without the install folder. */
function relativePath(pathname) {
  let base = '';
  try { base = new URL(BOOT.home || '/', location.origin).pathname.replace(/\/+$/, ''); } catch { /* keep root */ }
  let p = pathname;
  if (base && (p === base || p.startsWith(base + '/'))) p = p.slice(base.length);
  return p.replace(/\/+$/, '') || '/';
}

function logsQuery(url) {
  const status = url.searchParams.get('status') || 'all';
  // Key order matches the logs component so the URL is identical to its API call.
  return { q: '', from: '', to: '', action: '', status: status === 'all' ? '' : status, channel: 'sms', page: 1, per_page: 25 };
}

/** API calls the target page makes when it has no boot data. */
function apiPlan(rel, url) {
  switch (rel) {
    case '/my-guests':
      return [{ path: 'me/guests' }, { path: 'me/visits' }];
    case '/clubs':
      return [{ path: 'clubs-bootstrap', query: { q: '', page: 1, per_page: 20, visits_page: 1, visits_per_page: 10 } }];
    case '/reciprocal':
      return [{ path: 'reciprocal-bootstrap', query: { q: '', page: 1, per_page: 20 } }];
    case '/sms-logs':
      return [{ path: 'logs/sms', query: logsQuery(url) }];
    case '/audit-logs':
      return [{ path: 'logs/audit', query: logsQuery(url) }];
    case '/profile':
      return [{ path: 'me' }];
    default:
      return [];
  }
}

function prefetchHtml(url) {
  const now = Date.now();
  const last = htmlSeen.get(url);
  if (last && now - last < HTML_TTL) return;
  htmlSeen.set(url, now);
  fetch(url, { credentials: 'same-origin', priority: 'low' })
    .then((res) => res.text())
    .catch(() => { /* prefetch is best effort */ });
}

function prefetchApiPlan(rel, url) {
  for (const call of apiPlan(rel, url)) {
    const key = call.path + '?' + new URLSearchParams(call.query || {}).toString();
    const now = Date.now();
    const last = apiSeen.get(key);
    if (last && now - last < API_TTL) continue;
    apiSeen.set(key, now);
    prefetchApi(call.path, { query: call.query });
  }
}

function onIntent(e) {
  if (navigator.onLine === false) return;
  const a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
  if (!a || a.target || a.hasAttribute('download') || a.hasAttribute('data-no-loader')) return;
  let url;
  try { url = new URL(a.href, location.href); } catch { return; }
  if (url.origin !== location.origin) return;
  if (url.pathname.startsWith('/wp-admin') || url.pathname.startsWith('/wp-login') || url.pathname.startsWith('/wp-json') || url.searchParams.has('nca_asset')) return;
  const rel = relativePath(url.pathname);
  if (rel === relativePath(location.pathname)) return;
  if (/\.[a-z0-9]{2,5}$/i.test(rel)) return;
  prefetchHtml(url.href);
  prefetchApiPlan(rel, url);
}

export function initPrefetch() {
  document.addEventListener('pointerover', onIntent, { passive: true });
  document.addEventListener('touchstart', onIntent, { passive: true });
  document.addEventListener('focusin', onIntent);
}
