<p align="center">
  <img alt="CI" src="https://github.com/nanutechsolution/marta-care-system/actions/workflows/tests.yml/badge.svg"> <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white"> <img alt="Filament" src="https://img.shields.io/badge/Filament-5-FDAA00?style=flat-square"> <img alt="License" src="https://img.shields.io/badge/License-Proprietary-8B0000?style=flat-square">
  <a href="https://wa.me/6287750124895"><img alt="Konsultasi WhatsApp" src="https://img.shields.io/badge/Konsultasi-WhatsApp%20%2B62%20877%205012%204895-25D366?style=flat-square&logo=whatsapp&logoColor=white"></a>
  <a href="https://github.com/nanutechsolution/nanutechsolution.github.io"><img alt="Katalog Produk" src="https://img.shields.io/badge/Katalog-Produk%20PT%20Nanu%20Tech%20Solution-0969da?style=flat-square"></a>
</p>

# MARTA CARE SYSTEM — Yayasan Marta Peduli Sumba

Sistem manajemen yayasan berbasis web untuk **Yayasan Marta Peduli Sumba**
(Sumba Barat Daya, NTT): panel administrasi Filament, akuntansi dana nonlaba
double-entry, aplikasi lapangan PWA yang bekerja offline, portal mitra &
donor, dan website publik yang sepenuhnya dapat dikelola admin.

