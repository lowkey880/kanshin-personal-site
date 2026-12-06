import { RM } from './ui.js';

export function initReveal() {
  const targets = document.querySelectorAll('[data-reveal], .ornament, .bar, .chart');
  if (!('IntersectionObserver' in window) || RM) {
    targets.forEach((t) => t.classList.add('in'));
  } else {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { threshold: 0.15, rootMargin: '0px 0px -6% 0px' });
    targets.forEach((t) => io.observe(t));
  }

  // Photos: grayscale → colour while in view on touch devices (no hover).
  if (matchMedia('(hover: none)').matches) {
    const photos = document.querySelectorAll('.portrait, .project-img, .polaroid');
    if (!('IntersectionObserver' in window)) {
      photos.forEach((p) => p.classList.add('in-color'));
    } else {
      const pio = new IntersectionObserver((entries) => {
        entries.forEach((en) => en.target.classList.toggle('in-color', en.intersectionRatio >= 0.5));
      }, { threshold: [0, 0.5, 1] });
      photos.forEach((p) => pio.observe(p));
    }
  }

  // Counters
  document.querySelectorAll('[data-count]').forEach((el) => {
    const end = Number(el.dataset.count);
    const dec = Number(el.dataset.decimals || 0);
    // data-format="mss": value in seconds shown as m:ss (pace); data-dec: decimal separator
    const fmt = (v) => {
      if (el.dataset.format === 'mss') { const t = Math.round(v); return Math.floor(t / 60) + ':' + String(t % 60).padStart(2, '0'); }
      return dec ? v.toFixed(dec).replace('.', el.dataset.dec || '.') : String(Math.round(v));
    };
    const run = () => {
      if (RM) { el.textContent = fmt(end); return; }
      const t0 = performance.now(), dur = 1400;
      const tick = (t) => {
        const k = Math.min(1, (t - t0) / dur);
        el.textContent = fmt(end * (1 - Math.pow(1 - k, 3)));
        if (k < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };
    const io = new IntersectionObserver((es) => { if (es[0].isIntersecting) { run(); io.disconnect(); } });
    io.observe(el);
  });

  // Timeline draws itself and nodes light up
  const tl = document.querySelector('.timeline');
  if (tl) {
    const rail = tl.querySelector('.rail');
    const items = [...tl.querySelectorAll('li')];
    const upd = () => {
      const r = tl.getBoundingClientRect();
      const mid = innerHeight * 0.6;
      const p = Math.max(0, Math.min(1, (mid - r.top) / r.height));
      rail.style.setProperty('--p', RM ? 1 : p);
      items.forEach((li) => li.classList.toggle('lit', RM || li.getBoundingClientRect().top < mid));
    };
    addEventListener('scroll', upd, { passive: true });
    addEventListener('resize', upd);
    upd();
  }
}
