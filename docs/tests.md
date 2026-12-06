# Test plan and execution log

Result values: **PASS / FAIL / PENDING** (not yet executed). Never mark PASS without running the test.
Automated = script in `tools/`; Manual = performed in a browser; Deployed = on the public HTTPS URL.

| ID | Type | Area | Steps | Expected | Covers | Result | Evidence / date |
|---|---|---|---|---|---|---|---|
| T-01 | Automated | i18n completeness | `python3 tools/check_i18n.py` | exit 0, every key in kk/ru/en | AC-17, NFR-07 | PASS | 2026-12-06: 186 UI keys + 71 content fields, exit 0 (after Clean Sky keys added) |
| T-02 | Automated | Links & assets | `python3 tools/check_links.py` | exit 0, no broken local refs | NFR-07 | PASS | 2026-12-06: 39 references, exit 0 |
| T-03 | Manual | Navigation | Open every page from the menu on desktop | 9 pages open, `aria-current` correct, no 404 | AC-03, NFR-02 | PENDING | |
| T-04 | Manual | Language switching | On `journey.php` scroll halfway, click ENG, then open Contact | Same page in English at same scroll; Contact also English; `<html lang>` = en | AC-02 | PENDING | |
| T-05 | Manual | Kazakh/Cyrillic rendering | Open `?lang=kk`; check ә ғ қ ң ө ұ ү һ і in headings, body, mono labels | No tofu/fallback glyph boxes | AC-01, NFR-03 | PENDING | |
| T-06 | Manual | Responsive | DevTools at 360, 768, 1280 px on all pages | No horizontal scroll, no overlap; menu usable | AC-03, NFR-01 | PENDING | |
| T-07 | Manual | Forms: validation | Submit contact form empty / bad email | Per-field errors in current language, shake, nothing stored | AC-04 | PENDING | |
| T-08 | Manual | Forms: success + spam | Valid submit; then submit with honeypot filled; then without CSRF | Row stored once; honeypot and CSRF-less not stored | AC-05, AC-06 | PENDING | |
| T-09 | Manual | Email obfuscation | View page source; press Copy email | Address absent from source; toast shown; clipboard has address | AC-07 | PENDING | |
| T-10 | Manual | Auth: gate | Logged out: open `/private.php`, `/gallery.php?id=…` | Redirect to login; 403 | AC-08, AC-09 | PENDING | |
| T-11 | Manual | Direct private-file access | Request `/private_store/<file>.jpg` logged out and logged in | 403 both times | AC-09, T5 | PENDING | |
| T-12 | Manual | Auth: login/logout + lockout | Right login; logout; 5 wrong attempts then right password | Session ID changes; after logout gate closes; lockout refuses with generic message | AC-10, AC-11, AC-12 | PENDING | |
| T-13 | Manual | Accessibility | Keyboard-only tour; skip link; tabs with arrow keys; Lighthouse a11y | Visible focus, skip link first, tabs work, Lighthouse ≥ 95 | AC-13, NFR-03 | PENDING | |
| T-14 | Manual | Reduced motion | Enable OS "reduce motion"; reload | No reveal/marquee/tilt; all content visible | AC-14 | PENDING | |
| T-15 | Manual | No external requests | Open Interests → Code with devtools Network tab | No request leaves the site origin; Codeforces only mentioned in text, no link | NFR-04 | PENDING | |
| T-16 | Manual | Content from JSON | Add test item to `activities.json`; item with TODO_FILL | Test item shown; TODO item hidden in production | AC-16 | PENDING | |
| T-17 | Manual | Error handling | Break DB credentials in config temporarily; submit contact, open login | Friendly message, no stack trace | NFR-09 | PENDING | |
| T-18 | Manual | Browser compatibility | Chrome, Firefox, Safari (desktop), iOS Safari or Android Chrome | Layout, theme toggle, language switch work | NFR-08 | PENDING | |
| T-19 | Automated/Manual | Performance | Lighthouse mobile on Home (local and deployed) | Performance ≥ 90, CLS < 0.1 | NFR-06 | PENDING | |
| T-20 | Deployed | Launch checks | On the public HTTPS URL: HTTP→HTTPS redirect, every language, every page, assets, form, login, gallery 403 | All pass in a real browser | NFR-05, all | PENDING | |
| T-21 | Manual | Security headers | `curl -sI https://…` (or browser devtools) | CSP, nosniff, HSTS, frame-ancestors present | NFR-05 | PENDING | |
| T-22 | Automated | PHP output sweep | `tools/sweep_pages.sh http://localhost:8000` (11 URLs × kk/ru/en × anonymous / session cookie / logged in, plus `private.php` when logged in) | No `Deprecated`/`Warning`/`Notice`/`Fatal` text in any HTML response | NFR-09, D-001 | PASS | 2026-12-06: 102/102 responses clean on PHP 8.3.37 (Docker `site-dev`) and PHP 8.4.28 (Docker `site-84`), commit e00d570. Before the fix: 27 FAIL (every page except contact/login once an `ak_sid` cookie existed) |
| T-23 | Automated | Access control (curl) | Logged out and logged in: `private.php`, `gallery.php` (valid id, `../../config`, now-public id), `/private_store/*`, `/lib/*`, `/config.php`, `/content/*` | 303 to login; gallery 403 logged out, 200 `image/webp` logged in, 404 for unknown / non-private ids; protected folders 403 in both states | AC-08, AC-09, T5 | PASS | 2026-12-06, PHP 8.4: all codes as expected (direct `/private_store/…webp` 403 also when logged in) |
| T-24 | Automated | Contact form server side (curl) | POST invalid fields (HTML and JSON), bad CSRF, valid message | 3 field errors in the page language, `{"errors":{name,email,message}}`; `{"errors":{"csrf":1}}`; `{"ok":true}`; no PHP warnings | AC-04, AC-05 (server part) | PASS | 2026-12-06, PHP 8.4. Browser part (shake, toast, honeypot) still in T-07/T-08. Test row deleted from the local DB afterwards |
| T-25 | Manual (headless Chrome) | Header fit + typed line | Screenshot `about.php`/Home in en/ru/kk at 1280 and 1440 px; read `<html class>` | No nav item wraps; en inline, ru/kk inline without the name next to "AK" (`nav-tight`), burger only below 1280 px; role line shows whole phrase + caret | NFR-01, AC-03 | PASS | 2026-12-06. Limitation: headless Chrome on macOS cannot go below 500 px, so 360/768 stay in T-06 (DevTools) |

