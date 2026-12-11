// Generates database/data/catalog.json — single source of truth for layouts,
// frames, stickers and filters. Run: node scripts/build-catalog.mjs
// All sticker artwork below is original vector art authored for Aero.Snap.
import { writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, join } from 'node:path';
import { frameCat, stickerCat, layoutName, filterName, frameName, stickerName } from './catalog-id.mjs';

const out = join(dirname(fileURLToPath(import.meta.url)), '..', 'database', 'data', 'catalog.json');

/* ---------------- LAYOUTS ---------------- */
const grid = (c, r) => Array.from({ length: c * r }, (_, i) => [i % c, Math.floor(i / c), 1, 1]);
const layout = (slug, name, sub, tier, cols, rows, cells, o = {}) => ({
  slug, name, subtitle: sub, tier,
  config: { cols, rows, unit: o.unit || [540, 720], cells, footer: o.footer || 0, gap: o.gap ?? 16, pad: o.pad ?? 40 },
});
const layouts = [
  layout('1-single', '1 Photo', 'Single portrait', 'free', 1, 1, grid(1, 1)),
  layout('2-horizontal', '2 Photos — Horizontal', 'Side by side', 'free', 2, 1, grid(2, 1)),
  layout('2-vertical', '2 Photos — Vertical', 'Stacked', 'free', 1, 2, grid(1, 2)),
  layout('3-vertical', '3 Photos — Vertical', 'Stacked', 'free', 1, 3, grid(1, 3)),
  layout('3-horizontal', '3 Photos — Horizontal', 'Side by side', 'free', 3, 1, grid(3, 1)),
  layout('4-vertical', '4 Photos — Vertical Strip', 'Vertical strip', 'free', 1, 4, grid(1, 4)),
  layout('4-grid', '4 Photos — 2 × 2', 'Square grid', 'free', 2, 2, grid(2, 2)),
  layout('4-horizontal', '4 Photos — Horizontal Strip', 'Horizontal strip', 'free', 4, 1, grid(4, 1)),
  layout('6-grid', '6 Photos — 2 × 3', 'Tall grid', 'free', 2, 3, grid(2, 3)),
  layout('6-horizontal', '6 Photos — 3 × 2', 'Wide grid', 'free', 3, 2, grid(3, 2)),
  layout('8-grid', '8 Photos — 2 × 4', 'Tall grid', 'pro', 2, 4, grid(2, 4), { gap: 12, pad: 32 }),
  layout('9-grid', '9 Photos — 3 × 3', 'Square grid', 'pro', 3, 3, grid(3, 3), { gap: 12, pad: 32 }),
  layout('polaroid', 'Polaroid', 'One photo, wide caption', 'pro', 1, 1, grid(1, 1), { unit: [600, 600], footer: 200, pad: 44 }),
  layout('classic-strip', 'Classic Photostrip', '4 photos, caption footer', 'pro', 1, 4, grid(1, 4), { unit: [480, 360], footer: 150, pad: 36, gap: 14 }),
  layout('premium-strip', 'Premium Photostrip', '3 square photos, wide footer', 'premium', 1, 3, grid(1, 3), { unit: [540, 540], footer: 230, pad: 44, gap: 18 }),
  layout('collage-5', 'Collage — 1 + 4', 'Hero photo with four small', 'premium', 4, 4,
    [[0, 0, 4, 3], [0, 3, 1, 1], [1, 3, 1, 1], [2, 3, 1, 1], [3, 3, 1, 1]], { unit: [270, 360], pad: 36, gap: 14 }),
].map((l, i) => ({ ...l, sort_order: i }));

