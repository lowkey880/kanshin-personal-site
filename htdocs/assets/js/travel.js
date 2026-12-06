/* Interests → Travel: orthographic globe (canvas) with great-circle arcs from Almaty.
   - Libraries (d3-array, d3-geo, topojson-client, Natural Earth land 110m) are self-hosted in
     assets/vendor and loaded only when the globe first scrolls into view (CSP stays 'self').
   - The canvas is decorative (aria-hidden); the destination list buttons, the card and the
     prev/next buttons carry the same information for keyboard and screen-reader users.
   - Draws only while visible and the browser tab is shown. Reduced motion: no auto-rotation and no
     flight — a static globe centred on Almaty with every arc already drawn. */
import { RM } from './ui.js';

const VENDOR = 'assets/vendor/';
const ARC_MS = 3200;            // one arc drawing itself / one flight (calm pace)
const SPIN = 0.01;              // degrees per frame of idle auto-rotation (≈ 0.6°/s at 60 fps, one turn in ~10 min)
const PLANE = new Path2D('M12 0l2.2 7.6 7.8 4.4v2.2l-7.8-2.2.2 6.2 2.4 2v1.8L12 20.6 7.2 22v-1.8l2.4-2 .2-6.2L2 14.2V12l7.8-4.4z');

const loadScript = (src) => new Promise((res, rej) => {
  const s = document.createElement('script');
  s.src = src; s.onload = res; s.onerror = rej;
  document.head.append(s);
});
let libs = null;
const loadLibs = () => (libs ||= loadScript(VENDOR + 'd3-array.min.js')
  .then(() => Promise.all([loadScript(VENDOR + 'd3-geo.min.js'), loadScript(VENDOR + 'topojson-client.min.js'),
    fetch(VENDOR + 'land-110m.json').then((r) => r.json())]))
  .then(([, , world]) => window.topojson.feature(world, world.objects.land)));

export function initTravel() {
  const root = document.querySelector('[data-travel]');
  if (!root) return;
  const cards = [...root.querySelectorAll('[data-dest]')];
  const btns = [...root.querySelectorAll('[data-go]')];
  const count = root.querySelector('.dest-count');
  const data = JSON.parse(root.querySelector('.globe-data').textContent);
  const n = cards.length;
  let cur = 0;
  let globe = null;               // set once the libraries are ready

  // Cards (and the photos inside a card) are stacked in one grid cell and cross-fade via the
  // .active / .on classes; the server's `hidden` attributes are only the no-JS fallback.
  root.classList.add('js-cards');
  cards.forEach((c) => { c.hidden = false; c.inert = !c.classList.contains('active'); });
  const show = (i, fly = true) => {
    cur = (i + n) % n;
    cards.forEach((c, k) => { const on = k === cur; c.classList.toggle('active', on); c.inert = !on; });
    btns.forEach((b, k) => b.setAttribute('aria-pressed', String(k === cur)));
    btns[cur]?.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: RM ? 'auto' : 'smooth' });
    if (count) count.textContent = `${cur + 1} / ${n}`;
    globe?.select(cur, fly);
  };
  btns.forEach((b, k) => {
    b.addEventListener('click', () => show(k));
    // arrow keys on a city chip switch cities (and move focus with the selection)
    b.addEventListener('keydown', (e) => {
      const step = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
      if (!step) return;
      e.preventDefault(); show(k + step); btns[cur].focus();
    });
  });
  // two-photo switcher inside a card (San Francisco, Altai)
  cards.forEach((c) => {
    const figs = [...c.querySelectorAll('.dest-photo')];
    figs.forEach((f) => { f.hidden = false; });
    c.querySelectorAll('[data-photo]').forEach((b, k, all) => b.addEventListener('click', () => {
      figs.forEach((f, j) => f.classList.toggle('on', j === k));
      all.forEach((x, j) => x.setAttribute('aria-pressed', String(j === k)));
    }));
  });
  root.querySelectorAll('[data-step]').forEach((b) => b.addEventListener('click', () => show(cur + Number(b.dataset.step))));
  // "See the half marathon" → switch to the Sport tab
  root.querySelectorAll('[data-go-tab]').forEach((a) => a.addEventListener('click', (e) => {
    const tab = document.getElementById('tab-' + a.dataset.goTab);
    if (tab) { e.preventDefault(); tab.click(); tab.focus(); tab.scrollIntoView({ block: 'start', behavior: RM ? 'auto' : 'smooth' }); }
  }));

  const canvas = root.querySelector('canvas.globe');
  if (!canvas || !('IntersectionObserver' in window) || !canvas.getContext) return;
  const io = new IntersectionObserver((es) => {
    const vis = es[0].isIntersecting;
    if (vis && !globe) {
      loadLibs().then((land) => { globe = makeGlobe(canvas, data, land, (i) => show(i)); globe.visible(isOnScreen(canvas)); })
        .catch((e) => console.error('globe', e));
    } else globe?.visible(vis);
  }, { rootMargin: '150px' });
  io.observe(canvas);
  document.addEventListener('visibilitychange', () => globe?.visible(!document.hidden && isOnScreen(canvas)));
}

