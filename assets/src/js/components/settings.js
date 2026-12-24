import { api, toast, BOOT } from '../lib/api.js';
import { shortDay, longDay, clockText, WEEKDAYS } from '../lib/format.js';

const T = (key, label, type = 'number', help = '', suffix = '', o = {}) => ({ key, label, type, help, suffix, ...o });
const TABS = [
  { id: 'modules', label: 'Modules', intro: 'Turn a part of the app on or off. Hidden parts leave the menus, pages and links. Old records stay safe and appear again when you turn the part back on.', fields: [T('golf', 'Tee sheet and bookings', 'toggle', 'Tee times, the tee sheet, bookings, reserved slots and blocked times.'), T('guests', 'Guests and guest visits', 'toggle', 'Guest records, guest visits, the guest desk and a member\'s own guests.'), T('suppliers', 'Suppliers', 'toggle', 'Supplier records and supplier visits.'), T('accommodation', 'Accommodation', 'toggle', 'Rooms, stays and overnight guests.'), T('reciprocal', 'Reciprocal Members', 'toggle', 'Reciprocal clubs, their members and club visits.'), T('reports', 'Visitor reports', 'toggle', 'Visitor totals, daily charts and CSV exports.')] },
  { id: 'schedule', label: 'Slot times', intro: 'Opening hours and the gap between tee times.', fields: [T('open_time', 'First tee time', 'time'), T('close_time', 'Last tee time', 'time'), T('interval', 'Interval', 'number', 'Gap between tee times. Change it for single days under Special days.', 'minutes', { min: 1, max: 60 })] },
  { id: 'back9', label: 'Back 9', intro: 'Book the back 9 automatically after the front 9.', fields: [T('enabled', 'Book the back 9 automatically', 'toggle', 'Off by default. A booking at 7:00 also reserves 9:00 for the same players. Back 9 spots come out of the same pool as normal slots.'), T('offset_minutes', 'Back 9 starts after', 'number', 'The time rounds up to the next slot.', 'minutes', { min: 30, max: 360 })] },
  { id: 'rules', label: 'Booking rules', intro: 'What members can do on their own.', fields: [T('advance_days', 'Members book up to', 'number', '', 'days ahead', { min: 1, max: 90 }), T('max_active_bookings', 'Upcoming bookings per member', 'number', '', '', { min: 1, max: 20 }), T('cancel_cutoff_hours', 'Cancel or move until', 'number', 'Hours before tee off. Staff are never limited.', 'hours', { min: 0, max: 72 }), T('same_day_cutoff_min', 'Stop member bookings', 'number', 'Minutes before tee off.', 'minutes', { min: 0, max: 240 }), T('allow_join', 'Let members join partly booked flights', 'toggle'), T('one_per_day', 'One slot per person per day', 'toggle', 'When on, a person cannot hold a second slot on the same day. Back 9 times booked with a front 9 do not count. Staff can override for a walk-in.'), T('walkin_grace_min', 'Walk-in booking window', 'number', 'Staff can book a slot that started up to this long ago, for a member who shows up. Members cannot.', 'minutes', { min: 0, max: 180 })] },
  { id: 'visitors', label: 'Visitors', intro: 'Limits and checks for guests, suppliers, stays and reciprocal casual visits.', fields: [T('max_visits_month', 'Guest visits per month', 'number', 'How often one guest may visit in a month.', 'visits', { min: 1, max: 60 }), T('max_visits_year', 'Guest visits per year', 'number', '', 'visits', { min: 1, max: 400 }), T('max_recip_casual_visits_month', 'Reciprocal casual visits per month', 'number', 'Signed-in casual visits only. Tournament visits do not count.', 'visits', { min: 1, max: 60 }), T('max_recip_casual_visits_year', 'Reciprocal casual visits per year', 'number', 'Tournament visits do not count.', 'visits', { min: 1, max: 400 }), T('max_host_guests_day', 'Guests per host per day', 'number', 'A member may host this many guests on one day.', 'guests', { min: 1, max: 20 }), T('require_id', 'Require an identity number at sign in', 'toggle', 'The desk must type the number that matches the guest record.'), T('auto_signout_hour', 'Sign everyone out after', 'number', '0 leaves the list as it is.', 'hours', { min: 0, max: 12 }), T('stay_auto_checkout_days', 'Check accommodation guests out after', 'number', 'A guest who is still checked in is checked out automatically after this many days.', 'days', { min: 1, max: 365 }), T('warn_last_visit', 'Warn when a guest is near the limit', 'toggle')] },
  { id: 'notifications', label: 'Messages', intro: 'Email and SMS. Members who opt out receive nothing on that channel.', fields: [T('email_enabled', 'Send email', 'toggle'), T('sms_enabled', 'Send SMS', 'toggle', 'SMS stays off until SMS Leopard keys are saved under SMS Leopard.'), T('email_reminder_enabled', 'Email reminder', 'toggle'), T('email_reminder_hours', 'Email reminder sends', 'number', '', 'hours before', { min: 1, max: 168 }), T('sms_reminder_enabled', 'SMS reminder', 'toggle'), T('sms_reminder_hours', 'SMS reminder sends', 'number', '', 'hours before', { min: 1, max: 72 }), T('back9_reminder_enabled', 'Back 9 SMS reminder', 'toggle', 'Off by default.'), T('back9_reminder_minutes', 'Back 9 reminder sends', 'number', '', 'minutes before', { min: 10, max: 180 }), T('quiet_start', 'Quiet hours start', 'time', 'Reminders in quiet hours go out at this time the evening before.'), T('quiet_end', 'Quiet hours end', 'time'), T('email_from_name', 'Email sender name', 'text'), T('sms_confirmed', 'SMS: booking confirmed', 'textarea'), T('sms_reminder', 'SMS: reminder', 'textarea'), T('sms_moved', 'SMS: booking moved', 'textarea'), T('sms_cancelled', 'SMS: booking cancelled', 'textarea'), T('sms_back9', 'SMS: back 9 reminder', 'textarea'), T('email_intro_confirmed', 'Email intro: confirmed', 'text'), T('email_intro_moved', 'Email intro: moved', 'text'), T('email_intro_cancelled', 'Email intro: cancelled', 'text'), T('email_intro_reminder', 'Email intro: reminder', 'text')] },
  { id: 'sms', label: 'SMS Leopard', intro: 'Connect your SMS Leopard account. Keys are stored encrypted and never shown again.', fields: [T('api_key', 'API key', 'secret'), T('api_secret', 'API secret', 'secret'), T('sender_name', 'Sender name', 'text', 'Use a sender name approved in your SMS Leopard dashboard. Leave empty to use SMS_Leopard, their test sender. An unapproved name is accepted by the provider but never delivered.'), T('low_balance', 'Warn me below this balance', 'number', 'Shown on this page in red when the SMS balance falls below the number. 0 turns the warning off.', 'credits', { min: 0, max: 1000000 })] },
  { id: 'turnstile', label: 'Bot protection', intro: 'Cloudflare Turnstile adds a quick check to sign in. It only runs when it is switched on and both keys are saved.', fields: [T('enabled', 'Use Cloudflare Turnstile on sign in', 'toggle'), T('site_key', 'Site key', 'text', 'Public key from the Cloudflare dashboard, under Turnstile.'), T('secret_key', 'Secret key', 'secret')] },
  { id: 'security', label: 'Sign in and security', intro: 'How people sign in and how long each role stays signed in. Members default to 180 days (about 6 months). This applies when Keep me signed in is ticked.', fields: [T('password_login_enabled', 'Allow password sign in', 'toggle'), T('passwordless_enabled', 'Allow sign in links and codes', 'toggle'), T('session_days_member', 'Member stays signed in', 'number', '180 days is about 6 months.', 'days', { min: 1, max: 3650 }), T('session_days_chairman', 'Chairman stays signed in', 'number', '', 'days', { min: 1, max: 3650 }), T('session_days_reception', 'Reception stays signed in', 'number', '', 'days', { min: 1, max: 3650 }), T('session_days_gate', 'Gate stays signed in', 'number', '', 'days', { min: 1, max: 3650 }), T('session_days_golf_admin', 'Golf admin stays signed in', 'number', '', 'days', { min: 1, max: 3650 }), T('session_days_club_admin', 'Club admin stays signed in', 'number', '', 'days', { min: 1, max: 3650 }), T('session_days_general_manager', 'General manager stays signed in', 'number', '', 'days', { min: 1, max: 3650 }), T('session_days_administrator', 'Administrator stays signed in', 'number', '', 'days', { min: 1, max: 3650 }), T('lockout_attempts', 'Lock after wrong passwords', 'number', '', 'attempts', { min: 3, max: 20 }), T('lockout_minutes', 'Lock for', 'number', '', 'minutes', { min: 1, max: 240 }), T('magic_minutes', 'Sign in link lasts', 'number', '', 'minutes', { min: 5, max: 60 })] },
  { id: 'reserved', label: 'Days and reserved', intro: '', fields: [] },
  { id: 'retention', label: 'Data retention', intro: 'How long logs stay. Zero keeps everything.', fields: [T('audit_days', 'Keep audit logs', 'number', '0 keeps everything.', 'days', { min: 0, max: 3650 }), T('sms_days', 'Keep message logs', 'number', '0 keeps everything.', 'days', { min: 0, max: 3650 })] },
  { id: 'display', label: 'Club details', intro: 'The club name, phone, email and address. They are used on the sign in page, the footer and the top of every PDF.', fields: [T('club_name', 'Club name', 'text'), T('club_phone', 'Club phone', 'text', 'Main number, shown on the sign in page and the footer.'), T('club_email', 'Club email', 'text', 'Office mailbox for members.'), T('club_website', 'Website', 'text', 'Full address, like https://nyericlub.co.ke', '', { type: 'url' }), T('club_address', 'Postal address', 'text', 'One or two lines.'), T('support_phone', 'Help number on sign in', 'text', 'Leave empty to use the club phone.')] },
];
const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
const pad = (n) => String(n).padStart(2, '0');
const blankRule = () => ({ scope: 'weekday', weekday: 0, date_from: '', date_to: '', is_closed: false, interval_minutes: '', open_time: '', close_time: '', label: '' });
const blankRes = () => ({ scope: 'weekday', weekday: 6, date_from: '', date_to: '', start_time: '07:00', end_time: '09:00', label: '', access: 'staff', allowed: [] });
const strip = (o) => Object.fromEntries(Object.entries(o).filter(([, v]) => v !== '' && v != null));
const errText = (e) => (Object.values(e.fields || {})[0] || e.message);

