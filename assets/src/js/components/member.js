import { api, BOOT, toast } from '../lib/api.js';
import { longDay, shortDay, clock, clockText, stampText } from '../lib/format.js';

/* Member home: the next tee time, then guests. */
export function memberHome() {
  const boot = (BOOT.page_data && BOOT.page_data.home) || null;
  return {
    loading: !boot, error: '', mine: boot ? (boot.mine || []) : [], visits: boot ? (boot.visits || []) : [],
    init() { if (!boot) this.load(); },
    async load() {
      this.error = '';
      const mods = BOOT.modules || {};
      try {
        const [b, v] = await Promise.all([
          mods.golf === false ? Promise.resolve({ items: [] }) : api('me/bookings'),
          mods.guests === false ? Promise.resolve({ items: [] }) : api('me/visits', { query: { from: BOOT.today, per_page: 20 } }),
        ]);
        this.mine = b.items || [];
        this.visits = v.items || [];
      } catch (e) { this.error = e.message; }
      this.loading = false;
    },
    get upcoming() { return this.mine.filter((b) => !b.started); },
    get next() { return this.upcoming[0] || null; },
    get later() { return this.upcoming.slice(1, 4); },
    get guests() { return this.visits.filter((v) => v.status !== 'cancelled').slice(0, 4); },
    longDay(d) { return longDay(d); },
    shortDay(d) { return shortDay(d); },
    clock(t) { return clock(t); },
    time(iso) { return iso ? stampText(iso).replace(/^\d+ \w+,?\s*/, '') : ''; },
    guestStatus(v) { return v.status === 'unapproved' ? 'Needs approval' : v.in && !v.out ? 'Inside now' : v.out ? 'Visited' : 'Expected'; },
    guestTone(v) {
      if (v.status === 'unapproved') return 'bg-rose-50 text-rose-700';
      if (v.in && !v.out) return 'bg-fairway-50 text-fairway-700';
      if (v.out) return 'bg-slate-100 text-slate-500';
      return 'bg-amber-50 text-amber-700';
    },
  };
}

/* My guests: people I added or host, and the visits I booked for them. */
export function myGuests() {
  return {
    loading: true, error: '', guests: [], visits: [], tab: 'upcoming',
    sheet: { open: false, mode: 'existing', saving: false, errors: {}, error: '', form: {} },
    get hasContacts() { return typeof navigator !== 'undefined' && !!navigator.contacts; },
    init() {
      this.load();
      if (new URLSearchParams(location.search).get('add')) setTimeout(() => this.open(), 300);
    },
    async load() {
      this.error = '';
      try {
        const [g, v] = await Promise.all([
          api('me/guests'),
          api('me/visits', { per_page: 50 }),
        ]);
        this.guests = g.items;
        this.visits = v.items;
      } catch (e) { this.error = e.message; }
      this.loading = false;
    },
    get upcoming() { return this.visits.filter((v) => v.status !== 'cancelled' && v.date >= BOOT.today); },
    get past() { return this.visits.filter((v) => v.status === 'cancelled' || v.date < BOOT.today); },
    get rows() { return this.tab === 'past' ? this.past : this.upcoming; },
    get counts() { return { upcoming: this.upcoming.length, past: this.past.length }; },
    get countText() { return this.guests.length === 1 ? '1 guest' : `${this.guests.length} guests`; },
    shortDay(d) { return shortDay(d); },
    longDay(d) { return longDay(d); },
    time(iso) { return iso ? stampText(iso).replace(/^\d+ \w+,?\s*/, '') : ''; },
    status(v) { return v.status === 'cancelled' ? 'Cancelled' : v.status === 'unapproved' ? 'Needs approval' : v.in && !v.out ? 'Inside now' : v.out ? 'Visited' : 'Expected'; },
    tone(v) {
      if (v.status === 'cancelled') return 'bg-slate-100 text-slate-500';
      if (v.status === 'unapproved') return 'bg-rose-50 text-rose-700';
      if (v.in && !v.out) return 'bg-fairway-50 text-fairway-700';
      if (v.out) return 'bg-slate-100 text-slate-500';
      return 'bg-amber-50 text-amber-700';
    },
    canCancel(v) { return v.status !== 'cancelled' && v.date >= BOOT.today && !v.in; },
    open() {
      this.sheet = { open: true, mode: this.guests.length ? 'existing' : 'new', saving: false, errors: {}, error: '', form: { guest_id: '', visit_date: BOOT.today, first_name: '', last_name: '', phone: '', email: '', id_number: '' } };
    },
    close() { this.sheet.open = false; },
    /** Pick a guest from the phone book: name and number in one tap. */
    async fromContacts() {
      try {
        const [c] = await navigator.contacts.select(['name', 'tel'], { multiple: false });
        if (!c) return;
        const parts = (((c.name || [''])[0]) || '').trim().split(/\s+/);
        if (parts[0]) this.sheet.form.first_name = parts.shift();
        if (parts.length) this.sheet.form.last_name = parts.join(' ');
        const tel = (c.tel || [])[0] || '';
        if (tel) this.sheet.form.phone = tel.replace(/\s+/g, ' ').trim();
      } catch { toast('The phone did not share a contact.', 'error'); }
    },
    async save() {
      const s = this.sheet;
      s.saving = true; s.errors = {}; s.error = '';
      try {
        let gid = Number(s.form.guest_id) || 0;
        if (s.mode === 'new') {
          const g = await api('me/guests', {
            method: 'POST',
            body: { first_name: s.form.first_name, last_name: s.form.last_name, phone: s.form.phone, email: s.form.email, id_number: s.form.id_number },
          });
          gid = g.id;
        }
        if (!gid) {
          s.errors = { guest_id: 'Pick a guest.' };
          s.saving = false;
          return;
        }
        const v = await api('me/visits', { method: 'POST', body: { guest_id: gid, visit_date: s.form.visit_date } });
        toast(v.warning ? 'Visit saved, but: ' + v.warning : 'Visit saved', v.warning ? 'error' : 'ok');
        s.open = false;
        this.load();
      } catch (e) {
        s.errors = e.fields || {};
        if (!Object.keys(s.errors).length) s.error = e.message;
      }
      s.saving = false;
    },
    async cancel(v) {
      try { await api(`me/visits/${v.id}`, { method: 'DELETE' }); toast('Visit cancelled'); this.load(); }
      catch (e) { toast(e.message, 'error'); }
    },
  };
}
