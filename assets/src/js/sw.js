// Caches static files and an offline page. Never stores signed in pages or API data.
const V = '__NCA_VERSION__', CACHE = 'nca-' + V, BASE = '__NCA_THEME_URL__';
// Icons are versioned in the page and manifest, so leave them to the browser.
const STATIC = [BASE + 'dist/app.css?v=' + V, BASE + 'dist/app.js?v=' + V, BASE + 'dist/theme-init.js?v=' + V, BASE + 'fonts/onest-latin-wght-normal.woff2'];
const OFFLINE = `<!doctype html><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1"><title>Offline</title><link rel=stylesheet href="${BASE}dist/app.css?v=${V}"><script src="${BASE}dist/theme-init.js?v=${V}"></script><body class="grid min-h-dvh place-items-center bg-mist p-6 font-sans text-ink"><div class="max-w-sm rounded-3xl border border-edge/80 bg-surface p-6 text-center"><h1 class="text-2xl font-bold">You are offline</h1><p class="mt-2 text-slate-600">The Nyeri Club app needs a connection. Tee times, guests and the gate desk load again when you are back online.</p><a href="/" class="mt-5 inline-flex min-h-11 items-center rounded-2xl nca-strong px-5 font-semibold">Try again</a></div>`;

self.addEventListener('install', (e) => { e.waitUntil(caches.open(CACHE).then((c) => c.addAll(STATIC)).then(() => self.skipWaiting())); });
self.addEventListener('activate', (e) => { e.waitUntil(caches.keys().then((ks) => Promise.all(ks.filter((k) => k !== CACHE).map((k) => caches.delete(k)))).then(() => self.clients.claim())); });
self.addEventListener('fetch', (e) => {
  const r = e.request, u = new URL(r.url);
  if (r.method !== 'GET' || u.origin !== location.origin) return;
  if (r.mode === 'navigate') { e.respondWith(fetch(r).catch(() => new Response(OFFLINE, { headers: { 'Content-Type': 'text/html; charset=utf-8' } }))); return; }
  if (u.href.startsWith(BASE)) {
    const fresh = /\.(css|js)$/.test(u.pathname);
    e.respondWith(caches.open(CACHE).then(async (c) => {
      // The version query on an icon is meaningful. Do not let an old icon
      // answer a new URL just because the path matches.
      const icon = u.pathname.includes('/icons/');
      const hit = await c.match(r, { ignoreSearch: !icon });
      const net = fetch(r).then((res) => { if (res.ok && !icon) c.put(r, res.clone()); return res; });
      // Styles and scripts go to the network first so an update shows at once.
      if (fresh && navigator.onLine) return net.catch(() => hit || Response.error());
      return hit || net.catch(() => Response.error());
    }));
  }
});
