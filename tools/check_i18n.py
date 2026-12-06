#!/usr/bin/env python3
"""Check that every key exists in all three languages (AC-17, NFR-07).

Checks htdocs/i18n/{kk,ru,en}.json (flattened dot keys) and every translatable field
({"en":…,"ru":…,"kk":…}) inside htdocs/content/*.json. Keys starting with "_" are
metadata and ignored. Exit code 1 if anything is missing or empty.

Also checks (added 2026-12-06):
- pipe-separated lists ("a|b|c", e.g. ui.months, home.roles) have the same number of items
  in every language, so index-based lookups (month 11 = November) stay aligned;
- no word mixes Cyrillic and Latin letters (typo such as "Стarttan").
"""
import re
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


MIXED = re.compile(r"\w+")
CYR = re.compile(r"[А-Яа-яЁёӘәҒғҚқҢңӨөҰұҮүҺһІі]")
LAT = re.compile(r"[A-Za-z]")


def mixed_words(text):
    return [w for w in MIXED.findall(text) if CYR.search(w) and LAT.search(w)]


def check_lists_and_scripts():
    problems = []
    flat = {lang: flatten(json.loads((ROOT / "i18n" / f"{lang}.json").read_text("utf-8"))) for lang in LANGS}
    for key in sorted(flat["en"]):
        vals = {lang: flat[lang].get(key) for lang in LANGS}
        if key.startswith("plural."):
            # plural forms: en one|other, ru one|few|many, kk one form (see plural() in lib/i18n.php)
            need = {"en": 2, "ru": 3, "kk": 1}
            for lang, v in vals.items():
                if not isinstance(v, str) or len(v.split("|")) != need[lang]:
                    problems.append(f"plural {key} ({lang}): needs {need[lang]} form(s) separated by |")
            continue
        if all(isinstance(v, str) for v in vals.values()) and any("|" in v for v in vals.values()):
            counts = {lang: len(v.split("|")) for lang, v in vals.items()}
            if len(set(counts.values())) > 1:
                problems.append(f"list {key}: item counts differ {counts}")
    for lang in LANGS:
        for key, v in flat[lang].items():
            if isinstance(v, str):
                for w in mixed_words(v):
                    problems.append(f"i18n/{lang}.json {key}: mixed Cyrillic/Latin word '{w}'")
    for f in sorted((ROOT / "content").glob("*.json")):
        def walk(node, path):
            if isinstance(node, dict):
                for k, v in node.items():
                    if not k.startswith("_"):
                        walk(v, f"{path}.{k}")
            elif isinstance(node, list):
                for i, v in enumerate(node):
                    walk(v, f"{path}[{i}]")
            elif isinstance(node, str):
                for w in mixed_words(node):
                    problems.append(f"{path}: mixed Cyrillic/Latin word '{w}'")
        walk(json.loads(f.read_text("utf-8")), f"content/{f.name}")
    return problems


def check_content():
    problems, counter = [], [0]
    for f in sorted((ROOT / "content").glob("*.json")):
        walk_content(json.loads(f.read_text("utf-8")), f"content/{f.name}", problems, counter)
    return problems, counter[0]


def main():
    p1, n1 = check_ui()
    p2, n2 = check_content()
    problems = p1 + p2 + check_lists_and_scripts()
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
