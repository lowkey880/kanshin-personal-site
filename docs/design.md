# Software design

## 1. Sitemap

Design iteration 3 (2026-12-06): Home is only an entry point — hero + one "Next" grid that
links to all eight public pages. Content that used to be duplicated on Home moved to its own
page: "Now" → Plans (first block), "In numbers" counters → About (under Quick facts);
interest cards and the interests marquee were removed (the Interests page covers them).
Iteration 4 (2026-12-06, D-11): Projects and Activities merged into one page
**Projects & Activities** (`projects.php`); `activities.php` answers 301 → `projects.php#activities`
(keeps `?lang=`). Home "Next" grid now has 7 cards.
Iteration 5 (2026-12-06, D-12): About and Journey merged into **About & Journey** (`about.php`, nav label
"About / Обо мне / Мен туралы"); `journey.php` answers 301 → `about.php#journey` (keeps `?lang=`). Home "Next" grid: 6 cards.

```mermaid
flowchart TD
  H["Home /index.php<br/>01 hero · 02 Next (6 cards)"] --> A["About & Journey /about.php<br/>01 intro (3 paragraphs) · Quick facts · In numbers<br/>02 journey timeline (school node with portrait + lightbox)"]
  OLDJ["/journey.php (old URL)"] -. 301 .-> A
  H --> S[Subjects]
  H --> I[Interests — Sport / Code / Mountains / Movies / Travel globe]
  H --> P["Projects & Activities /projects.php<br/>01 title · 02 projects (Details) · 03 How a model learns · 04 activities timeline"]
  OLD["/activities.php (old URL)"] -. 301 .-> P
  H --> PL["Plans<br/>Now (first) · goal"]
  H --> C[Contact + privacy statement]
  OLDA["/login.php · /logout.php · /private.php · /gallery.php (removed 2026-12-06)"] -. 404 .-> E[404 page]
```

Every page carries the same header (logo, navigation, KK/RU/EN switch, theme toggle,
command-palette button) and footer (ornament line, contact link, privacy note,
back-to-top). The lock icon and login link were removed with authentication (D-16). Navigation collapses to a burger below 1280 px or whenever the
links do not fit on one line (long Kazakh labels).

## 2. Low-fidelity wireframes

### Iteration 3 — Desktop (1280 px, 12-column grid, max width 1200 px)

```
┌──────────────────────────────────────────────────────────────────────────┐
│ [AK]   About Subjects Interests Projects & Activities Plans Contact (КАЗ|РУС|ENG) ◐ ⌕ 🔒 │
├──────────────────────────────────────────────────────────────────────────┤
│ 01 — HELLO                                   ┌─────────────────────────┐ │
│  Arseniy                                     │ Golden Gate photo 4:3,  │ │
│  Kanshin  (huge, letter reveal)              │ radius 28, blue glow,   │ │
│  ML enthusiast|   (typed, 2 s pause)         │ parallax                │ │
│  Short intro paragraph …                     │                         │ │
│  [ About me → ]  [ Projects ]                └─────────────────────────┘ │
│  (● Currently studying Machine Learning)  chip                           │
├──────────────────────── light-blue band ─────────────────────────────────┤
│ 02 — NEXT          Where to next                                         │
│ ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐                      │
│ │ ◯ icon   │ │ ◯ icon   │ │ ◯ icon   │ │ ◯ icon   │  About · Journey ·   │
│ │ About    │ │ Subjects │ │Interests │ │Projects &│  About · Subjects ·  │
│ │ one line │ │ one line │ │ one line │ │ one line │                      │
│ │ →        │ │ →        │ │ →        │ │ →        │  arrow slides right  │
│ └──────────┘ └──────────┘ └──────────┘ └──────────┘  on hover            │
│ ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐                      │
│ │Projects &│ │  Plans   │ │ Contact  │               4 + 3 grid           │
│ │Activities│ │          │ │          │                                    │
│ └──────────┘ └──────────┘ └──────────┘ └──────────┘                      │
├──────────────────────────────────────────────────────────────────────────┤
│ ~~~~ ornament ~~~~  footer: © 2026 · Privacy · Contact · Top             │
└──────────────────────────────────────────────────────────────────────────┘
Tablet (768 px): Next grid 2 columns. About: Quick facts card, then "In numbers"
counters (2 · 3 · 11; the 3680 m counter was removed by the owner 2026-12-06) in one row of 3 under it. Plans: "Now" card first, goal below.
```

