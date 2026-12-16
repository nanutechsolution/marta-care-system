import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const OUT = 'docs/screenshots';
mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch();
const errors = [];
const broken = [];

async function segShots(page, name) {
  const h = await page.evaluate(() => document.documentElement.scrollHeight);
  const stops = [
    ['atas', 0],
    ['tengah', Math.round(h * 0.38)],
    ['bawah', Math.round(h * 0.72)],
    ['dasar', h],
  ];
  for (const [label, y] of stops) {
    await page.evaluate((yy) => window.scrollTo(0, yy), y);
    await page.waitForTimeout(650);
    await page.screenshot({ path: `${OUT}/m3-${name}-${label}-390.png` }).catch(() => {});
  }
}

async function audit(page, name) {
  const report = await page.evaluate(() => {
    const vw = window.innerWidth;
    const wide = [];
    document.querySelectorAll('body *').forEach((el) => {
      const r = el.getBoundingClientRect();
      if (r.width === 0 || r.height === 0) return;
      if (r.right > vw + 1 && r.left < vw) {
        let anc = el.parentElement;
        let inScroller = false;
        while (anc) {
          const cs = getComputedStyle(anc);
          if (cs.overflowX === 'auto' || cs.overflowX === 'hidden' || cs.overflowX === 'clip' || cs.overflowX === 'scroll') {
            inScroller = true;
            break;
          }
          anc = anc.parentElement;
        }
        if (!inScroller) {
          wide.push(`${el.tagName.toLowerCase()} "${(el.textContent || '').trim().slice(0, 40)}" right=${Math.round(r.right)} w=${Math.round(r.width)}`);
        }
      }
    });
    const smallTargets = [];
    document.querySelectorAll('a, button, input, select, textarea').forEach((el) => {
      const r = el.getBoundingClientRect();
      if (r.width === 0 || r.height === 0) return;
      if (r.right < -100 || r.left < -1000) return;
      const cs = getComputedStyle(el);
      if (cs.display === 'none' || cs.visibility === 'hidden') return;
      if (el.textContent.includes('Lewati ke konten utama')) return;
      if (el.closest('.leaflet-control-attribution')) return;
      if (el.tagName === 'A' && el.closest('figcaption')) return;
      if (r.height < 44) {
        smallTargets.push(`${el.tagName.toLowerCase()} "${(el.textContent || el.getAttribute('aria-label') || '').trim().slice(0, 30)}" ${Math.round(r.width)}x${Math.round(r.height)}`);
      }
    });
    const smallFontInputs = [];
    document.querySelectorAll('input, select, textarea').forEach((el) => {
      const r = el.getBoundingClientRect();
      if (r.width === 0 || r.right < -100) return;
      const fs = parseFloat(getComputedStyle(el).fontSize);
      if (fs < 16) smallFontInputs.push(`${el.tagName.toLowerCase()} font=${fs}px`);
    });
    return {
      overflowX: document.documentElement.scrollWidth > vw + 1,
      wide: wide.slice(0, 8),
      wideCount: wide.length,
      smallTargets: smallTargets.slice(0, 10),
      smallCount: smallTargets.length,
      smallFontInputs,
    };
  });
  const badImgs = await page.evaluate(() =>
    Array.from(document.images).filter((img) => img.complete && img.naturalWidth === 0).map((img) => img.getAttribute('src')),
  );
  badImgs.forEach((src) => broken.push(`${name}: ${src}`));
  console.log(`${name} overflowX=${report.overflowX} wide=${report.wideCount} smallTargets=${report.smallCount} smallFontInputs=${report.smallFontInputs.length} brokenImgs=${badImgs.length}`);
  report.wide.forEach((t) => console.log(`  lebar: ${t}`));
  report.smallTargets.forEach((t) => console.log(`  kecil: ${t}`));
  report.smallFontInputs.forEach((t) => console.log(`  font: ${t}`));
  return report;
}

