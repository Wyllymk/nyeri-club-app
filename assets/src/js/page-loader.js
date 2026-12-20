import { BOOT } from './lib/api.js';

/**
 * Page loader: when an internal link is clicked, show a skeleton shaped like the
 * next page at once, so the old page does not sit still on a slow connection.
 * The browser replaces it when the real page arrives. Errors show on the real page.
 */

const SK = 'animate-sheen rounded-2xl bg-slate-200/70';

function h(tag, cls, ...kids) {
  const n = document.createElement(tag);
  if (cls) n.className = cls;
  for (const k of kids.flat(Infinity)) {
    if (k == null || k === false || k === '') continue;
    n.append(k.nodeType ? k : document.createTextNode(String(k)));
  }
  return n;
}

const sk = (...cls) => h('div', [SK, ...cls].join(' '));
const times = (n, fn) => Array.from({ length: n }, (_, i) => fn(i));

/* ---------------- Shared row and card shapes ---------------- */

const personRow = () => h('div', 'nca-glass flex items-center gap-3.5 rounded-3xl p-3.5',
  sk('size-12 shrink-0 rounded-full'),
  h('div', 'min-w-0 flex-1 space-y-2',
    h('div', 'flex items-start gap-2', sk('h-4 w-1/2 rounded-full'), sk('ml-auto h-5 w-14 shrink-0 rounded-full')),
    sk('h-3 w-2/3 rounded-full')),
  sk('size-5 shrink-0 rounded-full'));

const peopleList = (rows = 6) => h('div', 'grid gap-2.5 lg:grid-cols-2', ...times(rows, personRow));

const visitorCard = () => h('div', 'nca-glass flex min-w-0 flex-col rounded-3xl p-4 sm:p-5',
  h('div', 'flex items-start gap-3',
    sk('size-11 shrink-0 rounded-full sm:size-12'),
    h('div', 'min-w-0 flex-1 space-y-2',
      h('div', 'flex flex-wrap items-center gap-2', sk('h-4 w-2/5 rounded-full'), sk('h-5 w-16 rounded-full')),
      sk('h-3 w-3/4 rounded-full'))),
  h('div', 'mt-4 flex flex-wrap gap-2', sk('h-9 min-w-0 flex-1 rounded-xl'), sk('h-9 min-w-0 flex-1 rounded-xl')));

const visitorCards = (rows = 6) => h('div', 'grid gap-3 md:grid-cols-2 xl:grid-cols-3', ...times(rows, visitorCard));

const statCards = (rows = 4, cls = 'grid grid-cols-2 gap-3 lg:grid-cols-4') => h('div', cls,
  ...times(rows, () => h('div', 'nca-glass rounded-2xl p-4', sk('h-8 w-14 rounded-full'), sk('mt-2.5 h-3.5 w-24 rounded-full'))));

const slotRow = (withIcon = true) => h('div', 'nca-glass flex w-full items-center gap-4 rounded-3xl p-3.5',
  h('div', 'w-[4.5rem] shrink-0 space-y-2 text-center', sk('mx-auto h-6 w-14 rounded-full'), sk('mx-auto h-2.5 w-8 rounded-full')),
  h('div', 'min-w-0 flex-1 space-y-2',
    h('div', 'flex items-center gap-1.5', sk('size-2.5 rounded-full'), sk('size-2.5 rounded-full'), sk('size-2.5 rounded-full'), sk('size-2.5 rounded-full')),
    sk('h-3.5 w-1/2 rounded-full')),
  withIcon ? sk('size-10 shrink-0 rounded-2xl') : sk('h-9 w-16 shrink-0 rounded-xl'));

const logRow = () => h('div', 'nca-glass flex w-full items-start gap-3.5 rounded-3xl p-3.5',
  sk('mt-0.5 size-10 shrink-0 rounded-2xl'),
  h('div', 'min-w-0 flex-1 space-y-2', sk('h-4 w-1/2 rounded-full'), sk('h-3 w-2/3 rounded-full')),
  sk('h-5 w-16 shrink-0 rounded-full'));

