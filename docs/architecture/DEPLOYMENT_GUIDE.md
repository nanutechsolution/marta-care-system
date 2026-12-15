# DEPLOYMENT GUIDE — MARTA CARE SYSTEM

## Pengembangan lokal (terverifikasi 15-12-2026)

Situs Herd: `http://marta-care.test` (sudah di-link). Prasyarat: PHP 8.4 CLI (kode menargetkan ^8.3),
MySQL 8 dengan database `marta_care`, kredensial dari `.env` lokal (tidak masuk git).

```powershell
cd C:\Users\Nanu\marta-care
composer install
npm install
php artisan migrate:fresh --seed   # HANYA lokal; produksi tidak fresh!
npm run build
php artisan test
```

`.env` lokal wajib berisi (variabel admin hanya untuk seeder pertama, ganti segera):
`ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` (contoh dev lokal sudah terpasang — **wajib diganti** sebelum dipakai nyata).

## Produksi — checklist gate (semua harus selesai sebelum go-live)

Status saat dokumen ini ditulis (15-12-2026): **kode siap deploy; gate eksternal di bawah BELUM terpenuhi**
karena berada di luar kendali repo (domain yayasan, pengesahan CoA, data resmi kontak/legalitas).

1. [ ] **Domain + HTTPS** aktif (syarat mutlak PWA/service worker & login aman). Isi `APP_URL=https://…`.
2. [ ] `.env` produksi dari `.env.production.example`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` baru, kredensial DB server, `SESSION_SECURE_COOKIE=true`.
3. [ ] **Ganti kata sandi admin dev** (`ADMIN_PASSWORD` placeholder lokal) — buat admin produksi lewat seeder env sekali pakai, lalu kosongkan variabelnya.
4. [ ] **Pengesahan CoA** oleh Bendahara/Auditor yayasan (16 akun draft di `AccountingSeeder`); sesuaikan bila perlu sebelum ada jurnal produksi.
5. [ ] **Data resmi yayasan** diisi lewat panel (bukan kode): kontak (`settings`), halaman Profil, kecamatan/desa wilayah kerja.
6. [ ] Backup DB + `storage/` sebelum `php artisan migrate` pertama; catat prosedur rollback (tag git).
7. [ ] Urutan rilis server:
   `composer install --no-dev --optimize-autoloader` → `npm ci && npm run build` → `php artisan migrate --force` → `php artisan db:seed` (hanya bila DB kosong) → `php artisan filament:assets` → `php artisan optimize` → queue worker aktif.
8. [ ] Verifikasi pasca-deploy: `/` 200, `/transparansi` tanpa data pribadi, login `/admin`, 1 jurnal uji seimbang lalu reversal, login PWA `/lapangan` + 1 sync uji, halaman berita publis tampil.
9. [ ] Uji lapangan PWA di perangkat fisik (mode pesawat → isi draft → online → tersinkron) — gate Fase 5.
10. [ ] Pantau `composer audit` berkala; perbarui dependensi secara terencana (jangan di produksi tanpa test).

## Rollback

Git tag per rilis; migration produksi hanya bergerak maju dengan koreksi (jurnal reversal untuk data),
rollback kode = checkout tag sebelumnya + `migrate` sesuai rencana tertulis sebelum rilis.