/* ---------------- FILTERS ---------------- */
// b brightness, c contrast, s saturation, e exposure, t temperature (-1..1),
// sepia/gray mix 0..1, fade lift 0..1, tint [r,g,b,amount], vignette, grain
const filters = [
  ['original', 'Original', 'free', {}],
  ['bright', 'Bright', 'free', { b: 0.08, c: 0.04, s: 0.1, e: 0.15 }],
  ['warm', 'Warm', 'free', { t: 0.35, s: 0.08, b: 0.02 }],
  ['bw', 'Black & White', 'free', { gray: 1, c: 0.18 }],
  ['cool', 'Cool', 'pro', { t: -0.35, s: 0.05, b: 0.02 }],
  ['vintage', 'Vintage', 'pro', { sepia: 0.45, c: -0.05, fade: 0.1, t: 0.12, vignette: 0.35, grain: 0.05 }],
  ['retro', 'Retro', 'pro', { s: 0.25, c: 0.12, t: 0.2, tint: [255, 170, 120, 0.1], vignette: 0.25 }],
  ['soft', 'Soft', 'pro', { c: -0.18, b: 0.06, s: -0.05, fade: 0.12 }],
  ['contrast', 'Contrast', 'pro', { c: 0.4, s: 0.12 }],
  ['film', 'Film', 'premium', { c: 0.15, s: -0.12, fade: 0.14, tint: [20, 60, 70, 0.1], vignette: 0.3, grain: 0.09 }],
  ['dreamy', 'Dreamy', 'premium', { b: 0.1, c: -0.14, s: 0.12, fade: 0.16, tint: [255, 190, 230, 0.12], vignette: 0.15 }],
].map(([slug, name, tier, config], i) => ({ slug, name, tier, config, sort_order: i }));

/* ---------------- FRAMES ---------------- */
// colors: [background, accent, accent2, text]
const F = (slug, name, category, tier, painter, colors, t = 14, extra = {}) =>
  ({ slug, name, category, tier, painter, config: { colors, t, ...extra } });