const searchCard = ({ select = false, buttons = 2 } = {}) => h('div', 'nca-glass flex flex-wrap items-center gap-2 rounded-2xl p-2.5',
  sk('h-12 min-w-0 flex-1'),
  select ? sk('h-12 w-28 shrink-0') : null,
  ...times(buttons, () => sk('h-12 w-24 shrink-0')));

const segTabs = (rows = 2) => h('div', 'grid grid-cols-2 gap-1 rounded-2xl bg-slate-100/90 p-1',
  ...times(rows, () => sk('h-11 rounded-xl')));

const card = (...kids) => h('section', 'nca-glass rounded-2xl p-5 sm:p-6', ...kids);

const bottomNav = () => h('nav', 'nca-glass fixed inset-x-3 bottom-[calc(env(safe-area-inset-bottom)+0.75rem)] z-30 flex gap-1 rounded-[26px] p-1.5 lg:hidden',
  ...times(4, () => h('div', 'flex flex-1 flex-col items-center gap-1 rounded-2xl py-2', sk('size-5 rounded-lg'), sk('h-2.5 w-12 rounded-full'))));

/* ---------------- Frames ---------------- */

function staffFrame(title, sub, body) {
  return h('div', 'fixed inset-0 z-[70] overflow-y-auto overscroll-contain bg-mist',
    h('aside', 'fixed inset-y-0 left-0 z-30 hidden w-72 p-4 lg:block',
      h('div', 'nca-glass-deep relative flex h-full flex-col overflow-hidden rounded-[28px] p-4',
        h('div', 'flex items-center gap-3 px-2 py-2',
          sk('size-11 shrink-0 rounded-full !bg-white/20'),
          h('div', 'grid gap-2', sk('h-3.5 w-24 !bg-white/20'), sk('h-2.5 w-14 !bg-white/20'))),
        h('div', 'mt-4 grid gap-1.5', ...times(8, () => sk('h-11 !bg-white/15'))))),
    h('div', 'min-h-dvh lg:pl-72',
      h('header', 'nca-glass sticky top-0 z-20 flex items-center gap-3 border-x-0 border-t-0 px-4 pb-3 pt-[calc(env(safe-area-inset-top)+0.75rem)] lg:hidden',
        sk('size-9 shrink-0 rounded-full'),
        h('h1', 'min-w-0 flex-1 truncate text-lg font-bold', title),
        sk('size-10 shrink-0 rounded-full')),
      h('main', 'mx-auto flex min-h-[calc(100dvh-2rem)] w-full max-w-6xl flex-col px-4 pb-32 pt-5 lg:px-8 lg:pb-12 lg:pt-8',
        h('div', 'mb-5 hidden items-end justify-between gap-4 lg:flex',
          h('div', null,
            h('h1', 'text-3xl font-bold tracking-tight', title),
            sub ? h('p', 'mt-1 text-slate-500', sub) : null)),
        h('div', 'grid gap-5', body),
        bottomNav())));
}

function memberFrame(title, sub, body, { wide = false, subLine = '' } = {}) {
  const width = wide ? 'max-w-5xl' : 'max-w-3xl';
  return h('div', 'fixed inset-0 z-[70] overflow-y-auto overscroll-contain bg-mist',
    h('header', 'nca-glass sticky top-0 z-20 border-x-0 border-t-0 px-4 pb-3 pt-[calc(env(safe-area-inset-top)+0.75rem)]',
      h('div', `mx-auto flex w-full ${width} items-center gap-3`,
        sk('size-10 shrink-0 rounded-full'),
        h('div', 'min-w-0 flex-1',
          h('div', 'truncate text-[15px] font-bold leading-tight', title),
          h('div', 'truncate text-xs text-slate-500', subLine || sub || (BOOT.settings && BOOT.settings.club_name) || 'Nyeri Club')),
        sk('size-11 shrink-0 rounded-full'))),
    h('main', `mx-auto w-full ${width} px-4 pb-28 pt-5 lg:pt-8`, body),
    bottomNav());
}

