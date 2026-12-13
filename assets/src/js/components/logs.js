import { api, toast, BOOT, pdf } from '../lib/api.js';
import { stampText } from '../lib/format.js';

const TONE = { auth: ['key-round', 'bg-brand-50 text-brand-600'], booking: ['calendar-days', 'bg-fairway-50 text-fairway-600'], member: ['users', 'bg-violet-50 text-violet-700'], staff: ['shield-check', 'bg-violet-50 text-violet-700'], reciprocal: ['handshake', 'bg-brand-50 text-brand-600'], settings: ['settings', 'bg-amber-50 text-amber-600'], schedule: ['settings', 'bg-amber-50 text-amber-600'], reserved: ['ticket', 'bg-amber-50 text-amber-600'], block: ['ticket', 'bg-amber-50 text-amber-600'], sms: ['message-square-text', 'bg-brand-50 text-brand-600'], logs: ['eye', 'bg-slate-100 text-slate-500'], profile: ['circle-user', 'bg-brand-50 text-brand-600'] };
const G = 'bg-fairway-50 text-fairway-700', B = 'bg-brand-50 text-brand-700', R = 'bg-rose-50 text-rose-700', N = 'bg-slate-100 text-slate-500';
// The provider's own words, shown as written, with a plain label. Anything unknown shows raw.
const PROV = { delivrd: ['Delivered', G], delivered: ['Delivered', G], acceptd: ['Accepted by network', B], accepted: ['Accepted by network', B], sent: ['Sent to network', B], enroute: ['On its way', B], queued: ['Queued at provider', B], pending: ['Pending at provider', B], undeliv: ['Undelivered', R], undelivered: ['Undelivered', R], undeliverable: ['Undelivered', R], expired: ['Expired', R], rejectd: ['Rejected', R], rejected: ['Rejected', R], deleted: ['Deleted', R], failed: ['Failed', R], invalid_phone: ['Invalid phone', R] };
const OURS = { queued: ['Waiting to send', B], sent: ['Sent', B], failed: ['Failed', R], skipped: ['Skipped', N], cancelled: ['Cancelled', N] };
const browser = (ua) => {
  if (!ua) return '';
  const b = /Edg\//.test(ua) ? 'Edge' : /OPR\//.test(ua) ? 'Opera' : /Firefox\//.test(ua) ? 'Firefox' : /Chrome\//.test(ua) ? 'Chrome' : /Safari\//.test(ua) ? 'Safari' : 'Browser';
  const o = /Android/.test(ua) ? 'Android' : /iPhone|iPad/.test(ua) ? 'iOS' : /Windows/.test(ua) ? 'Windows' : /Mac OS/.test(ua) ? 'macOS' : /Linux/.test(ua) ? 'Linux' : '';
  return o ? `${b} on ${o}` : b;
};
const one = (r) => (r.provider ? PROV[r.provider.toLowerCase()] || [r.provider, B] : OURS[r.status] || [r.status, N]);
const NAMES = { confirmed: 'Confirmation', reminder: 'Reminder', moved: 'Moved', cancelled: 'Cancelled', back9_reminder: 'Back 9 reminder', login_code: 'Sign in code', login_link: 'Sign in link', invite: 'Invite', test: 'Test' };

export default function logsPage(kind) {
  const sms = kind === 'sms';
  const url = new URLSearchParams(location.search);
  return {
    sms,
    f: { q: '', from: '', to: '', action: 'all', status: url.get('status') || 'all', channel: 'sms' },
    get params() { return { ...this.f, action: this.f.action === 'all' ? '' : this.f.action, status: this.f.status === 'all' ? '' : this.f.status }; },
    isAdmin: !!(BOOT.user && BOOT.user.admin), items: [], page: 1, pages: 1, total: 0, loading: true, stale: false, error: '', openId: 0,
    init() { this.load(); },
    async makePdf() {
      try { await pdf(sms ? 'visitors' : 'audit', { from: this.f.from, to: this.f.to, q: this.f.q.trim() }); }
      catch (e) { toast(e.message, 'error'); }
    },
    async load() {
      this.stale = true; this.error = '';
      try {
        const r = await api(sms ? 'logs/sms' : 'logs/audit', { query: { ...this.params, page: this.page, per_page: 25 } });
        Object.assign(this, { items: r.items, pages: r.pages, total: r.total });
      } catch (e) { this.error = e.message; }
      this.loading = false; this.stale = false;
    },
    reload() { this.page = 1; this.load(); },
    go(p) { this.page = p; this.load(); window.scrollTo({ top: 0, behavior: 'smooth' }); },
    toggle(id) { this.openId = this.openId === id ? 0 : id; },
    key: (r) => (sms ? 'sms' : String(r.action || 'logs').split('.')[0]),
    icon(r) { return sms ? (r.channel === 'sms' ? 'smartphone' : 'mail') : (TONE[this.key(r)] || TONE.logs)[0]; },
    tone(r) { return sms ? 'bg-brand-50 text-brand-600' : (TONE[this.key(r)] || TONE.logs)[1]; },
    title: (r) => (sms ? r.message : r.summary || r.action),
    meta: (r) => (sms ? `${stampText(r.scheduled)} · ${r.to}${r.person ? ' · ' + r.person : ''} · ${NAMES[r.event] || r.event}` : `${stampText(r.at)} · ${r.user}${r.role ? ' (' + r.role + ')' : ''}${r.ip ? ' · ' + r.ip : ''}${r.agent ? ' · ' + browser(r.agent) : ''}`),
    status: (r) => (sms ? one(r)[0] : ''),
    pillClass: (r) => (sms ? one(r)[1] : ''),
    details(r) {
      const d = sms
        ? [['Channel', r.channel], ['Event', NAMES[r.event] || r.event], ['Recipient', r.to], ['Sent', stampText(r.sent) || 'Not sent'], ['Attempts', String(r.attempts)], ['Provider status', r.provider || ''], ['Provider reason', r.reason || ''], ['Last checked', stampText(r.checked) || ''], ['Provider id', r.provider_id || ''], ['Error', r.error || ''], ['Booking', r.booking_id ? '#' + r.booking_id : '']]
        : [['Action', r.action], ['Object', r.object], ['IP address', r.ip], ['Browser', browser(r.agent)], ['Device details', r.agent]];
      return d.filter((x) => x[1]).map(([k, v]) => ({ k, v }));
    },
    pretty: (o) => JSON.stringify(o, null, 2),
    async check(r) {
      try { const x = await api('sms/check/' + r.id, { method: 'POST' }); toast('Provider says: ' + x.status); this.load(); } catch (e) { toast(e.message, 'error'); }
    },
    async remove(r) {
      if (!window.confirm('Delete this entry for good?')) return;
      try { await api(sms ? 'logs/sms' : 'logs/audit', { method: 'DELETE', query: { id: r.id } }); toast('Entry deleted'); this.load(); } catch (e) { toast(e.message, 'error'); }
    },
    async removeAll() {
      if (!window.confirm(`Delete all ${this.total} matching entries for good? This cannot be undone.`)) return;
      try { const x = await api(sms ? 'logs/sms' : 'logs/audit', { method: 'DELETE', query: { ...this.params } }); toast(x.deleted + ' deleted'); this.reload(); } catch (e) { toast(e.message, 'error'); }
    },
  };
}
