# Requirements baseline and Agile plan — TSIS #01 Personal Website

Owner: Arseniy Kanshin (KBTU, Computing and Software Engineering, 3rd year)
Status: baseline v1.0 (2026-12-05). IDs are stable: they are referenced from
`docs/traceability.md`, `docs/tests.md` and commit messages.

## 1. Context

| Item | Definition |
|---|---|
| Product | Trilingual (kk / ru / en) personal website presenting education, subjects, interests, projects & activities (one page), plans and contact. |
| Target audience | (1) Course teacher and teaching assistants (grading); (2) classmates and KBTU community; (3) future internship recruiters / ML-team leads; (4) ~~invited friends and family (private area)~~ — descoped 2026-12-06 with the login. |
| User goals | Teacher: verify required content and engineering evidence quickly in any of the three languages. Recruiter: understand who I am, what I study and what I built in < 1 minute. Classmate: find my Codeforces profile and contact me. ~~Invited viewer: see private photos securely~~ (descoped 2026-12-06). |
| Scope (in) | 7 public pages, language switcher, light/dark theme, animations, SVG charts, contact form that opens a pre-filled email (no database), JSON content, docs and tests. Authentication and the private gallery were descoped on 2026-12-06 (see FR-10/FR-11). |
| Exclusions (out) | Login / accounts / private area (descoped 2026-12-06), database, blog/CMS admin UI, comments, analytics/trackers, newsletter, user self-registration, password reset by email (InfinityFree free plan has no `mail()`), payment, any paid hosting or domain. |
| Constraints | InfinityFree free hosting (Apache + PHP 8, no SSH, no Node, no outgoing mail, anti-bot JS challenge for non-browser clients); no build step; deadline 2026-12-06 23:59; individual work; truthful content only. |

## 2. Risks

| ID | Risk | Likelihood | Impact | Mitigation |
|---|---|---|---|---|
| R-01 | Deadline (≈ 26 h from start) | High | High | Prioritised backlog; deploy early; animations last. |
| R-02 | Inaccurate Kazakh translation | Medium | Medium | Native-speaker review; uncertain keys listed in `_todo_review`. |
| R-03 | Private photos leak (direct URL, public repo) | – | – | Closed 2026-12-06: no private photos on the server or in git; unblurred originals deleted; every published photo reviewed (bystanders blurred). |
| R-04 | InfinityFree limits (no mail, anti-bot page, downtime) | High | Medium | Contact form opens the visitor's email app (`mailto:`), nothing depends on server mail or a database; manual deployed checks in a real browser; source backed up in git. |
| R-05 | AI-generated fabricated claims | Medium | High | Content only from owner's answers; unknowns stay `TODO_FILL` and are hidden. |
| R-06 | (withdrawn) Codeforces API dependency | – | – | Removed by owner decision; no external API calls remain (CSP `connect-src 'self'`). |

## 3. Functional requirements