const frames = [
  F('classic-white', 'Classic White', 'Classic', 'free', 'plain', ['#FFFFFF', '#243B53', '#243B53', '#243B53']),
  F('classic-black', 'Classic Black', 'Classic', 'free', 'plain', ['#111827', '#F9FAFB', '#F9FAFB', '#F9FAFB']),
  F('classic-cream', 'Classic Cream', 'Classic', 'free', 'keyline', ['#FBF7EE', '#C9B89A', '#C9B89A', '#6B5B45'], 6),
  F('classic-double', 'Classic Double', 'Classic', 'free', 'double', ['#FFFFFF', '#243B53', '#243B53', '#243B53'], 5),
  F('mini-mist', 'Mist', 'Minimalist', 'free', 'plain', ['#EAF4FF', '#326FA6', '#326FA6', '#243B53']),
  F('mini-line', 'Fine Line', 'Minimalist', 'free', 'keyline', ['#FFFFFF', '#326FA6', '#326FA6', '#243B53'], 4),
  F('mini-grey', 'Soft Grey', 'Minimalist', 'free', 'keyline', ['#F1F3F5', '#ADB5BD', '#ADB5BD', '#495057'], 4),
  F('pastel-pink', 'Pink Dots', 'Pastel', 'free', 'dots', ['#FDE4EC', '#F7B6CE', '#F7B6CE', '#9B4E6B']),
  F('pastel-lavender', 'Lavender Stripes', 'Pastel', 'pro', 'stripes', ['#E9E4FA', '#CFC6F4', '#CFC6F4', '#5B4E9A']),
  F('pastel-mint', 'Mint Checker', 'Pastel', 'pro', 'checker', ['#E2F5EC', '#BDE6D2', '#BDE6D2', '#2F6B52']),
  F('pastel-peach', 'Peach Glow', 'Pastel', 'pro', 'gradient', ['#FFE8D6', '#FFC9D6', '#FFC9D6', '#9A5A4A']),
  F('blue-classic', 'Blue Classic', 'Blue Collection', 'free', 'double', ['#CFE5FA', '#326FA6', '#326FA6', '#243B53'], 7),
  F('blue-sky', 'Blue Sky', 'Blue Collection', 'free', 'gradient', ['#EAF4FF', '#8DBCE5', '#8DBCE5', '#243B53']),
  F('blue-ocean', 'Deep Ocean', 'Blue Collection', 'pro', 'gradient', ['#326FA6', '#243B53', '#243B53', '#FFFFFF']),
  F('blue-dots', 'Blue Dots', 'Blue Collection', 'pro', 'dots', ['#326FA6', '#8DBCE5', '#8DBCE5', '#FFFFFF']),
  F('blue-stripes', 'Blue Stripes', 'Blue Collection', 'pro', 'stripes', ['#EAF4FF', '#CFE5FA', '#CFE5FA', '#326FA6']),
  F('blue-stars', 'Night Stars', 'Blue Collection', 'pro', 'stars', ['#243B53', '#CFE5FA', '#8DBCE5', '#FFFFFF']),
  F('blue-art', 'Blue Art', 'Blue Collection', 'free', 'image', ['#FFFFFF', '#326FA6', '#326FA6', '#243B53'], 0, { src: '/images/frames/frame-blue.png' }),
  F('romantic-hearts', 'Hearts', 'Romantic', 'pro', 'hearts', ['#FFE3EC', '#F06292', '#F8A5C2', '#8E2457']),
  F('romantic-blush', 'Blush', 'Romantic', 'pro', 'gradient', ['#FFF1F5', '#F9C5D5', '#F9C5D5', '#8E2457']),
  F('romantic-night', 'Midnight Love', 'Romantic', 'premium', 'hearts', ['#3B1F3F', '#F48FB1', '#CE93D8', '#FDE4EC']),
  F('vintage-sepia', 'Sepia', 'Vintage', 'pro', 'vintage', ['#E9D9B8', '#8C6A3F', '#8C6A3F', '#5A4326']),
  F('vintage-film', 'Film Strip', 'Vintage', 'pro', 'film', ['#1A1A1A', '#F5E7C8', '#F5E7C8', '#F5E7C8']),
  F('vintage-tape', 'Taped Memories', 'Vintage', 'premium', 'tape', ['#F3ECDD', '#E8C547', '#D98E73', '#5A4326']),
  F('birthday-bunting', 'Bunting', 'Birthday', 'pro', 'bunting', ['#FFF4D6', '#326FA6', '#F7B6CE', '#243B53']),
  F('birthday-confetti', 'Confetti', 'Birthday', 'pro', 'confetti', ['#E7F1FF', '#326FA6', '#F7B6CE', '#243B53']),
  F('birthday-blue-art', 'Blue Birthday Art', 'Birthday', 'free', 'image', ['#FFFFFF', '#326FA6', '#326FA6', '#243B53'], 0, { src: '/images/frames/frame-blue-birtday.png' }),
  F('party-neon', 'Neon Party', 'Party', 'premium', 'confetti', ['#1B1B3A', '#FF4FA3', '#4FD1FF', '#FFFFFF']),
  F('party-disco', 'Disco Floor', 'Party', 'premium', 'checker', ['#243B53', '#326FA6', '#326FA6', '#FFFFFF']),
  F('floral-garden', 'Garden', 'Floral', 'pro', 'flowers', ['#FFF0F5', '#F48FB1', '#7CC47F', '#8E2457']),
  F('floral-meadow', 'Meadow', 'Floral', 'pro', 'flowers', ['#EAF7E4', '#FFD54F', '#7CC47F', '#2F6B3A']),
  F('floral-lavender', 'Lavender Bloom', 'Floral', 'premium', 'flowers', ['#EEE8FB', '#9D8DDB', '#B39DDB', '#4A3F8A']),
  F('cute-scallop', 'Scallop', 'Cute', 'pro', 'scallop', ['#FFE9F3', '#F7B6CE', '#F7B6CE', '#9B4E6B']),
  F('cute-tape', 'Washi Tape', 'Cute', 'pro', 'tape', ['#FFF9E5', '#8DBCE5', '#F7B6CE', '#243B53']),
  F('cute-stars', 'Little Stars', 'Cute', 'pro', 'stars', ['#FFF6D5', '#FFC83D', '#F7B6CE', '#7A5A00']),
  F('season-snow', 'Snowfall', 'Seasonal', 'pro', 'snow', ['#DCEBFA', '#FFFFFF', '#8DBCE5', '#243B53']),
  F('season-autumn', 'Autumn Leaves', 'Seasonal', 'pro', 'leaves', ['#FBE9D0', '#D2691E', '#E0A030', '#6B3A12']),
  F('season-holiday', 'Holiday', 'Seasonal', 'premium', 'bunting', ['#FFF5F5', '#C62828', '#2E7D32', '#7F1D1D']),
  F('premium-gold', 'Gold Foil', 'Premium Exclusive', 'premium', 'foil', ['#1F2A44', '#F6D77A', '#B8860B', '#F6D77A'], 16),
  F('premium-rosegold', 'Rose Gold', 'Premium Exclusive', 'premium', 'foil', ['#FBEFEA', '#E8B4A0', '#B76E79', '#7A4A42'], 16),
  F('premium-aurora', 'Aurora', 'Premium Exclusive', 'premium', 'sparkle', ['#243B53', '#8DBCE5', '#C9C3F0', '#FFFFFF']),
  F('premium-pearl', 'Pearl', 'Premium Exclusive', 'premium', 'sparkle', ['#F5F7FF', '#C9C3F0', '#8DBCE5', '#243B53']),
].map((f, i) => ({ ...f, sort_order: i }));

