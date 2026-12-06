export function initLightbox() {
  const items = [...document.querySelectorAll('[data-lightbox]')];
  const box = document.querySelector('.lightbox');
  if (!items.length || !box) return;
  const img = box.querySelector('img');
  const cap = box.querySelector('figcaption');
  let i = 0, last = null;

  const show = (n) => {
    i = (n + items.length) % items.length;
    const b = items[i];
    box.classList.remove('zoomed');
    img.src = b.dataset.full;
    img.alt = b.dataset.alt || '';
    cap.textContent = b.dataset.caption || '';
  };
  const open = (n) => { last = document.activeElement; show(n); box.classList.add('open'); box.setAttribute('aria-hidden', 'false'); box.querySelector('.x').focus(); };
  const close = () => { box.classList.remove('open', 'zoomed'); box.setAttribute('aria-hidden', 'true'); last?.focus(); };

  items.forEach((b, n) => b.addEventListener('click', () => open(n)));
  // One photo on the page (About & Journey): no prev/next arrows.
  if (items.length < 2) box.querySelectorAll('.p, .n').forEach((b) => { b.hidden = true; });
  box.querySelector('.x').addEventListener('click', close);
  box.querySelector('.p').addEventListener('click', () => show(i - 1));
  box.querySelector('.n').addEventListener('click', () => show(i + 1));
  img.addEventListener('click', () => box.classList.toggle('zoomed'));
  box.addEventListener('mousedown', (e) => { if (e.target === box) close(); });
  addEventListener('keydown', (e) => {
    if (!box.classList.contains('open')) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowLeft') show(i - 1);
    if (e.key === 'ArrowRight') show(i + 1);
    if (e.key === 'Tab') { // trap focus among the three buttons
      const f = [...box.querySelectorAll('button:not([hidden])')];
      const k = f.indexOf(document.activeElement);
      e.preventDefault();
      f[(k + (e.shiftKey ? -1 : 1) + f.length) % f.length].focus();
    }
  });
}