| ID | Requirement | Priority |
|---|---|---|
| FR-01 | Home page shows a short introduction, the hero photo (Golden Gate, owner decision 2026-12-05), a clearly visible language selector and navigation cards (icon + one-line description) to every public page, Interests included (iteration 3, 2026-12-06). | Must |
| FR-02 | Every page offers switching between Kazakh, Russian and English; the switch keeps the current page and scroll position and the choice is remembered (cookie + localStorage; `?lang=`; first visit always opens in Kazakh). | Must |
| FR-03 | "About & Journey" page (`about.php`): intro (2 paragraphs, ML/AI/data science first; sport paragraph removed by owner 2026-12-06), Quick facts, "In numbers" counters, then a vertical timeline that draws itself on scroll: Gymnasium No. 73 (Almaty, 2013–2024; UNT without score; portrait "Me in 11th grade" with lightbox) → KBTU, Computing and Software Engineering, 3rd year (favourite subjects, link to Subjects) → next (ML/AI/data science, Talgar Peak, next half marathon; link to Plans). Old `journey.php` redirects (301) to `about.php#journey`. | Must |
| FR-04 | Subjects page lists favourite completed/ongoing KBTU subjects with an honest 1–2 line description each; each row (card) carries a small decorative looping SVG illustration of the subject (aria-hidden; plays only in view; static under reduced motion). | Must |
| FR-05 | Interests page groups hobbies in tabs (Sport / Code / Mountains / Movies / Travel); the Code tab states that the owner solves problems on Codeforces (no link, no rating, no numbers) and shows self-assessed skills and weekly-time charts labelled as drafts. Travel tab: animated orthographic globe (arcs from Almaty, plane, drag to rotate) with an equivalent button list, a destination card and a photo gallery with lightbox; counts recomputed from data. | Must |
| FR-06 | "Projects & Activities" page (`projects.php`) lists projects with course, a short description, tech chips, a GitHub link when public and an expandable "Details" section; descriptions match the real code; no project photos; this website is not listed as a project. | Must |
| FR-07 | The same page lists extracurricular activities as a timeline (Almaty school mathematics olympiads, hackathons — participation only, names hidden until filled) without grades or diplomas; old `activities.php` redirects (301) to `projects.php#activities`. Includes an accessible animated "How a model learns" scheme and a toy classifier. | Must |
| FR-08 | Plans page describes future study and career plans. | Must |
| FR-09 | Contact page offers a form (name, email, message) with client- and server-side validation in the current language and a honeypot; on success the visitor's own email app opens with a pre-filled message to the owner (`mailto:`), nothing is stored on the server; plus a copy-email button and a short privacy statement. (CSRF token and DB storage removed 2026-12-06: the form no longer changes server state.) | Must |
| FR-10 | ~~The owner and invited viewers can log in and log out; there is no public registration.~~ **Descoped 2026-12-06** (owner decision): authentication is optional in the assignment, removing it shrinks the attack surface (no passwords, sessions, database or private files to protect) and no private content remains on the site. | Descoped |
| FR-11 | ~~A Private page shows private photos (served only through `gallery.php` after a session check) and, for the owner, received contact messages.~~ Descoped together with FR-10; old URLs `login.php`, `logout.php`, `private.php`, `gallery.php` answer 404. | Descoped |
| FR-12 | Visitors can toggle light/dark theme; the choice persists across pages and visits; first visit always opens in the light theme. | Should |
| FR-13 | A command palette (`/` or `Ctrl/⌘+K`) lets visitors jump to pages and switch language or theme. | Could |
| FR-14 | Content (texts, lists, photos, chart data) is stored in JSON files; an item containing `TODO_FILL` or `TODO_VERIFY` is hidden on the live site. | Must |

## 4. Non-functional requirements

| ID | Category | Requirement (measurable) |
|---|---|---|
| NFR-01 | Responsiveness | No horizontal scrolling and no overlapping elements at 360, 768 and 1280 px widths; touch targets ≥ 44 × 44 px on mobile. |
| NFR-02 | Usability | Every public page reachable from every other page in ≤ 2 interactions; language switcher visible in the header of every page; consistent terminology across languages. |
| NFR-03 | Accessibility | WCAG 2.1 AA: text contrast ≥ 4.5:1, skip link, visible focus, keyboard operability of all controls, alt text on every image, `prefers-reduced-motion` disables non-essential motion; Lighthouse Accessibility ≥ 95. |
| NFR-04 | Privacy | No phone number, address, birth date, grades/GPA, documents or IDs published; teammates' names omitted; no third-party trackers, fonts or CDNs (all assets self-hosted); no private photos are stored on the server; bystanders in published photos are blurred. |
| NFR-05 | Security | HTTPS only (redirect + HSTS); every dynamic value escaped; server-side validation of all form input; no database, sessions or stored credentials (auth descoped 2026-12-06); security headers (CSP, `X-Content-Type-Options`, `Referrer-Policy`, `frame-ancestors 'none'`); secrets only in git-ignored `config.php`. |
| NFR-06 | Performance | Lighthouse Performance ≥ 90 (mobile) on the Home page; CLS < 0.1 (explicit image dimensions / `aspect-ratio`); JS total < 60 KB uncompressed; images in WebP with JPG fallback and `srcset`; lazy-loading for all images except the hero. |
| NFR-07 | Maintainability | No build step; shared header/footer via PHP includes; UI strings in `i18n/{kk,ru,en}.json`; content in `content/*.json`; `tools/check_i18n.py` passes with 0 missing keys; documented conventions in `AGENTS.md`. |
| NFR-08 | Compatibility | Works in current Chrome, Firefox, Safari, Edge and on iOS Safari / Android Chrome; content remains readable with JavaScript disabled. |
| NFR-09 | Dependability | Graceful failure: unexpected errors show a friendly message instead of a stack trace; source backed up in git (remote + tagged release). |

