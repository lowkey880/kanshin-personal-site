# Security and threat model

**Scope change 2026-12-06 (owner decision, D-16).** Authentication was optional in the assignment and has been
removed together with the private gallery, sessions, CSRF tokens, login rate limiting and the MySQL database.
Reasons: smaller attack surface (no passwords, password hashes, session cookies, stored messages or private files
that could leak) and no private content remains on the site. The site is now a read-only, server-rendered
PHP site plus one stateless form. The earlier threats T1–T5, T8 and T12 (brute force, user enumeration, session
theft/fixation, CSRF, direct access to private photos, SQL injection, personal data in the database) no longer
apply because the code paths they attacked do not exist; the old URLs `login.php`, `logout.php`, `private.php`,
`gallery.php` and `private_store/` answer 404 (checked by `tools/sweep_pages.sh`).

## Assets
| ID | Asset | Why it matters |
|---|---|---|
| A1 | Published content and photos (some with blurred bystanders) | Owner and third-party privacy; must stay truthful |
| A2 | Source repository and deployment (`htdocs/` on InfinityFree) | Site integrity / defacement |
| A3 | Owner's accounts (InfinityFree, e-mail, GitHub) | Whoever controls them controls the site |
| A4 | Visitors who use the contact form | Their name / email / message must not be leaked or stored |
| A5 | Availability | Course submission, reputation |

## Actors
Anonymous visitor · curious/malicious visitor (scanner, bot, spammer) · owner · hosting provider (out of scope).
Not in scope: nation-state attackers, compromise of the InfinityFree platform itself.

## Threats and mitigations (STRIDE-style)
| ID | Threat | Mitigation | Implemented in |
|---|---|---|---|
| T6 | Leak via public repo / backups | `.gitignore` for `config.php` and `photos-incoming/` (raw photos with EXIF / unblurred originals); `config.example.php` holds no secrets (none are needed any more) | `.gitignore` |
| T7 | Info leak through content JSON / PHP sources | `Require all denied` in `content/`, `i18n/`, `lib/`, `partials/`; `config.php` denied; errors logged, not displayed | `.htaccess` files, `bootstrap.php` |
| T9 | XSS | Every dynamic value escaped with `e()`; CSP `script-src 'self'` (no inline scripts); `X-Content-Type-Options: nosniff`; form input is never echoed unescaped | all pages |
| T10 | Clickjacking | `frame-ancestors 'none'`, `X-Frame-Options: DENY` | `send_security_headers()` |
| T11 | Contact-form abuse (spam, header injection, oversized input) | Honeypot; length limits (name 2–80, email ≤ 254 + `FILTER_VALIDATE_EMAIL`, message 10–2000) checked in JS **and** on the server; the server sends no mail and stores nothing — it only builds a `mailto:` link with `rawurlencode`, so there is nothing to spam or inject into | `contact.php`, `assets/js/form.js` |
| T13 | Downgrade / MITM | HTTPS redirect, HSTS | `.htaccess`, headers |
| T14 | Email scraping | Address assembled in JS from a reversed string, not present in the HTML (no-JS visitors see it only after a valid form submission) | `components.php`, `ui.js`, `contact.php` |
| T15 | Metadata leak from photos (EXIF/GPS) | Re-encode strips metadata (verified: empty EXIF) | `tools/make_images.py` |
| T16 | Third-party code / tracking | No CDN, analytics or external fonts; self-hosted d3-geo family with licences; CSP `default-src 'self'`, `connect-src 'self'` | `security.php`, `check_links.py` |
| T17 | Referrer leaks to external links | `Referrer-Policy: strict-origin-when-cross-origin`; external links `rel="noopener noreferrer"` | headers, templates |

Security headers kept on every page: `Content-Security-Policy` (incl. `frame-ancestors 'none'`, `form-action 'self'`,
`object-src 'none'`), `X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options`, `Permissions-Policy`,
`Cross-Origin-Opener-Policy`, `Strict-Transport-Security` over HTTPS.

## Residual risks (accepted)
- Anyone can copy published photos — only photos the owner is comfortable publishing are on the site.
- Free hosting: no WAF, possible downtime, anti-bot JS challenge for non-browser clients.
- The contact form depends on the visitor having an email app; fallback is the copy-email button.
- Kazakh translation not yet reviewed by a native speaker (misleading text risk, see R-02).

## Operational checklist
Unique strong passwords + 2FA for InfinityFree, e-mail and GitHub · nothing secret is uploaded or committed ·
keep the source in git (remote + tag) as the backup.
