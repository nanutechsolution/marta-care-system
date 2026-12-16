import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

gsap.registerPlugin(ScrollTrigger);

// --- Peta sebaran desa (Leaflet + OpenStreetMap) ---
(function initVillageMap() {
  const el = document.getElementById('villageMap');
  const dataEl = document.getElementById('villageMapData');
  if (!el || !dataEl) return;

  let villages = [];
  try {
    villages = JSON.parse(dataEl.textContent || '[]');
  } catch {
    return;
  }
  if (!villages.length) return;

  // dragging mati di awal agar gulir sentuh halaman tidak terjebak peta di mobile.
  const map = L.map(el, { scrollWheelZoom: false, dragging: false }).setView([villages[0].lat, villages[0].lng], 10);
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors',
  }).addTo(map);

  const points = villages.map((v) => [v.lat, v.lng]);
  const pin = L.divIcon({
    className: '',
    html: '<span class="map-pin"></span>',
    iconSize: [18, 18],
    iconAnchor: [9, 9],
  });

  villages.forEach((v) => {
    L.marker([v.lat, v.lng], { icon: pin })
      .addTo(map)
      .bindPopup(`<strong>${v.name}</strong><br>${v.district || ''}${v.regency ? ` · ${v.regency}` : ''}`);
  });

  map.fitBounds(points, { padding: [36, 36] });

  // Gulir/geser halaman tidak terjebak di peta: interaksi peta aktif setelah peta disentuh/diklik/difokuskan.
  const enableMapInteraction = () => {
    map.scrollWheelZoom.enable();
    map.dragging.enable();
  };
  map.on('click', enableMapInteraction);
  el.addEventListener('focusin', enableMapInteraction);
  map.on('mouseout', () => map.scrollWheelZoom.disable());
})();

// --- Kursor glow (pointer presisi saja; mati pada reduced-motion) ---
(function initCursorGlow() {
  const glow = document.getElementById('cursorGlow');
  if (!glow) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (!window.matchMedia('(pointer: fine)').matches) return;

  let tx = window.innerWidth / 2;
  let ty = window.innerHeight / 3;
  let x = tx;
  let y = ty;
  let visible = false;

  window.addEventListener('mousemove', (event) => {
    tx = event.clientX;
    ty = event.clientY;
    if (!visible) {
      visible = true;
      glow.style.opacity = '1';
    }
  }, { passive: true });

  (function loop() {
    x += (tx - x) * 0.12;
    y += (ty - y) * 0.12;
    glow.style.transform = `translate(${x - 260}px, ${y - 260}px)`;
    requestAnimationFrame(loop);
  })();
})();

// --- Tombol magnetik: bergeser lembut mendekati kursor ---
(function initMagnetic() {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (!window.matchMedia('(pointer: fine)').matches) return;

  document.querySelectorAll('[data-magnetic]').forEach((el) => {
    el.addEventListener('mousemove', (event) => {
      const rect = el.getBoundingClientRect();
      const dx = event.clientX - (rect.left + rect.width / 2);
      const dy = event.clientY - (rect.top + rect.height / 2);
      el.style.transform = `translate(${dx * 0.18}px, ${dy * 0.28}px)`;
    });
    el.addEventListener('mouseleave', () => {
      el.style.transform = '';
    });
  });
})();

// --- Progress gulir global (semua halaman publik) ---
(function initPageProgress() {
  const bar = document.getElementById('pageProgress');
  if (!bar) return;
  let ticking = false;
  const update = () => {
    ticking = false;
    const max = document.documentElement.scrollHeight - window.innerHeight;
    bar.style.width = `${max > 0 ? Math.min(100, (window.scrollY / max) * 100) : 0}%`;
  };
  window.addEventListener('scroll', () => {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(update);
    }
  }, { passive: true });
  update();
})();