### Iteration 3 — Mobile (360 px, single column)

```
┌──────────────────────────┐
│ [AK]  (КАЗ|РУС|ENG) ◐ ☰  │
├──────────────────────────┤
│ ┌──────────────────────┐ │
│ │ Golden Gate 4:3      │ │
│ │                      │ │
│ └──────────────────────┘ │
│ 01 — HELLO               │
│ Arseniy                  │
│ Kanshin                  │
│ Cyclist|                 │
│ intro …                  │
│ [ About me → ]           │
│ [ Projects ]             │
│ (● Currently studying …) │
│ 02 — NEXT                │
│ ┌──────────────────────┐ │
│ │ ◯ About   one line → │ │
│ ├──────────────────────┤ │
│ │ ◯ Journey one line → │ │
│ └──── … 6 cards ───────┘ │
│ footer                   │
└──────────────────────────┘
☰ opens a full-screen panel sliding down: page list (staggered),
Esc / ✕ closes. The search button moves into the panel below 480 px.
```

### Iteration 1 (superseded 2026-12-06, kept for the report)

Home had five sections (hero, interests cards + marquee, "Now", "In numbers" counters,
explore links). Feedback after the local preview: Home repeated the Interests page and felt
long; the "explore" cards were empty (title + arrow only).

### Desktop (1280 px, 12-column grid, max width 1200 px)

```
┌──────────────────────────────────────────────────────────────────────────┐
│ AK  Arseniy Kanshin   About Journey Subjects Interests Projects …  [KK|RU|EN] ◐ ⌘K │
├──────────────────────────────────────────────────────────────────────────┤
│ 01 ─ hello                                                                │
│                                                  ┌─────────────────────┐ │
│  Arseniy                                         │                     │ │
│  Kanshin (large editorial type, staggered)       │   hero portrait     │ │
│  > Computing & Software Engineering student_     │   3:4, rounded      │ │
│  Short intro paragraph …                         │                     │ │
│  [ Journey → ]  [ Contact ]                      └─────────────────────┘ │
│ ~~~~~~~~~~~~~~~~~~~~~ ornament divider draws itself ~~~~~~~~~~~~~~~~~~~~ │
│ 02 ─ interests          ← marquee: Machine learning · Codeforces · … →   │
│ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐                              │
│ │ Sport  │ │ Code   │ │Mountain│ │ Movies │   (cards, tilt on hover)     │
│ └────────┘ └────────┘ └────────┘ └────────┘                              │
│ 03 ─ now   ┌ Currently studying Machine Learning … ┐   counters 2 · 3680  │
├──────────────────────────────────────────────────────────────────────────┤
│ footer: © 2026 · Contact · Privacy · Top                                 │
└──────────────────────────────────────────────────────────────────────────┘
```

### Mobile (360 px, single column)

```
┌──────────────────────────┐
│ AK          [KK|RU|EN] ☰ │
├──────────────────────────┤
│ 01 ─ hello               │
│ ┌──────────────────────┐ │
│ │ hero portrait 3:4    │ │
│ └──────────────────────┘ │
│ Arseniy                  │
│ Kanshin                  │
│ > student_               │
│ intro …                  │
│ [ Journey → ]            │
│ ~~~~ ornament ~~~~       │
│ 02 ─ interests           │
│ ┌──────────────────────┐ │
│ │ Sport                │ │
│ ├──────────────────────┤ │
│ │ Code                 │ │
│ └──────────────────────┘ │
│ footer                   │
└──────────────────────────┘
☰ opens a full-screen panel: page list, theme toggle, Esc / ✕ closes.
```

