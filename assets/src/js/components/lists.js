import { api, toast, BOOT, pdf } from '../lib/api.js';
import { initials, shortDay, clockText } from '../lib/format.js';

const F = (key, label, type = 'text', o = {}) => ({ key, label, type, ...o });
const REQ = (f) => ({ ...f, req: true });
const NAME = [REQ(F('first_name', 'First name', 'text', { auto: 'off' })), REQ(F('last_name', 'Last name'))];
const CFG = {
  members: {
    label: 'members', one: 'member', off: 'suspended', invite: true,
    fields: [...NAME, REQ(F('member_no', 'Member number')), F('phone', 'Phone', 'tel', { mode: 'tel', ph: '0712 345 678' }), REQ(F('email', 'Email', 'email', { wide: true, mode: 'email' }))],
    sub: (m) => `#${m.member_no} · ${m.email}`,
    rows: (m) => [['Member number', m.member_no], ['Email', m.email], ['Phone', m.phone || 'None'], ['Chairman', m.chairman ? 'Yes' : 'No'], ['SMS reminders', m.optout_sms ? 'Opted out' : 'On'], ['Email reminders', m.optout_email ? 'Opted out' : 'On'], ['Joined', shortDay(m.created)]],
  },
  reciprocal: {
    label: 'visitors', one: 'visitor', off: 'archived', invite: false,
    fields: [REQ(F('name', 'Full name', 'text', { wide: true })), F('home_club', 'Home club'), F('home_member_no', 'Home member number'), F('phone', 'Phone', 'tel', { mode: 'tel' }), F('email', 'Email', 'email', { mode: 'email' }), F('valid_from', 'Valid from', 'date', { hint: 'dd/mm/yyyy', date: true }), F('valid_to', 'Valid until', 'date', { hint: 'dd/mm/yyyy', date: true })],
    sub: (m) => [m.home_club, m.home_member_no].filter(Boolean).join(' · '),
    rows: (m) => [['Home club', m.home_club], ['Home number', m.home_member_no || 'None'], ['Phone', m.phone || 'None'], ['Email', m.email || 'None'], ['Valid', m.valid_from || m.valid_to ? `${m.valid_from || 'Any'} to ${m.valid_to || 'Any'}` : 'Always']],
  },
  staff: {
    label: 'staff', one: 'staff member', off: 'suspended', invite: true,
    fields: [...NAME, REQ(F('title', 'Title', 'text', { wide: true, list: 'nca-titles', ph: 'Club admin, General manager' })), F('phone', 'Phone', 'tel', { mode: 'tel' }), REQ(F('email', 'Email', 'email', { mode: 'email' }))],
    sub: (m) => `${m.title} · ${m.email}`,
    rows: (m) => [['Title', m.title], ['Email', m.email], ['Phone', m.phone || 'None'], ['SMS reminders', m.optout_sms ? 'Opted out' : 'On'], ['Email reminders', m.optout_email ? 'Opted out' : 'On']],
  },
};
const ACTIVE = 'bg-fairway-50 text-fairway-700', OFF = 'bg-slate-100 text-slate-500', ADMIN = 'bg-violet-50 text-violet-700';
const shared = {
  initials: (m) => initials(m.name || ''),
  clock: (t) => clockText(t),
  shortDay,
  pillText(m) { return m.chairman ? 'Chairman' : m.role === 'administrator' ? 'Administrator' : m.status === 'active' ? 'Active' : m.status === 'archived' ? 'Archived' : 'Suspended'; },
  pillClass(m) { return m.chairman || m.role === 'administrator' ? ADMIN : m.status === 'active' ? ACTIVE : OFF; },
};

export function dataList(type) {
  const c = CFG[type];
  return {
    ...shared, type, q: '', by: '', status: 'all', page: 1, pages: 1, total: 0, items: [], loading: true, stale: false, error: '',
    init() {
      this.load();
      window.addEventListener('nca-person-saved', () => this.load());
      // The dialog component starts after this one, so open it on the next tick.
      if (new URLSearchParams(location.search).get('new')) setTimeout(() => this.create(), 0);
    },
    async load() {
      this.stale = true; this.error = '';
      try {
        const r = await api(type, { query: { q: this.q.trim(), by: this.by, status: this.status === 'all' ? '' : this.status, page: this.page, per_page: 20 } });
        Object.assign(this, { items: r.items, pages: r.pages, total: r.total });
      } catch (e) { this.error = e.message; }
      this.loading = false; this.stale = false;
    },
    reload() { this.page = 1; this.load(); },
    go(p) { this.page = p; this.load(); window.scrollTo({ top: 0, behavior: 'smooth' }); },
    get countText() { return this.total === 1 ? `1 ${c.one}` : `${this.total} ${c.label}`; },
    sub: (m) => c.sub(m),
    view(m) { window.dispatchEvent(new CustomEvent('nca-person', { detail: { type, mode: 'view', id: m.id } })); },
    create() { window.dispatchEvent(new CustomEvent('nca-person', { detail: { type, mode: 'create' } })); },
    openImport() { window.dispatchEvent(new CustomEvent('nca-import')); },
    async makePdf() {
      try { await pdf(type, { q: this.q.trim() }); } catch (e) { toast(e.message, 'error'); }
    },
  };
}

