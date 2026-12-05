export function initTabs() {
  document.querySelectorAll('[data-tabs]').forEach((root) => {
    const list = root.querySelector('[role="tablist"]');
    const tabs = [...list.querySelectorAll('[role="tab"]')];
    const ind = list.querySelector('.indicator');
    const move = (tab) => {
      ind.style.width = tab.offsetWidth + 'px';
      ind.style.transform = `translateX(${tab.offsetLeft - 4}px)`;
    };
    const select = (tab, focus = false) => {
      tabs.forEach((t) => {
        const on = t === tab;
        t.setAttribute('aria-selected', String(on));
        t.tabIndex = on ? 0 : -1;
        root.querySelector('#' + t.getAttribute('aria-controls')).hidden = !on;
      });
      move(tab);
      if (focus) tab.focus();
      history.replaceState(null, '', '#' + tab.id.replace('tab-', ''));
    };
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => select(t));
      t.addEventListener('keydown', (e) => {
        const k = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
        if (k) { e.preventDefault(); select(tabs[(i + k + tabs.length) % tabs.length], true); }
        if (e.key === 'Home') { e.preventDefault(); select(tabs[0], true); }
        if (e.key === 'End') { e.preventDefault(); select(tabs[tabs.length - 1], true); }
      });
    });
    const fromHash = tabs.find((t) => '#' + t.id.replace('tab-', '') === location.hash);
    select(fromHash || tabs[0]);
    document.fonts?.ready.then(() => move(tabs.find((t) => t.getAttribute('aria-selected') === 'true')));
    addEventListener('resize', () => move(tabs.find((t) => t.getAttribute('aria-selected') === 'true')));
  });
}
