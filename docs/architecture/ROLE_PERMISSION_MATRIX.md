# ROLE & PERMISSION MATRIX — MARTA CARE SYSTEM

Implementasi: Spatie Permission + Filament Shield (`shield:generate` per Resource saat dibuat).
**Default deny**: role tanpa permission eksplisit ditolak di server (Policy), bukan hanya tombol disembunyikan.
Legenda: **C** create · **R** read · **U** update · **D** delete · **A** approve/post · **—** tidak ada.
Pembatasan baris (program/wilayah/penugasan) berlaku di samping matriks ini.

## Role awal (12) — sudah di-seed Fase 2 (`RolesAndPermissionsSeeder`)

`super_admin, ketua_yayasan, sekretaris, bendahara, koordinator_program, staf_program,`
`petugas_lapangan, tim_monitoring, pengelola_publikasi, auditor, mitra, donor`

| Modul | super_admin | ketua | sekretaris | bendahara | koordinator | staf_program | petugas | tim_monitoring | publikasi | auditor | mitra/donor |
|---|---|---|---|---|---|---|---|---|---|---|---|
| Users & Roles | CRUDA | — | — | — | — | — | — | — | — | R | — |
| Organization & HR | CRUD | R | CRUD | R | R | R | R(penugasan) | R | R | R | — |
| Geographic (master) | CRUD | R | CRUD | R | R | R | R | R | R | R | — |
| Programs | CRUD | RA | C/U | R | CRUD+A(ajukan) | C/U | R(tugas) | R | R | R | R(jaringan mitra) |
| Activities | CRUD | R+A laporan | R | R | CRUD+A realisasi | C/U | C/U(tugasnya) | R | R | R | — |
| Beneficiaries | CRUD | R | R | R(keuangan) | R+A verifikasi | C/U | C/U(tugasnya) | R | — | R | — |
| Inventory & Distributions | CRUD | R | R | R | A distribusi | C/U | C(tugasnya) | R | — | R | — |
| Journal & Ledger | CRUD | R | R | CRUD+A posting | R(programnya) | — | — | — | — | R | — |
| Budget | CRUD | RA | R | CRUD | C/U(ajukan) | R | — | R | — | R | — |
| Period closing | A | A | — | A | — | — | — | — | — | R | — |
| Partners & Donors | CRUD | RA | CRUD | R | R | R | — | R | R | R | R(profilnya sendiri) |
| Monitoring & Findings | CRUD | R | R | R | R+A tindak lanjut | R | C/U(laporan tugas) | CRUD tutup temuan | — | R | — |
| Documents | CRUD | R | CRUD | CRUD(bukti) | CRUD(program) | C/U | C(dok. tugas) | C/U | C/U | R | R(khusus MoU-nya) |
| CMS | CRUD | R | R | — | R | — | — | — | CRUD | R | — |
| Audit logs | CRUD | R | R | R | R(kanalnya) | — | — | — | — | R | — |
| PWA sync (API) | A conflict | — | — | — | A conflict | — | C/U miliknya | C/U | — | R | — |

## Aturan pembatasan baris (wajib di Policy/Service)

1. **Petugas lapangan**: `activities` & `distributions` hanya yang `activity_assignments.user/employee` = dirinya.
2. **Staf/Koordinator program**: data dibatasi `program_id` dalam portofolionya (assignments program).
3. **Mitra/Donor**: hanya `cooperations/contributions` yang mereferensikan dirinya; portal read-only kecuali profil kontak.
4. **Auditor**: semua modul **R**; tidak ada U/C/D/A pada jurnal, stok, distribusi yang diperiksa.
5. **Bendahara**: satu-satunya yang dapat `A posting` jurnal & tutup periode (bersama Ketua untuk closing).
6. **Publikasi**: tidak ada akses modul keuangan/beneficiary selain agregat publik yang disetujui.

## Akses panel

`User::canAccessPanel()` mengizinkan hanya 12 role di atas. User tanpa role ditolak masuk `/admin`
(teruji di `FoundationTest`). Panel publik (website) tidak butuh akun.
