#!/usr/bin/env python3
"""Conservative AR/EN JSON vocabulary and literal-call audit; not a runtime coverage metric."""
import collections
import json
import pathlib
import re
import sys

ROOT = pathlib.Path(__file__).resolve().parents[2]
duplicates = collections.defaultdict(list)
def read_catalog(locale):
    def decode(items):
        out = {}
        for key, value in items:
            if key in out:
                duplicates[locale].append(key)
            out[key] = value
        return out
    return json.loads((ROOT / f"resources/lang/{locale}.json").read_text(), object_pairs_hook=decode)

ar, en = read_catalog("ar"), read_catalog("en")
# ASCII boundaries allow an adjacent Arabic conjunction before :maximum.
tok = re.compile(r"\[\[[^\[\]]+\]\]|\{\{[^{}]+\}\}|(?<![A-Za-z0-9_]):[A-Za-z_][A-Za-z_0-9]*|%(?:\d+\$)?[sdif]")
first = set(ar) & set(en)
blank = {l: sorted(k for k, v in d.items() if not isinstance(v, str) or not v.strip()) for l, d in (("ar", ar), ("en", en))}
bad = sorted(k for k in first if isinstance(ar[k], str) and isinstance(en[k], str) and
             collections.Counter(tok.findall(ar[k])) != collections.Counter(tok.findall(en[k])))
calls = re.compile(r"""(?<![\w$>:])(?:__|trans|trans_choice|@lang)\s*\(\s*(?P<q>['"])(?P<x>(?:\\.|(?!(?P=q))[^\\\n])*)(?P=q)""")
flash = re.compile(r"""->with\(\s*['"](?:success|error|warning|alert)['"]\s*,\s*(?P<q>['"])(?P<x>(?:\\.|(?!(?P=q))[^\\\n])*)(?P=q)\s*\)""")
hits = {"helpers":0,"flash":0}
unknown = {"helpers":collections.defaultdict(list), "flash":collections.defaultdict(list)}
for base in ("app", "resources/views"):
    for file in sorted((ROOT / base).rglob("*.php")):
        for lineno, line in enumerate(file.read_text().splitlines(), 1):
            for label, scanner in (("helpers",calls), ("flash",flash)):
                for match in scanner.finditer(line):
                    key = match["x"].replace("\\'", "'").replace('\\"', '"')
                    if not key or (match["q"] == '"' and "$" in key) or re.fullmatch(r"[\w-]+(?:\.[\w-]+)+",key):
                        continue
                    hits[label] += 1
                    if key not in first and re.search("[A-Za-z]",key):
                        unknown[label][key].append(f"{file.relative_to(ROOT)}:{lineno}")
report = {
    "entries": {"ar":len(ar),"en":len(en)},
    "duplicates": dict(duplicates),
    "missing_ar": sorted(set(en) - set(ar)),
    "missing_en": sorted(set(ar) - set(en)),
    "blank": blank, "placeholder_mismatches": bad,
    "scanned_literal_sites": hits,
    "uncovered_english_literal_candidates": unknown,
    "limits": ["PHP/Blade literal calls and static flash messages only",
               "not JS dynamic keys, Laravel groups, database content, or semantic acceptance"],
}
print(json.dumps(report, ensure_ascii=False, indent=2))
sys.exit(bool(duplicates or report["missing_ar"] or report["missing_en"] or any(blank.values()) or bad))
