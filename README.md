# Arseniy Kanshin — personal website (TSIS #01)

Trilingual (Қазақша / Русский / English) personal website built for the KBTU course
**Software Engineering — TSIS #01 "Vibe-Coded Personal Website"** through a documented AI-assisted
workflow (requirements → design → code → tests → review → launch).

Stack: PHP 8 (server-rendered) · vanilla ES modules · hand-written CSS · JSON content. **No database, no
login** (authentication descoped 2026-12-06, see `docs/design.md` D-16); the contact form validates input and
opens the visitor's own email app (`mailto:`). No build step, no third-party scripts or fonts.

## Run locally
```bash
cp htdocs/config.example.php htdocs/config.php
# edit config.php: 'env' => 'dev', 'site_url' => 'http://localhost:8000'
# (brew could not build PHP on this Mac — Homebrew Tier 3 — so Docker is used)
./tools/serve.sh     # local PHP if installed, otherwise Docker image php:8.3-cli; mirrors .htaccess rules
```
Open http://localhost:8000 (`?lang=kk|ru|en`). In `env=dev`, items with TODO_FILL are shown with a dashed outline.

## Content
- UI text: `htdocs/i18n/{kk,ru,en}.json`. Content: `htdocs/content/*.json` (`{"en":…,"ru":…,"kk":…}` fields).
- Items containing `TODO_FILL`/`TODO_VERIFY` are hidden in production.
- Photos: put the file into `photos-incoming/`, then
  `python3 tools/make_images.py photos-incoming/x.jpg my-id` (needs `pip install pillow`; WebP + JPG, srcset
  widths, EXIF stripped), and fill caption/alt/author in `htdocs/content/photos.json`. Every photo on the site is
  public, so review it first (blur bystanders).

## Checks
```bash
python3 tools/check_i18n.py     # every key in kk, ru, en
python3 tools/check_links.py    # local links, assets, modules
tools/sweep_pages.sh [http://localhost:8000]   # every page × 3 langs, no PHP notices, removed auth URLs 404 (must exit 0)
```

## Deploy to InfinityFree (free hosting, free HTTPS subdomain — do not buy anything)
1. Sign up at https://infinityfree.com → **Create Account** → choose a free subdomain
   (e.g. `yourname.free.nf` / `yourname.freedev.app`) and finish creating the hosting account.
2. Copy `htdocs/config.example.php` to `config.php` on your computer and set `site_url` to your https URL
   (`env` stays `production`). No database and no secrets are needed.
3. **SSL Certificates** (dash) → request a free certificate for the subdomain; wait until active.
4. **File Manager** (or FTP) → open `htdocs` on the server (delete the default `index2.html`) → upload the
   **contents** of local `htdocs/` (including hidden `.htaccess` files and `config.php`).
   Tip: *Upload & Unzip* a zip of the folder. That is the whole deployment — just files.
5. Visit `https://yourname.free.nf/` → check each language, every page, the contact form (opens your email
   app) and that `/login.php` answers 404. The first request may show InfinityFree's anti-bot JavaScript page:
   this is normal in a browser.
6. Tag the release: `git tag v1.0`; fill `04_Demo.txt`.

Known free-plan limits: no outgoing e-mail (hence the `mailto:` form), anti-bot page for non-browsers,
occasional downtime.

## Docs
`docs/requirements.md` · `content-privacy.md` · `design.md` · `diagrams/*.mmd` · `security.md` · `tests.md` ·
`traceability.md` · `third-party.md` · `ai-log.md` · `reflection-notes.md`.

## Licence
Code: MIT (see LICENSE). Content (texts, photos) © Arseniy Kanshin, all rights reserved; the portrait is
© its photographer. Fonts: SIL OFL 1.1.