export function personModal(type) {
  const c = CFG[type];
  return {
    ...shared, type, isAdmin: !!(BOOT.user && BOOT.user.admin), canDelete: !!(BOOT.user && BOOT.user.admin) && type !== 'staff', canSwitchRole: type === 'staff', confirming: false, open: false, mode: 'view', loading: false, saving: false, record: {}, history: [], activity: [], activityBusy: false, form: {}, errors: {}, formError: '',
    fields: c.fields, canInvite: c.invite, hasOptouts: type !== 'reciprocal', hasAvatar: type !== 'reciprocal',
    get title() { return this.mode === 'create' ? 'Add ' + { members: 'member', reciprocal: 'visitor', staff: 'staff member' }[type] : this.mode === 'edit' ? 'Edit details' : 'Details'; },
    get rows() { return (c.rows(this.record) || []).map(([label, value]) => ({ label, value })); },
    async show(e) {
      const d = e.detail; if (d.type !== type) return;
      this.open = true; this.errors = {}; this.formError = ''; this.confirming = false;
      if (d.mode === 'create') { this.mode = 'create'; this.form = { send_invite: true, ...(type === 'staff' ? { staff_role: 'reception' } : {}) }; return; }
      this.mode = 'view'; this.loading = true;
      try { this.record = await api(`${type}/${d.id}`); this.history = this.record.history || []; } catch (er) { toast(er.message, 'error'); this.open = false; }
      this.loading = false;
      this.loadActivity();
    },
    close() { this.open = false; },
    async loadActivity() {
      if (!this.record || !this.record.id) return;
      this.activityBusy = true;
      try { const kind = type === 'members' ? 'member' : type; const r = await api('activity', { query: { type: kind, id: this.record.id } }); this.activity = r.items || []; }
      catch { this.activity = []; }
      this.activityBusy = false;
    },
    when(at) {
      const s = String(at || '');
      const day = s.slice(0, 10), hm = s.slice(11, 16);
      return (day ? shortDay(day) : '') + (hm ? ', ' + clockText(hm) : '');
    },
    async profilePdf() {
      try { await pdf('profile', { subject_type: type === 'members' ? 'member' : type, subject_id: this.record.id }); }
      catch (e) { toast(e.message, 'error'); }
    },
    edit() { this.form = { ...this.record, chairman: !!this.record.chairman }; this.mode = 'edit'; },
    cancelForm() { this.mode === 'create' ? this.close() : (this.mode = 'view'); },
    async pickAvatar(e) {
      const f = e.target.files[0]; if (!f) return;
      const fd = new FormData(); fd.append('file', f);
      try { const r = await api(`people/${this.record.id}/avatar`, { method: 'POST', body: fd }); this.record = { ...this.record, avatar: r.avatar }; toast('Picture updated'); window.dispatchEvent(new CustomEvent('nca-person-saved')); } catch (er) { toast(er.message, 'error'); }
      e.target.value = '';
    },
    async dropAvatar() {
      try { await api(`people/${this.record.id}/avatar`, { method: 'DELETE' }); this.record = { ...this.record, avatar: '' }; toast('Picture removed'); window.dispatchEvent(new CustomEvent('nca-person-saved')); } catch (er) { toast(er.message, 'error'); }
    },
    async save() {
      this.saving = true; this.errors = {}; this.formError = '';
      // A typed date the browser cannot read leaves the field empty. Say so instead of losing it silently.
      const bad = this.fields.filter((f) => f.date && document.getElementById('pf-' + f.key)?.validity.badInput);
      if (bad.length) { bad.forEach((f) => { this.errors[f.key] = 'Enter the date as day/month/year, for example 12/06/2026.'; }); this.saving = false; return; }
      try {
        const r = this.mode === 'create' ? await api(type, { method: 'POST', body: this.form }) : await api(`${type}/${this.record.id}`, { method: 'PATCH', body: this.form });
        toast(this.mode === 'create' ? 'Added' : 'Saved'); window.dispatchEvent(new CustomEvent('nca-person-saved'));
        if (this.mode === 'create') this.close(); else { this.record = { ...this.record, ...r }; this.mode = 'view'; }
      } catch (e) { this.errors = e.fields || {}; if (!Object.keys(this.errors).length) this.formError = e.message; }
      this.saving = false;
    },
    async toggleStatus() {
      this.saving = true;
      try { const r = await api(`${type}/${this.record.id}`, { method: 'PATCH', body: { status: this.record.status === 'active' ? c.off : 'active' } }); this.record = { ...this.record, ...r }; toast('Updated'); window.dispatchEvent(new CustomEvent('nca-person-saved')); }
      catch (e) { toast(e.message, 'error'); }
      this.saving = false;
    },
    async remove() {
      this.saving = true;
      try { await api(`${type}/${this.record.id}`, { method: 'DELETE' }); toast('Deleted'); window.dispatchEvent(new CustomEvent('nca-person-saved')); this.close(); }
      catch (e) { toast(e.message, 'error'); }
      this.saving = false;
    },
    async invite() {
      this.saving = true;
      try { await api(`${type}/${this.record.id}/invite`, { method: 'POST' }); toast('Invite sent'); } catch (e) { toast(e.message, 'error'); }
      this.saving = false;
    },
  };
}

