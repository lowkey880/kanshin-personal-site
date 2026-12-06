export const RM = matchMedia('(prefers-reduced-motion: reduce)').matches;

export function toast(msg) {
  const el = document.querySelector('.toast');
  if (!el) return;
  el.textContent = msg;
  el.classList.add('show');
  clearTimeout(toast.t);
  toast.t = setTimeout(() => el.classList.remove('show'), 2400);
}

export function toggleTheme() {
  const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
  const apply = () => {
    document.documentElement.setAttribute('data-theme', next);
    try { localStorage.setItem('theme', next); } catch (e) {}
  };
  if (document.startViewTransition && !RM) document.startViewTransition(apply); else apply();
}

export function initUI(cfg) {
  const doc = document.documentElement;

  // Preloader: fast and skippable
  const pre = document.querySelector('.preloader');
  const finish = () => { pre?.classList.add('done'); doc.classList.add('loaded'); };
  if (pre && !RM && !sessionStorage.getItem('seen')) {
    sessionStorage.setItem('seen', '1');
    setTimeout(finish, 800);
    pre.addEventListener('click', finish);
    addEventListener('keydown', finish, { once: true });
  } else finish();

  // Theme
  document.querySelector('.theme-btn')?.addEventListener('click', toggleTheme);

  // Mobile menu
  const btn = document.querySelector('.menu-btn');
  const nav = document.getElementById('main-nav');
  const setMenu = (open) => {
    nav.classList.toggle('open', open);
    btn.setAttribute('aria-expanded', String(open));
    btn.setAttribute('aria-label', open ? btn.dataset.close : btn.dataset.open);
    btn.querySelector('path').setAttribute('d', open ? 'M5 5l14 14M19 5L5 19' : 'M4 7h16M4 12h16M4 17h16');
    document.body.style.overflow = open ? 'hidden' : '';
  };
  btn?.addEventListener('click', () => setMenu(!nav.classList.contains('open')));
  addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && nav?.classList.contains('open')) { setMenu(false); btn.focus(); }
  });
  nav?.addEventListener('click', (e) => { if (e.target.closest('a')) setMenu(false); });

  // Burger vs. inline nav: burger below 1280px, or whenever the links do not fit in one row.
  const header = document.querySelector('.site-header');
  const fit = () => {
    const wrap = header?.querySelector('.wrap');
    if (!wrap) return;
    doc.classList.remove('nav-compact', 'nav-tight');
    let compact = innerWidth < 1280, tight = false;
    if (!compact) {
      const cs = getComputedStyle(wrap);
      const avail = wrap.clientWidth - parseFloat(cs.paddingLeft) - parseFloat(cs.paddingRight);
      const gap = parseFloat(cs.columnGap) || 16;
      const brandText = wrap.querySelector('.brand-text');
      const need = wrap.querySelector('.brand').offsetWidth + nav.querySelector('ul').scrollWidth
        + wrap.querySelector('.header-tools').offsetWidth + gap * 2;
      const saved = brandText ? brandText.offsetWidth + 12 : 0;   // step 1: drop the name next to "AK"
      if (need > avail) { tight = need - saved <= avail; compact = !tight; }  // step 2: burger
    }
    doc.classList.toggle('nav-compact', compact);
    doc.classList.toggle('nav-tight', tight);
    if (!compact && nav.classList.contains('open')) setMenu(false);
    line();
  };

  // Nav underline that slides between items (inline mode only)
  const navLine = nav?.querySelector('.nav-line');
  const current = nav?.querySelector('a[aria-current="page"]');
  const line = (a = current) => {
    if (!navLine) return;
    if (!a || doc.classList.contains('nav-compact')) { navLine.style.opacity = '0'; return; }
    const pad = 9;
    navLine.style.width = (a.offsetWidth - pad * 2) + 'px';
    navLine.style.transform = `translateX(${a.parentElement.offsetLeft + pad}px)`;
    navLine.style.opacity = '1';
  };
  nav?.querySelectorAll('li:not(.nav-auth) > a').forEach((a) => {
    a.addEventListener('pointerenter', () => line(a));
    a.addEventListener('focus', () => line(a));
  });
  nav?.querySelector('ul')?.addEventListener('pointerleave', () => line());
  nav?.addEventListener('focusout', (e) => { if (!nav.contains(e.relatedTarget)) line(); });
  fit();
  document.fonts?.ready.then(fit);
  addEventListener('resize', fit);

  // Hairline under the glass header only after scrolling
  const onScroll = () => header?.classList.toggle('scrolled', scrollY > 8);
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Language pill: slide under the active link
  const sw = document.querySelector('.lang-switch');
  const place = () => {
    const a = sw?.querySelector('[aria-current="true"]');
    const pill = sw?.querySelector('.pill');
    if (!a || !pill) return;
    pill.style.width = a.offsetWidth + 'px';
    pill.style.transform = `translateX(${a.offsetLeft - 3}px)`;
  };
  place();
  document.fonts?.ready.then(place);
  addEventListener('resize', place);

  // Remember language + keep scroll position across a language switch
  try { localStorage.setItem('lang', cfg.lang); } catch (e) {}
  sw?.addEventListener('click', (e) => {
    if (e.target.closest('a')) sessionStorage.setItem('ak_scroll', JSON.stringify({ p: location.pathname, y: scrollY }));
  });
  try {
    const s = JSON.parse(sessionStorage.getItem('ak_scroll') || 'null');
    if (s && s.p === location.pathname) { sessionStorage.removeItem('ak_scroll'); scrollTo(0, s.y); }
  } catch (e) {}

  // Reading progress
  const bar = document.querySelector('.progress');
  if (bar) {
    const upd = () => {
      const h = doc.scrollHeight - innerHeight;
      bar.style.transform = `scaleX(${h > 0 ? Math.min(1, scrollY / h) : 0})`;
    };
    addEventListener('scroll', upd, { passive: true });
    upd();
  }

  // Email: built from a reversed string, never present in the HTML source
  document.querySelectorAll('[data-email-rev]').forEach((el) => {
    const addr = [...el.dataset.emailRev].reverse().join('');
    el.textContent = addr;
    el.dataset.addr = addr;
  });
  document.querySelectorAll('[data-mailto]').forEach((a) => {
    const src = document.querySelector('[data-email-rev]');
    if (src) a.href = 'mailto:' + [...src.dataset.emailRev].reverse().join('');
  });
  document.querySelectorAll('[data-copy-email]').forEach((b) => {
    b.addEventListener('click', async () => {
      const addr = document.querySelector('[data-addr]')?.dataset.addr;
      try { await navigator.clipboard.writeText(addr); toast(cfg.ui.copied); }
      catch (e) { toast(cfg.ui.copyFailed); }
    });
  });
}
