#!/usr/bin/env python3
"""Guard selected customer/admin Blade JavaScript UI sinks against inline English prose."""
import pathlib
import re
import sys

root = pathlib.Path(__file__).resolve().parents[2]
sinks = re.compile(
    r"""(?:\.text\(\s*|Notify\.(?:success|failure|warning|info)\(\s*|placeholder:\s*|aria-label=)"""
    r"""(?P<quote>['"\x60])(?P<value>[A-Za-z][^'"\x60\n]*)(?P=quote)"""
)
found = []
for path in sorted((root / "resources/views").rglob("*.blade.php")):
    for no, line in enumerate(path.read_text().splitlines(), 1):
        for hit in sinks.finditer(line):
            value = hit["value"]
            # A single token may be configuration, not copy. Keep known copy regressions.
            if not re.search(r"[A-Za-z]{2,}\s+[A-Za-z]{2,}", value) and value not in {"Coppied", "Copied", "Copied: ${copyText.value}"}:
                continue
            found.append(f"{path.relative_to(root)}:{no}: {value}")
print("\n".join(found) if found else "No unlocalized copy in selected Blade UI sinks.")
sys.exit(bool(found))
