#!/usr/bin/env python3
"""Build 03_AI_Evidence.html from the Claude Code session transcript (then print it to PDF with headless Chrome).

Usage:
    python3 tools/build_ai_evidence.py <transcript.jsonl> <out.html> [assessments.txt]

assessments.txt: the owner's text, one block per exchange starting with a line "Exchange N - …".

The prompts and responses are copied verbatim from the transcript; nothing is generated. Per exchange the
script takes the owner's message (system reminders, IDE-selection context and the <pasted_content> wrapper
added by the tool are removed — they were not typed by the owner) and every assistant text block until the
owner's next message. Tool calls are listed as counts only (their full output is in the transcript).
The evaluation fields are filled from docs/ai-log.md, docs/tests.md and git history; the owner's own
assessment box is left blank on purpose.
"""
import collections
import html
import json
import re
import sys
from pathlib import Path

import markdown

# uuid prefix → (phase, title, evaluation facts). Facts come from docs/ai-log.md, docs/tests.md and git log.
SELECTED = [
    ("9c8c2c01", "Requirements, design and implementation",
     "Owner's answers → requirements, design docs and first full implementation",
     {"problems": [
         "Muted grey #9A9A95 from the first palette failed WCAG AA for text → darkened (ai-log #2).",
         "Manrope / JetBrains Mono have no Kazakh glyphs → replaced by Onest + IBM Plex Mono (ai-log #2).",
         "The assistant's own sed command broke motion.css (var(1)); it noticed and fixed it (visible in the response, ai-log #3).",
         "Codeforces API returned \"User not found\" for the handle → chart hidden instead of showing invented numbers.",
         "The code was committed before PHP was installed, i.e. not yet run (the response says so).",
     ],
      "changes": [
          "docs/requirements.md, content-privacy.md, design.md, 3 Mermaid diagrams; htdocs/ skeleton (commit 01fb1e0).",
          "Kazakh phrases the assistant was unsure about listed in _todo_review for a native speaker.",
      ],
      "verification": [
          "tools/check_i18n.py (195 keys + 65 content fields) and tools/check_links.py passed.",
          "Font Kazakh-glyph coverage checked with fontTools.",
          "Runtime testing deferred to the next exchanges (T-22…T-25).",
      ]}),
    ("a963ca02", "Debugging",
     "Owner bug report on PHP 8.4: session warnings, wrapping menu, typed line",
     {"problems": [
         "The owner's hypothesis (deprecated session.sid_length / sid_bits_per_character) was wrong — grep showed the code never set them.",
         "Real cause: the session was started after head.php had printed HTML (D-001); the same bug would have broken the CSRF check on the contact form for every real visitor (D-002).",
         "Clean Sky colour --text-3 #7A8AA0 was 3.5:1 on white, failing AA (D-007).",
         "Headless Chrome cannot render widths below 500 px → 360/768 px still need a manual DevTools check.",
     ],
      "changes": [
          "Session started in page_start() before output + output buffering; errors not displayed outside dev (commit e00d570).",
          "Nav: no wrapping, burger below 1280 px or when links do not fit; typed line height reserved, 2 s pause, static under reduced motion.",
          "tests.md: T-22…T-25 and defect log D-001…D-007 (commit 7798564).",
      ],
      "verification": [
          "Second container with PHP 8.4.28 started; before the fix 27 pages printed warnings, after it 0 of 102 responses on 8.4 and 8.3.",
          "New tools/sweep_pages.sh fails on any PHP notice; screenshots at 1280 / 1440 px in all three languages.",
      ]}),
    ("5c66dad7", "Refactoring / feature",
     "Merge \"Projects\" and \"Activities\" into one page",
     {"problems": [
         "Facts about the two projects had to come from the code, not from guesses: both repositories were cloned and read.",
         "The assistant refused to open model.joblib (a downloaded pickle executes code on load) and took \"Random Forest\" from the README instead.",
         "Team-project metrics are unverified → kept as TODO_VERIFY and hidden.",
         "Changes beyond the request were listed explicitly (cycling and the peak removed from Activities, 7 home cards instead of 8).",
     ],
      "changes": [
          "projects.php with cards, \"Details\", animated architecture diagrams, ML explainer and toy classifier; activities.php → 301 redirect keeping the language (commit c69e69d).",
          "Docs: design.md D-11, FR-06/FR-07, B-13, traceability, tests T-32…T-36, owner decision 15.",
      ],
      "verification": [
          "check_i18n, check_links, sweep 102/102 on PHP 8.3 and 8.4, no console errors.",
          "Screenshots en/ru/kk, light and dark, 1280 and 500 px.",
          "Animations, keyboard use of \"Details\" and chart clicks not verified in a real browser → manual test T-35.",
      ]}),
    ("b1a8e856", "Review against the assignment",
     "\"Check that every requirement is met; first visit must be Kazakh and light theme\"",
     {"problems": [
         "Language was taken from Accept-Language and the theme from the OS → first visit was not always kk/light.",
         "Audit found blocking gaps: no deployment, no test with another person, no agentic review, no reflection, no submission PDFs, no GitHub remote / tag.",
         "Teacher checkpoint feedback columns are TODO_FILL — the assistant explicitly refused to invent them.",
         "KBTU photo downloaded from the internet → source must be stated (content-privacy O-10).",
     ],
      "changes": [
          "detect_lang() defaults to kk; theme-init.js defaults to light; FR-02, FR-12, test T-53 (commit 5f2fa67).",
          "ai-log.md rows 4–6 filled from the real session history.",
      ],
      "verification": [
          "Request with an English Accept-Language header → page served in Kazakh.",
          "Light-theme default checked in code only, not in a browser (the response says so).",
          "Checks and sweep on PHP 8.3 and 8.4 passed.",
      ]}),
    ("6bda5d17", "Refactoring / security",
     "Owner decision: remove authentication completely",
     {"problems": [
         "Removing US-04/US-05 left only 5 user stories (assignment requires ≥ 6) → US-09 and US-10 with AC-18…AC-20 added.",
         "private_store held three photos; two already published in reviewed versions, Istanbul only blurred → nothing to move, folder deleted.",
         "Opening the e-mail app from the form was not tested in a real browser → manual test T-08.",
     ],
      "changes": [
          "Deleted login/logout/private/gallery pages, auth.php, db.php, sessions, CSRF, rate limiting, setup.sql; old URLs → 404 (commit 513f8c2).",
          "Contact form: client + server validation, honeypot, prefilled mailto:; config reduced to env and site_url.",
          "security.md rewritten as a threat model without auth; requirements marked Descoped with reason (D-16); diagrams updated.",
      ],
      "verification": [
          "check_i18n, check_links, sweep 66/66 on PHP 8.3 and 8.4 (sweep now asserts removed URLs answer 404 and no page links to them).",
          "Form checked with HTTP requests: valid input, errors, honeypot.",
      ]}),
    ("b8bc27ab", "Release",
     "Prepare the production release for InfinityFree",
     {"problems": [
         "Canonical link of the English page pointed to the URL without ?lang, which now opens Kazakh → canonical always includes the language.",
         "Security headers were only sent by PHP pages → .htaccess adds them for static files too.",
     ],
      "changes": [
          ".htaccess: HTTPS redirect, second deny layer for lib/ partials/ content/ i18n/, deny for .md/.sql/.sh/.py etc. (commit 0b8d67b).",
          "release/site-release.zip with production config.php (no secrets), without docs, tools, photos-incoming, .git.",
      ],
      "verification": [
          "Release build served locally in production mode: display_errors off, no TODO markers, sweep 66/66.",
          "Live-site checklist handed to the owner (T-20) — not executed yet.",
      ]}),
    ("45ad9a6d", "Deployment / testing",
     "Docker image for Render, env-based config, public GitHub repository",
     {"problems": [
         "PHP pages got duplicated security headers under Apache (Header always set + PHP) → switched to Header set.",
         "Plain-HTTP requests in the container were redirected to HTTPS, so the sweep failed → SWEEP_HTTPS=1 sends X-Forwarded-Proto.",
         "gh device login failed once with a network error → restarted with a new code; no password was requested.",
         "Git history scanned before publishing: no config.php, keys, private or unblurred photos; only a dummy bcrypt placeholder from removed code.",
     ],
      "changes": [
          "Dockerfile (php:8.3-apache, listens on $PORT), .dockerignore, SITE_URL/APP_ENV environment config, README Render section (commit 7d6bd64).",
          "Public repository github.com/lowkey880/kanshin-personal-site with tag v1.0 (commit 5370055).",
      ],
      "verification": [
          "Image built and run on port 10000: 7 pages 200, redirects work, /login.php 404, internal folders 403/404, headers present, sweep 66/66.",
          "Checked on GitHub that config.php, photos-incoming/ and release/ were not pushed.",
      ]}),
]

