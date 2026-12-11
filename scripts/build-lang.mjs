import { writeFileSync, mkdirSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, join } from 'node:path';
import dict from './lang-id.mjs';

const root = join(dirname(fileURLToPath(import.meta.url)), '..', 'lang', 'id');
mkdirSync(root, { recursive: true });
const q = (s) => "'" + String(s).replace(/\\/g, '\\\\').replace(/'/g, "\\'") + "'";
const php = (v, d = 1) => {
  const pad = '    '.repeat(d), end = '    '.repeat(d - 1);
  if (Array.isArray(v)) return '[\n' + v.map((x) => `${pad}${php(x, d + 1)},`).join('\n') + `\n${end}]`;
  if (v && typeof v === 'object') return '[\n' + Object.entries(v).map(([k, x]) => `${pad}${q(k)} => ${php(x, d + 1)},`).join('\n') + `\n${end}]`;
  return q(v);
};
for (const [file, content] of Object.entries(dict)) writeFileSync(join(root, `${file}.php`), `<?php\n\n// Dihasilkan dari scripts/lang-id.mjs\nreturn ${php(content)};\n`);
console.log('lang files:', Object.keys(dict).join(', '));
