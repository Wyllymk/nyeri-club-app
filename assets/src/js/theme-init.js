// Runs before first paint. Three choices: light, dark, system (default).
(() => {
  const KEY = 'nca-theme', mq = matchMedia('(prefers-color-scheme: dark)');
  const read = () => {
    try { return localStorage.getItem(KEY) || 'system'; } catch { return 'system'; }
  };
  const write = (t) => {
    try {
      if (t === 'system') localStorage.removeItem(KEY);
      else localStorage.setItem(KEY, t);
    } catch { /* storage may be blocked */ }
  };
  const apply = () => {
    const mode = read();
    const dark = mode === 'dark' || (mode === 'system' && mq.matches);
    document.documentElement.classList.toggle('dark', dark);
    const m = document.querySelector('meta[name=theme-color]');
    if (m) m.setAttribute('content', dark ? '#08121d' : '#1d8fe1');
  };
  window.ncaTheme = { get: read, set(t) { write(t); apply(); } };
  if (mq.addEventListener) mq.addEventListener('change', apply);
  else if (mq.addListener) mq.addListener(apply);
  addEventListener('beforeprint', () => document.documentElement.classList.remove('dark'));
  addEventListener('afterprint', apply);
  document.addEventListener('DOMContentLoaded', apply);
  apply();
})();
