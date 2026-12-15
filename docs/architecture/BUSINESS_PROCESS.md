# BUSINESS PROCESS — MARTA CARE SYSTEM

Alur mengikuti cara kerja nyata yang dijelaskan master prompt §4 (siapa memakai, tujuan,
validasi, status, konfirmasi). Diagram memakai notasi alur keputusan sederhana.

## 1. Program

```
Staf/Koordinator buat program (draft)
  → lengkapi target, indikator, wilayah, anggaran, sumber dana
  → ajukan → Ketua Yayasan setujui / tolak dengan catatan
  → Aktif: kegiatan & budget berjalan
  → Revisi anggaran/periode: pengajuan perubahan (tidak menimpa versi lama)
  → Tutup program: realisasi dibekukan untuk posting baru, laporan akhir terbit
```

## 2. Kegiatan lapangan & distribusi

```
Koordinator jadwalkan kegiatan + tugaskan petugas (per wilayah)
  → Petugas membuka penugasan di PWA (online: data tersinkron; offline: draft lokal)
  → Catat peserta / penerima manfaat + foto + lokasi
  → Serahkan bantuan dari stok gudang (bukti penerimaan terfoto)
  → Laporan kegiatan → Koordinator verifikasi → setujui
Stok gudang berkurang hanya saat distribusi disetujui; selisih stok = temuan M&E.
```

## 3. Keuangan & akuntansi

```
Bukti transaksi masuk (kas masuk/keluar, bank, distribusi non-kas)
  → Bendahara input/validasi → jurnal draft → periksa keseimbangan debit=kredit
  → Approval sesuai kewenangan → POSTING (immutable)
  → Koreksi hanya via jurnal koreksi / reversal yang mereferensikan jurnal asal
Periode ditutup → tidak ada posting ke periode itu; laporan per program & sumber dana terbit dari ledger.
```

## 4. Monitoring & evaluasi

```
Rencana monitoring per program → kunjungan lapangan (form mobile)
  → capaian indikator vs target → temuan → tindak lanjut berstatus
  → selesai atau eskalasi ke Koordinator/Ketua
```

## 5. Publikasi & transparansi

```
Pengelola Publikasi susun berita/kegiatan/galeri (draft) → pratinjau → terbit
Konten publik tidak memuat data pribadi penerima manfaat.
Halaman Transparansi menampilkan ringkasan laporan yang sudah disetujui bendahara.
```

## 6. Sinkronisasi PWA (ringkas)

Draft (lokal) → Pending → Syncing → Synced | Conflict (perlu keputusan koordinator) | Failed (retry).
Idempotency key mencegah duplikasi saat retry. Jurnal akuntansi tidak pernah dibuat dari offline.
Rincian: `PWA_OFFLINE_ARCHITECTURE.md`.
