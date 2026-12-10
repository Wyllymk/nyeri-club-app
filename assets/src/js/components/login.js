import { api, BOOT } from '../lib/api.js';

export function loginPage() {
  const s = BOOT.settings || {};
  const params = new URLSearchParams(location.search);
  return {
    tab: s.password === false ? 'link' : 'password',
    showTabs: s.password !== false && s.passwordless !== false,
    smsOn: s.sms_enabled !== false,
    turnstileOn: !!s.turnstile, cf: '', wid: null,
    identifier: '', password: '', remember: true, show: false,
    sent: false, notice: '', code: '', busy: false, error: '',
    init() { if (this.turnstileOn) this.loadTurnstile(); },
    /** Cloudflare Turnstile. The widget gives a one use token for each request. */
    loadTurnstile() {
      const show = () => { this.wid = window.turnstile.render(this.$refs.cf, { sitekey: s.turnstile.key, theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light', callback: (t) => { this.cf = t; }, 'expired-callback': () => { this.cf = ''; }, 'error-callback': () => { this.cf = ''; } }); };
      if (window.turnstile) { show(); return; }
      const el = document.createElement('script');
      el.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit'; el.async = true;
      el.onload = show;
      el.onerror = () => { this.error = 'The security check could not load. Check your connection and reload the page.'; };
      document.head.appendChild(el);
    },
    fresh() { this.cf = ''; if (this.wid !== null && window.turnstile) window.turnstile.reset(this.wid); },
    blocked() { if (this.turnstileOn && !this.cf) { this.error = 'Complete the security check first.'; return true; } return false; },
    setTab(t) { this.tab = t; this.error = ''; },
    next() { return params.get('next') || ''; },
    async submit() {
      if (this.tab !== 'password') return;
      this.error = '';
      if (!this.identifier.trim() || !this.password) { this.error = 'Enter your email, member number or username and your password.'; return; }
      if (this.blocked()) return;
      this.busy = true;
      try {
        const r = await api('auth/password', { method: 'POST', body: { identifier: this.identifier.trim(), password: this.password, remember: this.remember, next: this.next(), cf_token: this.cf } });
        location.assign(r.redirect);
      } catch (e) { this.error = e.message; this.busy = false; this.fresh(); }
    },
    async send(channel) {
      this.error = '';
      if (!this.identifier.trim()) { this.error = 'Enter your email, member number or username first.'; return; }
      if (this.blocked()) return;
      this.busy = true;
      try {
        const r = await api('auth/link', { method: 'POST', body: { identifier: this.identifier.trim(), channel, cf_token: this.cf } });
        this.sent = true; this.notice = r.message; this.code = '';
      } catch (e) { this.error = e.message; }
      this.fresh(); this.busy = false;
    },
    async verifyCode() {
      this.error = '';
      if (this.blocked()) return;
      this.busy = true;
      try {
        const r = await api('auth/code', { method: 'POST', body: { identifier: this.identifier.trim(), code: this.code, next: this.next(), cf_token: this.cf } });
        location.assign(r.redirect);
      } catch (e) { this.error = e.message; this.busy = false; this.fresh(); }
    },
    again() { this.sent = false; this.code = ''; this.error = ''; },
  };
}

export function verifyPage() {
  const token = new URLSearchParams(location.search).get('token') || '';
  if (token) history.replaceState(null, '', location.pathname);
  return {
    busy: false, done: false, error: token ? '' : 'This link is not valid. Ask for a new one.',
    async confirm() {
      this.busy = true; this.error = '';
      try { const r = await api('auth/token', { method: 'POST', body: { token } }); this.done = true; location.assign(r.redirect); }
      catch (e) { this.error = e.message; this.busy = false; }
    },
  };
}