// --- Tilt halus pada kartu [data-tilt] (pointer presisi & tanpa reduced-motion saja) ---
(function initTilt() {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (!window.matchMedia('(pointer: fine)').matches) return;

  document.querySelectorAll('[data-tilt]').forEach((card) => {
    card.addEventListener('mousemove', (event) => {
      const rect = card.getBoundingClientRect();
      const px = (event.clientX - rect.left) / rect.width - 0.5;
      const py = (event.clientY - rect.top) / rect.height - 0.5;
      card.style.transform = `perspective(900px) rotateX(${(-py * 5).toFixed(2)}deg) rotateY(${(px * 7).toFixed(2)}deg) translateY(-4px)`;
    });
    card.addEventListener('mouseleave', () => {
      card.style.transform = '';
    });
  });
})();

// --- Menu mobile (hamburger): buka/tutup, Esc, klik tautan, resize ---
(function initMobileMenu() {
  const btn = document.getElementById('mobileMenuBtn');
  const panel = document.getElementById('mobileMenu');
  if (!btn || !panel) return;

  const iconOpen = document.getElementById('iconMenuOpen');
  const iconClose = document.getElementById('iconMenuClose');

  function setOpen(open) {
    // Kunci gulir latar pada <html> (root scroller). Memasang overflow pada
    // <body> akan mengubahnya menjadi scroll container sendiri dan membuat
    // header sticky kehilangan jangkar viewport-nya (menu terbuka di luar layar).
    document.documentElement.style.overflow = open ? 'hidden' : '';
    panel.dataset.open = String(open);
    btn.setAttribute('aria-expanded', String(open));
    btn.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    iconOpen?.classList.toggle('hidden', open);
    iconClose?.classList.toggle('hidden', !open);
    if (!open) {
      // Tutup semua submenu mobile agar pembukaan berikutnya bersih.
      panel.querySelectorAll('[data-mobile-submenu][aria-expanded="true"]').forEach((subBtn) => {
        subBtn.setAttribute('aria-expanded', 'false');
        subBtn.querySelector('[data-mobile-chevron]')?.classList.remove('rotate-180');
        subBtn.closest('li')?.querySelector('.mobile-submenu')?.classList.add('hidden');
      });
    }
    if (open) {
      panel.querySelector('a')?.focus({ preventScroll: true });
    }
  }

  btn.addEventListener('click', () => setOpen(panel.dataset.open !== 'true'));

  panel.querySelector('[data-menu-close]')?.addEventListener('click', () => {
    setOpen(false);
    btn.focus();
  });

  panel.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setOpen(false));
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && panel.dataset.open === 'true') {
      setOpen(false);
      btn.focus();
    }
  });

  window.matchMedia('(min-width: 1280px)').addEventListener('change', (e) => {
    if (e.matches) setOpen(false);
  });
})();

// --- Peta kontak (iframe OSM): klik-untuk-aktifkan agar gulir sentuh tidak terjebak ---
(function initContactMap() {
  const button = document.querySelector('[data-map-activate]');
  if (!button) return;

  button.addEventListener('click', () => {
    const frame = button.parentElement?.querySelector('iframe');
    if (frame) {
      frame.style.pointerEvents = 'auto';
      frame.focus({ preventScroll: true });
    }
    button.remove();
  });
})();

// --- Dropdown navigasi desktop: tombol chevron, Esc, klik di luar ---
(function initNavDropdowns() {
  const dropdowns = Array.from(document.querySelectorAll('[data-dropdown]'));
  if (!dropdowns.length) return;

  const closeAll = (except = null) => {
    dropdowns.forEach((item) => {
      if (item !== except) {
        item.removeAttribute('data-open');
        item.querySelector('[data-dropdown-btn]')?.setAttribute('aria-expanded', 'false');
      }
    });
  };

  dropdowns.forEach((item) => {
    const btn = item.querySelector('[data-dropdown-btn]');
    if (!btn) return;

    btn.addEventListener('click', (event) => {
      event.preventDefault();
      const open = item.dataset.open === 'true';
      closeAll(item);
      if (open) {
        item.removeAttribute('data-open');
        btn.setAttribute('aria-expanded', 'false');
      } else {
        item.dataset.open = 'true';
        btn.setAttribute('aria-expanded', 'true');
      }
    });

    item.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        item.removeAttribute('data-open');
        btn.setAttribute('aria-expanded', 'false');
        btn.focus();
      }
    });
  });

  document.addEventListener('click', (event) => {
    if (!event.target.closest('[data-dropdown]')) {
      closeAll();
    }
  });
})();

