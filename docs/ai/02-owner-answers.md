# Owner answers to the AI's clarification questions (2026-12-05)

Exact text sent to Claude Code (Opus 5.5) after the first planning reply. This is the
only source of personal facts used on the site.

go. Here are my answers. Use the texts below as the English base, translate to kk and ru
in the same tone, and mark uncertain Kazakh phrases with TODO_REVIEW. Do not invent
anything beyond this; keep unknowns as TODO_FILL (hidden on the live site).

## 1. Education
- KBTU, programme: Computing and Software Engineering
  (ru: «Вычислительная техника и программное обеспечение»). Year: 3rd year.
- Gymnasium No. 73, Almaty, 2013-2024.

## 2. Contacts (public)
- Email: arseniykanshin@gmail.com (show with copy button + mailto; obfuscate in HTML
  against scrapers).
- Codeforces: https://codeforces.com/profile/lowkey880
- GitHub / Telegram / LinkedIn: not published for now.

## 3. Future plans
"I want to grow as an engineer in machine learning, data science and AI development.
Right now I am building a strong base in mathematics, algorithms and ML, and my goal is
to work on products where models solve real problems, not just score well on a test set."

## 4. Projects
1. "Can we predict which students might fail?" (Machine Learning course, team project,
   3 people). We analysed a student performance dataset and compared Linear Regression,
   a Decision Tree and KNN for predicting final grades, then studied where the model makes
   mistakes. Linear Regression gave the best and most stable result
   (exact metrics: TODO_VERIFY with me before publishing). Do NOT publish teammates' names.
   Image: project-ml-student-success.jpg (title slide, names removed; the illustration's
   source/license: TODO_FILL).
2. "PremiumDrive" (Web Programming course): a website for booking test drives of premium
   cars and motorcycles: catalogue of cars and motorcycles, login, booking flow,
   dark-and-gold design. Link: TODO_FILL (only if safe). Image: project-premiumdrive.jpg
   (my own screenshot).
3. This personal website (TSIS #01).

## 5. Achievements and activities
- Took part in Almaty school mathematics olympiads (no results kept, so just mention
  participation, no places or diplomas).
- 2 years of competitive cycling, races in Shymkent.
- Hackathons: TODO_FILL (names). Mention participation only.
- Summited Big Almaty Peak (3680 m).

## 6. Favourite subjects (1-2 lines each, honest)
- Machine Learning: how models learn from data, how to evaluate them honestly and why a
  good score can still hide overfitting. The subject that set my direction.
- OOP: designing code as objects with clear responsibilities; it changed how I structure
  projects.
- Algorithms and Data Structures: thinking about complexity and choosing the right
  structure; directly connected to my Codeforces practice.
- Linear Algebra: vectors, matrices and transformations; the language that ML is
  written in.
- Web Programming: building full websites from layout to backend; PremiumDrive came from
  this course.
- Competitive programming (ICPC-style training; exact course name: TODO_FILL): solving
  problems under time pressure and in a team.

## 7. Codeforces
Handle lowkey880. Show the profile link. Live rating via the public Codeforces API
(user.rating) with a local JSON fallback; if the API fails, hide the chart, never show
fake numbers.

## 8. Top-3 films (text cards, no posters)
- Little Miss Sunshine (2006): a warm, funny story about a family that is far from
  perfect but stays together.
- The Curious Case of Benjamin Button (2008): a reminder that time is limited and every
  age has its own value.
- Sound of Metal (2019): about losing what defines you and learning to accept a new life.
(Year check TODO_VERIFY.)

## 9. Skills radar (self-assessment, 1-5, label it "self-assessment")
Python 4, Algorithms & DS 4, Machine Learning 3, Math / Linear Algebra 4,
Web (HTML/CSS/JS) 3, OOP 4, Teamwork 4, English TODO_FILL.
(Draft values, I will correct them.)

## 10. Charts with real data
Running chart: NOT now. Do it in the LAST iteration as part of Interests > Sport.
I will provide the exact weekly data myself later; until then prepare only an empty
running.json + SVG line-chart component, hidden while there is no data.
"How my week goes" donut: draft study 40%, coding/Codeforces 25%, sport 20%, other 15%
(I will correct). Gym chart: remove (no data).

## 11. "Now" widget
"Currently studying Machine Learning: models, evaluation and working with real data."

## 12-13. Photos
- Portrait photographer: TODO_FILL; permission: TODO_FILL.
- Private photos were taken by TODO_FILL; sculpture location: TODO_FILL.
- I will add school and university photos later into ./photos-incoming/ with a note on
  which are public or private; build photos.json so adding them needs no code changes.

## 14-17. Hosting and process
- InfinityFree subdomain: not created yet, give me step-by-step instructions.
- GitHub: TODO (tell me how to check `gh auth status`); repository can be public, but
  config.php and private photos must never be committed.
- Kazakh review and manual tester: TODO_FILL (I will find a person).
- PHP include for header/footer: yes, OK.

Photos will come later. Use neutral gray placeholders with correct aspect ratios for now;
I will drop files into ./photos-incoming and you will plug them in via photos.json.
