/**
 * Aero.Snap render engine.
 * One pipeline renders the live preview, thumbnails AND the exported file, so
 * what you see is exactly what you download. No dependency on ctx.filter
 * (unsupported on Safari/iOS): colour work is done per-pixel.
 */

/* ---------- small helpers ---------- */
export const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

export function rng(seed) {
  let s = (seed >>> 0) || 1;
  return () => {
    s ^= s << 13; s >>>= 0; s ^= s >>> 17; s ^= s << 5; s >>>= 0;
    return s / 4294967296;
  };
}
export function hash(str) {
  let h = 2166136261;
  for (let i = 0; i < str.length; i++) { h ^= str.charCodeAt(i); h = Math.imul(h, 16777619); }
  return h >>> 0;
}
export function luminance(hex) {
  const n = parseInt(hex.replace('#', '').padEnd(6, '0').slice(0, 6), 16);
  return (0.299 * (n >> 16) + 0.587 * ((n >> 8) & 255) + 0.114 * (n & 255)) / 255;
}
export const contrastText = (bg) => (luminance(bg) > 0.55 ? '#243B53' : '#FFFFFF');

/* ---------- geometry ---------- */
/** Resolve a layout config into canvas size + photo rects (native units). */
export function geometry(layout, { gap, pad, text }) {
  const [uw, uh] = layout.unit;
  const sp = (n, u) => n * u + (n - 1) * gap;
  const innerW = layout.cols * uw + (layout.cols - 1) * gap;
  const innerH = layout.rows * uh + (layout.rows - 1) * gap;
  const footer = Math.max(layout.footer || 0, text ? 130 : 0);
  const rects = layout.cells.map(([c, r, cs, rs]) => ({
    x: pad + c * (uw + gap), y: pad + r * (uh + gap), w: sp(cs, uw), h: sp(rs, uh),
  }));
  return { W: innerW + pad * 2, H: innerH + pad * 2 + footer, rects, footer, pad };
}

/* ---------- colour pipeline ---------- */
const IDENTITY = { b: 0, c: 0, s: 0, e: 0, t: 0, sepia: 0, gray: 0, fade: 0, tint: null, vignette: 0, grain: 0 };

export function mergeColor(filter, adjust) {
  const f = { ...IDENTITY, ...(filter || {}) };
  const a = adjust || {};
  return {
    ...f,
    b: f.b + (a.b || 0), c: f.c + (a.c || 0), s: f.s + (a.s || 0),
    e: f.e + (a.e || 0), t: f.t + (a.t || 0),
  };
}
const isIdentity = (p) => !p.b && !p.c && !p.s && !p.e && !p.t && !p.sepia && !p.gray && !p.fade && !p.tint && !p.grain;

function applyColor(data, p, seed) {
  const mult = Math.pow(2, p.e), add = p.b * 127, cf = 1 + p.c, sat = 1 + p.s, tt = p.t * 32;
  const lift = p.fade * 46, tint = p.tint, ta = tint ? tint[3] : 0;
  const next = p.grain ? rng(seed) : null, gAmp = p.grain * 90;
  for (let i = 0; i < data.length; i += 4) {
    let r = data[i] * mult + add, g = data[i + 1] * mult + add, b = data[i + 2] * mult + add;
    r = (r - 128) * cf + 128; g = (g - 128) * cf + 128; b = (b - 128) * cf + 128;
    let l = 0.299 * r + 0.587 * g + 0.114 * b;
    r = l + (r - l) * sat; g = l + (g - l) * sat; b = l + (b - l) * sat;
    r += tt; b -= tt;
    if (p.sepia) {
      const sr = 0.393 * r + 0.769 * g + 0.189 * b, sg = 0.349 * r + 0.686 * g + 0.168 * b, sb = 0.272 * r + 0.534 * g + 0.131 * b;
      r += (sr - r) * p.sepia; g += (sg - g) * p.sepia; b += (sb - b) * p.sepia;
    }
    if (p.gray) { l = 0.299 * r + 0.587 * g + 0.114 * b; r += (l - r) * p.gray; g += (l - g) * p.gray; b += (l - b) * p.gray; }
    if (lift) { r = lift + r * (1 - lift / 255); g = lift + g * (1 - lift / 255); b = lift + b * (1 - lift / 255); }
    if (ta) { r += (tint[0] - r) * ta; g += (tint[1] - g) * ta; b += (tint[2] - b) * ta; }
    if (next) { const n = (next() - 0.5) * gAmp; r += n; g += n; b += n; }
    data[i] = r < 0 ? 0 : r > 255 ? 255 : r;
    data[i + 1] = g < 0 ? 0 : g > 255 ? 255 : g;
    data[i + 2] = b < 0 ? 0 : b > 255 ? 255 : b;
  }
}

