# PHASE 0 — AUDIT AWAL & LAPORAN DISCOVERY

Tanggal: 15 Desember 2026
Status fase: **Completed** (discovery + audit). Fase berikutnya: PHASE 1 (Architecture).

## 1. Pekerjaan yang selesai

- Skill discovery lokal + eksternal; skill terpilih dibaca penuh (lihat `SKILL_DISCOVERY.md`).
- Audit lingkungan development (PHP, Composer, Node, MySQL, Herd, Git).
- Verifikasi versi resmi via Packagist API: Laravel, Filament, Boost, Shield, Spatie Permission, Pest.
- Audit preseden lokal: proyek `sekolahkita` memakai kombinasi yang sama (Laravel `^13.0` + Filament `^5.0` + Pest 4 + PHPUnit 12, PHP `^8.3`) → stack terbukti jalan di mesin ini.
- Pembuatan folder proyek `marta-care/` (hanya dokumentasi fase ini; **belum ada scaffold Laravel**).

## 2. File yang dibuat

| File | Isi |
|---|---|
| `docs/architecture/SKILL_DISCOVERY.md` | Hasil discovery skill (lokal, eksternal, alasan pilih/tolak) |
| `docs/architecture/PHASE_0_AUDIT_REPORT.md` | Laporan ini |
| `docs/architecture/ARCHITECTURE_DECISIONS.md` | Keputusan arsitektur draft (ADR-001…012) untuk disahkan di Fase 1 |

Skill yang dipasang global selama discovery (di luar repo proyek):
`~\.agents\skills\laravel-filament` (v2.1.0), `~\.agents\skills\pwa-development`.

File yang diubah: **tidak ada** (tidak ada proyek yang ditimpa/dihapus).

## 3. Lingkungan terverifikasi (bukan asumsi)

| Komponen | Versi terverifikasi | Sumber |
|---|---|---|
| PHP (CLI default Herd) | 8.4.28 | `php -v` |
| Composer | 2.11.3 | `composer --version` |
| Node.js / npm | v26.4.0 / 11.17.0 | `node -v`, `npm -v` |
| MySQL Server | 8.0.46 (Win64) | `mysql --version` |
| Git | 2.55.0 | `git --version` |
| Laravel Herd | 2.4.0 (banyak site `.test` terdaftar) | `herd links` |
| Tidak ada proyek `marta` yang sudah ada | — | pencarian direktori depth 2 |

## 4. Versi target (hasil verifikasi Packagist, 15-12-2026)

| Package | Versi terkini terverifikasi | Constraint PHP | Keputusan |
|---|---|---|---|
| `laravel/framework` | v13.47.0 | `^8.3` | Laravel 13 (stabil, kompatibel Filament 5) |
| `filament/filament` | v5.12.6 | `^8.2` | **Filament 5** sesuai master prompt |
| `laravel/boost` | v2.11.1 | `^8.2` | dev dependency resmi |
| `bezhansalleh/filament-shield` | 4.3.1 | `^8.2\|^8.3`, filament `^4.0\|^5.0` | **Kompatibel Filament 5** — dipakai untuk RBAC |
| `spatie/laravel-permission` | 8.6.3 | `^8.3` | fondasi permission Shield |
| `pestphp/pest` | v5.4.0 (`^8.4`) / v4.x di preseden lokal | — | Ikuti resolusi Composer pada scaffold; PHP 8.4 lokal mendukung keduanya. Preseden `sekolahkita` memakai Pest 4 + PHPUnit 12. |

Detail tipe package Filament yang akan dipasang mengikuti installer resmi
(`filament/filament` penuh — panels, forms, tables, actions, infolists, schemas, widgets),
bukan asumsi manual (diverifikasi saat Fase 2 dari `composer.json` hasil install).

## 5. Migration & fitur

- Migration: **belum ada** (Fase 2; didahului ERD + Data Dictionary pada Fase 1).
- Fitur aplikasi: **belum ada** — sesuai perintah "jangan mulai development sebelum discovery selesai"
  dan "jangan langsung mengerjakan seluruh modul sebelum fondasi dan dokumen arsitektur disiapkan".

## 6. Testing yang sudah dijalankan

- `php -v`, `composer --version`, `node -v`, `npm -v`, `mysql --version`, `git --version`, `herd links`.
- Query Packagist API untuk 6 package (script PHP temporer di folder temp OpenCode, bukan bagian repo).
- `npx skills find` untuk 4 query discovery.
- **Tidak ada test aplikasi** — belum ada aplikasi. Klaim "lulus" hanya berlaku untuk pemeriksaan lingkungan/versi di atas.

## 7. Masalah yang ditemukan

