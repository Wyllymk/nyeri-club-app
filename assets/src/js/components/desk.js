import { api, BOOT, toast } from '../lib/api.js';
import { clock, clockText, longDay, initials, stampText } from '../lib/format.js';

/* Desk home: today's visitors and today's flights on one screen. */
export function deskHome(canSheet = true) {
  return {
    loading: true, error: '', date: BOOT.today, items: [], sheet: null, tab: 'arrivals',
    punch: { open: false, row: null, id_number: '', error: '', saving: false },
    init() { this.load(); },
    async load() {
      this.loading = true; this.error = '';
      const mods = BOOT.modules || {};
      try {
        const r = await api('desk/roster', { query: { date: BOOT.today } });
        this.items = r.items || [];
      } catch (e) { this.error = e.message; }
      this.sheet = (mods.golf === false || !canSheet) ? null : this.sheet;
      if (mods.golf !== false && canSheet) {
        try { this.sheet = await api('sheet', { query: { date: BOOT.today } }); }
        catch { /* keep the last sheet */ }
      }
      this.loading = false;
    },
    get counts() {
      let inside = 0, waiting = 0, unapproved = 0;
      for (const i of this.items) {
        if (i.in && !i.out) inside++;
        else if (!i.out) waiting++;
        if (i.status === 'unapproved') unapproved++;
      }
      return { expected: this.items.length, inside, waiting, unapproved };
    },
    get arrivals() { return this.items.filter((i) => !i.out); },
    get flights() {
      if (!this.sheet || !this.sheet.slots) return [];
      const out = [];
      for (const s of this.sheet.slots) {
        for (const f of s.flights || []) {
          out.push({ time: s.time, players: f.players, count: f.count, note: f.note, nine: f.nine });
        }
      }
      return out;
    },
    get flightsToday() { return this.flights.length; },
    get playersToday() { return this.flights.reduce((n, f) => n + f.count, 0); },
    clock(t) { return clock(t); },
    longDay(d) { return longDay(d); },
    initials: (r) => initials(r.name),
    kindPill(k) { return { guest: 'Guest', supplier: 'Supplier', reciprocal: 'Reciprocal', stay: 'Staying' }[k] || k; },
    kindTone(k) { return { guest: 'bg-brand-50 text-brand-700', supplier: 'bg-amber-50 text-amber-700', reciprocal: 'bg-violet-50 text-violet-700', stay: 'bg-fairway-50 text-fairway-700' }[k] || 'bg-slate-100 text-slate-600'; },
    statusText(r) { return r.status === 'unapproved' ? 'Needs approval' : r.in && !r.out ? 'Inside' : r.out ? 'Signed out' : 'Expected'; },
    statusTone(r) { return r.status === 'unapproved' ? 'bg-rose-50 text-rose-700' : r.in && !r.out ? 'bg-fairway-50 text-fairway-700' : r.out ? 'bg-slate-100 text-slate-500' : 'bg-amber-50 text-amber-700'; },
    time(iso) { return iso ? stampText(iso).replace(/^\d+ \w+,?\s*/, '') : ''; },
    guestNames(f) { return (f.players || []).map((p) => p.name.split(' ')[0]).join(', '); },
    async approve(r) {
      try { await api(`visits/${r.id}/approve`, { method: 'POST' }); toast('Visit approved'); this.load(); }
      catch (e) { toast(e.message, 'error'); }
    },
    signIn(r) {
      this.punch = { open: true, row: r, id_number: r.id_number || '', error: '', saving: false };
    },
    closePunch() { this.punch.open = false; },
    async confirmPunch() {
      const p = this.punch;
      p.saving = true; p.error = '';
      try { await api(`visits/${p.row.id}/signin`, { method: 'POST', body: { id_number: p.id_number } }); toast('Signed in'); p.open = false; this.load(); }
      catch (e) { p.error = e.message; }
      p.saving = false;
    },
    async signOut(r) {
      try { await api(`visits/${r.id}/signout`, { method: 'POST' }); toast('Signed out'); this.load(); }
      catch (e) { toast(e.message, 'error'); }
    },
  };
}
