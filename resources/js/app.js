import { toast, t } from './studio/ui.js';

// Mobile navigation
document.querySelectorAll('[data-nav-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const menu = document.getElementById(btn.getAttribute('aria-controls'));
        const open = menu.hidden;
        menu.hidden = !open;
        btn.setAttribute('aria-expanded', String(open));
    });
});

// Flash messages from the server → toast
if (window.__flash) toast(window.__flash.message, window.__flash.type);

// Page modules load only where needed
const studio = document.getElementById('studio-root');
if (studio) import('./studio/studio.js').then((m) => m.initStudio(studio));
if (document.querySelector('[data-landing]')) import('./landing.js').then((m) => m.initLanding());

// Salin teks (nomor rekening demo)
document.addEventListener('click', async (e) => {
    const b = e.target.closest('[data-copy]'); if (!b) return;
    try { await navigator.clipboard.writeText(b.dataset.copy); toast(t('copied'), 'success'); }
    catch { const a = document.createElement('textarea'); a.value = b.dataset.copy; document.body.append(a); a.select(); try { document.execCommand('copy'); toast(t('copied'), 'success'); } catch { toast(t('copy_fail'), 'error'); } a.remove(); }
});

// QR demo & hitung mundur
const qr = document.querySelector('[data-qr]');
if (qr) import('./qr.js').then((m) => { qr.innerHTML = m.qrSvg(qr.dataset.qr, { scale: 6 }); qr.firstElementChild.setAttribute('class', 'h-auto w-full'); });
const cd = document.querySelector('[data-countdown]');
if (cd) { const end = new Date(cd.dataset.countdown).getTime(); const tick = () => { const s = Math.max(0, Math.round((end - Date.now()) / 1000)); cd.textContent = String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0'); if (!s) location.reload(); }; tick(); setInterval(tick, 1000); }

// Pilih bank otomatis memilih metode "Transfer Bank"
document.querySelectorAll('#bankList input').forEach((i) => i.addEventListener('change', () => { const r = document.querySelector('input[name=payment_method][value=bank]'); if (r) r.checked = true; }));
