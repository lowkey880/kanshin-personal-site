# Reflection notes (raw material for the 400–600 word reflection)

- First prompt vs launch: TODO (fill after launch)
- Decisions that changed: PHP includes instead of JS partials; Tailwind CDN rejected; fonts swapped for Kazakh coverage;
  Codeforces chart planned, then dropped by the owner (the handle returned "not found" from the public API; the owner chose to publish no handle or numbers).
- What I verified myself: TODO
- Why I removed authentication (2026-12-06): the login, private gallery and database worked (Argon2/bcrypt,
  CSRF, rate limiting, 403 on private files), but by the end every private photo already had a reviewed public
  version, so the login protected nothing new. Authentication is optional in the brief; keeping it meant
  passwords, sessions, a MySQL database, stored visitor messages and demo credentials to secure, test and
  explain. Removing it shrank the attack surface (no secrets on the server, no personal data stored) and made
  deployment a plain file upload. The contact form now validates input and opens the visitor's own email app
  with a pre-filled message. Trade-off: no place for truly private photos and the optional auth criterion is
  not shown; old URLs answer 404.
- Limitations: free hosting (no mail, anti-bot page), Kazakh text pending native review, draft self-assessment values.
- Next improvement: running chart with real data, native-speaker Kazakh review, more photos.