## 5. User stories and acceptance criteria

**US-01** — As the teacher, I want to read the student's education details in my preferred language, so that I can check the required content.
- **AC-01** Given I open `/about.php?lang=kk` (old `/journey.php` redirects there), when the page loads, then `<html lang="kk">`, the `<title>` and the meta description are in Kazakh and the timeline shows Gymnasium No. 73 (2013–2024) and KBTU — Computing and Software Engineering, 3rd year.
- **AC-02** Given I am on any page in Russian scrolled halfway down, when I choose EN in the header, then the same page opens in English at the same scroll position, and the next page I open is also in English.

**US-02** — As a visitor on a phone, I want a compact navigation, so that I can reach every section with one thumb.
- **AC-03** Given a 360 px wide screen, when I open the menu, then all public pages are listed, the menu is operable by touch and keyboard (Esc closes it) and the page never scrolls horizontally.

**US-03** — As a recruiter or classmate, I want to contact the student without exposing my data unnecessarily, so that I can start a conversation.
- **AC-04** Given the contact form with an empty name or invalid email, when I submit, then each invalid field shows an error in the current language, the field shakes (unless reduced motion), and no email is prepared (the same rules are checked on the server for visitors without JavaScript).
- **AC-05** Given a valid form, when I submit, then my email app opens with a message to the owner pre-filled (subject with my name, body with my message and email), a success hint appears in the current language, and nothing is stored on the server.
- **AC-06** Given a bot fills the hidden honeypot field, when the form is submitted, then no email is prepared (the server answers `ok` with no `mailto`).
- **AC-07** Given the contact page, when I press "Copy email", then the email is copied and a toast confirms it; the email does not appear as plain text in the HTML source.

**US-04 (descoped 2026-12-06)** — As the owner, I want my private photos to be visible only to people I invited, so that my privacy and that of bystanders is protected.
- ~~AC-08~~ descoped with US-04: ~~Given I am not logged in, when I open `/private.php`, then I am redirected to `/login.php`.~~
- ~~AC-09~~ descoped with US-04: ~~Given I am not logged in, when I request `/gallery.php?id=…` or any file under `/private_store/`, then the server answers 403 (no image bytes are sent).~~
- ~~AC-10~~ descoped with US-04: ~~Given 5 failed logins from my IP within 15 minutes, when I try again (even with the right password), then the attempt is refused with the same generic message.~~

**US-05 (descoped 2026-12-06)** — As an invited viewer, I want to log in and browse the private gallery, so that I can see personal photos.
- ~~AC-11~~ descoped with US-05: ~~Given valid credentials, when I log in, then the session ID changes, I land on the Private page and photo captions are shown in the current language.~~
- ~~AC-12~~ descoped with US-05: ~~Given I am logged in, when I press "Log out", then the session is destroyed and `/private.php` redirects to the login page again.~~

