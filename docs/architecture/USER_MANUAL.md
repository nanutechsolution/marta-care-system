# USER MANUAL — MARTA CARE SYSTEM

Dokumen hidup per modul. Bahasa Indonesia, istilah mengikuti label panel.

## Masuk panel admin

1. Buka `/admin`, masuk dengan akun yang diberikan administrator yayasan.
2. Akun dibuat oleh Super Administrator; hubungi Sekretaris bila terkunci. Jangan berbagi kata sandi.
3. Akun tanpa peran yayasan tidak dapat masuk panel — itu disengaja.

## Dasbor

KPI strip menampilkan: Program Aktif, Kegiatan Bulan Ini, Penerima Manfaat Terdata, Mutasi Stok Bulan Ini — semuanya angka nyata dari data.

## Organisasi & Wilayah

- **Divisi / Jabatan / Pegawai / Relawan**: menu *Organisasi*. Pegawai dapat dihubungkan ke akun login agar penugasan lapangan melekat pada akunnya.
- **Kecamatan / Desa**: menu *Wilayah*. Provinsi & kabupaten sudah tersedia dari seed; lengkapi kecamatan/desa wilayah kerja yayasan.

## Program

Alur status: **Draft → Ajukan → Disetujui (Ketua) → Aktifkan → Tutup**. Tombol aksi muncul sesuai status di tabel Program (dengan konfirmasi).
Isi Indikator pada tab di halaman detail program. Status tidak dapat dipilih manual dari form.

## Kegiatan

Buat kegiatan di bawah program, isi jadwal & desa lokasi, lalu tugaskan petugas pada tab **Penugasan Petugas** dan catat peserta pada tab **Peserta**.
Petugas lapangan hanya melihat kegiatan yang ditugaskan kepadanya.

## Penerima Manfaat

NIK tersimpan terenkripsi; NIK yang sama tidak dapat didaftarkan dua kali (muncul pesan pemeriksaan).
Isi status verifikasi dan anggota keluarga bila perlu. Jangan bagikan NIK/foto dokumen ke pihak tanpa kewenangan.

## Bantuan & Gudang

- Catat **Barang Masuk** saat penerimaan; **Barang Keluar** tidak bisa melebihi saldo gudang.
- Mutasi yang tercatat **tidak dapat diubah/dihapus** — kesalahan dikoreksi dengan jenis **Penyesuaian**.
- **Distribusi**: satu penerima per kegiatan, lampirkan foto bukti penerimaan, isi barang yang diserahkan.

## Keuangan (Bendahara)

1. Buat **Jurnal** (draft): nomor unik per periode, tanggal, periode, dana; baris debit *atau* kredit; total harus seimbang.
2. **Postingkan** — setelah terposting jurnal terkunci. Koreksi hanya lewat **Reversal** (tombol pada baris jurnal).
3. **Tahun Fiskal → Periode**: tombol **Tutup Periode** menolak posting selanjutnya ke periode itu.
4. **Laporan Keuangan** (menu Keuangan): neraca saldo per tanggal/dana; pastikan indikator *Seimbang ✓*.
5. **Anggaran Program**: rincian per akun pada tab Rincian Anggaran. **Rekonsiliasi Bank**: bandingkan saldo koran vs buku per periode.

## Monitoring & Evaluasi

Buat Rencana Monitoring, catat **Kunjungan** (menu Monitoring), tambahkan **Temuan** pada tab kunjungan,
lalu tindak lanjut pada halaman Temuan dengan tombol **Tandai Selesai** bila selesai.

## Mitra, Donor & Dokumen

Catat mitra, donor, kerja sama (MoU), dan kontribusi (hubungkan ke jurnal penerimanya bila sudah dijurnalkan).
Dokumen berklasifikasi **Publik / Internal / Rahasia** — Rahasia hanya terbuka bagi Ketua, Sekretaris, Bendahara, Auditor, Super Admin.

## Konten Publik (Pengelola Publikasi)

Halaman, Berita, Galeri berstatus **Publis** tampil di website. Periksa kembali: jangan tampilkan data pribadi penerima manfaat.
Profil & Kontak resmi diisi dari data yang telah dikonfirmasi pengurus.

## Aplikasi Lapangan (PWA `/lapangan`)

1. Masuk dengan akun panel Anda (token tersimpan di HP).
2. Isi Form Penerima Manfaat — berfungsi **tanpa sinyal** (draft di IndexedDB).
3. Status antrean terlihat di header; data tersinkron otomatis saat online atau lewat tombol **Sinkronkan Sekarang**.
4. Bila status **konflik**, hubungi Koordinator — jangan hapus draft.

## Bila ada masalah

- Pesan error berwarna di dekat field: perbaiki sesuai pesan, data isian tidak hilang.
- Lupa kata sandi / akun terkunci: hubungi Sekretaris atau Super Administrator.
- Jangan mengarang data resmi (alamat, legalitas, kontak) — tandai "menunggu konfirmasi".
