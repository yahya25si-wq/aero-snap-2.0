/** Tiny UI helpers: DOM builder, toasts, modals. */
export const $ = (sel, root = document) => root.querySelector(sel);
export const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];

export function el(tag, attrs = {}, ...kids) {
  const n = document.createElement(tag);
  for (const [k, v] of Object.entries(attrs)) {
    if (v == null || v === false) continue;
    if (k === 'class') n.className = v; else if (k === 'text') n.textContent = v;
    else if (k.startsWith('on')) n.addEventListener(k.slice(2), v); else n.setAttribute(k, v === true ? '' : v);
  }
  kids.flat().forEach((c) => c != null && n.append(c.nodeType ? c : document.createTextNode(c)));
  return n;
}

export function toast(message, type = 'info') {
  const region = $('#toastRegion'); if (!region) return;
  const t = el('div', { class: `toast toast-${type}`, role: type === 'error' ? 'alert' : 'status' }, message);
  region.append(t);
  requestAnimationFrame(() => t.classList.add('is-in'));
  setTimeout(() => { t.classList.remove('is-in'); setTimeout(() => t.remove(), 250); }, type === 'error' ? 6000 : 3200);
}

const focusStack = [];
export function openModal(modal) {
  if (!modal.hidden) return;
  focusStack.push([modal, document.activeElement]); modal.hidden = false; document.body.classList.add('modal-open');
  requestAnimationFrame(() => (modal.querySelector('[data-autofocus]') || modal.querySelector('button, [href], input'))?.focus());
}
export function closeModal(modal) {
  if (modal.hidden) return;
  modal.hidden = true;
  const i = focusStack.findIndex(([m]) => m === modal), [, prev] = i >= 0 ? focusStack.splice(i, 1)[0] : [];
  if (!$$('.modal').some((m) => !m.hidden)) document.body.classList.remove('modal-open');
  if (prev && document.contains(prev) && prev.offsetParent !== null) prev.focus();
}
export function wireModals() {
  document.addEventListener('keydown', (e) => { if (e.key !== 'Escape') return; const open = $$('.modal').filter((m) => !m.hidden); if (open.length) closeModal(open[open.length - 1]); });
  $$('.modal').forEach((m) => {
    m.addEventListener('click', (e) => { if (e.target === m || e.target.closest('[data-close]')) closeModal(m); });
    m.addEventListener('keydown', (e) => {
      if (e.key === 'Tab') { const f = $$('button:not([disabled]), [href], input:not([disabled]), select', m).filter((x) => x.offsetParent !== null); if (!f.length) return;
        const a = f[0], z = f[f.length - 1]; if (e.shiftKey && document.activeElement === a) { e.preventDefault(); z.focus(); } else if (!e.shiftKey && document.activeElement === z) { e.preventDefault(); a.focus(); } }
    });
  });
}

export const LOCK_SVG = '<svg viewBox="0 0 20 20" width="12" height="12" fill="currentColor" aria-hidden="true"><path d="M6 8V6a4 4 0 118 0v2h1a1 1 0 011 1v8a1 1 0 01-1 1H5a1 1 0 01-1-1V9a1 1 0 011-1zm2 0h4V6a2 2 0 10-4 0z"/></svg>';
export const TIER_RANK = { free: 0, pro: 1, premium: 2 };

/** Terjemahan dari Laravel (lang/id/js.php) lewat window.__t. */
export function t(key, vars = {}) {
  let s = (window.__t && window.__t[key]) ?? key;
  for (const [k, v] of Object.entries(vars)) s = s.replaceAll(':' + k, v);
  return s;
}
export const TIER_LABEL = [t('tier_free'), t('tier_pro'), t('tier_premium')];