STRIP = [
    (re.compile(r"<system-reminder>.*?</system-reminder>", re.S), ""),
    (re.compile(r"<ide_selection>.*?</ide_selection>", re.S), ""),
    (re.compile(r"</?pasted_content[^>]*>"), ""),
]


def utext(o):
    c = o.get("message", {}).get("content")
    if isinstance(c, list):
        return "\n".join(x.get("text", "") for x in c if isinstance(x, dict) and x.get("type") == "text")
    return c or ""


def is_prompt(o):
    if o.get("type") != "user" or o.get("isMeta") or o.get("isCompactSummary") or o.get("isSidechain"):
        return False
    t = utext(o)
    if not t.strip() or "<task-notification>" in t:
        return False
    return not (t.startswith("<system-reminder>") and len(t) < 300)


def load(path):
    rows = []
    for line in open(path, encoding="utf-8"):
        try:
            rows.append(json.loads(line))
        except ValueError:
            pass
    return rows


def exchanges(rows, prefixes):
    out, cur = {}, None
    for o in rows:
        if is_prompt(o):
            cur = next((p for p in prefixes if o.get("uuid", "").startswith(p)), None)
            if cur:
                out[cur] = {"ts": o.get("timestamp", ""), "prompt": utext(o), "texts": [],
                            "tools": collections.Counter(), "models": collections.Counter()}
            continue
        if not cur or o.get("isSidechain") or o.get("type") != "assistant":
            continue
        m = o.get("message", {})
        if m.get("model") and not m["model"].startswith("<"):
            out[cur]["models"][m["model"]] += 1
        for b in m.get("content") or []:
            if b.get("type") == "text" and b.get("text", "").strip():
                out[cur]["texts"].append(b["text"])
            elif b.get("type") == "tool_use":
                out[cur]["tools"][b.get("name")] += 1
    return out