| T-26 | Automated + headless Chrome | Mountains tab and charts | `check_i18n.py`, `check_links.py`, `tools/sweep_pages.sh`; screenshots of `interests.php#mountains` (en/kk, light + dark, 1280 px) and `plans.php`; production filter run in PHP with `env=production` | Photo public with "3680 m" badge; skyline heights proportional (Kumbel ≈ 3200 < Big Almaty 3680 < Talgar 4979 dashed "Goal"); ladder dot at 3680; ring 74 % (3680/4979); Chimbulak (TODO_VERIFY) never drawn and absent in production; Plans card links to `interests.php#mountains` | FR-05, FR-07, NFR-03 | PASS | 2026-12-06: checks exit 0; sweep 102/102 clean (PHP 8.3 and 8.4); production list = big-almaty, kumbel, talgar. Found and fixed during the run: D-010, D-011 |
| T-27 | Manual | Mountains charts: interaction + motion | In a real browser: open Mountains tab, watch the silhouettes rise one by one, the dot climb and the ring fill; Tab to each silhouette (name + height appears); repeat with OS "reduce motion" | Animations play once when scrolled into view; focus visible on each summit; with reduced motion the final state is shown immediately | NFR-03 | PENDING | Headless screenshots only show the final state |
| T-28 | Automated (curl) | Photo reclassification | Logged out: `/assets/img/public/big-almaty-peak-3680-960.webp`; logged in: `gallery.php?id=big-almaty-peak-3680` | 200 public file; gallery returns 404 for the now-public id (served only as a static public image) | NFR-05 | PASS | 2026-12-06 |

## Manual user testing with another person (required)
| Tester (initials only) | Date | Device/browser | Tasks given | Observations / defects | Fixed? |
|---|---|---|---|---|---|
| TODO_FILL | | | 1) find the education page in Russian, 2) switch to Kazakh, 3) send a message, 4) find the PremiumDrive project link | | |

