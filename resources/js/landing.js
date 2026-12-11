import { t } from './studio/ui.js';
import { renderBase, renderCell, mergeColor, samplePhoto, svgToDataUrl, geometry, PAINTER_PAD, loadImage } from './studio/render.js';

const ALL = t('all');
const $ = (s, r = document) => r.querySelector(s);
const SAMPLE = [0, 1, 2, 3].map((i) => samplePhoto(i, 480, 360));
const pk = (f) => Math.max(40, PAINTER_PAD[f.painter] || 0);

async function frameCanvas(frame, layoutCfg, scale, caption = '') {
  if (frame.painter === 'image' && frame.config?.src && !frame._img) frame._img = await loadImage(frame.config.src).catch(() => null);
  const n = layoutCfg.cells.length;
  return renderBase({
    layout: layoutCfg, frame: { slug: frame.slug, painter: frame.painter, colors: frame.config.colors, t: frame.config.t, img: frame._img },
    gap: layoutCfg.gap, pad: Math.max(layoutCfg.pad, pk(frame)), radius: 0, colors: {}, filter: {}, adjust: {},
    slots: Array.from({ length: n }, (_, i) => ({ img: SAMPLE[i % 4], zoom: 1, px: 0, py: 0, rot: 0, flip: false })), caption, dateText: '', stickers: [],
  }, scale);
}

