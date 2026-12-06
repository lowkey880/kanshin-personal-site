/* Projects & Activities page.
   1. "Details" toggles: the server renders them open (works without JS); here they start closed and
      open/close with a CSS grid-row height transition. aria-expanded + visibility keep them accessible.
   2. "How a model learns": the six steps light up one after another when the list scrolls into view.
   3. Mini classifier: nearest-centroid model on the toy points. Train = compute class centres
      (real computation on the plotted points) and draw the regions; click / "Random point" classifies
      a new point. Reduced motion: final states at once (CSS removes transitions). */
import { RM } from './ui.js';

const NS = 'http://www.w3.org/2000/svg';

function initDetails() {
  document.querySelectorAll('.details-toggle').forEach((btn) => {
    const panel = document.getElementById(btn.getAttribute('aria-controls'));
    if (!panel) return;
    const set = (open) => {
      panel.classList.toggle('open', open);
      btn.setAttribute('aria-expanded', String(open));
      btn.querySelector('.txt').textContent = open ? btn.dataset.hide : btn.dataset.show;
    };
    // A link to projects.php#<project-id> opens that project's details.
    set(location.hash.length > 1 && btn.closest('.project')?.id === location.hash.slice(1));
    btn.addEventListener('click', () => set(btn.getAttribute('aria-expanded') !== 'true'));
  });
}

function initSteps() {
  const list = document.querySelector('[data-steps]');
  if (!list) return;
  const steps = [...list.children];
  const finish = () => steps.forEach((s) => { s.classList.remove('active'); s.classList.add('done'); });
  if (RM || !('IntersectionObserver' in window)) { finish(); return; }
  const play = () => {
    let i = 0;
    const next = () => {
      steps.forEach((s, k) => { s.classList.toggle('active', k === i); s.classList.toggle('done', k < i); });
      i += 1;
      if (i < steps.length) setTimeout(next, 900);
      else setTimeout(() => { steps.forEach((s) => s.classList.add('done')); steps.at(-1).classList.remove('active'); }, 1400);
    };
    next();
  };
  const io = new IntersectionObserver((es) => {
    if (es[0].isIntersecting) { io.disconnect(); play(); }
  }, { threshold: 0.35 });
  io.observe(list);
}

/* Sutherland–Hodgman: keep the part of polygon `poly` where a·p <= b. */
function clip(poly, a, b) {
  const out = [];
  for (let i = 0; i < poly.length; i++) {
    const p = poly[i], q = poly[(i + 1) % poly.length];
    const fp = a[0] * p[0] + a[1] * p[1] - b, fq = a[0] * q[0] + a[1] * q[1] - b;
    if (fp <= 0) out.push(p);
    if ((fp < 0 && fq > 0) || (fp > 0 && fq < 0)) {
      const t = fp / (fp - fq);
      out.push([p[0] + t * (q[0] - p[0]), p[1] + t * (q[1] - p[1])]);
    }
  }
  return out;
}

