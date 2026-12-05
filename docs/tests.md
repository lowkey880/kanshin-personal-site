# Test plan and execution log

Result values: **PASS / FAIL / PENDING** (not yet executed). Never mark PASS without running the test.
Automated = script in `tools/`; Manual = performed in a browser; Deployed = on the public HTTPS URL.

| ID | Type | Area | Steps | Expected | Covers | Result | Evidence / date |
|---|---|---|---|---|---|---|---|
| T-01 | Automated | i18n completeness | `python3 tools/check_i18n.py` | exit 0, every key in kk/ru/en | AC-17, NFR-07 | PENDING | |
| T-02 | Automated | Links & assets | `python3 tools/check_links.py` | exit 0, no broken local refs | NFR-07 | PENDING | |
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

## Manual user testing with another person (required)
| Tester (initials only) | Date | Device/browser | Tasks given | Observations / defects | Fixed? |
|---|---|---|---|---|---|
| TODO_FILL | | | 1) find the education page in Russian, 2) switch to Kazakh, 3) send a message, 4) find the PremiumDrive project link | | |

## Defect log
| ID | Found by (test) | Description | Severity | Fix (commit) | Re-test |
|---|---|---|---|---|---|
