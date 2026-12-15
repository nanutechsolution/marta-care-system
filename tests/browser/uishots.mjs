import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const OUT = 'C:/Users/Nanu/AppData/Local/Temp/opencode/uishots';
mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch();

async function shot(name, url, viewport) {
  const ctx = await browser.newContext({ viewport, isMobile: viewport.width < 600, hasTouch: viewport.width < 600 });
  const page = await ctx.newPage();
  await page.goto(url, { waitUntil: 'networkidle', timeout: 30000 }).catch(() => page.goto(url, { waitUntil: 'domcontentloaded' }));
  await page.waitForTimeout(600);
  await page.screenshot({ path: `${OUT}/${name}.png`, fullPage: true });
  console.log(`shot ${name}`);
  await ctx.close();
}

await shot('home-desktop', `${BASE}/`, { width: 1280, height: 800 });
await shot('home-mobile', `${BASE}/`, { width: 390, height: 844 });
await shot('transparansi-mobile', `${BASE}/transparansi`, { width: 390, height: 844 });
await shot('lapangan-mobile', `${BASE}/lapangan`, { width: 390, height: 844 });
await shot('login-desktop', `${BASE}/admin/login`, { width: 1280, height: 800 });
await shot('program-desktop', `${BASE}/program`, { width: 1280, height: 800 });

await browser.close();
console.log('DONE');
