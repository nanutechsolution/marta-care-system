import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const OUT = 'C:/Users/Nanu/AppData/Local/Temp/opencode/uishots/forms';
mkdirSync(OUT, { recursive: true });
const EMAIL = process.env.ADMIN_EMAIL || 'admin@marta-care.test';
const PASSWORD = process.env.ADMIN_PASSWORD || '';

const browser = await chromium.launch();
const pages = [
  ['post', '/admin/posts/create'],
  ['program', '/admin/programs/create'],
  ['beneficiary', '/admin/beneficiaries/create'],
  ['journal', '/admin/journal-entries/create'],
  ['stock', '/admin/stock-movements/create'],
  ['distribution', '/admin/distributions/create'],
];

for (const [name, viewport, mobile] of [
  ['desktop', { width: 1280, height: 900 }, false],
  ['mobile', { width: 390, height: 844 }, true],
]) {
  const ctx = await browser.newContext({ viewport, isMobile: mobile, hasTouch: mobile });
  const page = await ctx.newPage();
  await page.goto(`${BASE}/admin/login`, { waitUntil: 'domcontentloaded' });
  await page.waitForTimeout(1200);
  await page.locator('#form\\.email').fill(EMAIL);
  await page.locator('#form\\.password').fill(PASSWORD);
  await page.getByRole('button', { name: /^Masuk$/ }).click();
  await page.waitForTimeout(3000);

  for (const [label, path] of pages) {
    await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle', timeout: 30000 }).catch(() => {});
    await page.waitForTimeout(1600);
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1);
    await page.screenshot({ path: `${OUT}/${label}-${name}-top.png` });
    await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight * 0.45));
    await page.waitForTimeout(700);
    await page.screenshot({ path: `${OUT}/${label}-${name}-mid.png` });
    console.log(`${label} @${name} overflowX=${overflow} url=${page.url()}`);
  }
  await ctx.close();
}
await browser.close();
console.log('DONE');
