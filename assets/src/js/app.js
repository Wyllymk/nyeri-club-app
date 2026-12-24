import Alpine from '@alpinejs/csp';
import focus from '@alpinejs/focus';
import { BOOT } from './lib/api.js';
import { toasts } from './components/shell.js';
import shell from './components/shell.js';
import { profileModal, offlinePage, initBottomNav } from './components/shell.js';
import { loginPage, verifyPage } from './components/login.js';
import bookPage from './components/book.js';
import teeSheet from './components/tee-sheet.js';
import dashboardPage from './components/dashboard.js';
import { dataList, personModal, importModal } from './components/lists.js';
import settingsPage from './components/settings.js';
import logsPage from './components/logs.js';
import helpPage from './components/help.js';
import { visitorDesk, directory, clubBook, stayBook, accommodationPage, reportsPage } from './components/visitors.js';
import { memberHome, myGuests } from './components/member.js';
import { deskHome } from './components/desk.js';
import { initDropdowns } from './dropdown.js';
import { initPageLoader } from './page-loader.js';
import { initPrefetch } from './prefetch.js';

window.Alpine = Alpine;
Alpine.plugin(focus);

Alpine.store('toast', {
  list: [],
  push(text, kind = 'ok') {
    const id = Date.now() + Math.random();
    this.list.push({ id, text, kind });
    setTimeout(() => { this.list = this.list.filter((t) => t.id !== id); }, 3800);
  },
});

Alpine.data('toasts', toasts);
Alpine.data('themeToggle', () => ({
  mode: (window.ncaTheme && window.ncaTheme.get()) || 'system',
  get icon() { return { light: 'sun', dark: 'moon', system: 'monitor' }[this.mode]; },
  get label() { return { light: 'Light', dark: 'Dark', system: 'Auto' }[this.mode]; },
  next() { this.mode = { light: 'dark', dark: 'system', system: 'light' }[this.mode]; if (window.ncaTheme) window.ncaTheme.set(this.mode); },
}));
Alpine.data('shell', shell);
Alpine.data('profileModal', profileModal);
Alpine.data('offlinePage', offlinePage);
Alpine.data('loginPage', loginPage);
Alpine.data('verifyPage', verifyPage);
Alpine.data('bookPage', bookPage);
Alpine.data('teeSheet', teeSheet);
Alpine.data('dashboardPage', dashboardPage);
Alpine.data('dataList', dataList);
Alpine.data('personModal', personModal);
Alpine.data('importModal', importModal);
Alpine.data('settingsPage', settingsPage);
Alpine.data('logsPage', logsPage);
Alpine.data('helpPage', helpPage);
Alpine.data('visitorDesk', visitorDesk);
Alpine.data('directory', directory);
Alpine.data('clubBook', clubBook);
Alpine.data('stayBook', stayBook);
Alpine.data('accommodationPage', accommodationPage);
Alpine.data('reportsPage', reportsPage);
Alpine.data('memberHome', memberHome);
Alpine.data('myGuests', myGuests);
Alpine.data('deskHome', deskHome);

Alpine.start();

initPageLoader();
initPrefetch();
initBottomNav();

// Replace every native select with the themed dropdown (the select stays in the form).
initDropdowns();

// Installable app.
window.addEventListener('beforeinstallprompt', (e) => { e.preventDefault(); window.__ncaInstall = e; });
if ('serviceWorker' in navigator && BOOT.page !== undefined) {
  window.addEventListener('load', () => { navigator.serviceWorker.register(BOOT.sw || '/?nca_asset=sw', { scope: '/' }).catch(() => {}); });
}