function guestFrame(body) {
  return h('div', 'fixed inset-0 z-[70] overflow-y-auto overscroll-contain bg-mist',
    h('header', 'mx-auto flex w-full max-w-3xl items-center justify-between gap-3 px-4 pt-[calc(env(safe-area-inset-top)+1rem)]',
      h('div', 'flex items-center gap-3', sk('size-11 shrink-0 rounded-full'), sk('h-4 w-28 rounded-full')),
      sk('h-9 w-20 rounded-xl')),
    h('main', 'mx-auto w-full max-w-3xl px-4 pb-16 pt-6', body));
}

/* ---------------- Page bodies ---------------- */

const BODY = {
  dashboard: () => [
    h('div', 'flex flex-wrap items-center justify-between gap-3',
      sk('h-6 w-40 rounded-full'),
      h('div', 'flex flex-wrap gap-2', sk('h-9 w-32'), sk('h-9 w-28'))),
    statCards(4),
    h('div', 'grid gap-3',
      h('div', 'space-y-1.5', sk('h-6 w-40 rounded-full'), sk('h-3.5 w-56 rounded-full')),
      statCards(4)),
    h('div', 'grid gap-5 lg:grid-cols-[1.35fr_1fr]',
      card(
        h('div', 'mb-3 flex items-center justify-between gap-3', sk('h-5 w-40 rounded-full'), sk('h-4 w-20 rounded-full')),
        h('div', 'grid gap-2', ...times(6, () => h('div', 'flex flex-wrap items-center gap-3 rounded-2xl bg-surface/70 p-3',
          sk('size-9 shrink-0 rounded-full'),
          h('div', 'min-w-0 flex-1 basis-[12rem] space-y-1.5', sk('h-3.5 w-1/2 rounded-full'), sk('h-3 w-2/3 rounded-full')),
          sk('h-5 w-14 shrink-0 rounded-full'))))),
      card(
        h('div', 'mb-3 flex items-center justify-between gap-3', sk('h-5 w-36 rounded-full'), sk('h-4 w-16 rounded-full')),
        h('div', 'grid gap-2', ...times(5, () => h('div', 'flex items-center gap-3 rounded-2xl bg-surface/70 p-3',
          h('div', 'min-w-0 flex-1 space-y-1.5', sk('h-3.5 w-2/3 rounded-full'), sk('h-3 w-1/3 rounded-full')),
          sk('h-5 w-10 shrink-0 rounded-full')))))
    ),
  ],

  desk: () => [
    h('div', 'flex flex-wrap items-center justify-between gap-2',
      h('div', 'space-y-1.5', sk('h-3.5 w-32 rounded-full'), sk('h-7 w-48 rounded-full')),
      h('div', 'flex flex-wrap gap-2', sk('h-9 w-32'), sk('h-9 w-28'), sk('size-11 shrink-0 rounded-xl'))),
    statCards(4),
    h('div', 'grid grid-cols-2 gap-1 rounded-2xl bg-slate-100/90 p-1 sm:max-w-md', sk('h-11 rounded-xl'), sk('h-11 rounded-xl')),
    visitorCards(6),
  ],

  visitors: () => [
    h('div', 'nca-glass flex flex-wrap items-center gap-2 rounded-2xl p-2.5',
      sk('h-12 w-56 rounded-full'), sk('size-11 shrink-0 rounded-xl'), sk('h-1 flex-1'), sk('h-12 w-full shrink-0 sm:w-36')),
    statCards(4),
    h('div', 'flex flex-wrap items-center gap-2',
      h('div', 'flex flex-wrap gap-1.5', ...times(5, () => sk('h-9 w-20 rounded-full'))),
      sk('h-12 min-w-[12rem] flex-1')),
    visitorCards(6),
  ],

  directory: () => [
    h('div', 'nca-glass flex flex-wrap items-center gap-1.5 rounded-2xl p-2.5',
      sk('h-11 flex-1 rounded-2xl sm:w-36 sm:flex-none'),
      sk('h-11 flex-1 rounded-2xl sm:w-36 sm:flex-none')),
    searchCard({ select: true, buttons: 2 }),
    sk('h-3.5 w-20 rounded-full'),
    peopleList(6),
  ],

  accommodation: () => [
    h('div', 'nca-glass flex flex-wrap items-center gap-1.5 rounded-2xl p-2.5',
      sk('h-11 flex-1 rounded-2xl sm:w-32 sm:flex-none'),
      sk('h-11 flex-1 rounded-2xl sm:w-32 sm:flex-none')),
    h('div', 'flex flex-wrap items-center gap-2', sk('h-12 min-w-0 flex-1'), sk('h-12 w-28 shrink-0')),
    peopleList(5),
  ],

  people: () => [
    searchCard({ select: true, buttons: 3 }),
    sk('h-3.5 w-20 rounded-full'),
    peopleList(7),
  ],

  clubs: () => [
    h('div', 'flex flex-wrap items-center gap-2', sk('h-12 min-w-0 flex-1'), sk('h-12 w-28 shrink-0')),
    peopleList(6),
    card(
      h('div', 'mb-3 flex flex-wrap items-center justify-between gap-2', sk('h-6 w-40 rounded-full'),
        h('div', 'flex items-center gap-2', sk('h-9 w-20'), sk('h-9 w-24'))),
      h('div', 'grid gap-1.5', ...times(5, () => h('div', 'flex flex-wrap items-center gap-3 rounded-2xl bg-surface/80 p-3',
        h('div', 'min-w-0 flex-1 space-y-1.5', sk('h-3.5 w-1/2 rounded-full'), sk('h-2.5 w-2/3 rounded-full')),
        sk('h-6 w-16 shrink-0 rounded-full'),
        sk('h-9 w-20 shrink-0 rounded-xl'))))),
  ],

  teeSheet: () => [
    h('div', 'nca-glass flex flex-wrap items-center gap-2 rounded-2xl p-2.5',
      sk('h-12 w-56 rounded-full'), sk('size-11 shrink-0 rounded-xl'), sk('h-9 w-20'), sk('h-9 w-20'), sk('h-9 w-20')),
    h('div', 'flex flex-wrap items-center justify-between gap-2', sk('h-6 w-40 rounded-full'), sk('h-3.5 w-32 rounded-full')),
    h('div', 'grid gap-2.5', ...times(7, () => slotRow(true))),
  ],

  reports: () => [
    h('div', 'nca-glass flex flex-wrap items-end gap-3 rounded-2xl p-4',
      h('div', 'w-full min-w-0 space-y-1.5 sm:min-w-[9rem] sm:flex-1', sk('h-3.5 w-12 rounded-full'), sk('h-12 rounded-xl')),
      h('div', 'w-full min-w-0 space-y-1.5 sm:min-w-[9rem] sm:flex-1', sk('h-3.5 w-8 rounded-full'), sk('h-12 rounded-xl')),
      sk('h-12 w-24 shrink-0 rounded-xl'), sk('h-12 w-32 shrink-0 rounded-xl')),
    statCards(4),
    h('div', 'grid gap-3',
      h('div', 'space-y-1.5', sk('h-6 w-36 rounded-full'), sk('h-3.5 w-48 rounded-full')),
      statCards(4)),
    h('div', 'grid gap-5 lg:grid-cols-[1.3fr_1fr]',
      card(
        h('div', 'mb-3 flex items-center justify-between gap-3', sk('h-5 w-32 rounded-full'), sk('h-3.5 w-28 rounded-full')),
        h('div', 'grid gap-1.5', ...times(8, () => h('div', 'flex items-center gap-3 rounded-xl bg-surface/80 px-3.5 py-2.5',
          sk('h-3.5 w-20 shrink-0 rounded-full'), sk('h-5 w-16 rounded-full'), sk('h-5 w-20 rounded-full'))))),
      h('div', 'grid content-start gap-5',
        card(sk('mb-3 h-5 w-32 rounded-full'),
          h('div', 'grid gap-1.5', ...times(5, () => h('div', 'flex items-center justify-between gap-3 rounded-xl bg-surface/80 px-3.5 py-2.5',
            h('div', 'min-w-0 flex-1 space-y-1.5', sk('h-3.5 w-1/2 rounded-full'), sk('h-2.5 w-1/3 rounded-full')),
            sk('h-5 w-10 shrink-0 rounded-full'))))),
        card(sk('mb-3 h-5 w-32 rounded-full'),
          h('div', 'grid gap-1.5', ...times(4, () => h('div', 'flex items-center justify-between gap-3 rounded-xl bg-surface/80 px-3.5 py-2.5',
            sk('h-3.5 w-1/2 rounded-full'), sk('h-5 w-12 shrink-0 rounded-full'))))))
    ),
  ],

  settings: () => [
    h('div', 'grid gap-5 lg:grid-cols-[14rem_1fr]',
      h('nav', '-mx-4 overflow-x-auto px-4 lg:mx-0 lg:overflow-visible lg:px-0',
        h('div', 'flex gap-1.5 lg:grid', ...times(6, () => sk('h-11 w-32 shrink-0 lg:w-auto')))),
      h('section', 'min-w-0',
        card(
          sk('h-6 w-40 rounded-full'), sk('mt-2 h-3.5 w-2/3 rounded-full'),
          h('div', 'mt-5 grid gap-4 sm:grid-cols-2',
            ...times(4, () => h('div', 'space-y-1.5', sk('h-3.5 w-24 rounded-full'), sk('h-12')))),
          sk('mt-5 h-11 w-full rounded-xl sm:w-36')))),
  ],

  logs: () => [
    h('div', 'nca-glass grid gap-2 rounded-2xl p-2.5 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr]',
      sk('h-12 sm:col-span-2 lg:col-span-1'), sk('h-12'), sk('h-12'), sk('h-12')),
    h('div', 'flex items-center justify-between gap-2 px-1', sk('h-3.5 w-20 rounded-full'), sk('h-9 w-20')),
    h('div', 'grid gap-2.5', ...times(8, logRow)),
  ],

  book: () => [
    h('div', 'grid gap-6 lg:grid-cols-[1fr_22rem]',
      h('section', 'min-w-0 space-y-5',
        h('div', 'grid grid-cols-2 gap-1 rounded-2xl bg-slate-100/90 p-1 lg:hidden', sk('h-11 rounded-xl'), sk('h-11 rounded-xl')),
        h('div', 'flex gap-2 overflow-hidden', ...times(5, () => sk('h-16 w-[4.25rem] shrink-0'))),
        h('div', 'flex items-end justify-between gap-3',
          h('div', 'space-y-1.5', sk('h-6 w-40 rounded-full'), sk('h-3.5 w-48 rounded-full')),
          sk('size-11 shrink-0 rounded-xl')),
        h('div', 'grid gap-2.5', ...times(6, () => slotRow(false)))),
      h('aside', 'min-w-0 space-y-3', sk('h-6 w-36 rounded-full'), sk('h-24'), sk('h-24'))),
  ],

  help: () => [
    h('div', 'nca-glass rounded-2xl p-4', sk('h-12 w-full rounded-xl')),
    h('div', 'flex flex-wrap gap-2', sk('h-11 w-28 rounded-full'), sk('h-11 w-28 rounded-full')),
    h('div', 'grid gap-3 sm:grid-cols-3', ...times(3, () => h('div', 'nca-glass flex items-start gap-3.5 rounded-2xl p-4',
      sk('size-11 shrink-0 rounded-2xl'),
      h('div', 'min-w-0 flex-1 space-y-2', sk('h-4 w-2/3 rounded-full'), sk('h-3 w-full rounded-full'), sk('h-3 w-1/2 rounded-full'))))),
    h('div', 'flex gap-2 overflow-hidden', ...times(5, () => sk('h-10 w-28 shrink-0 rounded-full'))),
    h('div', 'grid gap-8', ...times(2, () => h('section', 'grid gap-2.5',
      h('div', 'flex items-center gap-3', sk('size-10 shrink-0 rounded-2xl'), sk('h-6 w-40 rounded-full')),
      ...times(4, () => h('div', 'nca-glass flex items-center justify-between gap-4 rounded-3xl px-5 py-4',
        sk('h-4 w-2/3 rounded-full'), sk('size-8 shrink-0 rounded-full')))))),
  ],

  home: () => [
    card(sk('h-3.5 w-32 rounded-full'), sk('mt-2 h-8 w-56 rounded-full'), sk('mt-2 h-3.5 w-64 rounded-full')),
    h('section', 'grid grid-cols-2 gap-3', sk('h-[4.5rem] rounded-[26px]'), sk('h-[4.5rem] rounded-[26px]')),
    card(
      h('div', 'flex items-start justify-between gap-3',
        h('div', 'space-y-2', sk('h-3 w-24 rounded-full'), sk('h-12 w-32 rounded-full'), sk('h-3.5 w-40 rounded-full')),
        sk('h-6 w-20 shrink-0 rounded-full')),
      h('div', 'mt-4 flex flex-wrap gap-2', sk('h-9 w-28'), sk('h-9 w-28'))),
    h('section', 'grid gap-3',
      h('div', 'flex items-end justify-between gap-3', sk('h-6 w-32 rounded-full'), sk('h-3.5 w-20 rounded-full')),
      ...times(3, () => h('div', 'nca-glass flex items-center gap-3 p-4',
        h('div', 'min-w-0 flex-1 space-y-2', sk('h-4 w-1/2 rounded-full'), sk('h-3 w-1/3 rounded-full')),
        sk('h-5 w-16 shrink-0 rounded-full')))),
  ],

  myGuests: () => [
    segTabs(2),
    h('div', 'grid gap-2.5', ...times(3, () => h('div', 'nca-glass rounded-2xl p-4',
      h('div', 'flex items-start gap-3',
        h('div', 'min-w-0 flex-1 space-y-2', sk('h-4 w-1/2 rounded-full'), sk('h-3 w-2/3 rounded-full'), sk('h-3 w-1/3 rounded-full')),
        sk('h-5 w-16 shrink-0 rounded-full')),
      sk('mt-3 h-9 w-28')))),
    card(
      h('div', 'flex items-center justify-between gap-3',
        h('div', 'space-y-1.5', sk('h-6 w-32 rounded-full'), sk('h-3.5 w-40 rounded-full')),
        sk('h-9 w-24')),
      h('div', 'mt-4 grid gap-2', ...times(5, () => h('div', 'flex items-center gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3',
        sk('size-9 shrink-0 rounded-full'),
        h('div', 'min-w-0 flex-1 space-y-1.5', sk('h-3.5 w-1/2 rounded-full'), sk('h-3 w-1/3 rounded-full')))))),
  ],

  profile: () => [
    card(
      h('div', 'mb-5 flex items-center justify-between gap-3',
        h('div', 'space-y-1.5', sk('h-6 w-40 rounded-full'), sk('h-3.5 w-24 rounded-full')),
        sk('h-9 w-24')),
      h('div', 'flex items-center gap-4', sk('size-20 shrink-0 rounded-full'),
        h('div', 'grid gap-2', sk('h-9 w-36 rounded-xl'), sk('h-9 w-32 rounded-xl'))),
      h('div', 'mt-5 grid gap-4 sm:grid-cols-2',
        ...times(4, () => h('div', 'space-y-1.5', sk('h-3.5 w-24 rounded-full'), sk('h-12')))),
      h('div', 'mt-5 grid gap-2', sk('h-12 rounded-2xl'), sk('h-12 rounded-2xl')),
      sk('mt-5 h-12 rounded-2xl')),
  ],

  doc: () => [
    sk('h-8 w-56 rounded-full lg:hidden'),
    sk('mt-3 h-4 w-full max-w-2xl rounded-full'), sk('mt-1 h-4 w-2/3 max-w-2xl rounded-full'),
    ...times(2, () => h('section', 'mt-8 grid gap-2',
      sk('mb-1 h-6 w-40 rounded-full'),
      ...times(4, () => h('div', 'nca-glass flex items-center justify-between gap-3 rounded-2xl px-4 py-3.5',
        sk('h-4 w-2/3 rounded-full'), sk('size-4 shrink-0 rounded-full'))))),
  ],

  login: () => h('div', 'grid min-h-dvh w-full place-items-center px-4 py-8',
    h('div', 'grid w-full max-w-4xl items-stretch gap-5 lg:grid-cols-[1.05fr_1fr]',
      h('section', 'nca-glass-deep hidden flex-col justify-between rounded-[30px] p-8 lg:flex',
        h('div', null,
          h('div', 'flex items-center gap-3', sk('size-12 shrink-0 rounded-full !bg-white/20'), sk('h-3.5 w-28 !bg-white/20')),
          h('div', 'mt-10 space-y-2', sk('h-10 w-2/3 !bg-white/20'), sk('h-10 w-1/2 !bg-white/20')),
          h('div', 'mt-5 space-y-2', sk('h-3 w-full max-w-sm !bg-white/15'), sk('h-3 w-2/3 max-w-sm !bg-white/15'))),
        h('div', 'mt-10 grid gap-3', ...times(3, () => h('div', 'flex items-center gap-3', sk('size-9 shrink-0 rounded-xl !bg-white/15'), sk('h-3.5 w-48 !bg-white/15'))))),
      card(
        h('div', 'flex flex-col items-center text-center lg:hidden', sk('size-20 shrink-0 rounded-full'), sk('mt-3 h-6 w-40 rounded-full'), sk('mt-1 h-3.5 w-48 rounded-full')),
        h('div', 'mt-5 hidden space-y-2 lg:block', sk('h-3 w-24 rounded-full'), sk('h-7 w-32 rounded-full'), sk('h-3.5 w-56 rounded-full')),
        h('div', 'mt-6 grid gap-4',
          h('div', 'space-y-1.5', sk('h-3.5 w-20 rounded-full'), sk('h-12')),
          h('div', 'space-y-1.5', sk('h-3.5 w-24 rounded-full'), sk('h-12')),
          sk('h-12 w-full rounded-xl')),
        sk('mt-4 h-3.5 w-40 rounded-full')))),

  offline: () => h('div', 'grid min-h-dvh place-items-center p-4',
    h('div', 'nca-glass w-full max-w-sm rounded-2xl p-5 text-center sm:p-6',
      sk('mx-auto size-16 rounded-full'), sk('mx-auto mt-4 h-6 w-40 rounded-full'),
      sk('mx-auto mt-3 h-3.5 w-full rounded-full'), sk('mx-auto mt-1.5 h-3.5 w-2/3 rounded-full'),
      sk('mt-6 h-11 w-full rounded-xl'))),
};

