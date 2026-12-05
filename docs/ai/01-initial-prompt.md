You are my senior engineer + pair programmer. Build my personal website for a university
course (Software Engineering, TSIS #01 "Vibe-Coded Personal Website"). The attached PDF is
the official assignment: it overrides this prompt on any conflict. Work like a real team:
requirements -> design -> code -> tests -> review -> launch, with every artifact traceable.
NEVER invent facts about me. Where data is missing, use "TODO_FILL" and list all TODOs at
the end of each reply. Content will be added incrementally, so keep all content in JSON
files and photos in a manifest so I can add things without touching code.
Deadline is tight (submission: December 6, 2026, 23:59): prioritize a working, deployed,
fully trilingual site first; polish animations after.

## 0. Hard constraints
- Hosting: InfinityFree (free subdomain, HTTPS). Stack: HTML5 + CSS (Tailwind via CDN
  allowed) + vanilla JavaScript (ES modules, NO build step) + PHP 8 + MySQL (PDO) only for
  auth, private gallery and contact form. No Node runtime on the server, no React/Vue/Next.
  Everything uploads from /htdocs via File Manager/FTP.
- Libraries only if justified; list each with version and license in docs/third-party.md.
  Prefer CSS/IntersectionObserver for animations and inline SVG for charts.
- Languages: Kazakh (kk), Russian (ru), English (en), 100% coverage: content, navigation,
  buttons, validation messages, page <title>, meta description, alt texts, aria-labels.
  Correct <html lang>, UTF-8, language switcher on every page that keeps the current page
  and scroll context, remembers choice (localStorage + ?lang= + browser default).
  Texts in i18n/kk.json, ru.json, en.json. Mark uncertain Kazakh phrases with TODO_REVIEW.
  Add a script that checks every key exists in all 3 languages.
- Fully responsive (360 / 768 / 1280), accessible (semantic HTML, skip link, visible focus,
  WCAG AA contrast, alt text, keyboard navigation, prefers-reduced-motion respected).
- Privacy: never publish phone, address, birth date, grades, GPA, documents or IDs.
  Classify every personal detail as public / private / omitted.
- Lighthouse performance >= 90: lazy-load images, WebP, no layout shift, small JS.

## 1. About me (use ONLY this)
- Name: Арсений Каньшин / Arseniy Kanshin / Арсений Каньшин (kk). Born in Almaty (city only).
- University: KBTU (Kazakh-British Technical University). Major: TODO_FILL. Year: TODO_FILL.
- High school: Gymnasium No. 73 (Almaty), 2013-2024. Always loved school. Favourite subject:
  Mathematics. Took part in mathematics olympiads (details/results: TODO_FILL).
- Sports: gym, running, cycling (2 years of competitive cycling, competed in Shymkent; it
  gave me a lot: discipline, endurance, character), hiking in the mountains (summited Big
  Almaty Peak, 3680 m).
- Programming: solving problems on Codeforces (handle/rating: TODO_FILL), hackathons
  (names/results: TODO_FILL).
- Movies: my personal top 3 (TODO_FILL), shown as a text card list (title, year, one-line
  reason). No copyrighted posters.
- Favorite KBTU subjects: Machine Learning, OOP, ADS (Algorithms and Data Structures),
  Linear Algebra, Web Programming, ICPC / competitive programming (exact course name:
  TODO_FILL). Each with an honest 1-2 line description of what I learned. More later.
- Projects, achievements, extracurriculars, future plans, contacts: TODO_FILL (added
  progressively; empty items are hidden in production, never shown as placeholders).

## 2. Pages / sitemap
Home (intro + hero portrait + language selector + interests preview), About, Journey
(education timeline: Gymnasium 73 -> KBTU -> plans), Subjects, Interests (animated tabs:
Sport / Code / Mountains / Movies), Projects, Achievements & Activities, Plans,
Contact + privacy statement, Login, Private (auth only). Shared header/footer injected via
a small partial so there is no duplicated markup.

## 3. Visual design: "Quiet Gallery" (minimal white-gray, but memorable)
- Palette: warm off-white #F6F6F4 background, white cards, grays #E7E7E4 / #9A9A95 /
  #4A4A47, near-black text #111. ONE restrained accent used sparingly (focus states,
  active tab, small highlights): #FF5A1F. Dark theme toggle (graphite #0F0F10), smooth
  transition between themes.