Interests (desktop): tab bar with a sliding indicator `Sport | Code | Mountains | Movies`,
one panel visible; Code panel contains a text note about problem solving plus the skills radar and weekly donut; Sport panel the
cycling counter (and later the running chart). Journey: vertical line on the left that
draws as you scroll; nodes light up. Private: polaroid grid → lightbox.

## 3. Architecture

Server-rendered multi-page site; PHP renders HTML from JSON; small ES-module JavaScript
enhances it progressively (the site is fully readable with JS disabled).

```
Browser ──HTTPS──► Apache (InfinityFree) ──► page.php
                                               │ require lib/bootstrap.php
                                               │   ├─ config.php (env + site_url, git-ignored)
                                               │   ├─ lib/i18n.php   → i18n/{lang}.json
                                               │   ├─ lib/content.php→ content/*.json
                                               │   └─ lib/security.php (escaping, security headers)
                                               └ partials/head.php, header.php, footer.php
assets/js/main.js (ES modules) → theme, nav, reveal, tabs, charts, palette, form, lightbox
contact form → validation (JS + PHP) → mailto: in the visitor's own email app (no DB)
```

See `docs/diagrams/components.mmd` (component diagram) and
`docs/diagrams/sequence-contact.mmd` (sequence diagram), `docs/diagrams/use-case.mmd`.

### Page / component structure

| Layer | Files | Responsibility |
|---|---|---|
| Pages | `htdocs/*.php` | Declare page id, read content, render sections |
| Partials | `partials/head.php`, `header.php`, `footer.php`, `components.php` | Shared markup, reusable render helpers (section heading, ornament, picture, cards) |
| Libraries | `lib/bootstrap.php`, `i18n.php`, `content.php`, `security.php` | Language, content loading, escaping, security headers |
| Data | `i18n/*.json`, `content/*.json` | All text and data |
| Client | `assets/js/*.js`, `assets/css/*.css` | Progressive enhancement, design tokens, motion |

### Navigation

Header nav lists 8 content pages + Contact; the current page has `aria-current="page"`.
On < 900 px the nav collapses behind a `☰` button (`aria-expanded`, Esc closes, focus
returns to the button). Command palette offers keyboard navigation to every page.

### Language-switching mechanism

1. `lib/i18n.php` resolves the language in order: `?lang=` (kk|ru|en, whitelist) →
   `lang` cookie → `kk` (first visit always opens in Kazakh; owner decision 2026-12-06).
2. When `?lang=` is present, the server sets the `lang` cookie (1 year, `SameSite=Lax`),
   so the choice persists across pages without query strings.
3. The page is rendered with `<html lang="…">`, localised `<title>`, meta description,
   `og:locale` and `<link rel="alternate" hreflang>` for all three languages.
4. The KK/RU/EN pill links to `current-page.php?lang=xx#hash`. JS stores `scrollY` in
   `sessionStorage` before navigation and restores it after load (keeps scroll context),
   and mirrors the choice in `localStorage`.
5. Content strings come from `t('key')`; content items carry `{en, ru, kk}` fields read
   by `L($field)`.

### Storage approach

| Data | Storage | Reason |
|---|---|---|
| UI strings, content, chart data, photo manifest | JSON files in repo | Editable without code, versioned in git, no DB needed for public pages |
| Contact messages | Not stored — the visitor's email app sends them (`mailto:`) | No database, no personal data on the server (D-16) |
| Language / theme preference | Cookie `lang` + `localStorage` (`theme`, `lang`) | No account needed |
| Photos | `assets/img/public/` only (all reviewed, EXIF stripped) | No private area since D-16 |
| Config | `config.php` (git-ignored; only `env`, `site_url` — no secrets) | Different values locally and on the host |