/* ---------------- Routes ---------------- */

const STAFF = {
  '/dashboard': ['Dashboard', 'The course and the gate, together', 'dashboard'],
  '/desk': ['Today', 'Visitors and flights for today', 'desk'],
  '/visitors': ['Front desk', 'Sign guests in and out', 'visitors'],
  '/tee-sheet': ['Tee sheet', 'Book, move and manage flights', 'teeSheet'],
  '/guests': ['Guests', 'People who visit the club', 'directory'],
  '/suppliers': ['Suppliers', 'Deliveries, repairs and services', 'directory'],
  '/accommodation': ['Accommodation', 'Rooms and overnight guests', 'accommodation'],
  '/reciprocal': ['Reciprocal Members', 'Visitors from other clubs. Register a member and a visit.', 'directory'],
  '/clubs': ['Clubs', 'Reciprocating clubs and their members', 'clubs'],
  '/members': ['Members', 'People who book and sign in', 'people'],
  '/team': ['Staff', 'Reception, gate, golf admin, club admin and the general manager. The chairman is a member, set on the Members page.', 'people'],
  '/reports': ['Reports', 'Who came, and when', 'reports'],
  '/settings': ['Settings', 'Slot times, rules, messages and security', 'settings'],
  '/sms-logs': ['SMS logs', 'Every message the system sent, skipped or failed to send', 'logs'],
  '/audit-logs': ['Audit log', 'Everything that happens in the system', 'logs'],
  '/book': ['Book for myself', 'Pick a day and a slot, the same way members do.', 'book'],
  '/help': ['Help', 'Guides and answers for the club app', 'help'],
  '/profile': ['Profile', 'Your details and how we reach you', 'profile'],
  '/privacy': ['Privacy policy', '', 'doc'],
  '/terms': ['Terms of use', '', 'doc'],
};

