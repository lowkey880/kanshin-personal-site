# Content inventory, privacy and ethics review

All content comes from the owner's own answers (2026-12-05). Nothing was added by the AI
beyond translation. Unknown facts are `TODO_FILL` and are **hidden on the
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
| Interests (sport, code, mountains, movies) | `content/interests.json`, `content/movies.json` | ✔ | ✔ | ✔ (review) | Owner | Public; film years confirmed by owner |
| Projects & Activities (3 projects, 2 activities, "How a model learns") | `content/projects.json`, `content/activities.json`, `i18n/*.json` (`projects.*`, `learn.*`, `activities.*`) | ✔ | ✔ | ✔ (review) | Owner + public repo code | Public; written from the repos' code; no metrics (team project metrics TODO_VERIFY, not shown); no teammates' names; hackathon names TODO_FILL (hidden); scatter uses generated toy data, labelled as such |
| Plans, "Now" widget | `content/plans.json`, `content/now.json` | ✔ | ✔ | ✔ (review) | Owner | Public |
| Skills radar (self-assessment, draft) | `content/skills.json` | ✔ | ✔ | ✔ | Owner | Public; English level TODO_FILL (axis hidden) |
| Week donut (draft) | `content/week.json` | ✔ | ✔ | ✔ | Owner | Public |
| Running chart | `content/running.json` (empty) | – | – | – | Owner (later) | Hidden until data |

## 2. Media and external items

| Item | File | Source / author | Licence / permission | Visibility |
|---|---|---|---|---|
| Studio portrait in 11th grade — About & Journey, school node of the timeline, opens in a lightbox; caption "Me in 11th grade" (navy pinstripe suit) — **OPEN ITEM: photographer name and publication permission are TODO_FILL** | `assets/img/public/portrait-main-*.{webp,jpg}` | Studio photographer: **TODO_FILL** | Permission to publish: **TODO_FILL** (obtain before launch; the owner is the subject) | Public |
| Big Almaty Peak summit (Interests → Mountains, badge "3680 m") — reclassified private → public, see §3a | `assets/img/public/big-almaty-peak-3680-*.{webp,jpg}` (480/960) | Photographer **TODO_FILL** | Owner is the subject; only the owner in the frame; EXIF/GPS stripped | **Public** |
| San Francisco — Golden Gate (**Home hero**) — reclassified private → public, see §3a | `assets/img/public/san-francisco-golden-gate-*.{webp,jpg}` (480/960/1600) | Photographer **TODO_FILL** | Owner is the subject; EXIF/GPS stripped; only distant, unidentifiable people in the background | **Public** |
| Travel photos (Interests → Travel, one card per city; no gallery grid since 2026-12-06): New York, San Francisco Twin Peaks, Los Angeles, Toronto, Istanbul Blue Mosque, Da Nang, Altai, Altai mirror-ball sculpture | `assets/img/public/travel-*-{480,960[,1600]}.{webp,jpg}` | Owner's own photos | Owner; prepared by the owner (EXIF/geotags removed, resized; Istanbul cropped and bystanders' faces blurred), re-encoded by `make_images.py` (no EXIF/GPS — verified with Pillow: 0 EXIF tags) and reviewed visually 2026-12-06 | **Public** (see §3a) |
| Kazakh ornament (koshkar-muyiz inspired) | `assets/svg/ornament.svg` + inline | Drawn for this site (original SVG paths) | Project licence | Public |
| Icons | inline SVG | Drawn for this site | Project licence | Public |
| Fonts: Onest, Inter, IBM Plex Mono | `assets/fonts/*.woff2` | Google Fonts via Fontsource | SIL OFL 1.1 — see `docs/third-party.md` | Public |

