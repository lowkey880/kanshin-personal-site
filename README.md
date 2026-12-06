# Arseniy Kanshin — personal website (TSIS #01)

Trilingual (Қазақша / Русский / English) personal website built for the KBTU course
**Software Engineering — TSIS #01 "Vibe-Coded Personal Website"** through a documented AI-assisted
workflow (requirements → design → code → tests → review → launch).

Stack: PHP 8 (server-rendered) · vanilla ES modules · hand-written CSS · MySQL (PDO) only for login and
the contact form. No build step, no third-party scripts or fonts.

## Run locally
```bash
cp htdocs/config.example.php htdocs/config.php
# edit config.php: env 'dev', db dsn 'sqlite:' . __DIR__ . '/../.local/site.sqlite'  (mkdir .local), pepper
# (brew could not build PHP on this Mac — Homebrew Tier 3 — so Docker is used)
./tools/serve.sh     # local PHP if installed, otherwise Docker image php:8.3-cli; mirrors .htaccess rules
```
Open http://localhost:8000 (`?lang=kk|ru|en`). In `env=dev`, items with TODO_FILL are shown with a dashed outline.

Create a local test account:
```bash
php tools/hash_password.php        # prints a hash
sqlite3 .local/site.sqlite "INSERT INTO users(username,pass_hash,role,created_at) VALUES('owner','<hash>','owner',strftime('%s','now'))"
```

## Content
- UI text: `htdocs/i18n/{kk,ru,en}.json`. Content: `htdocs/content/*.json` (`{"en":…,"ru":…,"kk":…}` fields).
- Items containing `TODO_FILL`/`TODO_VERIFY` are hidden in production.
- Photos: put the file into `photos-incoming/`, then
  `python3 tools/make_images.py photos-incoming/x.jpg my-id public|private` (needs `pip install pillow`),
  and fill caption/alt/author in `htdocs/content/photos.json`. Private files go to `htdocs/private_store/` (git-ignored).

## Checks
```bash
python3 tools/check_i18n.py     # every key in kk, ru, en
python3 tools/check_links.py    # local links, assets, modules
tools/sweep_pages.sh [http://localhost:8000]   # every page × 3 langs × 3 session states, no PHP notices (must exit 0)
```

## Deploy to InfinityFree (free hosting, free HTTPS subdomain — do not buy anything)
1. Sign up at https://infinityfree.com → **Create Account** → choose a free subdomain
   (e.g. `yourname.free.nf` / `yourname.freedev.app`) and finish creating the hosting account.
2. In the control panel open **MySQL Databases** → create a database; note host (`sqlXXX.infinityfree.com`),
   DB name, user (`if0_…`) and password.
3. Open **phpMyAdmin** → select the DB → **Import** `sql/setup.sql`. Generate password hashes locally
   (`php tools/hash_password.php`) and run the two `INSERT INTO users …` statements from the bottom of that file.
4. Copy `htdocs/config.example.php` to `config.php` on your computer, fill it in (`site_url` = your https URL,
   DB credentials, a random `pepper`: `php -r "echo bin2hex(random_bytes(32));"`).
5. **SSL Certificates** (dash) → request a free certificate for the subdomain; wait until active.
6. **File Manager** (or FTP) → open `htdocs` on the server (delete the default `index2.html`) → upload the
   **contents** of local `htdocs/` (including hidden `.htaccess` files, `config.php`, and your private photos
   into `private_store/`). Tip: *Upload & Unzip* a zip of the folder.
7. Visit `https://yourname.free.nf/` → check each language, login, gallery (403 when logged out), contact form.
   The first request may show InfinityFree's anti-bot JavaScript page: this is normal in a browser.
8. Tag the release: `git tag v1.0`; fill `04_Demo.txt`.

Known free-plan limits: no outgoing e-mail (messages are stored in the DB), anti-bot page for non-browsers,
occasional downtime.

## Docs
`docs/requirements.md` · `content-privacy.md` · `design.md` · `diagrams/*.mmd` · `security.md` · `tests.md` ·
`traceability.md` · `third-party.md` · `ai-log.md` · `reflection-notes.md`.

## Licence
Code: MIT (see LICENSE). Content (texts, photos) © Arseniy Kanshin, all rights reserved; the portrait is
© its photographer. Fonts: SIL OFL 1.1.
