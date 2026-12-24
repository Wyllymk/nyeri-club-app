import { api, toast, BOOT, pdf } from '../lib/api.js';
import { stampText, shortDay, initials, clockText } from '../lib/format.js';

/* ------------------------------------------------------------------ *
 * Desk: everyone expected, inside and gone for a day.
 * ------------------------------------------------------------------ */
export function visitorDesk() {
  const boot = (BOOT.page_data && BOOT.page_data.visitors) || null;
  const useBoot = !!(boot && boot.date === BOOT.today);
  return {
    date: BOOT.today,
    items: useBoot ? (boot.items || []) : [], loading: !useBoot, error: '', tab: 'all', q: '', busy: 0,
    reg: { open: false, step: 'search', q: '', results: [], searching: false, guest: null, date: BOOT.today, host: '', host_id: null, hostMode: 'member', courtesy: '', hosts: [], notes: '', form: {}, errors: {}, saving: false, lookup: [], lookupBusy: false, lookupHidden: false, lookupFor: '' },
    get canCourtesy() { return !!(BOOT.user && BOOT.user.courtesy); },
    get hasContacts() { return typeof navigator !== 'undefined' && !!navigator.contacts; },
    punch: { open: false, row: null, id_number: '', error: '', saving: false, action: 'in' },
    init() { if (!useBoot) this.load(); },
    get today() { return this.date === BOOT.today; },
    get rows() {
      const q = this.q.trim().toLowerCase();
      return this.items.filter((r) => {
        if (this.tab === 'inside' && !(r.in && !r.out)) return false;
        if (this.tab === 'waiting' && (r.in || r.out)) return false;
        if (this.tab === 'out' && !r.out) return false;
        if (this.tab === 'unapproved' && r.status !== 'unapproved') return false;
        if (!q) return true;
        return (r.name + ' ' + r.detail + ' ' + r.phone).toLowerCase().includes(q);
      });
    },
    get counts() {
      const c = { all: this.items.length, inside: 0, waiting: 0, out: 0, unapproved: 0 };
      for (const r of this.items) {
        if (r.in && !r.out) c.inside++; else if (r.out) c.out++; else c.waiting++;
        if (r.status === 'unapproved') c.unapproved++;
      }
      return c;
    },
    dayLabel(d) { return shortDay(d); },
    async load() {
      this.loading = true; this.error = '';
      try {
        const r = await api('desk/roster', { query: { date: this.date } });
        this.items = r.items;
      } catch (e) { this.error = e.message; }
      this.loading = false;
    },
    shift(n) {
      const d = new Date(this.date + 'T12:00:00Z');
      d.setUTCDate(d.getUTCDate() + n);
      this.date = d.toISOString().slice(0, 10);
      this.load();
    },
    todayDate() { this.date = BOOT.today; this.load(); },
    kindPill(k) { return { guest: 'Guest', supplier: 'Supplier', reciprocal: 'Reciprocal', stay: 'Staying' }[k] || k; },
    kindTone(k) { return { guest: 'bg-brand-50 text-brand-700', supplier: 'bg-amber-50 text-amber-700', reciprocal: 'bg-violet-50 text-violet-700', stay: 'bg-fairway-50 text-fairway-700' }[k] || 'bg-slate-100 text-slate-600'; },
    statusText(r) { return r.status === 'unapproved' ? 'Not approved' : r.in && !r.out ? 'Inside' : r.out ? 'Signed out' : 'Expected'; },
    statusTone(r) { return r.status === 'unapproved' ? 'bg-rose-50 text-rose-700' : r.in && !r.out ? 'bg-fairway-50 text-fairway-700' : r.out ? 'bg-slate-100 text-slate-500' : 'bg-amber-50 text-amber-700'; },
    time(iso) { return iso ? stampText(iso).replace(/^\d+ \w+,?\s*/, '') : ''; },

    // Sign in and out
    ask(r) {
      if (r.in && !r.out) return this.out(r);
      this.punch = { open: true, row: r, id_number: r.id_number || '', error: '', saving: false, action: 'in' };
    },
    closePunch() { this.punch.open = false; },
    async confirmPunch() {
      const p = this.punch;
      p.saving = true; p.error = '';
      try {
        if (p.row.kind === 'stay') {
          await api(`accommodation/stays/${p.row.id}/punch`, { method: 'POST', body: { action: p.action || 'in', id_number: p.id_number } });
        } else {
          await api(this.punchPath(p.row, 'signin'), { method: 'POST', body: { id_number: p.id_number } });
        }
        toast('Signed in'); p.open = false; this.load();
      } catch (e) { p.error = e.message; }
      p.saving = false;
    },
    async out(r) {
      try { await api(this.punchPath(r, 'signout'), { method: 'POST' }); toast('Signed out'); this.load(); }
      catch (e) { toast(e.message, 'error'); }
    },
    punchPath(r, what) {
      const map = { guest: 'visits', supplier: 'supplier-visits', reciprocal: 'club-visits', stay: 'accommodation/stays' };
      if (r.kind === 'stay') return `accommodation/stays/${r.id}/punch`;
      return `${map[r.kind]}/${r.id}/${what}`;
    },
    async stayPunch(r, action) {
      if (action === 'in' || action === 'back') {
        this.punch = { open: true, row: r, id_number: '', error: '', saving: false, action };
        return;
      }
      try { await api(`accommodation/stays/${r.id}/punch`, { method: 'POST', body: { action } }); this.load(); }
      catch (e) { toast(e.message, 'error'); }
    },

    // Register a visit
    openRegister() {
      this.reg = { open: true, step: 'search', q: '', results: [], searching: false, guest: null, date: this.date, host: '', host_id: null, hostMode: 'member', courtesy: '', hosts: [], notes: '', form: {}, errors: {}, saving: false, lookup: [], lookupBusy: false, lookupHidden: false, lookupFor: '' };
    },
    closeRegister() { this.reg.open = false; },
    async searchGuests() {
      const q = this.reg.q.trim();
      if (q.length < 2) { this.reg.results = []; return; }
      this.reg.searching = true;
      try { this.reg.results = (await api('guests/search', { query: { q, limit: 8 } })).items; }
      catch { this.reg.results = []; }
      this.reg.searching = false;
    },
    pick(g) { this.reg.guest = g; this.reg.step = 'details'; },
    newGuest() {
      this.reg.guest = null; this.reg.step = 'new'; this.reg.errors = {}; this.reg.form = {};
      this.reg.lookup = []; this.reg.lookupBusy = false; this.reg.lookupHidden = false; this.reg.lookupFor = '';
    },
    /**
     * The phone number is how the desk knows a guest. While the operator types
     * it, find any record that already uses the number so the visit can go on
     * that record instead of making a second one.
     */
    async lookupPhone() {
      const phone = String(this.reg.form.phone || '').trim();
      const digits = phone.replace(/\D/g, '');
      this.reg.lookupFor = phone;
      this.reg.lookupHidden = false;
      if (digits.length < 7) { this.reg.lookup = []; return; }
      this.reg.lookupBusy = true;
      try {
        const items = (await api('guests/search', { query: { q: phone, limit: 5 } })).items || [];
        if (this.reg.lookupFor !== phone) return;
        const tail = (v) => String(v || '').replace(/\D/g, '').slice(-9);
        this.reg.lookup = items.filter((g) => g.phone && tail(g.phone) === tail(phone));
      } catch { this.reg.lookup = []; }
      this.reg.lookupBusy = false;
    },
    /** Use the record already on file, then book the visit like a normal one. */
    useExisting(g) {
      this.reg.guest = g; this.reg.step = 'details'; this.reg.lookup = [];
      this.reg.lookupBusy = false; this.reg.errors = {};
    },
    hideLookup() { this.reg.lookupHidden = true; },
    back() { this.reg.step = 'search'; },
    async searchHosts() {
      const q = this.reg.host.trim();
      if (q.length < 2) { this.reg.hosts = []; return; }
      try { this.reg.hosts = (await api('hosts', { query: { q } })).items; } catch { this.reg.hosts = []; }
    },
    pickHost(h) { this.reg.host = h.name; this.reg.host_id = h.id; this.reg.hosts = []; },
    clearHost() { this.reg.host = ''; this.reg.host_id = null; },
    setHostMode(m) { this.reg.hostMode = m; this.reg.errors = {}; },
    /** The phone book on a phone gives a name and a number in one tap. */
    async fromContacts() {
      try {
        const [c] = await navigator.contacts.select(['name', 'tel'], { multiple: false });
        if (!c) return;
        const full = (c.name || [''])[0] || '';
        const parts = full.trim().split(/\s+/);
        if (parts[0]) this.reg.form.first_name = parts.shift();
        if (parts.length) this.reg.form.last_name = parts.join(' ');
        const tel = (c.tel || [])[0] || '';
        if (tel) { this.reg.form.phone = tel.replace(/\s+/g, ' ').trim(); await this.lookupPhone(); }
      } catch (e) { toast(e.message === 'The user cancelled.' ? 'No contact picked' : 'The phone did not share a contact.', 'error'); }
    },
    async register() {
      const r = this.reg;
      r.errors = {};
      if (r.hostMode === 'member' && !r.host_id) {
        r.errors = { host_id: 'Pick the member who hosts this guest.' };
        toast('Pick the member who hosts this guest.', 'error');
        return;
      }
      if (r.hostMode === 'courtesy' && !r.courtesy.trim()) {
        r.errors = { courtesy: 'Type who brings this guest.' };
        toast('Type who brings this guest.', 'error');
        return;
      }
      r.saving = true;
      let reused = false;
      try {
        if (r.step === 'new') {
          try {
            r.guest = await api('guests', { method: 'POST', body: r.form });
          } catch (e) {
            // The number is already on record. Use that guest and book the visit,
            // the same way the old system did, instead of making a second record.
            if (e.code !== 'nca_duplicate_phone' || !e.data || !e.data.guest) throw e;
            r.guest = e.data.guest;
            r.step = 'details';
            r.lookup = [];
            reused = true;
          }
        }
        const res = await api('visits', { method: 'POST', body: { guest_id: r.guest.id, visit_date: r.date, host_id: r.hostMode === 'member' ? r.host_id : null, courtesy: r.hostMode === 'courtesy' ? r.courtesy.trim() : '', notes: r.notes } });
        if (reused) toast('Visit saved for the guest already on record: ' + r.guest.name);
        else toast(res.warning ? 'Visit saved, but: ' + res.warning : 'Visit saved', res.warning ? 'error' : 'ok');
        r.open = false;
        this.date = r.date;
        this.load();
      } catch (e) {
        r.errors = e.fields || {};
        if (!Object.keys(r.errors).length) toast(e.message, 'error');
        if (r.step === 'new' && e.fields) r.step = 'new';
      }
      r.saving = false;
    },
    async approve(r) {
      try { await api(`visits/${r.id}/approve`, { method: 'POST' }); toast('Visit approved'); this.load(); }
      catch (e) { toast(e.message, 'error'); }
    },
    async cancelVisit(r) {
      try { await api(`visits/${r.id}`, { method: 'DELETE' }); toast('Visit cancelled'); this.load(); }
      catch (e) { toast(e.message, 'error'); }
    },
    initials: (r) => initials(r.name),
  };
}

