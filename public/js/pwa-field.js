/* MARTA CARE Lapangan — draft offline (IndexedDB) + sync queue idempoten.
 * client_id dibuat sekali per draft dan tidak pernah berubah saat retry. */
(function () {
  'use strict';

  const DB_NAME = 'marta-pwa';
  const DB_VERSION = 1;
  let dbPromise = null;

  function openDb() {
    if (!dbPromise) {
      dbPromise = new Promise((resolve, reject) => {
        const req = indexedDB.open(DB_NAME, DB_VERSION);
        req.onupgradeneeded = () => {
          const db = req.result;
          if (!db.objectStoreNames.contains('drafts')) db.createObjectStore('drafts', { keyPath: 'clientId' });
          if (!db.objectStoreNames.contains('photos')) db.createObjectStore('photos', { keyPath: 'clientId' });
          if (!db.objectStoreNames.contains('meta')) db.createObjectStore('meta', { keyPath: 'key' });
        };
        req.onsuccess = () => resolve(req.result);
        req.onerror = () => reject(req.error);
      });
    }
    return dbPromise;
  }

  async function storePut(store, value) {
    const db = await openDb();
    return new Promise((resolve, reject) => {
      const tx = db.transaction(store, 'readwrite');
      tx.objectStore(store).put(value);
      tx.oncomplete = () => resolve();
      tx.onerror = () => reject(tx.error);
    });
  }

  async function storeAll(store) {
    const db = await openDb();
    return new Promise((resolve, reject) => {
      const req = db.transaction(store, 'readonly').objectStore(store).getAll();
      req.onsuccess = () => resolve(req.result || []);
      req.onerror = () => reject(req.error);
    });
  }

  async function storeDelete(store, key) {
    const db = await openDb();
    return new Promise((resolve, reject) => {
      const tx = db.transaction(store, 'readwrite');
      tx.objectStore(store).delete(key);
      tx.oncomplete = () => resolve();
      tx.onerror = () => reject(tx.error);
    });
  }

  const $ = (id) => document.getElementById(id);
  const token = () => localStorage.getItem('marta-token');

  function setConn() {
    const el = $('connStatus');
    if (!el) return;
    el.textContent = navigator.onLine ? '● Online' : '● Offline';
    el.className = navigator.onLine ? 'pill pill-ok' : 'pill pill-warn';
  }

  async function renderQueue() {
    const list = $('draftList');
    const badge = $('syncBadge');
    if (!list) return;
    const drafts = await storeAll('drafts');
    const pending = drafts.filter((d) => d.status !== 'synced');
    if (badge) badge.textContent = pending.length ? `${pending.length} antrean` : 'Semua tersinkron';
    if (!pending.length) {
      list.innerHTML = '<p class="muted">Belum ada draft. Isi formulir di atas — data tersimpan di HP dan tersinkron otomatis.</p>';
      return;
    }
    list.innerHTML = pending.map((d) => {
      const label = d.payload.full_name || d.entity_type;
      const msg = d.message ? `<div class="msg">${escapeHtml(d.message)}</div>` : '';
      return `<div class="draft"><div><strong>${escapeHtml(label)}</strong><span class="pill pill-${d.status === 'conflict' ? 'warn' : 'info'}">${escapeHtml(d.statusLabel || d.status)}</span></div>${msg}</div>`;
    }).join('');
  }

  function escapeHtml(s) {
    return String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  }

  async function saveDraftFromForm() {
    const payload = {
      full_name: $('f_nama').value.trim(),
      nik: $('f_nik').value.trim() || undefined,
      village_id: $('f_desa').value || undefined,
      gender: $('f_gender').value || undefined,
      household_size: $('f_keluarga').value || undefined,
      address_detail: $('f_alamat').value.trim() || undefined,
    };
    if (!payload.full_name) {
      $('formMsg').textContent = 'Nama penerima wajib diisi.';
      return;
    }
    const draft = {
      clientId: crypto.randomUUID(),
      entity_type: 'beneficiary',
      payload,
      status: 'pending',
      statusLabel: 'Menunggu sinkron',
      createdAt: new Date().toISOString(),
    };
    await storePut('drafts', draft);

    const foto = $('f_foto')?.files?.[0];
    if (foto) {
      await storePut('photos', {
        clientId: crypto.randomUUID(),
        blob: foto,
        entity_type: 'beneficiary',
        entity_client_id: draft.clientId,
        caption: `Foto ${payload.full_name}`,
      });
    }

    $('formMsg').textContent = 'Draft tersimpan di perangkat. Akan tersinkron saat online.';
    $('beneficiaryForm').reset();
    await renderQueue();
    syncNow();
  }

  async function syncNow() {
    if (!navigator.onLine || !token()) { await renderQueue(); return; }
    const drafts = (await storeAll('drafts')).filter((d) => d.status === 'pending' || d.status === 'failed');
    if (!drafts.length) { await uploadQueuedPhotos(); await renderQueue(); return; }

    try {
      const res = await fetch('/api/pwa/sync', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${token()}`,
          'Idempotency-Key': drafts.map((d) => d.clientId).join(','),
        },
        body: JSON.stringify({ records: drafts.map((d) => ({ client_id: d.clientId, entity_type: d.entity_type, payload: d.payload })) }),
      });
      const body = await res.json();
      if (!res.ok) throw new Error(body.message || 'Sinkronisasi gagal.');
      for (const result of body.results || []) {
        const draft = drafts.find((d) => d.clientId === result.client_id);
        if (!draft) continue;
        if (result.status === 'synced') {
          await storeDelete('drafts', draft.clientId);
        } else {
          draft.status = result.status;
          draft.statusLabel = result.status === 'conflict' ? 'Perlu pemeriksaan koordinator' : 'Gagal — coba lagi';
          draft.message = result.message;
          await storePut('drafts', draft);
        }
      }
      $('formMsg').textContent = 'Sinkronisasi selesai.';
      await uploadQueuedPhotos();
    } catch (e) {
      $('formMsg').textContent = `Belum tersinkron: ${e.message} Data tetap aman di perangkat.`;
    }
    await renderQueue();
  }

  async function uploadQueuedPhotos() {
    const photos = await storeAll('photos');
    for (const photo of photos) {
      try {
        const form = new FormData();
        form.append('client_id', photo.clientId);
        form.append('entity_type', photo.entity_type);
        if (photo.entity_client_id) form.append('entity_client_id', photo.entity_client_id);
        form.append('caption', photo.caption || 'Foto Lapangan');
        form.append('file', photo.blob, 'foto.jpg');
        const res = await fetch('/api/pwa/photos', {
          method: 'POST',
          headers: { 'Authorization': `Bearer ${token()}` },
          body: form,
        });
        if (res.ok) await storeDelete('photos', photo.clientId);
      } catch (e) { /* foto tetap di antrean untuk percobaan berikut */ }
    }
  }

  async function login() {
    const email = $('loginEmail').value.trim();
    const password = $('loginPassword').value;
    const res = await fetch('/api/pwa/login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password }),
    });
    const body = await res.json();
    if (!res.ok) { $('loginMsg').textContent = body.message || 'Gagal masuk.'; return; }
    localStorage.setItem('marta-token', body.token);
    $('loginMsg').textContent = `Masuk sebagai ${body.user.name}.`;
    await loadAssignments();
    syncNow();
  }

  async function loadAssignments() {
    if (!token()) return;
    try {
      const res = await fetch('/api/pwa/assignments', { headers: { 'Authorization': `Bearer ${token()}` } });
      const body = await res.json();
      const el = $('assignmentsList');
      if (!el) return;
      const items = body.assignments || [];
      el.innerHTML = items.length
        ? items.map((a) => `<div class="draft"><strong>${escapeHtml(a.name)}</strong><span>${escapeHtml(a.program || '')} · ${escapeHtml(a.village || '')}</span></div>`).join('')
        : '<p class="muted">Tidak ada penugasan aktif untuk akun ini.</p>';
    } catch (e) { /* tetap tampilkan pesan antrean */ }
  }

  document.addEventListener('DOMContentLoaded', async () => {
    setConn();
    window.addEventListener('online', () => { setConn(); syncNow(); });
    window.addEventListener('offline', setConn);

    $('saveDraftBtn')?.addEventListener('click', saveDraftFromForm);
    $('syncBtn')?.addEventListener('click', syncNow);
    $('loginBtn')?.addEventListener('click', login);
    if (token()) loadAssignments();

    await renderQueue();

    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('/sw.js').catch(() => {});
    }
  });
})();
