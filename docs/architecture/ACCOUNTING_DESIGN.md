# ACCOUNTING DESIGN — MARTA CARE SYSTEM

Status keputusan: **ISAK 35** (entitas berorientasi nonlaba) + tahun fiskal **Januari–Desember**
dikonfirmasi pengguna 15-12-2026. Pengesahan bendahara/auditor yayasan tetap diperlukan sebelum
CoA final dipakai produksi. Tidak ada perlakuan akuntansi yang dikarang.

## Prinsip keras (master prompt §9)

1. Setiap jurnal: `sum(debit) == sum(credit)` (validasi service dalam `DB::transaction` + test matematis).
2. Jurnal `posted` immutable — tidak ada edit/hapus; koreksi = jurnal koreksi atau **reversal** yang
   mereferensikan jurnal asal (`reversal_of_id`).
3. Posting ditolak bila periode `is_closed` atau di luar `accounting_periods`.
4. Setiap jurnal wajib punya bukti (relasi `documents`, minimal 1 untuk kas/bank).
5. Approval posting: Bendahara; tutup periode: Bendahara + Ketua.
6. Uang `DECIMAL(19,4)`; rounding hanya di level laporan penyajian (2 desimal), ledger menyimpan nilai penuh.
7. Transaksi offline **tidak** memposting jurnal; jurnal hanya dibuat di server dari data tersinkron yang terverifikasi.

## Struktur data

`funds` (pembatasan ISAK 35) · `accounts` CoA · `fiscal_years`+`accounting_periods` · `cost_centers` ·
`budgets`/`budget_items`/`budget_revisions` · `bank_accounts` · `journal_entries`+`journal_lines` ·
`bank_reconciliations`. Rincian kolom: `DATA_DICTIONARY.md`.

## Chart of Accounts awal (DRAFT — menunggu pengesahan bendahara)

Format: `kode — nama — tipe — saldo normal`. Akun detail turunan mengikuti kebutuhan yayasan.

| Kode | Nama | Tipe | Saldo normal |
|---|---|---|---|
| 1000 | Kas | Aset | Debit |
| 1010 | Bank Operasional | Aset | Debit |
| 1020 | Piutang | Aset | Debit |
| 1100 | Persediaan Bantuan (barang) | Aset | Debit |
| 1200 | Aset Tetap (net book) | Aset | Debit |
| 2000 | Utang Usaha | Liabilitas | Kredit |
| 2100 | Utang Lainnya | Liabilitas | Kredit |
| 3000 | Aset Bersih Tanpa Pembatasan | Aset Bersih | Kredit |
| 3100 | Aset Bersih Dengan Pembatasan — Program | Aset Bersih | Kredit |
| 3200 | Aset Bersih Dengan Pembatasan — Donor | Aset Bersih | Kredit |
| 4000 | Pendapatan Donasi Tanpa Pembatasan | Pendapatan | Kredit |
| 4100 | Pendapatan Donasi Terikat | Pendapatan | Kredit |
| 4200 | Pendapatan Lainnya | Pendapatan | Kredit |
| 5000 | Beban Program | Beban | Debit |
| 5100 | Beban Administrasi & Umum | Beban | Debit |
| 5200 | Beban Penggalangan Dana | Beban | Debit |

Setiap baris jurnal membawa `fund_id` + opsional `cost_center_id` → laporan per program/per sumber dana
adalah agregasi ledger, bukan input terpisah.

## Laporan yang dihasilkan dari ledger (bukan dari tabel ringkasan)

1. **Neraca saldo** — debit/kredit per akun per periode; selisih harus 0 (test wajib).
2. **Laporan Posisi Keuangan** (ISAK 35) — aset, liabilitas, aset bersih (terikat/tidak terikat).
3. **Laporan Aktivitas** — pendapatan (terikat/tidak terikat), beban per program & fungsi, perubahan aset bersih.
4. **Laporan Arus Kas** — metode langsung dari mutasi kas/bank.
5. **Laporan per program & sumber dana** — realisasi vs `budgets` (dengan revisi yang berlaku).
6. **Rekonsiliasi bank** — saldo buku vs rekening koran per `bank_accounts`.

## Alur posting

Input bukti → jurnal `draft` → cek keseimbangan → (Bendahara) `posting` → immutable.
Stock/distribusi berkontribusi sebagai memo non-kas; nilai kontribusinya hanya diakui bila kebijakan
yayasan mengaturnya (⚠️ konfirmasi Fase 4 — default: tidak diakui di ledger, dicatat di kartu stok).

## Pengujian wajib Fase 4 (tidak boleh dilewati)

Keseimbangan jurnal, penolakan posting ke periode tertutup, imutabilitas jurnal posted,
reversal menolkan efek jurnal asal, neraca saldo selisih 0, rekonsiliasi laporan aktivitas vs ledger,
pembatasan dana (jurnal terikat tidak bocor ke tanpa pembatasan).
