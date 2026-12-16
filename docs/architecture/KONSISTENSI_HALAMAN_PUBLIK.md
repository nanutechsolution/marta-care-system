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

## Animasi publik (halus, tanpa scramble)

Animasi yang menghidupkan UI publik dipertahankan dengan nada halus dan
menghormati `prefers-reduced-motion` (blok GSAP hanya berjalan bila tidak
reduced-motion; CSS marquee/badge juga dimatikan pada media tersebut):

- **Intro hero Beranda**: eyebrow → baris judul → subjudul → CTA →
  statistik masuk berurutan (`expo.out`, `clearProps` agar berakhir bersih).
- **Reveal saat gulir** (`data-reveal`): fade + geser halus ke atas untuk
  heading, paragraf, dan kartu. Heading tidak lagi memakai efek scramble
  glyph acak — teks selalu utuh, hanya muncul dengan lembut.
- **Count-up statistik** (`data-count`): angka menghitung menuju nilai
  akhir; HTML sudah berisi nilai akhir sehingga tanpa JS / reduced-motion
  angka tetap benar.
- **Marquee teks** (strip mitra & strip kata Beranda) dan **badge teks
  melingkar berputar** (`spin-slow`) berjalan, berhenti saat hover/fokus.
- Animasi non-teks yang menyertai: parallax & clip-reveal gambar,
  pertumbuhan bar statistik, garis timeline sejarah, denyut pin peta, serta
  efek hover/interaktif (lift, tilt, magnetic, glow kursor).

Verifikasi: `tests/browser/animations-check.mjs` — elemen reveal di bawah
layar mulai `opacity: 0` lalu terlihat penuh setelah digulir masuk, teks
heading tetap utuh tanpa scramble, hero berakhir `opacity: 1`, counter
berakhir tepat di nilai akhir, ketiga animasi CSS teks berjalan, konteks
emulasi reduced-motion tetap menampilkan nilai akhir, 0 error konsol.

## Poles mobile (skill UI/UX: design-taste, ui-ux-pro-max, Web Interface Guidelines)

Audit mobile di 390px (semua halaman) dan 360px (halaman kunci) memakai
`tests/browser/mobile-audit.mjs`, lalu perbaikan berbasis bukti:

- **Target sentuh ≥44px** (prioritaskan iOS 44pt / Tailwind `min-h-11 min-w-11`):
  ikon sosial topbar 40→44px; tautan judul Terpopuler, judul terkait,
  hasil pencarian, nilai email/telepon Kontak, dan chip kategori detail
  dinaikkan menjadi `min-h-[44px]`. Kontrol zoom Leaflet menjadi 44px
  (spesifisitas ditambah `.leaflet-touch` agar menang atas CSS Leaflet 30px).
- **Kontras teks kecil**: `text-stone-400` (±2,6:1) pada latar terang diganti
  `stone-500` (±4,8:1) untuk kode program, hitungan chip, label
  sebelum/sesudah artikel, tanggal terkait, mitra, placeholder struktur,
  dan ikon meta. Footer gelap tidak berubah (sudah lulus).
- **Gestur tanpa jebakan**: peta Leaflet `dragging: false` sampai disentuh/
  diklik/difokuskan; peta kontak OSM klik-untuk-aktifkan (overlay tombol)
  sehingga gulir sentuh halaman tidak tertahan iframe.
- **Drawer mobile**: gulir latar dikunci saat terbuka, `overscroll-behavior:
  contain`, padding bawah safe-area; header sticky mendapat padding-top
  safe-area untuk landscape ber-notch.
- **Chip scroller**: baris chip Berita/Program dan rail cerita Beranda
  memakai kelas `chip-scroller` — scrollbar disembunyikan dan tepi kanan
  memudar di mobile sebagai petunjuk geser.
- **Transparansi**: statistik 2 kolom di mobile dengan angka `text-4xl`
  (hero jauh lebih pendek); **Program**: kartu tidak lagi menumpuk sticky
  di <768px (`position: static`) agar gulir mobile lancar.

Pengecualian audit yang disengaja: skip-link sr-only (1×1, tampil saat
fokus), input honeypot anti-spam di luar layar, dan tautan atribusi inline
di dalam kalimat (pengecualian target WCAG untuk tautan inline).

Hasil audit akhir: **0 target kecil, 0 overflow horizontal, 0 error
konsol, 0 gambar rusak** di 10 halaman (390px) dan halaman kunci (360px);
interaksi overlay peta dan kunci gulir drawer terverifikasi.

## Audit total mobile: bug hamburger dari posisi scroll

Reproduksi (`tests/browser/hamburger-probe.mjs`): gulir ke 1400px lalu ketuk
hamburger — drawer terbuka **di luar viewport** (`headerTop=-1971`,
`scrollY` melonjak) sehingga pengguna mengira menu tertutup.

Akar masalah rangkap:

1. Kunci gulir drawer dipasang pada `<body>` (`overflow:hidden`) — itu
   mengubah body menjadi scroll-container sendiri sehingga header sticky
   kehilangan jangkar viewport. Kini kunci dipasang pada `<html>`
   (root scroller).
