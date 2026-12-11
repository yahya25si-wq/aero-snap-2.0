# Progress Aero.Snap 2.0

## Status per fase (master prompt final)
| Fase | Status |
|---|---|
| 1 Audit | Selesai (`docs/AUDIT.md`) |
| 2 Kamera & photobooth | Selesai, teruji di Chromium dengan kamera palsu (bukan webcam fisik / Safari / HP) |
| 3 Bahasa Indonesia | Selesai untuk beranda, studio, auth, paket, pembayaran, profil, halaman legal, pesan validasi, katalog (bingkai/stiker/filter), dan admin lama (teks statis). Pemeriksa: `node scripts/check-lang.mjs` |
| 4 Gambar & aset | Selesai: semua gambar lokal/SVG/canvas, tidak ada gambar eksternal, 0 broken image & 0 respons ≥400 pada uji beranda |
| 5 Paket & hak akses | Selesai: Gratis / Pro / Premium, tier di database, validasi backend, kolom `tier` bisa diubah admin |
| 6 Checkout demo | Selesai: QRIS demo, transfer bank demo (5 bank), status, simulasi, riwayat |
| 7 Admin | **Belum lengkap**: yang ada (pengguna, paket, transaksi, setujui/tolak) sudah Indonesia & memakai service baru. CRUD frame/stiker/filter/galeri, pengaturan aplikasi, dan identitas website **belum dibuat** |
| 8 Testing final | Parsial: JS teruji; **PHP belum pernah dijalankan** (lihat di bawah) |

## Belum dikerjakan
- Dasbor admin: CRUD bingkai, stiker, filter, galeri; pengaturan aplikasi & identitas website; grafik statistik.
- Lupa password (butuh konfigurasi email), tombol Google (sengaja **tidak ditampilkan** karena belum ada kredensial).
- Halaman login/register belum memakai layout baru (hanya diterjemahkan).

## Cara menguji (di komputermu)
```bash
composer install
php artisan migrate          # JANGAN migrate:fresh. Migrasi baru aman untuk data lama.
php artisan db:seed --class=PlanSeeder
php artisan db:seed --class=CatalogSeeder
npm install && npm run build
php artisan test
php artisan serve            # http://127.0.0.1:8000
```
Alur demo pembayaran: daftar → /packages → Berlangganan → QRIS/Transfer Bank → Lanjutkan → "Simulasikan Berhasil" → buka Studio Foto, item Pro terbuka.
Admin: isi `ADMIN_EMAIL` & `ADMIN_PASSWORD` di `.env`, lalu `php artisan db:seed --class=AdminSeeder`.

## Catatan teknis
- Bahasa: `lang/id/*.php` (dihasilkan dari `scripts/lang-id.mjs`; boleh diedit langsung). Locale dipaksa `id` lewat `config/aerosnap.php` (`AEROSNAP_LOCALE`).
- Pembayaran: `config/payment.php`, `App\Payments\PaymentGateway` (kontrak) + `DemoGateway`. Untuk Midtrans: buat `MidtransGateway`, daftarkan di `gateways`, set `PAYMENT_DRIVER`. Aktivasi langganan satu pintu: `App\Services\SubscriptionService`.
- Status demo disimpan di kolom baru `transactions.demo_status` (enum lama `pending|paid|rejected` tidak diubah).
- Bukti pembayaran lama (disk `public`) masih ada di data lama; alur baru tidak mengunggah bukti.