/* ------------------------------------------------------------------ *
 * Directory: guests, suppliers, accommodation guests, club members.
 * ------------------------------------------------------------------ */
/** Status labels read like a sentence: Active, not active. */
const cap = (s) => (s ? String(s).charAt(0).toUpperCase() + String(s).slice(1) : '');
const DIR = {
  guests: {
    one: 'guest', label: 'guests', endpoint: 'guests', load: (q, page, status, by) => api('guests', { query: { q, page, per_page: 20, status, by } }),
    lookup: async (q) => (await api('guests/search', { query: { q, limit: 6 } })).items || [],
    fields: [
      { key: 'first_name', label: 'First name', req: true }, { key: 'last_name', label: 'Last name', req: true },
      { key: 'phone', label: 'Phone', type: 'tel', ph: '0712 345 678', req: true }, { key: 'email', label: 'Email', type: 'email' },
      { key: 'id_number', label: 'Identity number' }, { key: 'notes', label: 'Notes', area: true, wide: true },
    ],
    sub: (g) => `${g.phone}${g.id_number ? ' · ' + g.id_number : ''}`,
    pill: (g) => cap(g.status),
    tone: (g) => (g.status === 'active' ? 'bg-fairway-50 text-fairway-700' : 'bg-rose-50 text-rose-700'),
    rows: (g) => {
      const u = g.usage || { month_used: 0, month_limit: 0, year_used: 0, year_limit: 0 };
      		return [
		  ['Phone', g.phone], ['Email', g.email || 'None'], ['Identity number', g.id_number || 'None'],
		  ['Visits this month', `${u.month_used} of ${u.month_limit}`],
		  ['Visits this year', `${u.year_used} of ${u.year_limit}`],
		  ['Last visit', g.last_visit ? shortDay(g.last_visit) : 'Never'],
		  ['Guest since', g.created ? shortDay(g.created) : 'None'],
		];
    },
  },
  suppliers: {
    one: 'supplier', label: 'suppliers', endpoint: 'suppliers', load: (q, page, status) => api('suppliers', { query: { q, page, per_page: 20, status } }),
    lookup: async (q) => (await api('suppliers', { query: { q, per_page: 6 } })).items || [],
    fields: [
      { key: 'company', label: 'Company', wide: true, req: true }, { key: 'contact_first_name', label: 'Contact first name', req: true },
      { key: 'contact_last_name', label: 'Contact last name', req: true }, { key: 'phone', label: 'Phone', type: 'tel', req: true },
      { key: 'email', label: 'Email', type: 'email' }, { key: 'vehicle', label: 'Vehicle number' },
      { key: 'id_number', label: 'Identity number' }, { key: 'notes', label: 'Notes', area: true, wide: true },
    ],
    sub: (s) => `${s.name} · ${s.phone}`,
    pill: (s) => cap(s.status),
    tone: (s) => (s.status === 'active' ? 'bg-fairway-50 text-fairway-700' : 'bg-rose-50 text-rose-700'),
    rows: (s) => [['Company', s.company], ['Contact', s.name], ['Phone', s.phone], ['Email', s.email || 'None'], ['Vehicle', s.vehicle || 'None'], ['Visits', s.visits]],
  },
  'accom-guests': {
    one: 'guest', label: 'guests', endpoint: 'accommodation/guests', load: (q, page) => api('accommodation/guests', { query: { q, page, per_page: 20 } }),
    lookup: async (q) => (await api('accommodation/guests', { query: { q, per_page: 6 } })).items || [],
    fields: [
      { key: 'first_name', label: 'First name', req: true }, { key: 'last_name', label: 'Last name', req: true },
      { key: 'phone', label: 'Phone', type: 'tel', req: true }, { key: 'email', label: 'Email', type: 'email' },
      { key: 'id_number', label: 'Identity number' }, { key: 'vehicle', label: 'Vehicle number' },
    ],
    sub: (g) => `${g.phone}${g.vehicle ? ' · ' + g.vehicle : ''}`,
    pill: () => 'Guest',
    tone: () => 'bg-brand-50 text-brand-700',
    rows: (g) => [['Phone', g.phone], ['Email', g.email || 'None'], ['Identity number', g.id_number || 'None'], ['Vehicle', g.vehicle || 'None']],
  },
  reciprocal: {
    one: 'member', label: 'members', endpoint: 'club-members', load: (q, page) => api('club-members', { query: { q, page, per_page: 20 } }),
    lookup: async (q) => (await api('club-members', { query: { q, per_page: 6 } })).items || [],
    fields: [
      { key: 'first_name', label: 'First name', req: true }, { key: 'last_name', label: 'Last name', req: true },
      { key: 'club_id', label: 'Home club', type: 'select', optionsFrom: 'clubs', req: true },
      { key: 'member_number', label: 'Home member number' }, { key: 'id_number', label: 'Identity number', req: true },
      { key: 'phone', label: 'Phone', type: 'tel' }, { key: 'email', label: 'Email', type: 'email' },
    ],
    sub: (m) => `${m.club}${m.member_number ? ' · #' + m.member_number : ''}`,
    pill: (m) => cap(m.status),
    tone: (m) => (m.status === 'active' ? 'bg-fairway-50 text-fairway-700' : 'bg-rose-50 text-rose-700'),
    rows: (m) => [['Club', m.club], ['Member number', m.member_number || 'None'], ['Identity number', m.id_number || 'None'], ['Phone', m.phone || 'None'], ['Email', m.email || 'None']],
  },
  'club-members': {
    one: 'member', label: 'members', endpoint: 'club-members', load: (q, page) => api('club-members', { query: { q, page, per_page: 20 } }),
    fields: [
      { key: 'first_name', label: 'First name', req: true }, { key: 'last_name', label: 'Last name', req: true },
      { key: 'id_number', label: 'Identity number', req: true }, { key: 'member_number', label: 'Home member number' },
      { key: 'phone', label: 'Phone', type: 'tel' }, { key: 'email', label: 'Email', type: 'email' },
    ],
    sub: (m) => `${m.club}${m.member_number ? ' · #' + m.member_number : ''}`,
    pill: (m) => cap(m.status),
    tone: (m) => (m.status === 'active' ? 'bg-fairway-50 text-fairway-700' : 'bg-rose-50 text-rose-700'),
    rows: (m) => [['Club', m.club], ['Member number', m.member_number || 'None'], ['Identity number', m.id_number], ['Phone', m.phone || 'None'], ['Email', m.email || 'None']],
  },
};

