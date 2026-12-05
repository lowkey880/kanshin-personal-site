import { initUI } from './ui.js';
import { initReveal } from './reveal.js';
import { initTabs } from './tabs.js';
import { initPalette } from './palette.js';
import { initCodeforces } from './charts.js';
import { initForm } from './form.js';
import { initLightbox } from './lightbox.js';
import { initFx } from './fx.js';

const cfg = JSON.parse(document.getElementById('app-config')?.textContent || '{}');
const run = (fn) => { try { fn(cfg); } catch (e) { console.error(e); } };

[initUI, initReveal, initTabs, initPalette, initCodeforces, initForm, initLightbox, initFx].forEach(run);