// --- Submenu akordeon pada drawer mobile ---
(function initMobileSubmenus() {
  document.querySelectorAll('[data-mobile-submenu]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const submenu = btn.closest('li')?.querySelector('.mobile-submenu');
      if (!submenu) return;
      const open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!open));
      btn.querySelector('[data-mobile-chevron]')?.classList.toggle('rotate-180', !open);
      submenu.classList.toggle('hidden', open);
    });
  });
})();

// --- Panel pencarian header ---
(function initHeaderSearch() {
  const panel = document.getElementById('siteSearch');
  const toggle = document.querySelector('[data-search-toggle]');
  if (!panel || !toggle) return;

  const input = document.getElementById('siteSearchInput');

  function setOpen(open) {
    panel.dataset.open = String(open);
    panel.classList.toggle('hidden', !open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Tutup pencarian' : 'Buka pencarian');
    if (open) {
      input?.focus();
    }
  }

  toggle.addEventListener('click', () => setOpen(panel.dataset.open !== 'true'));

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && panel.dataset.open === 'true') {
      setOpen(false);
      toggle.focus();
    }
  });
})();

// --- Artikel: progress baca, bar mini mobile, salin tautan ---
(function initArticleTools() {
  const progress = document.getElementById('readingProgress');
  const articleBody = document.querySelector('[data-article-body]');
  const miniBar = document.getElementById('articleMiniBar');
  const titleEl = document.getElementById('articleTitle');

  if (progress && articleBody) {
    let ticking = false;
    const update = () => {
      ticking = false;
      const rect = articleBody.getBoundingClientRect();
      const total = articleBody.offsetHeight - window.innerHeight + 200;
      const read = Math.min(Math.max(-rect.top + 120, 0), Math.max(total, 1));
      progress.style.width = `${total > 0 ? (read / total) * 100 : 0}%`;
    };
    window.addEventListener('scroll', () => {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(update);
      }
    }, { passive: true });
    update();
  }

  if (miniBar && titleEl && 'IntersectionObserver' in window) {
    miniBar.inert = true;
    let pastTitle = false;
    let footerVisible = false;
    const applyMiniBarState = () => {
      const show = pastTitle && !footerVisible;
      miniBar.style.translate = show ? '0 0' : '0 100%';
      miniBar.inert = !show;
    };
    const observer = new IntersectionObserver((entries) => {
      const past = entries[0] && !entries[0].isIntersecting && entries[0].boundingClientRect.top < 0;
      pastTitle = Boolean(past);
      applyMiniBarState();
    }, { threshold: 0 });
    observer.observe(titleEl);

    // Sembunyikan mini-bar saat footer terlihat agar tidak menutupi
    // bar bawah footer (hak cipta) di dasar halaman.
    const footer = document.querySelector('footer');
    if (footer) {
      const footerObserver = new IntersectionObserver((entries) => {
        footerVisible = Boolean(entries[0]?.isIntersecting);
        applyMiniBarState();
      }, { threshold: 0, rootMargin: '0px 0px -72px 0px' });
      footerObserver.observe(footer);
    }
  }

  const feedback = (msg) => {
    document.querySelectorAll('[data-share-feedback]').forEach((el) => {
      el.textContent = msg;
    });
  };

  // Web Share native: tampilkan tombol hanya bila browser mendukungnya.
  if (navigator.share) {
    document.querySelectorAll('[data-native-share]').forEach((btn) => {
      btn.hidden = false;
      btn.addEventListener('click', async () => {
        try {
          await navigator.share({ title: btn.dataset.shareTitle, url: btn.dataset.shareUrl });
        } catch (e) {
          if (e.name !== 'AbortError') feedback('Gagal membuka dialog bagikan.');
        }
      });
    });
  }

  document.querySelectorAll('[data-copy-link]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const url = btn.dataset.shareUrl || window.location.href;
      try {
        await navigator.clipboard.writeText(url);
        feedback('Tautan berita tersalin.');
      } catch {
        feedback(url);
      }
    });
  });
})();

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Header: bayangan & latar saat halaman digulir.
const header = document.getElementById('siteHeader');
if (header) {
  const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
}

