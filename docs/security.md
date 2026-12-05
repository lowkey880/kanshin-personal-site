# Security and threat model

## Assets
| ID | Asset | Why it matters |
|---|---|---|
| A1 | Private photos (incl. bystanders in one photo) | Owner privacy, third-party privacy |
| A2 | Owner/viewer accounts and password hashes | Gate to A1 and to messages |
| A3 | Contact messages (visitor names, emails, text) | Visitors' personal data |
| A4 | `config.php` (DB password, pepper) | Full DB access |
| A5 | Site integrity / availability | Course submission, reputation |

## Actors
Anonymous visitor · curious/malicious visitor (scanner, bot, spammer) · invited viewer (trusted but may share or
screenshot) · owner · hosting provider (out of scope). Not in scope: nation-state attackers, compromise of the
InfinityFree platform itself.

## Threats and mitigations (STRIDE-style)
| ID | Threat | Mitigation | Implemented in |
|---|---|---|---|
| T1 | Guess/brute-force passwords | Argon2id/bcrypt; limit 5 failures/15 min per IP hash and 10 per username hash; lockout also refuses correct passwords; one generic error | `lib/auth.php` |
| T2 | User enumeration | Same message and `password_verify` on a dummy hash for unknown users | `attempt_login()` |
| T3 | Session theft / fixation | `HttpOnly`, `Secure`, `SameSite=Strict`, strict mode, `session_regenerate_id(true)` on login, idle 30 min / absolute 8 h timeouts, destroyed on logout | `lib/security.php`, `lib/auth.php` |
| T4 | CSRF on login/contact | Per-session random token, `hash_equals`, `SameSite=Strict` | `csrf_*()` |
| T5 | Direct URL access to private photos | `private_store/` has `Require all denied`; images only via `gallery.php` which re-checks the session; id/width/format whitelisted against manifest; `realpath` prefix check | `gallery.php` |
| T6 | Leak via public repo / backups | `.gitignore` for config, private photos, incoming photos; `config.example.php` only | `.gitignore` |
| T7 | Info leak through content JSON / PHP sources | `Require all denied` in `content/`, `i18n/`, `lib/`, `partials/`; `config.php` denied; errors logged, not displayed | `.htaccess` files, `bootstrap.php` |
| T8 | SQL injection | PDO prepared statements, emulation off | `lib/db.php`, all queries |
| T9 | XSS | Output escaped with `e()`; CSP `script-src 'self'` (no inline scripts); `X-Content-Type-Options`; no user content rendered as HTML (`nl2br(e())` only) | all pages |
| T10 | Clickjacking | `frame-ancestors 'none'`, `X-Frame-Options: DENY` | `send_security_headers()` |
| T11 | Contact-form spam | Honeypot, CSRF, 3 messages / 10 min per IP hash, length limits | `contact.php` |
| T12 | Personal data in logs/DB | IP stored only as HMAC with secret pepper; messages deletable on request | `ip_hash()` |
| T13 | Downgrade / MITM | HTTPS redirect, HSTS | `.htaccess`, headers |
| T14 | Email scraping | Address assembled in JS from a reversed string, not present in HTML | `components.php`, `ui.js` |
| T15 | Metadata leak from photos (EXIF/GPS) | Re-encode strips metadata (verified: empty EXIF) | `tools/make_images.py` |

## Residual risks (accepted)
- An invited viewer can screenshot or share private photos.
- Free hosting: no WAF, shared IPs (IP-based limits may affect users behind the same NAT), possible downtime.
- Password reset by e-mail is not offered (no outgoing mail on the free plan); the owner resets hashes manually.
- Logout by GET (only ends the caller's own session).
- Without 2FA on the site login; compensated by strong unique passwords and lockout.

## Operational checklist
Unique strong passwords + 2FA for InfinityFree, e-mail and GitHub · demo viewer password is throw-away and
rotated after grading · delete test accounts after the course · keep an offline backup of the source and DB dump.
