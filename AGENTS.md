# AGENTS.md — instructions for AI coding assistants

## Scope
Trilingual (kk / ru / en) personal website of Arseniy Kanshin for KBTU course
"Software Engineering — TSIS #01". Hosted on InfinityFree (free plan, HTTPS subdomain).
Requirements: `docs/requirements.md` (FR-/NFR-/US-/AC- IDs). The official assignment PDF
overrides everything.

## Hard rules
1. **Never invent facts about the owner.** Only use content from `docs/ai/02-owner-answers.md`.
   Unknown → `TODO_FILL` / `TODO_VERIFY` (hidden in production by `lib/content.php`).
2. **Privacy:** never publish phone, address, birth date, grades, documents, IDs, teammates' names.
3. **Never commit** `htdocs/config.php` or `photos-incoming/`.
4. No build step, no Node on the server, no CDN/third-party scripts or fonts (CSP is `'self'`).
5. All user-facing text lives in `htdocs/i18n/{kk,ru,en}.json` or `htdocs/content/*.json`
   with `{en, ru, kk}` fields. Every key must exist in all three languages.

## Stack and layout
PHP 8 (server-rendered) + vanilla ES modules + hand-written CSS + JSON content. No database, no login
(descoped 2026-12-06, design D-16). `htdocs/` = exactly what is uploaded. `lib/` bootstrap, i18n, content, security.
`partials/` head/header/footer/components. `assets/{css,js,fonts,svg,img}`. `tools/` local scripts.

## Commands
```
php -S localhost:8000 -t htdocs          # run locally (copy config.example.php → config.php first)
python3 tools/check_i18n.py              # all keys in kk/ru/en (must exit 0)
python3 tools/check_links.py             # internal links / assets / ids (must exit 0)
tools/sweep_pages.sh [http://localhost:8000]   # every page × 3 langs, no PHP notices, removed auth URLs 404 (must exit 0)
python3 tools/make_images.py <src> <id>   # resize, WebP+JPG, strip EXIF (all photos are public)
```

## Conventions
- Escape every dynamic value with `e()`. Validate all form input on the server too (contact form: same rules as `form.js`).
- Do not reintroduce a database, sessions or login without a new owner decision (D-16).
- Motion only via CSS/IntersectionObserver; always respect `prefers-reduced-motion`.
- Semantic HTML, one `<h1>` per page, visible focus, alt text from `photos.json`.
- Small commits, message format `type: summary` (feat, fix, docs, test, chore).

## Acceptance criteria (summary — details in docs/requirements.md)
Works at 360/768/1280 px; kk/ru/en complete; language switch keeps page; first visit opens in kk + light theme;
removed auth URLs return 404; no console errors; `check_i18n.py` and `check_links.py` pass.
