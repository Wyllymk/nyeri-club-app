import { api, BOOT } from '../lib/api.js';

export function loginPage() {
  const s = BOOT.settings || {};
  const params = new URLSearchParams(location.search);
  return {
    tab: s.password === false ? 'link' : 'password',
    showTabs: s.password !== false && s.passwordless !== false,
    smsOn: s.sms_login === true,
    turnstileOn: !!s.turnstile, cf: '', wid: null, cfBusy: false, cfWait: null, cfTimer: null, cfBroken: false,
    identifier: '', password: '', remember: true, show: false,
    sent: false, notice: '', code: '', busy: false, error: '',
    init() { if (this.turnstileOn) this.loadTurnstile(); },
    /** Cloudflare Turnstile. The widget gives a one use token for each request. */
    loadTurnstile() {
      const show = () => {
        this.wid = window.turnstile.render(this.$refs.cf, {
          sitekey: s.turnstile.key,
          theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
          appearance: 'interaction-only',
          callback: (t) => { this.cf = t; this.cfDone(true); },
          'expired-callback': () => { this.cf = ''; },
          'error-callback': () => { this.cf = ''; this.cfDone(false); },
        });
      };
      if (window.turnstile) { show(); return; }
      const el = document.createElement('script');
      el.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit'; el.async = true;
      el.onload = show;
      el.onerror = () => { this.cfBroken = true; this.error = 'The security check could not load. Check your connection and reload the page.'; };
      document.head.appendChild(el);
    },
    fresh() { this.cf = ''; if (this.wid !== null && window.turnstile) window.turnstile.reset(this.wid); },
    /** Resolve the pending wait when the widget gives a token, fails, or times out. */
    cfDone(ok) {
      if (this.cfTimer) { clearTimeout(this.cfTimer); this.cfTimer = null; }
      const done = this.cfWait; this.cfWait = null;
      if (done) done(ok);
    },
    /** Wait for the Turnstile token instead of blocking the person with an error. */
    async ensureToken() {
      if (!this.turnstileOn || this.cf) return true;
      if (this.cfBroken) { this.error = 'The security check could not load. Check your connection and reload the page.'; return false; }
      if (this.cfBusy) return false;
      this.cfBusy = true;
      const ok = await new Promise((resolve) => {
        this.cfWait = resolve;
        this.cfTimer = setTimeout(() => this.cfDone(false), 15000);
      });
      this.cfBusy = false;
      if (!ok) {
        this.error = 'The security check did not finish. Check your connection, then try again.';
        this.fresh();
      }
      return ok;
    },
    setTab(t) { this.tab = t; this.error = ''; },
    next() { return params.get('next') || ''; },
    async submit() {
      if (this.tab !== 'password') return;
      this.error = '';
      if (!this.identifier.trim() || !this.password) { this.error = 'Enter your email, member number or username and your password.'; return; }
      if (!(await this.ensureToken())) return;
      this.busy = true;
      try {
        const r = await api('auth/password', { method: 'POST', body: { identifier: this.identifier.trim(), password: this.password, remember: this.remember, next: this.next(), cf_token: this.cf } });
        location.assign(r.redirect);
      } catch (e) { this.error = e.message; this.busy = false; this.fresh(); }
    },
    async send() {
      this.error = '';
      if (!this.identifier.trim()) { this.error = 'Enter your email, member number or username first.'; return; }
      if (!(await this.ensureToken())) return;
      this.busy = true;
      try {
        const r = await api('auth/link', { method: 'POST', body: { identifier: this.identifier.trim(), cf_token: this.cf } });
        this.sent = true; this.notice = r.message; this.code = '';
      } catch (e) { this.error = e.message; }
      this.fresh(); this.busy = false;
    },
    async verifyCode() {
      this.error = '';
      if (!(await this.ensureToken())) return;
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