if (!prefersReducedMotion) {
  // Hero: rangkaian masuk bertahap yang halus (satu orkestrasi saat
  // halaman dimuat). clearProps memastikan teks berakhir bersih terlihat.
  const heroTl = gsap.timeline({ defaults: { ease: 'expo.out', clearProps: 'opacity,transform' } });
  heroTl
    .fromTo('[data-hero-eyebrow]', { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.65 }, 0.1)
    .fromTo('[data-hero-title] .hero-line', { opacity: 0, y: 28 }, { opacity: 1, y: 0, duration: 0.85, stagger: 0.12 }, 0.2)
    .fromTo('[data-hero-sub]', { opacity: 0, y: 16 }, { opacity: 1, y: 0, duration: 0.75 }, 0.5)
    .fromTo('[data-hero-cta]', { opacity: 0, y: 12 }, { opacity: 1, y: 0, duration: 0.65, stagger: 0.08 }, 0.62)
    .fromTo('[data-hero-stats]', { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.85 }, 0.78);

  // Parallax lembut pada gambar hero.
  gsap.to('[data-hero-image]', {
    yPercent: 12,
    ease: 'none',
    scrollTrigger: {
      trigger: '[data-hero]',
      start: 'top top',
      end: 'bottom top',
      scrub: true,
    },
  });

  // Reveal bertahap saat elemen masuk viewport: fade + geser halus ke atas.
  // Headings ikut pola ini (tanpa scramble) sehingga teks terasa hidup
  // tanpa pernah berubah menjadi glyph acak.
  gsap.utils.toArray('[data-reveal]').forEach((el) => {
    gsap.from(el, {
      opacity: 0,
      y: 24,
      duration: 0.8,
      ease: 'power3.out',
      delay: Number(el.dataset.delay || 0),
      clearProps: 'transform',
      scrollTrigger: {
        trigger: el,
        start: 'top 90%',
        toggleActions: 'play none none none',
      },
    });
  });

  // Bar statistik: lebar tumbuh saat masuk viewport.
  gsap.utils.toArray('[data-bar]').forEach((el) => {
    gsap.fromTo(el,
      { scaleX: 0 },
      {
        scaleX: 1,
        duration: 1.1,
        ease: 'power3.out',
        transformOrigin: 'left center',
        scrollTrigger: { trigger: el, start: 'top 92%', once: true },
      });
  });

  // Garis timeline sejarah: tumbuh mengikuti gulir.
  gsap.utils.toArray('[data-timeline-line]').forEach((el) => {
    gsap.fromTo(el,
      { scaleY: 0 },
      {
        scaleY: 1,
        ease: 'none',
        transformOrigin: 'top center',
        scrollTrigger: {
          trigger: el.parentElement,
          start: 'top 80%',
          end: 'bottom 40%',
          scrub: true,
        },
      });
  });

  // Clip-reveal gambar: terbuka dari bawah saat masuk viewport.
  gsap.utils.toArray('[data-clip]').forEach((el) => {
    gsap.fromTo(el,
      { clipPath: 'inset(0 0 100% 0)' },
      {
        clipPath: 'inset(0 0 0% 0)',
        duration: 1.1,
        ease: 'power3.out',
        scrollTrigger: { trigger: el, start: 'top 88%', once: true },
      });
  });

  // Counter angka dampak: menghitung halus menuju nilai akhir.
  // HTML sudah berisi nilai akhir, jadi tanpa JS / reduced-motion angka
  // tetap benar; di sini angka direset ke 0 hanya saat animasi berjalan.
  gsap.utils.toArray('[data-count]').forEach((el) => {
    const target = Number(el.dataset.count || 0);
    if (!Number.isFinite(target)) return;
    const obj = { value: 0 };
    el.textContent = (0).toLocaleString('id-ID');
    gsap.to(obj, {
      value: target,
      duration: 1.6,
      ease: 'power2.out',
      scrollTrigger: { trigger: el, start: 'top 92%', once: true },
      onUpdate() {
        el.textContent = Math.round(obj.value).toLocaleString('id-ID');
      },
      onComplete() {
        el.textContent = target.toLocaleString('id-ID');
      },
    });
  });
}