function makeCanvas(w, h) {
  const c = document.createElement('canvas');
  c.width = Math.max(1, Math.round(w)); c.height = Math.max(1, Math.round(h));
  return c;
}

/** Draw one photo into a cell-sized canvas with crop/zoom/rotate/flip + colour. */
export function renderCell(src, w, h, slot, color, seed) {
  const cell = makeCanvas(w, h), ctx = cell.getContext('2d', { willReadFrequently: true });
  const rot = ((slot.rot || 0) % 4 + 4) % 4, odd = rot % 2 === 1;
  const sw = src.width, sh = src.height, rw = odd ? sh : sw, rh = odd ? sw : sh;
  const scale = Math.max(w / rw, h / rh) * clamp(slot.zoom || 1, 1, 4);
  const limX = Math.max(0, (rw * scale - w) / 2), limY = Math.max(0, (rh * scale - h) / 2);
  const px = clamp((slot.px || 0) * w, -limX, limX), py = clamp((slot.py || 0) * h, -limY, limY);
  ctx.save();
  ctx.translate(w / 2 + px, h / 2 + py);
  ctx.rotate((rot * Math.PI) / 2);
  if (slot.flip) ctx.scale(-1, 1);
  ctx.drawImage(src, (-sw * scale) / 2, (-sh * scale) / 2, sw * scale, sh * scale);
  ctx.restore();
  if (!isIdentity(color)) {
    const img = ctx.getImageData(0, 0, cell.width, cell.height);
    applyColor(img.data, color, seed);
    ctx.putImageData(img, 0, 0);
  }
  if (color.vignette) {
    const g = ctx.createRadialGradient(w / 2, h / 2, Math.min(w, h) * 0.35, w / 2, h / 2, Math.hypot(w, h) / 2);
    g.addColorStop(0, 'rgba(0,0,0,0)'); g.addColorStop(1, `rgba(0,0,0,${color.vignette * 0.7})`);
    ctx.fillStyle = g; ctx.fillRect(0, 0, w, h);
  }
  return cell;
}

/* ---------- frame painters (native units) ---------- */
const heartPath = (c, x, y, s) => {
  c.beginPath(); c.moveTo(x, y + s * 0.35);
  c.bezierCurveTo(x - s * 0.5, y - s * 0.1, x - s * 0.15, y - s * 0.5, x, y - s * 0.15);
  c.bezierCurveTo(x + s * 0.15, y - s * 0.5, x + s * 0.5, y - s * 0.1, x, y + s * 0.35); c.fill();
};
const starPath = (c, x, y, R, r, n = 5, rot = -Math.PI / 2) => {
  c.beginPath();
  for (let i = 0; i < n * 2; i++) { const a = rot + (i * Math.PI) / n, k = i % 2 ? r : R; c.lineTo(x + k * Math.cos(a), y + k * Math.sin(a)); }
  c.closePath(); c.fill();
};
const sparkPath = (c, x, y, s) => {
  c.beginPath(); c.moveTo(x, y - s);
  c.quadraticCurveTo(x, y, x + s, y); c.quadraticCurveTo(x, y, x, y + s);
  c.quadraticCurveTo(x, y, x - s, y); c.quadraticCurveTo(x, y, x, y - s); c.fill();
};
const flowerAt = (c, x, y, s, petal, center) => {
  c.fillStyle = petal;
  for (let i = 0; i < 5; i++) { const a = (i * Math.PI * 2) / 5; c.beginPath(); c.arc(x + Math.cos(a) * s * 0.6, y + Math.sin(a) * s * 0.6, s * 0.5, 0, 7); c.fill(); }
  c.fillStyle = center; c.beginPath(); c.arc(x, y, s * 0.38, 0, 7); c.fill();
};
const leafAt = (c, x, y, s, a, col) => {
  c.save(); c.translate(x, y); c.rotate(a); c.fillStyle = col;
  c.beginPath(); c.moveTo(0, -s); c.quadraticCurveTo(s * 0.8, 0, 0, s); c.quadraticCurveTo(-s * 0.8, 0, 0, -s); c.fill(); c.restore();
};
const scatter = (W, H, n, seed, fn) => { const r = rng(seed); for (let i = 0; i < n; i++) fn(r() * W, r() * H, r, i); };
const fillBg = (c, W, H, col) => { c.fillStyle = col; c.fillRect(0, 0, W, H); };