/* ---------------- STICKERS ---------------- */
const svg = (inner) => `<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 100 100">${inner}</svg>`;
const HEART = 'M50 88C20 66 8 46 8 30 8 16 19 8 31 8c9 0 16 5 19 12 3-7 10-12 19-12 12 0 23 8 23 22 0 16-12 36-42 58z';
const heart = (fill, hl = '#fff') => svg(`<path d="${HEART}" fill="${fill}"/><path d="M24 24c3-6 9-8 14-6" stroke="${hl}" stroke-opacity=".7" stroke-width="5" stroke-linecap="round" fill="none"/>`);
const starPts = (n, R, r, rot = -90) => Array.from({ length: n * 2 }, (_, i) => {
  const a = ((rot + (i * 180) / n) * Math.PI) / 180; const k = i % 2 ? r : R;
  return `${(50 + k * Math.cos(a)).toFixed(1)},${(50 + k * Math.sin(a)).toFixed(1)}`;
}).join(' ');
const star = (fill, stroke = '#fff') => svg(`<polygon points="${starPts(5, 44, 19)}" fill="${fill}" stroke="${stroke}" stroke-width="3" stroke-linejoin="round"/>`);
const SPARK = 'M50 4C54 36 64 46 96 50 64 54 54 64 50 96 46 64 36 54 4 50 36 46 46 36 50 4z';
const sparkle = (fill) => svg(`<path d="${SPARK}" fill="${fill}"/>`);
const flower = (n, petal, center, rx = 13, ry = 26, stroke = 'none') => svg(
  Array.from({ length: n }, (_, i) => `<ellipse cx="50" cy="28" rx="${rx}" ry="${ry * 0.62}" fill="${petal}" stroke="${stroke}" transform="rotate(${(360 / n) * i} 50 50)"/>`).join('') +
  `<circle cx="50" cy="50" r="12" fill="${center}"/>`);