export default function settingsPage() {
  return {
    tabs: TABS, tab: TABS.find((t) => t.id === location.hash.slice(1)) ? location.hash.slice(1) : 'schedule', weekdays: WEEKDAYS,
    all: {}, values: {}, errors: {}, loading: true, saving: false, error: '', formError: '', smsConfigured: false, testPhone: '', testError: '',
    sms: {}, ts: {}, balance: null, balanceError: '', logo: '',
    cal: { y: Number(BOOT.today.slice(0, 4)), m: Number(BOOT.today.slice(5, 7)) - 1 }, sel: '', until: '', calMode: 'day', cStart: '07:00', cEnd: '09:00', cLabel: '', calError: '', calNote: '',
    rules: [], rule: blankRule(), ruleError: '', reserved: [], res: blankRes(), resError: '', mq: '', mresults: [], blocks: [], blk: { date: '', start_time: '', end_time: '', reason: '' }, blkError: '',
    shortDay, hhmm: clockText,
    who: (r) => (r.access === 'members' ? 'Members: ' + r.allowed.map((a) => a.name).join(', ') : 'Staff only'),
    get current() { return TABS.find((t) => t.id === this.tab); },
    get fields() { return this.current.fields.map((f) => (f.type === 'secret' ? { ...f, ph: ({ api_key: this.sms.key_set, api_secret: this.sms.secret_set, secret_key: this.ts.secret_set })[f.key] ? 'Saved. Type a new value to replace it.' : 'Paste it here' } : f)); },
    get closedDays() { return this.rules.filter((r) => String(r.is_closed) === '1' && r.scope !== 'weekday'); },
    dowNames: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
    async init() {
      const boot = (BOOT.page_data && BOOT.page_data.settings) || null;
      if (boot) {
        this.fill(boot);
        this.loading = false;
        return;
      }
      try {
        const s = await api('settings-bootstrap');
        this.fill(s);
      } catch (e) { this.error = e.message; }
      this.loading = false;
    },
    fill(s) {
      this.all = s.settings; this.sms = s.sms; this.ts = s.turnstile; this.logo = s.logo;
      this.rules = (s.rules && s.rules.items) || []; this.reserved = (s.reserved && s.reserved.items) || []; this.blocks = (s.blocks && s.blocks.items) || [];
      this.pick();
    },
    pick() { this.values = { ...(this.all[this.tab] || {}) }; this.errors = {}; this.formError = ''; if (this.tab === 'sms' && this.sms.configured && this.balance === null) this.loadBalance(); },
    setTab(id) { this.tab = id; location.hash = id; this.pick(); if (id === 'sms' && this.sms.configured && this.balance === null) this.loadBalance(); },
    async save() {
      this.saving = true; this.errors = {}; this.formError = '';
      try {
        const r = await api('settings/' + this.tab, { method: 'PUT', body: this.values }); this.all[this.tab] = r.values; toast('Settings saved');
        if (this.tab === 'sms' || this.tab === 'turnstile') { const f = await api('settings'); this.sms = f.sms; this.ts = f.turnstile; this.balance = null; }
        this.pick();
      }
      catch (e) { this.errors = e.fields || {}; this.formError = e.message; }
      this.saving = false;
    },
    /* special days */
    ruleWhen(r) { return r.scope === 'weekday' ? 'Every ' + WEEKDAYS[r.weekday] : r.scope === 'date' ? shortDay(r.date_from) : shortDay(r.date_from) + ' to ' + shortDay(r.date_to); },
    ruleWhat(r) { return (r.is_closed === '1' || r.is_closed === 1 ? 'Closed' : [r.interval_minutes && `Every ${r.interval_minutes} min`, r.open_time && `from ${clockText(r.open_time)}`, r.close_time && `to ${clockText(r.close_time)}`].filter(Boolean).join(', ')) + (r.label ? ' · ' + r.label : ''); },
    async addRule() {
      this.saving = true; this.ruleError = '';
      try { await api('schedule-rules', { method: 'POST', body: strip(this.rule) }); this.rules = (await api('schedule-rules')).items; this.rule = blankRule(); toast('Rule added'); }
      catch (e) { this.ruleError = errText(e); }
      this.saving = false;
    },
    async removeRule(r) { try { await api('schedule-rules/' + r.id, { method: 'DELETE' }); this.rules = this.rules.filter((x) => x.id !== r.id); this.calNote = ''; this.calError = ''; } catch (e) { toast(e.message, 'error'); } },
    /* sms balance */
    async loadBalance() {
      this.balanceError = ''; this.balance = null;
      try { this.balance = await api('sms/balance'); } catch (e) { this.balanceError = e.message; this.balance = false; }
    },
    get balanceText() { return this.balance ? `${this.balance.currency} ${Number(this.balance.balance).toLocaleString('en-KE', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}` : ''; },
    get lowBalance() { return !!(this.balance && Number(this.values.low_balance) > 0 && Number(this.balance.balance) < Number(this.values.low_balance)); },
    get lowBalanceText() { return this.lowBalance ? `Low SMS balance. ${this.balanceText} is below ${this.values.low_balance}. Top up with SMS Leopard, or lower the warning level.` : ''; },
    /* logo */
    async pickLogo(e) {
      const f = e.target.files[0]; if (!f) return;
      const fd = new FormData(); fd.append('file', f);
      try { this.logo = (await api('logo', { method: 'POST', body: fd })).logo; toast('Logo updated. Reload to see it everywhere.'); } catch (er) { toast(er.message, 'error'); }
      e.target.value = '';
    },
    async dropLogo() { try { await api('logo', { method: 'DELETE' }); this.logo = ''; toast('Logo removed'); } catch (er) { toast(er.message, 'error'); } },
    /* calendar: block a day or some times */
    get calTitle() { return `${MONTHS[this.cal.m]} ${this.cal.y}`; },
    get calCells() {
      const { y, m } = this.cal; const lead = (new Date(Date.UTC(y, m, 1)).getUTCDay() + 6) % 7; const n = new Date(Date.UTC(y, m + 1, 0)).getUTCDate();
      const out = Array.from({ length: lead }, () => ({ iso: '', day: '' }));
      for (let d = 1; d <= n; d++) { const iso = `${y}-${pad(m + 1)}-${pad(d)}`; out.push({ iso, day: d, past: iso < BOOT.today, closed: this.isClosed(iso), blocks: this.blocks.filter((b) => b.block_date === iso).length }); }
      return out;
    },
    isClosed(iso) { const w = new Date(iso + 'T12:00:00Z').getUTCDay(); return this.rules.some((r) => String(r.is_closed) === '1' && (r.scope === 'date' ? r.date_from === iso : r.scope === 'range' ? iso >= r.date_from && iso <= r.date_to : Number(r.weekday) === w)); },
    cellClass(c) {
      if (!c.iso) return 'invisible';
      if (c.iso === this.sel) return 'nca-strong shadow-[0_8px_18px_-8px_rgba(15,107,74,0.55)]';
      if (c.closed) return 'bg-rose-50 text-rose-700 ring-1 ring-rose-200';
      if (c.blocks) return 'bg-amber-50 text-amber-800 ring-1 ring-amber-200';
      return c.past ? 'text-slate-400' : 'bg-surface/80 text-ink ring-1 ring-slate-200 hover:ring-brand-300';
    },
    calMove(n) { const d = new Date(Date.UTC(this.cal.y, this.cal.m + n, 1)); this.cal = { y: d.getUTCFullYear(), m: d.getUTCMonth() }; },
    pickDay(c) { if (!c.iso) return; this.sel = c.iso; this.until = ''; this.calError = ''; this.calNote = ''; },
    get selTitle() { return this.sel ? longDay(this.sel) : ''; },
    get selClosures() { return this.rules.filter((r) => String(r.is_closed) === '1' && this.sel && (r.scope === 'date' ? r.date_from === this.sel : r.scope === 'range' ? this.sel >= r.date_from && this.sel <= r.date_to : Number(r.weekday) === new Date(this.sel + 'T12:00:00Z').getUTCDay())); },
    get selBlocks() { return this.blocks.filter((b) => b.block_date === this.sel); },
    async blockDay() {
      this.saving = true; this.calError = ''; this.calNote = '';
      const range = this.until && this.until > this.sel;
      try {
        const r = await api('schedule-rules', { method: 'POST', body: strip({ scope: range ? 'range' : 'date', date_from: this.sel, date_to: range ? this.until : '', is_closed: true, label: this.cLabel }) });
        this.rules = (await api('schedule-rules')).items;
        this.calNote = r.existing ? `Blocked. ${r.existing} existing booking${r.existing === 1 ? '' : 's'} stay on the tee sheet. Cancel them there if the event replaces them.` : 'Blocked. Members cannot book that day.';
        toast('Day blocked');
      } catch (e) { this.calError = errText(e); }
      this.saving = false;
    },
    async blockTimes() {
      this.saving = true; this.calError = ''; this.calNote = '';
      try {
        const r = await api('blocks', { method: 'POST', body: { date: this.sel, start_time: this.cStart, end_time: this.cEnd, reason: this.cLabel } });
        this.blocks = (await api('blocks')).items;
        this.calNote = r.existing ? `Blocked. ${r.existing} existing booking${r.existing === 1 ? '' : 's'} in that window stay on the tee sheet.` : 'Those times are blocked.';
        toast('Times blocked');
      } catch (e) { this.calError = errText(e); }
      this.saving = false;
    },
    /* sms test */
    async sendTest() {
      this.saving = true; this.testError = '';
      try { const r = await api('sms/test', { method: 'POST', body: { phone: this.testPhone } }); toast('Accepted by SMS Leopard: ' + r.status); } catch (e) { this.testError = errText(e); }
      this.saving = false;
    },
    /* reserved and blocks */
    resName: (r) => r.label || 'Reserved',
    resWhen(r) { return (r.scope === 'weekday' ? 'Every ' + WEEKDAYS[r.weekday] : r.scope === 'date' ? shortDay(r.date_from) : shortDay(r.date_from) + ' to ' + shortDay(r.date_to)) + `, ${clockText(r.start_time)} to ${clockText(r.end_time)}`; },
    async searchMembers() {
      if (this.mq.trim().length < 2) { this.mresults = []; return; }
      try { this.mresults = (await api('members', { query: { q: this.mq.trim(), status: 'active', per_page: 6 } })).items.filter((m) => !this.res.allowed.some((a) => a.id === m.id)); } catch { this.mresults = []; }
    },
    addAllowed(m) { this.res.allowed.push({ id: m.id, name: m.name }); this.mq = ''; this.mresults = []; },
    dropAllowed(id) { this.res.allowed = this.res.allowed.filter((a) => a.id !== id); },
    async addReserved() {
      this.saving = true; this.resError = '';
      try { await api('reserved', { method: 'POST', body: { ...strip(this.res), allowed: this.res.allowed.map((a) => a.id) } }); this.reserved = (await api('reserved')).items; this.res = blankRes(); toast('Reserved'); }
      catch (e) { this.resError = errText(e); }
      this.saving = false;
    },
    async removeReserved(r) { try { await api('reserved/' + r.id, { method: 'DELETE' }); this.reserved = this.reserved.filter((x) => x.id !== r.id); } catch (e) { toast(e.message, 'error'); } },
    async addBlock() {
      this.saving = true; this.blkError = '';
      try { await api('blocks', { method: 'POST', body: this.blk }); this.blocks = (await api('blocks')).items; this.blk = { date: '', start_time: '', end_time: '', reason: '' }; toast('Time blocked'); }
      catch (e) { this.blkError = errText(e); }
      this.saving = false;
    },
    async removeBlock(b) { try { await api('blocks/' + b.id, { method: 'DELETE' }); this.blocks = this.blocks.filter((x) => x.id !== b.id); this.calNote = ''; this.calError = ''; } catch (e) { toast(e.message, 'error'); } },
  };
}
