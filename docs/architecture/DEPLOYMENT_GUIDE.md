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

## Produksi (gate, belum dieksekusi)

1. Domain + HTTPS (syarat service worker/PWA). Nama domain belum ditentukan yayasan — tidak diasumsikan.
2. `APP_DEBUG=false`, `APP_ENV=production`, session/cookie secure.
3. Backup DB + filesystem storage sebelum `php artisan migrate` pertama; uji rollback.
4. `filament:assets`, `php artisan optimize`, queue worker untuk job terjadwal/berat.
5. Kredensial produksi hanya dari environment/secret manager server; tidak ada di repo.
6. Verifikasi pasca-deploy: login admin, 1 jurnal uji seimbang, 1 alur PWA online, halaman publik.

## Rollback

Git tag per rilis; migration produksi hanya bergerak maju dengan koreksi (jurnal reversal untuk data),
rollback kode = checkout tag sebelumnya + `migrate` sesuai rencana tertulis sebelum rilis.