for (const width of [390, 360]) {
  for (const [name, path] of [
    ['berita', '/berita/kelas-ibu-hamil-desa-waiwela'],
    ['transparansi', '/transparansi'],
    ['kontak', '/kontak'],
  ]) {
    const ctx = await browser.newContext({ viewport: { width, height: width === 360 ? 800 : 844 }, isMobile: true, hasTouch: true });
    const page = await ctx.newPage();
    page.on('console', (msg) => { if (msg.type() === 'error') errors.push(`${name}@${width}: ${msg.text()}`); });
    page.on('pageerror', (err) => errors.push(`${name}@${width}: ${err.message}`));
    await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' }).catch(() => {});
    await page.waitForTimeout(1100);
    await audit(page, `${name}@${width}`);
    if (width === 390) await segShots(page, name);

    // Cek dasar halaman: mini-bar detail berita tidak menutupi bar bawah footer.
    if (name === 'berita') {
      const bottom = await page.evaluate(() => {
        const bar = document.getElementById('articleMiniBar');
        const footerBottom = document.querySelector('footer')?.lastElementChild?.getBoundingClientRect();
        const barRect = bar?.getBoundingClientRect();
        return {
          barTransform: bar ? getComputedStyle(bar).transform : 'none',
          barInert: bar?.hasAttribute('inert'),
          barBottom: barRect ? Math.round(barRect.bottom) : null,
          barTop: barRect ? Math.round(barRect.top) : null,
          footerBottomBottom: footerBottom ? Math.round(footerBottom.bottom) : null,
          viewportH: window.innerHeight,
        };
      });
      console.log(`berita dasar halaman (mini-bar): ${JSON.stringify(bottom)}`);
    }
    await ctx.close();
  }
}

// Interaksi: salin tautan berita (feedback) + anchor transparansi dari posisi scroll.
{
  const ctx = await browser.newContext({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
  const page = await ctx.newPage();
  await page.goto(`${BASE}/berita/kelas-ibu-hamil-desa-waiwela`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(900);
  const copyBtn = page.locator('[data-copy-link]').first();
  await copyBtn.scrollIntoViewIfNeeded().catch(() => {});
  await copyBtn.tap().catch(() => {});
  await page.waitForTimeout(600);
  const feedback = await page.evaluate(() => document.querySelector('[data-share-feedback]')?.textContent || '');
  console.log(`feedback salin tautan: "${feedback.trim()}"`);

  await page.goto(`${BASE}/transparansi`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(800);
  await page.evaluate(() => window.scrollTo(0, document.documentElement.scrollHeight));
  await page.waitForTimeout(400);
  await page.tap('#mobileMenuBtn');
  await page.waitForTimeout(600);
  const sub = page.locator('[data-mobile-submenu][aria-label="Buka submenu Transparansi di menu mobile"]');
  await sub.tap().catch(() => {});
  await page.waitForTimeout(400);
  await page.locator('.mobile-submenu a[href$="#laporan-keuangan"]:visible').tap().catch(() => {});
  await page.waitForTimeout(1400);
  const anchorInfo = await page.evaluate(() => {
    const el = document.getElementById('laporan-keuangan');
    const r = el?.getBoundingClientRect();
    return { url: location.href, elTop: r ? Math.round(r.top) : null, drawerOpen: document.getElementById('mobileMenu')?.dataset.open };
  });
  console.log(`anchor dari drawer: ${JSON.stringify(anchorInfo)}`);
  await page.screenshot({ path: `${OUT}/m3-transparansi-anchor-390.png` }).catch(() => {});
  await ctx.close();
}

await browser.close();
console.log(`CONSOLE_ERRORS=${errors.length}`);
errors.slice(0, 8).forEach((e) => console.log('ERR', e));
console.log(`BROKEN_IMAGES=${broken.length}`);
broken.slice(0, 8).forEach((e) => console.log('BROKEN', e));
console.log('DONE');