export function directory(type) {
  const c = DIR[type];
  const emptyVisit = () => ({
    date: BOOT.today, host: '', host_id: null, hostMode: 'member', courtesy: '', hosts: [],
    purpose: '', check_in: BOOT.today, check_out: '', room: '', reason: 'casual',
  });
  const emptyDrawer = (mode, record) => ({
    open: true, mode, record, history: [], activity: [], loading: mode === 'view',
    form: { ...record }, errors: {}, saving: false, confirming: false, visitError: '',
    match: null, using: null, lookup: { q: '', results: [], busy: false }, visit: emptyVisit(),
  });
  return {
    type, items: [], clubs: [], loading: true, error: '', q: '', by: '', page: 1, pages: 1, total: 0,
    tab: 'guests', visits: [], visitsLoading: false, visitsLoaded: false, visitsError: '', visitsQ: '', visitsStatus: 'all', visitsPage: 1, visitsPages: 1, visitsTotal: 0,
    visitPunch: { open: false, row: null, id_number: '', error: '', saving: false },
    drawer: { open: false, mode: 'view', record: {}, history: [], activity: [], loading: false, form: {}, errors: {}, saving: false, confirming: false, visitError: '', match: null, using: null, lookup: { q: '', results: [], busy: false }, visit: emptyVisit() },
    fields: c.fields,
    get canCourtesy() { return !!(BOOT.user && BOOT.user.courtesy); },
    get canDesk() { return !!(BOOT.caps && BOOT.caps.desk); },
    get canRegisterVisits() { return !!(BOOT.caps && BOOT.caps.register_visits); },
    get hasContacts() { return typeof navigator !== 'undefined' && !!navigator.contacts; },
    get activityKind() { return { guests: 'guest', suppliers: 'supplier', 'accom-guests': 'accommodation', reciprocal: 'reciprocal' }[this.type] || ''; },
    get hasActivity() { return Boolean(this.activityKind) && this.drawer.mode === 'view' && Boolean(this.drawer.activity && (this.drawer.activity.length || this.drawer.loading)); },
    get hasVisitTab() { return ['guests', 'suppliers', 'reciprocal'].includes(this.type); },
    get visitStorageKey() { return 'nca_' + this.type + '_tab'; },
    get visitEndpoint() { return ({ guests: 'visits', suppliers: 'supplier-visits', reciprocal: 'club-visits' })[this.type] || 'visits'; },
    get visitActionLabel() { return this.type === 'accom-guests' ? 'Register stay' : this.type === 'reciprocal' ? 'Register club visit' : 'Register visit'; },
    get visitTitle() { return this.visitActionLabel; },
    init() {
      if (this.hasVisitTab) {
        let wantVisits = false;
        try { wantVisits = new URLSearchParams(location.search).get('tab') === 'visits'; } catch { /* no URL */ }
        if (!wantVisits) {
          try { wantVisits = localStorage.getItem(this.visitStorageKey) === 'visits'; } catch { /* storage not available */ }
        }
        if (wantVisits) { this.tab = 'visits'; this.visitsLoading = true; this.loadVisits(); }
      }
      this.load();
    },
    get countText() { return this.total === 1 ? `1 ${c.one}` : `${this.total} ${c.label}`; },
    // Guest visits tab: the list of visits, like the VMS guests page.
    setTab(t) {
      this.tab = t;
      try { localStorage.setItem(this.visitStorageKey, t); } catch { /* storage not available */ }
      if (t === 'visits' && !this.visitsLoaded && !this.visitsLoading) this.loadVisits();
    },
    visitPrimary(v) {
      if (this.type === 'suppliers') return v.contact || v.company || 'Supplier';
      return v.guest || v.name || 'Guest';
    },
    visitDetails(v) {
      const out = [];
      if (this.type === 'guests') {
        out.push({ icon: 'user-round', text: v.host ? 'Host: ' + v.host : v.courtesy ? 'Courtesy of ' + v.courtesy : 'Club guest' });
      } else if (this.type === 'suppliers') {
        out.push({ icon: 'building-2', text: v.company || 'Supplier' });
        out.push({ icon: 'clipboard-list', text: v.purpose || 'Supplier visit' });
        if (v.vehicle) out.push({ icon: 'truck', text: v.vehicle });
      } else {
        out.push({ icon: 'handshake', text: v.club || 'Reciprocal club' });
        out.push({ icon: 'flag', text: this.reasonLabel(v.reason) });
      }
      if (v.phone) out.push({ icon: 'phone', text: v.phone });
      return out;
    },
    visitState(v) {
      if (v.status === 'cancelled') return 'cancelled';
      if (v.status === 'unapproved') return 'unapproved';
      if (v.date > BOOT.today) return 'scheduled';
      if (v.in && v.out) return 'completed';
      if (v.in) return 'onsite';
      if (v.date === BOOT.today) return 'expected';
      return 'missed';
    },
    visitLabel(v) {
      const s = this.visitState(v);
      return { scheduled: 'Scheduled', expected: 'Expected', onsite: 'On site', completed: 'Completed', missed: 'Missed', cancelled: 'Cancelled', unapproved: 'Unapproved' }[s] || cap(s);
    },
    visitTone(v) {
      const s = this.visitState(v);
      return {
        scheduled: 'bg-brand-50 text-brand-700', expected: 'bg-amber-50 text-amber-700',
        onsite: 'bg-fairway-50 text-fairway-700', completed: 'bg-slate-100 text-slate-600',
        missed: 'bg-amber-50 text-amber-700', cancelled: 'bg-slate-100 text-slate-500',
        unapproved: 'bg-rose-50 text-rose-700',
      }[s] || 'bg-slate-100 text-slate-600';
    },
    visitInitials(v) { return initials(this.visitPrimary(v)); },
    visitHasActions(v) { const s = this.visitState(v); return (this.canDesk && (s === 'expected' || s === 'onsite')) || this.canApproveVisit(v) || this.canCancelVisit(v); },
    canApproveVisit(v) { return this.canDesk && this.type === 'guests' && this.visitState(v) === 'unapproved'; },
    canCancelVisit(v) { const s = this.visitState(v); return this.canRegisterVisits && this.type === 'guests' && s !== 'cancelled' && s !== 'completed' && s !== 'onsite' && !v.in; },
    setVisitsStatus(s) { this.visitsStatus = s; this.reloadVisits(); },
    get visitsRows() {
      if (this.visitsStatus === 'all') return this.visits;
      if (this.visitsStatus === 'unapproved') return this.visits.filter((v) => this.visitState(v) === 'unapproved');
      if (this.visitsStatus === 'cancelled') return this.visits.filter((v) => this.visitState(v) === 'cancelled');
      return this.visits.filter((v) => this.visitState(v) === this.visitsStatus);
    },
    get visitsCountText() { return this.visitsTotal === 1 ? '1 visit' : `${this.visitsTotal} visits`; },
    async loadVisits() {
      this.visitsError = '';
      this.visitsLoading = true;
      const statusMap = this.type === 'guests'
        ? { cancelled: 'cancelled', unapproved: 'unapproved', completed: 'completed' }
        : { cancelled: 'cancelled', completed: 'completed' };
      const serverStatus = statusMap[this.visitsStatus] || '';
      const query = { q: this.visitsQ.trim(), page: this.visitsPage, per_page: 20 };
      if (serverStatus) query.status = serverStatus;
      try {
        const r = await api(this.visitEndpoint, { query });
        this.visits = r.items || [];
        this.visitsPages = r.pages || 1;
        this.visitsTotal = r.total || 0;
        this.visitsLoaded = true;
      } catch (e) { this.visitsError = e.message; }
      this.visitsLoading = false;
    },
    reloadVisits() { this.visitsPage = 1; this.loadVisits(); },
    goVisits(p) { this.visitsPage = p; this.loadVisits(); },
    visitTime(v) { return v.date ? shortDay(v.date) : ''; },
    visitIn(v) { return v.in ? stampText(v.in).replace(/^\d+ \w+,?\s*/, '') : ''; },
    visitOut(v) { return v.out ? stampText(v.out).replace(/^\d+ \w+,?\s*/, '') : ''; },
    askVisitIn(v) {
      if (v.date !== BOOT.today) { toast(`This visit is for ${v.date}, not today.`, 'error'); return; }
      this.visitPunch = { open: true, row: v, id_number: '', error: '', saving: false };
    },
    closeVisitPunch() { this.visitPunch.open = false; },
    async confirmVisitIn() {
      const p = this.visitPunch;
      p.saving = true; p.error = '';
      try {
        await api(`${this.visitEndpoint}/${p.row.id}/signin`, { method: 'POST', body: { id_number: p.id_number } });
        toast('Signed in'); p.open = false; this.loadVisits();
      } catch (e) { p.error = e.message; }
      p.saving = false;
    },
    async signOutVisit(v) {
      try { await api(`${this.visitEndpoint}/${v.id}/signout`, { method: 'POST' }); toast('Signed out'); this.loadVisits(); }
      catch (e) { toast(e.message, 'error'); }
    },
    async approveVisit(v) {
      try { await api(`visits/${v.id}/approve`, { method: 'POST' }); toast('Visit approved'); this.loadVisits(); }
      catch (e) { toast(e.message, 'error'); }
    },
    async cancelVisitRow(v) {
      try { await api(`visits/${v.id}`, { method: 'DELETE' }); toast('Visit cancelled'); this.loadVisits(); }
      catch (e) { toast(e.message, 'error'); }
    },
    sub: c.sub, pill: c.pill, tone: c.tone, initials: (r) => initials(r.name), cap,
    day: (d) => (d ? shortDay(d) : ''),
    get rows() { return (c.rows(this.drawer.record) || []).map(([label, value]) => ({ label, value: value === '' || value == null ? 'None' : value })); },
    fieldOptions(f) { return f.optionsFrom === 'clubs' ? this.clubs : []; },
    async load() {
      this.error = '';
      try {
        if (this.type === 'reciprocal') {
          // One request for the member list and the club picker.
          const r = await api('reciprocal-bootstrap', { query: { q: this.q.trim(), page: this.page, per_page: 20 } });
          const m = r.members || { items: [], pages: 1, total: 0 };
          Object.assign(this, { items: m.items || [], pages: m.pages || 1, total: m.total || 0 });
          this.clubs = (r.clubs || []).map((x) => ({ value: String(x.id), label: x.name }));
        } else {
          const r = await c.load(this.q.trim(), this.page, '', this.by);
          Object.assign(this, { items: r.items, pages: r.pages, total: r.total });
        }
      } catch (e) { this.error = e.message; }
      this.loading = false;
    },
    reload() { this.page = 1; this.load(); },
    go(p) { this.page = p; this.load(); },
    async makePdf() {
      const map = { guests: 'guests', suppliers: 'suppliers', 'accom-guests': 'accommodation', reciprocal: 'reciprocal' };
      try { await pdf(map[this.type] || 'guests', { q: this.q.trim() }); } catch (e) { toast(e.message, 'error'); }
    },
    view(r) { this.openDrawer('view', r); },
    create() { this.openDrawer('create', {}); },
    openDrawer(mode, record) {
      this.drawer = emptyDrawer(mode, record);
      if (mode === 'view') this.loadOne(record);
    },
    async loadOne(record) {
      try {
        const r = await api(`${c.endpoint}/${record.id}`);
        this.drawer.record = r; this.drawer.history = r.history || [];
        if (this.activityKind) {
          try { const a = await api('activity', { query: { type: this.activityKind, id: record.id } }); this.drawer.activity = a.items || []; }
          catch { this.drawer.activity = []; }
        }
      } catch (e) { toast(e.message, 'error'); }
      this.drawer.loading = false;
    },
    reasonLabel(r) {
      const s = String(r || '').trim().toLowerCase().replace(/[_-]+/g, ' ');
      if (s === 'casual' || s === 'casual visit') return 'Casual visit';
      if (s === 'tournament' || s === 'golf tournament' || s === 'golf') return 'Tournament';
      return 'Not stated';
    },
    casualUsageText(u) {
      if (!u) return '';
      return `Casual visits left: ${u.month_remaining} of ${u.month_limit} this month \u00b7 ${u.year_remaining} of ${u.year_limit} this year`;
    },
    when(at) {
      const s = String(at || '');
      return (s.slice(0, 10) ? shortDay(s.slice(0, 10)) : '') + (s.slice(11, 16) ? ', ' + clockText(s.slice(11, 16)) : '');
    },
    async profilePdf() {
      const subject = { guests: 'guest', reciprocal: 'reciprocal' }[this.type];
      if (!subject) { toast('Profile PDF is not available for this record.', 'error'); return; }
      try { await pdf('profile', { subject_type: subject, subject_id: this.drawer.record.id }); }
      catch (e) { toast(e.message, 'error'); }
    },
    close() { this.drawer.open = false; },
    /** Phone book picker for the phone field. */
    async fromContacts() {
      try {
        const [c] = await navigator.contacts.select(['name', 'tel'], { multiple: false });
        if (!c) return;
        const parts = (((c.name || [''])[0]) || '').trim().split(/\s+/);
        if (parts[0] && !this.drawer.form.first_name) this.drawer.form.first_name = parts.shift();
        if (parts.length && !this.drawer.form.last_name) this.drawer.form.last_name = parts.join(' ');
        const tel = (c.tel || [])[0] || '';
        if (tel) this.drawer.form.phone = tel.replace(/\s+/g, ' ').trim();
      } catch { toast('The phone did not share a contact.', 'error'); }
    },
    edit() {
      this.drawer.form = { ...this.drawer.record };
      if (this.type === 'reciprocal' && this.drawer.form.club_id) this.drawer.form.club_id = String(this.drawer.form.club_id);
      this.drawer.mode = 'edit';
    },
    back() { this.drawer.mode = 'view'; },
    // Find an existing record so the same person is not added twice.
    lookupName(r) {
      if (!r) return '';
      return r.name || [r.first_name, r.last_name].filter(Boolean).join(' ') || r.company || '';
    },
    lookupDetail(r) {
      if (!r) return '';
      return [r.phone, r.id_number, r.company, r.club].filter(Boolean).join(' · ');
    },
    async runLookup(q, auto = false) {
      const d = this.drawer;
      const term = String(q || '').trim();
      if (term.length < 2) { d.lookup.results = []; if (auto) d.match = null; return; }
      d.lookup.busy = true;
      try {
        const items = (await c.lookup(term)) || [];
        d.lookup.results = items.slice(0, 6);
        if (auto) {
          const digits = term.replace(/\D/g, '').slice(-9);
          const id = term.replace(/[^A-Za-z0-9]/g, '').toUpperCase();
          d.match = items.find((x) => {
            const p = String(x.phone || '').replace(/\D/g, '').slice(-9);
            const xi = String(x.id_number || '').replace(/[^A-Za-z0-9]/g, '').toUpperCase();
            return (digits.length >= 9 && p === digits) || (id.length >= 4 && xi && xi === id);
          }) || null;
        }
      } catch { d.lookup.results = []; }
      d.lookup.busy = false;
    },
    lookupSearch() { this.runLookup(this.drawer.lookup.q, false); },
    lookupSeed() {
      const d = this.drawer;
      if (d.mode !== 'create') return;
      const q = String(d.form.phone || d.form.id_number || '').trim();
      if (q.replace(/\D/g, '').length < 7 && q.length < 4) return;
      this.runLookup(q, true);
    },
    useExisting(r) {
      if (!r) return;
      const d = this.drawer;
      d.using = r; d.match = null; d.lookup.results = [];
      for (const f of this.fields) {
        const v = r[f.key];
        if (v !== undefined && v !== null) d.form[f.key] = v;
      }
      if (this.type === 'reciprocal' && r.club_id) d.form.club_id = String(r.club_id);
    },
    clearExisting() { this.drawer.using = null; this.drawer.match = null; },
    setHostMode(m) { this.drawer.visit.hostMode = m; this.drawer.errors = {}; },
    async searchHosts() {
      const q = String(this.drawer.visit.host || '').trim();
      if (q.length < 2) { this.drawer.visit.hosts = []; return; }
      try { this.drawer.visit.hosts = (await api('hosts', { query: { q } })).items || []; } catch { this.drawer.visit.hosts = []; }
    },
    pickHost(h) { this.drawer.visit.host = h.name; this.drawer.visit.host_id = h.id; this.drawer.visit.hosts = []; },
    async registerVisit(record) {
      const v = this.drawer.visit;
      if (this.type === 'guests') {
        return api('visits', { method: 'POST', body: { guest_id: record.id, visit_date: v.date || BOOT.today, host_id: v.hostMode === 'member' ? v.host_id : null, courtesy: v.hostMode === 'courtesy' ? String(v.courtesy || '').trim() : '', notes: '' } });
      }
      if (this.type === 'suppliers') {
        return api(`suppliers/${record.id}/visits`, { method: 'POST', body: { visit_date: v.date || BOOT.today, purpose: v.purpose || '' } });
      }
      if (this.type === 'accom-guests') {
        return api('accommodation/stays', { method: 'POST', body: { guest_id: record.id, check_in: v.check_in || BOOT.today, check_out: v.check_out || '', room: v.room || '' } });
      }
      if (this.type === 'reciprocal') {
        return api('club-visits', { method: 'POST', body: { member_id: record.id, visit_date: v.date || BOOT.today, reason: v.reason || 'casual' } });
      }
    },
    async save() {
      const d = this.drawer;
      d.saving = true; d.errors = {};
      if (d.mode === 'create' && this.type === 'guests') {
        if (d.visit.hostMode === 'member' && !d.visit.host_id) {
          d.errors = { host_id: 'Pick the member who hosts this guest.' }; d.saving = false; return;
        }
        if (d.visit.hostMode === 'courtesy' && !String(d.visit.courtesy || '').trim()) {
          d.errors = { courtesy: 'Type who brings this guest.' }; d.saving = false; return;
        }
      }
      try {
        if (d.mode === 'create') {
          if (this.type === 'reciprocal') d.form.club_id = Number(d.form.club_id) || 0;
          let record = d.using;
          if (!record) {
            try { record = await api(c.endpoint, { method: 'POST', body: d.form }); }
            catch (e) {
              const dup = e.data && (e.data.guest || e.data.supplier || e.data.member);
              if (e.code === 'nca_duplicate_phone' && dup) { d.match = dup; d.saving = false; return; }
              throw e;
            }
            d.using = record;
          }
          await this.registerVisit(record);
          toast('Saved with visit');
          this.close(); this.load();
          if (this.visitsLoaded) this.loadVisits();
        } else {
          const r = await api(`${c.endpoint}/${d.record.id}`, { method: 'PATCH', body: d.form });
          this.drawer.record = { ...d.record, ...r }; this.drawer.mode = 'view'; toast('Saved'); this.load();
        }
      } catch (e) { d.errors = e.fields || {}; if (!Object.keys(d.errors).length) toast(e.message, 'error'); }
      d.saving = false;
    },
    startVisit() {
      const d = this.drawer;
      d.visit = emptyVisit();
      d.errors = {};
      d.visitError = '';
      d.mode = 'visit';
    },
    cancelVisit() {
      const d = this.drawer;
      d.errors = {};
      d.visitError = '';
      d.mode = 'view';
    },
    /** Register a visit from the profile, without editing the record details. */
    async submitVisit() {
      const d = this.drawer;
      const v = d.visit;
      d.errors = {};
      d.visitError = '';
      if (this.type === 'guests') {
        if (v.hostMode === 'member' && !v.host_id) {
          d.errors = { host_id: 'Pick the member who hosts this guest.' };
          return;
        }
        if (v.hostMode === 'courtesy' && !String(v.courtesy || '').trim()) {
          d.errors = { courtesy: 'Type who brings this guest.' };
          return;
        }
      }
      d.saving = true;
      try {
        await this.registerVisit(d.record);
        toast(this.type === 'accom-guests' ? 'Stay booked' : 'Visit registered');
        d.mode = 'view';
        d.visit = emptyVisit();
        await this.loadOne(d.record);
        this.load();
        if (this.visitsLoaded) this.loadVisits();
      } catch (e) {
        d.errors = e.fields || {};
        d.visitError = e.message || Object.values(d.errors)[0] || 'The visit could not be saved.';
      }
      d.saving = false;
    },
    async toggle() {
      const d = this.drawer;
      const next = d.record.status === 'active' ? 'suspended' : 'active';
      d.saving = true;
      try { const r = await api(`${c.endpoint}/${d.record.id}`, { method: 'PATCH', body: { status: next } }); this.drawer.record = { ...d.record, ...r }; toast('Updated'); this.load(); }
      catch (e) { toast(e.message, 'error'); }
      d.saving = false;
    },
    async remove() {
      const d = this.drawer;
      d.saving = true;
      try { await api(`${c.endpoint}/${d.record.id}`, { method: 'DELETE' }); toast('Deleted'); this.close(); this.load(); }
      catch (e) { toast(e.message, 'error'); }
      d.saving = false;
    },
  };
}

