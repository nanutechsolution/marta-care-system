<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#059669">
  <meta name="description" content="Aplikasi lapangan MARTA CARE SYSTEM — Yayasan Marta Peduli Sumba.">
  <title>Lapangan — MARTA CARE SYSTEM</title>
  <link rel="manifest" href="/manifest.json">
  <link rel="icon" href="/icons/icon-192.png">
  <style>
    * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
    a, button, input, select, textarea, label { touch-action: manipulation; }
    :focus-visible { outline: 3px solid #059669; outline-offset: 2px; }
    body { font-family: system-ui, -apple-system, "Segoe UI", sans-serif; margin: 0; background: #f1f5f9; color: #0f172a; }
    header { position: sticky; top: 0; background: #065f46; color: #fff; padding: calc(.9rem + env(safe-area-inset-top)) 1rem .9rem; display: flex; align-items: center; justify-content: space-between; gap: .75rem; z-index: 10; }
    input[type="file"] { min-height: 52px; padding: .55rem .75rem; }
    header strong { font-size: 1.05rem; }
    main { max-width: 36rem; margin: 0 auto; padding: 1rem; display: grid; gap: 1rem; }
    section { background: #fff; border-radius: 1rem; padding: 1rem; box-shadow: 0 1px 3px rgb(15 23 42 / .08); }
    h2 { font-size: 1rem; margin: 0 0 .75rem; }
    label { display: block; font-size: .875rem; font-weight: 600; margin: .75rem 0 .3rem; }
    input, select, textarea { width: 100%; min-height: 48px; padding: .6rem .75rem; border: 1px solid #cbd5e1; border-radius: .65rem; font-size: 1rem; background: #fff; }
    button { min-height: 52px; width: 100%; padding: .7rem 1rem; border: 0; border-radius: .75rem; background: #059669; color: #fff; font-size: 1rem; font-weight: 700; cursor: pointer; margin-top: .9rem; }
    button.secondary { background: #334155; }
    .pill { display: inline-flex; align-items: center; padding: .2rem .55rem; border-radius: 999px; font-size: .72rem; font-weight: 700; white-space: nowrap; }
    .pill-ok { background: #dcfce7; color: #166534; }
    .pill-warn { background: #fef3c7; color: #92400e; }
    .pill-info { background: #dbeafe; color: #1e40af; }
    .muted { color: #64748b; font-size: .875rem; line-height: 1.5; }
    .msg { color: #b91c1c; font-size: .82rem; margin-top: .3rem; }
    .draft { display: flex; flex-direction: column; gap: .35rem; border: 1px solid #e2e8f0; border-radius: .75rem; padding: .7rem .8rem; margin-top: .5rem; }
    .draft span { font-size: .82rem; color: #475569; }
    .row { display: flex; gap: .75rem; align-items: center; flex-wrap: wrap; }
  </style>
</head>
<body>
<header>
  <strong>MARTA CARE — Lapangan</strong>
  <span class="row">
    <span id="connStatus" class="pill pill-ok" aria-live="polite">● Online</span>
    <span id="syncBadge" class="pill pill-info" aria-live="polite">Memuat…</span>
  </span>
</header>

<main>
  <section>
    <h2>Masuk Petugas</h2>
    <p class="muted">Gunakan akun panel Anda. Token tersimpan hanya di perangkat ini.</p>
    <label for="loginEmail">Email</label>
    <input id="loginEmail" name="email" type="email" autocomplete="username" spellcheck="false" placeholder="email@contoh.org…">
    <label for="loginPassword">Kata Sandi</label>
    <input id="loginPassword" name="password" type="password" autocomplete="current-password">
    <p id="loginMsg" class="msg" role="alert"></p>
    <button id="loginBtn" type="button" class="secondary">Masuk</button>
  </section>

  <section>
    <h2>Penugasan Saya</h2>
    <div id="assignmentsList"><p class="muted">Masuk untuk melihat penugasan Anda.</p></div>
  </section>

  <section>
    <h2>Form Penerima Manfaat</h2>
    <p class="muted">Bisa diisi tanpa sinyal. Data tersimpan di HP, lalu tersinkron otomatis.</p>
    <form id="beneficiaryForm" onsubmit="return false">
      <label for="f_nama">Nama Lengkap *</label>
      <input id="f_nama" name="full_name" required autocomplete="name" placeholder="Contoh: Maria Umbu…">
      <label for="f_nik">NIK (opsional, terenkripsi di server)</label>
      <input id="f_nik" name="nik" inputmode="numeric" autocomplete="off" spellcheck="false" placeholder="16 digit NIK…">
      <label for="f_desa">Desa/Kelurahan</label>
      <select id="f_desa" name="village_id">
        <option value="">— Pilih desa —</option>
        @foreach ($villages as $village)
          <option value="{{ $village->id }}">{{ $village->full_name }}</option>
        @endforeach
      </select>
      <label for="f_gender">Jenis Kelamin</label>
      <select id="f_gender" name="gender">
        <option value="">— Pilih —</option>
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select>
      <label for="f_keluarga">Jumlah Anggota Keluarga</label>
      <input id="f_keluarga" name="household_size" type="number" min="1" inputmode="numeric">
      <label for="f_alamat">Alamat Lengkap</label>
      <textarea id="f_alamat" name="address_detail" rows="2" placeholder="Dusun/jalan, RT/RW…"></textarea>
      <label for="f_foto">Foto Penerima / Kegiatan (opsional)</label>
      <input id="f_foto" name="photo" type="file" accept="image/*" capture="environment">
      <p class="muted">Foto tersimpan di HP saat offline dan terunggah saat tersinkron.</p>
      <p id="formMsg" class="msg" role="alert"></p>
      <button id="saveDraftBtn" type="button">Simpan Draft</button>
    </form>
  </section>

  <section>
    <h2>Antrean Sinkronisasi</h2>
    <div id="draftList"><p class="muted">Memuat…</p></div>
    <button id="syncBtn" type="button" class="secondary">Sinkronkan Sekarang</button>
  </section>

  <p class="muted" style="text-align:center">Yayasan Marta Peduli Sumba · Sumba Barat Daya</p>
</main>

<script src="/js/pwa-field.js" defer></script>
</body>
</html>