> Status: fondasi produksi v1.11.x. Data organisasi, kontak, dan keuangan
> pada seeder adalah **data demo** — ganti dengan data resmi melalui panel
> admin sebelum go-live (lihat [Konfigurasi produksi](#konfigurasi-produksi)).

## Fitur utama

- **Website publik** — Beranda, Profil Yayasan (visi/misi/sejarah/struktur
  dari data admin), Program, Kegiatan, Berita & Informasi (filter kategori,
  pencarian, artikel unggulan, Terpopuler berbasis jumlah kunjungan nyata,
  newsletter double opt-in), Transparansi, Galeri, Pencarian, Kontak + peta,
  dan header global (topbar CMS, dropdown, pencarian, drawer mobile).
- **Panel admin Filament** — organisasi & wilayah, program/kegiatan,
  penerima manfaat (NIK terenkripsi + anti-duplikat hash), inventaris dengan
  mutasi stok immutable, distribusi bantuan terverifikasi, M&E
  (rencana–kunjungan–temuan–tindak lanjut), mitra/donor, dokumen
  terklasifikasi, CMS halaman/berita/galeri, dan Pengaturan Publik
  (identitas, kontak, jam operasional, sosial media, peta).
- **Akuntansi** — jurnal double-entry (debit = kredit selalu), jurnal
  terposting tidak dapat diubah (hanya reversal), periode tertutup menolak
  posting, dana terikat/tidak terikat, anggaran, dan neraca saldo.
  Basis penyusunan ISAK 35 dengan tahun fiskal Januari–Desember
  *(sign-off bagan akun oleh bendahara/auditor yayasan masih menunggu)*.
- **PWA lapangan** (`/lapangan`) — antrean draf & foto di IndexedDB, sinkron
  idempoten via API dengan deteksi konflik; tanpa posting jurnal dari offline.
- **Portal mitra & donor** — rekap kontribusi dan kerja sama masing-masing.
- **Notifikasi** — pengingat tindak lanjut terjadwal, kanal email/database.
- **Kualitas** — 69 test fitur lulus, audit UI/UX & aksesibilitas (skip-link,
  fokus terlihat, target sentuh 44px, reduced-motion), CI, dan skrip
  verifikasi browser Playwright.

## Stack

- PHP 8.4 · Laravel 13 · Filament 5 · Livewire
- MySQL (produksi) / SQLite in-memory (test) · Spatie Permission + Filament Shield
- Tailwind CSS 4 · Vite · GSAP · Leaflet/OpenStreetMap
- Pest (test) · Playwright (verifikasi browser) · Pint (gaya kode)

## Menjalankan secara lokal

Prasyarat: PHP 8.4+, Composer, Node.js, dan MySQL (atau sesuaikan `DB_*` di
`.env` bila memakai SQLite).

```bash
git clone https://github.com/nanutechsolution/marta-care-system.git
cd marta-care-system
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan storage:link
php artisan serve
```

Lalu buka `http://localhost:8000` (website publik) — atau gunakan Laravel
Herd bila tersedia.

### Data demo (opsional)

```bash
php artisan db:seed --class=DemoSeeder --force
```

Seeder mengunduh foto demo berlisensi terbuka (CC0/PDM/CC BY via Openverse,
kredit di `storage/app/public/demo/real/CREDITS.md`) dan membuat akun demo:

| Peran | Email | Kata sandi |
|---|---|---|
| Super Admin | `admin@marta-care.test` | dari `.env` `ADMIN_PASSWORD` |
| Bendahara / Petugas / Mitra / Donor | `bendahara@demo.test`, `petugas@demo.test`, `mitra@demo.test`, `donor@demo.test` | `Demo#2026` |

> ⚠️ Akun dan data demo **hanya untuk pengembangan**. Rotasi kata sandi dan
> hapus/ganti seluruh data demo sebelum dipakai di produksi.

## Testing

```bash
php artisan test            # 69 test fitur
node tests/browser/news-shots.mjs     # screenshot & interaksi halaman Berita
node tests/browser/header-shots.mjs   # header global (dropdown, sticky, mobile)
node tests/browser/contact-shots.mjs  # halaman Kontak
node tests/browser/pages-shots.mjs    # Program, Kegiatan, Transparansi, 404
```

Skrip browser membutuhkan aplikasi berjalan di `http://marta-care.test`
(Herd) dan tidak menulis data produksi.

## Dokumentasi

- `docs/architecture/` — arsitektur, keputusan, dan laporan QA per tahap,
  termasuk panduan fitur: Header Global, Halaman Berita, Halaman Kontak,
  dan Konsistensi Halaman Publik.
- `docs/screenshots/` — bukti visual hasil verifikasi browser per halaman.

## Konfigurasi produksi

Item berikut disengaja ditandai **NEEDS CONFIGURATION** dan belum dikarang
di dalam kode:

- Domain publik + HTTPS; rotasi kata sandi admin pengembangan.
- Sign-off bagan akun (CoA) oleh bendahara/auditor yayasan.
- Data resmi yayasan (legalitas, kontak, jam operasional, pengurus, foto,
  koordinat desa) melalui Pengaturan Publik.
- SMTP aktif untuk email konfirmasi newsletter (`MAIL_*` di `.env`).
- UAT PWA offline di perangkat fisik (mode pesawat) sebelum dipakai lapangan.
- Integrasi transaksi donasi daring (saat ini tombol "Dukung Kami" mengarah
  ke informasi dukungan di halaman Kontak).

## Lisensi

Belum ada berkas lisensi. Seluruh kode dan desain adalah milik Yayasan
Marta Peduli Sumba; hubungi pengurus sebelum menggunakan kembali di luar
keperluan yayasan.

---

## Konsultasi & Implementasi

Produk ini dikembangkan dan didukung oleh **PT Nanu Tech Solution** (Sumba, NTT).
Untuk kebutuhan **implementasi di institusi Anda, pelatihan pengguna, pendampingan deployment**, atau pengembangan lanjutan:

- **WhatsApp:** [+62 877-5012-4895](https://wa.me/6287750124895)
- **Email:** ranusate151126@gmail.com
- **Website:** [nanutechsolution.com](https://nanutechsolution.com)
- **Katalog produk:** [github.com/nanutechsolution/nanutechsolution.github.io](https://github.com/nanutechsolution/nanutechsolution.github.io)

