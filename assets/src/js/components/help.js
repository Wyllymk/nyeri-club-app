// Help centre. Content comes from the server as JSON, already limited to the guides this role may read.
export default function helpPage() {
  const data = JSON.parse(document.getElementById('nca-help').textContent);
  return {
    data, aud: data.guides[0].id, q: '', open: {},
    get multi() { return data.guides.length > 1; },
    get guide() { return data.guides.find((g) => g.id === this.aud); },
    get searching() { return this.q.trim().length > 1; },
    hay: (i) => [i.q, ...i.a, ...(i.steps || []), i.tip || ''].join(' ').toLowerCase(),
    /** One audience at a time. A search looks across every guide this person may read. */
    get sections() {
      const t = this.q.trim().toLowerCase();
      const guides = this.searching ? data.guides : [this.guide];
      return guides.flatMap((g) => g.sections.map((s) => ({ ...s, key: g.id + s.id, who: this.searching && this.multi ? g.label : '', items: this.searching ? s.items.filter((i) => (this.hay(i) + ' ' + s.title).toLowerCase().includes(t)) : s.items }))).filter((s) => s.items.length);
    },
    get found() { return this.sections.reduce((n, s) => n + s.items.length, 0); },
    setAud(id) { this.aud = id; this.q = ''; this.open = {}; },
    toggle(id) { this.open[id] = !this.open[id]; },
    isOpen(id) { return !!this.open[id] || this.searching; },
    jump(key) { const el = document.getElementById('h-' + key); if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' }); },
    expandAll() { this.sections.forEach((s) => s.items.forEach((i) => { this.open[i.id] = true; })); },
    collapseAll() { this.open = {}; },
  };
}
