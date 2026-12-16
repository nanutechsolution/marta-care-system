import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const password = process.env.ADMIN_PASSWORD;
if (!password) {
  console.error('ADMIN_PASSWORD belum di-set');
  process.exit(1);
}

mkdirSync('docs/screenshots', { recursive: true });
const browser = await chromium.launch();
const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
const page = await ctx.newPage();
const errors = [];
page.on('console', (msg) => { if (msg.type() === 'error') errors.push(msg.text()); });
page.on('pageerror', (err) => errors.push(err.message));

await page.goto(`${BASE}/admin/login`, { waitUntil: 'domcontentloaded' });
await page.locator('#form\\.email').fill('admin@marta-care.test');
await page.locator('#form\\.password').fill(password);
await page.click('button[type="submit"]');
await page.waitForTimeout(2500);

await page.goto(`${BASE}/admin/posts/create`, { waitUntil: 'networkidle' }).catch(() => {});
await page.waitForTimeout(2000);
await page.screenshot({ path: 'docs/screenshots/admin-post-form.png' });

const body = await page.evaluate(() => document.body.innerText);
for (const needle of ['Kategori Berita', 'Ringkasan Berita', 'Galeri Foto Kegiatan', 'SEO Title', 'SEO Description', 'Foto Sampul', 'Tanggal Publis']) {
  console.log(`${needle}: ${body.includes(needle)}`);
}
console.log(`CONSOLE_ERRORS=${errors.length}`);
errors.slice(0, 5).forEach((e) => console.log('ERR', e));
await browser.close();
console.log('DONE');
