import { chromium } from 'playwright';

const browser = await chromium.launch();
const page = await (await browser.newContext()).newPage();
page.on('pageerror', (e) => console.log('PAGEERROR', String(e).slice(0, 300)));
page.on('console', (m) => { if (m.type() === 'error') console.log('CONSOLE', m.text().slice(0, 300)); });
await page.goto('http://marta-care.test/', { waitUntil: 'networkidle' });
await page.waitForTimeout(3500);
console.log('visibility:', await page.evaluate(() => document.visibilityState));
await page.bringToFront();
await page.waitForTimeout(3000);
const info = await page.evaluate(() => {
  const cta = document.querySelector('[data-hero-cta]');
  const stats = document.querySelector('[data-hero-stats]');
  const cs = cta ? getComputedStyle(cta) : null;
  return {
    ctaExists: !!cta,
    ctaOpacity: cs?.opacity,
    ctaTransform: cs?.transform,
    ctaRect: cta ? cta.getBoundingClientRect().toJSON() : null,
    statsRect: stats ? stats.getBoundingClientRect().toJSON() : null,
    heroSectionBottom: document.querySelector('[data-hero]')?.getBoundingClientRect().bottom,
  };
});
console.log(JSON.stringify(info, null, 1));
console.log('TL:', await page.evaluate(() => {
  const tl = window.__heroTl;
  return tl ? { paused: tl.paused(), progress: tl.progress(), time: tl.time(), duration: tl.duration(), children: tl.getChildren().length } : 'NO TL';
}));
await browser.close();
