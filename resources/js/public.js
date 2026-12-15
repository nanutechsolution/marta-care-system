import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Header: bayangan & latar saat halaman digulir.
const header = document.getElementById('siteHeader');
if (header) {
  const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
}

if (!prefersReducedMotion) {
  // Hero: rangkaian masuk bertahap (satu momen orkestrasi saat halaman dimuat).
  const heroTl = gsap.timeline({ defaults: { ease: 'expo.out' } });
  heroTl
    .from('[data-hero-eyebrow]', { opacity: 0, y: 18, duration: 0.7 }, 0.1)
    .from('[data-hero-title] .hero-line', { opacity: 0, y: 36, duration: 0.9, stagger: 0.12 }, 0.2)
    .from('[data-hero-sub]', { opacity: 0, y: 20, duration: 0.8 }, 0.55)
    .from('[data-hero-cta]', { opacity: 0, y: 16, duration: 0.7, stagger: 0.08 }, 0.7)
    .from('[data-hero-stats]', { opacity: 0, y: 28, duration: 0.9 }, 0.85);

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

  // Reveal bertahap saat elemen masuk viewport.
  gsap.utils.toArray('[data-reveal]').forEach((el) => {
    gsap.from(el, {
      opacity: 0,
      y: 28,
      duration: 0.75,
      ease: 'power3.out',
      delay: Number(el.dataset.delay || 0),
      scrollTrigger: {
        trigger: el,
        start: 'top 88%',
        toggleActions: 'play none none none',
      },
    });
  });

  // Counter angka dampak.
  gsap.utils.toArray('[data-count]').forEach((el) => {
    const target = Number(el.dataset.count || 0);
    const obj = { value: 0 };
    gsap.to(obj, {
      value: target,
      duration: 1.6,
      ease: 'power2.out',
      scrollTrigger: { trigger: el, start: 'top 90%', once: true },
      onUpdate() {
        el.textContent = Math.round(obj.value).toLocaleString('id-ID');
      },
    });
  });
}
