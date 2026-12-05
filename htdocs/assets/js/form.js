import { RM } from './ui.js';

const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const RULES = {
  name: (v) => v.trim().length >= 2 && v.trim().length <= 80,
  email: (v) => v.length <= 254 && EMAIL.test(v.trim()),
  message: (v) => v.trim().length >= 10 && v.trim().length <= 2000,
};

export function initForm() {
  const form = document.querySelector('form[data-contact]');
  if (!form) return;
  const status = form.querySelector('.form-status');
  const btn = form.querySelector('button[type="submit"]');

  const setErr = (name, msg) => {
    const f = form.querySelector(`[data-field="${name}"]`);
    const input = f.querySelector('input,textarea');
    f.classList.toggle('invalid', !!msg);
    f.querySelector('.err').textContent = msg || '';
    input.setAttribute('aria-invalid', msg ? 'true' : 'false');
    if (msg && !RM) { f.classList.remove('shake'); void f.offsetWidth; f.classList.add('shake'); }
  };
  const show = (kind, msg) => { status.className = 'form-status notice ' + kind; status.textContent = msg; status.hidden = false; };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    status.hidden = true;
    let first = null;
    for (const name in RULES) {
      const input = form.elements[name];
      const ok = RULES[name](input.value);
      setErr(name, ok ? '' : form.dataset['err' + name[0].toUpperCase() + name.slice(1)]);
      if (!ok && !first) first = input;
    }
    if (first) { show('bad', form.dataset.errSummary); first.focus(); return; }

    btn.disabled = true;
    const label = btn.textContent;
    btn.textContent = form.dataset.sending;
    try {
      const r = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
      const j = await r.json();
      if (j.ok) { form.reset(); show('ok', form.dataset.success); }
      else if (j.errors) {
        for (const k in j.errors) {
          if (k === 'csrf' || k === 'rate' || k === 'unavailable') show('bad', form.dataset['err' + k[0].toUpperCase() + k.slice(1)]);
          else setErr(k, form.dataset['err' + k[0].toUpperCase() + k.slice(1)]);
        }
      } else show('bad', form.dataset.errUnavailable);
    } catch (err) { show('bad', form.dataset.errUnavailable); }
    btn.disabled = false;
    btn.textContent = label;
  });
}
