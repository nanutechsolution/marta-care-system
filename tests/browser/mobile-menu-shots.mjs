import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const OUT = 'C:/Users/Nanu/AppData/Local/Temp/opencode/uishots/menu';
mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch();
for (const [name, w, h] of [['360', 360, 800], ['390', 390, 844], ['768', 768, 1024]]) {
  const ctx = await browser.newContext({ viewport: { width: w, height: h }, isMobile: w < 600, hasTouch: w < 600 });
  const page = await ctx.newPage();
  await page.goto(`${BASE}/`, { waitUntil: 'networkidle', timeout: 30000 }).catch(() => {});
  await page.waitForTimeout(1800);
  await page.screenshot({ path: `${OUT}/home-${name}-closed.png` });
  // Buka menu mobile lewat tombol hamburger; verifikasi aria-expanded & panel terlihat.
  const menuBtn = page.locator('#mobileMenuBtn');
  const hasBtn = await menuBtn.count();
  console.log(`@${name} hamburger count=${hasBtn}`);
  if (hasBtn) {
    await menuBtn.click();
    await page.waitForTimeout(900);
    const state = await page.evaluate(() => ({
      expanded: document.getElementById('mobileMenuBtn')?.getAttribute('aria-expanded'),
      open: document.getElementById('mobileMenu')?.dataset.open,
    }));
    console.log(`@${name} menu state`, JSON.stringify(state));
    await page.screenshot({ path: `${OUT}/home-${name}-open.png` });
    await page.keyboard.press('Escape');
    await page.waitForTimeout(600);
    const closed = await page.evaluate(() => document.getElementById('mobileMenu')?.dataset.open);
    console.log(`@${name} after Esc open=${closed}`);
    await page.screenshot({ path: `${OUT}/home-${name}-closed-after-esc.png` });
  }
  console.log(`home @${name} done`);
  await ctx.close();
}
await browser.close();
console.log('DONE');