const face = (fill, ears, extra = '') => svg(`${ears}<circle cx="50" cy="56" r="34" fill="${fill}"/>${extra}<circle cx="38" cy="54" r="4" fill="#243B53"/><circle cx="62" cy="54" r="4" fill="#243B53"/><circle cx="30" cy="64" r="6" fill="#FF9EB5" opacity=".7"/><circle cx="70" cy="64" r="6" fill="#FF9EB5" opacity=".7"/><path d="M44 66q6 6 12 0" stroke="#243B53" stroke-width="3" fill="none" stroke-linecap="round"/>`);
const balloon = (c) => svg(`<path d="M50 8C30 8 20 24 20 40c0 20 18 34 30 38 12-4 30-18 30-38C80 24 70 8 50 8z" fill="${c}"/><path d="M50 78l-5 8h10z" fill="${c}"/><path d="M50 86c-8 6 8 8 0 14" stroke="#526A80" stroke-width="2" fill="none"/><path d="M34 22c4-6 10-8 15-8" stroke="#fff" stroke-opacity=".6" stroke-width="5" stroke-linecap="round" fill="none"/>`);
const snowflake = svg(`<g stroke="#8DBCE5" stroke-width="6" stroke-linecap="round" fill="none">${[0, 60, 120].map((r) => `<g transform="rotate(${r} 50 50)"><line x1="50" y1="8" x2="50" y2="92"/><path d="M40 20l10 10 10-10M40 80l10-10 10 10"/></g>`).join('')}</g>`);

