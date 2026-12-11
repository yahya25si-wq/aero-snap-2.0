# Aero.Snap — Audit (Phase 1)

Stack: Laravel 13, PHP 8.3+, Blade, Tailwind 4, Vite 8, SQLite default (MySQL supported via `.env`).

## Sudah berfungsi (dipertahankan)
- Login / register / logout (`AuthController`, `RegisterController`), session regenerate, role `user|admin`.
- `AdminMiddleware` + grup rute `/admin` (auth + admin).
- CRUD paket (`Admin\PlanController`), toggle aktif.
- Checkout: upload bukti (jpg/png ≤2MB) → transaksi `pending`.
- Approve/reject transaksi dengan `DB::transaction` + `lockForUpdate`, subscription otomatis, antrian perpanjangan (mulai setelah langganan aktif berakhir).
- Photobooth lama: kamera, countdown 3/5/10, 9 layout, frame biru/putih, 4 stiker emoji, unduh, galeri tersembunyi.

## Setengah jadi
- Frame hanya 2 (kode), stiker hanya 4 emoji; tidak ada filter / editor / undo; PNG frame di `public/images/frames` tidak dipakai.
- Checkout: info bank "contoh" dan QRIS placeholder (benar bahwa tidak palsu, tapi belum bisa diisi admin).
- Dashboard admin hanya menghitung user.
- Tidak ada hak akses fitur berdasarkan membership.

## Bug / risiko ditemukan
| # | Temuan | Status |
|---|--------|--------|
| 1 | `User` tanpa relasi/helper langganan; tier tidak pernah dihitung | **Diperbaiki** (`User::tierRank()`, `Entitlements`) |
| 2 | Tidak ada validasi fitur premium di backend | **Diperbaiki** (catalog menahan aset terkunci; `/studio/export` & simpan foto memvalidasi) |
| 3 | Langganan `expired` tidak pernah diperbarui | **Diperbaiki** (`subscriptions:expire`, dijadwalkan per jam; tier juga dicek via tanggal) |
| 4 | Tidak ada seeder admin | **Diperbaiki** (`AdminSeeder` dari env) |
| 5 | Tidak ada rate limit login/register | **Diperbaiki** (`throttle:10,1`) |
| 6 | Bukti pembayaran disimpan di disk `public` (URL bisa ditebak, bisa dibuka siapa pun) | **Belum** → Phase 7 (pindah ke disk privat + route berotorisasi) |
| 7 | `payment_method` bebas teks, `amount` ikut `plan->price` (aman) tapi tanpa nomor invoice, tanpa expiry | **Belum** → Phase 7 |
| 8 | Admin plan form tidak punya field `tier` | Sementara default `basic` bila harga > 0; field UI → Phase 8 |
| 9 | Plan "Free" bisa muncul di halaman checkout (harga 0) | **Belum** → Phase 6 |
| 10 | Dashboard/user/transaksi admin tanpa pagination/search | **Belum** → Phase 8 |
| 11 | `composer.lock` tidak berubah: **tidak ada dependensi PHP baru** ditambahkan | Disengaja; Google OAuth & Midtrans akan memakai HTTP client bawaan |

## Kompatibilitas
- ID 9 layout lama dipertahankan (`2-horizontal` … `6-horizontal`), semua gratis.
- Rute lama dipertahankan (`/photobooth`, `/login`, `/register`, `/packages/*`, `/admin/*`).
- Kode lama diarsipkan di `docs/legacy/`.

## Audit tambahan (master prompt final)
- Aplikasi lokal sebelumnya: kamera "belum berjalan" dan gambar kosong. Penyebab yang bisa diverifikasi dari kode: `public/hot` tertinggal (Laravel menunjuk ke dev server Vite yang tidak jalan → JS/CSS tidak termuat), `public/build` usang, dan frame PNG tidak pernah dipakai. Sudah dibersihkan; jalankan `npm run build`.
- Teks Inggris tersisa di login, register, paket, checkout, dan admin → diterjemahkan.
- Checkout lama meminta unggah bukti transfer tanpa nomor invoice/kedaluwarsa → diganti alur demo (invoice, expiry, status).
- Halaman pembayaran/riwayat/profil sebelumnya tidak ada → dibuat.
