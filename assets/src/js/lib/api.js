export const BOOT = (() => {
  try { return JSON.parse(document.getElementById('nca-boot').textContent); } catch { return { rest: '/wp-json/nyeri-club/v1/', nonce: '', settings: {}, user: null, today: '' }; }
})();

/** Fetch wrapper. Throws an Error with message, code, status, fields and data. */
export async function api(path, { method = 'GET', body, query } = {}) {
  let url = BOOT.rest + path.replace(/^\//, '');
  if (query) {
    const q = new URLSearchParams();
    for (const [k, v] of Object.entries(query)) if (v !== '' && v != null) q.set(k, v);
    const s = q.toString();
    if (s) url += (url.includes('?') ? '&' : '?') + s;
  }
  let res;
  try {
    res = await fetch(url, {
      method,
      credentials: 'same-origin',
      headers: { Accept: 'application/json', 'X-WP-Nonce': BOOT.nonce, ...(body && !(body instanceof FormData) ? { 'Content-Type': 'application/json' } : {}) },
      body: body ? (body instanceof FormData ? body : JSON.stringify(body)) : undefined,
    });
  } catch {
    const e = new Error('No connection. Check your signal and try again.');
    e.status = 0; e.fields = {}; e.data = {};
    throw e;
  }
  let data = null;
  try { data = await res.json(); } catch { /* empty body */ }
  if (!res.ok) {
    const e = new Error((data && data.message) || 'Something went wrong. Try again.');
    e.status = res.status;
    e.code = data && data.code;
    e.fields = (data && data.data && data.data.fields) || {};
    e.data = (data && data.data) || {};
    if (res.status === 403 && e.code === 'rest_cookie_invalid_nonce') { location.reload(); }
    throw e;
  }
  return data;
}

export function toast(text, kind = 'ok') {
  window.Alpine.store('toast').push(text, kind);
}

export function openProfile() {
  window.dispatchEvent(new CustomEvent('nca-profile'));
}
