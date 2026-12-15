import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = process.env.PWA_BASE_URL || 'http://marta-care.test';
const EMAIL = process.env.ADMIN_EMAIL || 'admin@marta-care.test';
const PASSWORD = process.env.ADMIN_PASSWORD || '';
const OUT = 'C:/Users/Nanu/AppData/Local/Temp/opencode/uishots/crud';
mkdirSync(OUT, { recursive: true });

const results = [];
function log(name, ok, detail = '') {
  results.push({ name, ok, detail });
  console.log(`${ok ? 'PASS' : 'FAIL'} - ${name}${detail ? ' :: ' + String(detail).slice(0, 160) : ''}`);
}

const browser = await chromium.launch();
const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 } });
const page = await ctx.newPage();
let shotN = 0;
async function shot(label) {
  shotN += 1;
  await page.screenshot({ path: `${OUT}/${String(shotN).padStart(2, '0')}-${label}.png` }).catch(() => {});
}

async function visibleText(text, timeout = 12000) {
  try { await page.getByText(text, { exact: false }).first().waitFor({ timeout }); return true; }
  catch { return false; }
}

async function fillByLabel(label, value, nth = 0) {
  await page.getByLabel(label, { exact: false }).nth(nth).fill(String(value));
}

async function submitForm() {
  const exact = page.getByRole('button', { name: /^Buat$/ }).first();
  if (await exact.count()) { await exact.click(); return; }
  const simpan = page.getByRole('button', { name: /^Simpan$/ }).first();
  if (await simpan.count()) { await simpan.click(); return; }
  await page.getByRole('button', { name: /simpan/i }).first().click();
}

async function pickSelectInField(field, optionText, labelForFallback = null, nth = 0) {
  await field.scrollIntoViewIfNeeded().catch(() => {});
  const btn = field.locator('.fi-select-input-btn').first();
  try {
    await btn.waitFor({ state: 'visible', timeout: 10000 });
    await btn.click();
  } catch {
    await page.getByLabel(labelForFallback, { exact: false }).nth(nth).click();
  }
  await page.waitForTimeout(1000);
  const findOpt = () => page.locator('[role="option"], li, .fi-select-list-item').filter({ hasText: optionText }).first();
  let opt = findOpt();
  if (!(await opt.count())) {
    await page.keyboard.type(optionText);
    await page.waitForTimeout(800);
    opt = findOpt();
  }
  let ok = false;
  if (await opt.count()) {
    await opt.click().catch(() => {});
    await page.waitForTimeout(500);
    ok = true;
  }
  await page.keyboard.press('Escape').catch(() => {});
  await page.waitForTimeout(300);
  return ok;
}

async function pickSelect(label, optionText, nth = 0) {
  const field = page.locator('.fi-fo-field').filter({ has: page.locator('label', { hasText: label }) }).nth(nth);
  return pickSelectInField(field, optionText, label, nth);
}

async function pickDate(label, day, inputId = null) {
  await page.keyboard.press('Escape').catch(() => {});
  const input = inputId ? page.locator(`#${inputId.replace('.', '\\.')}`) : page.getByLabel(label, { exact: false }).first();
  await input.scrollIntoViewIfNeeded().catch(() => {});
  await input.click();
  await page.waitForTimeout(1800);
  let dayCell = inputId
    ? page.locator(`#${inputId.replaceAll('.', '\\.')}-panel`).getByText(String(day), { exact: true }).first()
    : page.getByText(String(day), { exact: true }).last();
  if (!(await dayCell.count())) {
    dayCell = page.getByText(String(day), { exact: true }).last();
  }
  await dayCell.waitFor({ state: 'visible', timeout: 15000 });
  await dayCell.click();
  await page.waitForTimeout(500);
  await page.keyboard.press('Escape').catch(() => {});
}

async function confirmModal() {
  // Konfirmasi HARUS dibatasi di dalam modal yang terbuka (bukan tombol halaman di belakangnya).
  const byText = page.locator('button:visible').filter({ hasText: /^Konfirmasi$|^Hapus$|^Ya$/ }).last();
  if (await byText.count()) {
    await byText.click({ force: true }).catch(() => {});
    await page.waitForTimeout(1200);
    return true;
  }
  const modal = page.locator('.fi-modal').first();
  const modalBtn = modal.locator('button').last();
  if (await modalBtn.count()) { await modalBtn.click({ force: true }).catch(() => {}); await page.waitForTimeout(1200); return true; }
  return false;
}