## 4. Design decisions and trade-offs

**D-01 — Server-side rendering with PHP includes (instead of static HTML + JS-injected
partials).**
- *For:* correct `lang`, title and meta in the initial HTML (requirement for metadata in
  3 languages, SEO, screen readers); no layout shift from injected header; works with JS
  disabled; one copy of header/footer.
- *Against:* local preview needs PHP (`php -S`); slightly more server work on free hosting
  (negligible, no DB on public pages).

**D-02 — Hand-written CSS with design tokens (no Tailwind CDN, no CSS framework).**
- *For:* Tailwind's CDN build runs a compiler in the browser (≈ 100 KB+ JS, not intended for
  production) which would break NFR-06; a small token-based stylesheet is faster and fully
  under my control.
- *Against:* more CSS to write and maintain; no utility classes for quick experiments.

**D-03 — Self-hosted fonts and no third-party scripts.**
- *For:* privacy (no visitor IPs sent to Google), stable CSP (`script-src 'self'`), works
  if a CDN is blocked.
- *Against:* we must ship the font files and update them manually.

**D-04 — Inline SVG charts rendered by PHP (radar, donut, mountain illustration), no JS chart code.**
- *For:* no chart library (Chart.js ≈ 200 KB); charts visible without JS; accessible
  `<title>`/`<desc>` and a data table fallback.
- *Against:* custom code for each chart type; fewer interactive features.

**D-05 (withdrawn 2026-12-05) — Codeforces live rating chart.** Owner chose not to publish the handle or any
rating numbers; the site makes no external API calls, which also lets the CSP use `connect-src 'self'`.

**D-06 — Contact form opens a pre-filled e-mail (`mailto:`) instead of storing messages** (revised 2026-12-06;
the first version stored messages in MySQL and needed the owner login to read them).
- *For:* InfinityFree free plan disables `mail()`; no database, no personal data on the server, no spam
  storage, nothing to secure; the visitor sees exactly what is sent.
- *Against:* depends on the visitor having an email app configured (fallback: copy-email button);
  the owner cannot see messages that were prepared but never sent.

## 5. Visual system ("Clean Sky", D-08)

Tokens in `assets/css/tokens.css`. Light: background `#FFFFFF`, alternating sections
`#F5F9FD`, highlighted cards/chips `#EEF5FC`, hairlines `#DCE7F3`, text deep navy `#0F1E33`
(16.8:1), secondary `#4A5B70` (7.0:1), captions `#5F7189` (5.0:1 — the brief's `#7A8AA0` was
3.5:1 and failed AA), accent `#2F6FB0` (5.2:1 on white; white text on it 5.2:1), hover
`#255C94`, selection `#D6E8F9`, decorative glow `#7FB2E5` (never text). Dark "Night Sky":
`#0B1626` / `#0F1D31` / `#12223A`, text `#EAF2FB`, accent `#6FA8E0` with navy text on it
(white would be 2.5:1). Focus ring 2 px accent, 2 px offset. Photos in full colour, radius
16–28 px. Type: Onest 700–800 headings (tight tracking), Inter body 17–18 px / 1.65,
IBM Plex Mono 500 uppercase labels (Manrope and JetBrains Mono were rejected — missing Kazakh
letters). Motion: 250–700 ms, `cubic-bezier(.2,.7,.2,1)`, one dominant animation per
viewport, everything reduced under `prefers-reduced-motion`. Iteration 2 (monochrome,
D-07) is superseded.

## 6. Reused components and licences

| Component | Version | Licence | Use |
|---|---|---|---|
| Manrope (variable) | Fontsource latest (2026-12) | SIL OFL 1.1 | Headings |
| Inter (variable) | Fontsource latest (2026-12) | SIL OFL 1.1 | Body |
| JetBrains Mono | Fontsource latest (2026-12) | SIL OFL 1.1 | Labels, numbers |

