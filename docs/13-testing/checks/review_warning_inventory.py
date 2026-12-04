#!/usr/bin/env python3
"""Enumerate every validator warning without silently resolving semantic gaps.

Offline metadata only. Historical labels are not automatically product edges.
"""
import collections
import json
from pathlib import Path
from review_governance import measure


def run():
    root = Path(__file__).resolve().parents[3]
    result = measure(root)
    warnings = []
    for path in sorted((root / 'docs/17-indexes/registry').glob('*.jsonl')):
        for line, raw in enumerate(path.read_text().splitlines(), 1):
            row = json.loads(raw)
            if not row['unresolved_dependencies']:
                continue
            refs = row['unresolved_dependencies']
            historical = [r for r in refs if r in ('T1', 'T2', 'T3', 'T4') or r.startswith('T3-')]
            warnings.append(dict(id=row['id'], type=row['type'], shard=path.name,
                                 line=line, references=refs,
                                 disposition='RETAIN_HISTORY_REQUIRES_SOURCE_MAPPING' if len(historical) == len(refs)
                                 else 'RETAIN_UNVERIFIED_CONTRACT_OR_CONSUMERS',
                                 document=row['doc_path']))
    result.update(warning_rows=len(warnings), warning_references=sum(len(w['references']) for w in warnings),
                  warnings_by_type=dict(collections.Counter(w['type'] for w in warnings)),
                  warnings_by_disposition=dict(collections.Counter(w['disposition'] for w in warnings)),
                  warning_inventory=warnings)
    result['limitations'].append('Disposition is a triage category, not resolution, severity or acceptance. A08 rows remain untouched.')
    return result


if __name__ == '__main__':
    print(json.dumps(run(), ensure_ascii=False, indent=2))