async function goto(path) {
  await page.goto(`${BASE}${path}`, { waitUntil: 'domcontentloaded' });
  await page.waitForTimeout(1600);
}

// ---------- 1. Login ----------
try {
  await page.goto(`${BASE}/admin/login`, { waitUntil: 'domcontentloaded' });
  await page.locator('#form\\.email').fill(EMAIL);
  await page.locator('#form\\.password').fill(PASSWORD);
  await page.getByRole('button', { name: /^Masuk$/ }).click();
  await page.waitForTimeout(2500);
  log('Login panel + dashboard tampil', await visibleText('Ringkasan Yayasan'), page.url());
  await shot('dashboard');
} catch (e) { log('Login panel', false, e); }

// ---------- 2. Kecamatan: tambah ----------
const RUN = String(Date.now()).slice(-6);
const KEC = `Kecamatan Uji ${RUN}`;
const KEC2 = `${KEC} Diedit`;
const KAT_PROG = `Kategori Uji ${RUN}`;
const PROG_NAME = `Program Uji ${RUN}`;
const PROG_CODE = `PRG-UJI-${RUN}`;
const GUDANG = `Gudang Uji ${RUN}`;
const KAT_SEMBAKO = `Sembako Uji ${RUN}`;
const BARANG = `Beras Uji ${RUN} 5kg`;
const BARANG_CODE = `BRG-UJI-${RUN}`;
const JURNAL_NO = `JU-UJI-${RUN}`;
try {
  await goto('/admin/districts/create');
  await pickSelect('Kabupaten', 'Sumba Barat Daya');
  await fillByLabel('Nama Kecamatan', KEC);
  await submitForm();
  await page.waitForTimeout(2000);
  log('Tambah Kecamatan (create UI)', await visibleText(KEC), page.url());
  await shot('district-created');
} catch (e) { log('Tambah Kecamatan', false, e); await shot('district-create-fail'); }

// ---------- 3. Kecamatan: ubah ----------
try {
  if (!page.url().includes('/edit')) {
    await goto('/admin/districts');
    const row = page.locator('tr').filter({ hasText: KEC }).first();
    const editBtn = row.getByRole('button', { name: /ubah/i }).first();
    if (await editBtn.count()) { await editBtn.click(); }
    else { await row.locator('a[href*="/edit"]').first().click(); }
    await page.waitForTimeout(1600);
  }
  await fillByLabel('Nama Kecamatan', KEC2);
  await submitForm();
  await page.waitForTimeout(2000);
  log('Ubah Kecamatan (edit UI)', await visibleText(KEC2), page.url());
  await shot('district-edited');
} catch (e) { log('Ubah Kecamatan', false, e); await shot('district-edit-fail'); }

// ---------- 4. Kecamatan: hapus ----------
try {
  await goto('/admin/districts');
  const row = page.locator('tr').filter({ hasText: KEC2 }).first();
  const editBtn2 = row.getByRole('button', { name: /ubah/i }).first();
  if (await editBtn2.count()) { await editBtn2.click(); }
  else { await row.locator('a[href*="/edit"]').first().click(); }
  await page.waitForTimeout(1500);
  let deleted = false;
  const hapusBtn = page.getByRole('button', { name: /^Hapus$/ }).first();
  if (await hapusBtn.count()) {
    await hapusBtn.click();
    await page.waitForTimeout(900);
    await confirmModal();
    deleted = !(await visibleText(KEC2, 6000));
  }
  if (!deleted) {
    await goto('/admin/districts');
    const r2 = page.locator('tr').filter({ hasText: KEC2 }).first();
    const cb = r2.locator('input[type="checkbox"]').first();
    if (await cb.count()) {
      await cb.check();
      await page.waitForTimeout(700);
      const bulk = page.getByRole('button', { name: /Hapus Terpilih/i }).first();
      if (await bulk.count()) await bulk.click();
      await page.waitForTimeout(900);
      await confirmModal();
      deleted = !(await visibleText(KEC2, 6000));
    }
  }
  log('Hapus Kecamatan (delete UI)', deleted, page.url());
  await shot('district-deleted');
} catch (e) { log('Hapus Kecamatan', false, e); }

