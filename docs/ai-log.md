# AI use log

Tool: Claude Code (VS Code extension, Claude Agent SDK). Models shown by the tool: Claude Opus 5.5 and
Claude Sonnet 5.5 (the session switched models mid-way). Full prompts and responses are exported to
`03_AI_Evidence.pdf` from the session transcript (`~/.claude/projects/-Users-arsenijkansin-Documents-site/*.jsonl`).

| # | Date | Phase | Prompt summary | Output used | Problems found | Changes made | Verification |
|---|---|---|---|---|---|---|---|
| 1 | 2026-12-05 | Planning | Initial prompt (`docs/ai/01-initial-prompt.md`) + assignment PDF; "confirm understanding, show file tree, list missing facts" | Plan, risk list (no mail() on free plan, anti-bot page, PHP-includes proposal), missing-fact list | Schedule unrealistic for 5 sign-off gates | Compressed process; checkpoints logged as self-review | Read against PDF |
| 2 | 2026-12-05 | Requirements/design | Owner answers (`docs/ai/02-owner-answers.md`); "go" | `docs/requirements.md`, `content-privacy.md`, `design.md`, 3 Mermaid diagrams | Initial muted gray `#9A9A95` fails AA for text → darkened; Manrope/JetBrains Mono lack Kazakh glyphs → Onest + IBM Plex Mono | Tokens changed; fonts swapped | fontTools coverage check |
| 3 | 2026-12-05 | Implementation | Generate PHP/JS/CSS skeleton, i18n kk/ru/en, content JSON, pages | `htdocs/` code (commit 01fb1e0) | Own `sed` broke CSS (`var(1)`) | Fixed; false positive in link checker fixed | `check_i18n.py`, `check_links.py` |
| 4 | | Testing | TODO | | | | |
| 5 | | Debugging | TODO | | | | |
| 6 | | Refactoring | TODO | | | | |
| 7 | | Agentic review | TODO (≥ 3 accepted, 1 corrected, 1 rejected suggestions) | | | | |

## Agentic review decisions (fill after review)
| Finding | Decision (accepted / corrected / rejected) | Reason and evidence |
|---|---|---|
