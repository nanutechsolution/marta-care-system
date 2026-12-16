import { chromium } from 'playwright';
import { mkdirSync } from 'fs';

const BASE = 'http://marta-care.test';
mkdirSync('docs/screenshots', { recursive: true });

const browser = await chromium.launch();
const errors = [];
const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
const page = await ctx.newPage();
page.on('console', (msg) => { if (msg.type() === 'error') errors.push(msg.text()); });
page.on('pageerror', (err) => errors.push(err.message));

await page.goto(`${BASE}/`, { waitUntil: 'domcontentloaded' }).catch(() => {});

// 1) Reveal aktif: elemen di bawah viewport mulai dari opacity 0, lalu
//    terlihat penuh setelah digulir masuk (fade+slide halus, bukan scramble).
const revealProbe = await page.evaluate(() => {
  const els = Array.from(document.querySelectorAll('[data-reveal]'));
  const rect = (el) => el.getBoundingClientRect();
  const below = els.find((el) => rect(el).top > window.innerHeight * 1.2);
  return below ? { opacity: getComputedStyle(below).opacity, tag: below.tagName } : null;
});
console.log(`reveal di bawah layar sebelum gulir: ${JSON.stringify(revealProbe)}`);
console.log(`reveal mulai tersembunyi (opacity 0): ${revealProbe?.opacity === '0'}`);

const heading = page.locator('h2[data-scramble]', { hasText: 'Program yang lahir dari kebutuhan desa' }).first();
await heading.scrollIntoViewIfNeeded().catch(() => {});
await page.waitForTimeout(1600);
const headingText = (await heading.textContent().catch(() => 'MISSING'))?.trim();
const headingOpacity = await heading.evaluate((el) => {
  // h2 sendiri tidak selalu ber-data-reveal; induk/wrapper yang menganimasikannya.
  const carrier = el.closest('[data-reveal]') ?? el;
  return getComputedStyle(carrier).opacity;
}).catch(() => 'ERR');
console.log(`heading setelah masuk viewport: "${headingText}" opacityPembungkus=${headingOpacity}`);
console.log(`heading utuh tanpa scramble: ${headingText === 'Program yang lahir dari kebutuhan desa, dijalankan bersama warga.'}`);

await page.screenshot({ path: 'docs/screenshots/home-animasi-program-1440.png' }).catch(() => {});

// 2) Hero selesai animasi masuk: opacity 1, transform bersih (clearProps).
await page.evaluate(() => window.scrollTo(0, 0));
await page.waitForTimeout(2200);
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
    stats: pick('[data-hero-stats]'),
  };
});
console.log(`hero setelah intro: ${JSON.stringify(hero)}`);
const heroDone = Object.values(hero).every((v) => v && v.opacity === '1');
console.log(`hero berakhir terlihat penuh: ${heroDone}`);

// 3) Counter: berakhir di nilai akhir setelah terpicu.
await page.evaluate(() => document.querySelector('[data-hero-stats]')?.scrollIntoView({ block: 'center' }));
await page.waitForTimeout(2400);
const stats = await page.evaluate(() =>
  Array.from(document.querySelectorAll('[data-hero-stats] dd')).map((el) => `${el.dataset.count}:${el.textContent.trim()}`),
);
console.log(`statistik hero (target:teks): ${JSON.stringify(stats)}`);
const countersDone = stats.length === 4 && stats.every((s) => {
  const [target, text] = s.split(':');
  return text === Number(target).toLocaleString('id-ID');
});
console.log(`counter berakhir di nilai akhir: ${countersDone}`);

// 4) Animasi CSS teks aktif kembali.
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
console.log(`semua berjalan (bukan none): ${Object.values(cssAnims).every((v) => v !== 'none' && v !== 'MISSING')}`);

// 5) Reduced motion: konteks emulasi -> animasi mati, teks tetap tampil & benar.
const ctxReduced = await browser.newContext({
  viewport: { width: 1440, height: 900 },
  reducedMotion: 'reduce',
});
const pageReduced = await ctxReduced.newPage();
await pageReduced.goto(`${BASE}/transparansi`, { waitUntil: 'domcontentloaded' }).catch(() => {});
await pageReduced.waitForTimeout(900);
const reducedStats = await pageReduced.evaluate(() =>
  Array.from(document.querySelectorAll('[data-count]')).map((el) => el.textContent.trim()),
);
const reducedMarquee = await pageReduced.evaluate(() => {
  const el = document.querySelector('.marquee-track');
  return el ? getComputedStyle(el).animationName : 'absent';
});
console.log(`reduced-motion statistik transparansi: ${JSON.stringify(reducedStats)} marquee=${reducedMarquee}`);
await ctxReduced.close();

const overflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1);
console.log(`overflowX=${overflow}`);
console.log(`CONSOLE_ERRORS=${errors.length}`);
errors.slice(0, 5).forEach((e) => console.log('ERR', e));

await ctx.close();
await browser.close();
console.log('DONE');
