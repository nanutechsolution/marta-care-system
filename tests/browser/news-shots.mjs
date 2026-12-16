import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const OUT = 'C:/Users/Nanu/AppData/Local/Temp/opencode/uishots/news';
mkdirSync(OUT, { recursive: true });
const SLUG = process.env.NEWS_SLUG || 'kelas-ibu-hamil-desa-waiwela';

const browser = await chromium.launch();
for (const [name, viewport, mobile] of [
  ['360', { width: 360, height: 800 }, true],
  ['390', { width: 390, height: 844 }, true],
  ['768', { width: 768, height: 1024 }, false],
  ['1280', { width: 1280, height: 800 }, false],
]) {
  const ctx = await browser.newContext({ viewport, isMobile: mobile, hasTouch: mobile });
  const page = await ctx.newPage();
  await page.goto(`${BASE}/berita/${SLUG}`, { waitUntil: 'networkidle', timeout: 30000 }).catch(() => {});
  await page.waitForTimeout(1000);
  const overflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1);
  await page.screenshot({ path: `${OUT}/detail-${name}-top.png` });
  // Gulir ke tengah artikel untuk melihat ritme baca + sticky behaviour.
  await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight * 0.35));
  await page.waitForTimeout(700);
  await page.screenshot({ path: `${OUT}/detail-${name}-mid.png` });
  console.log(`detail @${name} overflowX=${overflow}`);
  await ctx.close();
}
await browser.close();
console.log('DONE');
