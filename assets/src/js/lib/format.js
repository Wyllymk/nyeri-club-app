const DOW = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
const FULL = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
const MON = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
const FMON = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

export const WEEKDAYS = FULL;

export function parse(iso) {
  const [y, m, d] = (iso || '1970-01-01').split('-').map(Number);
  return new Date(Date.UTC(y, m - 1, d, 12));
}
export function toIso(dt) { return dt.toISOString().slice(0, 10); }
export function addDays(iso, n) { const d = parse(iso); d.setUTCDate(d.getUTCDate() + n); return toIso(d); }
export function dayParts(iso, today) {
  const d = parse(iso);
  return { iso, dow: DOW[d.getUTCDay()], day: d.getUTCDate(), mon: MON[d.getUTCMonth()], today: iso === today };
}
export function longDay(iso) { if (!iso) return ''; const d = parse(iso); return `${FULL[d.getUTCDay()]} ${d.getUTCDate()} ${FMON[d.getUTCMonth()]}`; }
export function shortDay(iso) { if (!iso) return ''; const d = parse(iso); return `${DOW[d.getUTCDay()]} ${d.getUTCDate()} ${MON[d.getUTCMonth()]}`; }
export function hhmm(t) { return (t || '').slice(0, 5); }
export function clock(t) {
  const [h, m] = hhmm(t).split(':').map(Number);
  return { t: `${((h + 11) % 12) + 1}:${String(m).padStart(2, '0')}`, p: h < 12 ? 'AM' : 'PM' };
}
export function clockText(t) { const c = clock(t); return `${c.t} ${c.p}`; }
export function hourLabel(t) {
  const h = Number(hhmm(t).slice(0, 2));
  return `${((h + 11) % 12) + 1} ${h < 12 ? 'AM' : 'PM'}`;
}
export function toMin(t) { const [h, m] = hhmm(t).split(':').map(Number); return h * 60 + m; }
export function fromMin(n) { return `${String(Math.floor(n / 60)).padStart(2, '0')}:${String(n % 60).padStart(2, '0')}`; }

const stamp = new Intl.DateTimeFormat('en-GB', { timeZone: 'Africa/Nairobi', day: 'numeric', month: 'short', hour: 'numeric', minute: '2-digit', hour12: true });
export function stampText(isoUtc) { return isoUtc ? stamp.format(new Date(isoUtc)) : ''; }

export function initials(name) {
  const p = (name || '').trim().split(/\s+/);
  return ((p[0] || '').charAt(0) + (p.length > 1 ? p[p.length - 1].charAt(0) : '')).toUpperCase();
}
