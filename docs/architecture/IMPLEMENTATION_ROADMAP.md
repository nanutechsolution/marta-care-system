# IMPLEMENTATION ROADMAP — MARTA CARE SYSTEM

| Fase | Isi | Gate selesai |
|---|---|---|
| 0 Discovery | Skill discovery, audit lingkungan/versi, ADR draft | **Selesai** (15-12-2026) |
| 1 Architecture | Dokumen folder ini (overview, BRD, SRS, BPM, arsitektur, ERD, dictionary, matrix, accounting, PWA, UI/UX, security, testing, deployment, roadmap) | **Selesai** (15-12-2026), menunggu pengesahan CoA oleh bendahara |
| 2 Foundation | Scaffold Laravel 13.47 + Filament 5.12.6 + Boost 2.11.1 + Shield 4.3.1; MySQL `marta_care`; branding panel; 12 role ter-seed; `audit_logs` + `AuditLogger`; Pest; `FoundationTest` | **Selesai** (test 5/5 lulus) |
| 3 Core Business | Organization/Geo, Programs, Activities, Beneficiaries, Assistance/Inventory (migration per ERD + Resources + Policy + tests) | **Selesai** (15-12-2026): 22 tabel, 15 Resource Filament v5, 15 Policy, `ProgramApprovalService`, `StockService` (mutasi immutable, keluar ≤ saldo), dedup NIK hash+encrypted, KPI dashboard; test 11/11. Catatan: distribusi belum otomatis membuat `StockMovement` keluar (dicatat manual lewat Mutasi Stok) — diintegrasikan eksplisit pada Fase 5 PWA. |
| 4 Accounting | CoA final (disahkan), funds, budgets, journal, ledger, laporan ISAK 35, rekonsiliasi, tutup periode | **Selesai teknis** (15-12-2026): 12 tabel, `JournalService` (balanced, posting immutable, reversal, tutup periode), `AccountingReportService` (neraca saldo), 8 Resource Keuangan + halaman Laporan Keuangan, seed CoA draft 16 akun + 2 dana + FY berjalan; test matematis lulus (suite 17/17). CoA masih **draft** menunggu pengesahan bendahara yayasan sebelum produksi. |
| 5 PWA | Service worker, IndexedDB, sync API idempotent, konflik, indikator status | **Selesai inti** (15-12-2026): Sanctum `pwa-sync`, tabel `pwa_sync_records` (client_id unik), API login/assignments/villages/sync (beneficiary, activity_participant, activity_report), halaman `/lapangan` mobile-first + IndexedDB draft queue + SW precache/NetworkFirst + manifest & ikon; test idempotency & konflik NIK hijau (suite 21/21). Belum: unggah foto dari PWA (payload JSON) dan uji airplane-mode di perangkat fisik — gate sebelum rilis lapangan produksi. |
| 6 M&E, Partners, CMS | Monitoring, portal mitra/donor, website publik + CMS | **Selesai** (15-12-2026): Monitoring (plan/visit/finding/followup), Mitra/Donor/Kerja Sama/Kontribusi, Dokumen berversi + klasifikasi (Policy rahasia), CMS (Halaman/Berita/Galeri), website publik (/, /profil, /program, /berita, /transparansi agregat, /kontak dari settings); test Fase 6 hijau (suite 26/26). Portal mitra/donor dibatasi Policy internal — halaman portal khusus per akun mitra/donor belum dibuat (butuh relasi user↔partner/donor). |
| 7 QA | Suite penuh, browser test, security test, performa, UAT dengan pengurus | laporan QA + regression hijau |

Urutan tidak dilompati: fondasi & dokumen arsitektur mendahului modul.
Setiap fase ditutup laporan Completed/Partially Completed/Pending/Blocked (master prompt §17).
