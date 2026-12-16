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

for (const [name, viewport] of [
  ['1440', { width: 1440, height: 900 }],
  ['768', { width: 768, height: 1024 }],
  ['390', { width: 390, height: 844 }],
  ['360', { width: 360, height: 800 }],
]) {
  const ctx = await browser.newContext({ viewport, isMobile: viewport.width < 600, hasTouch: viewport.width < 600 });
  const page = await ctx.newPage();
  page.on('console', (msg) => { if (msg.type() === 'error') errors.push(`@${name}: ${msg.text()}`); });
  page.on('pageerror', (err) => errors.push(`@${name}: ${err.message}`));

  await page.goto(`${BASE}/kontak`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(1000);
  await inspect(page, `kontak-${name}`);
  await page.screenshot({ path: `${OUT}/kontak-${name}.png` });

  if (name === '1440') {
    // Gulir ke peta + kartu bawah untuk potret kedua.
    await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight * 0.45));
    await page.waitForTimeout(800);
    await page.screenshot({ path: `${OUT}/kontak-peta-1440.png` });

    const checks = await page.evaluate(() => {
      const links = Array.from(document.querySelectorAll('a[href^="mailto:"], a[href^="tel:"], a[href*="wa.me"], a[href*="google.com/maps"]'));
      return links.map((a) => a.getAttribute('href'));
    });
    console.log('tautan kontak:', JSON.stringify(checks));

    const bodyText = await page.evaluate(() => document.body.innerText);
    for (const needle of ['Jam Operasional', 'Informasi Donasi', 'Ikuti Kami', 'Alamat']) {
      console.log(`${needle}: ${bodyText.includes(needle)}`);
    }
  }

  await ctx.close();
}

await browser.close();
console.log(`CONSOLE_ERRORS=${errors.length}`);
errors.slice(0, 8).forEach((e) => console.log('ERR', e));
console.log(`BROKEN_IMAGES=${broken.length}`);
broken.slice(0, 8).forEach((e) => console.log('BROKEN', e));
console.log('DONE');
