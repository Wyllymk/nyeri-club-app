// Runs before first paint. Three choices: light, dark, system (default).
(() => {
  const KEY = 'nca-theme', mq = matchMedia('(prefers-color-scheme: dark)');
  const get = () => localStorage.getItem(KEY) || 'system';
  const apply = () => {
    const dark = get() === 'dark' || (get() === 'system' && mq.matches);
    document.documentElement.classList.toggle('dark', dark);
    const m = document.querySelector('meta[name=theme-color]');
    if (m) m.setAttribute('content', dark ? '#08121d' : '#1d8fe1');
  };
  window.ncaTheme = { get, set(t) { t === 'system' ? localStorage.removeItem(KEY) : localStorage.setItem(KEY, t); apply(); } };
  mq.addEventListener('change', apply);
  addEventListener('beforeprint', () => document.documentElement.classList.remove('dark'));
  addEventListener('afterprint', apply);
  document.addEventListener('DOMContentLoaded', apply);
  apply();
})();
