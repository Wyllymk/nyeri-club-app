import { api, toast } from '../lib/api.js';

export function toasts() {
  return { get list() { return window.Alpine.store('toast').list; } };
}

export default function shell() {
  return {
    more: false,
    busy: false,
    openProfile() { this.more = false; window.dispatchEvent(new CustomEvent('nca-profile')); },
    async logout() {
      this.busy = true;
      try { const r = await api('auth/logout', { method: 'POST' }); location.assign(r.redirect); }
      catch { location.assign('/login'); }
    },
  };
}

/**
 * Fill the bottom menu with as many items as fit. The rest stay under More.
 * Phone keeps at least four items; a tablet shows more when there is room.
 */
export function initBottomNav() {
  const setup = (nav) => {
    const total = Number(nav.dataset.navCount || 0);
    if (!total) return;
    const minVisible = Math.min(total, Number(nav.dataset.navMin || 4));
    const gap = 4;
    const minSlot = 64;
    const active = Number(nav.dataset.navActive ?? -1);
    const barItems = [...nav.querySelectorAll('[data-nav-bar]')];
    const moreBtn = nav.querySelector('[data-nav-more]');
    const modal = nav.dataset.navModal ? document.getElementById(nav.dataset.navModal) : null;
    const moreItems = modal ? [...modal.querySelectorAll('[data-nav-more-item]')] : [];
    const apply = () => {
      const width = nav.clientWidth;
      if (!width) return;
      const style = getComputedStyle(nav);
      const pad = (parseFloat(style.paddingLeft) || 0) + (parseFloat(style.paddingRight) || 0);
      const slots = Math.max(1, Math.floor((width - pad + gap) / (minSlot + gap)));
      let visible = total <= slots ? total : Math.max(minVisible, slots - 1);
      visible = Math.max(1, Math.min(visible, total));
      const hasMore = visible < total;
      barItems.forEach((el, i) => { el.hidden = i >= visible; });
      if (moreBtn) {
        moreBtn.hidden = !hasMore;
        moreBtn.classList.toggle('is-on', hasMore && active >= visible);
      }
      moreItems.forEach((el, i) => { el.hidden = i < visible; });
      nav.style.gridTemplateColumns = `repeat(${visible + (hasMore ? 1 : 0)}, minmax(0, 1fr))`;
    };
    apply();
    if (window.ResizeObserver) {
      new ResizeObserver(apply).observe(nav);
    } else {
      window.addEventListener('resize', apply);
    }
  };
  document.querySelectorAll('[data-bottom-nav]').forEach(setup);
}

export function offlinePage() {
  return { reload() { location.reload(); } };
}

export function profileModal() {
  return {
    open: false, loading: true, saving: false, me: { name: '', email: '' },
    first: '', last: '', email: '', phone: '', avatar: '', smsOn: true, emailOn: true, current: '', next: '', confirm: '', hasPw: false,
    errors: {}, error: '', canInstall: false, isIos: false,
    get initial() { return (this.me.name || '?').charAt(0).toUpperCase(); },
    async show() {
      this.open = true; this.loading = true; this.error = ''; this.errors = {};
      this.canInstall = !!window.__ncaInstall;
      this.isIos = /iphone|ipad|ipod/i.test(navigator.userAgent) && !window.matchMedia('(display-mode: standalone)').matches;
      try {
        const m = this.me = await api('me');
        Object.assign(this, { first: m.first_name, last: m.last_name, email: m.email, phone: m.phone || '', avatar: m.avatar || '', hasPw: !!m.has_password, smsOn: !m.optout_sms, emailOn: !m.optout_email });
      } catch (e) { this.error = e.message; }
      this.loading = false;
    },
    close() { this.open = false; this.current = ''; this.next = ''; this.confirm = ''; },
    async signOut() {
      try { const r = await api('auth/logout', { method: 'POST' }); location.assign(r.redirect || '/login'); }
      catch { location.assign('/login'); }
    },
    async save() {
      this.saving = true; this.error = ''; this.errors = {};
      const body = { first_name: this.first, last_name: this.last, email: this.email, phone: this.phone, optout_sms: !this.smsOn, optout_email: !this.emailOn };
      if (this.next || this.confirm) {
        if (this.next !== this.confirm) { this.errors = { confirm_password: 'The two passwords do not match.' }; this.saving = false; return; }
        body.new_password = this.next; body.confirm_password = this.confirm; if (this.hasPw) body.current_password = this.current;
      }
      try { await api('me', { method: 'PATCH', body }); toast('Profile saved'); this.close(); setTimeout(() => location.reload(), 600); }
      catch (e) { this.errors = e.fields || {}; if (!Object.keys(this.errors).length) this.error = e.message; }
      this.saving = false;
    },
    async pickAvatar(e) {
      const f = e.target.files[0]; if (!f) return;
      const fd = new FormData(); fd.append('file', f);
      try { this.avatar = (await api('me/avatar', { method: 'POST', body: fd })).avatar; toast('Picture updated'); } catch (er) { this.error = er.message; }
      e.target.value = '';
    },
    async dropAvatar() { try { await api('me/avatar', { method: 'DELETE' }); this.avatar = ''; toast('Picture removed'); } catch (er) { this.error = er.message; } },
    async install() { const p = window.__ncaInstall; if (!p) return; p.prompt(); await p.userChoice; window.__ncaInstall = null; this.canInstall = false; },
  };
}
