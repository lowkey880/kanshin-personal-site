/* Codeforces rating line. Real data only: live API → server-provided fallback → hidden. */
const NS = 'http://www.w3.org/2000/svg';

function el(name, attrs = {}, text) {
  const n = document.createElementNS(NS, name);
  for (const k in attrs) n.setAttribute(k, attrs[k]);
  if (text) n.textContent = text;
  return n;
}

async function fetchRating(handle) {
  const ctl = new AbortController();
  const t = setTimeout(() => ctl.abort(), 6000);
  try {
    const r = await fetch(`https://codeforces.com/api/user.rating?handle=${encodeURIComponent(handle)}`, { signal: ctl.signal });
    const j = await r.json();
    if (j.status !== 'OK' || !Array.isArray(j.result)) return null;
    return j.result.map((x) => ({ t: x.ratingUpdateTimeSeconds * 1000, r: x.newRating }));
  } catch (e) { return null; } finally { clearTimeout(t); }
}

function draw(box, pts) {
  const W = 600, H = 260, P = { l: 44, r: 16, t: 16, b: 28 };
  const rs = pts.map((p) => p.r);
  const lo = Math.floor((Math.min(...rs) - 50) / 100) * 100;
  const hi = Math.ceil((Math.max(...rs) + 50) / 100) * 100;
  const t0 = pts[0].t, t1 = pts[pts.length - 1].t || t0 + 1;
  const x = (t) => P.l + ((t - t0) / Math.max(1, t1 - t0)) * (W - P.l - P.r);
  const y = (r) => P.t + (1 - (r - lo) / (hi - lo)) * (H - P.t - P.b);

  const svg = el('svg', { viewBox: `0 0 ${W} ${H}`, role: 'img', 'aria-label': box.dataset.label });
  for (let v = lo; v <= hi; v += 100) {
    svg.append(el('line', { class: 'grid-line', x1: P.l, x2: W - P.r, y1: y(v), y2: y(v) }));
    svg.append(el('text', { x: P.l - 8, y: y(v) + 4, 'text-anchor': 'end' }, v));
  }
  const d = pts.map((p, i) => `${i ? 'L' : 'M'}${x(p.t).toFixed(1)},${y(p.r).toFixed(1)}`).join(' ');
  svg.append(el('path', { class: 'line', d, pathLength: 1, style: '--len:1' }));
  pts.forEach((p) => svg.append(el('circle', { class: 'dot', cx: x(p.t), cy: y(p.r), r: 3 })));
  svg.append(el('text', { x: P.l, y: H - 6 }, new Date(t0).getFullYear()));
  svg.append(el('text', { x: W - P.r, y: H - 6, 'text-anchor': 'end' }, new Date(t1).getFullYear()));
  box.querySelector('.cf-svg').replaceChildren(svg);

  box.querySelector('[data-cf-n]').textContent = pts.length;
  box.querySelector('[data-cf-last]').textContent = pts[pts.length - 1].r;
  box.querySelector('[data-cf-max]').textContent = Math.max(...rs);
  box.hidden = false;
  box.classList.add('in');
}

export async function initCodeforces() {
  const box = document.querySelector('[data-cf]');
  if (!box) return;
  let pts = await fetchRating(box.dataset.cf);
  if (!pts || !pts.length) {
    try { pts = JSON.parse(box.dataset.fallback || '[]').map((p) => ({ t: p.t, r: p.r })); } catch (e) { pts = []; }
  }
  if (pts && pts.length) draw(box, pts); // otherwise stays hidden: never show fake numbers
}
