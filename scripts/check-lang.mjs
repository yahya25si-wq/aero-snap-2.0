// Memastikan setiap kunci terjemahan yang dipakai di Blade/PHP/JS ada di lang/id.
import { readFileSync, readdirSync, statSync } from 'node:fs';
import { join } from 'node:path';
import dict from './lang-id.mjs';
const root = join(import.meta.dirname, '..');
const files = []; (function walk(d) { for (const f of readdirSync(d)) { const p = join(d, f); if (/node_modules|vendor|storage|public|lang|docs/.test(p)) continue; statSync(p).isDirectory() ? walk(p) : /\.(php|js)$/.test(p) && files.push(p); } })(join(root, 'app')), (function w(d){})(0);
for (const d of ['resources']) (function walk(d) { for (const f of readdirSync(d)) { const p = join(d, f); statSync(p).isDirectory() ? walk(p) : /\.(php|js)$/.test(p) && files.push(p); } })(join(root, d));
const get = (path) => path.split('.').reduce((o, k) => (o == null ? o : o[k]), dict);
let bad = 0;
for (const f of files) {
  const src = readFileSync(f, 'utf8');
  for (const m of src.matchAll(/__\('([a-z_]+(?:\.[a-z_0-9]+)+)'/g)) { if (!m[1].endsWith('_') && get(m[1]) === undefined) { console.log('MISSING', m[1], 'in', f.replace(root, '')); bad++; } }
  for (const m of src.matchAll(/\bt\('([a-z_0-9]+)'/g)) { if (!f.endsWith('.js')) continue; if (!m[1].endsWith('_') && dict.js[m[1]] === undefined) { console.log('MISSING js.' + m[1], 'in', f.replace(root, '')); bad++; } }
}
// dynamic keys we know are built at runtime
for (const k of ['pay.status.unpaid', 'pay.status.success_demo', 'pay.show.sim_success', 'pay.show.sim_failed', 'pay.show.sim_expired', 'pay.flash_failed', 'pay.flash_expired', 'studio.tab_layout', 'studio.tab_gallery', 'profile.st_active', 'profile.st_queued', 'profile.st_expired', 'tiers.pro', 'js.cam_unknown_t', 'js.cam_insecure_m', 'js.tier_pro', 'studio.features.pan', 'studio.quality.ultra'])
  if (get(k) === undefined) { console.log('MISSING dynamic', k); bad++; }
console.log(bad ? `${bad} kunci hilang` : `OK — ${files.length} file diperiksa, semua kunci terjemahan ada`);
process.exit(bad ? 1 : 0);
