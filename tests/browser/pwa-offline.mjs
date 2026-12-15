import { chromium } from 'playwright';

const BASE = process.env.PWA_BASE_URL || 'http://marta-care.test';
const NAME = `Penerima Offline Uji ${Date.now()}`;

function assert(cond, msg) {
  if (!cond) throw new Error(`ASSERT: ${msg}`);
  console.log(`ok - ${msg}`);
}

const browser = await chromium.launch();
const context = await browser.newContext({ serviceWorkers: 'allow' });
const page = await context.newPage();

page.on('console', (m) => { if (m.type() === 'error') console.log('[browser]', m.text()); });

// 1) Online: muat halaman, service worker aktif.
await page.goto(`${BASE}/lapangan`, { waitUntil: 'networkidle' });
await page.waitForFunction(() => navigator.serviceWorker && navigator.serviceWorker.controller !== null, null, { timeout: 20000 });
assert(true, 'service worker mengendalikan halaman');

// 2) Login petugas lewat API (token tersimpan di localStorage seperti UI).
const login = await context.request.post(`${BASE}/api/pwa/login`, {
  data: { email: 'lapangan@test.local', password: 'Lapangan#2026' },
});
assert(login.ok(), 'login PWA berhasil');
const { token } = await login.json();
await page.evaluate((t) => localStorage.setItem('marta-token', t), token);

// 3) Offline: isi form & simpan draft.
await context.setOffline(true);
await page.fill('#f_nama', NAME);
await page.fill('#loginEmail', 'lapangan@test.local'); // no-op aksesibilitas, form draft terpisah di bawah
await page.click('#saveDraftBtn');
await page.waitForSelector('#draftList .draft', { timeout: 10000 });
const draftText = await page.textContent('#draftList');
assert(draftText.includes(NAME), 'draft offline tampil di antrean IndexedDB');

// 4) Reload saat offline: SW menyajikan dari cache, draft tetap ada.
await page.reload({ waitUntil: 'domcontentloaded' });
await page.waitForSelector('#draftList .draft', { timeout: 15000 });
const afterReload = await page.textContent('#draftList');
assert(afterReload.includes(NAME), 'draft tetap ada setelah reload offline (cache + IndexedDB)');

// 5) Online lagi: sinkronkan, antrean kosong.
await context.setOffline(false);
await page.click('#syncBtn');
await page.waitForFunction(
  (expected) => {
    const el = document.getElementById('draftList');
    return el && !el.textContent.includes(expected);
  },
  NAME,
  { timeout: 20000 },
);
assert(true, 'draft tersinkron dan antrean kosong setelah online');

await browser.close();
console.log(`PWA_OFFLINE_E2E_PASS name=${NAME}`);