1. **Websearch terintegrasi gagal** (HTTP 402) dan halaman `https://laravel.com/ai/boost` membalas 403
   pada fetch otomatis → verifikasi versi dialihkan ke Packagist API (sumber primer yang sama untuk Composer).
2. URL dokumentasi Filament asumsi (`/docs/5.x/panels/installation`) membalas 404 →
   dokumentasi resmi tetap menjadi rujukan, tetapi dibaca dari struktur docs yang benar per versi saat Fase 2.
3. **Tidak ada skill accounting double-entry yang layak** (lihat SKILL_DISCOVERY) → risiko Fase 4
   ditangani dengan ISAK 35 + aturan §9 + test matematis, bukan skill.
4. Tidak ada data organisasi terverifikasi apa pun (pengurus, alamat, visi-misi, legalitas, program aktif)
   → seluruhnya diperlakukan sebagai "menunggu konfirmasi", tanpa fabrikasi.

## 8. Risiko yang belum diselesaikan

| Risiko | Dampak | Penanganan (rencana) |
|---|---|---|
| Standar akuntansi yayasan belum dikonfirmasi (ISAK 35 adalah asumsi teraman) | CoA & format laporan salah bila yayasan memakai basis lain | Konfirmasi ke bendahara/auditor pada Fase 1 (dokumen `ACCOUNTING_DESIGN.md`) |
| Tahun fiskal yayasan belum diketahui (Jan–Des diasumsikan) | Periode & tutup buku bergeser | Konfirmasi Fase 1; desain tabel `fiscal_years` tidak mengunci bulan |
| PWA sync di jaringan Sumba (intermittent) | Konflik/duplikasi data lapangan | Fase 5: IndexedDB + idempotency key + conflict detection; **tidak ada posting jurnal dari offline** |
| Data pribadi penerima manfaat (UU PDP) | Risiko hukum & privasi | Fase 1 `SECURITY_DESIGN.md`: minimasi data, enkripsi field sensitif bila perlu, log akses dokumen |
| Filament Shield di Filament 5 | Permission generat-or bisa longgar bila salah konfigurasi | Fase 2: verifikasi generator, default deny, test otorisasi per role |
| Nama domain hosting produksi belum diketahui | PWA/service-worker wajib HTTPS | Default `localhost`/Herd `.test` untuk dev; HTTPS adalah gate sebelum Fase 5 dinyatakan selesai |

## 9. Dokumentasi

Dibuat pada fase ini: 3 dokumen di `docs/architecture/` (lihat §2).
Catatan konsistensi: master prompt §1 menyebut `docs/architecture/SKILL_DISCOVERY.md`,
sedangkan §13 mencantumkan `docs/SKILL_DISCOVERY.md`. Keputusan: folder `docs/architecture/`
adalah sumber kebenaran; indeks di `docs/` akan dibuat pada Fase 1 agar tidak ada duplikasi yang drift.

## 10. Keputusan arsitektur (ringkas, detail di ARCHITECTURE_DECISIONS.md)

Modular monolith Laravel 13 + Filament 5; MySQL InnoDB; Spatie Permission + Filament Shield (diverifikasi
kompatibel); Pest/PHPUnit; PWA Fase 5 dengan service worker + IndexedDB; akuntansi double-entry
berbasis ISAK 35 (menunggu konfirmasi); folder modul per domain §5 master prompt.

## 11. Langkah berikutnya (PHASE 1)

1. Sahkan ADR (location proyek, tahun fiskal, standar akuntansi — butuh konfirmasi yayasan).
2. Tulis: `PROJECT_OVERVIEW.md`, `BUSINESS_REQUIREMENTS.md`, `SOFTWARE_REQUIREMENTS_SPECIFICATION.md`,
   `BUSINESS_PROCESS.md`, `SYSTEM_ARCHITECTURE.md`, `DATABASE_ERD.md`, `DATA_DICTIONARY.md`,
   `ROLE_PERMISSION_MATRIX.md`, `ACCOUNTING_DESIGN.md`, `PWA_OFFLINE_ARCHITECTURE.md`,
   `UI_UX_GUIDELINES.md`, `SECURITY_DESIGN.md`, `TESTING_STRATEGY.md`, `IMPLEMENTATION_ROADMAP.md`.
3. Pemeriksaan konsistensi antardokumen sebelum satu baris migration Fase 2.

Status per bagian: Completed = discovery, audit lingkungan, verifikasi versi, 3 dokumen fase 0.
Partially Completed = tidak ada. Pending = Fase 1–7. Blocked = tidak ada (menunggu konfirmasi yayasan untuk 2 item nonkritis di §8).
