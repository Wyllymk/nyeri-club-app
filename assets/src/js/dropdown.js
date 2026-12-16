/**
 * Themed dropdowns for every native <select>.
 * The real select stays in the form (so x-model, @change and form posts keep working),
 * and a styled button + glass option menu is shown in its place.
 */
const states = new Map();
let openState = null;
let seq = 0;

const CHECK_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7"/></svg>';
const CHEVRON_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>';

function triggerChange(select) {
  select.dispatchEvent(new Event('input', { bubbles: true }));
  select.dispatchEvent(new Event('change', { bubbles: true }));
}

function enhance(select) {
  if (!(select instanceof HTMLSelectElement)) return;
  if (select.dataset.ncaDropdown || select.multiple || select.size > 1) return;
  if (select.classList.contains('nca-select-native')) return;
  select.dataset.ncaDropdown = '1';

  const originalClasses = select.className;
  const wrapper = document.createElement('div');
  wrapper.className = 'nca-select ' + originalClasses;
  if (select.classList.contains('!w-auto') || select.classList.contains('w-auto')) {
    wrapper.classList.add('nca-select-auto');
  }

  select.parentNode.insertBefore(wrapper, select);
  wrapper.appendChild(select);
  select.className = 'nca-select-native';

  const btn = document.createElement('button');
  btn.type = 'button';
  btn.className = 'nca-select-btn';
  btn.id = select.id ? select.id + '-btn' : 'nca-sel-' + (++seq);
  btn.setAttribute('aria-haspopup', 'listbox');
  btn.setAttribute('aria-expanded', 'false');

  const label = document.createElement('span');
  label.className = 'nca-select-value';
  const chev = document.createElement('span');
  chev.className = 'nca-select-chevron';
  chev.setAttribute('aria-hidden', 'true');
  chev.innerHTML = CHEVRON_SVG;
  btn.append(label, chev);
  wrapper.appendChild(btn);

  if (select.getAttribute('aria-label')) {
    btn.setAttribute('aria-label', select.getAttribute('aria-label'));
  } else if (select.id) {
    const lab = document.querySelector('label[for="' + CSS.escape(select.id) + '"]');
    if (lab && lab.textContent.trim()) btn.setAttribute('aria-label', lab.textContent.trim());
  }

  const menu = document.createElement('div');
  menu.className = 'nca-select-menu';
  menu.id = btn.id + '-menu';
  menu.setAttribute('role', 'listbox');
  menu.hidden = true;
  document.body.appendChild(menu);
  btn.setAttribute('aria-controls', menu.id);

  const st = { select, wrapper, btn, label, menu, items: [], active: -1, open: false };
  states.set(select, st);

  const refreshLabel = () => {
    const opt = select.options[select.selectedIndex];
    label.textContent = opt ? opt.textContent.trim() : '';
    const dis = !!select.disabled;
    btn.disabled = dis;
    btn.setAttribute('aria-disabled', dis ? 'true' : 'false');
    wrapper.classList.toggle('is-disabled', dis);
  };

  const syncVisibility = () => {
    const hidden = select.hidden || select.style.display === 'none';
    wrapper.style.display = hidden ? 'none' : '';
    if (hidden && st.open) close(st, false);
  };

  const syncDisabled = () => {
    const dis = !!select.disabled;
    btn.disabled = dis;
    btn.setAttribute('aria-disabled', dis ? 'true' : 'false');
    wrapper.classList.toggle('is-disabled', dis);
  };

  const setActive = (index, scroll) => {
    if (!st.items.length) {
      st.active = -1;
      btn.removeAttribute('aria-activedescendant');
      return;
    }
    const i = Math.max(0, Math.min(st.items.length - 1, index));
    st.active = i;
    st.items.forEach((it, n) => it.el.classList.toggle('is-active', n === i));
    btn.setAttribute('aria-activedescendant', st.items[i].el.id);
    if (scroll) st.items[i].el.scrollIntoView({ block: 'nearest' });
  };

  const move = (dir) => {
    if (!st.items.length) return;
    let i = st.active;
    for (let step = 0; step < st.items.length; step++) {
      i = (i + dir + st.items.length) % st.items.length;
      if (!st.items[i].el.disabled) { setActive(i, true); return; }
    }
  };

  const choose = (optIndex) => {
    if (select.selectedIndex !== optIndex) {
      select.selectedIndex = optIndex;
      triggerChange(select);
    }
    refreshLabel();
    close(st, true);
  };

  const buildMenu = () => {
    menu.innerHTML = '';
    st.items = [];
    let lastGroup = null;
    [...select.options].forEach((opt, optIndex) => {
      if (opt.hidden) return;
      if (opt.parentElement && opt.parentElement.tagName === 'OPTGROUP') {
        const gl = opt.parentElement.label || 'Options';
        if (gl !== lastGroup) {
          const h = document.createElement('div');
          h.className = 'nca-select-group';
          h.textContent = gl;
          menu.appendChild(h);
          lastGroup = gl;
        }
      }
      const isSel = optIndex === select.selectedIndex;
      const item = document.createElement('button');
      item.type = 'button';
      item.className = 'nca-select-option';
      item.id = menu.id + '-opt-' + optIndex;
      item.setAttribute('role', 'option');
      item.setAttribute('aria-selected', isSel ? 'true' : 'false');
      item.disabled = opt.disabled;
      const txt = document.createElement('span');
      txt.className = 'nca-select-option-text';
      txt.textContent = opt.textContent.trim();
      const tick = document.createElement('span');
      tick.className = 'nca-select-tick';
      tick.setAttribute('aria-hidden', 'true');
      tick.innerHTML = CHECK_SVG;
      item.append(txt, tick);
      item.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        choose(optIndex);
      });
      item.addEventListener('mousemove', () => {
        const n = st.items.findIndex((it) => it.el === item);
        if (n >= 0 && n !== st.active) setActive(n, false);
      });
      menu.appendChild(item);
      st.items.push({ el: item, optIndex });
    });
  };

  const position = () => {
    const r = wrapper.getBoundingClientRect();
    const vw = window.innerWidth;
    const vh = window.innerHeight;
    const edge = 8;
    const gap = 6;
    menu.style.minWidth = Math.max(Math.round(r.width), 168) + 'px';
    menu.style.maxWidth = Math.min(380, vw - edge * 2) + 'px';
    menu.style.left = '0px';
    menu.style.top = '0px';
    menu.style.visibility = 'hidden';
    menu.hidden = false;
    const mw = menu.offsetWidth;
    const mh = menu.offsetHeight;
    let left = r.left;
    if (left + mw > vw - edge) left = Math.max(edge, vw - edge - mw);
    if (left < edge) left = edge;
    let top = r.bottom + gap;
    if (top + mh > vh - edge && r.top - gap - mh >= edge) top = r.top - gap - mh;
    if (top + mh > vh - edge) top = Math.max(edge, vh - edge - mh);
    menu.style.left = Math.round(left) + 'px';
    menu.style.top = Math.round(top) + 'px';
    menu.style.visibility = '';
  };

  const onDocDown = (e) => {
    if (!st.open) return;
    if (st.menu.contains(e.target) || st.btn.contains(e.target) || st.wrapper.contains(e.target)) return;
    close(st, false);
  };
  const onScroll = (e) => {
    if (!st.open) return;
    if (e && e.target && st.menu.contains(e.target)) return;
    position();
  };

  const open = () => {
    if (select.disabled) return;
    refreshLabel();
    if (openState && openState !== st) close(openState, false);
    buildMenu();
    st.open = true;
    openState = st;
    btn.setAttribute('aria-expanded', 'true');
    wrapper.classList.add('is-open');
    position();
    const selEl = st.items.find((it) => it.optIndex === select.selectedIndex && !it.el.disabled);
    const first = selEl || st.items.find((it) => !it.el.disabled);
    setActive(first ? st.items.indexOf(first) : -1, true);
    document.addEventListener('pointerdown', onDocDown, true);
    window.addEventListener('scroll', onScroll, true);
    window.addEventListener('resize', onScroll);
  };

  const close = (state, focus) => {
    if (!state.open) return;
    state.open = false;
    state.menu.hidden = true;
    state.btn.setAttribute('aria-expanded', 'false');
    state.wrapper.classList.remove('is-open');
    document.removeEventListener('pointerdown', onDocDown, true);
    window.removeEventListener('scroll', onScroll, true);
    window.removeEventListener('resize', onScroll);
    if (openState === state) openState = null;
    if (focus) state.btn.focus({ preventScroll: true });
  };
  st.openMenu = open;
  st.closeMenu = (focus) => close(st, focus);

  btn.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();
    if (st.open) close(st, false);
    else open();
  });
  btn.addEventListener('keydown', (e) => {
    if (!st.open && (e.key === 'ArrowDown' || e.key === 'ArrowUp' || e.key === 'Enter' || e.key === ' ')) {
      e.preventDefault();
      open();
      return;
    }
    if (!st.open) return;
    if (e.key === 'ArrowDown') { e.preventDefault(); move(1); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); move(-1); }
    else if (e.key === 'Home') { e.preventDefault(); const f = st.items.find((it) => !it.el.disabled); if (f) setActive(st.items.indexOf(f), true); }
    else if (e.key === 'End') { e.preventDefault(); const en = [...st.items].reverse().find((it) => !it.el.disabled); if (en) setActive(st.items.indexOf(en), true); }
    else if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); if (st.active >= 0 && st.items[st.active]) choose(st.items[st.active].optIndex); }
    else if (e.key === 'Escape') { e.preventDefault(); close(st, true); }
    else if (e.key === 'Tab') { close(st, false); }
  });
  wrapper.addEventListener('click', (e) => {
    if (e.target === wrapper) btn.click();
  });
  select.addEventListener('change', refreshLabel);
  select.addEventListener('input', refreshLabel);
  select.addEventListener('focus', refreshLabel);
  const form = select.closest('form');
  if (form) form.addEventListener('reset', () => setTimeout(refreshLabel, 0));

  const mo = new MutationObserver(() => {
    syncVisibility();
    syncDisabled();
    refreshLabel();
    if (st.open) {
      buildMenu();
      const selEl = st.items.find((it) => it.optIndex === select.selectedIndex && !it.el.disabled);
      setActive(selEl ? st.items.indexOf(selEl) : (st.items.length ? 0 : -1), false);
      position();
    }
  });
  mo.observe(select, { childList: true, subtree: true, characterData: true, attributes: true, attributeFilter: ['style', 'class', 'disabled', 'hidden'] });

  syncVisibility();
  syncDisabled();
  refreshLabel();
}

export function refreshDropdowns() {
  document.querySelectorAll('select:not([data-nca-dropdown])').forEach(enhance);
  states.forEach((st) => {
    const opt = st.select.options[st.select.selectedIndex];
    st.label.textContent = opt ? opt.textContent.trim() : '';
    const dis = !!st.select.disabled;
    st.btn.disabled = dis;
    st.wrapper.classList.toggle('is-disabled', dis);
  });
}

export function initDropdowns() {
  const run = () => refreshDropdowns();
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run);
  else run();
  document.addEventListener('alpine:initialized', run);
  window.addEventListener('load', run);
  const bodyObserver = new MutationObserver((mutations) => {
    let found = false;
    for (const m of mutations) {
      for (const n of m.addedNodes) {
        if (n.nodeType !== 1) continue;
        if (n.tagName === 'SELECT' && !n.dataset.ncaDropdown) { enhance(n); found = true; }
        else if (n.querySelectorAll) {
          const list = n.querySelectorAll('select:not([data-nca-dropdown])');
          if (list.length) { list.forEach(enhance); found = true; }
        }
      }
    }
    if (found) refreshDropdowns();
  });
  if (document.body) bodyObserver.observe(document.body, { childList: true, subtree: true });
}