def clean_prompt(t):
    for rx, rep in STRIP:
        t = rx.sub(rep, t)
    return t.strip()


def md(text):
    conv = markdown.Markdown(extensions=["tables", "fenced_code", "sane_lists"])
    conv.preprocessors.deregister("html_block")  # show any HTML in the text as text
    conv.inlinePatterns.deregister("html")
    text = "".join(s if s.startswith("<pre") else re.sub(r"~~(.+?)~~", r"<del>\1</del>", s)
                   for s in re.split(r"(<pre.*?</pre>)", conv.convert(text), flags=re.S))
    for n in range(4, 0, -1):
        text = text.replace(f"<h{n}>", f"<h{n + 2}>").replace(f"</h{n}>", f"</h{n + 2}>")
    return text


def ul(items):
    return "<ul>" + "".join(f"<li>{html.escape(i)}</li>" for i in items) + "</ul>"


def main():
    if len(sys.argv) not in (3, 4):
        print(__doc__)
        return 2
    rows = load(sys.argv[1])
    ex = exchanges(rows, [s[0] for s in SELECTED])
    own = {}
    if len(sys.argv) == 4:
        txt = Path(sys.argv[3]).read_text(encoding="utf-8")
        for m in re.finditer(r"^Exchange (\d+) - [^\n]*\n(.*?)(?=^Exchange \d+ - |\Z)", txt, re.S | re.M):
            own[int(m.group(1))] = m.group(2).strip()
    parts, toc = [], []
    for i, (pref, phase, title, ev) in enumerate(SELECTED, 1):
        e = ex.get(pref)
        if not e:
            print("missing exchange", pref, file=sys.stderr)
            return 1
        tools = ", ".join(f"{k} ×{v}" for k, v in e["tools"].most_common())
        models = ", ".join(sorted(e["models"]))
        toc.append(f'<li><a href="#e{i}">{html.escape(phase)} — {html.escape(title)}</a></li>')
        own_cell = (f'<td class="own">{html.escape(own[i])}</td>' if i in own else
                    '<td class="fill">TODO_FILL — what I accepted, corrected or rejected, and why (2–4 sentences, written by me).</td>')
        resp = "".join(f'<div class="blk">{md(t)}</div>' for t in e["texts"])
        parts.append(f"""
<section class="ex" id="e{i}">
<h1>Exchange {i}. {html.escape(phase)}</h1>
<p class="meta"><b>{html.escape(title)}</b><br>
Date/time (UTC): {html.escape(e['ts'][:16].replace('T', ' '))} · Tool: Claude Code (VS Code) · Model(s): {html.escape(models)} ·
Transcript message id: <code>{html.escape(pref)}</code></p>
<h2>Prompt (exact, as sent by the owner)</h2>
<pre class="prompt">{html.escape(clean_prompt(e['prompt']))}</pre>
<h2>Response (complete assistant text of this turn, verbatim, in Russian as requested)</h2>
<p class="meta">Tool actions in this turn, not reproduced here: {html.escape(tools) or 'none'}.</p>
<div class="resp">{resp}</div>
<h2>Owner's evaluation</h2>
<table class="eval">
<tr><th>Problems found</th><td>{ul(ev['problems'])}</td></tr>
<tr><th>Changes made</th><td>{ul(ev['changes'])}</td></tr>
<tr><th>Verification</th><td>{ul(ev['verification'])}</td></tr>
<tr><th>My own assessment (owner)</th>{own_cell}</tr>
</table>
</section>""")

    page = f"""<!doctype html><html lang="en"><head><meta charset="utf-8">
<title>03_AI_Evidence - Software Engineering TSIS #01 - Kanshin Arseniy</title>
<style>
@page {{ size: A4; margin: 15mm 14mm; }}
body {{ font: 10pt/1.45 -apple-system, "Helvetica Neue", Arial, sans-serif; color: #10203a; }}
h1 {{ font-size: 17pt; color: #1f4f86; border-bottom: 2px solid #2f6fb0; padding-bottom: 3px; }}
h2 {{ font-size: 12pt; color: #1f4f86; margin: 1.1em 0 .4em; }} h3,h4,h5,h6 {{ font-size: 10.5pt; }}
.ex {{ page-break-before: always; }}
pre {{ background: #f5f9fd; border: 1px solid #dce7f3; padding: 6px 8px; font-size: 8pt; white-space: pre-wrap; word-break: break-word; }}
.prompt {{ border-left: 4px solid #2f6fb0; }}
.resp {{ border-left: 4px solid #8fb7de; padding-left: 10px; }}
.blk {{ border-bottom: 1px dotted #c9d6e6; padding: 2px 0 4px; }} .blk:last-child {{ border: 0; }}
code {{ font-size: .9em; background: #f0f4f9; padding: 0 2px; }}
table {{ border-collapse: collapse; width: 100%; font-size: 9pt; }}
th, td {{ border: 1px solid #c9d6e6; padding: 4px 6px; vertical-align: top; text-align: left; }}
th {{ background: #eef5fc; width: 24%; }} tr {{ page-break-inside: avoid; }}
.eval ul {{ margin: 0; padding-left: 16px; }}
.own {{ font-size: 9.5pt; }}
.fill {{ height: 28mm; color: #8a5a00; font-style: italic; }}
.meta {{ color: #4a5b70; font-size: 8.8pt; }}
.cover {{ min-height: 240mm; }} .cover h1 {{ border: 0; font-size: 24pt; margin-top: 30mm; }}
</style></head><body>
<div class="cover">
<p>Software Engineering - Teacher-Supervised Individual Study #01</p>
<h1>03_AI_Evidence</h1>
<p><b>Student:</b> Kanshin Arseniy (KBTU) · <b>Tool:</b> Claude Code (VS Code extension, Claude Agent SDK) ·
<b>Models:</b> Claude Opus 5.5 (claude-opus-5-5), Claude Sonnet 5.5 (claude-sonnet-5-5)</p>
<h2>How this file was produced</h2>
<p>All prompts and responses are copied verbatim from the Claude Code session transcript
(<code>~/.claude/projects/-Users-arsenijkansin-Documents-site/8c73fe78-….jsonl</code>) by
<code>tools/build_ai_evidence.py</code>. For each prompt the file shows the owner's message (minus context the tool
attaches automatically: system reminders, IDE selection, the paste wrapper) and every text the assistant wrote until
the owner's next message. Responses are in Russian because the owner asked for Russian replies. Tool calls
(shell commands, file edits) are only counted; their full inputs and outputs remain in the transcript and their
results are in the git history.</p>
<p>The evaluation tables are taken from <code>docs/ai-log.md</code>, <code>docs/tests.md</code> and the commit
history. The last row of each table is my own assessment.</p>
<p><b>Not included:</b> the very first prompt (<code>docs/ai/01-initial-prompt.md</code>) — its answer was in the
part of the session that was compacted before this transcript starts, so it cannot be quoted verbatim.
The agentic code review (ai-log row 7) has not been carried out yet.</p>
<h2>Exchanges</h2><ol>{''.join(toc)}</ol>
</div>
{''.join(parts)}
</body></html>"""
    out = Path(sys.argv[2])
    out.parent.mkdir(parents=True, exist_ok=True)
    out.write_text(page, encoding="utf-8")
    print(f"wrote {out} ({len(page) // 1024} KB, {len(SELECTED)} exchanges)")
    return 0


if __name__ == "__main__":
    sys.exit(main())