// --- Filter berita AJAX: kategori/pencarian/tahun/paginasi tanpa reload ---
(function initNewsFilter() {
  const form = document.getElementById('newsFilterForm');
  const results = document.getElementById('newsResults');
  if (!form || !results) return;

  const searchInput = document.getElementById('newsSearchInput');
  const yearSelect = document.getElementById('newsYearSelect');
  const kategoriHidden = document.getElementById('newsKategoriHidden');
  const chips = Array.from(document.querySelectorAll('[data-news-category]'));
  const ACTIVE = ['bg-forest-800', 'text-white', 'shadow-md'];
  const INACTIVE = ['bg-white', 'text-stone-700', 'ring-1', 'ring-stone-300'];

  let controller = null;

  const setActiveChip = (value) => {
    chips.forEach((chip) => {
      const active = chip.dataset.newsCategory === value;
      chip.setAttribute('aria-current', active ? 'true' : 'false');
      chip.classList.toggle('ring-emerald-600', !active);
      ACTIVE.forEach((c) => chip.classList.toggle(c, active));
      INACTIVE.forEach((c) => chip.classList.toggle(c, !active));
    });
  };

  const buildUrl = (pageUrl) => {
    if (pageUrl) return pageUrl;
    const params = new URLSearchParams();
    const kategori = kategoriHidden ? kategoriHidden.value : '';
    if (kategori) params.set('kategori', kategori);
    const q = searchInput ? searchInput.value.trim() : '';
    if (q) params.set('q', q);
    if (yearSelect && yearSelect.value) params.set('tahun', yearSelect.value);
    const query = params.toString();
    return query ? `/berita?${query}` : '/berita';
  };

  const load = async (pageUrl, scrollToResults = false) => {
    if (controller) controller.abort();
    controller = new AbortController();
    results.style.opacity = '0.35';

    try {
      const response = await fetch(buildUrl(pageUrl), {
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' },
        signal: controller.signal,
      });
      if (!response.ok) throw new Error(`HTTP ${response.status}`);
      results.innerHTML = await response.text();
      window.history.replaceState({}, '', buildUrl(pageUrl));
      if (scrollToResults) {
        results.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    } catch (error) {
      if (error.name !== 'AbortError') {
        // Gagal memuat: kembalikan ke perilaku form biasa (reload penuh).
        window.location.href = buildUrl(pageUrl);
        return;
      }
    } finally {
      results.style.opacity = '1';
    }
  };

  chips.forEach((chip) => {
    chip.addEventListener('click', (event) => {
      event.preventDefault();
      if (kategoriHidden) kategoriHidden.value = chip.dataset.newsCategory || '';
      setActiveChip(chip.dataset.newsCategory || '');
      load(null);
    });
  });

  let debounce = null;
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      clearTimeout(debounce);
      debounce = setTimeout(() => load(null), 450);
    });
  }

  if (yearSelect) {
    yearSelect.addEventListener('change', () => load(null));
  }

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    load(null);
  });

  // Paginasi di dalam hasil (termasuk halaman berikutnya) tanpa reload.
  results.addEventListener('click', (event) => {
    const link = event.target.closest('a[href*="page="]');
    if (!link) return;
    event.preventDefault();
    load(link.href, true);
  });
})();
