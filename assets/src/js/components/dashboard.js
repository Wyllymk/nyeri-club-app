import { api } from '../lib/api.js';
import { clock, longDay } from '../lib/format.js';
import { BOOT } from '../lib/api.js';

export default function dashboardPage() {
  return {
    loading: true, data: { next: [], flights: 0, players: 0, open_spots: 0, members: 0, sms_failed: 0, closed: false },
    init() {
      this.load();
      setInterval(() => { if (!document.hidden) this.load(); }, 60000);
    },
    clock(t) { return clock(t); },
    names: (n) => n.players.map((p) => p.name).join(', '),
    get todayLabel() { return longDay(BOOT.today); },
    async load() {
      try { this.data = await api('dashboard'); } catch { /* keep last data */ }
      this.loading = false;
    },
    get cards() {
      const d = this.data;
      return [
        { label: 'Flights today', value: d.flights, icon: 'flag', tone: 'bg-brand-50 text-brand-600' },
        { label: 'Players on the sheet', value: d.players, icon: 'users', tone: 'bg-fairway-50 text-fairway-600' },
        { label: 'Open spots left today', value: d.open_spots, icon: 'ticket', tone: 'bg-amber-50 text-amber-600' },
        { label: 'Active members', value: d.members, icon: 'user-round', tone: 'bg-violet-50 text-violet-600' },
      ];
    },
  };
}
