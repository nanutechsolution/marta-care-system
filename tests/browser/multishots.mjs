import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const OUT = 'C:/Users/Nanu/AppData/Local/Temp/opencode/uishots/v2';
mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch();
const sizes = [
  ['360', { width: 360, height: 800 }],
  ['768', { width: 768, height: 1024 }],
  ['1280', { width: 1280, height: 800 }],
  ['1920', { width: 1920, height: 1080 }],
];
const pages = [
  ['home', '/'],
  ['program', '/program'],
  ['berita', '/berita'],
  ['transparansi', '/transparansi'],
  ['profil', '/profil'],
  ['kontak', '/kontak'],
];

for (const [pName, path] of pages) {
  for (const [sName, viewport] of sizes) {
    const ctx = await browser.newContext({ viewport, isMobile: viewport.width < 600, hasTouch: viewport.width < 600 });
    const page = await ctx.newPage();
    await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle', timeout: 30000 }).catch(() => {});
    await page.waitForTimeout(900);
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1);
    await page.screenshot({ path: `${OUT}/${pName}-${sName}.png`, fullPage: false });
    console.log(`${pName} @${sName} overflowX=${overflow}`);
    await ctx.close();
  }
}
await browser.close();
console.log('DONE');
