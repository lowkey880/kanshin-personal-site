# Owner decisions (2026-12-05), sent after the first implementation report

1. Codeforces: drop the handle, link, API call and rating chart. Mention in Interests > Code only that I solve
   problems on Codeforces (no link, no numbers).
2. Kazakh review: reviewer to be found by the owner; keep `_todo_review`.
3. Portrait: photographer TODO_FILL; keep as an open item in content-privacy.md.
4. Photos (./photos-incoming): portrait-main = PUBLIC hero; project-ml-student-success, project-premiumdrive =
   PUBLIC project images; big-almaty-peak-3680, san-francisco-golden-gate, san-francisco-twin-peaks,
   mountains-sculpture, istanbul-blue-mosque = PRIVATE (protected folder, only via gallery.php, never in git).
   Running-chart data comes in the last iteration.
5. Film years confirmed: 2006, 2008, 2019 (TODO_VERIFY removed).
6. PremiumDrive link: https://github.com/lowkey880/premiumdrive. Manual tester and InfinityFree subdomain: owner
   will do them (TODO). GitHub: owner is installing gh.

# Owner decisions (2026-12-05), after the first local preview

7. Design: strict monochrome "white-gray" theme — remove the orange accent #FF5A1F everywhere (language pill,
   section numbers, nav dot, focus states, glow). Accent = #111 (light) / near-white (dark). Only neutral grays
   #FFFFFF, #F5F5F4, #E7E7E5, #A3A3A0, #525250, #111. Keep WCAG AA and visible black/white focus rings.
8. Photos are grayscale by default and turn to colour on hover/focus (desktop) or when scrolled into view
   (mobile); respect prefers-reduced-motion.
9. san-francisco-golden-gate becomes PUBLIC and is the Home hero photo; the suit portrait stays on About.
   (Supersedes the PRIVATE classification of this one photo in decision 4.)

# Owner decisions (2026-12-06)

10. Publish GitHub https://github.com/lowkey880 and Telegram lowkey880 (t.me/lowkey880) in the footer
    (supersedes "GitHub / Telegram not published" from the first answers). LinkedIn stays unpublished.
11. big-almaty-peak-3680 becomes PUBLIC: main image of Interests > Mountains with a "3680 m" badge.
12. Summits climbed: Big Almaty Peak 3680 m; Kumbel Peak ≈ 3200 m (sources 3180–3230 m); Chimbulak Peak —
    height TODO_VERIFY (hidden until confirmed). Goal: Talgar Peak 4979 m, highest point of the Trans-Ili Alatau
    (shown in Mountains and on Plans). Charts use only these heights — no GPS tracks or invented routes.

13. Running (Interests → Sport): 12 weeks of weekly km (approx. ±0.5 km, 2026-11-02 = 34.91 km and
    2026-11-30 = 5.23 km exact) and the half marathon 13 May 2025, Da Nang, 21.20 km, 2:11:34, 6:12/km,
    PRs 20K / 10 mi / Half. Source: owner's own running app. Not published: heart rate, calories, GPS route,
    the app's branding/design. Goal: next half marathon (race/date TODO_FILL), beat 2:11:34.
14. Strava profile link only under the running charts (Interests → Sport; not in Contact/footer/Home): text link + generic icon, new tab,
    rel="noopener noreferrer", no logo/widget/iframe/script. URL not provided yet → TODO_FILL (hidden).
    Owner states map privacy zones are enabled (start/end of routes hidden).
15. Projects and Activities merged into one page "Projects & Activities" (`projects.php`; old
    `activities.php` → 301). No project photos. This website is not listed as a project. Projects:
    PremiumDrive (Web Programming), ML Batch Prediction (Intro to ML), student-performance ML team project
    (no teammates' names, no link, metrics TODO_VERIFY). Descriptions only from the repositories' code.
    Activities: Almaty school mathematics olympiads, hackathons (names TODO_FILL, hidden).
    "How a model learns" scheme + toy classifier placed on this page.
16. About and Journey merged into "About & Journey" (`about.php`, nav "About / Обо мне / Мен туралы";
    old `journey.php` → 301). About p2 leads with ML, AI and data science (same message as the Home hero).
    No big photo in the intro; the suit portrait is attached to the Gymnasium No. 73 node with caption
    "Me in 11th grade / Я в 11 классе / 11-сыныпта" (kk TODO_REVIEW) and opens in a lightbox.
    New fact from the owner: graduated in 2024, passed the UNT (no score) and entered KBTU.
17. Interests → Travel tab with an animated globe (home base Almaty). Places: New York, San Francisco
    (Twin Peaks + Golden Gate), Los Angeles, Toronto, Istanbul (Blue Mosque; passers-by blurred by the owner),
    Da Nang (half marathon), Altai = Russian Altai (correction later the same day; first stated as Ust-Kamenogorsk, East Kazakhstan); shown at Gorno-Altaysk (51.96, 85.96) as a region-level point, with travel-altai and the
    mirror-ball sculpture photo. All 8 travel photos public (owner removed geotags, resized, cropped/blurred
    Istanbul). Captions one line, no dates or addresses. Self-hosted d3-geo / topojson-client / world-atlas allowed.
18. Movies: no official posters (copyright). Three own-design typographic poster cards with per-film palettes,
    each linking to its Letterboxd film page. "My films on Letterboxd" button + Contact link: profile URL not
    provided yet (TODO_FILL, hidden). Text + generic icon only, no Letterboxd logo.
19. Subjects: one small looping SVG illustration per subject row (own designs, blue palette, aria-hidden).
20. About: KBTU main building photo on the KBTU timeline node. Plans: "Run the Almaty Marathon" goal linking to
    Interests → Sport.
21. First visit always opens in Kazakh and in the light theme (browser language / OS dark mode ignored until the
    visitor chooses).
22. Authentication removed completely (optional in the assignment): no login/logout/private page/gallery, no
    sessions, CSRF, rate limiting, users table or database; private_store deleted (its photos were already public
    in reviewed versions; unblurred Istanbul original never published). Contact form: client + server validation,
    honeypot, then a pre-filled mailto: to arseniykanshin@gmail.com; copy-email button kept. Old auth URLs → 404.