**US-06** — As a keyboard or screen-reader user, I want accessible navigation and controls, so that I can use the site without a mouse.
- **AC-13** Given any page, when I press Tab once, then a visible "Skip to content" link receives focus; all interactive elements show a visible focus ring; the Interests tabs work with arrow keys.
- **AC-14** Given my OS has "reduce motion" enabled, when I load any page, then no reveal, parallax, marquee or tilt animation runs and all content is visible immediately.

**US-09** — As a recruiter or classmate, I want to see the owner's projects with links to the real code, so that I can judge his skills.
- **AC-18** Given the Projects & Activities page, when I press "Details" on a project, then the panel expands smoothly, `aria-expanded` becomes `true`, and "Code on GitHub" opens the repository in a new tab with `rel="noopener noreferrer"`.

**US-10** — As a Kazakh-speaking visitor opening the site for the first time, I want it to start in Kazakh with a light, readable theme, so that I do not have to change settings first.
- **AC-19** Given I have no `lang` cookie, when I open any page (whatever my browser language is), then it is rendered with `<html lang="kk">`; after I pick RU or EN that choice is remembered.
- **AC-20** Given I have never toggled the theme, when I open the site (even with OS dark mode), then the light theme is shown; after I toggle it the choice persists.

**US-07 (withdrawn 2026-12-05)** — Codeforces rating chart. Owner decision: no Codeforces handle, link, API call or numbers are published; the site only says that the owner solves problems on Codeforces. ID kept for traceability.
- ~~AC-15~~ withdrawn together with US-07.

**US-08** — As the owner, I want to add or change content without touching code, so that the site grows with me.
- **AC-16** Given I add an item with `en`, `ru` and `kk` texts to a `content/*.json` file, when I reload the page, then it appears; given an item contains `TODO_FILL`, then it is not rendered on the live site.
- **AC-17** Given a key is missing in one language file, when I run `python3 tools/check_i18n.py`, then the script lists the key and exits with a non-zero code.

## 6. Prioritised backlog

| # | Item | Stories / reqs | Priority | Iteration |
|---|---|---|---|---|
| B-01 | Skeleton, partials, i18n engine, theme, layout grid | FR-02, FR-12, NFR-07 | Must | I1 |
| B-02 | Home (hero + "Next" cards, iteration 3) + all public content pages from JSON | FR-01, FR-03–FR-08, FR-14 | Must | I1–I2 |
| B-03 | kk/ru/en texts + i18n checker | FR-02, NFR-07, US-08 | Must | I1–I2 |
| B-04 | Responsive + accessibility pass | NFR-01, NFR-03, US-02, US-06 | Must | I2 |
| B-05 | Contact form (validation + mailto; DB storage removed 2026-12-06) | FR-09, US-03 | Must | I3 |
| B-06 | ~~Auth, private page, gallery endpoint~~ — built in I3, removed 2026-12-06 (descoped) | FR-10, FR-11, US-04, US-05 | Descoped | I3 / removed I4 |
| B-07 | Animations (reveal, timeline, tabs, preloader, ornament) | NFR-03 (reduced motion) | Should | I2 |
| B-08 | SVG charts (radar, donut, mountain illustration); Codeforces chart withdrawn | FR-05 | Should | I2 |
| B-09 | Command palette, easter egg, magnetic buttons, card cursor glow (tilt and nav scramble removed 2026-12-06, D-09) | FR-13 | Could | I2 |
| B-10 | Tests, traceability, agentic review, fixes | NFR-all | Must | I4 |
| B-11 | Deploy to InfinityFree, deployed checks, tag v1.0 | NFR-05, NFR-09 | Must | I5 |
| B-12 | Running chart in Interests → Sport (data from owner) | FR-05 | Could | last (after data) |
| B-13 | Merge Projects + Activities into one page; repo-based descriptions; Details with diagrams; "How a model learns" + toy classifier; activities timeline; 301 from old URL | FR-06, FR-07, NFR-03 | Must | I4 (2026-12-06) |
| B-14 | Merge About + Journey into one page; p2 rewritten ML-first; portrait moved to the school node with lightbox; 301 from old URL | FR-03, NFR-03 | Must | I4 (2026-12-06) |
| B-15 | Interests → Travel: globe (d3-geo, self-hosted), destination list/card, gallery, 8 public travel photos | FR-05, NFR-03, NFR-06 | Should | I4 (2026-12-06) |
| B-16 | Subjects: animated illustration per subject row (own inline SVG + CSS, ~1.4 KB JS gzip) | FR-04, NFR-03 | Could | I4 (2026-12-06) |
| B-17 | Remove authentication, private gallery and database; contact form → validation + mailto; old auth URLs 404 | FR-09, FR-10, FR-11, NFR-05 | Must | I4 (2026-12-06) |

