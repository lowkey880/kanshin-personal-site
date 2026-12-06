# Requirements traceability

Chain: requirement → acceptance criterion → design element → code → test → result.
Results are copied from `docs/tests.md`; PENDING = not yet executed.

| Requirement | AC | Design (docs/design.md) | Code | Test | Result |
|---|---|---|---|---|---|
| FR-03, US-01 | AC-01 | §3 language switch, D-01 | `lib/i18n.php`, `partials/head.php`, `about.php` | T-04, T-05 | PENDING |
| FR-02, US-01 | AC-02 | §3 language switch | `lib/i18n.php`, `assets/js/ui.js` | T-04 | PENDING |
| NFR-01, NFR-02, US-02 | AC-03 | §2 wireframes | `partials/header.php`, `base.css`, `ui.js` | T-03, T-06 | PENDING |
| FR-09, US-03 | AC-04 | D-06 | `contact.php`, `assets/js/form.js` | T-07 | PENDING |
| FR-09, US-03 | AC-05 | D-06 (revised), `diagrams/sequence-contact.mmd` | `contact.php` (`handle_contact` → mailto), `assets/js/form.js` | T-08, T-24 | PASS (curl) / PENDING (browser) |
| FR-09, NFR-05 | AC-06 | security T11 | `contact.php` + `form.js` honeypot | T-08, T-24 | PASS (curl) |
| FR-09, NFR-04 | AC-07 | §security T14 | `components.php`, `ui.js` | T-09 | PENDING |
| FR-11 (descoped) | ~~AC-08~~ | D-16 | removed; `/private.php` → 404 | T-54 | PASS (descoped, URL 404) |
| FR-11 (descoped) | ~~AC-09~~ | D-16 | `gallery.php`, `private_store/` deleted → 404 | T-54 | PASS (descoped, URL 404) |
| FR-10 (descoped) | ~~AC-10~~ | D-16 | `lib/auth.php` deleted | – | DESCOPED |
| FR-10 (descoped) | ~~AC-11~~ | D-16 | `login.php` deleted → 404 | T-54 | PASS (descoped, URL 404) |
| FR-10 (descoped) | ~~AC-12~~ | D-16 | `logout.php` deleted → 404 | T-54 | PASS (descoped, URL 404) |
| NFR-03, US-06 | AC-13 | §5 visual system | `head.php`, `base.css`, `tabs.js` | T-13 | PENDING |
| NFR-03, US-06 | AC-14 | §5 motion | `motion.css`, `fx.js` | T-14 | PENDING |
| NFR-04 | (AC-15 withdrawn) | D-05 withdrawn | `security.php` CSP `connect-src 'self'` | T-15 | PENDING |
| FR-14, US-08 | AC-16 | §3 storage | `lib/content.php` | T-16 | PENDING |
| NFR-07, US-08 | AC-17 | §3 | `tools/check_i18n.py` | T-01 | PENDING |
| NFR-06 | – | D-02, D-03 | all assets | T-19 | PENDING |
| NFR-08 | – | – | all | T-18 | PENDING |
| NFR-09 | – | – | `bootstrap.php` | T-17 | PENDING |
| FR-06, US-09 | AC-18 | D-11 | `projects.php`, `assets/js/projects.js` | T-35 | PENDING |
| FR-02, US-10 | AC-19 | §3 language switch | `lib/i18n.php` (`detect_lang` → kk) | T-53 | PASS (curl) |
| FR-12, US-10 | AC-20 | §5 | `assets/js/theme-init.js` | T-53 | PENDING (manual) |
| FR-05, NFR-03, NFR-04, NFR-06 | AC-13, AC-14 | D-13 | `interests.php` (Travel panel), `assets/js/travel.js`, `assets/vendor/*`, `content/travel.json`, `content/photos.json`, `lib/i18n.php` (`plural()`), `tools/check_links.py`, `tools/check_i18n.py` | T-40…T-46 | PASS (T-41…T-43 PENDING) |
| FR-03, NFR-03 | AC-01 | §1 sitemap, D-12 | `about.php`, `journey.php` (301), `partials/lightbox.php`, `assets/js/lightbox.js`, `content/timeline.json`, `content/photos.json` | T-37, T-38, T-39 | PASS (T-39 PENDING) |
| FR-06, FR-07, NFR-03 | – | §1 sitemap, D-11 | `projects.php`, `activities.php` (301), `partials/components.php` (diagrams, `ml_steps`, `ml_scatter`), `assets/js/projects.js`, `content/projects.json`, `content/activities.json` | T-32…T-36 | PASS (T-35 PENDING) |
| FR-01, FR-04…FR-08, FR-12, FR-13 | (covered by T-03, T-06, T-20 smoke checks) | §1 sitemap | pages, `palette.js`, `ui.js` | T-03, T-20 | PENDING |

## Change notes

