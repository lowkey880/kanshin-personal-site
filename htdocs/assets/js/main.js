import { initUI } from './ui.js';
import { initReveal } from './reveal.js';
import { initTabs } from './tabs.js';
import { initPalette } from './palette.js';
import { initForm } from './form.js';
import { initLightbox } from './lightbox.js';
import { initFx } from './fx.js';
import { initRunning } from './running.js';
import { initProjects } from './projects.js';
import { initTravel } from './travel.js';
import { initSubjects } from './subjects.js';

const cfg = JSON.parse(document.getElementById('app-config')?.textContent || '{}');
const run = (fn) => { try { fn(cfg); } catch (e) { console.error(e); } };

[initUI, initReveal, initTabs, initPalette, initForm, initLightbox, initFx, initRunning, initProjects, initTravel, initSubjects].forEach(run);
