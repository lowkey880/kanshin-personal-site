import { toggleTheme } from './ui.js';

export function initPalette(cfg) {
  const root = document.querySelector('.palette');
  if (!root) return;
  const input = root.querySelector('input');
  const list = root.querySelector('ul');
  const s = cfg.palette.strings;
  const cmds = [
    ...cfg.palette.pages.map((p) => ({ label: p.label, tag: '→', run: () => (location.href = p.href) })),
    { label: s.theme, tag: '◐', run: toggleTheme },
    ...cfg.palette.langs.map((l) => ({ label: `${s.lang} ${l.label}`, tag: l.id, run: () => (location.href = l.href) })),
  ];
  let shown = [], idx = 0, last = null;

  const render = () => {
    const q = input.value.trim().toLowerCase();
    shown = cmds.filter((c) => c.label.toLowerCase().includes(q));
    idx = Math.min(idx, Math.max(0, shown.length - 1));
    list.innerHTML = '';
    if (!shown.length) { const li = document.createElement('li'); li.textContent = s.empty; list.append(li); return; }
    shown.forEach((c, i) => {
      const li = document.createElement('li');
      li.role = 'option';
      li.setAttribute('aria-selected', String(i === idx));
      li.innerHTML = '<span></span><small></small>';
      li.firstChild.textContent = c.label;
      li.lastChild.textContent = c.tag;
      li.addEventListener('click', () => { close(); c.run(); });
      list.append(li);
    });
  };
  const open = () => { last = document.activeElement; root.hidden = false; root.classList.add('open'); input.value = ''; idx = 0; render(); input.focus(); };
  const close = () => { root.classList.remove('open'); root.hidden = true; last?.focus?.(); };

  document.querySelector('.palette-btn')?.addEventListener('click', open);
  root.addEventListener('mousedown', (e) => { if (e.target === root) close(); });
  input.addEventListener('input', () => { idx = 0; render(); });
  input.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowDown') { e.preventDefault(); idx = (idx + 1) % shown.length; render(); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); idx = (idx - 1 + shown.length) % shown.length; render(); }
    else if (e.key === 'Enter' && shown[idx]) { const c = shown[idx]; close(); c.run(); }
    else if (e.key === 'Tab') e.preventDefault(); // keep focus inside the dialog
  });
  addEventListener('keydown', (e) => {
    const typing = /^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement?.tagName);
    if (e.key === 'Escape' && root.classList.contains('open')) close();
    else if ((e.key === 'k' && (e.ctrlKey || e.metaKey)) || (e.key === '/' && !typing)) {
      e.preventDefault();
      root.classList.contains('open') ? close() : open();
    }
  });
}
