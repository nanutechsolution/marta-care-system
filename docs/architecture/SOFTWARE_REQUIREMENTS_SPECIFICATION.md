# SOFTWARE REQUIREMENTS SPECIFICATION — ringkas

Detail bisnis: `BUSINESS_REQUIREMENTS.md`. Dokumen ini mengikatkan kebutuhan ke kriteria teruji.

## Kebutuhan fungsional (FR)

| ID | Kebutuhan | Diuji oleh |
|---|---|---|
| FR-01 | RBAC 12 role + pembatasan baris (program/wilayah/penugasan) | Policy/feature tests |
| FR-02 | Program lifecycle + anggaran (dengan revisi berversi) | Feature tests |
| FR-03 | Kegiatan, penugasan, peserta, laporan, persetujuan | Feature + browser |
| FR-04 | Beneficiary terverifikasi, dedup NIK, riwayat | Feature tests |
| FR-05 | Stok dari `stock_movements`; distribusi berbukti | Feature tests |
| FR-06 | Akuntansi double-entry ISAK 35 lengkap (§9) | Unit+Feature matematis |
| FR-07 | Monitoring: kunjungan, capaian, temuan, tindak lanjut | Feature tests |
| FR-08 | Dokumen berversi + klasifikasi akses | Feature tests |
| FR-09 | CMS publik tanpa edit kode | Feature tests |
| FR-10 | PWA offline: IndexedDB, sync queue, idempotency, konflik | Browser e2e nyata |
| FR-11 | Audit trail mutasi sensitif | Feature tests |
| FR-12 | Portal mitra/donor terbatas | Feature tests |

## Kebutuhan non-fungsional (NFR)

| ID | Kebutuhan | Ambang/target |
|---|---|---|
| NFR-01 | Bahasa UI Indonesia; label non-teknis | review `UI_UX_GUIDELINES.md` |
| NFR-02 | Mobile-first; target sentuh ≥44px di PWA | checklist `ui-ux-pro-max` |
| NFR-03 | Aksesibilitas kontras ≥4.5:1 | audit |
| NFR-04 | Integritas: transaksi DB untuk mutasi kritis; uang DECIMAL | code review + test |
| NFR-05 | Keamanan: default deny, NIK terenkripsi, upload allowlist | `SECURITY_DESIGN.md` |
| NFR-06 | Performa: eager loading, index FK/filter, pagination data besar | query review |
| NFR-07 | Dokumentasi mengikuti implementasi aktual | review per fase |

## Di luar cakupan awal

Aplikasi native iOS/Android, pembayaran online/gateway, dan multi-yayasan/tenant — tidak dibangun
sampai keputusan eksplisit. Yayasan tunggal adalah asumsi desain saat ini.