No JavaScript or CSS libraries are used. Full list: `docs/third-party.md`.

### D-07 Monochrome theme and Golden Gate hero (2026-12-05)
Owner decision after the first visual review: drop the orange accent for a strict
white-gray palette (§5), show photos in grayscale until hover/view, and use the
Golden Gate photo (reclassified public, see `content-privacy.md` §3a) as the landscape
4:3 Home hero; the studio portrait stays on About. Trade-off: less colour signal for
states, compensated by weight, borders, the black pill and the text of messages.

### D-08 "Clean Sky" palette (2026-12-05)
Owner brief replacing the monochrome theme (D-07): white + light blue, glass header,
blue accent, full-colour photos; two brief colours were adjusted for WCAG AA (§5).

### D-09 Home as an entry point (2026-12-06)
Owner decision after reviewing the Clean Sky prototype: Home = hero + "Next" navigation
cards only (8 cards, icon + one-line description in kk/ru/en, arrow slides on hover; 4/2/1
columns). "Now" moved to Plans, counters to About, interest cards and marquee removed.
3D card tilt and the nav-text scramble were removed as well: tilt fought the CSS hover lift
(both set `transform`, so cards jumped) and the scramble looked broken; replaced by a soft
cursor-following glow inside the card. Trade-off: fewer flourishes, but no duplicated
content, a shorter first page and calmer motion.

### D-10 Mountain charts from real heights only (2026-12-06)
Interests → Mountains: public summit photo (badge "3680 m"), list of climbed summits and the Talgar goal
from `content/peaks.json`, and three pure-SVG charts rendered in PHP (`partials/components.php`):
**skyline** (silhouette height ∝ altitude, snow caps, rise one by one, clipped at the baseline;
goal dashed; hover/focus shows name + height; each summit is keyboard-focusable), **altitude ladder**
(0–5000 m, a dot climbs to 3680 m) and **progress ring** (3680 / 4979 m = 74 %). Each SVG has
`<title>/<desc>`; the skyline also carries a visually hidden data table. Animations start when the
chart enters the viewport (`reveal.js` adds `.in`); under reduced motion and without JS the final
state is shown. A height marked TODO_VERIFY is never drawn and the item is hidden in production.
Replaces the earlier schematic "peak illustration". Rejected: a GPS/elevation-profile chart — no real
track data exists, and inventing one would be a false claim (R-P03).

### D-11 Projects & Activities on one page (2026-12-06)
Owner decision: one page instead of two thin ones. Layout (desktop; one column at 360 px):
```
┌ 01 — projects & activities ─ H1 "Projects & Activities" ─ lead ───────────┐
│ 02 — projects                                                             │
│ ┌ card: 01 PremiumDrive · course · 2–3 lines · tech chips ───────────────┐ │
│ │ [Code on GitHub ↗]  [Details ⌄]                                        │ │
│ │ ▼ features from the code · Browser → Frontend → Backend API → Database │ │
│ └────────────────────────────────────────────────────────────────────────┘ │
│ card 02 ML Batch Prediction (Details: animated pipeline)                   │
│ card 03 Student-performance ML project (Details: three model icons)        │
│ 03 — how ML works: 6 steps (data → features → split → training/loss →      │
│      evaluation → prediction) light up in turn; mini classifier (scatter)  │
│ 04 — activities: timeline (olympiads, hackathons)                          │
└───────────────────────────────────────────────────────────────────────────┘
```
* **Facts only from code:** both public repositories were cloned and read (2026-12-06); descriptions,
  tech chips and diagrams list only what is in the code (e.g. PremiumDrive: Angular 21 + Django REST
  Framework + Simple JWT + SQLite; the unrouted "compare" page is not mentioned). The binary
  `model.joblib` was not loaded (it is a pickle from the internet); "Random Forest" comes from the
  repository README. No metrics anywhere: none exist in the batch repo, the team project's are TODO_VERIFY.
