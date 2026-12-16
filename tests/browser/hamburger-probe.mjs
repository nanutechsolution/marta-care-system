import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

mkdirSync('docs/screenshots', { recursive: true });
const browser = await chromium.launch();
const ctx = await browser.newContext({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
const page = await ctx.newPage();
page.on('pageerror', (e) => console.log('PAGEERROR', e.message));

await page.goto('http://marta-care.test/', { waitUntil: 'networkidle' }).catch(() => {});
await page.waitForTimeout(900);
await page.evaluate(() => window.scrollTo(0, 1400));
await page.waitForTimeout(500);
console.log('scrollY sebelum buka:', await page.evaluate(() => window.scrollY));

await page.tap('#mobileMenuBtn');
await page.waitForTimeout(900);

const state1 = await page.evaluate(() => {
  const panel = document.getElementById('mobileMenu');
  const header = document.getElementById('siteHeader');
  const firstLink = panel.querySelector('nav ul li a');
  const cta = panel.querySelector('a[href$="/kontak"].bg-amber-400') || Array.from(panel.querySelectorAll('a')).find((a) => a.textContent.includes('Dukung Kami'));
  const rect = (el) => el ? { top: Math.round(el.getBoundingClientRect().top), bottom: Math.round(el.getBoundingClientRect().bottom), left: Math.round(el.getBoundingClientRect().left) } : null;
  return {
    scrollY: window.scrollY,
    open: panel.dataset.open,
    expanded: document.getElementById('mobileMenuBtn').getAttribute('aria-expanded'),
    bodyOverflow: document.documentElement.style.overflow,
    headerRect: rect(header),
    panelRect: rect(panel),
    firstLinkRect: rect(firstLink),
    ctaRect: rect(cta),
    viewportH: window.innerHeight,
  };
});
console.log('sesudah tap hamburger:', JSON.stringify(state1, null, 1));
await page.screenshot({ path: 'docs/screenshots/mobile-drawer-dari-scroll-390.png' }).catch(() => {});

// Geser (swipe) di dalam panel drawer: menu harus tetap terbuka.
const cdp = await ctx.newCDPSession(page);
async function swipe(x, y1, y2) {
  await cdp.send('Input.dispatchTouchEvent', { type: 'touchStart', touchPoints: [{ x, y: y1, id: 1 }] });
  for (let i = 1; i <= 8; i++) {
    await cdp.send('Input.dispatchTouchEvent', {
      type: 'touchMove',
      touchPoints: [{ x, y: y1 + ((y2 - y1) * i) / 8, id: 1 }],
    });
    await page.waitForTimeout(30);
  }
  await cdp.send('Input.dispatchTouchEvent', { type: 'touchEnd', touchPoints: [] });
}
const panelInfo = await page.evaluate(() => {
  const nav = document.querySelector('#mobileMenu nav');
  const r = nav.getBoundingClientRect();
  return { x: Math.round(r.left + r.width / 2), top: Math.round(r.top + 120), bottom: Math.round(r.top + 320), scrollH: nav.scrollHeight, clientH: nav.clientHeight };
});
console.log('panel nav info:', JSON.stringify(panelInfo));
await swipe(panelInfo.x, panelInfo.bottom, panelInfo.top);
await page.waitForTimeout(600);
const state2 = await page.evaluate(() => ({
  open: document.getElementById('mobileMenu').dataset.open,
  bodyOverflow: document.documentElement.style.overflow,
  navScrollTop: document.querySelector('#mobileMenu nav')?.scrollTop,
  scrollY: window.scrollY,
}));
console.log('sesudah swipe di drawer:', JSON.stringify(state2));
await page.screenshot({ path: 'docs/screenshots/mobile-drawer-digeser-390.png' }).catch(() => {});

await ctx.close();
await browser.close();
console.log('DONE');
