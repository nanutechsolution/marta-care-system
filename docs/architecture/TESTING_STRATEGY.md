# TESTING STRATEGY — MARTA CARE SYSTEM

Runner: **Pest 4.7.8** (+ PHPUnit 12.5) di atas `RefreshDatabase`; test ditulis dengan factory.
Jangan mengklaim lulus tanpa menjalankannya (`php artisan test`).

## Cakupan wajib per fase

| Area | Contoh test |
|---|---|
| Auth & akses panel | guest → redirect login; user tanpa role ditolak; tiap role dapat/tidak panel (**Fase 2: sudah ada**, `FoundationTest` 3 test) |
| Authorization | Petugas hanya melihat tugasnya; Auditor read-only; Donor hanya datanya (Policy tests) |
| Program workflow | draft→approved→active→closed; revisi tidak menimpa versi lama |
| Beneficiary | dedup NIK (hash), verifikasi, NIK tidak tampil di tempat salah |
| Inventory/Distribution | stok tidak negatif; movement koreksi; bukti wajib |
| Accounting | keseimbangan debit=kredit; posting immutable; reversal menolkan; periode tertutup menolak; neraca saldo selisih 0; laporan ISAK 35 cocok ledger |
| PWA sync | idempotency (client_id dobel = satu record), konflik terdeteksi, offline→online end-to-end (browser) |
| Documents/CMS | permission per klasifikasi dokumen; draft CMS tidak publik |

## Jenis lapisan

1. **Unit** — service murni (perhitungan saldo, validasi jurnal) tanpa DB bila memungkinkan.
2. **Feature** — HTTP/Livewire panel + Policy + transaksi.
3. **Browser/PWA** — Playwright (skill `playwright-cli`) untuk alur lapangan & offline nyata (bukan mock).
4. **Regression** — seluruh suite dijalankan sebelum fase ditutup & sesudah perubahan skema/dependensi besar.

## Data uji

Factory + seeder test; tidak ada data organisasi nyata di fixture. Angka akuntansi uji memakai
kasus kecil yang dapat dihitung tangan (debit=kredit, saldo terikat) agar kegagalan terbaca jelas.
