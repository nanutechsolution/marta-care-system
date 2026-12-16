import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
const OUT = 'docs/screenshots';
mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch();
const errors = [];
const broken = [];

async function inspect(page, label) {
  const overflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1);
  const badImgs = await page.evaluate(() =>
    Array.from(document.images).filter((img) => img.complete && img.naturalWidth === 0).map((img) => img.getAttribute('src')),
  );
  badImgs.forEach((src) => broken.push(`${label}: ${src}`));
  console.log(`${label} overflowX=${overflow} brokenImgs=${badImgs.length}`);
}

async function shoot(page, label) {
  await inspect(page, label);
  await page.screenshot({ path: `${OUT}/${label}.png` }).catch(() => {});
}

// ---------- Desktop 1440: dropdown, keyboard, pencarian, sticky ----------
{
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await ctx.newPage();
  page.on('console', (msg) => { if (msg.type() === 'error') errors.push(`desktop: ${msg.text()}`); });
  page.on('pageerror', (err) => errors.push(`desktop: ${err.message}`));

  await page.goto(`${BASE}/`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(1000);
  await shoot(page, 'header-desktop-1440');

  // Hover menu Profil Yayasan membuka dropdown.
  await page.locator('nav[aria-label="Navigasi utama"] a[href$="/profil"]').first().hover();
  await page.waitForTimeout(500);
  const hoverSejarah = await page.locator('.dropdown-panel a[href$="#sejarah-singkat"]:visible').count();
  console.log(`hover dropdown Profil -> Sejarah terlihat: ${hoverSejarah > 0}`);
  await page.screenshot({ path: `${OUT}/header-dropdown-1440.png` });

  // Keyboard: fokus tombol chevron, Enter membuka, Escape menutup.
  const chevron = page.locator('[data-dropdown-btn][aria-label="Buka submenu Profil Yayasan"]');
  await chevron.focus();
  await page.keyboard.press('Enter');
  await page.waitForTimeout(400);
  const expanded = await chevron.getAttribute('aria-expanded');
  console.log(`keyboard Enter chevron -> aria-expanded=${expanded}`);
  await page.keyboard.press('Escape');
  await page.waitForTimeout(300);
  console.log(`Escape -> aria-expanded=${await chevron.getAttribute('aria-expanded')}`);

  // Klik submenu Sejarah menuju anchor profil.
  await chevron.click();
  await page.waitForTimeout(400);
  await page.locator('.dropdown-panel a[href$="#sejarah-singkat"]:visible').first().click();
  await page.waitForTimeout(1200);
  console.log(`klik Sejarah -> URL: ${page.url()}`);

  // Pencarian header.
  await page.goto(`${BASE}/`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(800);
  await page.click('[data-search-toggle]');
  await page.waitForTimeout(400);
  await page.fill('#siteSearchInput', 'Tenun');
  await page.click('#siteSearch button[type="submit"]');
  await page.waitForTimeout(1200);
  const cariText = await page.evaluate(() => document.body.innerText);
  console.log(`pencarian header -> /cari?q=Tenun hasil memuat Tenun: ${cariText.includes('Tenun')}, URL=${page.url()}`);
  await shoot(page, 'header-pencarian-1440');

  // Sticky: gulir jauh, main nav tetap di atas, topbar sudah lewat.
  await page.goto(`${BASE}/`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(800);
  await page.evaluate(() => window.scrollTo(0, 900));
  await page.waitForTimeout(600);
  const sticky = await page.evaluate(() => {
    const header = document.getElementById('siteHeader');
    const topbar = header.previousElementSibling;
    return {
      headerY: header.getBoundingClientRect().y,
      topbarBottom: topbar ? topbar.getBoundingClientRect().bottom : null,
      shadow: getComputedStyle(header).boxShadow !== 'none',
    };
  });
  console.log(`sticky -> headerY=${sticky.headerY} topbarBottom=${sticky.topbarBottom} shadow=${sticky.shadow}`);
  await shoot(page, 'header-sticky-1440');

  // Active menu di halaman berita.
  await page.goto(`${BASE}/berita`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(800);
  const activeHrefs = await page.evaluate(() =>
    Array.from(document.querySelectorAll('nav[aria-label="Navigasi utama"] a[aria-current="page"]')).map((a) => a.getAttribute('href')),
  );
  console.log(`active di /berita: ${JSON.stringify(activeHrefs)}`);

  await ctx.close();
}

// ---------- Ukuran lain: screenshot home ----------
for (const [name, viewport] of [
  ['1366', { width: 1366, height: 768 }],
  ['1024', { width: 1024, height: 768 }],
  ['768', { width: 768, height: 1024 }],
  ['390', { width: 390, height: 844 }],
  ['360', { width: 360, height: 800 }],
]) {
  const ctx = await browser.newContext({ viewport, isMobile: viewport.width < 600, hasTouch: viewport.width < 600 });
  const page = await ctx.newPage();
  page.on('console', (msg) => { if (msg.type() === 'error') errors.push(`@${name}: ${msg.text()}`); });
  page.on('pageerror', (err) => errors.push(`@${name}: ${err.message}`));
  await page.goto(`${BASE}/`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(900);
  await shoot(page, `header-${name}`);
  await ctx.close();
}

// ---------- Mobile 390: drawer + akordeon submenu ----------
{
  const ctx = await browser.newContext({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
  const page = await ctx.newPage();
  page.on('pageerror', (err) => errors.push(`mobile: ${err.message}`));
  await page.goto(`${BASE}/`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(800);

  await page.click('#mobileMenuBtn');
  await page.waitForTimeout(700);
  await page.screenshot({ path: `${OUT}/header-mobile-menu-390.png` });

  await page.click('[data-mobile-submenu][aria-label="Buka submenu Kegiatan di menu mobile"]');
  await page.waitForTimeout(400);
  const galeriVisible = await page.locator('.mobile-submenu a[href$="/galeri"]:visible').count();
  console.log(`mobile akordeon Kegiatan -> Galeri Foto terlihat: ${galeriVisible > 0}`);
  await page.screenshot({ path: `${OUT}/header-mobile-submenu-390.png` });

  await page.locator('.mobile-submenu a[href$="/galeri"]:visible').click();
  await page.waitForTimeout(1200);
  console.log(`mobile klik Galeri Foto -> URL: ${page.url()}`);
  const drawerOpen = await page.evaluate(() => document.getElementById('mobileMenu')?.dataset.open);
  console.log(`mobile drawer setelah navigasi data-open=${drawerOpen}`);

  // drawer berfungsi juga di 360
  await page.setViewportSize({ width: 360, height: 800 });
  await page.goto(`${BASE}/`, { waitUntil: 'networkidle' }).catch(() => {});
  await page.waitForTimeout(700);
  await page.click('#mobileMenuBtn');
  await page.waitForTimeout(600);
  await shoot(page, 'header-mobile-360-menu');
  await ctx.close();
}

await browser.close();
console.log(`CONSOLE_ERRORS=${errors.length}`);
errors.slice(0, 8).forEach((e) => console.log('ERR', e));
console.log(`BROKEN_IMAGES=${broken.length}`);
broken.slice(0, 8).forEach((e) => console.log('BROKEN', e));
console.log('DONE');
