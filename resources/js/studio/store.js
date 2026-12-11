/** Local gallery in IndexedDB. Falls back to memory when storage is unavailable (private mode). */
const DB = 'aerosnap', STORE = 'photos';
let dbp = null; const mem = [];

function open() {
  if (!dbp) dbp = new Promise((res, rej) => {
    if (!('indexedDB' in window)) return rej(new Error('no idb'));
    const r = indexedDB.open(DB, 1);
    r.onupgradeneeded = () => r.result.createObjectStore(STORE, { keyPath: 'id' });
    r.onsuccess = () => res(r.result); r.onerror = () => rej(r.error);
  });
  return dbp;
}
const tx = async (mode, fn) => { const db = await open(); return new Promise((res, rej) => { const t = db.transaction(STORE, mode), q = fn(t.objectStore(STORE)); t.oncomplete = () => res(q?.result); t.onerror = () => rej(t.error); }); };

export async function addPhoto(rec) {
  try { await tx('readwrite', (s) => s.put(rec)); } catch { mem.push(rec); }
}
export async function listPhotos() {
  try { const all = (await tx('readonly', (s) => s.getAll())) || []; return all.concat(mem).sort((a, b) => b.createdAt - a.createdAt); }
  catch { return [...mem].sort((a, b) => b.createdAt - a.createdAt); }
}
export async function removePhoto(id) {
  const i = mem.findIndex((m) => m.id === id); if (i >= 0) mem.splice(i, 1);
  try { await tx('readwrite', (s) => s.delete(id)); } catch { /* ignore */ }
}