* No project photos (removed from the page, `photos.json` and `assets/img/public/`). This website is
  not listed as a project.
* **Details** use a CSS `grid-template-rows: 0fr → 1fr` transition (smooth height without measuring in JS);
  collapsed content gets `visibility: hidden` after the transition so it is out of the tab order.
  Rendered open on the server, so they work without JS; `projects.php#<id>` opens that project.
* **"How a model learns"** sits on this page (next to the ML projects) instead of Subjects → ML, so all
  ML visuals live in one place. The classifier is a real nearest-centroid computation on 36 generated toy
  points (fixed seed, labelled "toy data"); regions are computed by half-plane clipping in `projects.js`.
  Shapes (circle / square / triangle) differ per class, not only colour.
* Reduced motion: no loops; every diagram is shown in its final state, steps all lit, model trained.

### D-12 About & Journey on one page (2026-12-06)
Owner decision: the short About page and the three-item Journey page become one page.
```
┌ 01 — about ─ H1 "About & Journey" ───────────────┬ Quick facts card ───────┐
│ p1 Almaty, Gymnasium No. 73                       │ city · uni · programme  │
│ p2 ML, AI and data science first (as Home hero)   │ school · focus          │
│ (p3 about sport removed, owner 2026-12-06)        │ In numbers 2 · 3 · 11    │
├ 02 — journey ─ H2 "My journey" ───────────────────┴─────────────────────────┤
│ ●─ 2013–2024 Gymnasium No. 73 … UNT, KBTU          [portrait 3:4, r 20px]    │
│ │                                                   "Me in 11th grade"  🔍   │
│ ●─ 2024 — now KBTU, favourite subjects → Subjects                            │
│ ●─ Next  ML / AI / data science, Talgar 4979 m, half marathon → Plans        │
└──────────────────────────────────────────────────────────────────────────────┘
Mobile (≤ 700 px): one column, the photo goes under the school text (max 260 px).
```
* The big portrait left the intro; the same photo now illustrates the school node ("Me in 11th grade"),
  in full colour, radius 20 px. It slides in with its node (`reveal.js` adds `.in`); a click opens the
  shared lightbox (`partials/lightbox.php`, used by the About timeline; prev/next hidden when the page
  has one photo). Reduced motion: shown in place, no slide.
* The rail draws itself on scroll and nodes light up (existing `.timeline` logic, now on `about.php`).
* UNT is mentioned without a score (grades are never published).

