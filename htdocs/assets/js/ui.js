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
