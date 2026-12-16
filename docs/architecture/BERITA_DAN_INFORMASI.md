# Halaman Berita & Informasi — Yayasan Marta Peduli Sumba

Halaman publik `/berita` (daftar) dan `/berita/{slug}` (detail), terintegrasi penuh
dengan CMS Filament yang sudah ada (menu **Konten Publik → Berita**). Tidak ada
panel admin baru. Baris menu "Berita" berstatus active di header publik.

## Route

| Method | URL | Fungsi |
|---|---|---|
| GET | `/berita` | Daftar berita: hero rumah adat Ratenggaro, breadcrumb Beranda › Berita, filter kategori (Semua/Kegiatan/Program/Pengumuman/Artikel), pencarian (judul/ringkasan/isi), filter tahun, artikel unggulan editorial + kartu grid bervariasi, sidebar Berita Terpopuler + Berlangganan, paginasi server-side (7 per halaman) |
| GET | `/berita?kategori=program` dst. | Filter yang sama berfungsi penuh tanpa JavaScript (reload) |
| GET | `/berita` (AJAX `X-Requested-With`) | Mengembalikan hanya parsial hasil `public.partials.news-results` untuk filter/pencarian/tahun/paginasi **tanpa reload** |
| GET | `/berita/{slug}` | Detail artikel SEO-friendly: kategori, judul, ringkasan, tanggal, penulis, waktu baca, jumlah dibaca, foto utama, isi RichEditor tersanitasi, galeri foto, bagikan (WhatsApp/Facebook/X/salin tautan/Web Share), berita terkait, navigasi sebelum/sesudah, tombol "Kembali ke daftar berita" |
| POST | `/berita/langganan` | Berlangganan newsletter (throttle 5/menit, validasi email, honeypot anti-spam) |
| GET | `/berita/langganan/konfirmasi/{token}` | Konfirmasi email → status `subscribed` |
| GET | `/berita/langganan/berhenti/{token}` | Berhenti berlangganan → status `unsubscribed` |

## Migrasi baru

1. `2026_12_16_065454_create_newsletter_subscriptions_table` — `email` unik,
   `token` UUID unik, `status` (pending/subscribed/unsubscribed), IP, `confirmed_at`.
2. `2026_12_16_065455_add_news_fields_to_posts_table` — kolom `category`
   (kegiatan/program/pengumuman/artikel), `excerpt`, `seo_title`,
   `seo_description`, `gallery` (JSON path foto), `views_count`.

File bahasa baru: `lang/id/pagination.php` (Sebelumnya/Berikutnya) dan paginasi
Tailwind bermerek di `resources/views/vendor/pagination/tailwind.blade.php`
(emerald, target sentuh 44px) — dipakai juga halaman Kegiatan.

## Komponen utama

- `PublicSiteController::news()` — filter kategori/pencarian (`LIKE` pada
  title/excerpt/body)/tahun, paginasi `withQueryString()`, daftar terpopuler
  berdasarkan `views_count` aktual, tahun terbit dinamis, respons AJAX parsial.
- `PublicSiteController::newsShow()` — menghitung kunjungan **sekali per sesi**
  (`Post::recordViewOncePerSession()`), berita terkait diprioritaskan sekategori.
- `subscribeNewsletter()` / `confirmSubscription()` / `unsubscribeNewsletter()` —
  alur double opt-in dengan email konfirmasi `ConfirmSubscriptionMail`.
- View: `public/news.blade.php` (daftar + detail), `public/partials/news-results.blade.php`
  (hasil AJAX: unggulan besar + grid), `emails/confirm-subscription.blade.php`.
- JS: `initNewsFilter()` di `resources/js/public.js` — chip kategori aktif,
  pencarian debounce 450ms, select tahun, klik paginasi, `history.replaceState`,
  AbortController untuk permintaan usang.
- Model: `Post::CATEGORIES`, `excerptText()`, `metaDescription()`,
  `categoryLabel()`; `NewsletterSubscription`.

## SEO

Detail artikel menyertakan `og:type/title/description/url/image`,
`article:published_time`, dan JSON-LD `NewsArticle`. Slug unik & otomatis dari
judul di panel admin. Gambar daftar memakai `loading="lazy"` + dimensi eksplisit;
gambar unggulan/hero `fetchpriority="high"`.

## Mengelola berita melalui admin

Panel → Konten Publik → Berita (peran pengelola publikasi/super admin):

1. **Tambah** → isi Judul (slug terisi otomatis), pilih **Kategori Berita**,
   tulis **Ringkasan** (opsional — otomatis dari isi bila kosong), tulis isi
   dengan RichEditor (tebal/subjudul/daftar/lampiran gambar).
2. Kolom kanan **Publikasi & Sampul**: unggah **Foto Sampul**, unggah hingga
   8 **Galeri Foto Kegiatan** (dapat diurutkan ulang), isi **SEO Title** &
   **SEO Description** bila perlu.
3. **Status Draft** = hanya di panel. **Publis** + Tanggal Publis lampau =
   tampil publik; tanggal masa depan = terjadwal (belum tampil, detail 404).
4. Tabel daftar menampilkan kategori, jumlah dibaca, status, dan filter
   kategori/status. Hak akses mengikuti permission Filament yang sudah ada.

## Data demo

`DemoSeeder` menanam 10 berita demo (5 lama diperkaya kategori/ringkasan/
jumlah dibaca + 5 judul contoh penugasan bertanda **[DEMO]** di judul & isi —
bukan fakta yayasan). Berita unggulan memiliki galeri 4 foto. Field baru hanya
diisi bila kosong sehingga suntingan admin tidak pernah ditimpa seeder.
Foto demo berlisensi terbuka (CC0/PDM/CC BY via Openverse, kredit di
`storage/app/public/demo/real/CREDITS.md`) dengan fallback ilustrasi.

## NEEDS CONFIGURATION

- **Email newsletter**: konfirmasi dikirim via mailer Laravel. Di dev memakai
  log; produksi wajib SMTP aktif (`MAIL_*` di `.env`) agar email konfirmasi
  benar-benar terkirim. Tanpa SMTP, langganan tertahan di status `pending`.
- Konten kontak footer (email/telepon) dan seluruh data organisasi lain masih
  contoh demo — ganti lewat Pengaturan Publik sebelum go-live.

## Verifikasi (browser nyata, Playwright)

Skrip `tests/browser/news-shots.mjs` + `tests/browser/admin-post-shot.mjs`:

- `/berita` di 1440/1366/768/390/360px dan detail di 1440/360px:
  **overflowX=false di semua ukuran, 0 error konsol, 0 gambar rusak**.
- Filter kategori Program (AJAX) menemukan berita program; pencarian "Tenun"
  (debounce) menemukan hasil; paginasi halaman 2 berfungsi tanpa reload;
  tombol kembali di detail mobile terdeteksi.
- Form tambah berita admin memuat seluruh field baru dengan 0 error konsol.
- Test fitur `NewsPageTest` (8 test): hero/filter/sidebar, AJAX parsial,
  pencarian & keadaan kosong, filter tahun & paginasi, draft/terjadwal
  tidak pernah tampil publik, meta SEO + JSON-LD + hitungan dibaca sekali
  per sesi, alur newsletter (honeypot, validasi, konfirmasi, berhenti).

Screenshot tersimpan di `docs/screenshots/`:
`berita-{1440,1366,768,390,360}.png`, `berita-filter-program-1440.png`,
`berita-pencarian-tenun-1440.png`, `berita-halaman2-1440.png`,
`berita-detail-1440.png`, `berita-detail-galeri-1440.png`,
`berita-detail-360.png`, `admin-post-form.png`.