### D-13 Interests → Travel: globe (2026-12-06)
Fifth tab "Travel / Путешествия / Саяхат". Layout: heading + count chips ("7 places · 5 countries ·
3 continents", recomputed from `content/travel.json` with real plural forms); globe (left, 7/12) and a
destination card (right, 5/12; below the globe ≤ 900 px) with prev/next; the city chips sit above the
globe (one row that scrolls horizontally ≤ 700 px). Revision 2026-12-06 (owner): the "All travel photos" grid
was removed — instead ONE card shows the selected city: large photo (full colour, radius 20 px, caption),
city/country and 2–3 lines of text; San Francisco (Twin Peaks + Golden Gate) and Altai (hills + sculpture)
have a small 2-photo switcher (`aria-pressed` thumbnails). Cards and photos are stacked in one grid cell and
cross-fade + slide (`.active` / `.on`; inactive cards are `inert`); New York is selected on load. Arrow keys on
a chip switch cities and move focus; the globe rotates to the city and the plane flies there.
* **Globe:** canvas, `d3.geoOrthographic`, Natural Earth 110m land, graticule, soft edge glow; colours from
  tokens (`--globe-ocean #EEF5FC`, `--globe-land #CFE0F3`, dark variants), re-read on theme change.
  Almaty pulses; great-circle arcs (`d3.geoInterpolate`) draw one by one while an original SVG plane flies
  at the tip, rotated along the projected path direction; the view follows the plane. Then a slow spin;
  pointer/touch drag rotates (`touch-action: none` on the canvas only), hover pauses, tap/click picks the
  nearest visible place. Picking a place (list, arrows, globe) shows its card and re-flies its arc.
* **Why canvas + d3-geo, not hand-written SVG:** correct spherical clipping and great circles for ~10 KB of
  maths we would otherwise re-implement; canvas redraws 60 fps cheaply. Cost: first JS libraries on the
  site — self-hosted, ISC, loaded lazily (only when the globe nears the viewport), ≈ 26 KB gzip JS total.
* **Accessibility:** the canvas is `aria-hidden` (decorative); the button list (`aria-pressed`), the card
  (`aria-live="polite"`) and prev/next buttons give the same information by keyboard / screen reader.
* **Performance:** draws only while on screen (IntersectionObserver) and the browser tab is visible;
  DPR capped at 2.
* **Reduced motion:** no spin, no flight, no pulse: a static globe centred on Almaty with all arcs drawn;
  drag still works (user-initiated).
* Privacy: city-level coordinates only, no dates/addresses; arcs are illustrative, not real flight routes.

### D-14 Movies as typographic posters (2026-12-06)
Official posters are copyrighted, so each of the top-3 films gets an own-design CSS "poster": big rank
number 01–03, year, title in caps, one-line reason, "Letterboxd ↗", inner hairline frame. Palettes per
film: Little Miss Sunshine — sunny yellow gradient with burnt-orange accent; Benjamin Button — deep black
with soft gold; Sound of Metal — maroon to charcoal with off-white. Hover/focus: lift + slight tilt
(perspective) and a thin perforated "film strip" slides in along the bottom. Each card is a link to the
film's Letterboxd page (new tab, `rel="noopener noreferrer"`). Reduced motion: no lift/tilt, strip shown
without sliding. A "My films on Letterboxd" button (and a Contact link) appears once the profile URL exists.


### D-15 Subjects: one small illustration per subject (2026-12-06)
Each subject row is a card: text on the left, a ~320×200 inline SVG on the right (below the text,
max 260 px, on mobile). Own designs in the blue accent palette, decorative only (`aria-hidden`; the text
describes the subject). ML: two classes of points appear, a dashed decision line rotates into place,
a loss curve draws downward. OOP: Vehicle → Car/Bike boxes assemble, inheritance arrows draw, members
appear. Algorithms: 8 bars bubble-sorted step by step by `subjects.js` (compared pair highlighted,
swap = slide), then the bars fade and a binary search tree grows node by node. Linear algebra: grid and
basis vectors i, j transform by A = R(20°)·shear(0.4) ≈ [[.94 .04] [.34 1.08]] and back, matrix shown
beside. Web: `<h1>Hello</h1>` is typed, a request/response dot travels Browser ↔ Server, the page renders.
Competitive programming: generic terminal, Test 1…5 get check marks, "Accepted · 0.12 s".
CSS keyframe loops are paused until the row is in view (IntersectionObserver) and pause again out of
view; hover speeds the row up ×1.3 (`playbackRate`) and turns the card border blue. Reduced motion or
no JS: static final frame of every illustration.

### D-16 Authentication removed (2026-12-06)
Owner decision: login, logout, the private gallery (`gallery.php`, `private_store/`), sessions, CSRF tokens,
login rate limiting and the MySQL database were deleted. Authentication is optional in the assignment, and
"cosmetic login pages without real access control receive no credit" — the real one worked, but it protected
only three photos whose reviewed public versions were already on the site.
- *For:* much smaller attack surface (no passwords, hashes, sessions or stored visitor data); deployment is just
  uploading files (no DB import, no secrets); fewer things to test and explain.
- *Against:* no place for truly private photos any more; the course's optional authentication criterion is
  not demonstrated. Old URLs answer 404; security headers are unchanged.