/* ------------------------------------------------------------------ *
 * Clubs and their members, plus reciprocal visits.
 * ------------------------------------------------------------------ */
export function clubBook() {
  return {
    clubs: [], members: [], visits: [], loading: true, error: '', q: '', page: 1, pages: 1, total: 0,
    visitsPage: 1, visitsPages: 1, visitsTotal: 0, visitsLoading: true, active: null, tab: 'clubs',
    punchState: { open: false, visit: null, id_number: '', error: '', saving: false },
    drawer: { open: false, mode: 'view', record: {}, history: [], loading: false, form: {}, errors: {}, saving: false, confirming: false },
    fields: [
      { key: 'name', label: 'Club name', wide: true, req: true }, { key: 'country', label: 'Country' },
      { key: 'email', label: 'Email', type: 'email' }, { key: 'phone', label: 'Phone', type: 'tel' },
      { key: 'website', label: 'Website' }, { key: 'active', label: 'Reciprocating', check: true },
      { key: 'address', label: 'Address', area: true, wide: true }, { key: 'notes', label: 'Notes', area: true, wide: true },
    ],
    memberFields: [
      { key: 'first_name', label: 'First name', req: true }, { key: 'last_name', label: 'Last name', req: true },
      { key: 'id_number', label: 'Identity number', req: true }, { key: 'member_number', label: 'Home member number' },
      { key: 'phone', label: 'Phone', type: 'tel' }, { key: 'email', label: 'Email', type: 'email' },
    ],
    init() { this.bootstrap(); },
    /** One request for the club list and the first page of visits. */
    async bootstrap() {
      this.loading = true; this.visitsLoading = true; this.error = '';
      try {
        const r = await api('clubs-bootstrap', { query: { q: this.q.trim(), page: this.page, per_page: 20, visits_page: this.visitsPage, visits_per_page: 10 } });
        const c = r.clubs || {};
        Object.assign(this, { clubs: c.items || [], pages: c.pages || 1, total: c.total || 0 });
        const v = r.visits || {};
        this.visits = v.items || []; this.visitsPages = v.pages || 1; this.visitsTotal = v.total || 0;
      } catch (e) { this.error = e.message; }
      this.loading = false; this.visitsLoading = false;
    },
    get countText() { return this.total === 1 ? '1 club' : `${this.total} clubs`; },
    initials: (r) => initials(r.name),
    statusLabel: (s) => cap(s),
    async loadClubs() {
      this.loading = true; this.error = '';
      try { const r = await api('clubs', { query: { q: this.q.trim(), page: this.page, per_page: 20 } }); Object.assign(this, { clubs: r.items, pages: r.pages, total: r.total }); }
      catch (e) { this.error = e.message; }
      this.loading = false;
    },
    reload() { this.page = 1; this.loadClubs(); },
    go(p) { this.page = p; this.loadClubs(); },
    async openClub(c) {
      this.active = c; this.tab = 'members';
      this.drawer = { open: true, mode: 'view', record: c, history: [], activity: [], loading: true, form: {}, errors: {}, saving: false, confirming: false };
      await this.loadMembers();
      this.loadActivity();
      this.drawer.loading = false;
    },
    /** Everything done for this club and its members, newest first. */
    async loadActivity() {
      const id = this.drawer.record && this.drawer.record.id;
      if (!id) return;
      try { const r = await api('activity', { query: { type: 'club', id } }); this.drawer.activity = r.items || []; }
      catch { this.drawer.activity = []; }
    },
    when(at) {
      const s = String(at || '');
      return (s.slice(0, 10) ? shortDay(s.slice(0, 10)) : '') + (s.slice(11, 16) ? ', ' + clockText(s.slice(11, 16)) : '');
    },
    async loadMembers() {
      try { this.members = (await api('club-members', { query: { club_id: this.active.id, per_page: 100 } })).items; }
      catch (e) { toast(e.message, 'error'); }
    },
    close() { this.drawer.open = false; this.active = null; },
    createClub() { this.drawer = { open: true, mode: 'create', record: {}, history: [], loading: false, form: { active: true }, errors: {}, saving: false, confirming: false }; },
    editClub() { this.drawer.form = { ...this.drawer.record }; this.drawer.mode = 'edit'; },
    saveClub() { return this.save(this.drawer.mode === 'create' ? 'clubs' : `clubs/${this.drawer.record.id}`, this.drawer.mode === 'create' ? 'POST' : 'PATCH'); },
    newMember() { this.drawer = { open: true, mode: 'member-new', record: {}, history: [], loading: false, form: { club_id: this.active.id }, errors: {}, saving: false, confirming: false }; },
    editMember(m) { this.drawer = { open: true, mode: 'member-edit', record: m, history: [], loading: false, form: { ...m, club_id: this.active.id }, errors: {}, saving: false, confirming: false }; },
    saveMember() { return this.save(this.drawer.mode === 'member-new' ? 'club-members' : `club-members/${this.drawer.record.id}`, this.drawer.mode === 'member-new' ? 'POST' : 'PATCH'); },
    async save(url, method) {
      const d = this.drawer;
      d.saving = true; d.errors = {};
      try {
        const r = await api(url, { method, body: d.form });
        toast(method === 'POST' ? 'Added' : 'Saved');
        if (url === 'clubs' || url.startsWith('clubs/')) { d.record = { ...d.record, ...r }; d.mode = 'view'; this.loadClubs(); }
        else { d.open = false; if (this.active) this.loadMembers(); }
      } catch (e) { d.errors = e.fields || {}; if (!Object.keys(d.errors).length) toast(e.message, 'error'); }
      d.saving = false;
    },
    async removeClub() {
      try { await api(`clubs/${this.drawer.record.id}`, { method: 'DELETE' }); toast('Deleted'); this.close(); this.loadClubs(); }
      catch (e) { toast(e.message, 'error'); }
    },
    async removeMember(m) {
      try { await api(`club-members/${m.id}`, { method: 'DELETE' }); toast('Deleted'); this.loadMembers(); }
      catch (e) { toast(e.message, 'error'); }
    },
    async loadVisits(showTab = false) {
      if (showTab) { this.tab = 'visits'; this.visitsPage = 1; }
      this.visitsLoading = true;
      try {
        const r = await api('club-visits', { query: { page: this.visitsPage, per_page: 10 } });
        this.visits = r.items || [];
        this.visitsPages = r.pages || 1;
        this.visitsTotal = r.total || 0;
      } catch (e) { toast(e.message, 'error'); }
      this.visitsLoading = false;
    },
    goVisits(p) { this.visitsPage = p; this.loadVisits(); },
    async visit(m) {
      try {
        await api('club-visits', { method: 'POST', body: { member_id: m.id, visit_date: BOOT.today, reason: 'casual' } });
        toast('Visit booked');
      } catch (e) { toast(e.status === 409 ? 'Already booked for today' : e.message, e.status === 409 ? 'ok' : 'error'); }
      this.loadVisits(true);
    },
    async punch(v) {
      if (!(v.in && !v.out)) {
        this.punchState = { open: true, visit: v, id_number: '', error: '', saving: false };
        return;
      }
      try { await api(`club-visits/${v.id}/signout`, { method: 'POST' }); this.loadVisits(); }
      catch (e) { toast(e.message, 'error'); }
    },
    closePunch() { this.punchState.open = false; },
    async confirmPunch() {
      const p = this.punchState;
      p.saving = true; p.error = '';
      try {
        await api(`club-visits/${p.visit.id}/signin`, { method: 'POST', body: { id_number: p.id_number } });
        p.open = false; this.loadVisits();
      } catch (e) { p.error = e.message; }
      p.saving = false;
    },
    time(iso) { return iso ? stampText(iso).replace(/^\d+ \w+,?\s*/, '') : ''; },
  };
}

