# PHASE 7 — QA & KESIAPAN PRODUCTION (15-12-2026)

## Bukti verifikasi yang benar-benar dijalankan

| Pemeriksaan | Hasil |
|---|---|
| `php artisan migrate:fresh --seed` (MySQL lokal) | Berhasil; **67 tabel**, 12 role, 16 akun CoA draft, 12 periode, seed geografi & admin |
| `php artisan test` (Pest/PHPUnit, sqlite memory) | **26/26 lulus, 72 assertions** |
| `php artisan config:cache` lalu test | Boot & lulus (cache dibersihkan setelahnya) |
| `composer audit` | No security vulnerability advisories found |
| Smoke HTTP (Herd `marta-care.test`) | `/`, `/profil`, `/program`, `/berita`, `/transparansi`, `/kontak`, `/lapangan`, `/admin/login`, `/sw.js`, `/manifest.json`, `/offline.html` — semua **200** |
| `.env` masuk git? | Tidak (`git ls-files` bersih); tersedia `.env.production.example` |
| Cakupan test | Foundation/RBAC, Fase 3 (approval, dedup NIK, stok, scoping petugas), Accounting (seimbang, immutable via policy, reversal, tutup periode, neraca saldo), PWA sync (idempotency, konflik NIK, scoping assignments, 401), Fase 6 (CMS publis vs draft, transparansi tanpa nama, klasifikasi dokumen, tindak lanjut temuan) |

## Status produksi: SIAP DEPLOY DENGAN GATE

Kode dinyatakan **siap produksi secara teknis** setelah gate berikut yang berada di luar repo terpenuhi
(rincian di `DEPLOYMENT_GUIDE.md`):

1. Domain + HTTPS yayasan (belum ditentukan — tidak diasumsikan).
2. Pengesahan Chart of Accounts oleh Bendahara/Auditor yayasan.
3. Data resmi (kontak, profil, wilayah kerja) diisi lewat panel oleh pengurus.
4. Penggantian kata sandi admin dev; kredensial produksi hanya di server.
5. Uji mode pesawat PWA di perangkat fisik + Lighthouse PWA.
6. Backup & rencana rollback teruji di server tujuan.

## Gap yang diketahui — DITUTUP (16-12-2026)

- Unggah foto bukti dari PWA: endpoint `POST /api/pwa/photos` multipart idempoten → dokumen internal; form lapangan memiliki input foto (tersimpan di IndexedDB saat offline). Test `PwaPhotoTest` hijau.
- Distribusi otomatis mengurangi stok: `DistributionService::verify()` mengurangi stok gudang asal dalam satu transaksi (idempoten per distribusi); tombol *Verifikasi & Kurangi Stok* di panel. Test `DistributionStockTest` hijau.
- Portal Mitra/Donor per entitas: halaman **Portal Mitra** & **Portal Donor** (terbatas akun tertaut `partners.user_id`/`donors.user_id`), list & Policy resource ter-scope. Test `PortalTest` hijau.
- Halaman profil/kontak: halaman panel **Pengaturan Publik** untuk mengisi kontak resmi terkonfirmasi (website menampilkan fallback informatif bila kosong — tanpa fabrikasi).
- Notifikasi & jadwal: database+mail (queued) untuk program diajukan, jurnal terposting, temuan baru; command `marta:remind-followups` terjadwal harian 07:00. Test `NotificationsTest` hijau. (Kanal WhatsApp belum ada providernya dari yayasan — email/database aktif.)
- Uji offline browser nyata: Playwright (`npm run test:pwa-browser`) — SW aktif, draft offline bertahan setelah reload, tersinkron tepat satu record. **LULUS** di Chromium terhadap server localhost.
- Artefak production: GitHub Actions CI (`.github/workflows/tests.yml`), `deploy/deploy.sh`, contoh Nginx & Supervisor, Shield Role Resource terbit.

Gate yang tersisa murni keputusan eksternal yayasan (bukan gap kode): domain+HTTPS, pengesahan CoA, data resmi, UAT pengurus, rotasi password admin dev.

Pembaruan 16-12-2026: **semua data kini dapat diubah dari panel admin** — Resource Provinsi, Kabupaten/Kota, dan Pengguna ditambahkan; halaman Pengaturan Publik diperluas (nama resmi, logo, visi, misi, sejarah, tahun berdiri, judul beranda, kontak, info donasi) dan website publik membacanya; seeder memakai `firstOrCreate` sehingga tidak menimpa perubahan admin. Test `AdminEditableTest` hijau.

## Rekomendasi rilis

Rilis sebagai RC internal pengurus terlebih dahulu (data uji), UAT per persona, lalu produksi setelah
gate 1–6 terpenuhi. Tag kandidat rilis: `v0.1.0`.