export const PAINTER_PAD = { dots: 52, hearts: 56, flowers: 60, stars: 52, confetti: 52, film: 64, scallop: 56, vintage: 52, bunting: 76, snow: 48, leaves: 56, foil: 52, sparkle: 52, tape: 52, keyline: 44, double: 48, checker: 44, stripes: 44 };

export const PAINTERS = {
  plain: { under: (c, W, H, f) => fillBg(c, W, H, f.bg) },
  keyline: { under: (c, W, H, f, m) => { fillBg(c, W, H, f.bg); c.strokeStyle = f.ac; c.lineWidth = f.t; const i = m * 0.4; c.strokeRect(i, i, W - 2 * i, H - 2 * i); } },
  double: { under: (c, W, H, f, m) => {
    fillBg(c, W, H, f.bg); c.strokeStyle = f.ac; const i = m * 0.28;
    c.lineWidth = f.t; c.strokeRect(i, i, W - 2 * i, H - 2 * i);
    c.lineWidth = Math.max(2, f.t / 2); const j = i + f.t * 2.2; c.strokeRect(j, j, W - 2 * j, H - 2 * j);
  } },
  dots: { under: (c, W, H, f) => { fillBg(c, W, H, f.bg); c.fillStyle = f.ac; const s = 36;
    for (let y = 0, row = 0; y < H + s; y += s, row++) for (let x = (row % 2) * (s / 2); x < W + s; x += s) { c.beginPath(); c.arc(x, y, s * 0.2, 0, 7); c.fill(); } } },
  stripes: { under: (c, W, H, f) => { fillBg(c, W, H, f.bg); c.strokeStyle = f.ac; c.lineWidth = 16;
    for (let x = -H; x < W + H; x += 44) { c.beginPath(); c.moveTo(x, 0); c.lineTo(x + H, H); c.stroke(); } } },
  checker: { under: (c, W, H, f) => { fillBg(c, W, H, f.bg); c.fillStyle = f.ac; const s = 40;
    for (let y = 0; y < H; y += s) for (let x = 0; x < W; x += s) if (((x + y) / s) % 2 === 0) c.fillRect(x, y, s, s); } },
  gradient: { under: (c, W, H, f, m) => { const g = c.createLinearGradient(0, 0, W * 0.4, H); g.addColorStop(0, f.bg); g.addColorStop(1, f.ac2); fillBg(c, W, H, g);
    c.strokeStyle = f.text; c.globalAlpha = 0.25; c.lineWidth = 3; const i = m * 0.4; c.strokeRect(i, i, W - 2 * i, H - 2 * i); c.globalAlpha = 1; } },
  hearts: { under: (c, W, H, f, m, s) => { fillBg(c, W, H, f.bg); c.globalAlpha = 0.7;
    scatter(W, H, Math.round((W * H) / 14000), s, (x, y, r, i) => { c.fillStyle = i % 2 ? f.ac : f.ac2; heartPath(c, x, y, 20 + r() * 22); }); c.globalAlpha = 1; } },
  flowers: { under: (c, W, H, f, m, s) => { fillBg(c, W, H, f.bg);
    scatter(W, H, Math.round((W * H) / 16000), s, (x, y, r, i) => { if (i % 3 === 0) leafAt(c, x, y, 18, r() * 6, f.ac2); else flowerAt(c, x, y, 11 + r() * 8, f.ac, '#FFF8E1'); }); },
    over: (c, W, H, f) => { [[26, 26], [W - 26, 26], [26, H - 26], [W - 26, H - 26]].forEach(([x, y]) => { leafAt(c, x + (x < W / 2 ? 18 : -18), y, 22, 0.8, f.ac2); flowerAt(c, x, y, 20, f.ac, '#FFF8E1'); }); } },
  stars: { under: (c, W, H, f, m, s) => { fillBg(c, W, H, f.bg);
    scatter(W, H, Math.round((W * H) / 15000), s, (x, y, r, i) => { c.fillStyle = i % 3 ? f.ac : f.ac2; starPath(c, x, y, 8 + r() * 12, 4 + r() * 5, 5, r() * 3); }); } },
  confetti: { under: (c, W, H, f, m, s) => { fillBg(c, W, H, f.bg); const cols = [f.ac, f.ac2, '#FFD54F', '#FFFFFF', '#81C784'];
    scatter(W, H, Math.round((W * H) / 9000), s, (x, y, r, i) => { c.save(); c.translate(x, y); c.rotate(r() * 6); c.fillStyle = cols[i % cols.length]; c.fillRect(-4, -9, 8, 18); c.restore(); }); } },
  film: { under: (c, W, H, f, m) => { fillBg(c, W, H, f.bg); c.fillStyle = f.ac; c.globalAlpha = 0.9; const x0 = m / 2 - 11;
    for (let y = 18; y < H - 20; y += 52) { [x0, W - m / 2 - 11].forEach((x) => { c.beginPath(); c.roundRect(x, y, 22, 30, 5); c.fill(); }); } c.globalAlpha = 1; } },
  scallop: { under: (c, W, H, f) => { fillBg(c, W, H, f.bg); c.fillStyle = f.ac; const r = 24;
    for (let x = 0; x < W + r; x += r * 2) { c.beginPath(); c.arc(x, 0, r, 0, 7); c.arc(x, H, r, 0, 7); c.fill(); }
    for (let y = 0; y < H + r; y += r * 2) { c.beginPath(); c.arc(0, y, r, 0, 7); c.arc(W, y, r, 0, 7); c.fill(); } } },
  vintage: { under: (c, W, H, f, m, s) => { fillBg(c, W, H, f.bg); c.fillStyle = f.ac; c.globalAlpha = 0.12;
    scatter(W, H, 700, s, (x, y, r) => c.fillRect(x, y, 1 + r() * 2, 1 + r() * 2)); c.globalAlpha = 1;
    const g = c.createRadialGradient(W / 2, H / 2, Math.min(W, H) * 0.3, W / 2, H / 2, Math.hypot(W, H) / 2); g.addColorStop(0, 'rgba(90,60,20,0)'); g.addColorStop(1, 'rgba(90,60,20,.28)'); fillBg(c, W, H, g);
    c.strokeStyle = f.ac; c.lineWidth = 3; const i = m * 0.35; c.strokeRect(i, i, W - 2 * i, H - 2 * i); c.lineWidth = 1.5; c.strokeRect(i + 8, i + 8, W - 2 * i - 16, H - 2 * i - 16); } },
  bunting: { under: (c, W, H, f) => fillBg(c, W, H, f.bg),
    over: (c, W, H, f) => { c.strokeStyle = f.text; c.globalAlpha = 0.5; c.lineWidth = 3; c.beginPath(); c.moveTo(0, 12); c.quadraticCurveTo(W / 2, 54, W, 12); c.stroke(); c.globalAlpha = 1;
      const n = Math.max(5, Math.round(W / 70)), cols = [f.ac, f.ac2, '#FFFFFF', '#FFD54F'];
      for (let i = 0; i < n; i++) { const t = (i + 0.5) / n, x = t * W, y = 12 + 2 * t * (1 - t) * 42; c.fillStyle = cols[i % 4]; c.beginPath(); c.moveTo(x - 26, y); c.lineTo(x + 26, y); c.lineTo(x, y + 52); c.closePath(); c.fill(); } } },
  snow: { under: (c, W, H, f, m) => { const g = c.createLinearGradient(0, 0, 0, H); g.addColorStop(0, f.bg); g.addColorStop(1, f.ac2); fillBg(c, W, H, g); },
    over: (c, W, H, f, m, s) => { c.fillStyle = '#FFFFFF'; c.globalAlpha = 0.9; scatter(W, H, Math.round((W * H) / 9000), s, (x, y, r) => { c.beginPath(); c.arc(x, y, 2 + r() * 6, 0, 7); c.fill(); }); c.globalAlpha = 1; } },
  leaves: { under: (c, W, H, f, m, s) => { fillBg(c, W, H, f.bg); const cols = [f.ac, f.ac2, '#B5522B', '#8C6A3F'];
    scatter(W, H, Math.round((W * H) / 12000), s, (x, y, r, i) => leafAt(c, x, y, 13 + r() * 14, r() * 6.3, cols[i % 4])); } },
  foil: { under: (c, W, H, f, m) => { fillBg(c, W, H, f.bg); const g = c.createLinearGradient(0, 0, W, H); g.addColorStop(0, f.ac); g.addColorStop(0.5, f.ac2); g.addColorStop(1, f.ac);
    c.strokeStyle = g; const i = m * 0.3; c.lineWidth = f.t * 0.6; c.strokeRect(i, i, W - 2 * i, H - 2 * i); c.lineWidth = 2; c.strokeRect(i + f.t, i + f.t, W - 2 * (i + f.t), H - 2 * (i + f.t));
    c.fillStyle = g; [[i, i], [W - i, i], [i, H - i], [W - i, H - i]].forEach(([x, y]) => { c.save(); c.translate(x, y); c.rotate(Math.PI / 4); c.fillRect(-9, -9, 18, 18); c.restore(); }); } },
  sparkle: { under: (c, W, H, f, m, s) => { const g = c.createLinearGradient(0, 0, W, H); g.addColorStop(0, f.bg); g.addColorStop(1, f.ac2); fillBg(c, W, H, g); c.globalAlpha = 0.25; fillBg(c, W, H, f.bg); c.globalAlpha = 1;
    scatter(W, H, Math.round((W * H) / 17000), s, (x, y, r, i) => { c.fillStyle = [f.ac, f.ac2, '#FFFFFF'][i % 3]; sparkPath(c, x, y, 7 + r() * 14); }); } },
  tape: { under: (c, W, H, f) => fillBg(c, W, H, f.bg),
    over: (c, W, H, f, m, s, rects) => { (rects || []).forEach((r, i) => { [[r.x + 8, r.y + 4, -0.6, f.ac], [r.x + r.w - 8, r.y + r.h - 4, -0.6, f.ac2]].forEach(([x, y, a, col]) => {
      c.save(); c.translate(x, y); c.rotate(a); c.globalAlpha = 0.82; c.fillStyle = col; c.fillRect(-46, -15, 92, 30); c.globalAlpha = 0.25; c.fillStyle = '#fff';
      for (let k = -40; k < 46; k += 14) c.fillRect(k, -15, 5, 30); c.restore(); }); }); } },
  image: { under: (c, W, H, f) => fillBg(c, W, H, f.bg), over: (c, W, H, f) => { if (f.img) c.drawImage(f.img, 0, 0, W, H); } },
};