| Date | Change | Requirements affected | Design | Code | Tests |
|---|---|---|---|---|---|
| 2026-12-05 | Monochrome theme (accent `#FF5A1F` → `#111` / `#F5F5F4`), focus ring black/white with halo, red/green states replaced by weight/borders | NFR-03 (contrast, visible focus) | D-07, §5 | `assets/css/tokens.css`, `base.css`, `components.css`, `motion.css`, `assets/svg/favicon.svg`, `partials/components.php` (donut series `--c1..--c4`) | T-13 (re-run contrast check) |
| 2026-12-05 | Grayscale photos → colour on hover/focus or in view; instant under reduced motion | NFR-03 | D-07, §5 | `components.css`, `assets/js/reveal.js` | T-14 |
| 2026-12-05 | Golden Gate photo reclassified private → public, used as Home hero; portrait stays on About | FR-01, NFR-05 (privacy), NFR-06 (srcset/WebP) | D-07; `content-privacy.md` §3a | `index.php`, `content/photos.json`, `private_store/photos.private.json` (git-ignored), `assets/img/public/san-francisco-golden-gate-*` | T-10/T-11 (remaining private photos still 403), T-19 |
| 2026-12-06 | Mountains: public summit photo, peaks list, skyline / altitude ladder / progress-ring SVG charts, Talgar goal on Plans | FR-05, FR-07, NFR-03 (title/desc + hidden table, reduced motion), NFR-05 (photo reclassification) | D-10; `content-privacy.md` §3a | `interests.php`, `plans.php`, `content/peaks.json`, `partials/components.php`, `components.css` | T-26, T-27 |
| 2026-12-06 | Projects and Activities merged into "Projects & Activities" (`projects.php`); `activities.php` → 301 `projects.php#activities`; nav/Home/palette updated; project photos removed; this site no longer listed as a project; descriptions rewritten from the repos' code; Details with architecture / pipeline / model diagrams; "How a model learns" steps + toy nearest-centroid classifier; activities as a timeline | FR-06, FR-07, NFR-03, NFR-05 (privacy: images removed) | D-11, §1 sitemap | `projects.php`, `activities.php`, `components.php`, `projects.js`, `components.css`, `motion.css`, `photos.json` | T-32…T-36 |
| 2026-12-06 | About and Journey merged into "About & Journey" (`about.php`); `journey.php` → 301 `about.php#journey`; nav/Home/palette updated; p2 ML-first; portrait moved to the school node with caption and lightbox; alt texts updated | FR-03, NFR-01, NFR-03 | D-12, §1 sitemap | `about.php`, `journey.php`, `lightbox.php`, `lightbox.js`, `components.css`, `timeline.json`, `photos.json`, i18n | T-37…T-39 |
| 2026-12-06 | Interests → Travel tab: globe (d3-geo family self-hosted), destination list/card, gallery; 8 travel photos public (Istanbul blurred by owner); plural helper; check_links: vendor + external-URL checks; check_i18n: plural forms | FR-05, NFR-03, NFR-04, NFR-06 | D-13 | `interests.php`, `travel.js`, `assets/vendor/`, `travel.json`, `photos.json`, `tokens.css`, `components.css`, `motion.css`, `i18n.php`, tools | T-40…T-45 |
| 2026-12-06 | Travel: gallery grid removed; one card per city with large photo, 2–3 lines of text, 2-photo switcher (SF, Altai), cross-fade; chips above the globe, horizontal scroll on mobile, arrow keys | FR-05, NFR-01, NFR-03 | D-13 | `interests.php`, `travel.js`, `components.css`, `motion.css`, `travel.json`, i18n | T-40, T-46 |
| 2026-12-06 | Movies: typographic poster cards (own CSS, no posters/stills/logos) linking to Letterboxd; Letterboxd profile button + Contact link (hidden until URL is given); film icon | FR-05, NFR-03, NFR-04 | D-14 | `interests.php`, `contact.php`, `components.php`, `components.css`, `motion.css`, `movies.json`, `social.json`, i18n | T-47, T-48 |
| 2026-12-06 | Subjects: each row is a card with a small looping SVG illustration (ML, OOP, ADS sort→tree, LA matrix, Web, CP tests); plays only in view, faster on hover, static final frame with reduced motion | FR-04, NFR-01, NFR-03 | D-15 | `subjects.php`, `components.php`, `components.css`, `motion.css`, `subjects.js`, `main.js`, i18n | T-49, T-50, T-51 |
| 2026-12-06 | About: KBTU main building photo on the KBTU timeline node (lightbox; photos keep their own aspect ratio). Plans: "Run the Almaty Marathon" goal card linking to Interests → Sport | FR-03, FR-08 | D-12 | `about.php`, `plans.php`, `components.css`, `timeline.json`, `photos.json`, i18n | T-52 |
| 2026-12-06 | Authentication, private gallery, sessions, CSRF, rate limiting and MySQL removed (D-16); contact form → validation + `mailto:`; old auth URLs 404; first visit kk + light theme | FR-09, FR-10/FR-11 descoped, NFR-04, NFR-05, US-10 | D-06 (revised), D-16 | `contact.php`, `form.js`, `lib/bootstrap.php`, `lib/security.php`, `lib/content.php`, `partials/header.php`, `footer.php`, `head.php`, `i18n.php`, `theme-init.js`, CSS, i18n; deleted `login.php`, `logout.php`, `private.php`, `gallery.php`, `lib/auth.php`, `lib/db.php`, `sql/setup.sql`, `tools/hash_password.php`, `private_store/` | T-08, T-22, T-23, T-24, T-53, T-54, T-55 |
