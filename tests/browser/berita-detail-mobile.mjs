import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const OUT = 'docs/screenshots';
mkdirSync(OUT, { recursive: true });
const URL = `${BASE}/berita/kelas-ibu-hamil-desa-waiwela`;

const browser = await chromium.launch();
const errors = [];
const broken = [];

async function audit(page, label) {
  const report = await page.evaluate(() => {
    const vw = window.innerWidth;
    const wide = [];
    document.querySelectorAll('body *').forEach((el) => {
      const r = el.getBoundingClientRect();
      if (r.width === 0 || r.height === 0 || r.right <= vw + 1 || r.left >= vw) return;
      let anc = el.parentElement;
      let inScroller = false;
      while (anc) {
        const cs = getComputedStyle(anc);
        if (['auto', 'hidden', 'clip', 'scroll'].includes(cs.overflowX)) { inScroller = true; break; }
        anc = anc.parentElement;
      }
      if (!inScroller) wide.push(`${el.tagName.toLowerCase()} "${(el.textContent || '').trim().slice(0, 36)}" right=${Math.round(r.right)}`);
    });
    const smallTargets = [];
    document.querySelectorAll('a, button, input, select, textarea').forEach((el) => {
      const r = el.getBoundingClientRect();
      if (r.width === 0 || r.height === 0 || r.right < -100) return;
      const cs = getComputedStyle(el);
      if (cs.display === 'none' || cs.visibility === 'hidden') return;
      if (el.textContent.includes('Lewati ke konten utama')) return;
      if (el.closest('.leaflet-control-attribution')) return;
      if (el.tagName === 'A' && el.closest('figcaption')) return;
      if (r.height < 44) smallTargets.push(`${el.tagName.toLowerCase()} "${(el.textContent || el.getAttribute('aria-label') || '').trim().slice(0, 30)}" ${Math.round(r.width)}x${Math.round(r.height)}`);
    });
    return {
      overflowX: document.documentElement.scrollWidth > vw + 1,
      wide: wide.slice(0, 6),
      wideCount: wide.length,
      smallTargets: smallTargets.slice(0, 10),
      smallCount: smallTargets.length,
    };
  });
  const badImgs = await page.evaluate(() =>
    Array.from(document.images).filter((img) => img.complete && img.naturalWidth === 0).map((img) => img.getAttribute('src')),
  );
  badImgs.forEach((src) => broken.push(`${label}: ${src}`));
  console.log(`${label} overflowX=${report.overflowX} wide=${report.wideCount} smallTargets=${report.smallCount} brokenImgs=${badImgs.length}`);
  report.wide.forEach((t) => console.log(`  lebar: ${t}`));
  report.smallTargets.forEach((t) => console.log(`  kecil: ${t}`));
  return report;
}

async function miniBarState(page) {
  return page.evaluate(() => {
    const bar = document.getElementById('articleMiniBar');
    if (!bar) return null;
    const r = bar.getBoundingClientRect();
    return { top: Math.round(r.top), bottom: Math.round(r.bottom), inert: bar.inert, translate: bar.style.translate || '' };
  });
}

for (const width of [390, 360]) {
  const ctx = await browser.newContext({ viewport: { width, height: width === 360 ? 800 : 844 }, isMobile: true, hasTouch: true });
  const page = await ctx.newPage();
  page.on('console', (msg) => { if (msg.type() === 'error') errors.push(`@${width}: ${msg.text()}`); });
  page.on('pageerror', (err) => errors.push(`@${width}: ${err.message}`));
  await page.goto(URL, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(1100);
  await audit(page, `detail@${width}`);

  // Segmen visual + keadaan mini-bar di tiap posisi gulir.
  const h = await page.evaluate(() => document.documentElement.scrollHeight);
  const stops = [['atas', 0], ['isi', Math.round(h * 0.42)], ['share', Math.round(h * 0.66)], ['dasar', h]];
  for (const [label, y] of stops) {
    await page.evaluate((yy) => window.scrollTo(0, yy), y);
    await page.waitForTimeout(800);
    console.log(`mini-bar ${label}@${width}: ${JSON.stringify(await miniBarState(page))}`);
    if (width === 390) {
      await page.screenshot({ path: `${OUT}/detail-${label}-390.png` }).catch(() => {});
    }
  }
  await ctx.close();
}

// Landscape + teks besar.
for (const [name, viewport, fontScale] of [
  ['landscape', { width: 844, height: 390 }, null],
  ['teksbesar', { width: 390, height: 844 }, '20px'],
]) {
  const ctx = await browser.newContext({ viewport, isMobile: true, hasTouch: true });
  const page = await ctx.newPage();
  page.on('pageerror', (err) => errors.push(`${name}: ${err.message}`));
  await page.goto(URL, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(900);
  if (fontScale) {
    await page.evaluate((fs) => { document.documentElement.style.fontSize = fs; }, fontScale);
    await page.waitForTimeout(500);
  }
  await audit(page, `detail-${name}`);
  await page.screenshot({ path: `${OUT}/detail-${name}-390.png` }).catch(() => {});
  await ctx.close();
}

await browser.close();
console.log(`CONSOLE_ERRORS=${errors.length}`);
errors.slice(0, 8).forEach((e) => console.log('ERR', e));
console.log(`BROKEN_IMAGES=${broken.length}`);
broken.slice(0, 8).forEach((e) => console.log('BROKEN', e));
console.log('DONE');
