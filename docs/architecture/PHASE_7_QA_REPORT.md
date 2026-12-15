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

## Gap yang diketahui (jujur, belum diklaim selesai)

- Unggah foto bukti dari PWA (payload sync saat ini JSON: beneficiary/participant/report).
- Distribusi belum otomatis membuat mutasi stok keluar (dicatat manual via Mutasi Stok).
- Portal khusus akun Mitra/Donor per entitas (saat ini dibatasi Policy internal).
- Halaman profil/kontak publik menunggu data resmi yayasan (fallback informatif, bukan data karangan).
- Notifikasi email/WhatsApp dan penjadwalan job lanjutan belum diaktifkan.

## Rekomendasi rilis

Rilis sebagai RC internal pengurus terlebih dahulu (data uji), UAT per persona, lalu produksi setelah
gate 1–6 terpenuhi. Tag kandidat rilis: `v0.1.0`.
