# BUSINESS REQUIREMENTS — MARTA CARE SYSTEM

Kebutuhan bisnis per modul (master prompt §8). Prioritas: **W**ajib (Fase 3–6), **S**yarat-rilis.
Data organisasi yang belum terverifikasi tidak diasumsikan ada isinya.

## A. Organization (W)
Profil/sejarah/visi-misi yayasan, struktur organisasi, pengurus & jabatan per periode,
divisi, pegawai & relawan, dokumen legalitas. Konten publikasi dari data ini masuk CMS.

## B. Programs (W)
Kategori, program (periode, wilayah, target, indikator, PIC, sumber dana, anggaran),
alur draft → diajukan → disetujui Ketua → aktif → revisi → tutup. Anggaran terikat ke modul Accounting (budget).

## C. Activities (W)
Agenda program: jadwal, lokasi (geo), penugasan petugas, peserta, dokumentasi foto,
laporan kegiatan, realisasi anggaran, persetujuan koordinator.

## D. Beneficiaries (W)
Pendataan penerima manfaat (identitas internal, alamat/wilayah, keluarga bila perlu),
verifikasi, riwayat program & bantuan, asesmen, dokumen pendukung.
Data pribadi: minimasi + kontrol akses + audit (lihat `SECURITY_DESIGN.md`).

## E. Assistance & Inventory (W)
Kategori bantuan, barang, gudang, penerimaan/pengeluaran/stok (kartu stok),
distribusi ke penerima dengan bukti penerimaan, laporan stok & distribusi.

## F. HR & Volunteers (W)
Staf & relawan, kompetensi, penugasan, kehadiran, riwayat kegiatan, status aktif.

## G. Partners & Donors (W)
Profil mitra/donor, kerja sama & MoU, kontribusi, sumber dana, laporan per donor,
portal terbatas (hanya data yang diizinkan).

## H. Monitoring & Evaluation (W)
Rencana monitoring, kunjungan lapangan, capaian indikator, evaluasi, temuan,
tindak lanjut, laporan dampak.

## I. Documents (W)
Surat masuk/keluar, proposal, MoU, laporan, legalitas, bukti transaksi, arsip foto,
versi dokumen, hak akses per dokumen/klasifikasi.

## J. Financial & Accounting (W, kritis)
Double-entry penuh — lihat `ACCOUNTING_DESIGN.md`. Termasuk dana terikat/tidak terikat (ISAK 35,
dikonfirmasi pengguna 15-12-2026; pengesahan bendahara/auditor yayasan tetap diperlukan),
anggaran, jurnal, buku besar, neraca saldo, laporan posisi keuangan/aktivitas/arus kas,
rekonsiliasi bank, tutup periode, reversal, audit trail.

## K. Public Website & CMS (W)
Beranda, profil, program, kegiatan, berita, galeri, mitra, transparansi, kontak —
dikelola admin tanpa edit kode. Data publik tidak boleh memuat data pribadi penerima manfaat.

## L. PWA Field Operations (W)
Lihat `PWA_OFFLINE_ARCHITECTURE.md`. Pintu rilis: mekanisme offline terbukti lewat pengujian nyata.

## Batasan keras

- Jurnal posted tidak dapat diedit; koreksi = jurnal koreksi/reversal.
- Transaksi akuntansi tidak pernah diposting langsung dari perangkat offline.
- Auditor tidak dapat mengubah transaksi yang diperiksa.
- Petugas lapangan hanya melihat penugasan miliknya.
