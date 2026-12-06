#!/usr/bin/env python3
"""Build submission/01_Report.html from docs/*.md (then print it to PDF with headless Chrome).

Usage:
    python3 tools/build_report.py <screenshots_dir> <out.html> [reflection.txt]
    "Google Chrome" --headless=new --no-pdf-header-footer --virtual-time-budget=20000 \
        --print-to-pdf=submission/01_Report.pdf file://<out.html>

Needs the `markdown` package (pip install markdown). No third-party JavaScript is executed: Mermaid diagrams
are included as their editable source (GitHub renders them in docs/diagrams/README.md). The content is the
docs as written - nothing is generated.
"""
import html
import re
import subprocess
import sys
from pathlib import Path

import markdown

ROOT = Path(__file__).resolve().parent.parent
DOCS = ROOT / "docs"


def git(*args: str) -> str:
    return subprocess.run(["git", *args], cwd=ROOT, capture_output=True, text=True).stdout.strip()


def md(text: str) -> str:
    # Mermaid fences → labelled source block.
    def merm(m):
        return '\n<p class="mm">Mermaid source (rendered on GitHub):</p><pre>' + html.escape(m.group(1)) + "</pre>\n"

    text = re.sub(r"```mermaid\n(.*?)```", merm, text, flags=re.S)
    out = markdown.markdown(text, extensions=["tables", "fenced_code", "sane_lists"])
    # ~~strike~~ (not in python-markdown), outside <pre> blocks only - wireframes use "~~" as ornament.
    out = "".join(s if s.startswith("<pre") else re.sub(r"~~(.+?)~~", r"<del>\1</del>", s)
                  for s in re.split(r"(<pre.*?</pre>)", out, flags=re.S))
    # Short ID cells (FR-01, NFR-09, T-22, AC-18…) must not break at the hyphen.
    out = re.sub(r"<tr>(\s*)<td>((?:<[^>]+>)*[A-Z]{1,4}-[A-Z0-9.]{1,6}(?:</[^>]+>)*)</td>",
                 r'<tr>\1<td class="id">\2</td>', out)
    # Shift headings one level down (each doc's H1 becomes a section H2 in the report).
    for n in range(5, 0, -1):
        out = out.replace(f"<h{n}>", f"<h{n + 1}>").replace(f"</h{n}>", f"</h{n + 1}>")
    return out


def section(num: str, title: str, body_html: str, intro: str = "") -> str:
    return (f'<section class="chapter"><h1 id="s{num}">{num}. {html.escape(title)}</h1>'
            + (f'<p class="intro">{intro}</p>' if intro else "") + body_html + "</section>")


def doc(name: str) -> str:
    return md((DOCS / name).read_text(encoding="utf-8"))


