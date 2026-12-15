# UI/UX AUDIT — 16 Desember 2026

Metode: skill `ui-ux-pro-max` (pencarian domain aksesibilitas/sentuhan + design-system Fase 3)
dan `web-design-guidelines` (Vercel, daftar periksa formal), **bukti visual**: screenshot Playwright
(beranda desktop+mobile, transparansi mobile, lapangan mobile, login admin, program desktop)
sebelum & sesudah perbaikan. Badge "Edit with Herd" pada screenshot adalah overlay alat dev lokal,
bukan bagian aplikasi.

## Temuan & perbaikan yang diterapkan

### Website publik (`resources/views/public/`)
- `layout.blade.php` — tautan navigasi kini target sentuh **44px** (`min-h-[44px]`), halaman aktif ditandai **aria-current + gaya aktif**, ditambah **skip-link** "Lewati ke konten utama", `:focus-visible` eksplisit, `touch-action: manipulation`, tap-highlight disetel, dukungan `prefers-reduced-motion`, brand `translate="no"`, logo dengan dimensi eksplisit.
- `news.blade.php` — foto sampul: `alt` bermakna (judul berita), `width/height` 1200×675 + `aspect-video` (anti-CLS), `fetchpriority="high"`.
- `home.blade.php` — judul utama `text-balance`.
- `transparency.blade.php` — angka KPI memakai `tabular-nums`.

### PWA lapangan (`resources/views/pwa/lapangan.blade.php`)
- Semua input kini memiliki atribut **`name`**, `autocomplete` yang tepat (email/username, nama), `spellcheck="false"` pada email & NIK, dan **placeholder contoh berakhiri "…"** sesuai guideline.
- Status koneksi & sinkronisasi memakai **`aria-live="polite"`** agar perubahan diumumkan ke pembaca layar.
- Input berkas foto kini minimal **48px**; header memakai `env(safe-area-inset-top)`; `:focus-visible` dan `touch-action: manipulation` eksplisit.

### Panel Filament (login, dashboard, resource)
✓ **Pass** — tidak ada temuan yang perlu perbaikan kode aplikasi: label terhubung, ring fokus terlihat, status memakai ikon+teks, error inline, notifikasi `aria-live` bawaan framework. Screenshot login terverifikasi bersih dan konsisten (brand, Bahasa Indonesia, kontras).

## Yang dipertahankan (bukan kekurangan)
- Palet terang + aksen emerald dipertahankan atas dasar pemakaian siang hari di lapangan (keputusan Fase 3); mode gelap panel Filament tetap tersedia bawaan.
- Input berkas menampilkan label bawaan browser ("Choose File" pada browser berbahasa Inggris) — lokalisasi mengikuti bahasa browser pengguna.

## Verifikasi sesudah perbaikan
- Screenshot ulang mobile: target navigasi membesar, placeholder terbaca, hierarki jelas.
- `php artisan test`: **43/43 lulus**; aset dibangun ulang (`npm run build`).