const S = (slug, name, category, tier, s) => ({ slug, name, category, tier, svg: s });
const stickers = [
  S('heart-pink', 'Pink Heart', 'Hearts', 'free', heart('#F48FB1')),
  S('heart-red', 'Red Heart', 'Hearts', 'free', heart('#E53958')),
  S('heart-blue', 'Blue Heart', 'Hearts', 'free', heart('#5B9BD5')),
  S('heart-double', 'Double Heart', 'Hearts', 'pro', svg(`<g transform="translate(4 10) scale(.66)"><path d="${HEART}" fill="#F06292"/></g><g transform="translate(36 24) scale(.6)"><path d="${HEART}" fill="#CE93D8"/></g>`)),
  S('heart-sparkle', 'Sparkle Heart', 'Hearts', 'pro', svg(`<g transform="scale(.9) translate(2 6)"><path d="${HEART}" fill="#FF8FB1"/></g><path d="${SPARK}" fill="#fff" transform="translate(62 4) scale(.3)"/>`)),
  S('daisy', 'Daisy', 'Flowers', 'free', flower(10, '#fff', '#FFC83D', 8, 26, '#E3ECF5')),
  S('sakura', 'Sakura', 'Flowers', 'free', flower(5, '#F9B8CE', '#E8648B', 15, 28)),
  S('tulip', 'Tulip', 'Flowers', 'pro', svg(`<path d="M50 90V52" stroke="#4CAF50" stroke-width="5" stroke-linecap="round"/><path d="M50 78c10-4 16-10 18-18-10 0-16 6-18 18z" fill="#66BB6A"/><path d="M30 20c0 22 8 36 20 36s20-14 20-36c-8 4-12 0-20-8-8 8-12 12-20 8z" fill="#F06292"/>`)),
  S('sunflower', 'Sunflower', 'Flowers', 'pro', flower(14, '#FFC83D', '#6D4C41', 9, 30)),
  S('rose', 'Rose', 'Flowers', 'premium', svg(`<circle cx="50" cy="50" r="36" fill="#E53958"/><path d="M50 22c16 0 26 12 22 26-3 10-14 14-22 10-10-4-10-18 0-20 8-1 10 8 4 10" stroke="#FFB3C1" stroke-width="4" fill="none" stroke-linecap="round"/>`)),
  S('star-yellow', 'Gold Star', 'Stars', 'free', star('#FFC83D')),
  S('star-blue', 'Blue Star', 'Stars', 'free', star('#5B9BD5')),
  S('sparkle-gold', 'Gold Sparkle', 'Stars', 'free', sparkle('#FFC83D')),
  S('twinkle', 'Twinkle', 'Stars', 'pro', svg(`<path d="${SPARK}" fill="#8DBCE5"/><path d="${SPARK}" fill="#fff" transform="translate(32 32) scale(.36)"/>`)),
  S('star-burst', 'Starburst', 'Stars', 'pro', svg(`<polygon points="${starPts(12, 46, 30)}" fill="#F7B6CE"/><polygon points="${starPts(12, 34, 22)}" fill="#fff"/>`)),
  S('smiley', 'Smiley', 'Cute', 'free', svg(`<circle cx="50" cy="50" r="40" fill="#FFD54F"/><circle cx="36" cy="42" r="5" fill="#243B53"/><circle cx="64" cy="42" r="5" fill="#243B53"/><path d="M30 58q20 22 40 0" stroke="#243B53" stroke-width="5" fill="none" stroke-linecap="round"/>`)),
  S('cat', 'Kitty', 'Cute', 'pro', face('#FFE0B2', '<path d="M18 40L22 8l22 16zM82 40L78 8 56 24z" fill="#FFE0B2"/>', '<path d="M28 70h-14M28 74l-12 6M72 70h14M72 74l12 6" stroke="#243B53" stroke-width="2" stroke-linecap="round"/>')),
  S('bear', 'Teddy', 'Cute', 'pro', face('#C69C6D', '<circle cx="24" cy="26" r="14" fill="#C69C6D"/><circle cx="76" cy="26" r="14" fill="#C69C6D"/>', '<ellipse cx="50" cy="66" rx="12" ry="9" fill="#E8CFA8"/>')),
  S('bunny', 'Bunny', 'Cute', 'pro', face('#fff', '<ellipse cx="36" cy="22" rx="9" ry="22" fill="#fff" stroke="#E3ECF5" stroke-width="2"/><ellipse cx="64" cy="22" rx="9" ry="22" fill="#fff" stroke="#E3ECF5" stroke-width="2"/>', '')),
  S('cloud', 'Cloud', 'Cute', 'free', svg(`<path d="M26 74a18 18 0 010-36 22 22 0 0142-6 18 18 0 0112 34 14 14 0 01-6 8z" fill="#fff" stroke="#CFE5FA" stroke-width="4"/>`)),
  S('rainbow', 'Rainbow', 'Cute', 'pro', svg(['#EF5350', '#FFA726', '#FFEE58', '#66BB6A', '#42A5F5'].map((c, i) => `<path d="M${10 + i * 7} 78a${40 - i * 7} ${40 - i * 7} 0 0180 0" transform="translate(0 0)" stroke="${c}" stroke-width="7" fill="none"/>`).join('').replace(/M(\d+) 78a(\d+) \d+ 0 0180 0/g, (m, x, r) => `M${x} 78a${r} ${r} 0 01${100 - 2 * x} 0`))),
  S('balloon-red', 'Red Balloon', 'Birthday', 'free', balloon('#E53958')),
  S('balloon-blue', 'Blue Balloon', 'Birthday', 'free', balloon('#5B9BD5')),
  S('gift', 'Gift', 'Birthday', 'pro', svg(`<rect x="14" y="40" width="72" height="48" rx="6" fill="#F06292"/><rect x="10" y="30" width="80" height="16" rx="5" fill="#F8A5C2"/><rect x="45" y="30" width="10" height="58" fill="#FFD54F"/><path d="M50 30c-14-18-26-6-14 0zM50 30c14-18 26-6 14 0z" fill="#FFD54F"/>`)),
  S('cake', 'Cake', 'Birthday', 'pro', svg(`<rect x="16" y="52" width="68" height="34" rx="6" fill="#F8A5C2"/><path d="M16 62q9 10 17 0t17 0 17 0 17 0v-6H16z" fill="#fff"/><rect x="47" y="30" width="6" height="22" fill="#8DBCE5"/><path d="M50 14c6 6 4 12 0 14-4-2-6-8 0-14z" fill="#FFB300"/>`)),
  S('party-hat', 'Party Hat', 'Birthday', 'pro', svg(`<path d="M50 10L82 88H18z" fill="#8DBCE5"/><path d="M38 52l24 8M30 72l40 8" stroke="#fff" stroke-width="5"/><circle cx="50" cy="10" r="7" fill="#F7B6CE"/>`)),
  S('confetti-burst', 'Confetti Burst', 'Birthday', 'premium', svg(['#F06292', '#4FC3F7', '#FFD54F', '#81C784', '#BA68C8'].flatMap((c, i) => [`<rect x="${14 + i * 17}" y="${20 + ((i * 29) % 50)}" width="9" height="16" rx="2" fill="${c}" transform="rotate(${i * 37} ${18 + i * 17} ${28 + ((i * 29) % 50)})"/>`, `<circle cx="${80 - i * 15}" cy="${72 - ((i * 13) % 40)}" r="5" fill="${c}"/>`]).join(''))),
  S('ribbon-bow', 'Bow', 'Love', 'pro', svg(`<path d="M50 50L16 30v40zM50 50l34-20v40z" fill="#F06292"/><circle cx="50" cy="50" r="9" fill="#EC407A"/><path d="M44 58l-8 28 14-8 14 8-8-28" fill="#F8A5C2"/>`)),
  S('cupid-arrow', 'Cupid Arrow', 'Love', 'premium', svg(`<g transform="translate(8 8) scale(.78)"><path d="${HEART}" fill="#E53958"/></g><path d="M8 92L92 8" stroke="#8D6E63" stroke-width="5" stroke-linecap="round"/><path d="M92 8l-4 20-16-16zM8 92l4-20 16 16z" fill="#8DBCE5"/>`)),
  S('love-letter', 'Love Letter', 'Love', 'pro', svg(`<rect x="10" y="26" width="80" height="52" rx="6" fill="#fff" stroke="#CFE5FA" stroke-width="3"/><path d="M12 30l38 28 38-28" stroke="#CFE5FA" stroke-width="3" fill="none"/><g transform="translate(40 44) scale(.2)"><path d="${HEART}" fill="#E53958"/></g>`)),
  S('kiss-mark', 'Kiss Mark', 'Love', 'pro', svg(`<path d="M12 50c12-18 24-16 38-8 14-8 26-10 38 8-12 24-26 30-38 30S24 74 12 50z" fill="#E53958"/><path d="M14 50q36 8 72 0" stroke="#B71C3A" stroke-width="3" fill="none"/>`)),
  S('leaf', 'Leaf', 'Nature', 'free', svg(`<path d="M16 84C10 40 40 12 88 12c0 48-26 76-64 70z" fill="#66BB6A"/><path d="M16 84L62 38" stroke="#2E7D32" stroke-width="4" stroke-linecap="round"/>`)),
  S('sun', 'Sun', 'Nature', 'free', svg(`<g stroke="#FFB300" stroke-width="6" stroke-linecap="round">${Array.from({ length: 10 }, (_, i) => `<line x1="50" y1="8" x2="50" y2="20" transform="rotate(${i * 36} 50 50)"/>`).join('')}</g><circle cx="50" cy="50" r="26" fill="#FFD54F"/>`)),
  S('moon', 'Moon', 'Nature', 'pro', svg(`<path d="M64 10a40 40 0 100 80A34 34 0 0164 10z" fill="#FFE082"/><circle cx="76" cy="26" r="3" fill="#fff"/><circle cx="84" cy="48" r="2" fill="#fff"/>`)),
  S('butterfly', 'Butterfly', 'Nature', 'pro', svg(`<path d="M50 50C34 14 8 20 14 44c3 12 18 14 36 6zM50 50C66 14 92 20 86 44c-3 12-18 14-36 6z" fill="#8DBCE5"/><path d="M50 52C32 56 22 78 36 86c8 4 14-8 14-34zM50 52c18 4 28 26 14 34-8 4-14-8-14-34z" fill="#C9C3F0"/><path d="M50 36v34" stroke="#243B53" stroke-width="4" stroke-linecap="round"/>`)),
  S('crown', 'Crown', 'Decorative', 'premium', svg(`<path d="M12 76L8 28l26 22 16-30 16 30 26-22-4 48z" fill="#FFC83D" stroke="#E0A800" stroke-width="3" stroke-linejoin="round"/><rect x="12" y="76" width="76" height="10" rx="3" fill="#E0A800"/><circle cx="50" cy="60" r="5" fill="#E53958"/>`)),
  S('banner', 'Ribbon Banner', 'Decorative', 'pro', svg(`<path d="M8 34h84v32H8z" fill="#5B9BD5"/><path d="M8 40l-6 10 6 10zM92 40l6 10-6 10z" fill="#326FA6"/><path d="M12 70l14-6v12zM88 70l-14-6v12z" fill="#243B53" opacity=".4"/>`)),
  S('camera', 'Camera', 'Decorative', 'free', svg(`<rect x="10" y="28" width="80" height="54" rx="10" fill="#326FA6"/><rect x="34" y="20" width="24" height="12" rx="4" fill="#243B53"/><circle cx="50" cy="55" r="19" fill="#CFE5FA"/><circle cx="50" cy="55" r="11" fill="#243B53"/><circle cx="78" cy="38" r="3" fill="#fff"/>`)),
  S('sparkles-trio', 'Sparkle Trio', 'Decorative', 'premium', svg(`<path d="${SPARK}" fill="#FFC83D" transform="translate(22 18) scale(.6)"/><path d="${SPARK}" fill="#8DBCE5" transform="translate(4 4) scale(.28)"/><path d="${SPARK}" fill="#F7B6CE" transform="translate(66 62) scale(.3)"/>`)),
  S('bubble-hi', 'Speech Bubble', 'Decorative', 'free', svg(`<path d="M12 18h76a6 6 0 016 6v38a6 6 0 01-6 6H46L28 90V68H12a6 6 0 01-6-6V24a6 6 0 016-6z" fill="#fff" stroke="#326FA6" stroke-width="4"/><text x="50" y="52" text-anchor="middle" font-family="Arial,sans-serif" font-weight="700" font-size="26" fill="#326FA6">Hai!</text>`)),
  S('snowflake', 'Snowflake', 'Seasonal', 'pro', snowflake),
  S('pumpkin', 'Pumpkin', 'Seasonal', 'pro', svg(`<ellipse cx="50" cy="58" rx="38" ry="30" fill="#FB8C00"/><ellipse cx="50" cy="58" rx="18" ry="30" fill="#F57C00"/><path d="M48 28c0-8 4-14 12-16" stroke="#558B2F" stroke-width="6" fill="none" stroke-linecap="round"/>`)),
  S('pine-tree', 'Pine Tree', 'Seasonal', 'pro', svg(`<path d="M50 6L74 38H62l16 24H64l18 24H18l18-24H22l16-24H26z" fill="#2E7D32"/><rect x="44" y="86" width="12" height="10" fill="#6D4C41"/><circle cx="50" cy="20" r="4" fill="#FFD54F"/><circle cx="40" cy="58" r="3.5" fill="#E53958"/><circle cx="60" cy="74" r="3.5" fill="#FFD54F"/>`)),
].map((s, i) => ({ ...s, sort_order: i }));

layouts.forEach((l) => { [l.name, l.subtitle] = layoutName[l.slug]; });
filters.forEach((f) => { f.name = filterName[f.slug]; });
frames.forEach((f) => { f.name = frameName[f.slug]; f.category = frameCat[f.category]; });
stickers.forEach((s) => { s.name = stickerName[s.slug]; s.category = stickerCat[s.category]; });
for (const [k, arr] of Object.entries({ layouts, filters, frames, stickers })) arr.forEach((x) => { if (!x.name || (x.category === undefined && k !== 'layouts' && k !== 'filters')) throw new Error(`missing translation: ${k} ${x.slug}`); });
writeFileSync(out, JSON.stringify({ layouts, filters, frames, stickers }, null, 1));
console.log(`catalog: ${layouts.length} layouts, ${frames.length} frames, ${stickers.length} stickers, ${filters.length} filters -> ${out}`);
