import { chromium } from 'playwright';
const browser = await chromium.launch();
for (const [name, opts] of [
  ['mobile', { viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true }],
  ['desktop', { viewport: { width: 1440, height: 900 } }],
]) {
  const ctx = await browser.newContext(opts);
  const page = await ctx.newPage();
  await page.goto('http://marta-care.test/', { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(800);
  for (const y of [0, 600, 1400, 3000]) {
    await page.evaluate((yy) => window.scrollTo(0, yy), y);
    await page.waitForTimeout(350);
    const info = await page.evaluate(() => {
      const h = document.getElementById('siteHeader');
      const r = h.getBoundingClientRect();
      return {
        scrollY: window.scrollY,
        headerTop: Math.round(r.top),
        headerH: Math.round(r.height),
        htmlOverflowX: getComputedStyle(document.documentElement).overflowX,
        bodyOverflowX: getComputedStyle(document.body).overflowX,
        headerPosition: getComputedStyle(h).position,
      };
    });
    console.log(`${name} scroll->${y}: ${JSON.stringify(info)}`);
  }
  await ctx.close();
}
await browser.close();
console.log('DONE');
