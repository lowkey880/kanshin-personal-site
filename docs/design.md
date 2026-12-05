# Software design

## 1. Sitemap

```mermaid
flowchart TD
  H[Home /index.php] --> A[About]
  H --> J[Journey — education timeline]
  H --> S[Subjects]
  H --> I[Interests — Sport / Code / Mountains / Movies]
  H --> P[Projects]
  H --> AC[Activities & achievements]
  H --> PL[Plans]
  H --> C[Contact + privacy statement]
  C -. footer link .-> L[Login]
  L --> PR[Private — gallery, messages]
  PR --> G[(gallery.php — image endpoint)]
  PR --> LO[Logout]
```

Every page carries the same header (logo, navigation, KK/RU/EN switch, theme toggle,
command-palette button) and footer (contact link, privacy note, login link).

## 2. Low-fidelity wireframes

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
│ footer: © 2026 · Contact · Privacy · Login                               │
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
                                               │   ├─ config.php (secrets, git-ignored)
                                               │   ├─ lib/i18n.php   → i18n/{lang}.json
                                               │   ├─ lib/content.php→ content/*.json
                                               │   ├─ lib/auth.php   → lib/db.php (PDO → MySQL)
                                               │   └─ lib/security.php (headers, CSRF)
                                               └ partials/head.php, header.php, footer.php
assets/js/main.js (ES modules) → theme, nav, reveal, tabs, charts, palette, form, lightbox
gallery.php → session check → private_store/<file> (deny-all .htaccess)
```

See `docs/diagrams/components.mmd` (component diagram) and
`docs/diagrams/sequence-login-gallery.mmd` (sequence diagram), `docs/diagrams/use-case.mmd`.

### Page / component structure

| Layer | Files | Responsibility |
|---|---|---|
| Pages | `htdocs/*.php` | Declare page id, read content, render sections |
| Partials | `partials/head.php`, `header.php`, `footer.php`, `components.php` | Shared markup, reusable render helpers (section heading, ornament, picture, cards) |
| Libraries | `lib/bootstrap.php`, `i18n.php`, `content.php`, `db.php`, `auth.php`, `security.php`, `charts.php` | Language, content loading, DB, sessions, CSRF, rate limit, SVG chart rendering |
| Data | `i18n/*.json`, `content/*.json` | All text and data |
| Client | `assets/js/*.js`, `assets/css/*.css` | Progressive enhancement, design tokens, motion |

### Navigation

Header nav lists 8 content pages + Contact; the current page has `aria-current="page"`.
On < 900 px the nav collapses behind a `☰` button (`aria-expanded`, Esc closes, focus
returns to the button). Command palette offers keyboard navigation to every page.

### Language-switching mechanism

1. `lib/i18n.php` resolves the language in order: `?lang=` (kk|ru|en, whitelist) →
   `lang` cookie → `Accept-Language` header → `en`.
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
| Users, login attempts, contact messages | MySQL (InfinityFree), PDO | Needs server-side integrity and secrecy |
| Language / theme preference | Cookie `lang` + `localStorage` (`theme`, `lang`) | No account needed |
| Session | PHP session (server files) + `HttpOnly` cookie | Standard, no JWT complexity |
| Private photos | `private_store/` with deny-all `.htaccess`, served by `gallery.php` | Access control enforced on every request |
| Secrets | `config.php` (git-ignored) | Never in repo |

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

**D-06 — Contact messages stored in MySQL instead of e-mail.**
- *For:* InfinityFree free plan disables `mail()`; no third-party mail API keys needed.
- *Against:* the owner must log in to read messages; no instant notification.

## 5. Visual system ("Quiet Gallery")

Strict monochrome "white-gray" palette (owner decision 2026-12-05, D-07, replaces the
earlier orange accent `#FF5A1F`). Only neutral grays: `#FFFFFF` surface, `#F5F5F4`
background, `#E7E7E5` lines, `#A3A3A0` borders/decoration (never body text), `#525250`
secondary and muted text (≈7.3:1 on `#F5F5F4`), `#111111` text. Accent = near-black `#111`
(active language pill, section numbers, nav dot, active tab, buttons on hover); focus ring
= 3 px solid `#111` outline with a white halo. Dark theme: background `#111`, text and
accent near-white `#F5F5F4`, muted `#A3A3A0` (≈7.6:1), focus ring white with a black halo.
Errors and notices use weight, thicker or dashed borders and text instead of red/green.
Photos are grayscale by default (CSS `filter`) and fade to colour (700 ms) on hover/focus
on pointer devices, or while ≥ 50 % in view on touch devices (`reveal.js`
IntersectionObserver); under `prefers-reduced-motion` the change is instant.
Type: Onest (headings), Inter (body), IBM Plex Mono (labels/numbers) — all with
`cyrillic-ext` subsets covering Kazakh letters ә ғ қ ң ө ұ ү һ і. Motion: one dominant
animation per viewport, 200–700 ms, `cubic-bezier(.2,.7,.2,1)`; disabled under
`prefers-reduced-motion`.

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
