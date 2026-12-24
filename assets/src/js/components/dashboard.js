import { api, BOOT } from '../lib/api.js';
import { clock, longDay } from '../lib/format.js';

export default function dashboardPage() {
  const boot = (BOOT.page_data && BOOT.page_data.dashboard) || null;
  return {
    loading: !boot,
    data: boot || { next: [], roster: [], visitors: {}, flights: 0, players: 0, open_spots: 0, members: 0, sms_failed: 0, closed: false },
    init() {
      if (!boot) this.load();
      setInterval(() => { if (!document.hidden) this.load(); }, 60000);
    },
    clock(t) { return clock(t); },
    names: (n) => n.players.map((p) => p.name).join(', '),
    get todayLabel() { return longDay(BOOT.today); },
    async load() {
      try { this.data = await api('dashboard'); } catch { /* keep last data */ }
      this.loading = false;
    },
    get golfCards() {
      const d = this.data;
      return [
        { label: 'Flights today', value: d.flights, icon: 'flag', tone: 'bg-brand-50 text-brand-600' },
        { label: 'Players on the sheet', value: d.players, icon: 'users', tone: 'bg-fairway-50 text-fairway-600' },
        { label: 'Open spots left today', value: d.open_spots, icon: 'ticket', tone: 'bg-amber-50 text-amber-600' },
        { label: 'Active members', value: d.members, icon: 'user-round', tone: 'bg-violet-50 text-violet-600' },
      ];
    },
    get visitorCards() {
      const v = this.data.visitors || {};
      return [
        { label: 'Expected today', value: v.expected || 0, icon: 'door-open', tone: 'bg-brand-50 text-brand-600' },
        { label: 'Inside now', value: v.inside || 0, icon: 'log-in', tone: 'bg-fairway-50 text-fairway-600' },
        { label: 'Not arrived', value: v.waiting || 0, icon: 'clock', tone: 'bg-amber-50 text-amber-600' },
        { label: 'Need approval', value: v.unapproved || 0, icon: 'triangle-alert', tone: 'bg-rose-50 text-rose-600' },
      ];
    },
    kindLabel(k) { return { guest: 'Guest', supplier: 'Supplier', reciprocal: 'Reciprocal', stay: 'Staying' }[k] || k; },
    kindTone(k) { return { guest: 'bg-brand-50 text-brand-700', supplier: 'bg-amber-50 text-amber-700', reciprocal: 'bg-violet-50 text-violet-700', stay: 'bg-fairway-50 text-fairway-700' }[k] || 'bg-slate-100 text-slate-600'; },
    state(r) { return r.out ? 'Left' : r.in ? 'Inside' : 'Expected'; },
    stateTone(r) { return r.out ? 'bg-slate-100 text-slate-500' : r.in ? 'bg-fairway-50 text-fairway-700' : 'bg-amber-50 text-amber-700'; },
  };
}
