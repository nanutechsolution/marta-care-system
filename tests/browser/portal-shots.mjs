import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const OUT = 'C:/Users/Nanu/AppData/Local/Temp/opencode/uishots/portal';
mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch();

async function loginAndShot(email, path, label, viewport) {
  const ctx = await browser.newContext({ viewport, isMobile: viewport.width < 600, hasTouch: viewport.width < 600 });
  const page = await ctx.newPage();
  await page.goto(`${BASE}/admin/login`, { waitUntil: 'domcontentloaded' });
  await page.waitForTimeout(1500);
  await page.locator('#form\\.email').fill(email);
  await page.locator('#form\\.password').fill('Demo#2026');
  await page.getByRole('button', { name: /^Masuk$/ }).click();
  await page.waitForTimeout(4000);
  await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle', timeout: 30000 }).catch(() => {});
  await page.waitForTimeout(1500);
  await page.screenshot({ path: `${OUT}/${label}.png` });
  console.log(`${label} url=${page.url()}`);
  await ctx.close();
}

await loginAndShot('mitra@demo.test', '/admin/mitra-portal', 'mitra-desktop-after', { width: 1280, height: 900 });
await loginAndShot('mitra@demo.test', '/admin/mitra-portal', 'mitra-mobile-after', { width: 390, height: 844 });
await loginAndShot('donor@demo.test', '/admin/donor-portal', 'donor-desktop-after', { width: 1280, height: 900 });
await loginAndShot('donor@demo.test', '/admin/donor-portal', 'donor-mobile-after', { width: 390, height: 844 });

await browser.close();
console.log('DONE');