/* ------------------------------------------------------------------ *
 * Accommodation page: Stays and Guest register tabs, remembered in the browser.
 * ------------------------------------------------------------------ */
export function accommodationPage() {
  return {
    tab: 'guests',
    init() {
      try {
        if (localStorage.getItem('nca_accommodation_tab') === 'stays') this.tab = 'stays';
      } catch { /* storage not available */ }
    },
    setTab(t) {
      this.tab = t;
      try { localStorage.setItem('nca_accommodation_tab', t); } catch { /* storage not available */ }
    },
  };
}

/* ------------------------------------------------------------------ *
 * Stays: rooms, check in and out, short trips out.
 * ------------------------------------------------------------------ */
export function stayBook() {
  return {
    stays: [], guests: [], loading: true, error: '', q: '',
    punchDialog: { open: false, action: '', id_number: '', error: '', saving: false },
    drawer: { open: false, mode: 'view', record: {}, loading: false, form: {}, errors: {}, saving: false },
    fields: [
      { key: 'check_in', label: 'Check in', type: 'date', req: true }, { key: 'check_out', label: 'Check out', type: 'date' },
      { key: 'room', label: 'Room' }, { key: 'notes', label: 'Notes', area: true, wide: true },
    ],
    init() { this.load(); },
    async load() {
      this.error = '';
      try { this.stays = (await api('accommodation/stays', { query: { q: this.q.trim(), per_page: 50 } })).items; }
      catch (e) { this.error = e.message; }
      this.loading = false;
    },
    reload() { this.load(); },
    get filtered() { return this.stays; },
    day: (d) => (d ? shortDay(d) : ''),
    initials: (r) => initials(r.guest),
    async openNew() {
      this.drawer = { open: true, mode: 'create', record: {}, loading: false, form: { check_in: BOOT.today }, errors: {}, saving: false };
      try { this.guests = (await api('accommodation/guests', { query: { per_page: 100 } })).items; } catch { this.guests = []; }
    },
    openStay(s) { this.drawer = { open: true, mode: 'view', record: s, loading: false, form: { ...s }, errors: {}, saving: false }; },
    close() { this.drawer.open = false; },
    async save() {
      const d = this.drawer; d.saving = true; d.errors = {};
      try {
        const r = await api('accommodation/stays', { method: 'POST', body: d.form });
        d.record = r; d.mode = 'view'; toast('Stay saved'); this.load();
      } catch (e) { d.errors = e.fields || {}; if (!Object.keys(d.errors).length) toast(e.message, 'error'); }
      d.saving = false;
    },
    punch(action) {
      if (action === 'in' || action === 'back') {
        this.punchDialog = { open: true, action, id_number: '', error: '', saving: false };
        return;
      }
      this.doPunch(action);
    },
    closePunch() { this.punchDialog.open = false; },
    async doPunch(action, id_number = '') {
      try {
        const r = await api(`accommodation/stays/${this.drawer.record.id}/punch`, { method: 'POST', body: { action, id_number } });
        this.drawer.record = r; this.punchDialog.open = false; this.load();
        return null;
      } catch (e) { return e; }
    },
    async confirmPunch() {
      const p = this.punchDialog;
      p.saving = true; p.error = '';
      const e = await this.doPunch(p.action, p.id_number);
      if (e) p.error = e.message;
      p.saving = false;
    },
    time(iso) { return iso ? stampText(iso).replace(/^\d+ \w+,?\s*/, '') : ''; },
  };
}

