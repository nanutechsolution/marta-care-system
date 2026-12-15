# SECURITY DESIGN — MARTA CARE SYSTEM

## Prinsip

Default deny; otorisasi di server (Policy) bukan UI; minimasi data pribadi; semua akses sensitif tercatat.

## Autentikasi & otorisasi

- Login panel Filament (session Laravel), `APP_DEBUG=false` di produksi, cookie secure di HTTPS.
- RBAC 12 role (Spatie + Shield) + pembatasan baris — lihat `ROLE_PERMISSION_MATRIX.md`.
- `canAccessPanel()` menolak user tanpa role (teruji Fase 2).
- API PWA: token Sanctum per perangkat petugas; token dapat dicabut per perangkat.
- Password: hashing bawaan Laravel (bcrypt, `BCRYPT_ROUNDS=12`), kredensial awal hanya dari env seeder.

## Data pribadi penerima manfaat

- NIK: disimpan terenkripsi (`nik_encrypted`) + `nik_hash` untuk dedup; tidak pernah ditampilkan di UI publik/log.
- Foto dokumen identitas: klasifikasikan `confidential`; akses via `documents` + Policy, tercatat di `audit_logs`.
- Export data pribadi hanya role berwenang, tercatat, dan sebaiknya berwatak sekali-pakai (tidak dibagikan sebagai file permanen).
- Halaman publik tidak memuat nama/NIK/foto penerima manfaat.

## Input, upload, dan XSS

- Validasi Form Request/Service di semua jalur tulis; Filament form memakai validasi field eksplisit.
- Upload: allowlist mime/ekstensi, batas ukuran, nama file acak, disimpan di disk privat untuk dokumen internal.
- Blade escaping default; konten CMS (RichEditor) disanitasi sebelum tampil publik.

## Audit & monitoring

- `audit_logs` (user, auditable, event, old/new, url, ip, user-agent) untuk mutasi sensitif (jurnal, stok, distribusi, dokumen, akses beneficiary).
- Log aplikasi terstruktur; jangan log payload berisi NIK/password/token.

## Operasional

- `.env` tidak pernah masuk git; backup DB sebelum `migrate` produksi; rencana rollback migration.
- Dependensi hanya package terpelihara & terverifikasi kompatibilitas (Fase 0); `composer audit` berkala.
- Queue/notification tidak boleh membocorkan data pribadi ke saluran publik.