2. Panel drawer berada di dalam `<header>` yang memiliki `backdrop-filter`
   saat sticky — filter membuat containing block sehingga panel `fixed`
   terkurung di kotak header (75px). Drawer kini **overlay fixed
   full-viewport sebagai sibling di luar `<header>`**, dengan padding atas
   selebar header, tombol **Tutup** di dalamnya, `visibility:hidden` saat
   tertutup (keluar dari urutan Tab), dan animasi grid yang sama.

Hasil sesudah perbaikan: dari scroll mana pun, header tetap `top:0`,
panel menutupi viewport (0–844px), tautan pertama & CTA Dukung Kami di
dalam layar, swipe di drawer tidak menutupnya, kunci gulir `<html>`
aktif saat terbuka dan lepas saat tertutup.

Audit total mobile (`tests/browser/mobile-audit.mjs`) kini juga mencakup:
10 halaman pada 390px, halaman kunci pada 360px, landscape 844×390, dan
teks diperbesar 125% (font root 20px) — hasil akhir **0 overflow, 0 target
sentuh kecil, 0 input berfont &lt;16px (anti zoom iOS), 0 error konsol, 0
gambar rusak**. Poles tambahan: badge kategori 11px→12px, umpan balik
tekan `a:active` pada pointer coarse.

## Audit mobile mendalam: Berita Detail, Transparansi, Kontak

Audit per segmen gulir (atas/tengah/bawah/dasar) di 390px + cek otomatis
360px memakai `tests/browser/mobile-3pages.mjs` (elemen melebar keluar
layar di luar scroller, target sentuh &lt;44px, font input &lt;16px, gambar
rusak, interaksi nyata):

- **Berita detail**: mini-bar mobile yang tadinya terus tampil hingga
  menutupi bar bawah footer kini disembunyikan saat footer terlihat
  (observer footer + `inert`), terverifikasi `barTop = tinggi viewport`
  dan inert di dasar halaman. Anchor drawer Transparansi mendarat tepat
  di bawah header sticky (`elTop=104`), tombol salin tautan memberi
  umpan balik, chip kategori kini `min-h-[44px]`.
- **Transparansi**: label bar statistik tidak lagi membungkus angka
  ("0 kegiatan" satu baris; nama program `min-w-0`, angka `shrink-0`).
- **Kontak**: alamat pada caption peta membungkus dua baris (tidak lagi
  terpotong satu baris); overlay klik-untuk-aktifkan peta terverifikasi.
- **Konten RichEditor**: tautan panjang `overflow-wrap:anywhere`, gambar
  `height:auto`, dan tabel dibungkus gulir horizontal internal — konten
  admin tidak bisa melebar melewati layar ponsel.

Audit ulang khusus detail berita (`tests/browser/berita-detail-mobile.mjs`,
390/360px + landscape 844×390 + teks 125%): keadaan mini-bar terverifikasi
di empat posisi gulir (sembunyi di atas &amp; dasar, tampil di tengah isi).
Perbaikan lanjut: baris meta artikel kini penulis satu baris penuh di
mobile dengan statistik berkelompok di bawahnya (kembali sebaris di
sm+ via `sm:contents`), tombol "Kembali ke daftar berita" selebar penuh
di mobile, dan `overflow-wrap:break-word` pada isi artikel untuk kata
sangat panjang dari konten admin.

Hasil akhir ketiga halaman (390 &amp; 360px): 0 overflow, 0 elemen melebar,
0 target kecil, 0 input kecil, 0 gambar rusak, 0 error konsol.

## Rombak total detail berita mobile-first (Tailwind)

Halaman detail berita dirombak mobile-first (gaya dasar mobile, naik
breakpoint `sm:`/`lg:`) tanpa mengubah data/SEO/perilaku backend:

- Breadcrumb satu baris anti-wrap (judul `min-w-0 flex-1 truncate`).
- Judul `text-[1.75rem]` mobile → `sm:text-4xl` → `lg:text-[2.75rem]`.
- Meta menjadi `<dl>` grid 3 kolom di mobile (ikon, nilai tebal, label
  `sm:sr-only`; tanggal pendek `d M Y` di mobile, panjang di sm+) dan
  kembali sebaris penuh di desktop via `sm:contents`.
- Foto utama full-bleed edge-to-edge di mobile (`-mx-4`), bertepi membulat
  di sm+.
- Galeri: heading pola halaman lain (bar emas) + grid `gap-3 sm:gap-4`.
- Bagikan mobile: varian `grid` pada partial tombol bagikan — 2 kolom
  penuh selebar sel (WhatsApp/Facebook/X/Salin, Bagikan Lainnya membentang).
- Berita terkait mobile: baris daftar horizontal (thumbnail 96px, tanggal,
  judul 2 baris, chevron) menggantikan kartu vertikal.
- Mini-bar: ditambah tombol WhatsApp 44px di samping Salin Tautan.
- Paragraf pembuka artikel memakai `clamp()` agar skala halus di semua lebar.

Verifikasi: `tests/browser/berita-detail-mobile.mjs` (390/360/landscape/
teks-besar — 0 overflow/target kecil/gambar rusak; mini-bar benar di 4
posisi gulir) + probe desktop 1440px (meta `display:contents`, sel sejajar
sebaris, sidebar utuh).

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
