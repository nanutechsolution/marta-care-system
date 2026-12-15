# PWA & OFFLINE ARCHITECTURE — MARTA CARE SYSTEM (Fase 5)

## Tujuan pengguna

Petugas lapangan di wilayah dengan sinyal tidak stabil tetap bisa: melihat penugasan,
mengisi pendataan/peserta, memfoto bukti, mencatat lokasi, membuat laporan kegiatan —
lalu tersinkron otomatis saat jaringan kembali. Tidak ada pekerjaan hilang diam-diam.

## Prasyarat teknis

- HTTPS di produksi (dev: `localhost` / `*.test` Herd lokal masih bisa service worker).
- Manifest: `name` MARTA CARE SYSTEM, `display: standalone`, ikon 192/512 + maskable.
- Service worker: precache aset shell statis; strategi `NetworkFirst` untuk HTML navigasi,
  `CacheFirst` (dengan expiration) untuk aset statis — pola Workbox dari skill `pwa-development`
  terpilih, diimplementasikan tanpa mengasumsikan bundler React/Vite-PWA mentah-mentah.

## Penyimpanan lokal (IndexedDB)

| Object store | Isi |
|---|---|
| `assignments` | Penugasan & detail kegiatan yang diunduh sebelum ke lapangan |
| `drafts` | Draft form (beneficiary, peserta, laporan) — status lokal draft/pending |
| `syncQueue` | Mutasi antre: `client_id` (UUID), endpoint, payload, hash, percobaan, jadwal retry |
| `meta` | Versi skema lokal, lastSyncAt, identitas petugas |

Foto disimpan sebagai `Blob` di IndexedDB sampai tersinkron (bukan hanya preview URL).

## Protokol sinkronisasi

1. **Push mutasi** antrean: kirim dengan header `Idempotency-Key: {client_id}`.
2. Server: tabel `pwa_sync_records` unik pada `client_id` → retry aman, tidak pernah dobel.
   Respons untuk `client_id` yang sudah ada = hasil tersimpan sebelumnya (idempotent replay).
3. Validasi server identik dengan validasi panel (Form Request/Service yang sama).
4. Konflik: bila versi server berubah sejak draft dibuat → status `conflict`,
   koordinator menyelesaikan (terima server / pakai lokal / gabung manual). Konflik tidak menimpa diam-diam.
5. **Pull delta**: penugasan & master wilayah diperbarui dengan `updated_since` + cursor.
6. Status UI: Draft → Pending → Syncing → Synced | Conflict | Failed (dengan pesan & tombol "Coba lagi").

## Batasan keras

- Jurnal akuntansi **tidak** dibuat/ diposting dari klien offline — hanya data lapangan yang tersinkron.
- Batas ukuran antrean foto (mis. kompres sebelum simpan; gagal simpan = error terlihat, bukan diam).
- Background Sync hanya bila browser mendukung; fallback: retry saat aplikasi dibuka & event `online`.

## Bukti pengujian (gate Fase 5 dinyatakan selesai)

- Uji airplane-mode end-to-end (browser): isi form offline → restart browser → data tetap di IndexedDB → online → tersinkron sekali (cek `client_id` unik di server).
- Uji retry jaringan putus di tengah unggah foto.
- Uji konflik: dua perangkat mengedit draft yang sama.
- Lighthouse PWA: installable + offline-ready.
Rincian uji: `TESTING_STRATEGY.md`.