def main() -> int:
    if len(sys.argv) not in (3, 4):
        print(__doc__)
        return 2
    shots, out = Path(sys.argv[1]), Path(sys.argv[2])
    tag = git("rev-list", "-n", "1", "--abbrev-commit", "v1.0") or "TODO"
    head = git("rev-parse", "--short", "HEAD")
    commits = git("log", "--oneline", "--reverse")

    diagrams = ""
    for f in sorted((DOCS / "diagrams").glob("*.mmd")):
        src = f.read_text(encoding="utf-8")
        diagrams += f"<h3>{f.name}</h3><pre>{html.escape(src)}</pre>"

    shots_html = ""
    captions = {
        "home-kk-desktop": "Home, Kazakh (first-visit default), light theme, 1280 px",
        "home-ru-desktop": "Home, Russian, 1280 px",
        "home-en-desktop": "Home, English, 1280 px",
        "about-kk-mobile": "About & Journey, Kazakh, 500 px (mobile layout)",
        "contact-en-mobile": "Contact, English, 500 px - no login link, mailto form",
        "interests-kk-desktop": "Interests, Kazakh, 1280 px",
        "subjects-ru-desktop": "Subjects with illustrations, Russian, 1280 px",
    }
    for key, cap in captions.items():
        p = shots / f"{key}.jpg"
        if p.exists():
            shots_html += f'<figure><img src="file://{p}" alt="{html.escape(cap)}"><figcaption>{html.escape(cap)}</figcaption></figure>'

    live_caps = [
        "Home (ru), https://arseniykanshin.free.je",
        "Subjects with illustrations (ru), /subjects.php",
        "Interests → Sport (ru), /interests.php#sport",
        "Interests → Travel globe (ru), /interests.php#travel",
        "Projects & Activities (ru), /projects.php",
        "Plans (ru), /plans.php",
        "Contact (ru), /contact.php - mailto form, copy-email button",
    ]
    live_html = ""
    for i, cap in enumerate(live_caps, 1):
        p = shots / f"live-{i}.jpg"
        if p.exists():
            live_html += f'<figure><img src="file://{p}" alt="{html.escape(cap)}"><figcaption>{html.escape(cap)}</figcaption></figure>'

    launch = f"""
<table>
<tr><th>Public HTTPS URL (graded)</th><td>https://arseniykanshin.free.je (InfinityFree free subdomain)</td></tr>
<tr><th>Repository</th><td>https://github.com/lowkey880/kanshin-personal-site (public)</td></tr>
<tr><th>Release tag / final commit</th><td><code>v1.0</code> → <code>{tag}</code></td></tr>
<tr><th>Launch date</th><td>2026-12-06</td></tr>
<tr><th>Deployment</th><td>Contents of <code>htdocs/</code> + production <code>config.php</code> uploaded with the InfinityFree File Manager (Upload &amp; Unzip of <code>site-release.zip</code>); free SSL certificate for the subdomain; no database. Optional backup mirror: same code as a Docker image (<code>Dockerfile</code>) on Render's free plan.</td></tr>
<tr><th>Hosting limitations</th><td>InfinityFree free hosting is in the UK - from some networks the connection can be slow or time out; anti-bot JavaScript check on the first request; DNS of a new free subdomain may take time to propagate; no outgoing e-mail (hence the mailto: contact form). Render backup sleeps after ~15 min idle.</td></tr>
</table>
<h3>Pre-launch verification of the release build (local, production mode)</h3>
<p>The exact release contents (<code>release/site-release.zip</code>) were served locally with <code>env=production</code>:
<code>tools/sweep_pages.sh</code> 66/66 PASS (10 URLs × kk/ru/en × 2 states + 6 removed auth URLs → 404), no
<code>TODO_FILL</code>/<code>TODO_VERIFY</code> or missing-key markers in any page, <code>display_errors=0</code>,
canonical/hreflang links on <code>https://arseniykanshin.free.je</code>. The Docker image passed the same sweep
(<code>SWEEP_HTTPS=1</code>) plus header checks (CSP, X-Frame-Options, nosniff, Referrer-Policy, HSTS) and
403/404 for <code>lib/</code>, <code>partials/</code>, <code>content/</code>, <code>i18n/</code>, <code>config.php</code>.</p>
<h3>Live site (owner's screenshots, Safari on macOS, 2026-12-06 23:10–23:11)</h3>
<p>The address bar shows the public HTTPS URL on every screenshot.</p>
<div class="shots">{live_html}</div>
<h3>Live checks (2026-12-06, headless Chrome against the public URL)</h3>
<ul>
<li>First visit without cookies: <code>&lt;html lang="kk" data-theme="light"&gt;</code> - Kazakh and light theme.</li>
<li>About (ru), Subjects (en), Interests, Projects &amp; Activities, Plans, Contact load with the right title; the language choice is remembered between pages; <code>/journey.php</code> redirects to About &amp; Journey.</li>
<li><code>/login.php</code>, <code>/private.php</code>, <code>/config.php</code>, <code>/lib/security.php</code>, <code>/content/photos.json</code>, <code>/i18n/kk.json</code> → 404 page; no source or JSON shown.</li>
<li>No <code>TODO_</code> markers and no PHP warnings in any checked page.</li>
<li>Defect D-015: right after DNS started resolving the URL returned an empty reply; it answered later the same evening without changes to the release.</li>
</ul>
<div class="todo-box"><b>Not yet verified on the live URL (T-20, owner):</b> HTTP→HTTPS redirect (the InfinityFree
anti-bot page answers first), the contact form opening the e-mail app, phone width (360 px), browser console without errors.</div>
<h3>Screenshots of the release build (local, production mode, before upload)</h3>
<div class="shots">{shots_html}</div>
"""

    if len(sys.argv) == 4:
        # The owner's own text, inserted verbatim: first line = title, blank-line separated paragraphs.
        paras = [p.strip() for p in Path(sys.argv[3]).read_text(encoding="utf-8").strip().split("\n\n")]
        reflection = (f'<h2>{html.escape(paras[0])}</h2>'
                      + "".join(f"<p>{html.escape(p)}</p>" for p in paras[1:]))
    else:
        reflection = """
<p class="intro">Required: 400–600 words on what changed from the first prompt to launch, what I verified,
remaining limitations and the next improvement. <b>Written by the owner - intentionally left blank.</b></p>
<div class="blank"></div>
"""

    body = "".join([
        section("1", "Requirements baseline and Agile plan",
                doc("requirements.md"),
                "Scope, audience, risks, functional and non-functional requirements, user stories with "
                "Given/When/Then acceptance criteria, prioritised backlog, iterations and the change log per "
                "supervision checkpoint (source: <code>docs/requirements.md</code>)."),
        section("2", "Content, privacy and ethics", doc("content-privacy.md"),
                "Content inventory, source/owner of every photo and external item, classification of every "
                "personal detail as public / private / omitted, risk assessment (source: <code>docs/content-privacy.md</code>)."),
        section("3", "Software design and design decisions", doc("design.md"),
                "Sitemap, low-fidelity wireframes (desktop and mobile), architecture, navigation, "
                "language switching, storage and design decisions with trade-offs (source: <code>docs/design.md</code>)."),
        section("4", "UML diagrams (rendered + editable Mermaid source)", diagrams,
                "Editable Mermaid sources from <code>docs/diagrams/*.mmd</code>. Rendered versions: "
                "https://github.com/lowkey880/kanshin-personal-site/blob/main/docs/diagrams/README.md "
                "(GitHub renders Mermaid) or paste a source into https://mermaid.live."),
        section("5", "Security and threat model", doc("security.md")),
        section("6", "Third-party components and licences", doc("third-party.md")),
        section("7", "Requirements traceability", doc("traceability.md")),
        section("8", "Test evidence, defects and corrections", doc("tests.md"),
                "Automated checks: <code>tools/check_i18n.py</code>, <code>tools/check_links.py</code>, "
                "<code>tools/sweep_pages.sh</code> (PHP 8.3 and 8.4). Manual tests marked PENDING are still to be "
                "executed by the owner (including the test with another person)."),
        section("9", "AI workflow summary", doc("ai-log.md"),
                "Full prompts and responses: <code>03_AI_Evidence.pdf</code>."),
        section("10", "Launch evidence", launch),
        section("11", "Repository history", f"<pre class=\"log\">{html.escape(commits)}</pre>",
                f"{len(commits.splitlines())} commits on <code>main</code>; HEAD when this report was built: <code>{head}</code>."),
        section("12", "Reflection (400–600 words)", reflection),
    ])

    toc = "".join(f'<li><a href="#s{n}">{t}</a></li>' for n, t in [
        ("1", "Requirements baseline and Agile plan"), ("2", "Content, privacy and ethics"),
        ("3", "Software design and design decisions"), ("4", "UML diagrams"), ("5", "Security and threat model"),
        ("6", "Third-party components and licences"), ("7", "Requirements traceability"),
        ("8", "Test evidence"), ("9", "AI workflow summary"), ("10", "Launch evidence"),
        ("11", "Repository history"), ("12", "Reflection")])

    page = f"""<!doctype html><html lang="en"><head><meta charset="utf-8">
<title>01_Report - Software Engineering TSIS #01 - Kanshin Arseniy</title>
<style>
@page {{ size: A4; margin: 16mm 14mm; }}
body {{ font: 10.5pt/1.45 -apple-system, "Helvetica Neue", Arial, sans-serif; color: #10203a; }}
h1 {{ font-size: 20pt; color: #1f4f86; border-bottom: 2px solid #2f6fb0; padding-bottom: 4px; }}
h2 {{ font-size: 15pt; color: #1f4f86; margin-top: 1.4em; }} h3 {{ font-size: 12pt; }} h4,h5,h6 {{ font-size: 11pt; }}
.chapter {{ page-break-before: always; }}
table {{ border-collapse: collapse; width: 100%; margin: .6em 0; font-size: 8.4pt; page-break-inside: auto; }}
th, td {{ border: 1px solid #c9d6e6; padding: 3px 5px; vertical-align: top; text-align: left; word-break: break-word; }}
th {{ background: #eef5fc; }} tr {{ page-break-inside: avoid; }}
td.id {{ white-space: nowrap; word-break: normal; }} del {{ color: #7a8699; }}
pre {{ background: #f5f9fd; border: 1px solid #dce7f3; padding: 6px 8px; font-size: 7.6pt; white-space: pre-wrap; word-break: break-word; }}
code {{ font-size: .9em; background: #f0f4f9; padding: 0 2px; }}
.mm {{ font-size: 8.5pt; color: #4a5b70; margin-bottom: 0; }}
.intro {{ color: #4a5b70; font-style: italic; }}
.cover {{ height: 250mm; display: flex; flex-direction: column; justify-content: center; }}
.cover h1 {{ border: 0; font-size: 26pt; }}
.shots {{ display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }}
.shots figure {{ margin: 0; page-break-inside: avoid; }} .shots img {{ width: 100%; border: 1px solid #ccd; }}
.shots figcaption {{ font-size: 8pt; color: #4a5b70; }}
.todo-box {{ border: 2px dashed #2f6fb0; padding: 10px; margin-top: 12px; }}
.blank {{ border: 1px solid #c9d6e6; height: 205mm; }}
.log {{ font-size: 7.4pt; }}
</style></head><body>
<div class="cover">
<p>Software Engineering - Teacher-Supervised Individual Study #01</p>
<h1>Vibe-Coded Personal Website<br>01_Report</h1>
<p><b>Student:</b> Kanshin Arseniy (KBTU)<br><b>Public URL:</b> https://arseniykanshin.free.je<br>
<b>Repository:</b> https://github.com/lowkey880/kanshin-personal-site (tag <code>v1.0</code> → <code>{tag}</code>)<br>
<b>Launch date:</b> 2026-12-06<br><b>AI tool:</b> Claude Code (VS Code extension), models Claude Opus 5.5 / Sonnet 5.5</p>
<h2>Contents</h2><ol>{toc}</ol>
</div>
{body}
</body></html>"""
    out.parent.mkdir(parents=True, exist_ok=True)
    out.write_text(page, encoding="utf-8")
    print(f"wrote {out} ({len(page) // 1024} KB)")
    return 0


if __name__ == "__main__":
    sys.exit(main())
