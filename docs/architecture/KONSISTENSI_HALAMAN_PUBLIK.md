# Konsistensi UI/UX Halaman Publik

Audit generasi desain seluruh halaman publik setelah Header Global, Profil,
Berita, dan Kontak selesai. Halaman yang masih memakai hero datar ghost-word
generasi pertama disamakan bahasanya; halaman yang sudah kohesif (Home)
dibiarkan.

## Perubahan

### Program (`/program`)
- Hero foto terasering + breadcrumb Beranda › Program + judul "Program Kami"
  + subjudul + gelombang pemisah (menggantikan hero datar ghost-word).
- **Chip kategori dari database** (`ProgramCategory` yang memiliki program
  aktif/disujui, beserta jumlahnya) dengan status aktif; filter
  `?kategori=` yang sudah ada kini dapat diklik langsung di halaman.
  Pemetaan label menu header tetap berlaku: "Pemberdayaan Masyarakat" →
  kategori Ekonomi Keluarga, "Kemanusiaan" → Air & Sanitasi/sosial
  (`programCategoryKeywords()`/`programCategoryMatches()` di controller).
- Kategori pada kartu kini pill emerald konsisten dengan kartu berita;
  keadaan kosong per kategori memiliki pesan + tombol reset.
- Marquee clay di bawah halaman diganti **band CTA penutup** (foto + tombol
  Lihat Kegiatan / Transparansi Dana) seperti band penutup Profil.

### Kegiatan (`/kegiatan`)
- Hero foto keluarga + breadcrumb + tombol Lihat Galeri Foto + wave.
- Heading section "Jadwal & Realisasi Kegiatan" dengan bar emas mengikuti
  pola heading Profil/Kontak. Kartu jadwal/status tidak diubah perilakunya.

### Transparansi (`/transparansi`)
- Hero foto + breadcrumb + wave; kartu statistik agregat tetap di dalam hero.
- Heading "Program yang sedang berjalan" kini memakai pola yang sama
  (scramble + bar emas) dan sub-judul kartu berwarna forest-950;
  anchor dropdown `#laporan-kegiatan`, `#laporan-keuangan`, `#dokumen-publik`
  dipertahankan dengan margin gulir di atas header sticky.

### 404 kustom (`resources/views/errors/404.blade.php`)
- URL publik tidak dikenal kini menampilkan halaman 404 bermerek (extends
  layout publik): hero forest + ghost "404" + tombol Beranda/Pencarian/Berita
  dan daftar tautan halaman utama — bukan halaman error bawaan Laravel.

### Lainnya
- Label footer "Berita Kegiatan" → "Berita" (konsisten dengan navigasi utama).
- Margin gulir anchor global `[id]` dinaikkan 88px → 104px agar judul section
  tidak tertutup header sticky saat dilompati dari dropdown.

## Halaman yang sudah konsisten (tidak diubah)

Home, Profil Yayasan, Berita (daftar + detail), Kontak, Galeri, Pencarian —
sudah memakai pola hero foto/breadcrumb/wave, kartu `lift`, dan heading
ber-bar emas yang sama.

## Verifikasi

- `tests/browser/pages-shots.mjs`: program/kegiatan/transparansi/home di
  1440 & 390px — overflowX=false, 0 error konsol, 0 gambar rusak; chip
  Pendidikan memfilter program dengan benar; anchor `#laporan-keuangan`
  mendarat di bawah header sticky.
- `tests/Feature/PublicPagesConsistencyTest` (3 test): hero + chip database &
  pemetaan alias kategori di Program, pola hero Kegiatan/Transparansi, dan
  404 bermerek untuk URL tidak dikenal.
- Screenshot: `docs/screenshots/{program,kegiatan,transparansi,home}-{1440,390}.png`,
  `program-filter-pendidikan-1440.png`, `transparansi-anchor-1440.png`.