/** Small CSV reader: quoted fields, commas, new lines. */
function csv(text) {
  const rows = []; let row = [], cell = '', q = false;
  for (let i = 0; i < text.length; i++) {
    const c = text[i];
    if (q) { if (c === '"' && text[i + 1] === '"') { cell += '"'; i++; } else if (c === '"') q = false; else cell += c; }
    else if (c === '"') q = true;
    else if (c === ',') { row.push(cell); cell = ''; }
    else if (c === '\n' || c === '\r') { if (c === '\r' && text[i + 1] === '\n') i++; row.push(cell); cell = ''; if (row.some((x) => x.trim())) rows.push(row); row = []; }
    else cell += c;
  }
  row.push(cell); if (row.some((x) => x.trim())) rows.push(row);
  return rows;
}
const COLS = ['first_name', 'last_name', 'member_no', 'email', 'phone'];

export function importModal() {
  return {
    open: false, rows: [], fileName: '', invite: false, busy: false, done: null, error: '', skipped: [],
    show() { Object.assign(this, { open: true, rows: [], fileName: '', done: null, error: '', skipped: [] }); },
    close() { this.open = false; },
    async loadActivity() {
      if (!this.record || !this.record.id) return;
      this.activityBusy = true;
      try { const kind = type === 'members' ? 'member' : type; const r = await api('activity', { query: { type: kind, id: this.record.id } }); this.activity = r.items || []; }
      catch { this.activity = []; }
      this.activityBusy = false;
    },
    when(at) {
      const s = String(at || '');
      const day = s.slice(0, 10), hm = s.slice(11, 16);
      return (day ? shortDay(day) : '') + (hm ? ', ' + clockText(hm) : '');
    },
    async profilePdf() {
      try { await pdf('profile', { subject_type: type === 'members' ? 'member' : type, subject_id: this.record.id }); }
      catch (e) { toast(e.message, 'error'); }
    },
    async pick(e) {
      const f = e.target.files[0]; if (!f) return;
      this.error = ''; this.done = null; this.fileName = f.name;
      const data = csv((await f.text()).replace(/^\uFEFF/, ''));
      const head = (data.shift() || []).map((h) => h.trim().toLowerCase().replace(/\s+/g, '_'));
      const miss = COLS.filter((c) => c !== 'phone' && !head.includes(c));
      if (miss.length) { this.rows = []; this.error = 'Missing columns: ' + miss.join(', ') + '. Download the sample file to see the format.'; return; }
      this.rows = data.map((r) => Object.fromEntries(COLS.map((c) => [c, (r[head.indexOf(c)] || '').trim()])));
      if (this.rows.length > 500) { this.error = 'Import up to 500 members at a time.'; this.rows = []; }
    },
    get count() { return this.rows.length; },
    get preview() { return this.rows.slice(0, 5); },
    async run() {
      this.busy = true; this.error = ''; this.skipped = []; let added = 0;
      try {
        for (let i = 0; i < this.rows.length; i += 50) {
          const r = await api('members/import', { method: 'POST', body: { rows: this.rows.slice(i, i + 50), send_invite: this.invite } });
          r.results.forEach((x) => { if (x.ok) added++; else this.skipped.push(`Row ${i + x.row + 2}: ${x.error}`); });
        }
        this.done = { added, skipped: this.skipped.length };
        window.dispatchEvent(new CustomEvent('nca-person-saved'));
      } catch (e) { this.error = e.message; }
      this.busy = false;
    },
  };
}
