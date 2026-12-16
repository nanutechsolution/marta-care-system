import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const OUT = 'C:/Users/Nanu/AppData/Local/Temp/opencode/uishots/home2';
mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch();
const sizes = [
  ['360', { width: 360, height: 800 }, true],
  ['768', { width: 768, height: 1024 }, false],
  ['1280', { width: 1280, height: 800 }, false],
  ['1920', { width: 1920, height: 1080 }, false],
];

for (const [name, viewport, mobile] of sizes) {
  const ctx = await browser.newContext({ viewport, isMobile: mobile, hasTouch: mobile });
  const page = await ctx.newPage();
  await page.goto(`${BASE}/`, { waitUntil: 'networkidle', timeout: 30000 }).catch(() => {});
  // Tunggu animasi hero GSAP selesai agar kondisi akhir yang dinilai.
  await page.waitForTimeout(3000);
  await page.screenshot({ path: `${OUT}/home-${name}-viewport.png` });
  // Gulir perlahan sampai bawah agar ScrollTrigger reveal terpemicu, lalu full-page.
  await page.evaluate(async () => {
    const step = window.innerHeight * 0.8;
    for (let y = 0; y < document.body.scrollHeight; y += step) {
      window.scrollTo(0, y);
      await new Promise((r) => setTimeout(r, 450));
    }
    window.scrollTo(0, 0);
  });
  await page.waitForTimeout(1200);
  await page.screenshot({ path: `${OUT}/home-${name}-full.png`, fullPage: true });
  const overflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1);
  console.log(`home @${name} overflowX=${overflow}`);
  await ctx.close();
}
await browser.close();
console.log('DONE');
