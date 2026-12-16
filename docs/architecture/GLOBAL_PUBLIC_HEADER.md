# Global Public Header — Yayasan Marta Peduli Sumba

Satu komponen header global untuk **seluruh halaman publik** (Home, Profil,
Program, Kegiatan, Berita + detail, Transparansi, Kontak, Galeri, Pencarian).
Panel admin/dashboard Filament tidak terpengaruh.

## Komponen & file

| File | Peran |
|---|---|
| `resources/views/components/public-header.blade.php` | **Komponen tunggal `<x-public-header />`** — topbar, main navigation sticky, panel pencarian, drawer mobile. Satu array `$navItems` menjadi satu-satunya sumber menu desktop + mobile. |
| `resources/views/public/layout.blade.php` | Memasang `<x-public-header />` sekali; seluruh halaman publik mewarisi layout ini. Berisi CSS dropdown (hover/focus-within/chevron), `scroll-margin-top` anchor, dan animasi drawer. |
| `resources/js/public.js` | `initMobileMenu` (drawer + reset submenu, breakpoint 1280), `initNavDropdowns` (chevron/Enter/Esc/klik luar), `initMobileSubmenus` (akordeon), `initHeaderSearch` (panel pencarian). |
| `resources/views/public/partials/social-icons.blade.php` | Ikon sosial konsisten (termasuk **WhatsApp** dari nomor kontak `wa.me`), varian `topbar`/`header`/`footer`. |

## Struktur

1. **Top Information Bar** (hijau tua, ikut menggulir pergi):
   alamat, email (`mailto:`), telepon/WhatsApp (`tel:`), jam operasional —
   **hanya tampil bila diisi di Pengaturan Publik** (`contact_address`,
   `contact_email`, `contact_phone`, `contact_hours` baru); bila semuanya
   kosong, topbar tidak dirender sama sekali (tanpa data karangan). Sosial
   media mengikuti pengaturan resmi; di layar <640px hanya 3 ikon prioritas
   (Facebook, Instagram, WhatsApp).
2. **Main Navigation** (putih, sticky, shadow saat tergulir):
   logo unggahan admin atau marka hati–emas bawaan + nama dua baris
   "Marta Peduli / Sumba" + tagline dari pengaturan (`org_tagline`, baru);
   menu tengah Beranda · Profil Yayasan · Program · Kegiatan · Berita ·
   Transparansi · Kontak; ikon pencarian; tombol emas **♥ Dukung Kami**
   menuju halaman Kontak (informasi dukungan — belum ada transaksi donasi,
   lihat NEEDS CONFIGURATION). Navigasi lengkap tampil ≥1280px agar tidak
   berdesakan; di bawahnya hamburger + drawer.
3. **Dropdown** (mouse hover, fokus keyboard `focus-within`, dan tombol
   chevron dengan `aria-expanded`; tombol **Esc** menutup & mengembalikan
   fokus):
   - Profil Yayasan → Tentang Kami, Sejarah, Visi & Misi, Struktur Organisasi,
     Legalitas (anchor section nyata di `/profil`; Legalitas membaca
     `org_established` atau placeholder NEEDS CONTENT)
   - Program → Semua Program + filter kategori Pendidikan/Kesehatan/
     Pemberdayaan Masyarakat/Kemanusiaan (`/program?kategori=…`, dipetakan ke
     kata kunci kategori database)
   - Kegiatan → Dokumentasi Kegiatan (`/kegiatan`), Galeri Foto (`/galeri` baru)
   - Berita → Semua Berita + filter kategori berita
   - Transparansi → Laporan Kegiatan, Laporan Keuangan, Dokumen Publik
     (anchor section nyata di `/transparansi`)
4. **Active menu otomatis** dari path URL (`aria-current="page"`, teks hijau
   tua tebal + garis bawah emas) — termasuk `/galeri` mengaktifkan Kegiatan.
   Tidak ada hardcode per halaman.
5. **Pencarian publik nyata** `/cari?q=…`: mencari berita terbit, program
   aktif/disujui, kegiatan, dan halaman CMS terbit (draf tidak pernah ikut).
   Ikon kaca pembesar membuka panel pencarian di header; drawer mobile
   memiliki kolom cari sendiri.
6. **Mobile drawer**: pencarian, akordeon submenu, CTA Dukung Kami penuh,
   chip kontak + sosial; menutup otomatis setelah memilih halaman, tombol
   hamburger berganti ikon X dengan `aria-expanded`, Esc menutup.

## Pengaturan baru di panel admin

Menu Konten Publik → **Pengaturan Publik** kini memiliki **Tagline Header**
(`org_tagline`) dan **Jam Operasional** (`contact_hours`). Logo header tetap
dari unggahan **Logo Yayasan** yang sudah ada.

## NEEDS CONFIGURATION

- **Integrasi donasi/transaksi**: tombol Dukung Kami mengarah ke halaman
  Kontak (informasi dukungan). Transaksi daring (payment gateway) belum
  dibangun — jangan ditautkan ke rekening tanpa konfirmasi pengurus.
- Isi topbar (alamat/email/telepon/jam) dan tagline pada database produksi
  lewat Pengaturan Publik; nilai demo saat ini berasal dari DemoSeeder.
- Logo resmi yayasan: unggah melalui Pengaturan Publik → Logo Yayasan
  (saat ini marka hati bawaan tampil bila logo belum diunggah).

## Verifikasi (browser nyata, Playwright)

Skrip `tests/browser/header-shots.mjs` — desktop 1440/1366, laptop 1024,
tablet 768, mobile 390/360:

- Seluruh ukuran: **overflowX=false, 0 error konsol, 0 gambar rusak**.
- Dropdown Profil terbuka via hover; chevron via keyboard (Enter →
  `aria-expanded=true`, Esc → `false`); klik Sejarah mendarat di
  `/profil#sejarah-singkat`.
- Sticky terbukti terukur: setelah gulir 900px, main nav di `y=0` dengan
  shadow, topbar sudah lewat (`bottom=-856`) — tanpa pergeseran layout.
- Menu aktif di `/berita` persis pada href `/berita` (`aria-current="page"`).
- Pencarian header mengirim `Tenun` ke `/cari?q=Tenun` dengan hasil nyata.
- Mobile: drawer terbuka, akordeon Kegiatan menampilkan Galeri Foto, klik
  menuju `/galeri`, drawer tertutup setelah navigasi.

Test fitur `PublicHeaderTest` (6 test) mengunci: isi topbar dari pengaturan,
penyembunyian saat kosong, dropdown & CTA, menu aktif dari rute, pencarian
lintas konten tanpa draf, galeri, filter kategori program, dan section
Legalitas. Suite total saat ini 64 test.

Screenshot di `docs/screenshots/`: `header-{1440,1366,1024,768,390,360}.png`,
`header-dropdown-1440.png`, `header-sticky-1440.png`, `header-pencarian-1440.png`,
`header-mobile-menu-390.png`, `header-mobile-submenu-390.png`,
`header-mobile-360-menu.png`.