/* ------------------------------------------------------------------ *
 * Reports: totals, a simple bar picture, top lists, CSV downloads.
 * ------------------------------------------------------------------ */
export function reportsPage() {
  return {
    from: '', to: '', loading: true, error: '', data: { daily: [], top_guests: [], top_hosts: [] },
    init() {
      const d = new Date(BOOT.today + 'T12:00:00Z');
      this.to = BOOT.today;
      d.setUTCDate(1);
      this.from = d.toISOString().slice(0, 10);
      this.load();
    },
    async load() {
      this.loading = true; this.error = '';
      try { this.data = await api('reports/visitors', { query: { from: this.from, to: this.to } }); }
      catch (e) { this.error = e.message; }
      this.loading = false;
    },
    get cards() {
      const d = this.data;
      return [
        { label: 'Guest visits', value: d.guests, tone: 'bg-brand-50 text-brand-700', icon: 'users' },
        { label: 'Supplier visits', value: d.suppliers, tone: 'bg-amber-50 text-amber-700', icon: 'truck' },
        { label: 'Reciprocal visits', value: d.reciprocal, tone: 'bg-violet-50 text-violet-700', icon: 'handshake' },
        { label: 'Accommodation stays', value: d.stays, tone: 'bg-fairway-50 text-fairway-700', icon: 'bed' },
      ];
    },
    get golfCards() {
      const g = this.data.golf || { flights: 0, players: 0, reciprocal: 0 };
      return [
        { label: 'Flights booked', value: g.flights, tone: 'bg-brand-50 text-brand-700', icon: 'flag' },
        { label: 'Players on the sheet', value: g.players, tone: 'bg-fairway-50 text-fairway-700', icon: 'users' },
        { label: 'Reciprocal players', value: g.reciprocal, tone: 'bg-violet-50 text-violet-700', icon: 'ticket' },
        { label: 'Unique guests', value: this.data.unique, tone: 'bg-amber-50 text-amber-700', icon: 'user-round' },
      ];
    },
    async downloadPdf(type) {
      try { await pdf(type || 'visitors', { from: this.from, to: this.to }); } catch (e) { toast(e.message, 'error'); }
    },
    get peak() {
      let max = 1;
      for (const d of this.data.daily) {
        const t = d.guests + d.suppliers + d.reciprocal + d.stays;
        if (t > max) max = t;
      }
      return max;
    },
    bar(d) { return Math.max(2, Math.round(((d.guests + d.suppliers + d.reciprocal + d.stays) / this.peak) * 100)) + '%'; },
    dayLabel(d) { return shortDay(d); },
    async download(type) {
      try {
        const q = new URLSearchParams({ type, from: this.from, to: this.to });
        const res = await fetch(`${BOOT.rest}reports/visitors/export?${q}`, { credentials: 'same-origin', headers: { 'X-WP-Nonce': BOOT.nonce } });
        if (!res.ok) throw new Error('The file could not be made. Try again.');
        const blob = await res.blob();
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url; a.download = `nyeri-club-${type}-${this.from}-${this.to}.csv`;
        document.body.appendChild(a); a.click(); a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
      } catch (e) { toast(e.message, 'error'); }
    },
  };
}