// ---------- 5. Kategori + program + alur persetujuan ----------
try {
  await goto('/admin/program-categories/create');
  await fillByLabel('Nama Kategori', KAT_PROG);
  await submitForm();
  await page.waitForTimeout(1800);
  log('Tambah Kategori Program', await visibleText(KAT_PROG), page.url());
  await shot('program-category');
} catch (e) { log('Tambah Kategori Program', false, e); await shot('program-category-fail'); }

try {
  await goto('/admin/programs/create');
  await fillByLabel('Kode Program', PROG_CODE);
  await fillByLabel('Nama Program', PROG_NAME);
  await pickSelect('Kategori', KAT_PROG);
  await pickDate('Mulai', 16, 'form.period_start');
  await pickDate('Selesai', 31, 'form.period_end');
  await submitForm();
  await page.waitForTimeout(2200);
  log('Tambah Program', await visibleText(PROG_NAME), page.url());
  await shot('program-created');
} catch (e) { log('Tambah Program', false, e); await shot('program-create-fail'); }

for (const [action, expectText] of [['Ajukan', 'Menunggu Persetujuan'], ['Setujui', 'Disetujui'], ['Aktifkan', 'Aktif']]) {
  try {
    await goto('/admin/programs');
    const row = page.locator('tr').filter({ hasText: PROG_NAME }).first();
    const btn = row.getByRole('button', { name: new RegExp(action, 'i') }).first();
    if (!(await btn.count())) { log(`Aksi program: ${action}`, false, 'tombol tidak ditemukan pada baris'); continue; }
    await btn.click();
    await page.waitForTimeout(1000);
    await confirmModal();
    let ok = false;
    try {
      await page.locator('tr').filter({ hasText: PROG_NAME }).getByText(expectText, { exact: true }).first().waitFor({ timeout: 20000 });
      ok = true;
    } catch { ok = false; }
    log(`Aksi program: ${action}`, ok);
    await shot(`program-${action.toLowerCase()}`);
  } catch (e) { log(`Aksi program: ${action}`, false, e); }
}

// ---------- 6. Penerima manfaat + anti-dobel ----------
const NIK = ('320101' + RUN + '0099').slice(0, 16);
async function createBeneficiary() {
  await goto('/admin/beneficiaries/create');
  await fillByLabel('Nama Lengkap', 'Penerima Uji Browser');
  await fillByLabel('NIK', NIK);
  await pickSelect('Status Verifikasi', 'Belum Terverifikasi');
  await submitForm();
  await page.waitForTimeout(2200);
}
try {
  await createBeneficiary();
  log('Tambah Penerima Manfaat', await visibleText('Penerima Uji Browser'), page.url());
  await shot('beneficiary-created');
  await createBeneficiary();
  const dupText = await visibleText('sudah terdaftar', 5000);
  const dupUrl = page.url().includes('/beneficiaries/create');
  log('NIK dobel ditolak UI', dupText || dupUrl, page.url());
  await shot('beneficiary-duplicate');
} catch (e) { log('Penerima Manfaat', false, e); }

// ---------- 7. Gudang, kategori, barang ----------
try {
  await goto('/admin/warehouses/create');
  await fillByLabel('Nama Gudang', GUDANG);
  await submitForm();
  await page.waitForTimeout(1800);
  log('Tambah Gudang', await visibleText(GUDANG), page.url());
  await shot('warehouse');
} catch (e) { log('Tambah Gudang', false, e); await shot('warehouse-fail'); }

try {
  await goto('/admin/assistance-categories/create');
  await fillByLabel('Nama Kategori', KAT_SEMBAKO);
  await submitForm();
  await page.waitForTimeout(1500);

  await goto('/admin/assistance-items/create');
  await fillByLabel('Kode Barang', BARANG_CODE);
  await fillByLabel('Nama Barang', BARANG);
  await pickSelect('Kategori', KAT_SEMBAKO);
  await fillByLabel('Satuan', 'paket');
  await submitForm();
  await page.waitForTimeout(2000);
  log('Tambah Barang Bantuan', await visibleText(BARANG), page.url());
  await shot('item-created');
} catch (e) { log('Barang Bantuan', false, e); await shot('item-fail'); }

