#!/usr/bin/env python3
"""Check that every key exists in all three languages (AC-17, NFR-07).

Checks htdocs/i18n/{kk,ru,en}.json (flattened dot keys) and every translatable field
({"en":…,"ru":…,"kk":…}) inside htdocs/content/*.json. Keys starting with "_" are
metadata and ignored. Exit code 1 if anything is missing or empty.
"""
import json
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent / "htdocs"
LANGS = ("kk", "ru", "en")


def flatten(node, prefix=""):
    out = {}
    if isinstance(node, dict):
        for k, v in node.items():
            if k.startswith("_"):
                continue
            out.update(flatten(v, f"{prefix}{k}."))
    else:
        out[prefix[:-1]] = node
    return out


def check_ui():
    problems = []
    flat = {}
    for lang in LANGS:
        flat[lang] = flatten(json.loads((ROOT / "i18n" / f"{lang}.json").read_text("utf-8")))
    all_keys = set().union(*[set(f) for f in flat.values()])
    for key in sorted(all_keys):
        for lang in LANGS:
            val = flat[lang].get(key)
            if val is None:
                problems.append(f"i18n/{lang}.json: missing key {key}")
            elif isinstance(val, str) and not val.strip():
                problems.append(f"i18n/{lang}.json: empty value for {key}")
    return problems, len(all_keys)


def walk_content(node, path, problems, counter):
    if isinstance(node, dict):
        keys = set(node)
        if keys & set(LANGS):  # a translatable field
            counter[0] += 1
            for lang in LANGS:
                v = node.get(lang)
                if v is None or (isinstance(v, str) and not v.strip()):
                    problems.append(f"{path}: missing '{lang}'")
            return
        for k, v in node.items():
            if k.startswith("_"):
                continue
            walk_content(v, f"{path}.{k}", problems, counter)
    elif isinstance(node, list):
        for i, v in enumerate(node):
            walk_content(v, f"{path}[{i}]", problems, counter)


def check_content():
    problems, counter = [], [0]
    for f in sorted((ROOT / "content").glob("*.json")):
        walk_content(json.loads(f.read_text("utf-8")), f"content/{f.name}", problems, counter)
    return problems, counter[0]


def main():
    p1, n1 = check_ui()
    p2, n2 = check_content()
    problems = p1 + p2
    print(f"UI keys checked: {n1}; translatable content fields checked: {n2}")
    for p in problems:
        print("  ✗", p)
    if problems:
        print(f"FAILED: {len(problems)} problem(s)")
        return 1
    print("OK: all keys present in kk, ru, en")
    return 0


if __name__ == "__main__":
    sys.exit(main())
