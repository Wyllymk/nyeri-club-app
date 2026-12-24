import { api, BOOT } from '../lib/api.js';

export function loginPage() {
  const s = BOOT.settings || {};
  const params = new URLSearchParams(location.search);
  return {
    tab: s.password === false ? 'link' : 'password',
    showTabs: s.password !== false && s.passwordless !== false,
    smsOn: s.sms_login === true,
    turnstileOn: !!s.turnstile, cf: '', wid: null, cfBusy: false, cfWait: null, cfTimer: null, cfBroken: false, cfPromise: null,
    identifier: '', password: '', remember: true, show: false,
    sent: false, notice: '', code: '', busy: false, error: '',
    init() { if (this.turnstileOn) this.loadTurnstile(); },
    /** Cloudflare Turnstile, Managed widget hidden with interaction-only. Cloudflare handles retries; do not reset in a loop. */
    loadTurnstile() {
      this.cfBroken = false;
      const show = () => {
        if (this.wid !== null || !window.turnstile) return;
        try {
          this.wid = window.turnstile.render(this.$refs.cf, {
            sitekey: s.turnstile.key,
            theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
            appearance: 'interaction-only',
            size: 'flexible',
            retry: 'auto',
            'refresh-expired': 'auto',
            'refresh-timeout': 'auto',
            callback: (t) => { this.cf = t || ''; this.cfDone(true); },
            'expired-callback': () => { this.cf = ''; },
            'timeout-callback': () => { this.cf = ''; },
            'error-callback': () => { this.cf = ''; return false; },
          });
        } catch {
          this.wid = null;
          this.cfDone(false);
        }
      };
      if (window.turnstile) { show(); return; }
      const old = document.querySelector('script[data-nca-turnstile]');
      if (old) { old.addEventListener('load', show, { once: true }); return; }
      const el = document.createElement('script');
      el.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit';
      el.async = true;
      el.dataset.ncaTurnstile = '1';
      el.onload = show;
      el.onerror = () => { el.remove(); this.cfBroken = true; this.cfDone(false); };
      document.head.appendChild(el);
    },
    fresh() {
      this.cf = '';
      if (this.wid !== null && window.turnstile) {
        try { window.turnstile.reset(this.wid); } catch {}
      }
    },
    /** Resolve the pending wait when the widget gives a token, fails, or times out. */
    cfDone(ok) {
      if (this.cfTimer) { clearTimeout(this.cfTimer); this.cfTimer = null; }
      const done = this.cfWait; this.cfWait = null;
      if (done) done(ok);
    },
    async ensureToken() {
      if (!this.turnstileOn || this.cf) return true;
      if (this.cfPromise) return this.cfPromise;
      this.cfBusy = true;
      this.cfPromise = this.waitForToken();
      const ok = await this.cfPromise;
      this.cfPromise = null;
      this.cfBusy = false;
      return ok;
    },
    /** Wait for the running challenge; reset once only if it really stalls. */
    async waitForToken() {
      if (this.wid !== null && window.turnstile) {
        try { const t = window.turnstile.getResponse(this.wid); if (t) { this.cf = t; return true; } } catch {}
      }
      for (let attempt = 0; attempt < 2; attempt++) {
        if (this.cf) return true;
        if (!window.turnstile || this.wid === null) {
          this.loadTurnstile();
          for (let i = 0; i < 40 && (!window.turnstile || this.wid === null); i++) await new Promise((r) => setTimeout(r, 100));
          if (!window.turnstile || this.wid === null) continue;
        }
        const ok = await new Promise((resolve) => {
          this.cfWait = resolve;
          this.cfTimer = setTimeout(() => this.cfDone(false), 20000);
        });
        if (ok || this.cf) return true;
        if (this.wid !== null && window.turnstile) {
          try { const t = window.turnstile.getResponse(this.wid); if (t) { this.cf = t; return true; } } catch {}
        }
        if (attempt === 0) this.fresh();
      }
      return false;
    },
    setTab(t) { this.tab = t; this.error = ''; },
    next() { return params.get('next') || ''; },
    tokenError() { this.error = 'Could not finish the security check. Check your connection, then try again.'; },
    async submit() {
      if (this.tab !== 'password' || this.busy || this.cfBusy) return;
      this.error = '';
      if (!this.identifier.trim() || !this.password) { this.error = 'Enter your email, member number or username and your password.'; return; }
      if (!(await this.ensureToken())) { this.tokenError(); return; }
      this.busy = true;
      try {
        const r = await api('auth/password', { method: 'POST', body: { identifier: this.identifier.trim(), password: this.password, remember: this.remember, next: this.next(), cf_token: this.cf } });
        location.assign(r.redirect);
      } catch (e) { this.error = e.message; this.busy = false; this.fresh(); }
    },
    async send() {
      if (this.busy || this.cfBusy) return;
      this.error = '';
      if (!this.identifier.trim()) { this.error = 'Enter your email, member number or username first.'; return; }
      if (!(await this.ensureToken())) { this.tokenError(); return; }
      this.busy = true;
      try {
        const r = await api('auth/link', { method: 'POST', body: { identifier: this.identifier.trim(), cf_token: this.cf } });
        this.sent = true; this.notice = r.message; this.code = '';
      } catch (e) { this.error = e.message; }
      this.fresh(); this.busy = false;
    },
    async verifyCode() {
      if (this.busy || this.cfBusy) return;
      this.error = '';
      if (!(await this.ensureToken())) { this.tokenError(); return; }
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