/* ---------- compositor ---------- */
const imgCache = new Map();
export function loadImage(src) {
  if (!imgCache.has(src)) imgCache.set(src, new Promise((res, rej) => { const i = new Image(); i.onload = () => res(i); i.onerror = rej; i.src = src; }));
  return imgCache.get(src);
}
export const svgToDataUrl = (svg) => 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);

/**
 * state: { layout, frame:{painter,colors,t,img?}, gap, pad, radius, colors:{bg,ac}, filter, adjust,
 *          slots:[{img,zoom,px,py,rot,flip}], caption, dateText, stickers:[{img,x,y,size,rot}] }
 * Returns the base canvas (everything except stickers) at `scale`.
 */
export function renderBase(state, scale = 1, opts = {}) {
  const text = !!(state.caption || state.dateText);
  const geo = geometry(state.layout, { gap: state.gap, pad: state.pad, text });
  const canvas = makeCanvas(geo.W * scale, geo.H * scale), ctx = canvas.getContext('2d');
  ctx.scale(scale, scale);
  const [c0, c1, c2, c3] = state.frame.colors;
  const f = { bg: state.colors.bg || c0, ac: state.colors.ac || c1, ac2: state.colors.ac || c2, text: c3, t: state.frame.t, img: state.frame.img };
  f.text = state.colors.bg ? contrastText(state.colors.bg) : c3;
  const painter = PAINTERS[state.frame.painter] || PAINTERS.plain;
  const seed = hash(state.frame.slug || 'x');
  painter.under(ctx, geo.W, geo.H, f, geo.pad, seed, geo.rects);

  const color = mergeColor(state.filter, state.adjust);
  geo.rects.forEach((r, i) => {
    const slot = state.slots[i];
    ctx.save();
    ctx.beginPath(); ctx.roundRect(r.x, r.y, r.w, r.h, state.radius); ctx.clip();
    if (slot && slot.img) {
      const cell = renderCell(slot.img, r.w * scale, r.h * scale, slot, color, seed + i);
      ctx.drawImage(cell, r.x, r.y, r.w, r.h);
    } else if (!opts.hidePlaceholders) {
      const g = ctx.createLinearGradient(r.x, r.y, r.x + r.w, r.y + r.h); g.addColorStop(0, 'rgba(255,255,255,.55)'); g.addColorStop(1, 'rgba(141,188,229,.35)');
      ctx.fillStyle = 'rgba(207,229,250,.55)'; ctx.fillRect(r.x, r.y, r.w, r.h); ctx.fillStyle = g; ctx.fillRect(r.x, r.y, r.w, r.h);
      ctx.fillStyle = 'rgba(36,59,83,.55)'; ctx.font = `700 ${Math.min(r.w, r.h) * 0.3}px "Bricolage Grotesque", "Instrument Sans", system-ui, sans-serif`;
      ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillText(String(i + 1), r.x + r.w / 2, r.y + r.h / 2);
    }
    ctx.restore();
  });
  if (painter.over) painter.over(ctx, geo.W, geo.H, f, geo.pad, seed + 7, geo.rects);

  if (text) {
    const cy = geo.H - Math.max(geo.footer, 130) / 2 - (state.layout.footer ? 0 : 0) + 0;
    ctx.fillStyle = f.text; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
    const fam = '"Bricolage Grotesque", "Instrument Sans", system-ui, sans-serif';
    const hasBoth = state.caption && state.dateText;
    if (state.caption) { ctx.font = `700 ${Math.min(58, geo.W / Math.max(8, state.caption.length * 0.62))}px ${fam}`; ctx.fillText(state.caption, geo.W / 2, cy - (hasBoth ? 18 : 0), geo.W - geo.pad * 2); }
    if (state.dateText) { ctx.globalAlpha = 0.75; ctx.font = `500 30px ${fam}`; ctx.fillText(state.dateText, geo.W / 2, cy + (hasBoth ? 34 : 0), geo.W - geo.pad * 2); ctx.globalAlpha = 1; }
  }
  canvas._geo = geo;
  return canvas;
}