export async function initLanding() {
  const data = JSON.parse($('#landing-data').textContent);

  // Hero strip — rendered by the same engine as the studio.
  try {
    const c = await frameCanvas(data.hero.frame, data.hero.layout, 0.7, 'Aero.Snap');
    c.className = 'h-[28rem] w-auto rounded-[3px] shadow-lift sm:h-[34rem]'; c.setAttribute('role', 'img'); c.setAttribute('aria-label', t('hero_alt'));
    $('#heroStripHost').replaceChildren(c);
  } catch (e) { console.error(e); }

  let cat; try { const r = await fetch(data.catalogUrl, { headers: { Accept: 'application/json' } }); cat = await r.json(); } catch { return; }
  const open = (arr) => arr.filter((x) => !x.locked);

  // Contoh hasil: tiga kombinasi layout + bingkai
  const res = $('[data-demo="results"]');
  if (res) {
    const combos = [['classic-strip', 'blue-classic', 0.26], ['4-grid', 'pastel-pink', 0.2], ['polaroid', 'classic-cream', 0.3]], out = [];
    for (const [ls, fs, sc] of combos) {
      const l = cat.layouts.find((x) => x.slug === ls), f = cat.frames.find((x) => x.slug === fs); if (!l || !f || f.locked) continue;
      const c = await frameCanvas(f, l.config, sc, 'Aero.Snap'); c.className = 'h-auto max-h-80 w-auto max-w-full rounded-[3px] shadow-lift'; c.setAttribute('role', 'img'); c.setAttribute('aria-label', t('result_alt')); out.push(c);
    }
    if (out.length) res.replaceChildren(...out);
  }
  // Dinding stiker
  const wall = $('[data-demo="sticker-wall"]');
  if (wall) wall.replaceChildren(...cat.stickers.map((s) => {
    const d = document.createElement('div'); d.className = 'relative grid aspect-square place-items-center rounded-2xl bg-white p-2 shadow-soft'; d.title = s.name;
    if (s.svg) { const img = new Image(); img.src = svgToDataUrl(s.svg); img.alt = s.name; img.loading = 'lazy'; img.className = 'h-full w-full object-contain'; d.append(img); }
    else { const g = document.createElement('span'); g.className = 'sticker-ghost'; d.append(g); const lk = document.createElement('span'); lk.className = 'lock-chip'; lk.textContent = t('tier_' + s.tier); d.append(lk); }
    return d; }));

  // Bento: mini frames
  const mini = $('[data-demo="frames-mini"]');
  if (mini) for (const f of open(cat.frames).filter((x) => ['blue-classic', 'pastel-pink', 'classic-cream'].includes(x.slug))) {
    const c = await frameCanvas(f, { cols: 2, rows: 1, unit: [270, 360], cells: [[0, 0, 1, 1], [1, 0, 1, 1]], footer: 0, gap: 12, pad: 40 }, 0.32); c.className = 'h-auto w-full rounded-md shadow-soft'; mini.append(c);
  }
  // Bento: stickers
  const st = $('[data-demo="stickers"]');
  if (st) open(cat.stickers).slice(0, 7).forEach((s, i) => { const img = new Image(); img.src = svgToDataUrl(s.svg); img.alt = ''; img.className = 'h-14 w-14 drop-shadow'; img.style.transform = `rotate(${(i % 2 ? 1 : -1) * (6 + i * 3)}deg) translateY(${(i % 3) * 6}px)`; st.append(img); });
  // Bento: layouts
  const lay = $('[data-demo="layouts"]');
  if (lay) cat.layouts.filter((l) => ['2-vertical', '4-grid', '6-horizontal', 'classic-strip'].includes(l.slug)).forEach((l) => {
    const g = geometry(l.config, { gap: l.config.gap, pad: l.config.pad, text: false }), k = 64 / Math.max(g.W, g.H);
    const d = document.createElement('div'); d.className = 'grid h-20 place-items-center rounded-xl bg-sky text-brand';
    d.innerHTML = `<svg viewBox="0 0 ${g.W * k} ${g.H * k}" width="${g.W * k}" height="${g.H * k}" aria-label="${l.name}"><rect width="${g.W * k}" height="${g.H * k}" rx="3" fill="#fff"/>${g.rects.map((r) => `<rect x="${r.x * k}" y="${r.y * k}" width="${r.w * k}" height="${r.h * k}" rx="1.5" fill="currentColor" opacity=".55"/>`).join('')}</svg>`; lay.append(d);
  });
  // Bento: filters
  const fl = $('[data-demo="filters"]');
  if (fl) cat.filters.filter((f) => ['original', 'bright', 'warm', 'bw'].includes(f.slug) && !f.locked).forEach((f) => {
    const c = renderCell(samplePhoto(2, 180, 240), 72, 96, { zoom: 1 }, mergeColor(f.config, {}), 3); c.className = 'h-auto w-full rounded-lg'; c.title = f.name; fl.append(c);
  });

  // Frame showcase
  const grid = $('#showGrid'), chipsHost = $('#showCats'), big = $('#showCanvas'), nameEl = $('#showName'), noteEl = $('#showNote');
  if (!grid) return;
  const stripLayout = cat.layouts.find((l) => l.slug === 'classic-strip').config; let current = ALL, pick = null;
  const cats = [ALL, ...new Set(cat.frames.map((f) => f.category))];
  async function show(f) {
    pick = f.slug; nameEl.textContent = f.name;
    if (f.locked) { noteEl.textContent = t('show_locked', { tier: t('tier_' + f.tier) }); grid.querySelectorAll('button').forEach((b) => b.setAttribute('aria-pressed', b.dataset.slug === f.slug)); return; }
    noteEl.textContent = t('show_free');
    const c = await frameCanvas(f, stripLayout, 0.32, 'Aero.Snap'); big.width = c.width; big.height = c.height; big.getContext('2d').drawImage(c, 0, 0);
    grid.querySelectorAll('button').forEach((b) => b.setAttribute('aria-pressed', b.dataset.slug === f.slug));
  }
  async function build() {
    chipsHost.replaceChildren(...cats.map((c) => { const b = document.createElement('button'); b.type = 'button'; b.className = 'chip'; b.textContent = c; b.setAttribute('aria-pressed', c === current); b.onclick = () => { current = c; build(); }; return b; }));
    grid.replaceChildren();
    for (const f of cat.frames.filter((x) => current === ALL || x.category === current)) {
      const b = document.createElement('button'); b.type = 'button'; b.dataset.slug = f.slug; b.className = 'tile'; b.setAttribute('aria-pressed', f.slug === pick);
      const wrap = document.createElement('span'); wrap.className = 'tile-canvas';
      if (f.locked) { const [a, z] = f.swatch || ['#EAF4FF', '#8DBCE5']; wrap.style.cssText = `display:block;aspect-ratio:1.4;border-radius:10px;background:linear-gradient(135deg,${a},${z})`; const lk = document.createElement('span'); lk.className = 'lock-chip'; lk.textContent = t('tier_' + f.tier); b.append(lk); }
      else wrap.append(await frameCanvas(f, { cols: 2, rows: 1, unit: [270, 360], cells: [[0, 0, 1, 1], [1, 0, 1, 1]], footer: 0, gap: 12, pad: 40 }, 0.32));
      const label = document.createElement('span'); label.className = 'tile-title'; label.textContent = f.name; b.prepend(wrap); b.append(label); b.onclick = () => show(f); grid.append(b);
    }
  }
  await build(); await show(cat.frames.find((f) => f.slug === 'blue-classic') || cat.frames[0]);
}