const MEMBER = {
  '/home': ['Home', 'Your tee times and your guests', 'home'],
  '/my-guests': ['My guests', 'People you bring to the club', 'myGuests'],
  '/book': ['Book', 'Tee times · Nyeri Club', 'book'],
  '/profile': ['Profile', 'Your details and how we reach you', 'profile'],
  '/help': ['Help', 'Guides and answers for the club app', 'help'],
  '/privacy': ['Privacy policy', '', 'doc'],
  '/terms': ['Terms of use', '', 'doc'],
};

function buildOverlay(rel) {
  const role = BOOT.user ? BOOT.user.role : 'guest';
  if (rel === '/login') return guestFrame(BODY.login());
  if (rel === '/offline') return BODY.offline();

  if (role === 'staff' && STAFF[rel]) {
    const [title, sub, key] = STAFF[rel];
    return staffFrame(title, sub, BODY[key]());
  }
  if (role === 'member' && MEMBER[rel]) {
    const [title, sub, key] = MEMBER[rel];
    if (rel === '/book') {
      const first = (BOOT.user && (BOOT.user.first || BOOT.user.name)) || '';
      return memberFrame('Hi, ' + first, '', BODY.book(), { wide: true, subLine: 'Tee times · ' + ((BOOT.settings && BOOT.settings.club_name) || 'Nyeri Club') });
    }
    return memberFrame(title, sub, BODY[key]());
  }
  if ((rel === '/privacy' || rel === '/terms') && role === 'guest') {
    const title = rel === '/privacy' ? 'Privacy policy' : 'Terms of use';
    return guestFrame([h('h1', 'text-3xl font-bold tracking-tight', title), h('div', 'grid gap-5', BODY.doc())]);
  }
  return null;
}