const isOnScreen = (el) => { const r = el.getBoundingClientRect(); return r.bottom > 0 && r.top < innerHeight && r.width > 0; };

function makeGlobe(canvas, data, land, onPick) {
  const d3 = window.d3;
  const ctx = canvas.getContext('2d');
  const home = [data.home.lon, data.home.lat];
  const dests = data.items.map((d) => ({ ...d, p: [d.lon, d.lat], interp: d3.geoInterpolate(home, [d.lon, d.lat]) }));
  const proj = d3.geoOrthographic().clipAngle(90).precision(0.4);
  const path = d3.geoPath(proj, ctx);
  const grat = d3.geoGraticule10();
  let rot = RM ? [-home[0], -home[1], 0] : [-home[0], -home[1] * 0.7, 0];
  let size = 0, dpr = 1, raf = 0, running = false, hover = false, drag = null;
  let colors = {};
  // arc progress 0..1 per destination; the intro draws them one by one
  const prog = dests.map(() => (RM ? 1 : 0));
  let flight = null;                    // { i, t0 } — plane flying along arc i
  let introI = RM ? dests.length : 0;   // next arc to draw in the intro
  let selected = 0;

  const readColors = () => {
    const cs = getComputedStyle(canvas);
    const v = (k) => cs.getPropertyValue(k).trim();
    colors = { ocean: v('--globe-ocean'), land: v('--globe-land'), grid: v('--globe-grid'), edge: v('--globe-edge'),
      arc: v('--accent'), ink: v('--ink'), muted: v('--ink-2'), bg: v('--surface') };
  };
  new MutationObserver(() => { readColors(); draw(); }).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });

  const resize = () => {
    const w = canvas.parentElement.clientWidth;
    dpr = Math.min(2, devicePixelRatio || 1);
    size = w;
    canvas.width = w * dpr; canvas.height = w * dpr;
    canvas.style.width = canvas.style.height = w + 'px';
    proj.scale(w / 2 - 14).translate([w / 2, w / 2]);
    draw();
  };

  const visibleNow = (p) => d3.geoDistance(p, [-rot[0], -rot[1]]) < Math.PI / 2 - 0.02;

  function draw(now = performance.now()) {
    if (!size) return;
    proj.rotate(rot);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    ctx.clearRect(0, 0, size, size);
    const r = proj.scale(), c = size / 2;
    // soft glow around the edge
    const g = ctx.createRadialGradient(c, c, r * 0.92, c, c, r + 14);
    g.addColorStop(0, 'transparent'); g.addColorStop(0.55, colors.edge); g.addColorStop(1, 'transparent');
    ctx.fillStyle = g; ctx.beginPath(); ctx.arc(c, c, r + 14, 0, 2 * Math.PI); ctx.fill();
    ctx.beginPath(); path({ type: 'Sphere' }); ctx.fillStyle = colors.ocean; ctx.fill();
    ctx.beginPath(); path(grat); ctx.strokeStyle = colors.grid; ctx.lineWidth = 0.6; ctx.stroke();
    ctx.beginPath(); path(land); ctx.fillStyle = colors.land; ctx.fill();
    ctx.beginPath(); path({ type: 'Sphere' }); ctx.strokeStyle = colors.grid; ctx.lineWidth = 1; ctx.stroke();

    // arcs (partial great circles; d3 clips the far side)
    dests.forEach((d, i) => {
      if (prog[i] <= 0) return;
      const pts = []; const steps = 48;
      for (let k = 0; k <= steps * prog[i]; k++) pts.push(d.interp(k / steps));
      pts.push(d.interp(prog[i]));
      ctx.beginPath(); path({ type: 'LineString', coordinates: pts });
      ctx.strokeStyle = colors.arc; ctx.globalAlpha = i === selected ? 1 : 0.55;
      ctx.lineWidth = i === selected ? 2.2 : 1.4; ctx.setLineDash(i === selected ? [] : [4, 4]); ctx.stroke();
      ctx.setLineDash([]); ctx.globalAlpha = 1;
    });

    // destination dots + labels
    ctx.font = '600 12px Inter, system-ui, sans-serif';
    dests.forEach((d, i) => {
      if (!visibleNow(d.p)) return;
      const [x, y] = proj(d.p);
      ctx.beginPath(); ctx.arc(x, y, i === selected ? 5.5 : 4, 0, 2 * Math.PI);
      ctx.fillStyle = colors.arc; ctx.fill(); ctx.lineWidth = 2; ctx.strokeStyle = colors.bg; ctx.stroke();
      ctx.lineWidth = 3; ctx.strokeStyle = colors.bg; ctx.fillStyle = i === selected ? colors.ink : colors.muted;
      ctx.strokeText(d.name, x + 8, y - 6); ctx.fillText(d.name, x + 8, y - 6);
    });

    // Almaty: pulsing dot
    if (visibleNow(home)) {
      const [x, y] = proj(home);
      const k = RM ? 0.5 : (now % 1800) / 1800;
      ctx.beginPath(); ctx.arc(x, y, 5 + k * 12, 0, 2 * Math.PI);
      ctx.fillStyle = colors.arc; ctx.globalAlpha = 0.35 * (1 - k); ctx.fill(); ctx.globalAlpha = 1;
      ctx.beginPath(); ctx.arc(x, y, 5, 0, 2 * Math.PI); ctx.fillStyle = colors.ink; ctx.fill();
      ctx.lineWidth = 2; ctx.strokeStyle = colors.bg; ctx.stroke();
    }

    // plane at the tip of the arc being flown, rotated along the path
    if (flight) {
      const d = dests[flight.i], t = prog[flight.i];
      const a = d.interp(Math.max(0, t - 0.01)), b = d.interp(Math.min(1, t + 0.01));
      if (visibleNow(b)) {
        const [x1, y1] = proj(a), [x2, y2] = proj(b);
        ctx.save(); ctx.translate(x2, y2); ctx.rotate(Math.atan2(y2 - y1, x2 - x1) + Math.PI / 2);
        ctx.translate(-12, -11); ctx.fillStyle = colors.ink; ctx.strokeStyle = colors.bg; ctx.lineWidth = 1.5;
        ctx.stroke(PLANE); ctx.fill(PLANE); ctx.restore();
      }
    }
  }

  // keep the plane (or the selected place) near the centre of the view
  const follow = (lonlat, k) => {
    const target = [-lonlat[0], -lonlat[1] * 0.7];
    let dl = target[0] - rot[0]; dl = ((dl + 540) % 360) - 180;
    rot = [rot[0] + dl * k, rot[1] + (target[1] - rot[1]) * k, 0];
  };

  const startFlight = (i) => { prog[i] = 0; flight = { i, t0: performance.now() }; };

  function frame() {
    if (!running) return;
    const now = performance.now();   // same clock as flight.t0 (rAF timestamps can lag behind it)
    if (!flight && introI < dests.length) startFlight(introI++);
    if (flight) {
      const t = Math.min(1, (now - flight.t0) / ARC_MS);
      prog[flight.i] = t;
      if (!drag) follow(dests[flight.i].interp(t), 0.025);   // gentle camera follow
      if (t >= 1) flight = null;
    } else if (!hover && !drag) {
      rot = [rot[0] + SPIN, rot[1], 0];
    }
    draw(now);
    raf = requestAnimationFrame(frame);
  }

  // drag to rotate (mouse, pen, touch); a tap without movement picks the nearest place
  canvas.addEventListener('pointerdown', (e) => { drag = { x: e.clientX, y: e.clientY, r: rot.slice(), moved: false }; canvas.setPointerCapture(e.pointerId); });
  canvas.addEventListener('pointermove', (e) => {
    if (!drag) return;
    const dx = e.clientX - drag.x, dy = e.clientY - drag.y;
    if (Math.abs(dx) + Math.abs(dy) > 4) drag.moved = true;
    const k = 180 / (proj.scale() * Math.PI);
    rot = [drag.r[0] + dx * k, Math.max(-80, Math.min(80, drag.r[1] - dy * k)), 0];
    if (!running) draw();
  });
  const end = (e) => {
    if (!drag) return;
    if (!drag.moved) {
      const b = canvas.getBoundingClientRect(), x = e.clientX - b.left, y = e.clientY - b.top;
      let best = -1, bd = 20 * 20;
      dests.forEach((d, i) => {
        if (!visibleNow(d.p)) return;
        const [px, py] = proj(d.p); const dd = (px - x) ** 2 + (py - y) ** 2;
        if (dd < bd) { bd = dd; best = i; }
      });
      if (best >= 0) onPick(best);
    }
    drag = null;
  };
  canvas.addEventListener('pointerup', end);
  canvas.addEventListener('pointercancel', () => { drag = null; });
  canvas.addEventListener('pointerenter', () => { hover = true; });
  canvas.addEventListener('pointerleave', () => { hover = false; });
  addEventListener('resize', resize);

  readColors();
  resize();

  return {
    visible(on) {
      if (on && !running && !RM) { running = true; raf = requestAnimationFrame(frame); }
      if (!on && running) { running = false; cancelAnimationFrame(raf); }
      if (RM) draw();
    },
    select(i, fly) {
      selected = i;
      if (RM) { draw(); return; }                 // static: stays centred on Almaty
      introI = dests.length;                       // a choice ends the intro sequence
      dests.forEach((_, k) => { if (k !== i && prog[k] < 1 && !(flight && flight.i === k)) prog[k] = 1; });
      if (fly) startFlight(i); else draw();
    },
  };
}