No posters, logos or third-party photos are used. **Film posters are intentionally not used (copyright):** the Movies tab shows three typographic "poster" cards designed in CSS for this site (rank, title, year, one-line reason; no film stills, faces or logos) and links to each film's Letterboxd page instead (URLs checked 2026-12-06: HTTP 200, page title = film + year). The Letterboxd profile button (Movies) and Contact link use plain text + a generic film icon, no Letterboxd logo; the profile URL is still TODO_FILL, so both are hidden.
Project images (ML team title slide, PremiumDrive screenshot) were **removed** on 2026-12-06 (owner decision, D-11): deleted from `assets/img/public/` and `photos.json`; this also closes the former open item O-2 (licence of the cartoon on the title slide).
Project descriptions are written from the public code of `github.com/lowkey880/premiumdrive` and `…/ml-batch-prediction` (read 2026-12-06); the ML team project names no teammates and links no repository.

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
| GitHub (github.com/lowkey880), Telegram (@lowkey880) | Public | Owner decision 2026-12-06 (was omitted); footer links from `content/social.json`, open in a new tab, no tracking or embeds (links only, no requests to third parties) |
| LinkedIn | Omitted | Owner's decision |
| Codeforces handle, rating, link | Omitted | Owner decision 2026-12-05; text only says the owner solves problems on Codeforces |
| Teammates' names (ML project) | Omitted | No consent requested |
| Studio portrait (About & Journey, school node) | Public | Caption "Me in 11th grade" / "Я в 11 классе" / "11-сыныпта" (kk TODO_REVIEW) |
| UNT (Unified National Testing), 2024 | Public — fact only | Owner decision 2026-12-06: "passed the UNT" without a score (scores/grades stay omitted) |
| Golden Gate photo (Home hero) | Public | Reclassified 2026-12-05, see §3a |
| Big Almaty Peak summit photo | Public | Reclassified 2026-12-06, see §3a |
| Summits climbed (names + heights) and the Talgar goal | Public | Owner data 2026-12-06 (`content/peaks.json`); unverified heights hidden (TODO_VERIFY); no routes, dates or GPS tracks |
| Running data (Interests → Sport) | Public | Owner data 2026-12-06 (`content/running.json`). **Source: the owner's own running app**, copied by hand. Weekly km for 12 weeks (approx. ±0.5 km, two weeks exact) and one half marathon (13 May 2025, Da Nang, 21.20 km, moving time 2:11:34, pace 6:12/km, PR badges). **Not published:** heart rate, calories, GPS routes/maps, start/end locations, the app's name, logo or screen design (the chart is drawn by the site) |
| Next half-marathon goal | Public | Target "beat 2:11:34"; race name/date TODO_FILL (hidden in production) |
| Strava profile link | Public (link only) — **not shown yet** | Owner decision 2026-12-06. URL not provided yet → `TODO_FILL` in `content/social.json`, so the button is not rendered. Shown **only** in Interests → Sport (owner decision 2026-12-06: not in Contact, footer or Home). Plain text link + generic icon, `target="_blank" rel="noopener noreferrer"`; no Strava logo, widget, iframe or script (CSP stays `'self'`). Owner's statement: **Strava map privacy zones are enabled (start/end of routes hidden), so the link does not reveal the home location** |
| Original (unblurred) copies of Twin Peaks, sculpture and Istanbul photos | **Omitted** | Deleted from the server on 2026-12-06 together with the private gallery (authentication descoped); kept only offline by the owner (`photos-incoming/`, git-ignored). The site shows only the owner's blurred/cropped versions |
| Bystanders in the Istanbul photo | Public **only blurred** | Owner blurred all faces of passers-by and cropped the edges; checked at 100 % zoom 2026-12-06. Los Angeles: people at the viewpoint are distant and unidentifiable (backs / a few pixels high) |
| Places visited (7 cities/regions) and home base Almaty | Public | City-level coordinates only (`content/travel.json`): no addresses, hotels, dates or routes; arcs are generic great circles, not real flight tracks |
| Contact form messages (visitors' name/email) | **Not collected** | Since 2026-12-06 the form only validates input and opens the visitor's own email app with a pre-filled message; nothing is stored on the server, no IP hashing, no database |

## 3a. Classification change log

| Date | Item | From → To | Decided by | Reason and checks |
|---|---|---|---|---|
| 2026-12-06 | Private gallery (`private_store/`: Twin Peaks, mirror-ball sculpture, unblurred Istanbul) | Private → **Deleted from server** | Owner | Authentication descoped (D-16). Public reviewed versions already on the site; unblurred Istanbul original never published |
| 2026-12-06 | Travel photos: `travel-san-francisco-twin-peaks`, `travel-istanbul`, `travel-altai-sculpture` (new copies of the private photos) + 5 new photos | Private / new → **Public** | Owner | Owner prepared the files (EXIF/geotags removed, Istanbul edges cropped and passers-by blurred) and asked to publish them in Interests → Travel. Checks by Claude: 0 EXIF tags in all 8 sources (Pillow), re-encoded without metadata, every photo viewed; Istanbul faces blurred (checked zoomed); Los Angeles background people distant and unidentifiable; captions have no dates or addresses. Altai = Russian Altai (owner, 2026-12-06; first given as Ust-Kamenogorsk, corrected the same day); region-level point (Gorno-Altaysk). The private originals stay in the private gallery |
| 2026-12-06 | `big-almaty-peak-3680` | Private → **Public** | Owner | Main image of Interests → Mountains. Checks: only the owner in the frame (no bystanders), summit sign of a public peak, no date/route/home location; EXIF/GPS stripped by `tools/make_images.py`. Files moved from `private_store/` to `assets/img/public/`; entry moved to `content/photos.json`; alt text in third person. Photographer still TODO_FILL (O-3) |
| 2026-12-06 | GitHub and Telegram handle `lowkey880` | Omitted → **Public** (footer) | Owner | Public profiles chosen by the owner; Telegram exposes a username only, not a phone number. Same handle is already public via the PremiumDrive repository link |
| 2026-12-05 | `san-francisco-golden-gate` | Private → **Public** | Owner | Owner wants it as the Home hero photo. Checks: shows only the owner and a well-known public landmark; people in the background are distant and not identifiable; no home, school or routine location revealed; EXIF/GPS were stripped by `tools/make_images.py`. Files moved from `private_store/` to `assets/img/public/`; entry moved from `photos.private.json` to `content/photos.json`; alt text rewritten in third person. Photographer still TODO_FILL (O-3). |

## 4. Privacy and ethical risk assessment

| ID | Risk | Assessment | Mitigation | Residual |
|---|---|---|---|---|
| R-P01 | **Oversharing** — travel photos reveal places, routines, appearance of others | Medium | Public: studio portrait and the Golden Gate photo (public landmark, no identifiable bystanders, owner decision §3a); other travel photos behind login; EXIF/GPS stripped (`tools/make_images.py` re-encodes without metadata); no dates/locations of current residence | Invited viewers could screenshot photos |
| R-P02 | **Copyright** — studio portrait belongs to the photographer; ML slide illustration of unknown origin | Medium | Photographer + permission recorded before launch; ML illustration hidden until source/licence known; fonts OFL; no posters | Portrait permission still TODO_FILL |
| R-P03 | **False claims** — AI may "improve" achievements (places, metrics, ratings) | High | Content only from owner's answers; olympiads as participation; ML metrics hidden until verified; Codeforces chart only from real API/JSON; skills labelled "self-assessment" | Self-assessment is subjective by nature |
| R-P04 | **Bias in generated text** — AI tone may exaggerate, translate with cultural shifts, or produce unnatural Kazakh | Medium | English base written by owner; translations reviewed; uncertain Kazakh marked `TODO_REVIEW` for a native speaker | Until review is done, some Kazakh phrasing may be unnatural |
| R-P05 | **Third-party privacy** — bystanders in the Istanbul / Los Angeles photos; teammates | Medium | Istanbul: faces blurred by the owner before publishing (unblurred original deleted from the server, kept offline only); LA: only distant, unidentifiable people; teammates not named; no photos of other identifiable people published | Blurring must be re-checked if a photo is replaced |
| R-P06 | **Account security** — hosting, email, GitHub | Medium | Unique strong passwords + 2FA on email/GitHub/InfinityFree; the site itself has no accounts or passwords any more (authentication descoped 2026-12-06); no personal passwords in the submission | Free hosting control panel security is outside owner's control |
| R-P07 | **Contact-form data** of visitors | Low | Nothing is stored or forwarded by the site: the visitor's own email app sends the message; privacy statement on the contact page updated in kk/ru/en | The visitor's email provider handles the message |

## 5. Contact method

Contact form that validates input (client + server, kk/ru/en messages, honeypot) and opens the visitor's email app with a pre-filled message to the owner (`mailto:`), nothing stored on the server; plus an obfuscated email
with a copy button and `mailto:` fallback. No phone, no address,
no messenger IDs.

## 6. Open items before launch
| # | Item | Owner action |
|---|---|---|
| O-1 | Portrait photographer name and permission to publish | Fill `author`/`permission_note` in `htdocs/content/photos.json` |
| O-3 | Photographer of the Golden Gate and Big Almaty Peak photos (travel photos: owner's own; sculpture photo placed in the Russian Altai by the owner) | Fill `author` in `htdocs/content/photos.json` |
| O-4 | ML project metrics | Publish only after the owner verifies exact values |
| O-5 | Hackathon names | Optional; participation is already stated |
| O-6 | Native-speaker review of Kazakh text | See `_todo_review` in `htdocs/i18n/kk.json` |
| O-7 | Strava profile URL (`https://www.strava.com/athletes/…`) | Put it in `htdocs/content/social.json` (`strava.url`); the Sport button appears automatically. Owner confirms privacy zones are on before launch |
| O-9 | Letterboxd profile URL (`https://letterboxd.com/<user>/`) | Put it in `htdocs/content/social.json` (`letterboxd.url`); the Movies button and the Contact link appear automatically |
| O-10 | Source / licence of the KBTU building photo (`kbtu-building`, added 2026-12-06 from a downloaded file, not taken by the owner) | Confirm the source allows reuse and set `author` in `photos.json`, or replace it with an own photo via `tools/make_images.py <src> kbtu-building public` |
| O-8 | Name and date of the next half marathon | `htdocs/content/running.json` → `goal.race`, `goal.date` |

## 7. Where private data lives
Nowhere on the server. Since 2026-12-06 (authentication descoped, D-16) **all photos on the site are public**
(`htdocs/assets/img/public/`, WebP + JPG with `srcset`, EXIF stripped) and were each reviewed before publishing;
bystanders are blurred (Istanbul) or distant and unidentifiable (Los Angeles). The former `private_store/`
folder and `photos.private.json` were deleted; its three photos were already published as their reviewed public
versions (`travel-san-francisco-twin-peaks`, `travel-altai-sculpture`, blurred `travel-istanbul`), so nothing was
moved — the unblurred originals stay only offline in the git-ignored `photos-incoming/`.