export function drawStickers(ctx, stickers, W, H, selectedIndex = -1) {
  stickers.forEach((s) => {
    if (!s.img) return;
    const w = s.size * W, h = w * (s.img.naturalHeight / s.img.naturalWidth || 1);
    ctx.save(); ctx.translate(s.x * W, s.y * H); ctx.rotate(s.rot || 0);
    ctx.drawImage(s.img, -w / 2, -h / 2, w, h); ctx.restore();
  });
}

/** Full render: base + stickers. Returns a new canvas. */
export function renderFull(state, scale = 1, base = null) {
  const b = base || renderBase(state, scale);
  const out = makeCanvas(b.width, b.height), ctx = out.getContext('2d');
  ctx.drawImage(b, 0, 0);
  drawStickers(ctx, state.stickers || [], out.width, out.height);
  out._geo = b._geo;
  return out;
}

/* ---------- procedural sample photos (thumbnails, hero, demos) ---------- */
export function samplePhoto(i = 0, w = 270, h = 360) {
  const c = makeCanvas(w, h), x = c.getContext('2d');
  const sky = [['#9ED0FF', '#EAF4FF'], ['#FFD6E5', '#FFF1D6'], ['#C9C3F0', '#DFF1FF'], ['#BFE6D4', '#EAF8FF']][i % 4];
  const g = x.createLinearGradient(0, 0, 0, h); g.addColorStop(0, sky[0]); g.addColorStop(1, sky[1]); x.fillStyle = g; x.fillRect(0, 0, w, h);
  x.fillStyle = 'rgba(255,255,255,.85)'; x.beginPath(); x.arc(w * (0.25 + 0.2 * (i % 3)), h * 0.22, w * 0.11, 0, 7); x.fill();
  x.fillStyle = '#326FA6'; x.beginPath(); x.moveTo(0, h); x.quadraticCurveTo(w * 0.3, h * 0.52, w * 0.7, h * 0.78); x.quadraticCurveTo(w * 0.9, h * 0.62, w, h * 0.7); x.lineTo(w, h); x.fill();
  x.fillStyle = '#243B53'; x.beginPath(); x.arc(w * 0.5, h * 0.55, w * 0.13, 0, 7); x.fill();
  x.beginPath(); x.ellipse(w * 0.5, h * 0.95, w * 0.26, h * 0.26, 0, Math.PI, 0); x.fill();
  return c;
}
