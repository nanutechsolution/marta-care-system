# Halaman Kontak — Perbaikan Konsistensi UI/UX

Halaman `/kontak` dibangun ulang mengikuti generasi desain yang sama dengan
Profil Yayasan, Berita, dan Header Global (sebelumnya masih memakai hero datar
generasi pertama sehingga tampak "robek" dibanding halaman lain).

## Struktur baru (`resources/views/public/contact.blade.php`)

1. **Hero foto rumah adat Ratenggaro** + breadcrumb Beranda › Kontak, judul
   "Kontak" + subjudul, overlay gradien hijau, dan gelombang pemisah —
   identik dengan pola hero Profil/Berita.
2. **Kanal Resmi Yayasan** — tiga kartu berikon (pin/email/telepon) dengan
   label kecil berhias bar emas di heading section, tombol aksi nyata per
   kanal: Lihat di Peta (anchor `#peta`), Kirim Email (`mailto:`),
   Hubungi (`tel:`) + Chat WhatsApp (`wa.me` diturunkan dari nomor kontak).
   Kartu hanya tampil bila datanya terisi di pengaturan; bila kosong sama
   sekali tampil placeholder **NEEDS CONTENT** (Pengaturan Publik → Kontak).
3. **Lokasi Kami + sidebar**: peta OpenStreetMap (koordinat dari
   `contact_latitude/longitude`), caption memakai alamat pengaturan resmi
   (tidak lagi hardcode "Tambolaka"), tombol Google Maps & OpenStreetMap.
   Sidebar sticky berisi kartu **Jam Operasional** (`contact_hours`, sama
   dengan topbar header), kartu gelap **Ikuti Kami** (ikon sosial varian
   footer, termasuk WhatsApp turunan), dan kartu ajakan **Ingin Berdonasi?**
   menuju `#donasi` (hanya bila informasi donasi terisi).
4. **Band Informasi Donasi** (`#donasi`): kartu hijau tua beraksen emas yang
   menampilkan `donation_info` dari Pengaturan Publik, dengan catatan
   konfirmasi kanal resmi. Section tidak dirender bila kosong.

## Controller

`PublicSiteController::contact()` kini memakai `Setting::getString()` untuk
alamat/email/telepon (menghapus penanganan array di view), meneruskan
`hours`, `whatsappUrl`, `donationInfo`, dan menyelaraskan urutan sosial media
dengan header (Facebook, Instagram, WhatsApp, YouTube, TikTok, X).

## Konsistensi yang dijaga

- Semua teks (alamat, email, telepon, jam, sosial, donasi, koordinat) berasal
  dari Pengaturan Publik — tidak ada kontak fiktif baru; data demo hanya dari
  DemoSeeder dan dapat diganti admin.
- Pola visual sama: `lift` + `data-tilt` + `data-reveal` pada kartu, chip ikon
  emerald bulat, label uppercase clay, bar emas `h-1.5 w-16 bg-clay-600`,
  radius 3xl, target sentuh ≥44px, `<address>` semantik, meta description SEO.

## Verifikasi

- `tests/browser/contact-shots.mjs`: 1440/768/390/360px — overflowX=false,
  0 error konsol, 0 gambar rusak; tautan mailto/tel/wa.me/Google Maps nyata;
  heading Jam Operasional/Informasi Donasi/Ikuti Kami terdeteksi.
- `tests/Feature/ContactPageTest` (2 test): seluruh kanal tampil dari
  pengaturan (termasuk turunan `wa.me/62812...`), dan keadaan kosong menampilkan
  placeholder jujur tanpa tautan palsu. Test lama `SocialMapTest` dan
  `SettingsAndReportsTest` tetap hijau.
- Screenshot: `docs/screenshots/kontak-{1440,768,390,360}.png`,
  `kontak-peta-1440.png`.
