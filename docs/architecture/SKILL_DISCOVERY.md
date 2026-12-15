# SKILL DISCOVERY — MARTA CARE SYSTEM

Tanggal audit: 15 Desember 2026
Fase: PHASE 0 (Discovery) — belum ada kode aplikasi dibuat.

## Metode

1. Inventaris skill lokal terpasang (`~\.agents\skills\`).
2. Pencarian eksternal via Skills CLI: `npx skills find <query>` untuk
   `laravel filament`, `pwa offline`, `accounting double-entry`,
   `laravel security testing`.
3. Verifikasi kandidat: jumlah install, bintang GitHub repo sumber,
   security audits (skills.sh), dan isi SKILL.md.
4. Verifikasi kompatibilitas versi langsung ke Packagist (bukan asumsi nama skill).
5. Skill terpilih dipasang global lalu dibaca penuh (termasuk referensi wajib).

## Skill lokal yang ditemukan

| Skill | Sumber | Relevan untuk | Status |
|---|---|---|---|
| `find-skills` | Lokal terpasang | Mekanisme discovery itu sendiri | Dipakai (prosedur) |
| `laravel-best-practices` | Lokal terpasang | Laravel: architecture, eloquent, migrations, security, validation, db-performance, queue-jobs, routing, caching, testing (rujuk skill testing) | **Dipilih — utama** |
| `ui-ux-pro-max` | Lokal terpasang | UI/UX dashboard, design system, aksesibilitas, form, navigasi | **Dipilih — utama UI/UX** |
| `web-design-guidelines` | Lokal terpasang (snapshot Vercel `web-interface-guidelines`, SHA terpin) | Review guideline interface web | **Dipilih — pendukung audit UI** |
| `playwright-cli` | Lokal terpasang | Browser testing / QA (PHASE 7) | Dipilih — pendukung testing |
| `security-audit` | Lokal terpasang (folder tooling audit internal: diff-review, unit-review, deps) | Security review terstruktur | Dipilih — pendukung security |
| `docx`, `pptx` | Lokal terpasang | Dokumen yayasan bila diminta | Cadangan |

Catatan: folder `security-audit` lokal adalah toolkit proses audit
(bukan SKILL.md tunggal) — tetap berguna untuk review keamanan Fase 7.

## Skill eksternal — hasil pencarian & evaluasi

### Filament

| Kandidat | Installs | Repo stars | Keputusan |
|---|---|---|---|
| `ulpi-io/skills@laravel-filament` | 464 | 6 | **Dipilih & dipasang.** Alasan: eksplisit API v5 (actions terpusat `Filament\Actions\*`, layout `Filament\Schemas\*`), security audits di skills.sh lolos (Agent Trust Hub, Socket, Snyk), memuat `references/namespaces.md` yang sudah dibaca penuh. Kehati-hatian: bintang repo kecil (6) → isinya diverifikasi terhadap dokumentasi resmi Filament 5 sebelum dipakai mengikuti satu pun pola. |
| `marcelorodrigo/agent-skills@filament-pro` | 1.3K | — | Tidak dipilih: hanya "filament-pro" (pembayaran/Pro?) — cakupan tidak jelas untuk kebutuhan resource v5 umum. |
| `jotafurtado/dev-skills@laravel-filament-v5` | 73 | — | Tidak dipilih: relevan v5, tetapi install rendah dan tumpang-tindih dengan `ulpi-io`; tidak perlu dua skill Filament. Dicatat sebagai cadangan. |
| `jotafurtado/dev-skills@laravel-filament-v5-ui-ux` | 50 | — | Tidak dipilih: tumpang-tindih dengan `ui-ux-pro-max` lokal. |
| Lainnya (`wakqasahmed/...` 15–23 installs, `majdghithan/...` 40) | <50 | — | Tidak dipilih: terlalu kecil/belum terverifikasi; risiko instruksi kedaluwarsa v3. |

### PWA / offline-first

| Kandidat | Installs | Keputusan |
|---|---|---|
| `alinaqi/maggy@pwa-development` | 5.2K (712 stars) | **Dipilih & dipasang.** SKILL.md dibaca penuh. Peringatan isi: skill ini generik (bukan Laravel/IndexedDB sync-queue). Bagian relevan: manifest, service worker, Workbox `BackgroundSyncPlugin`. Bagian yang **tidak** diikuti mentah-mentah: contoh strategi Vite/React, dan tidak ada konsep idempotency-key/conflict. Desain sync MARTA CARE tetap mengikuti §10 master prompt + dokumen `PWA_OFFLINE_ARCHITECTURE.md` (Fase 5). |
| `agents-inc/skills@web-pwa-offline-first` | 186 | Tidak dipilih: lebih relevan judulnya (offline-first forms), tetapi reputasi/install lebih kecil dari `alinaqi`; dicatat untuk ditinjau ulang pada Fase 5 bila perlu referensi kedua. |
| `mattiasgeniar/offline-first-pwa` | 23 | Tidak dipilih: install terlalu kecil. |

### Accounting / double-entry

| Kandidat | Installs | Keputusan |
|---|---|---|
| `agiprolabs/claude-trading-skills@trade-accounting` | 569 | Tidak dipilih: konteks trading, bukan yayasan nonprofit. |
| `ouachitalabs/skills@Beancount Accounting` | 224 | Tidak dipilih: Beancount (plaintext ledger personal), bukan sistem akuntansi yayasan berbasis CoA/periode. |
| `peterbamuhigire/chwezi-dev-engine@saas-accounting-system` | 64 | Tidak dipilih: konteks SaaS komersial. |
| `hamzabellouch/agent-skills@double-entry-ledger-architecture` | 3 | Tidak dipilih: install sangat kecil, tidak terverifikasi. |
| **Tidak ada skill yang cocok** | — | **Keputusan: gunakan dokumentasi resmi + standar akuntansi sebagai sumber utama** (lihat di bawah). Tidak membuat skill sendiri. |

Sumber utama akuntansi (Fase 1/4):
- ISAK 35 (IAI) — penyajian laporan keuangan entitas berorientasi nonlaba:
  laporan posisi keuangan, laporan aktivitas, laporan arus kas;
  aset bersih dengan pembatasan vs tanpa pembatasan (dana terikat/tidak terikat).
- Aturan keras master prompt §9 (debit=kredit, jurnal posted immutable, reversal, tutup periode).
- **Asumsi yang harus dikonfirmasi bendahara/auditor yayasan** sebelum Fase 4.

### Laravel security / testing

Hasil `npx skills find laravel security testing` didominasi skill kecil (&lt;50 installs,
banyak untuk versi lama seperti "laravel-12-best-practices", 2 installs).
**Tidak ada yang dipilih.** Sumber utama:
- Sub-bab `rules/security.md` pada skill lokal `laravel-best-practices` (dibaca saat implementasi).
- Dokumentasi resmi Laravel (authorization, permissions via Spatie).
- Testing: Pest + plugin Laravel (pola terbukti proyek lokal `sekolahkita`: Pest 4 + PHPUnit 12),
  ditambah `references/testing.md` pada skill `laravel-filament` terpilih.

### Laravel Boost skill

Tidak ditemukan skill Boost khusus yang kredibel pada pencarian.
Keputusan: gunakan **Laravel Boost sebagai package resmi** (`laravel/boost`,
terverifikasi di Packagist, lihat laporan audit) untuk navigasi kode/dokumentasi
di dalam proyek; bukan sebagai pengganti testing/review.

## Ringkasan skill terpilih (final)

| # | Kebutuhan | Skill/sumber terpilih | Peran |
|---|---|---|---|
| 1 | Laravel dev & best practices | `laravel-best-practices` (lokal) | Utama |
| 2 | Filament 5 resources/pages/widgets/actions/forms/tables | `laravel-filament` v2.1.0 (`ulpi-io/skills`, terpasang) + dokumentasi resmi Filament 5 | Utama |
| 3 | Laravel Boost workflow | Package resmi `laravel/boost` (dev) + docs https://boost.laravel.com | Utama |
| 4 | Laravel security | `laravel-best-practices/rules/security.md` + `security-audit` lokal + docs Laravel | Utama |
| 5 | DB architecture & Eloquent | `laravel-best-practices` (`eloquent.md`, `migrations`, `db-performance.md`) | Utama |
| 6 | Accounting double-entry | **Tidak ada skill cocok** → ISAK 35 + master prompt §9 + docs resmi | Utama (bukan skill) |
| 7 | PWA offline-first | `pwa-development` (`alinaqi/maggy`, terpasang) — parsial, diverifikasi | Pendukung Fase 5 |
| 8 | UI/UX dashboard & responsive | `ui-ux-pro-max` (lokal) + `web-design-guidelines` (lokal) | Utama |
| 9 | Automated testing | Pest + `laravel-filament/references/testing.md` + `playwright-cli` | Utama |
| 10 | Performance optimization | `laravel-best-practices` (`db-performance.md`, `caching.md`) + bagian performance `pwa-development` | Utama |

## Referensi dokumentasi resmi

- Laravel: https://laravel.com/docs
- Filament: https://filamentphp.com/docs
- Laravel Boost: https://boost.laravel.com · https://github.com/laravel/boost
- Packagist API (verifikasi versi): https://repo.packagist.org/p2/{package}.json

## Aturan penggunaan skill dalam proyek ini

1. Urutan kebenaran: dokumentasi resmi versi terpasang > skill terpilih > contoh umum.
2. Skill eksternal tidak pernah mengesampingkan master prompt (khususnya §9 akuntansi & §16 aturan keras).
3. Setiap pola dari skill `laravel-filament` wajib cocok dengan `references/namespaces.md` v5
   (actions dari `Filament\Actions\*`; layout dari `Filament\Schemas\*`; badge via `TextColumn->badge()`).
4. Business logic tidak tinggal di Filament Resource — didelegasikan ke Action/Service class aplikasi.
