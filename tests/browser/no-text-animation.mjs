import { chromium } from 'playwright';

const BASE = 'http://marta-care.test';
const browser = await chromium.launch();
const errors = [];

const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
const page = await ctx.newPage();
page.on('console', (msg) => { if (msg.type() === 'error') errors.push(msg.text()); });
page.on('pageerror', (err) => errors.push(err.message));

await page.goto(`${BASE}/`, { waitUntil: 'domcontentloaded' }).catch(() => {});

// 1) Judul contoh (dulu scramble) harus selalu persis teks aslinya.
const heading = page.locator('h2[data-scramble]', { hasText: 'Program yang lahir dari kebutuhan desa' }).first();
const samples = [];
samples.push(await heading.textContent().catch(() => 'MISSING'));
await heading.scrollIntoViewIfNeeded().catch(() => {});
for (const wait of [150, 500, 1200]) {
  await page.waitForTimeout(wait);
  samples.push(await heading.textContent().catch(() => 'MISSING'));
}
const expected = 'Program yang lahir dari kebutuhan desa, dijalankan bersama warga.';
console.log(`sampel teks heading: ${JSON.stringify(samples)}`);
console.log(`heading selalu statis & utuh: ${samples.every((s) => s.trim() === expected)}`);

// 2) Hero: judul/sub/CTA opacity 1 dan tanpa transform animasi masuk.
const hero = await page.evaluate(() => {
  const pick = (sel) => {
    const el = document.querySelector(sel);
    if (!el) return null;
    const cs = getComputedStyle(el);
    return { opacity: cs.opacity, transform: cs.transform };
  };
  return {
    eyebrow: pick('[data-hero-eyebrow]'),
    titleLine: pick('[data-hero-title] .hero-line'),
    sub: pick('[data-hero-sub]'),
    cta: pick('[data-hero-cta]'),
  };
});
console.log(`hero computed: ${JSON.stringify(hero)}`);
const heroStatic = Object.values(hero).every((v) => v && v.opacity === '1' && (v.transform === 'none' || v.transform === 'matrix(1, 0, 0, 1, 0, 0)'));
console.log(`hero teks statis (opacity 1, tanpa transform): ${heroStatic}`);

// 3) Angka statistik: nilai akhir langsung, bukan 0 / hitung naik.
const stats = await page.evaluate(() =>
  Array.from(document.querySelectorAll('[data-hero-stats] dd')).map((el) => el.textContent.trim()),
);
console.log(`statistik hero: ${JSON.stringify(stats)} (tidak boleh berisi "0" hasil count-up yang belum jalan)`);

// 4) Animasi CSS teks mati: marquee + badge berputar.
const cssAnims = await page.evaluate(() => {
  const running = (sel) => {
    const el = document.querySelector(sel);
    return el ? getComputedStyle(el).animationName : 'MISSING';
  };
  return {
    marquee: running('.marquee-track'),
    marqueeReverse: running('.marquee-reverse-track'),
    spinSlow: running('.spin-slow'),
  };
});
console.log(`animasi CSS teks: ${JSON.stringify(cssAnims)}`);
console.log(`semua animation-name none: ${Object.values(cssAnims).every((v) => v === 'none')}`);

// 5) Halaman lain: heading tidak berubah saat masuk viewport.
await page.goto(`${BASE}/profil`, { waitUntil: 'domcontentloaded' }).catch(() => {});
const profilHeading = page.locator('h1[data-scramble]');
await profilHeading.scrollIntoViewIfNeeded().catch(() => {});
await page.waitForTimeout(1200);
const profilText = (await profilHeading.textContent().catch(() => 'MISSING'))?.trim();
console.log(`profil H1 setelah scroll: "${profilText}" statis=${profilText === 'Profil Yayasan'}`);

const overflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1);
console.log(`overflowX=${overflow}`);
console.log(`CONSOLE_ERRORS=${errors.length}`);
errors.slice(0, 5).forEach((e) => console.log('ERR', e));

await ctx.close();
await browser.close();
console.log('DONE');
