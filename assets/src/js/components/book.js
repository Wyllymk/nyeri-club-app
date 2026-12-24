import { api, BOOT, toast, openProfile } from '../lib/api.js';
import { addDays, dayParts, longDay, clock, clockText, hourLabel, toMin, fromMin } from '../lib/format.js';

export default function bookPage() {
  const me = BOOT.user || { id: 0, name: '' };
  const adv = (BOOT.settings && BOOT.settings.advance_days) || 7;
  const boot = (BOOT.page_data && BOOT.page_data.book) || null;
  return {
    date: BOOT.today, sheet: boot ? boot.sheet : null, loading: !boot, stale: false, error: '', tab: 'sheet',
    mine: boot ? (boot.mine || []) : [], mineLoading: !boot,
    picked: null, players: [], q: '', results: [], skipBack: false, backTime: '', conflict: null, formError: '', saving: false,
    moving: null, cancelling: null, days: [], timer: null, seq: 0,

    init() {
      this.days = Array.from({ length: adv + 1 }, (_, i) => dayParts(addDays(BOOT.today, i), BOOT.today));
      if (!boot) { this.load(true); this.loadMine(); }
      this.timer = setInterval(() => { if (!document.hidden && !this.picked) this.load(false); }, 60000);
      document.addEventListener('visibilitychange', () => { if (!document.hidden && !this.picked) { this.load(false); this.loadMine(); } });
    },

    clock(t) { return clock(t); },
    longDay(d) { return longDay(d); },
    openProfile() { openProfile(); },

    async load(first) {
      const my = ++this.seq;
      if (first) this.loading = true; else this.stale = true;
      this.error = '';
      try {
        const s = await api('sheet', { query: { date: this.date } });
        if (my !== this.seq) return;
        this.sheet = s;
      } catch (e) { if (my === this.seq) this.error = e.message; }
      if (my === this.seq) { this.loading = false; this.stale = false; }
    },
    refresh() { this.load(false); this.loadMine(); },
    setDate(d) { this.date = d; this.sheet = null; this.load(true); },
    async loadMine() {
      try { this.mine = (await api('me/bookings')).items; } catch { /* keep old list */ }
      this.mineLoading = false;
    },

    get dateTitle() { return this.date === BOOT.today ? 'Today' : longDay(this.date); },
    get closedDay() { return !!(this.sheet && this.sheet.closed); },
    get noMore() { return !!(this.sheet && !this.sheet.closed && this.sheet.slots.length > 0 && this.groups.length === 0); },
    get openCount() { return this.sheet ? this.sheet.slots.filter((s) => s.can_book).length : 0; },
    get summary() { const n = this.openCount; return n === 0 ? 'No open slots' : `${n} open ${n === 1 ? 'slot' : 'slots'}`; },
    get groups() {
      if (!this.sheet) return [];
      const out = []; let cur = null;
      for (const s of this.sheet.slots) {
        if (s.status === 'past') continue;
        const key = s.time.slice(0, 2);
        if (!cur || cur.key !== key) { cur = { key, label: hourLabel(s.time), slots: [] }; out.push(cur); }
        cur.slots.push(s);
      }
      return out;
    },

    get capacity() { return (this.sheet && this.sheet.capacity) || 4; },
    dots(s) { return Array.from({ length: this.capacity }, (_, i) => i < s.taken); },
    label(s) {
      const cap = this.capacity;
      if (s.mine) return 'You are booked here';
      if (s.status === 'blocked') return s.block ? s.block.reason : 'Blocked';
      if (s.status === 'reserved') return s.reserved && s.reserved.label ? 'Reserved for ' + s.reserved.label : 'Reserved';
      if (s.status === 'full') return 'Full';
      if (s.status === 'past') return 'Time passed';
      if (!s.can_book && s.taken > 0) return `${s.taken} of ${cap} booked, flight closed`;
      if (s.taken > 0) return `${s.taken} of ${cap} booked, ${s.free} ${s.free === 1 ? 'spot' : 'spots'} left`;
      return `Open for up to ${cap} players`;
    },
    actionText(s) {
      if (s.mine) return 'Booked';
      if (s.can_book) return this.moving ? 'Move here' : (s.taken > 0 ? 'Join' : 'Book');
      return { blocked: 'Blocked', reserved: 'Reserved', full: 'Full', past: 'Past' }[s.status] || 'Closed';
    },
    actionClass(s) {
      if (s.can_book) return 'nca-strong shadow-[0_8px_18px_-8px_rgba(15,107,74,0.55)]';
      if (s.mine) return 'bg-fairway-50 text-fairway-700';
      return 'bg-slate-100 text-slate-500';
    },
    rowClass(s) {
      if (s.mine) return 'ring-2 ring-fairway-400/70';
      if (!s.can_book) return 'opacity-60';
      return '';
    },

    /* booking sheet */
    pick(s) {
      if (!s.can_book || s.mine) return;
      this.picked = s; this.q = ''; this.results = []; this.conflict = null; this.formError = ''; this.skipBack = false; this.backTime = '';
      this.players = [{ id: me.id, name: me.name, self: true }];
    },
    closePick() { this.picked = null; this.conflict = null; },
    get room() { return this.picked ? Math.min(this.capacity, this.picked.free) : 1; },
    get pickedClock() { return this.picked ? clockText(this.picked.time) : ''; },
    get backNote() {
      if (this.skipBack) return 'Back 9 skipped';
      if (!this.picked || !this.sheet) return '';
      const want = toMin(this.picked.time) + (BOOT.settings.back9_offset || 120);
      const hit = this.sheet.slots.find((s) => toMin(s.time) >= want);
      return hit ? 'Back 9 at ' + clockText(hit.time) : 'No back 9 slot is left today';
    },
    async searchPartners() {
      if (this.q.trim().length < 2) { this.results = []; return; }
      try {
        const r = await api('partners', { query: { q: this.q.trim() } });
        const have = this.players.map((p) => p.id);
        this.results = r.items.filter((x) => !have.includes(x.id));
      } catch { this.results = []; }
    },
    addPartner(r) { if (this.players.length < this.room) this.players.push({ id: r.id, name: r.name }); this.q = ''; this.results = []; },
    removePlayer(id) { this.players = this.players.filter((p) => p.id !== id); },

    async save() {
      this.saving = true; this.formError = '';
      try {
        if (this.moving) {
          await api('bookings/' + this.moving.id, { method: 'PATCH', body: { date: this.date, time: this.picked.time } });
          toast('Booking moved');
          this.moving = null;
        } else {
          const body = { date: this.date, time: this.picked.time, players: this.players.map((p) => ({ type: 'member', id: p.id })), skip_back9: this.skipBack };
          if (this.backTime) body.back9_time = this.backTime;
          await api('bookings', { method: 'POST', body });
          toast('Booked for ' + clockText(this.picked.time));
        }
        this.picked = null; this.conflict = null;
        this.load(false); this.loadMine();
      } catch (e) {
        if (e.code === 'nca_back9_conflict') this.conflict = { message: e.message, suggestions: (e.data && e.data.suggestions) || [] };
        else { this.formError = e.message; if (e.status === 409) this.load(false); }
      }
      this.saving = false;
    },
    useBackTime(t) { this.backTime = t; this.conflict = null; this.save(); },
    skipBackAndSave() { this.skipBack = true; this.conflict = null; this.save(); },

    /* moving and cancelling */
    startMove(b) { this.moving = b; this.tab = 'sheet'; this.setDate(b.date); window.scrollTo({ top: 0, behavior: 'smooth' }); },
    stopMove() { this.moving = null; },
    get movingLabel() { return this.moving ? clockText(this.moving.time) + ' on ' + longDay(this.moving.date) : ''; },
    askCancel(b) { this.cancelling = b; },
    get cancelText() { return this.cancelling ? `${clockText(this.cancelling.time)} on ${longDay(this.cancelling.date)}. Your spot goes back on the tee sheet.` : ''; },
    async doCancel() {
      this.saving = true;
      try { await api('bookings/' + this.cancelling.id, { method: 'DELETE' }); toast('Booking cancelled'); this.cancelling = null; this.load(false); this.loadMine(); }
      catch (e) { toast(e.message, 'error'); this.cancelling = null; }
      this.saving = false;
    },
  };
}
