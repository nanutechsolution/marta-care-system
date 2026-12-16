import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const OUT = 'docs/screenshots';
mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch();
const sizes = [
  ['1440', { width: 1440, height: 900 }],
  ['1366', { width: 1366, height: 768 }],
  ['768', { width: 768, height: 1024 }],
  ['390', { width: 390, height: 844 }],
  ['360', { width: 360, height: 800 }],
];

const errors = [];
const broken = [];

async function inspect(page, label) {
  const overflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1);
  const badImgs = await page.evaluate(() =>
    Array.from(document.images)
      .filter((img) => img.complete && img.naturalWidth === 0)
      .map((img) => img.getAttribute('src')),
  );
  badImgs.forEach((src) => broken.push(`${label}: ${src}`));
  console.log(`${label} overflowX=${overflow} brokenImgs=${badImgs.length}`);
  return overflow;
}

async function shoot(page, label) {
  await inspect(page, label);
  await page.screenshot({ path: `${OUT}/${label}.png`, fullPage: false }).catch(() => {});
}

for (const [sName, viewport] of sizes) {
  const ctx = await browser.newContext({ viewport, isMobile: viewport.width < 600, hasTouch: viewport.width < 600 });
  const page = await ctx.newPage();
  page.on('console', (msg) => {
    if (msg.type() === 'error') errors.push(`@${sName} daftar: ${msg.text()}`);
  });
  page.on('pageerror', (err) => errors.push(`@${sName} daftar: ${err.message}`));

  await page.goto(`${BASE}/berita`, { waitUntil: 'networkidle', timeout: 30000 }).catch(() => {});
  await page.waitForTimeout(1200);
  await shoot(page, `berita-${sName}`);

  // Interaksi hanya di satu ukuran penuh (1440), sisanya cukup visual.
  if (sName === '1440') {
    // Filter kategori Program (AJAX tanpa reload).
    await page.click('[data-news-category="program"]');
    await page.waitForTimeout(1200);
    const afterFilter = await page.evaluate(() => document.getElementById('newsResults')?.textContent || '');
    console.log(`filter program mengandung "Beasiswa": ${afterFilter.includes('Beasiswa')}`);
    await shoot(page, 'berita-filter-program-1440');

    // Kembali ke Semua + pencarian debounce.
    await page.click('[data-news-category=""]');
    await page.waitForTimeout(1000);
    await page.fill('#newsSearchInput', 'Tenun');
    await page.waitForTimeout(1500);
    const afterSearch = await page.evaluate(() => document.getElementById('newsResults')?.textContent || '');
    console.log(`pencarian "Tenun" menemukan hasil: ${afterSearch.includes('Tenun')}`);
    await shoot(page, 'berita-pencarian-tenun-1440');

    // Reset pencarian, lalu paginasi ke halaman 2 via AJAX.
    await page.fill('#newsSearchInput', '');
    await page.waitForTimeout(1200);
    const page2 = page.locator('#newsResults a[href*="page=2"]:visible').first();
    if (await page2.count()) {
      await page2.scrollIntoViewIfNeeded().catch(() => {});
      await page2.click({ timeout: 8000 }).catch(async () => {
        console.log('klik biasa gagal, coba klik paksa via JS');
        await page.evaluate(() => document.querySelector('#newsResults a[href*="page=2"]:visible')?.click());
      });
      await page.waitForTimeout(1200);
      await shoot(page, 'berita-halaman2-1440');
    } else {
      console.log('tautan halaman 2 tidak ditemukan');
    }

    // Detail berita pertama dari daftar (reset ke Semua dulu).
    await page.goto(`${BASE}/berita`, { waitUntil: 'networkidle' }).catch(() => {});
    await page.waitForTimeout(900);
    const firstLink = page.locator('#newsResults article a[href*="/berita/"]').first();
    const href = await firstLink.getAttribute('href');
    await page.goto(href, { waitUntil: 'networkidle' }).catch(() => {});
    await page.waitForTimeout(900);
    await shoot(page, 'berita-detail-1440');
    // Gulir untuk memotret galeri + tombol kembali.
    await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight * 0.55));
    await page.waitForTimeout(700);
    await page.screenshot({ path: `${OUT}/berita-detail-galeri-1440.png` });
  }

  if (sName === '360') {
    // Detail juga di mobile kecil.
    await page.goto(`${BASE}/berita/kelas-ibu-hamil-desa-waiwela`, { waitUntil: 'networkidle' }).catch(() => {});
    await page.waitForTimeout(900);
    await shoot(page, 'berita-detail-360');
    const backVisible = await page.locator('text=Kembali ke daftar berita').count();
    console.log(`mobile detail: tombol kembali ada=${backVisible > 0}`);
  }

  await ctx.close();
}

await browser.close();
console.log(`CONSOLE_ERRORS=${errors.length}`);
errors.slice(0, 8).forEach((e) => console.log('ERR', e));
console.log(`BROKEN_IMAGES=${broken.length}`);
broken.slice(0, 8).forEach((e) => console.log('BROKEN', e));
console.log('DONE');