Iterations (time-boxed, 2026-12-05 → 2026-12-06): **I1** skeleton + i18n + layout + theme; **I2** content pages + animations + charts; **I3** auth + private gallery + contact (auth and gallery removed again in I4, 2026-12-06); **I4** tests + accessibility + security review; **I5** deployment and launch evidence.

## 7. Change log per teacher supervision checkpoint

Record here what the teacher said and what changed. Do not invent feedback.

| Checkpoint | Date | Teacher feedback | Changes made |
|---|---|---|---|
| CP-01 Requirements approval | TODO_FILL | TODO_FILL | Owner decisions 2026-12-05: Codeforces handle/link/chart dropped (US-07/AC-15 withdrawn); PremiumDrive link published; film years confirmed; running chart postponed to last iteration (B-12) until real data exists; gym chart removed (no data); teammates' names omitted from the ML project; hackathon names pending. |
| CP-02 Design approval | TODO_FILL | TODO_FILL | Owner decision 2026-12-05: PHP includes for shared header/footer and server-side language rendering (instead of JS-injected partials) — see `docs/design.md` D-01. |
| CP-03 Prototype review | TODO_FILL | TODO_FILL | Owner decision 2026-12-05 after the first local preview: strict monochrome theme (orange accent removed), grayscale photos with colour on hover/in view, Golden Gate photo reclassified public and used as the Home hero (FR-01 wording updated); see `docs/design.md` D-07 and `docs/content-privacy.md` §3a. |
| CP-04 Quality review | TODO_FILL | TODO_FILL | Design iteration 3, owner decision 2026-12-06 (`docs/design.md` D-09): Home reduced to hero + "Next" cards (8 pages, icon + one-line description, 4/2/1 columns); "Now" moved to Plans, "In numbers" counters to About; interests cards and marquee removed from Home; card tilt and nav text scramble removed (jerky motion reported by the owner). Bug sweep D-001…D-007 recorded in `docs/tests.md`. Owner decision 2026-12-06 (D-11, B-13): Projects and Activities merged into "Projects & Activities"; `activities.php` → 301; project photos removed; this website removed from the project list; cycling and Big Almaty Peak removed from Activities (they live in Interests). Owner decision 2026-12-06 (D-12, B-14): About and Journey merged into "About & Journey"; `journey.php` → 301; big portrait removed from the intro and attached to the school node ("Me in 11th grade"); Home "Next" has 6 cards. Owner decision 2026-12-06 (D-13, B-15): new Interests → Travel tab with a globe; 8 travel photos published (Istanbul blurred by the owner); Altai = Russian Altai (corrected from Ust-Kamenogorsk); first JS libraries added (d3-geo family, self-hosted). Owner decision 2026-12-06 (D-16, B-17): authentication, private gallery, sessions, CSRF, rate limiting and the MySQL database removed (optional feature; smaller attack surface; no private content left); contact form now opens a pre-filled `mailto:`; first visit opens in Kazakh with the light theme. |
| CP-05 Launch review | TODO_FILL | TODO_FILL | TODO_FILL |
