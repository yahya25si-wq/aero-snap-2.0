import { geometry, renderBase, renderCell, renderFull, drawStickers, mergeColor, samplePhoto, loadImage, svgToDataUrl, PAINTER_PAD, clamp, contrastText } from './render.js';
import { Camera, describeCameraError } from './camera.js';
import { addPhoto, listPhotos, removePhoto } from './store.js';
import { $, $$, el, toast, openModal, closeModal, wireModals, LOCK_SVG, TIER_LABEL, TIER_RANK, t } from './ui.js';

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
const DEF_XF = () => ({ zoom: 1, px: 0, py: 0, rot: 0, flip: false });
const QUALITIES = [{ key: 'standard', label: t('q_standard'), scale: 1, rank: 0 }, { key: 'high', label: t('q_high'), scale: 1.5, rank: 1 }, { key: 'ultra', label: t('q_ultra'), scale: 2, rank: 2 }];
const ALL = t('all');
const pad2 = (n) => String(n).padStart(2, '0');

export async function initStudio(root) {
  const cfg = { ...root.dataset };
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
  const api = async (url, opts = {}) => {
    const res = await fetch(url, { credentials: 'same-origin', ...opts, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf || '', 'X-Requested-With': 'XMLHttpRequest', ...(opts.json ? { 'Content-Type': 'application/json' } : {}), ...(opts.headers || {}) }, body: opts.json ? JSON.stringify(opts.json) : opts.body });
    let data = null; try { data = await res.json(); } catch { /* empty body */ }
    return { ok: res.ok, status: res.status, data };
  };

  /* ---------- catalog ---------- */
  let cat;
  try { const r = await api(cfg.catalogUrl); if (!r.ok) throw new Error(); cat = r.data; }
  catch { root.querySelector('#studioLoading')?.remove(); $('#studioError').hidden = false; $('#studioRetry').onclick = () => location.reload(); return; }
  $('#studioLoading')?.remove(); $('#studioApp').hidden = false;
  const rank = cat.rank, feature = (k) => (cat.features[k] ?? 0), featureLocked = (k) => rank < feature(k);
  $('#tierBadge').textContent = t('plan_badge', { tier: TIER_LABEL[rank] });
  const by = (arr, slug) => arr.find((x) => x.slug === slug);
  const firstOpen = (arr) => arr.find((x) => !x.locked) || arr[0];

  /* ---------- state ---------- */
  const today = new Date(), dateText = `${today.getDate()} ${today.toLocaleString('id-ID', { month: 'short' })} ${today.getFullYear()}`;
  const S = {
    layoutSlug: firstOpen(cat.layouts.filter((l) => l.slug === '4-grid')).slug, frameSlug: (by(cat.frames, 'blue-classic') || firstOpen(cat.frames)).slug, filterSlug: 'original',
    gap: 16, pad: 40, radius: 0, frameT: null, colors: { bg: null, ac: null }, adjust: { b: 0, c: 0, s: 0, e: 0, t: 0 },
    caption: '', showDate: false, stickers: [], sel: -1, selSlot: 0, xf: [], photos: [], ver: 0,
    timer: 3, mirror: true, running: false, cancel: false, res: 'auto', tab: 'layout',
  };
  const imgs = new Map();                     // sticker slug -> HTMLImageElement
  const layout = () => by(cat.layouts, S.layoutSlug), frame = () => by(cat.frames, S.frameSlug), filt = () => by(cat.filters, S.filterSlug);
  const count = () => layout().config.cells.length;

  /* ---------- history ---------- */
  const hist = { stack: [], i: -1 };
  const snap = () => JSON.stringify({ l: S.layoutSlug, f: S.frameSlug, fl: S.filterSlug, g: S.gap, p: S.pad, r: S.radius, t: S.frameT, c: S.colors, a: S.adjust, cap: S.caption, d: S.showDate, st: S.stickers.map(({ slug, x, y, size, rot }) => ({ slug, x, y, size, rot })), xf: S.xf });
  function commit() { const s = snap(); if (hist.stack[hist.i] === s) return; hist.stack = hist.stack.slice(0, hist.i + 1); hist.stack.push(s); if (hist.stack.length > 80) hist.stack.shift(); hist.i = hist.stack.length - 1; syncHistoryButtons(); }
  async function restore(json) {
    const o = JSON.parse(json);
    Object.assign(S, { layoutSlug: o.l, frameSlug: o.f, filterSlug: o.fl, gap: o.g, pad: o.p, radius: o.r, frameT: o.t, colors: o.c, adjust: o.a, caption: o.cap, showDate: o.d, xf: o.xf });
    await Promise.all(o.st.map((s) => stickerImage(s.slug)));
    S.stickers = o.st.map((s) => ({ ...s })); S.sel = -1;
    await ensureFrameImage(); syncControls(); markSelections(); schedule();
  }
  const undo = () => { if (hist.i > 0) restore(hist.stack[--hist.i]).then(syncHistoryButtons); };
  const redo = () => { if (hist.i < hist.stack.length - 1) restore(hist.stack[++hist.i]).then(syncHistoryButtons); };
  function syncHistoryButtons() { $('#btnUndo').disabled = hist.i <= 0; $('#btnRedo').disabled = hist.i >= hist.stack.length - 1; }

  /* ---------- locks ---------- */
  function lockPrompt(tierSlug, what) {
    const tier = t('tier_' + tierSlug);
    $('#lockTitle').textContent = t('lock_title', { what, tier });
    $('#lockText').textContent = t(cfg.auth === '1' ? 'lock_text_auth' : 'lock_text_guest', { what: what.toLowerCase(), tier });
    const cta = $('#lockCta'); cta.href = cfg.auth === '1' ? cfg.packagesUrl : cfg.registerUrl; cta.textContent = t(cfg.auth === '1' ? 'lock_cta_auth' : 'lock_cta_guest');
    openModal($('#lockModal'));
  }
  const gate = (item, what) => { if (item.locked) { lockPrompt(item.tier, what || item.name); return false; } return true; };
  const gateFeature = (key, what) => { if (featureLocked(key)) { lockPrompt(['free', 'pro', 'premium'][feature(key)], what); return false; } return true; };

  /* ---------- stickers / frame images ---------- */
  async function stickerImage(slug) {
    if (imgs.has(slug)) return imgs.get(slug);
    const item = by(cat.stickers, slug); if (!item?.svg) return null;
    const img = await loadImage(svgToDataUrl(item.svg)); imgs.set(slug, img); return img;
  }
  async function ensureFrameImage() { const f = frame(); if (f.painter === 'image' && !f._img) f._img = await loadImage(f.config.src).catch(() => null); }

  /* ---------- render state & paint ---------- */
  const xfAt = (i) => S.xf[i] || (S.xf[i] = DEF_XF());
  const adjustNorm = () => ({ b: S.adjust.b / 100, c: S.adjust.c / 100, s: S.adjust.s / 100, e: S.adjust.e / 100, t: S.adjust.t / 100 });
  function renderState() {
    const f = frame(), lay = layout().config;
    return {
      layout: lay, frame: { slug: f.slug, painter: f.painter, colors: f.config.colors, t: S.frameT ?? f.config.t, img: f._img },
      gap: S.gap, pad: S.pad, radius: S.radius, colors: S.colors, filter: filt().config || {}, adjust: adjustNorm(),
      slots: lay.cells.map((_, i) => ({ ...xfAt(i), img: S.photos[i] || null })),
      caption: S.caption, dateText: S.showDate ? dateText : '',
      stickers: S.stickers.map((s) => ({ ...s, img: imgs.get(s.slug) })),
    };
  }
  const canvas = $('#previewCanvas'), cctx = canvas.getContext('2d');
  let base = { key: '', canvas: null }, raf = 0;
  const schedule = () => { if (!raf) raf = requestAnimationFrame(() => { raf = 0; paint(); }); };
  function paint() {
    const st = renderState(), text = !!(st.caption || st.dateText), geo = geometry(st.layout, { gap: st.gap, pad: st.pad, text });
    const scale = Math.min(1, 1100 / Math.max(geo.W, geo.H));
    const key = JSON.stringify([S.layoutSlug, S.frameSlug, S.frameT, S.gap, S.pad, S.radius, S.colors, S.filterSlug, S.adjust, st.caption, st.dateText, S.ver, S.xf, scale, !!frame()._img]);
    if (key !== base.key) { base = { key, canvas: renderBase(st, scale) }; }
    const b = base.canvas;
    if (canvas.width !== b.width || canvas.height !== b.height) { canvas.width = b.width; canvas.height = b.height; }
    cctx.clearRect(0, 0, b.width, b.height); cctx.drawImage(b, 0, 0); drawStickers(cctx, st.stickers, b.width, b.height);
    S.geo = geo; updateOverlay(); fitGuide();
    const filled = Math.min(count(), S.photos.filter(Boolean).length);
    $('#progressText').textContent = filled === count() ? t('progress_all', { n: count() }) : t('progress_n', { a: filled, n: count() });
    $('#btnExport').disabled = filled < count();
    $('#btnRetake').disabled = !S.photos[S.selSlot] || S.running;
    $('#btnRetakeAll').disabled = !S.photos.some(Boolean) || S.running;
  }

  /* ---------- overlay: slot outline + sticker selection ---------- */
  const overlay = $('#stickerOverlay'), selBox = $('#selBox'), slotBox = $('#slotOutline');
  function updateOverlay() {
    if (!S.geo) return; const { W, H, rects } = S.geo, r = overlay.getBoundingClientRect(), kx = r.width / W, ky = r.height / H;
    const sr = rects[S.selSlot]; slotBox.hidden = !(S.tab === 'adjust' && sr);
    if (sr) Object.assign(slotBox.style, { left: sr.x * kx + 'px', top: sr.y * ky + 'px', width: sr.w * kx + 'px', height: sr.h * ky + 'px' });
    const s = S.stickers[S.sel]; selBox.hidden = !s;
    if (s) { const img = imgs.get(s.slug), w = s.size * W * kx, h = w * ((img?.naturalHeight || 1) / (img?.naturalWidth || 1)); Object.assign(selBox.style, { left: s.x * r.width - w / 2 + 'px', top: s.y * r.height - h / 2 + 'px', width: w + 'px', height: h + 'px', transform: `rotate(${s.rot || 0}rad)` }); }
    $('#stickerActions').classList.toggle('is-disabled', !s);
    $$('#stickerActions button').forEach((b) => (b.disabled = !s));
  }
  const toNorm = (e) => { const r = overlay.getBoundingClientRect(); return { x: (e.clientX - r.left) / r.width, y: (e.clientY - r.top) / r.height, r }; };
  function hitSticker(p) {
    const { W, H } = S.geo;
    for (let i = S.stickers.length - 1; i >= 0; i--) {
      const s = S.stickers[i], img = imgs.get(s.slug); if (!img) continue;
      const w = s.size * W, h = w * (img.naturalHeight / img.naturalWidth), dx = (p.x - s.x) * W, dy = (p.y - s.y) * H, a = -(s.rot || 0);
      const lx = dx * Math.cos(a) - dy * Math.sin(a), ly = dx * Math.sin(a) + dy * Math.cos(a);
      if (Math.abs(lx) <= w / 2 && Math.abs(ly) <= h / 2) return i;
    }
    return -1;
  }
  function drag(e, onMove) {
    e.preventDefault(); const move = (ev) => { onMove(toNorm(ev)); schedule(); };
    const end = () => { window.removeEventListener('pointermove', move); window.removeEventListener('pointerup', end); window.removeEventListener('pointercancel', end); commit(); };
    window.addEventListener('pointermove', move); window.addEventListener('pointerup', end); window.addEventListener('pointercancel', end);
  }
  overlay.addEventListener('pointerdown', (e) => {
    if (e.target.closest('[data-handle]')) return;
    const p = toNorm(e), i = hitSticker(p);
    if (i >= 0) { S.sel = i; const s = S.stickers[i], ox = s.x - p.x, oy = s.y - p.y; schedule(); overlay.focus({ preventScroll: true }); drag(e, (q) => { s.x = clamp(q.x + ox, 0, 1); s.y = clamp(q.y + oy, 0, 1); }); return; }
    S.sel = -1;
    const { W, H, rects } = S.geo, px = p.x * W, py = p.y * H, k = rects.findIndex((r) => px >= r.x && px <= r.x + r.w && py >= r.y && py <= r.y + r.h);
    if (k >= 0) { S.selSlot = k; buildSlotChips(); syncControls(); }
    schedule();
  });
  selBox.addEventListener('pointerdown', (e) => {
    const h = e.target.closest('[data-handle]')?.dataset.handle, s = S.stickers[S.sel]; if (!s) return;
    if (h === 'delete') { e.preventDefault(); removeSticker(); return; }
    const c = toNorm(e), cx = s.x * c.r.width, cy = s.y * c.r.height;
    if (h === 'resize') { const d0 = Math.hypot(e.clientX - c.r.left - cx, e.clientY - c.r.top - cy), s0 = s.size; drag(e, (q) => { s.size = clamp(s0 * (Math.hypot(q.x * q.r.width - cx, q.y * q.r.height - cy) / d0), 0.05, 0.9); }); }
    else if (h === 'rotate') drag(e, (q) => { s.rot = Math.atan2(q.y * q.r.height - cy, q.x * q.r.width - cx) + Math.PI / 2; });
    else { const ox = s.x - c.x, oy = s.y - c.y; drag(e, (q) => { s.x = clamp(q.x + ox, 0, 1); s.y = clamp(q.y + oy, 0, 1); }); }
  });
  overlay.addEventListener('keydown', (e) => {
    const s = S.stickers[S.sel]; if (!s) return; const st = e.shiftKey ? 0.02 : 0.005;
    if (e.key === 'Delete' || e.key === 'Backspace') { e.preventDefault(); removeSticker(); }
    else if (e.key.startsWith('Arrow')) { e.preventDefault(); s.x = clamp(s.x + (e.key === 'ArrowRight' ? st : e.key === 'ArrowLeft' ? -st : 0), 0, 1); s.y = clamp(s.y + (e.key === 'ArrowDown' ? st : e.key === 'ArrowUp' ? -st : 0), 0, 1); schedule(); }
    else if (e.key === ']') { layer(1); } else if (e.key === '[') { layer(-1); }
  });
  window.addEventListener('resize', schedule);
  new ResizeObserver(schedule).observe(canvas);
  function removeSticker() { if (S.sel < 0) return; S.stickers.splice(S.sel, 1); S.sel = -1; commit(); schedule(); }
  function layer(d) { const i = S.sel, j = i + d; if (i < 0 || j < 0 || j >= S.stickers.length) return; [S.stickers[i], S.stickers[j]] = [S.stickers[j], S.stickers[i]]; S.sel = j; commit(); schedule(); }
  $('#stickerFront').onclick = () => layer(1); $('#stickerBack').onclick = () => layer(-1); $('#stickerDelete').onclick = removeSticker;
  $('#stickerDup').onclick = () => { const s = S.stickers[S.sel]; if (!s) return; S.stickers.push({ ...s, x: clamp(s.x + 0.05, 0, 1), y: clamp(s.y + 0.05, 0, 1) }); S.sel = S.stickers.length - 1; commit(); schedule(); };

  /* ---------- panels ---------- */
  const tabs = $$('#toolTabs [data-tab]'), panels = $$('[data-panel]');
  function setTab(name) {
    S.tab = name;
    tabs.forEach((t) => { const on = t.dataset.tab === name; t.setAttribute('aria-selected', on); t.tabIndex = on ? 0 : -1; });
    panels.forEach((p) => (p.hidden = p.dataset.panel !== name));
    if (name === 'frame') buildFrameThumbs(); if (name === 'filter') buildFilterThumbs(); if (name === 'gallery') refreshGallery();
    schedule();
  }
  tabs.forEach((t) => t.addEventListener('click', () => setTab(t.dataset.tab)));
  $('#toolTabs').addEventListener('keydown', (e) => { if (!['ArrowRight', 'ArrowLeft'].includes(e.key)) return; const i = tabs.findIndex((t) => t.dataset.tab === S.tab), n = tabs[(i + (e.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length]; n.focus(); setTab(n.dataset.tab); });

  const badge = (item) => (item.locked ? el('span', { class: 'lock-chip', title: t('locked_tier', { tier: TIER_LABEL[TIER_RANK[item.tier]] }) }) : null);
  const withLock = (btn, item) => { if (item.locked) { btn.classList.add('is-locked'); const c = el('span', { class: 'lock-chip' }); c.innerHTML = LOCK_SVG + `<span>${TIER_LABEL[TIER_RANK[item.tier]]}</span>`; btn.append(c); } else if (item.tier !== 'free') { const c = el('span', { class: 'tier-dot', title: t('included') }); btn.append(c); } return btn; };
  function markSelections() {
    $$('#layoutGrid [data-slug]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.slug === S.layoutSlug));
    $$('#frameGrid [data-slug]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.slug === S.frameSlug));
    $$('#filterGrid [data-slug]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.slug === S.filterSlug));
    $('#layoutLabel').textContent = layout().name; $('#filterLabel').textContent = filt().name;
  }

  // Layout
  function layoutThumb(l) {
    const g = geometry(l.config, { gap: l.config.gap, pad: l.config.pad, text: false }), k = 84 / Math.max(g.W, g.H);
    const rects = g.rects.map((r) => `<rect x="${r.x * k}" y="${r.y * k}" width="${r.w * k}" height="${r.h * k}" rx="2" fill="currentColor" opacity=".55"/>`).join('');
    const d = el('span', { class: 'layout-thumb' }); d.innerHTML = `<svg viewBox="0 0 ${g.W * k} ${g.H * k}" width="${g.W * k}" height="${g.H * k}" aria-hidden="true"><rect width="${g.W * k}" height="${g.H * k}" rx="4" fill="#fff"/>${rects}</svg>`; return d;
  }
  cat.layouts.forEach((l) => $('#layoutGrid').append(withLock(el('button', { type: 'button', class: 'tile', 'data-slug': l.slug, 'aria-pressed': 'false', onclick: () => chooseLayout(l.slug) }, layoutThumb(l), el('span', { class: 'tile-title' }, l.name), el('span', { class: 'tile-sub' }, t('photos_n', { n: l.config.cells.length }))), l)));
  function chooseLayout(slug) {
    const l = by(cat.layouts, slug); if (!gate(l, t('this_layout'))) return;
    S.layoutSlug = slug; S.gap = l.config.gap; S.pad = Math.max(l.config.pad, PAINTER_PAD[frame().painter] || 0);
    S.selSlot = 0; S.sel = -1; S.xf = []; buildSlotChips(); syncControls(); markSelections(); commit(); schedule();
  }

  // Frames
  let frameCat = ALL; const frameCats = [ALL, ...new Set(cat.frames.map((f) => f.category))];
  const chips = (host, list, get, set) => { host.replaceChildren(...list.map((c) => el('button', { type: 'button', class: 'chip', 'aria-pressed': get() === c, onclick: () => { set(c); chips(host, list, get, set); } }, c))); };
  function renderFrameCats() { chips($('#frameCats'), frameCats, () => frameCat, (c) => { frameCat = c; buildFrameGrid(); }); }
  function frameThumb(f) {
    const c = document.createElement('canvas');
    if (f.locked) { c.width = 160; c.height = 112; const x = c.getContext('2d'), g = x.createLinearGradient(0, 0, 160, 112); const [a, b] = f.swatch || ['#EAF4FF', '#8DBCE5']; g.addColorStop(0, a); g.addColorStop(1, b); x.fillStyle = g; x.fillRect(0, 0, 160, 112); x.fillStyle = 'rgba(255,255,255,.7)'; x.fillRect(30, 22, 44, 68); x.fillRect(86, 22, 44, 68); return c; }
    const lay = { cols: 2, rows: 1, unit: [270, 360], cells: [[0, 0, 1, 1], [1, 0, 1, 1]], footer: 0 };
    const st = { layout: lay, frame: { slug: f.slug, painter: f.painter, colors: f.config.colors, t: f.config.t, img: f._img }, gap: 12, pad: Math.max(40, PAINTER_PAD[f.painter] || 0), radius: 0, colors: {}, filter: {}, adjust: {}, slots: [{ img: samplePhoto(0, 270, 360) }, { img: samplePhoto(1, 270, 360) }], caption: '', dateText: '', stickers: [] };
    return renderBase(st, 0.32);
  }
  function buildFrameGrid() {
    const grid = $('#frameGrid'); grid.replaceChildren();
    cat.frames.filter((f) => frameCat === ALL || f.category === frameCat).forEach((f) => {
      const b = withLock(el('button', { type: 'button', class: 'tile tile-frame', 'data-slug': f.slug, 'aria-pressed': f.slug === S.frameSlug, onclick: () => chooseFrame(f.slug) }, el('span', { class: 'tile-title' }, f.name)), f);
      b.prepend(el('span', { class: 'tile-canvas', 'data-thumb': f.slug })); grid.append(b);
    });
    buildFrameThumbs();
  }
  let thumbJob = 0;
  async function buildFrameThumbs() {
    if (S.tab !== 'frame') return; const job = ++thumbJob;
    for (const host of $$('#frameGrid [data-thumb]')) {
      if (job !== thumbJob) return; if (host.firstChild) continue;
      const f = by(cat.frames, host.dataset.thumb); if (f.painter === 'image' && !f.locked && !f._img) f._img = await loadImage(f.config.src).catch(() => null);
      host.append(frameThumb(f)); await sleep(0);
    }
  }
  async function chooseFrame(slug) {
    const f = by(cat.frames, slug); if (!gate(f, t('this_frame'))) return;
    S.frameSlug = slug; S.colors = { bg: null, ac: null }; S.frameT = null; S.pad = Math.max(layout().config.pad, PAINTER_PAD[f.painter] || 0);
    await ensureFrameImage(); syncControls(); markSelections(); commit(); schedule();
  }

  // Stickers
  let stickerCat = ALL; const stickerCats = [ALL, ...new Set(cat.stickers.map((s) => s.category))];
  function renderStickerCats() { chips($('#stickerCats'), stickerCats, () => stickerCat, (c) => { stickerCat = c; buildStickerGrid(); }); }
  function buildStickerGrid() {
    const grid = $('#stickerGrid'); grid.replaceChildren();
    cat.stickers.filter((s) => stickerCat === ALL || s.category === stickerCat).forEach((s) => {
      const inner = s.svg ? el('img', { src: svgToDataUrl(s.svg), alt: '', loading: 'lazy', width: 56, height: 56 }) : el('span', { class: 'sticker-ghost' });
      grid.append(withLock(el('button', { type: 'button', class: 'tile tile-sticker', title: s.name, 'aria-label': t('add_sticker', { name: s.name }), onclick: () => addSticker(s) }, inner), s));
    });
  }
  async function addSticker(s) {
    if (!gate(s, s.name)) return; const img = await stickerImage(s.slug); if (!img) return;
    const j = (Math.random() - 0.5) * 0.12; S.stickers.push({ slug: s.slug, x: 0.5 + j, y: 0.5 + j, size: 0.22, rot: 0 }); S.sel = S.stickers.length - 1; commit(); schedule(); overlay.focus({ preventScroll: true });
  }

  // Filters
  function buildFilterThumbs() {
    const grid = $('#filterGrid'); if (grid.childElementCount) return;
    const sample = samplePhoto(2, 180, 240);
    cat.filters.forEach((f) => {
      const c = renderCell(sample, 90, 120, DEF_XF(), mergeColor(f.locked ? {} : f.config, {}), 9);
      grid.append(withLock(el('button', { type: 'button', class: 'tile tile-filter', 'data-slug': f.slug, 'aria-pressed': f.slug === S.filterSlug, onclick: () => chooseFilter(f.slug) }, el('span', { class: 'tile-canvas' }, c), el('span', { class: 'tile-title' }, f.name)), f));
    });
  }
  function chooseFilter(slug) { const f = by(cat.filters, slug); if (!gate(f, t('filter_of', { name: f.name }))) return; S.filterSlug = slug; markSelections(); commit(); schedule(); }

  // Adjust + frame customisation controls
  const ranges = { b: ['brightness', 'Brightness'], c: ['contrast', 'Contrast'], s: ['saturation', 'Saturation'], e: ['exposure', 'Exposure'], t: ['temperature', 'Temperature'] };
  $$('[data-adjust]').forEach((inp) => {
    const k = inp.dataset.adjust, [fk] = ranges[k], label = inp.closest('.field').querySelector('label').textContent; if (featureLocked(fk)) inp.closest('.field').classList.add('is-locked');
    inp.addEventListener('input', () => { if (featureLocked(fk)) { inp.value = 0; return; } S.adjust[k] = +inp.value; inp.closest('.field').querySelector('output').textContent = inp.value; schedule(); });
    inp.addEventListener('change', () => commit());
    inp.addEventListener('pointerdown', (e) => { if (featureLocked(fk)) { e.preventDefault(); gateFeature(fk, label); } });
  });
  const bindRange = (id, key, feat, _l, after) => { const inp = $(id); const label = inp.closest('.field').querySelector('label').textContent; if (featureLocked(feat)) inp.closest('.field').classList.add('is-locked');
    inp.addEventListener('pointerdown', (e) => { if (featureLocked(feat)) { e.preventDefault(); gateFeature(feat, label); } });
    inp.addEventListener('input', () => { if (featureLocked(feat)) return; S[key] = +inp.value; inp.closest('.field').querySelector('output').textContent = inp.value; after?.(); schedule(); });
    inp.addEventListener('change', commit); };
  bindRange('#gapRange', 'gap', 'spacing', null); bindRange('#padRange', 'pad', 'spacing', null);
  bindRange('#radiusRange', 'radius', 'radius', null); bindRange('#frameThickness', 'frameT', 'frame_thickness', null);
  $('#frameBg').addEventListener('input', (e) => { S.colors.bg = e.target.value; schedule(); }); $('#frameBg').addEventListener('change', commit);
  $('#frameAccent').addEventListener('input', (e) => { S.colors.ac = e.target.value; schedule(); }); $('#frameAccent').addEventListener('change', commit);
  $('#frameReset').onclick = () => { S.colors = { bg: null, ac: null }; S.frameT = null; syncControls(); commit(); schedule(); };

  const xfRange = (id, key, feat, _l) => { const inp = $(id); const label = inp.closest('.field').querySelector('label').textContent; inp.addEventListener('pointerdown', (e) => { if (featureLocked(feat)) { e.preventDefault(); gateFeature(feat, label); } });
    inp.addEventListener('input', () => { if (featureLocked(feat)) return; xfAt(S.selSlot)[key] = +inp.value; inp.closest('.field').querySelector('output').textContent = inp.value; schedule(); }); inp.addEventListener('change', commit); if (featureLocked(feat)) inp.closest('.field').classList.add('is-locked'); };
  xfRange('#zoomRange', 'zoom', 'zoom', 'Zoom'); xfRange('#panX', 'px', 'pan', 'Crop & reposition'); xfRange('#panY', 'py', 'pan', 'Crop & reposition');
  $('#rotateBtn').onclick = () => { const x = xfAt(S.selSlot); x.rot = (x.rot + 1) % 4; commit(); schedule(); };
  $('#flipBtn').onclick = () => { const x = xfAt(S.selSlot); x.flip = !x.flip; commit(); schedule(); };
  $('#adjustReset').onclick = () => { S.adjust = { b: 0, c: 0, s: 0, e: 0, t: 0 }; S.xf = []; syncControls(); commit(); schedule(); };
  function buildSlotChips() { $('#slotChips').replaceChildren(...Array.from({ length: count() }, (_, i) => el('button', { type: 'button', class: 'chip', 'aria-pressed': i === S.selSlot, onclick: () => { S.selSlot = i; buildSlotChips(); syncControls(); schedule(); } }, t('photo_n', { n: i + 1 })))); }
  function syncControls() {
    $$('[data-adjust]').forEach((i) => { i.value = S.adjust[i.dataset.adjust]; i.closest('.field').querySelector('output').textContent = i.value; });
    const set = (id, v) => { const i = $(id); i.value = v; i.closest('.field').querySelector('output').textContent = Math.round(v * 100) / 100; };
    set('#gapRange', S.gap); set('#padRange', S.pad); set('#radiusRange', S.radius); set('#frameThickness', S.frameT ?? frame().config.t);
    const x = xfAt(S.selSlot); set('#zoomRange', x.zoom); set('#panX', x.px); set('#panY', x.py);
    const f = frame(); $('#frameBg').value = S.colors.bg || f.config?.colors?.[0] || '#FFFFFF'; $('#frameAccent').value = S.colors.ac || f.config?.colors?.[1] || '#326FA6';
    $('#captionInput').value = S.caption; $('#dateToggle').checked = S.showDate;
  }
  $('#captionInput').addEventListener('input', (e) => { S.caption = e.target.value.slice(0, 40); schedule(); }); $('#captionInput').addEventListener('change', commit);
  $('#dateToggle').addEventListener('change', (e) => { S.showDate = e.target.checked; commit(); schedule(); });

  /* ---------- camera + session ---------- */
  const video = $('#cameraVideo'), cam = new Camera(video), card = $('#cameraCard');
  function fitGuide() {
    const g = $('#cropGuide'); if (!cam.active || !S.geo || !video.videoWidth) { g.hidden = true; return; }
    const r = S.geo.rects[S.selSlot] || S.geo.rects[0], sa = r.w / r.h, va = video.videoWidth / video.videoHeight;
    g.hidden = false; g.style.width = (sa > va ? 100 : (sa / va) * 100) + '%'; g.style.height = (sa > va ? (va / sa) * 100 : 100) + '%';
  }
  const setCamUI = (on) => { video.hidden = !on; $('#cameraIdle').hidden = on; $('#btnStart').hidden = on; $('#btnStop').hidden = !on; $('#btnShoot').disabled = !on || S.running; $('#btnSwitch').hidden = !on || cam.devices.length < 2; $('#liveBadge').hidden = !on; card.classList.toggle('is-live', on); };
  function showCamError(err) { const d = describeCameraError(err); $('#cameraErrorTitle').textContent = d.title; $('#cameraErrorText').textContent = d.message; $('#cameraError').hidden = false; toast(d.title, 'error'); }
  async function startCamera() {
    $('#cameraError').hidden = true; $('#btnStart').disabled = true;
    try { const dim = await cam.start({ resolution: S.res }); $('#camStage').style.aspectRatio = `${dim.width} / ${dim.height}`; setCamUI(true); fitGuide(); video.classList.toggle('is-mirrored', S.mirror); }
    catch (e) { setCamUI(false); showCamError(e); } finally { $('#btnStart').disabled = false; }
  }
  function stopCamera() { S.cancel = true; cam.stop(); setCamUI(false); $('#camStage').style.aspectRatio = ''; fitGuide(); }
  $('#btnStart').onclick = startCamera; $('#btnStop').onclick = stopCamera;
  $('#btnSwitch').onclick = async () => { try { await cam.switch(S.res); video.classList.toggle('is-mirrored', S.mirror && cam.facing === 'user'); } catch (e) { showCamError(e); } };
  $('#resSelect').onchange = async (e) => { S.res = e.target.value; if (cam.active) await startCamera(); };
  $('#btnMirror').onclick = () => { S.mirror = !S.mirror; video.classList.toggle('is-mirrored', S.mirror); $('#btnMirror').setAttribute('aria-pressed', S.mirror); };
  $$('[data-timer]').forEach((b) => b.addEventListener('click', () => { S.timer = +b.dataset.timer; $$('[data-timer]').forEach((x) => x.setAttribute('aria-pressed', x === b)); }));

  const fsTarget = card;
  $('#btnFullscreen').onclick = async () => {
    const isFs = document.fullscreenElement || document.webkitFullscreenElement || card.classList.contains('is-fakefs');
    try { if (isFs) { if (card.classList.contains('is-fakefs')) card.classList.remove('is-fakefs'); else await (document.exitFullscreen || document.webkitExitFullscreen).call(document); }
      else if (fsTarget.requestFullscreen || fsTarget.webkitRequestFullscreen) await (fsTarget.requestFullscreen || fsTarget.webkitRequestFullscreen).call(fsTarget); else card.classList.add('is-fakefs'); }
    catch { card.classList.add('is-fakefs'); }
  };

  const waitC = async (ms) => { const t0 = performance.now(); while (performance.now() - t0 < ms) { if (S.cancel) return; await sleep(60); } };
  async function countdown(n) { const box = $('#countdown'); box.hidden = false; for (let i = n; i > 0; i--) { box.textContent = i; box.classList.remove('pop'); void box.offsetWidth; box.classList.add('pop'); await waitC(1000); if (S.cancel) break; } box.hidden = true; }
  function flash() { const f = $('#flash'); f.classList.remove('go'); void f.offsetWidth; f.classList.add('go'); navigator.vibrate?.(30); }
  async function runSession(indices) {
    if (!cam.active || S.running) return; S.running = true; S.cancel = false; $('#btnShoot').hidden = true; $('#btnCancel').hidden = false; $('#sessionProgress').hidden = false;
    try {
      for (let k = 0; k < indices.length; k++) {
        const i = indices[k]; S.selSlot = i; $('#sessionProgress').textContent = t('session_progress', { k: k + 1, n: indices.length }); schedule();
        await countdown(S.timer); if (S.cancel) break;
        flash(); S.photos[i] = cam.capture(S.mirror && cam.facing === 'user'); S.ver++; schedule(); await waitC(700); if (S.cancel) break;
      }
    } finally { S.running = false; $('#btnShoot').hidden = false; $('#btnCancel').hidden = true; $('#sessionProgress').hidden = true; $('#countdown').hidden = true; $('#btnShoot').disabled = !cam.active; paint(); }
    if (!S.cancel && S.photos.filter(Boolean).length >= count()) { toast(t('toast_all'), 'success'); setTab('frame'); }
  }
  $('#btnShoot').onclick = () => { const empty = [...Array(count()).keys()].filter((i) => !S.photos[i]); runSession(empty.length ? empty : [...Array(count()).keys()]); };
  $('#btnCancel').onclick = () => { S.cancel = true; };
  $('#btnRetake').onclick = () => { if (!cam.active) { toast(t('toast_retake')); return; } runSession([S.selSlot]); };
  $('#btnRetakeAll').onclick = async () => { if (!(await confirmDialog(t('confirm_retake_t'), t('confirm_retake_m')))) return; S.photos = []; S.ver++; schedule(); if (cam.active) runSession([...Array(count()).keys()]); else toast(t('toast_retake_all')); };
  $('#btnUpload').onclick = () => $('#fileInput').click();
  $('#fileInput').onchange = async (e) => {
    for (const f of [...e.target.files]) {
      if (!/^image\/(jpeg|png|webp)$/.test(f.type)) { toast(t('upload_bad', { name: f.name }), 'error'); continue; }
      const idx = [...Array(count()).keys()].find((i) => !S.photos[i]); if (idx === undefined) { toast(t('upload_full')); break; }
      try { const bmp = await createImageBitmap(f); const c = document.createElement('canvas'); const k = Math.min(1, 2200 / Math.max(bmp.width, bmp.height)); c.width = bmp.width * k; c.height = bmp.height * k; c.getContext('2d').drawImage(bmp, 0, 0, c.width, c.height); S.photos[idx] = c; S.ver++; } catch { toast(t('upload_fail', { name: f.name }), 'error'); }
    }
    e.target.value = ''; schedule();
  };
  window.addEventListener('pagehide', () => cam.stop());
  window.addEventListener('beforeunload', () => cam.stop());
  document.addEventListener('fullscreenchange', () => $('#btnFullscreen').setAttribute('aria-pressed', !!document.fullscreenElement));

  /* ---------- confirm dialog ---------- */
  function confirmDialog(title, text) {
    return new Promise((res) => { const m = $('#confirmModal'); $('#confirmTitle').textContent = title; $('#confirmText').textContent = text; openModal(m);
      const done = (v) => { m.removeEventListener('click', onClick); closeModal(m); res(v); };
      const onClick = (e) => { if (e.target.closest('#confirmOk')) done(true); else if (e.target === m || e.target.closest('[data-close]')) done(false); };
      m.addEventListener('click', onClick); });
  }

  /* ---------- export ---------- */
  const usedSummary = () => ({
    layout: S.layoutSlug, frame: S.frameSlug, filter: S.filterSlug, stickers: [...new Set(S.stickers.map((s) => s.slug))],
    features: { saturation: !!S.adjust.s, exposure: !!S.adjust.e, temperature: !!S.adjust.t, spacing: S.gap !== layout().config.gap || S.pad !== layout().config.pad, radius: !!S.radius, frame_thickness: S.frameT !== null, pan: S.xf.some((x) => x && (x.px || x.py)) },
  });
  function buildExportModal() {
    $('#qualityList').replaceChildren(...QUALITIES.map((q) => { const locked = rank < q.rank, g = geometry(layout().config, { gap: S.gap, pad: S.pad, text: !!(S.caption || S.showDate) });
      const lab = el('label', { class: `choice ${locked ? 'is-locked' : ''}` }, el('input', { type: 'radio', name: 'quality', value: q.key, checked: q.key === 'standard', 'data-rank': q.rank }), el('span', { class: 'choice-body' }, el('strong', {}, q.label), el('small', {}, `${Math.round(g.W * q.scale)} × ${Math.round(g.H * q.scale)} px`)));
      if (locked) { const c = el('span', { class: 'lock-chip' }); c.innerHTML = LOCK_SVG + `<span>${TIER_LABEL[q.rank]}</span>`; lab.append(c); } return lab; }));
    $('#saveAccountRow').hidden = cfg.auth !== '1';
    $('#exportPreview').src = canvas.toDataURL('image/jpeg', 0.7);
  }
  $('#qualityList').addEventListener('click', (e) => { const i = e.target.closest('input[data-rank]'); if (i && rank < +i.dataset.rank) { e.preventDefault(); lockPrompt(['free', 'pro', 'premium'][+i.dataset.rank], t('quality_of', { name: QUALITIES[+i.dataset.rank].label })); } });
  $('#btnExport').onclick = () => { if (S.photos.filter(Boolean).length < count()) return toast(t('export_need_all'), 'error'); S.sel = -1; paint(); buildExportModal(); openModal($('#exportModal')); };
  $('#btnDoExport').onclick = async () => {
    const btn = $('#btnDoExport'), fmt = $('[name=format]:checked').value, q = QUALITIES.find((x) => x.key === ($('[name=quality]:checked')?.value || 'standard')), save = $('#saveAccount')?.checked && cfg.auth === '1';
    btn.disabled = true; btn.dataset.loading = '1';
    try {
      const used = { ...usedSummary(), quality: q.key, format: fmt };
      const chk = await api(cfg.exportUrl, { method: 'POST', json: used });
      if (!chk.ok) { closeModal($('#exportModal')); if (chk.status === 403) { toast(chk.data?.message || t('export_locked'), 'error'); lockPrompt(chk.data?.required || 'pro', chk.data?.what || t('export_item')); } else toast(t('export_unverified'), 'error'); return; }
      await document.fonts?.load?.('700 40px "Bricolage Grotesque"').catch(() => {});
      const st = renderState(), out = renderFull(st, q.scale), mime = fmt === 'jpeg' ? 'image/jpeg' : 'image/png';
      const blob = await new Promise((r) => out.toBlob(r, mime, 0.92)); if (!blob) throw new Error('encode');
      const d = new Date(), name = `AeroSnap-Photo-${d.getFullYear()}-${pad2(d.getMonth() + 1)}-${pad2(d.getDate())}-${pad2(d.getHours())}${pad2(d.getMinutes())}${pad2(d.getSeconds())}.${fmt === 'jpeg' ? 'jpg' : 'png'}`;
      const a = el('a', { href: URL.createObjectURL(blob), download: name }); document.body.append(a); a.click(); a.remove(); setTimeout(() => URL.revokeObjectURL(a.href), 4000);
      const th = document.createElement('canvas'); th.width = 240; th.height = Math.round(240 * out.height / out.width); th.getContext('2d').drawImage(out, 0, 0, th.width, th.height);
      await addPhoto({ id: crypto.randomUUID?.() || String(Date.now()), createdAt: Date.now(), blob, thumb: th.toDataURL('image/jpeg', 0.7), name, w: out.width, h: out.height });
      if (save) { const fd = new FormData(); fd.append('image', blob, name); Object.entries({ layout: used.layout, frame: used.frame, filter: used.filter, format: fmt, quality: q.key, photo_count: count() }).forEach(([k, v]) => fd.append(k, v)); used.stickers.forEach((s) => fd.append('stickers[]', s)); Object.entries(used.features).forEach(([k, v]) => fd.append(`features[${k}]`, v ? '1' : '0'));
        const r = await api(cfg.photosUrl, { method: 'POST', body: fd }); toast(r.ok ? t('saved_account') : (r.data?.message || t('saved_fail')), r.ok ? 'success' : 'error'); }
      closeModal($('#exportModal')); toast(t('downloaded', { name }), 'success'); if (S.tab === 'gallery') refreshGallery();
    } catch (e) { console.error(e); toast(t('export_fail'), 'error'); }
    finally { btn.disabled = false; delete btn.dataset.loading; }
  };

  /* ---------- gallery ---------- */
  const fmtDate = (ms) => new Date(ms).toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
  const dayKey = (ms) => { const d = new Date(ms); return `${d.getFullYear()}-${pad2(d.getMonth() + 1)}-${pad2(d.getDate())}`; };
  async function refreshGallery() {
    const list = $('#galleryList'), day = $('#galleryDate').value; let items = (await listPhotos()).map((p) => ({ kind: 'local', ...p }));
    if (cfg.auth === '1') { const r = await api(cfg.photosUrl); if (r.ok) items = items.concat((r.data.photos || []).map((p) => ({ kind: 'account', id: p.id, createdAt: new Date(p.created_at).getTime(), thumb: p.url, url: p.url, name: p.name, w: p.width, h: p.height }))); }
    items.sort((a, b) => b.createdAt - a.createdAt); if (day) items = items.filter((p) => dayKey(p.createdAt) === day);
    $('#galleryEmpty').hidden = items.length > 0; list.replaceChildren(...items.map((p) => {
      const src = p.kind === 'local' ? p.thumb : p.url;
      return el('li', { class: 'gal-item' }, el('button', { type: 'button', class: 'gal-thumb', 'aria-label': t('gal_preview'), onclick: () => viewPhoto(p) }, el('img', { src, alt: t('gal_alt'), loading: 'lazy' })),
        el('div', { class: 'gal-meta' }, el('span', {}, fmtDate(p.createdAt)), el('span', { class: 'gal-where' }, p.kind === 'account' ? t('gal_account') : t('gal_device'))),
        el('div', { class: 'gal-actions' }, el('button', { type: 'button', class: 'btn-mini', onclick: () => downloadItem(p) }, t('gal_dl')), el('button', { type: 'button', class: 'btn-mini btn-danger', onclick: () => deleteItem(p) }, t('gal_del'))));
    }));
  }
  const itemUrl = (p) => (p.kind === 'local' ? URL.createObjectURL(p.blob) : p.url);
  function viewPhoto(p) { const u = itemUrl(p); $('#viewImg').src = u; $('#viewMeta').textContent = fmtDate(p.createdAt); openModal($('#viewModal')); }
  function downloadItem(p) { const a = el('a', { href: itemUrl(p), download: p.name || 'AeroSnap-Photo.png' }); document.body.append(a); a.click(); a.remove(); }
  async function deleteItem(p) {
    if (!(await confirmDialog(t('del_t'), p.kind === 'account' ? t('del_account') : t('del_local')))) return;
    if (p.kind === 'local') await removePhoto(p.id); else { const r = await api(`${cfg.photosUrl}/${p.id}`, { method: 'DELETE' }); if (!r.ok) return toast(t('delete_fail'), 'error'); }
    toast(t('deleted')); refreshGallery();
  }
  $('#galleryDate').addEventListener('change', refreshGallery); $('#galleryClear').onclick = () => { $('#galleryDate').value = ''; refreshGallery(); };

  /* ---------- keyboard + final wiring ---------- */
  $('#btnUndo').onclick = undo; $('#btnRedo').onclick = redo;
  document.addEventListener('keydown', (e) => {
    if (e.target.matches('input[type=text], input[type=search], textarea')) return;
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'z') { e.preventDefault(); e.shiftKey ? redo() : undo(); }
    else if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'y') { e.preventDefault(); redo(); }
  });
  wireModals();

  const first = layout(); S.gap = first.config.gap; S.pad = Math.max(first.config.pad, PAINTER_PAD[frame().painter] || 0);
  await ensureFrameImage(); renderFrameCats(); buildFrameGrid(); renderStickerCats(); buildStickerGrid(); buildSlotChips(); syncControls(); markSelections(); setTab('layout'); setCamUI(false); commit(); paint();
  root.dataset.ready = '1';
  window.__aerosnap = { S, cam, runSession, paint };   // handy for debugging & automated tests
}
