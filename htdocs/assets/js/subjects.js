/* Subjects page: each row's illustration plays only while the row is in view (CSS loops are paused
   otherwise) and runs ~30% faster on hover. The Algorithms bars are sorted step by step here
   (bubble sort: compared pair highlighted, swap = slide), then the CSS grows the binary tree.
   Reduced motion / no JS: CSS shows the final frame of every illustration. */
import { RM } from './ui.js';

function sorter(svg, st) {
  const bars = [...svg.querySelectorAll('.bar')];
  const v = (b) => +b.dataset.v;
  const ops = [];
  const a = bars.map(v);
  for (let i = 0; i < a.length - 1; i++) {
    let swapped = false;
    for (let j = 0; j < a.length - 1 - i; j++) {
      const sw = a[j] > a[j + 1];
      if (sw) { [a[j], a[j + 1]] = [a[j + 1], a[j]]; swapped = true; }
      ops.push([j, sw, j === a.length - 2 - i]);
    }
    if (!swapped) break;
  }
  let order, k, pass, timer = null;
  const place = () => order.forEach((b, n) => { b.style.transform = `translateX(${22 + n * 36}px)`; });
  const reset = () => {
    order = bars.slice(); k = 0; pass = 0;
    bars.forEach((b) => b.classList.remove('cmp', 'done'));
    place();
    svg.classList.add('bars-phase');
  };
  const later = (fn, ms) => { timer = setTimeout(() => { timer = null; if (st.on) fn(); else st.resume = fn; }, ms / st.rate); };
  const step = () => {
    bars.forEach((b) => b.classList.remove('cmp'));
    if (k < ops.length) {
      const [j, sw, last] = ops[k++];
      order[j].classList.add('cmp'); order[j + 1].classList.add('cmp');
      if (sw) { [order[j], order[j + 1]] = [order[j + 1], order[j]]; place(); }
      if (last) order[order.length - 1 - pass++].classList.add('done');
      later(step, 420);
    } else {
      bars.forEach((b) => b.classList.add('done'));
      later(() => {
        svg.classList.remove('bars-phase');           // bars fade, tree grows node by node
        later(() => { reset(); later(step, 900); }, 4600);
      }, 600);
    }
  };
  reset();
  st.resume = step;
  st.kick = () => { if (!timer && st.resume) { const f = st.resume; st.resume = null; f(); } };
}

export function initSubjects() {
  const list = document.querySelector('.subject-list');
  if (!list || RM || !('IntersectionObserver' in window)) return;
  list.classList.add('js-anim');
  const rows = [...list.querySelectorAll('.subject-row')];
  const state = new Map(rows.map((r) => [r, { on: false, rate: 1, resume: null, kick: null }]));
  rows.forEach((row) => {
    const st = state.get(row);
    const ads = row.querySelector('.subj-ads');
    if (ads) sorter(ads, st);
    const speed = (rate) => {
      st.rate = rate;
      row.getAnimations({ subtree: true }).forEach((an) => { if (an instanceof CSSAnimation) an.playbackRate = rate; });
    };
    row.addEventListener('mouseenter', () => speed(1.3));
    row.addEventListener('mouseleave', () => speed(1));
  });
  const io = new IntersectionObserver((es) => es.forEach((en) => {
    const st = state.get(en.target);
    st.on = en.isIntersecting;
    en.target.classList.toggle('playing', st.on);
    if (st.on && st.kick) st.kick();
  }), { threshold: 0.3 });
  rows.forEach((r) => io.observe(r));
}
