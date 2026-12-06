# AI use log

Tool: Claude Code (VS Code extension, Claude Agent SDK). Models shown by the tool: Claude Opus 5.5 and
Claude Sonnet 5.5 (the session switched models mid-way). Full prompts and responses are exported to
`03_AI_Evidence.pdf` from the session transcript (`~/.claude/projects/-Users-arsenijkansin-Documents-site/*.jsonl`).

Owner assessments and reflection drafted with Claude, then reviewed and edited by me.

| # | Date | Phase | Prompt summary | Output used | Problems found | Changes made | Verification |
|---|---|---|---|---|---|---|---|
| 1 | 2026-12-05 | Planning | Initial prompt (`docs/ai/01-initial-prompt.md`) + assignment PDF; "confirm understanding, show file tree, list missing facts" | Plan, risk list (no mail() on free plan, anti-bot page, PHP-includes proposal), missing-fact list | Schedule unrealistic for 5 sign-off gates | Compressed process; checkpoints logged as self-review | Read against PDF |
| 2 | 2026-12-05 | Requirements/design | Owner answers (`docs/ai/02-owner-answers.md`); "go" | `docs/requirements.md`, `content-privacy.md`, `design.md`, 3 Mermaid diagrams | Initial muted gray `#9A9A95` fails AA for text → darkened; Manrope/JetBrains Mono lack Kazakh glyphs → Onest + IBM Plex Mono | Tokens changed; fonts swapped | fontTools coverage check |
| 3 | 2026-12-05 | Implementation | Generate PHP/JS/CSS skeleton, i18n kk/ru/en, content JSON, pages | `htdocs/` code (commit 01fb1e0) | Own `sed` broke CSS (`var(1)`) | Fixed; false positive in link checker fixed | `check_i18n.py`, `check_links.py` |
| 4 | 2026-12-05/06 | Testing | "Check every page in 3 languages and session states for PHP notices; extend the checkers" | `tools/sweep_pages.sh` (102 responses), plural / mixed-script / vendor checks in `check_i18n.py` and `check_links.py` | Sweep regex gave a false positive on `<b>` tick labels (D-013) | Regex narrowed, re-verified on a planted warning | Sweep PASS on PHP 8.3 and 8.4 |
| 5 | 2026-12-06 | Debugging | Owner report: "Session ini settings cannot be changed…" on PHP 8.4; later: travel globe frozen | Fix in `security.php` (D-001); globe loop switched to `performance.now()` | First guess for the globe (rAF timestamp) did not cover headless virtual time | Flight animation kept as a manual test | T-22 PASS; screenshots |
| 6 | 2026-12-06 | Refactoring | Merge About+Journey and Projects+Activities into single pages | Lightbox markup extracted to `partials/lightbox.php`; 301 redirects; shared diagram helpers in `components.php` | Lightbox showed prev/next buttons for a single photo | Buttons hidden when there is 1 item; focus trap updated | check_links / sweep PASS |
| 7 | | Agentic review | TODO (≥ 3 accepted, 1 corrected, 1 rejected suggestions) | | | | |

## Agentic review decisions (fill after review)
| Finding | Decision (accepted / corrected / rejected) | Reason and evidence |
|---|---|---|
