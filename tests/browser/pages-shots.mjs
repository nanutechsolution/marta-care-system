import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const OUT = 'docs/screenshots';
mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch();
const errors = [];
const broken = [];

async function inspect(page, label) {
  const overflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1);
  const badImgs = await page.evaluate(() =>
    Array.from(document.images).filter((img) => img.complete && img.naturalWidth === 0).map((img) => img.getAttribute('src')),
  );
  badImgs.forEach((src) => broken.push(`${label}: ${src}`));
  console.log(`${label} overflowX=${overflow} brokenImgs=${badImgs.length}`);
}

const pages = [
  ['program', '/program'],
  ['kegiatan', '/kegiatan'],
  ['transparansi', '/transparansi'],
  ['home', '/'],
];

for (const [name, path] of pages) {
  for (const [size, viewport] of [
    ['1440', { width: 1440, height: 900 }],
    ['390', { width: 390, height: 844 }],
  ]) {
    const ctx = await browser.newContext({ viewport, isMobile: viewport.width < 600, hasTouch: viewport.width < 600 });
    const page = await ctx.newPage();
    page.on('console', (msg) => { if (msg.type() === 'error') errors.push(`${name}@${size}: ${msg.text()}`); });
    page.on('pageerror', (err) => errors.push(`${name}@${size}: ${err.message}`));
    await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' }).catch(() => {});
    await page.waitForTimeout(1000);
    await inspect(page, `${name}-${size}`);
    await page.screenshot({ path: `${OUT}/${name}-${size}.png` });
    await ctx.close();
  }
}

// Interaksi: chip kategori program + anchor transparansi.
{
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await ctx.newPage();
  await page.goto(`${BASE}/program`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(900);
  const chip = page.locator('section a[href*="kategori=Pendidikan"]:visible').first();
  if (await chip.count()) {
    await chip.click();
    await page.waitForTimeout(1200);
    const txt = await page.evaluate(() => document.body.innerText);
    console.log(`chip Pendidikan -> URL=${page.url()} memuat Beasiswa: ${txt.includes('Beasiswa Anak')}`);
    await page.screenshot({ path: `${OUT}/program-filter-pendidikan-1440.png` });
  } else {
    console.log('chip Pendidikan tidak ditemukan');
  }

  await page.goto(`${BASE}/transparansi#laporan-keuangan`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(1000);
  const y = await page.evaluate(() => document.getElementById('laporan-keuangan')?.getBoundingClientRect().y);
  console.log(`anchor #laporan-keuangan rectY=${y}`);
  await page.screenshot({ path: `${OUT}/transparansi-anchor-1440.png` });
  await ctx.close();
}

await browser.close();
console.log(`CONSOLE_ERRORS=${errors.length}`);
errors.slice(0, 8).forEach((e) => console.log('ERR', e));
console.log(`BROKEN_IMAGES=${broken.length}`);
broken.slice(0, 8).forEach((e) => console.log('BROKEN', e));
console.log('DONE');