// ---------- 8. Mutasi stok masuk ----------
try {
  await goto('/admin/stock-movements/create');
  await pickSelect('Barang', BARANG);
  await pickSelect('Gudang', GUDANG);
  await pickSelect('Jenis Mutasi', 'Barang Masuk');
  await fillByLabel('Jumlah', '25');
  await pickDate('Tanggal Mutasi', 16, 'form.moved_at');
  await submitForm();
  await page.waitForTimeout(2200);
  log('Catat Mutasi Stok Masuk', page.url().includes('/stock-movements'), page.url());
  await shot('stock-movement');
} catch (e) { log('Mutasi Stok', false, e); await shot('stock-fail'); }

// ---------- 9. Jurnal + posting ----------
try {
  await goto('/admin/journal-entries/create');
  await fillByLabel('Nomor Jurnal', JURNAL_NO);
  await pickDate('Tanggal Jurnal', 16, 'form.entry_date');
  await pickSelect('Periode Akuntansi', 'Desember 2026');
  await pickSelect('Dana', 'Dana Umum');
  // Akun repeater via tombol ber-id akhiran ".account_id" (kunci item repeater adalah UUID)
  const akunBtns = page.locator('button[id$=".account_id"]');
  async function pickAccount(index, searchText) {
    await akunBtns.nth(index).scrollIntoViewIfNeeded();
    await akunBtns.nth(index).click();
    await page.waitForTimeout(1000);
    await page.keyboard.type(searchText);
    await page.waitForTimeout(900);
    await page.keyboard.press('ArrowDown');
    await page.waitForTimeout(300);
    await page.keyboard.press('Enter');
    await page.waitForTimeout(700);
    await page.keyboard.press('Tab');
    await page.waitForTimeout(500);
  }
  await pickAccount(0, 'Kas');
  await page.locator('input[id$=".debit"]').first().fill('1000000');
  await page.keyboard.press('Tab');
  await page.waitForTimeout(600);
  await pickAccount(1, 'Pendapatan Donasi Tanpa Pembatasan');
  await page.locator('input[id$=".credit"]').nth(1).fill('1000000');
  await page.keyboard.press('Tab');
  await page.waitForTimeout(800);
  await submitForm();
  await page.waitForTimeout(2500);
  const created = page.url().includes('/journal-entries/') && !page.url().includes('/journal-entries/create');
  log('Tambah Jurnal draft (UI repeater)', created, page.url());
  await shot('journal-created');

  await goto('/admin/journal-entries');
  const row = page.locator('tr').filter({ hasText: JURNAL_NO }).first();
  const postBtn = row.getByRole('button', { name: /Postingkan/i }).first();
  if (await postBtn.count()) {
    await postBtn.click();
    await page.waitForTimeout(900);
    await confirmModal();
    await page.waitForTimeout(1800);
    let posted = false;
    try {
      await page.locator('tr').filter({ hasText: JURNAL_NO }).getByText('Terposting', { exact: true }).first().waitFor({ timeout: 15000 });
      posted = true;
    } catch { posted = false; }
    log('Postingkan Jurnal (UI)', posted);
    await shot('journal-posted');
  } else {
    log('Postingkan Jurnal (UI)', false, 'tombol Postingkan tidak ditemukan');
  }
} catch (e) { log('Jurnal UI', false, e); await shot('journal-fail'); }

// ---------- 10. Halaman publik ----------
for (const path of ['/', '/transparansi', '/lapangan', '/berita', '/program', '/kontak']) {
  try {
    const resp = await ctx.request.get(`${BASE}${path}`);
    log(`Halaman ${path}`, resp.ok(), `status=${resp.status()}`);
  } catch (e) { log(`Halaman ${path}`, false, e); }
}

await browser.close();
const passed = results.filter((r) => r.ok).length;
console.log(`\nCRUD_E2E_SUMMARY passed=${passed}/${results.length}`);
for (const r of results.filter((r) => !r.ok)) console.log(`FAILED: ${r.name} :: ${r.detail}`);
