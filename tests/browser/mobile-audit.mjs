import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const OUT = 'docs/screenshots';
mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch();
const errors = [];
const broken = [];

async function auditPage(name, path, width, fullPage) {
  const ctx = await browser.newContext({
    viewport: { width, height: width === 360 ? 800 : 844 },
    isMobile: true,
    hasTouch: true,
  });
  const page = await ctx.newPage();
  page.on('console', (msg) => { if (msg.type() === 'error') errors.push(`${name}@${width}: ${msg.text()}`); });
  page.on('pageerror', (err) => errors.push(`${name}@${width}: ${err.message}`));
  await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(1100);

  const report = await page.evaluate(() => {
    const overflowX = document.documentElement.scrollWidth > document.documentElement.clientWidth + 1;
    const smallTargets = [];
    document.querySelectorAll('a, button, input, select, textarea').forEach((el) => {
      const r = el.getBoundingClientRect();
      if (r.width === 0 || r.height === 0) return;
      const cs = getComputedStyle(el);
      if (cs.display === 'none' || cs.visibility === 'hidden') return;
      // Abaikan skip-link (1x1 sr-only, tampil saat fokus), atribusi Leaflet,
      // tautan inline di dalam kalimat figcaption (pengecualian WCAG), dan
      // input honeypot anti-spam yang sengaja diletakkan di luar layar.
      if (el.textContent.includes('Lewati ke konten utama')) return;
      if (el.closest('.leaflet-control-attribution')) return;
      if (r.right < -100 || r.left < -1000) return;
      if (el.tagName === 'A' && el.closest('figcaption')) return;
      if (r.height < 44) {
        smallTargets.push(`${el.tagName.toLowerCase()} "${(el.textContent || el.getAttribute('aria-label') || '').trim().slice(0, 32)}" ${Math.round(r.width)}x${Math.round(r.height)}`);
      }
    });
    const smallFontInputs = [];
    document.querySelectorAll('input, select, textarea').forEach((el) => {
      const r = el.getBoundingClientRect();
      if (r.width === 0 || r.right < -100) return;
      const fs = parseFloat(getComputedStyle(el).fontSize);
      if (fs < 16) smallFontInputs.push(`${el.tagName.toLowerCase()} font=${fs}px "${el.getAttribute('aria-label') || el.getAttribute('placeholder') || ''}"`);
    });
    return { overflowX, smallTargets: smallTargets.slice(0, 10), smallCount: smallTargets.length, smallFontInputs };
  });
  const badImgs = await page.evaluate(() =>
    Array.from(document.images).filter((img) => img.complete && img.naturalWidth === 0).map((img) => img.getAttribute('src')),
  );
  badImgs.forEach((src) => broken.push(`${name}@${width}: ${src}`));
  console.log(`${name}@${width} overflowX=${report.overflowX} brokenImgs=${badImgs.length} smallHeightTargets=${report.smallCount}`);
  report.smallTargets.forEach((t) => console.log(`  kecil: ${t}`));
  report.smallFontInputs.forEach((t) => console.log(`  font-input-kecil: ${t}`));

  await page.screenshot({ path: `${OUT}/mobile-${name}-${width}.png`, fullPage }).catch(() => {});
  await ctx.close();
  return report;
}

const pages = [
  ['home', '/'],
  ['profil', '/profil'],
  ['program', '/program'],
  ['kegiatan', '/kegiatan'],
  ['berita', '/berita'],
  ['berita-detail', '/berita/kelas-ibu-hamil-desa-waiwela'],
  ['transparansi', '/transparansi'],
  ['kontak', '/kontak'],
  ['galeri', '/galeri'],
  ['cari', '/cari?q=Tenun'],
];

for (const [name, path] of pages) {
  await auditPage(name, path, 390, true);
}
for (const [name, path] of pages.filter(([n]) => ['home', 'berita', 'kontak', 'transparansi'].includes(n))) {
  await auditPage(name, path, 360, false);
}

// Interaksi mobile: kunci gulir drawer + aktivasi peta kontak.
{
  const ctx = await browser.newContext({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
  const page = await ctx.newPage();
  page.on('pageerror', (err) => errors.push(`interaksi: ${err.message}`));

  await page.goto(`${BASE}/kontak`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(900);
  const beforeActivate = await page.evaluate(() => {
    const btn = document.querySelector('[data-map-activate]');
    const frame = document.querySelector('#peta iframe');
    return { buttonExists: !!btn, pointerEvents: frame ? getComputedStyle(frame).pointerEvents : 'missing' };
  });
  console.log(`peta kontak sebelum aktivasi: ${JSON.stringify(beforeActivate)}`);
  await page.locator('[data-map-activate]').scrollIntoViewIfNeeded().catch(() => {});
  await page.click('[data-map-activate]').catch(() => {});
  await page.waitForTimeout(400);
  const afterActivate = await page.evaluate(() => {
    const btn = document.querySelector('[data-map-activate]');
    const frame = document.querySelector('#peta iframe');
    return { buttonGone: !btn, pointerEvents: frame?.style.pointerEvents || getComputedStyle(frame).pointerEvents };
  });
  console.log(`peta kontak sesudah aktivasi: ${JSON.stringify(afterActivate)}`);
  await page.screenshot({ path: `${OUT}/mobile-kontak-peta-aktif-390.png` }).catch(() => {});

  await page.goto(`${BASE}/`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(800);
  await page.click('#mobileMenuBtn');
  await page.waitForTimeout(500);
  const lockOpen = await page.evaluate(() => document.documentElement.style.overflow);
  console.log(`drawer terbuka -> html overflow: "${lockOpen}"`);
  await page.screenshot({ path: `${OUT}/mobile-drawer-terbuka-390.png` }).catch(() => {});
  await page.click('#mobileMenuBtn');
  await page.waitForTimeout(400);
  const lockClosed = await page.evaluate(() => document.documentElement.style.overflow);
  console.log(`drawer tertutup -> html overflow: "${lockClosed}"`);

  await ctx.close();
}

// Landscape ponsel (844x390): hero &amp; header tidak boleh rusak.
for (const [name, path] of [['home', '/'], ['berita', '/berita'], ['kontak', '/kontak']]) {
  const ctx = await browser.newContext({ viewport: { width: 844, height: 390 }, isMobile: true, hasTouch: true });
  const page = await ctx.newPage();
  page.on('pageerror', (err) => errors.push(`landscape-${name}: ${err.message}`));
  await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(900);
  const overflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1);
  console.log(`landscape ${name} overflowX=${overflow}`);
  await page.screenshot({ path: `${OUT}/mobile-${name}-landscape.png` }).catch(() => {});
  await ctx.close();
}

// Teks diperbesar 125% (font root 20px): layout tidak boleh overflow.
for (const [name, path] of [['home', '/'], ['berita', '/berita']]) {
  const ctx = await browser.newContext({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
  const page = await ctx.newPage();
  await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(800);
  await page.evaluate(() => { document.documentElement.style.fontSize = '20px'; });
  await page.waitForTimeout(500);
  const overflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1);
  console.log(`teks-besar ${name} overflowX=${overflow}`);
  await page.screenshot({ path: `${OUT}/mobile-${name}-teksbesar-390.png` }).catch(() => {});
  await ctx.close();
}

await browser.close();
console.log(`CONSOLE_ERRORS=${errors.length}`);
errors.slice(0, 8).forEach((e) => console.log('ERR', e));
console.log(`BROKEN_IMAGES=${broken.length}`);
broken.slice(0, 8).forEach((e) => console.log('BROKEN', e));
console.log('DONE');
