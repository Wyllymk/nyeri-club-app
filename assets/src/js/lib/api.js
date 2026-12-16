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

/** Make a branded PDF of a list and hand it to the browser. */
export async function pdf(type, { from = '', to = '', q = '', subject_type = '', subject_id = 0 } = {}) {
  const p = new URLSearchParams({ type });
  if (from) p.set('from', from);
  if (to) p.set('to', to);
  if (q) p.set('q', q);
  if (subject_type) p.set('subject_type', subject_type);
  if (subject_id) p.set('subject_id', String(subject_id));
  const res = await fetch(`${BOOT.rest}export/pdf?${p}`, { credentials: 'same-origin', headers: { 'X-WP-Nonce': BOOT.nonce } });
  if (!res.ok) throw new Error('The PDF could not be made. Try again.');
  const blob = await res.blob();
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  const suggested = res.headers.get('X-NCA-Filename');
  let filename = '';
  if (suggested) {
    try { filename = decodeURIComponent(suggested); } catch { filename = suggested; }
  }
  a.download = filename || `nyeri-club-${type}-${new Date().toISOString().slice(0, 19).replace(/[-:T]/g, '')}.pdf`;
  document.body.appendChild(a);
  a.click();
  a.remove();
  setTimeout(() => URL.revokeObjectURL(url), 1000);
}

export function toast(text, kind = 'ok') {
  window.Alpine.store('toast').push(text, kind);
}

export function openProfile() {
  window.dispatchEvent(new CustomEvent('nca-profile'));
}