## Defect log
| ID | Found by (test) | Description | Severity | Fix (commit) | Re-test |
|---|---|---|---|---|---|
| D-001 | T-22 (owner report, PHP 8.4) | Every page printed "Session ini settings cannot be changed after headers have already been sent" (security.php:44–55) once the browser had an `ak_sid` cookie: `header.php` → `is_logged_in()` → `session_boot()` ran after `head.php` had output HTML. Not caused by deprecated `session.sid_length`/`sid_bits_per_character` — the code never set them (checked with grep) | High (warnings visible; in production the session would not resume, so login/logout state broke) | Session resumed in `page_start()` before output + `ob_start()`; `display_startup_errors` off outside dev (e00d570) | T-22 PASS on 8.3 and 8.4 |
| D-002 | Sweep 2026-12-05 | `contact.php` started the session inside `csrf_field()` after output → no session cookie, so the CSRF check would fail for every real visitor | High | `session_boot()` right after `page_start()` (e00d570) | T-24 PASS |
| D-003 | Owner report | Header nav wrapped ("Обо мне" on two lines) in ru/kk | Medium | `white-space: nowrap`, tighter padding; name next to "AK" hidden, then burger below 1280 px or when links do not fit (measured in `ui.js`, initial class set before first paint in `theme-init.js`) (e00d570) | T-25 PASS |
| D-004 | Owner report | Hero typed line looked broken mid-word ("Велоси"), line height jumped, pause too short | Low | Height reserved by stacking all phrases invisibly in one grid cell; 2 s pause on the full phrase; caret; first phrase shown statically under reduced motion (e00d570) | T-25 PASS; reduced motion still to check in T-14 |
| D-005 | Sweep 2026-12-05 | Local Docker `php -S` kept serving an old copy of an edited file until the container restarted | Low (dev only) | Workaround: `docker restart site-dev` after edits; not a site defect | – |
| D-006 | Sweep 2026-12-06 | Clean Sky redesign unfinished: About/Journey/Subjects/Interests/Projects/Contact/Login/Private still use old markup (facts list without dividers, no subject icons, no floating labels, no masonry); card cursor-glow JS missing | Medium | Open — next iteration | PENDING |
| D-007 | Sweep 2026-12-06 | `--text-3 #7A8AA0` from the Clean Sky brief is 3.5:1 on white (fails AA); white on dark accent `#6FA8E0` is 2.5:1 | Medium (a11y) | Darkened to `#5F7189` (5.0:1); dark theme uses navy text on the accent (7.2:1) (e00d570) | Contrast computed; Lighthouse pending (T-13) |
| D-008 | Owner report 2026-12-06 | Hovering Home cards ("About me", "Interests") looked jumpy and too fast: JS 3D tilt and the CSS hover lift both set `transform`; nav links also "scrambled" their letters for ~0.3 s | Medium (UX) | Tilt and nav scramble removed; cards keep the 400 ms CSS lift + cursor-following glow via `--mx/--my` (design D-09) | Headless check; owner to confirm in a real browser |
| D-009 | Screenshot review 2026-12-06 | Home "Next" cards: arrows at different heights — `a.card { display:block }` overrode `.next-card { display:flex }` (higher specificity) | Low | Selector `a.next-card`; hero bottom padding reduced | Screenshots 1280 / 900 px PASS |
| D-010 | T-26 (`check_i18n.py`) | Chimbulak entry had empty `note` strings → reported as missing kk/ru/en | Low | `note` removed for that entry; template checks `!empty($p['note'])` | T-01 PASS |
| D-011 | T-26 (screenshots, `check_links.py`) | Skyline v1: left mountain cut by the edge, axis labels over the slopes, text scaled too large; ladder note "my highest point" outside the SVG on the left; `url(#sky-g)` in CSS flagged as a missing file | Medium | viewBox 900 wide with a 64 px axis gutter, slot-based widths, clipPath from the axis; note placed above the best summit's label; gradient set as an SVG attribute | Screenshots PASS, T-02 PASS |

