# Content inventory, privacy and ethics review

All content comes from the owner's own answers (2026-12-05). Nothing was added by the AI
beyond translation. Unknown facts are `TODO_FILL` / `TODO_VERIFY` and are **hidden on the
live site** (`lib/content.php → publishable()`).

## 1. Content inventory (kk / ru / en)

English is the source text; Russian and Kazakh are translations reviewed by the owner.
Kazakh phrases that need a native-speaker check are listed in `i18n/kk.json → _todo_review`
and marked `"kk_review": true` in content files.

| Content | File | en | ru | kk | Source / owner | Visibility |
|---|---|---|---|---|---|---|
| UI strings, navigation, buttons, validation, page titles, meta descriptions, aria-labels | `i18n/*.json` | ✔ | ✔ | ✔ (review) | Owner | Public |
| Intro, about text | `i18n/*.json` (`home.*`, `about.*`) | ✔ | ✔ | ✔ (review) | Owner | Public |
| Education timeline | `content/timeline.json` | ✔ | ✔ | ✔ | Owner | Public |
| Favourite subjects (6) | `content/subjects.json` | ✔ | ✔ | ✔ (review) | Owner | Public; ICPC course name TODO_FILL |
| Interests (sport, code, mountains, movies) | `content/interests.json`, `content/movies.json` | ✔ | ✔ | ✔ (review) | Owner | Public; film years TODO_VERIFY |
| Projects (3) | `content/projects.json` | ✔ | ✔ | ✔ (review) | Owner | Public; ML metrics TODO_VERIFY (not shown), PremiumDrive link TODO_FILL (not shown) |
| Activities | `content/activities.json` | ✔ | ✔ | ✔ | Owner | Public; hackathon names TODO_FILL (hidden) |
| Plans, "Now" widget | `content/plans.json`, `content/now.json` | ✔ | ✔ | ✔ (review) | Owner | Public |
| Skills radar (self-assessment, draft) | `content/skills.json` | ✔ | ✔ | ✔ | Owner | Public; English level TODO_FILL (axis hidden) |
| Week donut (draft) | `content/week.json` | ✔ | ✔ | ✔ | Owner | Public |
| Codeforces rating | API `user.rating` + `content/codeforces.json` | n/a | n/a | n/a | Public Codeforces data of handle `lowkey880` | Public |
| Running chart | `content/running.json` (empty) | – | – | – | Owner (later) | Hidden until data |

## 2. Media and external items

| Item | File | Source / author | Licence / permission | Visibility |
|---|---|---|---|---|
| Hero portrait (studio, navy pinstripe suit, school years) | `assets/img/public/portrait-main-*.{webp,jpg}` | Studio photographer: **TODO_FILL** | Permission to publish: **TODO_FILL** (obtain before launch; the owner is the subject) | Public |
| ML project title slide | `project-ml-student-success.jpg` (pending) | Owner's team slide, names removed; illustration source **TODO_FILL** | Licence of illustration **TODO_FILL** — hidden until known | Public (when cleared) |
| PremiumDrive screenshot | `project-premiumdrive.jpg` (pending) | Owner's own screenshot | Owner | Public |
| Big Almaty Peak summit | private | Photographer **TODO_FILL** | Owner | **Private** |
| San Francisco — Golden Gate | private | **TODO_FILL** | Owner | **Private** |
| San Francisco — Twin Peaks | private | **TODO_FILL** | Owner | **Private** |
| Mirror-ball sculpture in the mountains (place TODO_FILL) | private | **TODO_FILL** | Owner | **Private** |
| Istanbul — Blue Mosque | private | **TODO_FILL** | Owner; **contains bystanders** (see R-P05) | **Private** |
| Kazakh ornament (koshkar-muyiz inspired) | `assets/svg/ornament.svg` + inline | Drawn for this site (original SVG paths) | Project licence | Public |
| Icons | inline SVG | Drawn for this site | Project licence | Public |
| Fonts: Manrope, Inter, JetBrains Mono | `assets/fonts/*.woff2` | Google Fonts via Fontsource | SIL OFL 1.1 — see `docs/third-party.md` | Public |
| Codeforces name and link | text link | codeforces.com | Factual reference, no logo used | Public |

No posters, logos or third-party photos are used. Film cards are text only.

## 3. Classification of personal details

| Detail | Classification | Note |
|---|---|---|
| Full name (Arseniy Kanshin) | Public | |
| City of birth (Almaty) | Public | City only |
| Date of birth, age | Omitted | |
| University, programme, year | Public | KBTU, Computing and Software Engineering, 3rd year |
| High school and years | Public | Gymnasium No. 73, Almaty, 2013–2024 |
| Grades, GPA, transcripts, diplomas, olympiad places | Omitted | Required by brief; olympiads mentioned as participation only |
| Email (arseniykanshin@gmail.com) | Public (obfuscated) | Assembled by JS; scrapers see no plain address |
| Phone, home address, ID numbers, documents | Omitted | |
| GitHub, Telegram, LinkedIn | Omitted (for now) | Owner's decision |
| Codeforces handle `lowkey880` | Public | |
| Teammates' names (ML project) | Omitted | No consent requested |
| Hero portrait | Public | |
| Travel / mountain photos | Private | Behind authentication |
| Bystanders in Istanbul photo | Private | Behind authentication, not shown publicly |
| Contact form messages (visitors' name/email) | Private | Stored in DB, visible only to the owner; IP stored only as salted hash |

## 4. Privacy and ethical risk assessment

| ID | Risk | Assessment | Mitigation | Residual |
|---|---|---|---|---|
| R-P01 | **Oversharing** — travel photos reveal places, routines, appearance of others | Medium | Only the studio portrait is public; travel photos behind login; EXIF/GPS stripped (`tools/make_images.py` re-encodes without metadata); no dates/locations of current residence | Invited viewers could screenshot photos |
| R-P02 | **Copyright** — studio portrait belongs to the photographer; ML slide illustration of unknown origin | Medium | Photographer + permission recorded before launch; ML illustration hidden until source/licence known; fonts OFL; no posters | Portrait permission still TODO_FILL |
| R-P03 | **False claims** — AI may "improve" achievements (places, metrics, ratings) | High | Content only from owner's answers; olympiads as participation; ML metrics hidden until verified; Codeforces chart only from real API/JSON; skills labelled "self-assessment" | Self-assessment is subjective by nature |
| R-P04 | **Bias in generated text** — AI tone may exaggerate, translate with cultural shifts, or produce unnatural Kazakh | Medium | English base written by owner; translations reviewed; uncertain Kazakh marked `TODO_REVIEW` for a native speaker | Until review is done, some Kazakh phrasing may be unnatural |
| R-P05 | **Third-party privacy** — bystanders in the Istanbul photo; teammates | Medium | Photo private only; teammates not named; no photos of other identifiable people published publicly | Viewers of the private area can see bystanders |
| R-P06 | **Account security** — hosting, email, GitHub, site login | Medium | Unique strong passwords + 2FA on email/GitHub/InfinityFree; site passwords hashed; demo viewer account has a throwaway password and viewer-only role; no personal passwords in submission | Free hosting control panel security is outside owner's control |
| R-P07 | **Contact-form data** of visitors | Low | Minimal fields; privacy statement on contact page; no third-party processors; messages deletable | Stored on free hosting |

## 5. Contact method

Contact form (stored in the site's database, read only by the owner) + obfuscated email
with a copy button and `mailto:` fallback + Codeforces profile link. No phone, no address,
no messenger IDs.
