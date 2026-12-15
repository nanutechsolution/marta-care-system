# ARCHITECTURE DECISIONS — MARTA CARE SYSTEM (Draft Fase 0 → disahkan Fase 1)

Status: **draft**. Keputusan bertanda ⚠️ butuh konfirmasi Yayasan Marta Peduli Sumba
sebelum Fase 4 (akuntansi) dikunci. Tidak ada informasi organisasi yang difabrikasi.

## ADR-001 — Stack utama

- Backend **Laravel 13** (terverifikasi v13.47.0, PHP `^8.3`) + **Filament 5** (v5.12.6).
- Database **MySQL 8 / InnoDB**, uang = `DECIMAL`, transaksi DB untuk semua mutasi kritis.
- Frontend publik: Blade + Livewire seperlunya; build Vite + Tailwind.
- Dev assistant: **Laravel Boost** (`laravel/boost` v2.11.1, dev-only).
- Testing: **Pest** (+ PHPUnit di bawahnya) mengikuti preseden lokal `sekolahkita`.
- Alasan: versi terverifikasi kompatibel (Packagist, 15-12-2026) dan kombinasi yang sama terbukti berjalan di mesin ini.

## ADR-002 — Arsitektur: modular monolith

Satu aplikasi Laravel, domain dipisah per modul (§5 master prompt): Core/Settings, Auth, Organization,
HR/Volunteers, Geographic, Programs, Activities, Beneficiaries, Assistance/Inventory, Financial, Accounting,
Partners, Donors, M&E, Documents, CMS, PWA Sync, Reporting, Notifications, Audit.
Business logic di **Service/Action class** (`app/` per domain), bukan di Controller/Resource.
Policies per model; Form Request untuk validasi jalur non-Filament; queue untuk proses berat.

## ADR-003 — RBAC: Spatie Permission + Filament Shield

- `spatie/laravel-permission` 8.6.3 + `bezhansalleh/filament-shield` 4.3.1
  (constraint terverifikasi: mendukung `filament/filament ^4.0|^5.0`).
- Role awal: Super Administrator, Ketua Yayasan, Sekretaris, Bendahara, Koordinator Program,
  Staf Program, Petugas Lapangan, Tim Monitoring, Pengelola Publikasi, Auditor/Pengawas, Mitra, Donor.
- Otorisasi ditegakkan **di server** (Policy + permission check), bukan sekadar menyembunyikan tombol.
- Pembatasan tambahan per program/wilayah/divisi/penugasan diterapkan lewat query scope di Policy/Service
  (mis. Petugas Lapangan hanya melihat penugasannya) — detail di `ROLE_PERMISSION_MATRIX.md` (Fase 1).

## ADR-004 — Konvensi Filament 5 (dari skill terpilih, diverifikasi ke docs resmi)

- Semua actions dari `Filament\Actions\*` (bukan `Filament\Tables\Actions\*` ala v3).
- Layout komponen dari `Filament\Schemas\*`; badge via `TextColumn->badge()`.
- Resource hanya merepresentasikan panel; pekerjaan bisnis didelegasikan ke Action/Service.
- Verifikasi per tugas: baca `references/namespaces.md` dulu, lalu referensi spesifik tugasnya.

## ADR-005 — Akuntansi double-entry (dikonfirmasi pengguna 15-12-2026)

- **Diputuskan:** ISAK 35 (entitas berorientasi nonlaba) — laporan posisi keuangan, laporan aktivitas,
  laporan arus kas; pemisahan **aset bersih dengan pembatasan** (dana terikat) dan **tanpa pembatasan**.
  Pengesahan CoA final oleh bendahara/auditor yayasan tetap diperlukan sebelum Fase 4 produksi.
- Aturan keras (master prompt §9): total debit = total kredit (divalidasi DB-transactional),
  jurnal `posted` immutable (koreksi = reversal), periode tertutup menolak posting,
  approval berjenjang, laporan per program/sumber dana.
- Tahun fiskal **Januari–Desember** (dikonfirmasi pengguna 15-12-2026); skema `fiscal_years` tetap tidak mengunci bulan secara hardcoded.

## ADR-006 — PWA & field operations (Fase 5)

- Service worker + manifest; **IndexedDB** untuk draft offline; sync queue dengan
  **idempotency key**, retry, deteksi konflik; status Draft→Pending→Syncing→Synced/Conflict/Failed.
- **Dilarang** memposting jurnal akuntansi langsung dari perangkat offline.
- HTTPS wajib di produksi (lokasi dev: `localhost` / Herd `.test`).

## ADR-007 — Data pribadi & keamanan

- Identitas penerima manfaat bersifat internal; minimasi data, kontrol akses dokumen per peran,
  audit trail untuk akses sensitif. Rancangan rinci: `SECURITY_DESIGN.md` (Fase 1).
- Tidak ada kredensial/secret di repo; `.env` lokal; backup sebelum perubahan skema produksi.

## ADR-008 — Struktur database

- Migration Laravel = satu-satunya sumber perubahan skema. ERD + Data Dictionary (Fase 1)
  mendahului migration pertama. Grafik UUID vs bigint diputuskan di Fase 1 per tabel
  (default: bigint auto-increment + index FK; UUID hanya bila kebutuhan sync offline menuntutnya).
- Soft delete hanya untuk entitas yang butuh retensi/audit; jurnal & ledger tidak pernah hard-delete.

## ADR-009 — Bahasa & UX

- UI bahasa Indonesia, label mudah dipahami pengurus non-teknis; mobile-first untuk PWA lapangan;
  target sentuh ≥44px; indikator offline/sync selalu terlihat (mengikuti `ui-ux-pro-max`).
- Tanpa data dummy yang disajikan sebagai nyata; tanpa Lorem ipsum pada hasil akhir.

## ADR-010 — Lokasi & identitas proyek (draft)

- Folder proyek: `C:\Users\Nanu\marta-care` (konfirmasi pengguna).
- Nama aplikasi: **MARTA CARE SYSTEM**, subtitle "Integrated Foundation Management System",
  organisasi Yayasan Marta Peduli Sumba, wilayah utama Sumba Barat Daya, NTT.
- Data organisasi yang belum terverifikasi ditandai "menunggu konfirmasi" di UI maupun dokumen.

## ADR-011 — Dokumentasi sebagai kontrak

Folder `docs/architecture/` = sumber kebenaran Fase 0–1; 17 dokumen §13 dibuat bertahap
mulai Fase 1 dan diperbarui mengikuti implementasi aktual, bukan sekadar rencana.

## ADR-012 — Urutan fase (tidak dilompati)

0 Discovery (selesai) → 1 Architecture docs → 2 Foundation (scaffold, Filament, Boost, RBAC, audit)
→ 3 Core Business → 4 Accounting → 5 PWA → 6 M&E/Partners/CMS → 7 QA.
Setiap fase ditutup laporan (§17 master prompt): Completed / Partially Completed / Pending / Blocked.