function initScatter() {
  const box = document.querySelector('[data-scatter]');
  if (!box) return;
  const svg = box.querySelector('.scatter');
  const status = box.querySelector('.ml-status');
  const names = status.dataset.classes.split('|');
  const [x0, y0, x1, y1] = svg.dataset.box.split(',').map(Number);
  const toSvg = (x, y) => [x0 + (x / 10) * (x1 - x0), y0 + ((10 - y) / 10) * (y1 - y0)];
  const toData = (sx, sy) => [((sx - x0) / (x1 - x0)) * 10, 10 - ((sy - y0) / (y1 - y0)) * 10];
  const pts = [...svg.querySelectorAll('.pts .pt')].map((u) => ({ x: +u.dataset.x, y: +u.dataset.y, c: +u.dataset.c }));
  const g = (sel) => svg.querySelector(sel);
  let cents = null;

  const el = (tag, attrs) => {
    const n = document.createElementNS(NS, tag);
    Object.entries(attrs).forEach(([k, v]) => n.setAttribute(k, v));
    return n;
  };

  const train = () => {
    cents = [0, 1, 2].map((c) => {
      const mine = pts.filter((p) => p.c === c);
      return [mine.reduce((s, p) => s + p.x, 0) / mine.length, mine.reduce((s, p) => s + p.y, 0) / mine.length];
    });
    const regions = g('.regions'), bounds = g('.bounds'), cg = g('.cents');
    regions.replaceChildren(); bounds.replaceChildren(); cg.replaceChildren();
    cents.forEach((ci, i) => {
      let poly = [[0, 0], [10, 0], [10, 10], [0, 10]];
      cents.forEach((cj, j) => {
        if (i === j) return;
        // |p-ci|² <= |p-cj|²  <=>  2(cj-ci)·p <= |cj|² - |ci|²
        poly = clip(poly, [2 * (cj[0] - ci[0]), 2 * (cj[1] - ci[1])], cj[0] ** 2 + cj[1] ** 2 - ci[0] ** 2 - ci[1] ** 2);
      });
      const d = poly.map((p, k) => (k ? 'L' : 'M') + toSvg(...p).map((v) => v.toFixed(1)).join(' ')).join('') + 'Z';
      regions.append(el('path', { d, class: `region c${i}` }));
      bounds.append(el('path', { d, class: 'bound', pathLength: 1 }));
      const [sx, sy] = toSvg(...ci);
      cg.append(el('path', { d: `M${sx - 6} ${sy - 6}l12 12m0-12l-12 12`, class: 'cent' }));
    });
    svg.classList.remove('trained');
    requestAnimationFrame(() => requestAnimationFrame(() => svg.classList.add('trained')));
    status.textContent = status.dataset.trained;
  };

  const classify = (x, y) => {
    if (!cents) { status.textContent = status.dataset.need; return; }
    let best = 0, bd = Infinity;
    cents.forEach((c, i) => { const d = (c[0] - x) ** 2 + (c[1] - y) ** 2; if (d < bd) { bd = d; best = i; } });
    const [sx, sy] = toSvg(x, y);
    const added = g('.added');
    if (added.children.length >= 24) added.firstChild.remove();
    const grp = el('g', {});
    grp.append(el('circle', { cx: sx, cy: sy, r: 10, class: 'ring' }));
    grp.append(el('use', { href: `#mk${best}`, x: sx, y: sy, class: `pt c${best}` }));
    added.append(grp);
    status.textContent = status.dataset.predicted.replace('{class}', names[best]);
  };

  const reset = () => {
    cents = null;
    ['.regions', '.bounds', '.cents', '.added'].forEach((s) => g(s).replaceChildren());
    svg.classList.remove('trained', 'shown');
    status.textContent = '';
    requestAnimationFrame(() => requestAnimationFrame(() => svg.classList.add('shown')));
  };

  box.querySelector('[data-act="train"]').addEventListener('click', train);
  box.querySelector('[data-act="reset"]').addEventListener('click', reset);
  box.querySelector('[data-act="random"]').addEventListener('click', () => classify(0.5 + Math.random() * 9, 0.5 + Math.random() * 9));
  svg.addEventListener('click', (e) => {
    const m = svg.getScreenCTM();
    if (!m) return;
    const p = new DOMPoint(e.clientX, e.clientY).matrixTransform(m.inverse());
    if (p.x < x0 || p.x > x1 || p.y < y0 || p.y > y1) return;
    classify(...toData(p.x, p.y));
  });

  // Points appear when the plot scrolls into view, then the model trains itself once.
  if (RM || !('IntersectionObserver' in window)) { svg.classList.add('shown'); train(); return; }
  const io = new IntersectionObserver((es) => {
    if (!es[0].isIntersecting) return;
    io.disconnect();
    svg.classList.add('shown');
    setTimeout(() => { if (!cents) train(); }, 36 * 28 + 700);
  }, { threshold: 0.4 });
  io.observe(svg);
}

export function initProjects() {
  initDetails();
  initSteps();
  initScatter();
}
