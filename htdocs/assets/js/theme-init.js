/* Runs before first paint (classic script, CSP-safe): applies saved theme, marks JS as available. */
(function () {
  var d = document.documentElement;
  var t = null;
  try { t = localStorage.getItem('theme'); } catch (e) {}
  if (t !== 'light' && t !== 'dark') {
    t = window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }
  d.setAttribute('data-theme', t);
  d.classList.add('js');
  // Burger menu below 1280px from the first paint (ui.js re-checks whether the links fit).
  if (window.innerWidth < 1280) d.classList.add('nav-compact');
})();
