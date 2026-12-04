#!/usr/bin/env python3
"""Read-only A00 measurements. Offline; no app execution or external link requests.

Print JSON to stdout. Counts are a snapshot, never a second coverage registry.
"""
import collections
import hashlib
import json
import re
import subprocess
from pathlib import Path
from urllib.parse import unquote, urlsplit

ROOT = Path(__file__).resolve().parents[3]


def measure(root=ROOT):
    records = []
    shards = sorted((root / 'docs/17-indexes/registry').glob('*.jsonl'))
    for path in shards:
        records.extend(json.loads(line) for line in path.read_text().splitlines())
    state = json.loads((root / 'docs/00-governance/ANALYSIS-STATE.json').read_text())
    required = ['AGENTS.md'] + [
        'docs/00-governance/' + name for name in (
            'RESUME.md', 'ANALYSIS-STATE.json', 'ANALYSIS-PLAN.md', 'REGISTRY.md',
            'BASELINE.md', 'PROTOCOL.md', 'COMPREHENSIVE-AUDIT.md')
    ] + ['docs/CHANGELOG.md', 'docs/KNOWN-ISSUES.md',
         'docs/13-testing/TEST-MATRIX.md', 'docs/13-testing/checks/validate_docs.py']
    inputs = {p: {'bytes': len((root / p).read_bytes()),
                  'sha256': hashlib.sha256((root / p).read_bytes()).hexdigest()}
              for p in required}
    missing, checked = [], 0
    for path in sorted((root / 'docs').rglob('*.md')):
        in_fence = False
        for number, line in enumerate(path.read_text().splitlines(), 1):
            if re.match(r'^\s*(```|~~~)', line):
                in_fence = not in_fence
                continue
            if in_fence:
                continue
            for match in re.finditer(r'!?\[[^\]\n]*\]\(([^\s)]+)(?:\s+[^)]*)?\)', line):
                target = match.group(1).strip('<>')
                parts = urlsplit(target)
                if parts.scheme or parts.netloc or not parts.path:
                    continue
                checked += 1
                dest = (path.parent / unquote(parts.path)).resolve()
                if not dest.exists():
                    missing.append({'document': path.relative_to(root).as_posix(),
                                    'line': number, 'target': target})
    counts = {t: dict(collections.Counter(r['status'] for r in records if r['type'] == t))
              for t in sorted({r['type'] for r in records})}
    return {
        'method': 'all active JSONL rows; inline relative Markdown file targets outside fences',
        'documentation_head': subprocess.check_output(['git', 'rev-parse', 'HEAD'], cwd=root).decode().strip(),
        'target_source_sha': state['target_source_sha'],
        'required_inputs': inputs,
        'registry_shards': len(shards), 'registry_rows': len(records), 'status_by_type': counts,
        'dependency_states': dict(collections.Counter(r['dependency_state'] for r in records)),
        'freshness': dict(collections.Counter(r['source_freshness'] for r in records)),
        'local_inline_links_checked': checked, 'missing_local_file_targets': missing,
        'preserve_resume': {k: state[k] for k in ('last_batch', 'current_unit', 'next_action')},
        'limitations': ['No external URLs, Markdown anchors, reference-style links, dynamic dependencies or semantic correctness tested.',
                        'Counts across types cannot be combined into a project coverage percentage.',
                        'Input hashes identify bytes read; they are not proof of semantic review.']}


if __name__ == '__main__':
    print(json.dumps(measure(), ensure_ascii=False, indent=2))
