import { api, BOOT, toast, pdf } from '../lib/api.js';
import { addDays, longDay, clock, clockText, toMin, fromMin } from '../lib/format.js';

export default function teeSheet() {
  const p = new URLSearchParams(location.search).get('date');
  const initialDate = p && /^\d{4}-\d{2}-\d{2}$/.test(p) ? p : BOOT.today;
  const boot = (BOOT.page_data && BOOT.page_data.sheet) || null;
  const useBoot = !!(boot && boot.date === initialDate);
  return {
    date: initialDate, today: BOOT.today, sheet: useBoot ? boot : null, loading: !useBoot, stale: false, error: '', seq: 0,
    slot: null, mode: 'overview', saving: false, formError: '',
    players: [], editing: null, kind: 'member', q: '', results: [], searching: false, closed: false, wholeFlight: false, skipBack: false, backTime: '', conflict: null, room: 4,
    note: '', limit: '', override: false,
    moveFlight: null, moveDate: '', moveTime: '', moveSlots: [], cancelling: null,
    range: { label: '' },

    init() {
      if (!useBoot) this.load(true);
      setInterval(() => { if (!document.hidden && !this.slot) this.load(false); }, 60000);
    },
    clock(t) { return clock(t); },
    longDay(d) { return longDay(d); },

    async load(first) {
      const my = ++this.seq;
      if (first) this.loading = true; else this.stale = true;
      this.error = '';
      try {
        const s = await api('sheet', { query: { date: this.date } });
        if (my !== this.seq) return;
        this.sheet = s;
        if (this.slot) this.slot = s.slots.find((x) => x.time === this.slot.time) || null;
      } catch (e) { if (my === this.seq) this.error = e.message; }
      if (my === this.seq) { this.loading = false; this.stale = false; }
    },
    refresh() { this.load(false); },
    setDate(d) { if (!d) return; this.date = d; this.sheet = null; this.load(true); },
    shift(n) { this.setDate(addDays(this.date, n)); },

    get slots() { return this.sheet ? this.sheet.slots : []; },
    get closedDay() { return !!(this.sheet && this.sheet.closed); },
    get dateTitle() { return this.date === this.today ? 'Today, ' + longDay(this.date) : longDay(this.date); },
    get summary() {
      const free = this.slots.reduce((n, s) => (s.status === 'past' || s.status === 'blocked' || s.status === 'reserved' ? n : n + s.free), 0);
      const players = this.slots.reduce((n, s) => n + s.taken, 0);
      return `${players} players · ${free} spots open`;
    },
    get slotClock() { return this.slot ? clockText(this.slot.time) : ''; },
    get newReciprocalUrl() { return '/clubs'; },
    dots(s) { return Array.from({ length: this.sheet.capacity }, (_, i) => i < s.taken); },
    rowTone(s) {
      if (s.block) return 'ring-1 ring-amber-300';
      if (s.reserved) return 'ring-1 ring-violet-300';
      if (s.status === 'past') return 'opacity-60';
      return '';
    },

    openSlot(s) { this.slot = s; this.mode = 'overview'; this.formError = ''; this.conflict = null; this.limit = ''; this.override = false; },
    closeSlot() { this.slot = null; this.cancelling = null; },

    /* add or edit players */
    startBook() {
      this.mode = 'book'; this.editing = null; this.players = []; this.kind = 'member'; this.q = ''; this.results = [];
      this.closed = false; this.wholeFlight = false; this.skipBack = false; this.backTime = ''; this.conflict = null; this.formError = '';
      this.note = ''; this.limit = ''; this.override = false;
      this.room = this.slot.free;
    },
    startEdit(f) {
      this.mode = 'edit'; this.editing = f; this.kind = 'member'; this.q = ''; this.results = []; this.conflict = null; this.formError = '';
      this.players = f.players.map((p) => ({ type: p.type, id: p.id, name: p.name, detail: p.detail || '', member_no: p.member_no || '', notify: false }));
      this.note = f.note || ''; this.limit = ''; this.override = false;
      this.room = this.slot.free + f.count;
    },
    setKind(k) { this.kind = k; this.q = ''; this.results = []; },
    async search() {
      const q = this.q.trim();
      if (q.length < 2 || (this.kind === 'reciprocal' && BOOT.modules && BOOT.modules.reciprocal === false)) { this.results = []; return; }
      this.searching = true;
      try {
        const r = await api(this.kind === 'member' ? 'members' : 'reciprocal', { query: { q, status: 'active', per_page: 8 } });
        this.results = r.items.filter((x) => !this.players.some((p) => p.type === this.kind && p.id === x.id));
      } catch { this.results = []; }
      this.searching = false;
    },
    addPlayer(r) {
      if (this.players.length >= this.room) return;
      this.players.push({ type: this.kind, id: r.id, name: r.name, detail: r.home_club || '', member_no: r.member_no || '', notify: this.kind === 'reciprocal' });
      this.q = ''; this.results = [];
    },
    removePlayer(p) { this.players = this.players.filter((x) => !(x.type === p.type && x.id === p.id)); },

    async savePlayers() {
      this.saving = true; this.formError = '';
      const players = this.players.map((p) => ({ type: p.type, id: p.id, notify: !!p.notify }));
      if (this.mode === 'book' && this.wholeFlight && players.length < this.room) {
        this.formError = 'A whole flight needs ' + this.room + ' players. Add ' + (this.room - players.length) + ' more, or book only the places you have.';
        this.saving = false;
        return;
      }
      try {
        if (this.mode === 'edit') {
          await api('bookings/' + this.editing.id, { method: 'PATCH', body: { players, note: this.note, override_limit: this.override } });
          toast('Flight updated');
        } else {
          const body = { date: this.date, time: this.slot.time, players, flight_closed: this.closed || this.wholeFlight, skip_back9: this.skipBack, note: this.note, override_limit: this.override };
          if (this.backTime) body.back9_time = this.backTime;
          await api('bookings', { method: 'POST', body });
          toast('Booked for ' + clockText(this.slot.time));
        }
        this.slot = null; this.conflict = null; this.backTime = '';
        this.load(false);
      } catch (e) {
        if (e.code === 'nca_back9_conflict') this.conflict = { message: e.message, suggestions: (e.data && e.data.suggestions) || [] };
        else if (e.code === 'nca_daily_limit' && e.data && e.data.can_override) this.limit = e.message;
        else { this.formError = (e.fields && e.fields.note) || e.message; if (e.status === 409) this.load(false); }
      }
      this.saving = false;
    },
    retryAnyway() { this.override = true; this.limit = ''; if (this.mode === 'move') this.doMove(); else this.savePlayers(); },
    useBackTime(t) { this.backTime = t; this.conflict = null; this.savePlayers(); },
    skipBackAndSave() { this.skipBack = true; this.conflict = null; this.savePlayers(); },

    /* print and CSV for the selected day */
    printSheet() { window.print(); },
    csvCell: (v) => {
      const t = String(v == null ? '' : v);
      // Stop a name or note from running as a formula in a spreadsheet.
      const safe = /^[=+\-@\t\r]/.test(t) ? "'" + t : t;
      return /[",\r\n]/.test(safe) ? '"' + safe.replace(/"/g, '""') + '"' : safe;
    },
    exportCsv() {
      if (!this.sheet) return;
      const flights = this.sheet.slots.flatMap((s) => s.flights.map((f) => ({ ...f, time: s.time })));
      const back = {}; flights.forEach((f) => { if (f.linked) back[f.linked] = f.id; });
      const head = ['Time', 'Flight ID', 'Nine', 'Linked flight ID', 'Players', 'Member numbers', 'Note'];
      const rows = flights.map((f) => [clockText(f.time), f.id, f.nine === 'back' ? 'Back 9' : 'Front 9', f.linked || back[f.id] || '', f.players.map((p) => `${p.name} (${p.type}${p.detail ? ', ' + p.detail : ''})`).join('; '), f.players.filter((p) => p.member_no).map((p) => '#' + p.member_no).join('; '), f.note || '']);
      // A byte order mark lets spreadsheets read names with accents. Lines end with CR LF.
      const text = '\uFEFF' + [head, ...rows].map((r) => r.map(this.csvCell).join(',')).join('\r\n') + '\r\n';
      const url = URL.createObjectURL(new Blob([text], { type: 'text/csv;charset=utf-8' }));
      const a = document.createElement('a'); a.href = url; a.download = `tee-sheet-${this.date}.csv`; document.body.appendChild(a); a.click(); a.remove();
      setTimeout(() => URL.revokeObjectURL(url), 1000);
    },

    async makePdf() {
      try { await pdf('tee-times', { from: this.date, to: this.date }); } catch (e) { toast(e.message, 'error'); }
    },

    /* move */
    async startMove(f) {
      this.mode = 'move'; this.moveFlight = f; this.moveDate = this.date; this.moveTime = ''; this.formError = ''; this.limit = ''; this.override = false;
      await this.loadMoveSlots();
    },
    async loadMoveSlots() {
      this.moveSlots = []; this.moveTime = '';
      if (!this.moveDate) return;
      try {
        const s = await api('sheet', { query: { date: this.moveDate } });
        const need = this.moveFlight ? this.moveFlight.count : 1;
        this.moveSlots = s.slots.filter((x) => !x.block && x.status !== 'past' && (x.free >= need || (this.moveDate === this.date && x.time === this.slot.time)) && !(this.moveDate === this.date && x.time === this.slot.time));
      } catch (e) { this.formError = e.message; }
    },
    async doMove() {
      this.saving = true; this.formError = '';
      try {
        await api('bookings/' + this.moveFlight.id, { method: 'PATCH', body: { date: this.moveDate, time: this.moveTime, override_limit: this.override } });
        toast('Flight moved'); this.slot = null; this.load(false);
      } catch (e) { if (e.code === 'nca_daily_limit' && e.data && e.data.can_override) this.limit = e.message; else this.formError = e.message; }
      this.saving = false;
    },

    /* cancel */
    askCancel(f) { this.cancelling = f; },
    async doCancel() {
      this.saving = true;
      try { await api('bookings/' + this.cancelling.id, { method: 'DELETE' }); toast('Flight cancelled'); this.cancelling = null; this.slot = null; this.load(false); }
      catch (e) { toast(e.message, 'error'); this.cancelling = null; }
      this.saving = false;
    },

    /* block or reserve just this tee time */
    prep(m) { this.mode = m; this.range = { label: '' }; this.formError = ''; },
    get slotEnd() { return fromMin(toMin(this.slot.time) + ((this.sheet && this.sheet.interval) || 10)); },
    async doBlock() {
      this.saving = true; this.formError = '';
      try {
        await api('blocks', { method: 'POST', body: { date: this.date, start_time: this.slot.time, end_time: this.slotEnd, reason: this.range.label } });
        toast('Tee time blocked'); this.slot = null; this.load(false);
      } catch (e) { this.formError = (Object.values(e.fields || {})[0]) || e.message; }
      this.saving = false;
    },
    async unblock() {
      try { await api('blocks/' + this.slot.block.id, { method: 'DELETE' }); toast('Block removed'); this.slot = null; this.load(false); }
      catch (e) { toast(e.message, 'error'); }
    },
    async doReserve() {
      this.saving = true; this.formError = '';
      try {
        await api('reserved', { method: 'POST', body: { scope: 'date', date_from: this.date, start_time: this.slot.time, end_time: this.slotEnd, label: this.range.label, access: 'staff' } });
        toast('Tee time reserved'); this.slot = null; this.load(false);
      } catch (e) { this.formError = (Object.values(e.fields || {})[0]) || e.message; }
      this.saving = false;
    },
    async unreserve() {
      if (!window.confirm('This removes the whole reservation, including any other days it covers. Continue?')) return;
      try { await api('reserved/' + this.slot.reserved.id, { method: 'DELETE' }); toast('Reservation removed'); this.slot = null; this.load(false); }
      catch (e) { toast(e.message, 'error'); }
    },
  };
}
