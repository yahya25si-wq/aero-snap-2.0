/**
 * Generator QR Code minimal (mode byte, koreksi error L, versi 1–6).
 * Dipakai hanya untuk QR DEMO. Algoritma mengikuti spesifikasi ISO 18004.
 */
const VERS = { 1: [26, 19, 7, 1], 2: [44, 34, 10, 1], 3: [70, 55, 15, 1], 4: [100, 80, 20, 1], 5: [134, 108, 26, 1], 6: [172, 136, 18, 2] }; // [total, data, ec per block, blocks]
const ALIGN = { 2: 18, 3: 22, 4: 26, 5: 30, 6: 34 };

const gfMul = (x, y) => { let z = 0; for (let i = 7; i >= 0; i--) { z = (z << 1) ^ ((z >>> 7) * 0x11d); z ^= ((y >>> i) & 1) * x; } return z; };
function rsDivisor(deg) {
  const r = new Array(deg).fill(0); r[deg - 1] = 1; let root = 1;
  for (let i = 0; i < deg; i++) { for (let j = 0; j < deg; j++) { r[j] = gfMul(r[j], root); if (j + 1 < deg) r[j] ^= r[j + 1]; } root = gfMul(root, 2); }
  return r;
}
function rsRemainder(data, div) {
  const r = new Array(div.length).fill(0);
  for (const b of data) { const f = b ^ r.shift(); r.push(0); div.forEach((c, i) => { r[i] ^= gfMul(c, f); }); }
  return r;
}

export function qrMatrix(text) {
  const bytes = [...new TextEncoder().encode(text)];
  const ver = Object.keys(VERS).map(Number).find((v) => bytes.length <= VERS[v][1] - 2);
  if (!ver) throw new Error('Teks QR terlalu panjang');
  const [total, dataLen, ecLen, blocks] = VERS[ver], size = 17 + ver * 4;

  // 1) data bits
  const bits = []; const put = (v, n) => { for (let i = n - 1; i >= 0; i--) bits.push((v >>> i) & 1); };
  put(4, 4); put(bytes.length, 8); bytes.forEach((b) => put(b, 8));
  put(0, Math.min(4, dataLen * 8 - bits.length)); while (bits.length % 8) bits.push(0);
  const data = []; for (let i = 0; i < bits.length; i += 8) data.push(parseInt(bits.slice(i, i + 8).join(''), 2));
  for (let pad = 0xec; data.length < dataLen; pad ^= 0xec ^ 0x11) data.push(pad);

  // 2) Reed-Solomon + interleave
  const per = dataLen / blocks, div = rsDivisor(ecLen), parts = [], ecs = [];
  for (let b = 0; b < blocks; b++) { const d = data.slice(b * per, (b + 1) * per); parts.push(d); ecs.push(rsRemainder(d, div)); }
  const all = []; for (let i = 0; i < per; i++) parts.forEach((p) => all.push(p[i])); for (let i = 0; i < ecLen; i++) ecs.forEach((e) => all.push(e[i]));
  if (all.length !== total) throw new Error('QR: panjang codeword salah');

  // 3) matrix
  const m = Array.from({ length: size }, () => new Array(size).fill(false)), fn = Array.from({ length: size }, () => new Array(size).fill(false));
  const set = (x, y, v) => { m[y][x] = v; fn[y][x] = true; };
  for (let i = 0; i < size; i++) { set(6, i, i % 2 === 0); set(i, 6, i % 2 === 0); }
  for (const [cx, cy] of [[3, 3], [size - 4, 3], [3, size - 4]]) for (let dy = -4; dy <= 4; dy++) for (let dx = -4; dx <= 4; dx++) {
    const x = cx + dx, y = cy + dy; if (x < 0 || y < 0 || x >= size || y >= size) continue; const d = Math.max(Math.abs(dx), Math.abs(dy)); set(x, y, d !== 2 && d !== 4);
  }
  if (ALIGN[ver]) { const c = ALIGN[ver]; for (let dy = -2; dy <= 2; dy++) for (let dx = -2; dx <= 2; dx++) set(c + dx, c + dy, Math.max(Math.abs(dx), Math.abs(dy)) !== 1); }
  const format = () => {
    let d = (1 << 3) | 0, r = d; for (let i = 0; i < 10; i++) r = (r << 1) ^ ((r >>> 9) * 0x537);
    const f = ((d << 10) | r) ^ 0x5412, bit = (i) => ((f >>> i) & 1) === 1;
    for (let i = 0; i <= 5; i++) set(8, i, bit(i)); set(8, 7, bit(6)); set(8, 8, bit(7)); set(7, 8, bit(8)); for (let i = 9; i < 15; i++) set(14 - i, 8, bit(i));
    for (let i = 0; i < 8; i++) set(size - 1 - i, 8, bit(i)); for (let i = 8; i < 15; i++) set(8, size - 15 + i, bit(i)); set(8, size - 8, true);
  };
  format();
  let k = 0;
  for (let right = size - 1; right >= 1; right -= 2) {
    if (right === 6) right = 5;
    for (let vert = 0; vert < size; vert++) for (let j = 0; j < 2; j++) {
      const x = right - j, up = ((right + 1) & 2) === 0, y = up ? size - 1 - vert : vert;
      if (!fn[y][x] && k < all.length * 8) { m[y][x] = ((all[k >>> 3] >>> (7 - (k & 7))) & 1) === 1; k++; }
    }
  }
  for (let y = 0; y < size; y++) for (let x = 0; x < size; x++) if (!fn[y][x] && (x + y) % 2 === 0) m[y][x] = !m[y][x]; // mask 0
  return m;
}

/** Menggambar QR ke elemen <svg> (string). */
export function qrSvg(text, { scale = 8, quiet = 4, fg = '#243B53', bg = '#FFFFFF' } = {}) {
  const m = qrMatrix(text), n = m.length + quiet * 2;
  const rects = []; m.forEach((row, y) => row.forEach((on, x) => on && rects.push(`<rect x="${x + quiet}" y="${y + quiet}" width="1" height="1"/>`)));
  return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${n} ${n}" width="${n * scale}" height="${n * scale}" shape-rendering="crispEdges"><rect width="${n}" height="${n}" fill="${bg}"/><g fill="${fg}">${rects.join('')}</g></svg>`;
}