- Typography: Manrope or Onest for headings, Inter for body, JetBrains Mono for small
  labels/numbers (verify Cyrillic AND Kazakh letters ә ғ қ ң ө ұ ү һ і render properly).
  Large editorial headings, generous whitespace, 1px hairline borders, 12-col grid.
- Signature details: a thin gray Kazakh ornament (koshkar-muyiz inspired SVG) as section
  dividers that "draws itself"; numbered sections (01, 02...); soft shadows.
- References for tone only, do NOT copy: mihaileric.com, lexfridman.com, karpathy.ai.
- Elegant motion: ONE dominant animation per viewport, 200-700ms,
  cubic-bezier(.2,.7,.2,1).

## 4. Animations (implement ALL, vanilla JS/CSS/SVG + IntersectionObserver)
Load and hero: staggered name reveal, typed/rotating role line, ornament self-drawing,
subtle grain, fast skippable preloader (<1s).
Scroll: section reveal with cascade, parallax on large type, scroll-progress bar,
vertical timeline that draws itself with nodes lighting up, sticky section index.
Interaction: magnetic buttons, cursor-follow soft highlight and 3D tilt on cards (desktop
only), custom cursor, text-scramble on nav hover, marquee of interests, harmless easter egg.
Transitions: smooth page transitions (View Transitions API with fallback), animated tab
switching in Interests with sliding indicator, sliding KK/RU/EN pill, theme toggle morph,
form field shake on error, gallery lightbox with zoom.
Charts (pure SVG/CSS, never grades or GPA): skills radar, animated technology bars,
donut "how I spend my week" (editable JSON), mountain elevation-profile line (Big Almaty
Peak 3680 m), running/gym activity bars (JSON, TODO_FILL), Codeforces rating line from
local JSON (optional live fetch from the public Codeforces API with graceful fallback),
animated counters (years of cycling, hackathons, solved problems).
Extras: command palette (/ or Ctrl+K) to jump to pages or switch language/theme, "Now"
widget (what I'm currently studying, via JSON), copy-email button with toast.
ALL motion disabled or reduced under prefers-reduced-motion.

## 5. Authentication (real, not cosmetic)
Purpose: protect the Private area (private photos and extra content) so only I and invited
people can see it. PHP + MySQL (PDO prepared statements), password_hash (Argon2id/bcrypt),
HttpOnly + Secure + SameSite=Strict cookies, session_regenerate_id on login, CSRF tokens on
all POST forms, login rate-limit/lockout, generic error messages, logout, server-side
validation. Private photos stored in a protected directory (.htaccess deny) and served only
by gallery.php after a session check; a direct URL must return 403/redirect. Secrets in
config.php (git-ignored) with config.example.php committed. Provide setup.sql and
instructions to create the owner account. Write docs/security.md with a threat model
(assets, actors, threats, mitigations, residual risks). Include a demo viewer account with
a throwaway password for the teacher (goes into 04_Demo.txt).

## 6. Contact
Form with client + server validation (messages in all 3 languages), honeypot, plus mailto
fallback and links. No phone/address.

## 7. Photos (metadata already stripped, do not re-add EXIF/GPS)
Photos attached as separate JPGs (not a zip). portrait-main.jpg is PUBLIC (hero).
The other 5 are PRIVATE: put them in the protected folder, served only via gallery.php.
Generate WebP versions and srcset sizes yourself.

Public (/htdocs/assets/img/public):
- portrait-main: MAIN photo. Studio portrait in a navy pinstripe suit, taken during my
  school years. Hero on Home and in About. Author: TODO_FILL (photographer), permission:
  TODO_FILL.
Private (outside public access, served only via gallery.php after login):
- big-almaty-peak-3680: me at the summit of Big Almaty Peak (3680 m).
- san-francisco-golden-gate: me in San Francisco, Golden Gate Bridge behind me.
- san-francisco-twin-peaks: me at Twin Peaks, San Francisco, at sunset.
- mountains-sculpture: me near a mirror-ball sculpture in the mountains (place: TODO_FILL).
- istanbul-blue-mosque: me in Istanbul near the Blue Mosque. Contains bystanders: private
  only; record as a third-party privacy risk in docs/content-privacy.md.
Author of private photos: TODO_FILL.
Create photos.json for all 6 (file, visibility, caption kk/ru/en, alt kk/ru/en, author,
permission_note). Responsive sizes (srcset 480/960/1600), WebP + JPG fallback, lazy-load
everything except the hero. Private gallery: polaroid frames + lightbox with unlock
animation after login, captions in the current language.

## 8. Engineering deliverables (generate as files; I will turn them into 01_Report.pdf)
- docs/requirements.md: audience, user goals, scope, constraints, risks, exclusions;
  >= 8 FR, >= 6 NFR (responsiveness, usability, accessibility, privacy, security,
  performance, maintainability); >= 6 user stories with Given/When/Then and stable IDs
  (FR-01, NFR-01, US-01, AC-01); prioritized backlog with 2 iterations and a changelog
  after each of the 5 teacher checkpoints.
- docs/content-privacy.md: content inventory for kk/ru/en with source/owner/license of every
  photo, icon, font, library; public/private/omitted classification; privacy and ethics
  risk assessment (oversharing, copyright, false claims, AI-text bias, account security).
- docs/design.md: sitemap, low-fi wireframes desktop + mobile (ASCII/Mermaid),
  architecture, navigation, language-switch mechanism, storage approach, >= 2 design
  decisions with trade-offs, reused components with licenses.
- docs/diagrams/*.mmd: one use-case or sequence diagram and one component/class diagram
  (Mermaid, editable).
- docs/traceability.md (every AC -> test -> result), docs/tests.md (>= 12 tests:
  navigation, language switching, responsive, links, forms, accessibility, browser
  compatibility, error handling, auth, direct access to private files without login,
  deployed-site checks, Kazakh/Cyrillic rendering) + automated checks (i18n key checker,
  broken-link checker). Leave a section for manual testing with at least one other person.
- README.md (run locally + step-by-step InfinityFree deploy), AGENTS.md (scope, commands,
  conventions, acceptance criteria), LICENSE, docs/third-party.md, docs/ai-log.md (tool,
  model, date, prompt summary, output used, problems, changes, verification),
  docs/reflection-notes.md (what changed from first prompt to launch).
- Templates: 04_Demo.txt (public HTTPS URL, final commit id, demo credentials, known
  limitations). Never include personal/hosting/email passwords.
- Git: init repo, small meaningful commits per feature, tag the release (v1.0).

## 9. Process
1. First reply: confirm understanding, show planned file tree, list missing facts. No code.
2. Then docs (requirements, content-privacy, design) -> wait for my OK.
3. Iterations: (1) skeleton + i18n + layout + theme, (2) content pages + animations +
   charts, (3) auth + private gallery + contact, (4) tests + a11y + security review,
   (5) deploy checklist for InfinityFree.
4. After each iteration: summary of changes and open TODOs. Remove unused code,
   placeholder text, fake claims, exposed secrets, unnecessary packages.
5. Finish with an agentic self-review vs requirements, security, accessibility,
   maintainability (findings with severity; I will verify each myself).

## 10. Requirement compliance check (before finishing every iteration)
Verify against the attached PDF and list status (done / partial / missing) for:
required content (home + language selector, education KBTU/major/high school, subjects,
hobbies/achievements/extracurriculars, projects, future plans, contact + privacy statement,
accessible nav/titles/alt/responsive), kk/ru/en completeness, real auth with threat model,
private content only behind auth, >= 8 FR, >= 6 NFR, >= 6 user stories, UML in Mermaid,
traceability table, >= 12 tests, README.md + AGENTS.md, licenses, HTTPS on InfinityFree,
deliverables 01_Report.pdf / 02_Source link / 03_AI_Evidence.pdf / 04_Demo.txt.
