/* Contact form: client-side validation with kk/ru/en messages, then the visitor's own email app
   opens with a pre-filled message (mailto:). No server storage, no database. The server repeats
   the same validation for visitors without JavaScript (contact.php). */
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

  const setErr = (name, msg) => {
    const f = form.querySelector(`[data-field="${name}"]`);
    const input = f.querySelector('input,textarea');
    f.classList.toggle('invalid', !!msg);
    f.querySelector('.err').textContent = msg || '';
    input.setAttribute('aria-invalid', msg ? 'true' : 'false');
    if (msg && !RM) { f.classList.remove('shake'); void f.offsetWidth; f.classList.add('shake'); }
  };
  const show = (kind, msg) => { status.className = 'form-status notice ' + kind; status.textContent = msg; status.hidden = false; };

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    status.hidden = true;
    // Honeypot filled → bot: do nothing visible.
    if (form.elements.website.value.trim() !== '') { show('ok', form.dataset.success); return; }
    let first = null;
    for (const name in RULES) {
      const input = form.elements[name];
      const ok = RULES[name](input.value);
      setErr(name, ok ? '' : form.dataset['err' + name[0].toUpperCase() + name.slice(1)]);
      if (!ok && !first) first = input;
    }
    if (first) { show('bad', form.dataset.errSummary); first.focus(); return; }

    const v = (n) => form.elements[n].value.trim();
    const to = [...(document.querySelector('[data-email-rev]')?.dataset.emailRev || '')].reverse().join('');
    const subject = form.dataset.subject.replace('{name}', v('name'));
    const body = `${v('message')}\n\n— ${v('name')} <${v('email')}>`;
    show('ok', form.dataset.success);
    location.href = `mailto:${to}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
  });
}
