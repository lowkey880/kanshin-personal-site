/* Optional flourishes. All skipped under prefers-reduced-motion; pointer effects desktop only. */
import { RM, toast } from './ui.js';

export function initFx(cfg) {
  if (RM) return;
  const fine = matchMedia('(hover: hover) and (pointer: fine)').matches;

  // Rotating role line (typed)
  const role = document.querySelector('[data-roles]');
  if (role) {
    const roles = role.dataset.roles.split('|');
    const out = role.querySelector('.typed');
    let r = 0, c = 0, del = false;
    const tick = () => {
      const w = roles[r];
      c += del ? -1 : 1;
      out.textContent = w.slice(0, c);
      let wait = del ? 22 : 48;
      if (!del && c === w.length) { del = true; wait = 2000; }      // full phrase stays 2 s
      else if (del && c === 0) { del = false; r = (r + 1) % roles.length; wait = 400; }
      setTimeout(tick, wait);
    };
    c = roles[0].length; del = true;                                    // first phrase is already shown
    setTimeout(tick, 2000);
  }

  // Parallax on large type
  const par = document.querySelector('[data-parallax]');
  if (par) addEventListener('scroll', () => { par.style.transform = `translateY(${scrollY * -0.06}px)`; }, { passive: true });

  if (fine) {
    // 3D tilt on cards
    document.querySelectorAll('.tilt').forEach((c) => {
      c.addEventListener('pointermove', (e) => {
        const r = c.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        c.style.transform = `perspective(800px) rotateY(${x * 6}deg) rotateX(${-y * 6}deg) translateY(-3px)`;
      });
      c.addEventListener('pointerleave', () => { c.style.transform = ''; });
    });
    // Magnetic buttons
    document.querySelectorAll('[data-magnetic]').forEach((b) => {
      b.addEventListener('pointermove', (e) => {
        const r = b.getBoundingClientRect();
        b.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * 0.18}px, ${(e.clientY - r.top - r.height / 2) * 0.25}px)`;
      });
      b.addEventListener('pointerleave', () => { b.style.transform = ''; });
    });
    // Soft cursor glow
    const g = document.createElement('div');
    g.className = 'glow';
    document.body.append(g);
    addEventListener('pointermove', (e) => { g.style.transform = `translate(${e.clientX}px, ${e.clientY}px)`; g.classList.add('on'); }, { passive: true });
    document.addEventListener('pointerleave', () => g.classList.remove('on'));
  }

  // Text scramble on nav hover
  const chars = 'абвгдежзиклмнопрстуфхцчшэюяқғңүұәөһіabcdefghklmnoprstuvxyz';
  document.querySelectorAll('.main-nav a').forEach((a) => {
    const orig = a.textContent;
    let busy = false;
    a.addEventListener('pointerenter', () => {
      if (busy || document.documentElement.classList.contains("nav-compact")) return;
      busy = true;
      let n = 0;
      const id = setInterval(() => {
        a.textContent = [...orig].map((ch, i) => (i < n ? ch : chars[Math.floor(Math.random() * chars.length)])).join('');
        if (++n > orig.length) { clearInterval(id); a.textContent = orig; busy = false; }
      }, 28);
    });
  });

  // Easter egg: click the ornament three times
  let clicks = 0;
  document.querySelectorAll('.ornament').forEach((o) => o.addEventListener('click', () => {
    if (++clicks < 3) return;
    clicks = 0;
    const layer = document.createElement('div');
    layer.className = 'egg';
    for (let k = 0; k < 40; k++) {
      const d = document.createElement('i');
      d.style.left = '50%'; d.style.top = '50%';
      const a = Math.random() * Math.PI * 2, r = 120 + Math.random() * 320;
      d.style.setProperty('--dx', Math.cos(a) * r + 'px');
      d.style.setProperty('--dy', Math.sin(a) * r + 'px');
      layer.append(d);
    }
    document.body.append(layer);
    setTimeout(() => layer.remove(), 1200);
    toast(cfg.ui.easter);
  }));
}
