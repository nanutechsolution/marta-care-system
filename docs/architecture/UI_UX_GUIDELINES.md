# UI/UX GUIDELINES — MARTA CARE SYSTEM

Sumber pola: skill `ui-ux-pro-max` (prioritas aksesibilitas & sentuhan) + `web-design-guidelines`;
di atas pondasi Filament 5 (bukan template dashboard generik).

## Prinsip (dari pertanyaan master prompt §4)

1. Setiap layar menjawab: siapa penggunanya, tujuan membuka, langkah berikutnya terlihat jelas.
2. Label Bahasa Indonesia yang dipahami pengurus non-teknis ("Tanggal Kegiatan", bukan istilah sistem).
3. Validasi di dekat field yang salah; pesan manusiawi ("NIK sudah terdaftar atas nama … — periksa kembali").
4. Aksi destruktif selalu konfirmasi; aksi tanpa jalan kembali (posting jurnal) memperlihatkan ringkasan dulu.
5. Status pekerjaan selalu terlihat (draft/disinkron/konflik/gagal) — petugas tidak menebak.
6. Konsisten: satu pola tabel, form, dan kartu ringkasan di seluruh panel.

## Panel admin (Filament 5)

- Sidebar terstruktur per domain (Program, Kegiatan, Keuangan, …), urutan mengikutikan alur kerja.
- Dashboard per role: Ketua melihat ringkasan organisasi & menunggu persetujuan; Bendahara melihat
  kas & jurnal draft; Petugas melihat penugasannya. Statistik hanya dari data nyata (tanpa dummy).
- Tabel: pencarian + filter relevan saja, pagination, kolom status sebagai badge Filament v5.
- Form: grouping per langkah logis (Section/Tabs Schemas), field opsional ditandai jelas, helper text untuk singkatan.
- Warna primer panel: Emerald (Fase 2). Hindari gradient dekoratif & card berlebihan.

## PWA lapangan (mobile-first)

- Target sentuh ≥44×44px, navigasi bawah ≤5 item, formulir sesingkat mungkin, foto & lokasi satu ketukan.
- Indikator offline & status sinkron permanen terlihat; error bisa ditindaklanjuti (retry/foto ulang).
- Kontras teks ≥4.5:1; jangan mengandalkan warna saja untuk status (tambah ikon/teks).

## Website publik

- Profesional, humanis, informasional; tanpa data pribadi penerima manfaat;
  halaman Transparansi hanya agregat yang sudah disetujui.
- Data konten yang belum terverifikasi tidak ditampilkan sebagai fakta.
