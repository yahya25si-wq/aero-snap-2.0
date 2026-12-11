# Aero.Snap 2.0

Photobooth digital berbasis web — *Setiap momen punya cerita.* Seluruh antarmuka berbahasa Indonesia.

## Instalasi
```bash
composer install
cp .env.example .env
php artisan key:generate
# set ADMIN_EMAIL & ADMIN_PASSWORD di .env (admin pertama; tidak bisa dibuat lewat form register)
touch database/database.sqlite        # atau atur DB_* untuk MySQL
php artisan migrate --seed
npm install && npm run build
php artisan serve                      # kamera butuh HTTPS atau localhost
```
Jadwal langganan kedaluwarsa: `php artisan schedule:work` (dev) atau cron `* * * * * php artisan schedule:run`.
Tes: `php artisan test`.

## Katalog studio
Layout, frame, stiker, dan filter dibuat oleh `node scripts/build-catalog.mjs` → `database/data/catalog.json` → `CatalogSeeder`
(`firstOrCreate`, jadi perubahan admin tidak tertimpa). Tier item: `free | basic | premium`. Batas fitur editor & kualitas ekspor: `config/aerosnap.php`.

## Yang perlu Anda isi
| Kebutuhan | Variabel / lokasi |
|---|---|
| Admin pertama | `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` |
| Email kontak | `CONTACT_EMAIL` |
| Pembayaran | mode DEMO aktif (`PAYMENT_DRIVER=demo`): QR & rekening bertanda demo, tanpa uang sungguhan |
| Google OAuth, Midtrans | belum dibangun; tidak ada tombol palsu |

Lihat `docs/AUDIT.md` dan `docs/PROGRESS.md`.
