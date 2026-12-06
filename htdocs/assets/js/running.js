/* Half-marathon card: when it scrolls into view the runner travels the track to the
   finish flag, then stops and the PR badges pop in. Reduced motion / no IntersectionObserver:
   the runner is shown standing at the finish and the badges are visible at once. */
import { RM } from './ui.js';

const RUN_MS = 3400; // must match .race.run .mover transition in components.css

export function initRunning() {
  const races = document.querySelectorAll('[data-race]');
  if (!races.length) return;
  const finish = (el) => el.classList.add('run', 'done');
  if (RM || !('IntersectionObserver' in window)) { races.forEach(finish); return; }
  const io = new IntersectionObserver((entries) => {
    entries.forEach((en) => {
      if (!en.isIntersecting) return;
      io.unobserve(en.target);
      const el = en.target;
      el.classList.add('run');
      setTimeout(() => el.classList.add('done'), RUN_MS);
    });
  }, { threshold: 0.5 });
  races.forEach((el) => io.observe(el));
}
