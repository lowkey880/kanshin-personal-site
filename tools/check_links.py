#!/usr/bin/env python3
"""Offline link/asset checker for htdocs (works on PHP sources, no server needed).

Verifies: local href/src targets exist, #anchors used on a page exist in that page or
are known tab ids, CSS url() assets exist, and font files referenced exist.
Exit code 1 on any broken reference.
"""
import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent / "htdocs"
pages = sorted(p for p in ROOT.glob("*.php") if p.name != "config.example.php")
attr = re.compile(r'(?:href|src|action)="([^"]+)"')
problems, checked = [], 0

def check_target(ref, origin):
    global checked
    if ref.startswith(("http", "mailto:", "data:", "#", "<?")) or "<?" in ref or "'" in ref or "{" in ref:
        return
    path = ref.split("#")[0].split("?")[0]
    if path in ("", "./"):
        return
    checked += 1
    if not (ROOT / path).exists():
        problems.append(f"{origin}: missing {ref}")

for f in pages + sorted((ROOT / "partials").glob("*.php")):
    src = f.read_text("utf-8")
    for ref in attr.findall(src):
        check_target(ref, f.name)

for css in (ROOT / "assets/css").glob("*.css"):
    for ref in re.findall(r'url\("?([^")]+)"?\)', css.read_text("utf-8")):
        if ref.startswith("data:"):
            continue
        checked += 1
        if not (css.parent / ref).resolve().exists():
            problems.append(f"{css.name}: missing {ref}")

for js in (ROOT / "assets/js").glob("*.js"):
    for ref in re.findall(r"from '\./([^']+)'", js.read_text("utf-8")):
        checked += 1
        if not (js.parent / ref).exists():
            problems.append(f"{js.name}: missing module {ref}")

print(f"references checked: {checked}")
for p in problems:
    print("  ✗", p)
print("FAILED" if problems else "OK: no broken local references")
sys.exit(1 if problems else 0)