/** Short relative path, without the install folder. */
function relativePath(pathname) {
  let base = '';
  try { base = new URL(BOOT.home || '/', location.origin).pathname.replace(/\/+$/, ''); } catch { /* keep root */ }
  let p = pathname;
  if (base && (p === base || p.startsWith(base + '/'))) p = p.slice(base.length);
  return p.replace(/\/+$/, '') || '/';
}

export function initPageLoader() {
  const ID = 'nca-nav-loader';
  const clear = () => { const el = document.getElementById(ID); if (el) el.remove(); };
  window.addEventListener('pageshow', clear);
  window.addEventListener('popstate', clear);
  document.addEventListener('click', (e) => {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    if (navigator.onLine === false) return;
    const a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
    if (!a || a.target || a.hasAttribute('download') || a.hasAttribute('data-no-loader')) return;
    let url;
    try { url = new URL(a.href, location.href); } catch { return; }
    if (url.origin !== location.origin) return;
    const rel = relativePath(url.pathname);
    if (rel === relativePath(location.pathname)) return;
    const overlay = buildOverlay(rel);
    if (!overlay) return;
    clear();
    const wrap = document.createElement('div');
    wrap.id = ID;
    wrap.setAttribute('aria-hidden', 'true');
    wrap.appendChild(overlay);
    document.body.appendChild(wrap);
  });
}
