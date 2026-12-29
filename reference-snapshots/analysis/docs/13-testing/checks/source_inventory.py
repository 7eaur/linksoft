#!/usr/bin/env python3
"""Offline A01 inventory from pinned Git objects. Never executes PHP/SQL.

Writes one baseline CSV.gz and two complete metadata deltas, not another registry.
Line counts are byte LF counts plus a final unterminated line. Sensitive-named
files are metadata-only. PHP symbol candidates are lexical, not AST coverage.
"""
import collections
import csv
import gzip
import hashlib
import io
import json
import re
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[3]
BASE = 'd166a513988abce8b705de057665f63a3fe04e70'
TARGET = 'b405dd9107583929ea280e091a945f0ced4ccba8'
OBSERVED = '55e286591ac09b60129153c364212d4d5f1067aa'
OUT = ROOT / 'docs/17-indexes/inventory'


def git(*args):
    return subprocess.check_output(['git', *args], cwd=ROOT)


def tree(ref):
    out = {}
    for item in git('ls-tree', '-r', '-l', '-z', ref).split(b'\0'):
        if not item:
            continue
        meta, path = item.split(b'\t', 1)
        mode, kind, oid, size = meta.decode().split()
        out[path.decode()] = {'mode': mode, 'kind': kind, 'blob_sha': oid,
                              'bytes': int(size) if size != '-' else ''}
    return out


def category(path):
    if '/vendor/' in path or '/node_modules/' in path:
        return 'third_party_path'
    if '/storage/' in path or '/bootstrap/cache/' in path:
        return 'runtime_or_cache_path'
    if '/assets/' in path:
        return 'asset_path_origin_unconfirmed'
    if '/app/' in path:
        return 'application_logic'
    if path.startswith('docs/'):
        return 'documentation'
    return 'other_origin_unconfirmed'


def sensitive(path):
    # No private values are inspected or emitted. Paths and Git metadata only.
    return bool(re.search(r'(^|/)(\.env(?:\.|$)|.*(?:credential|secret|service.account|firebase.adminsdk)|.*\.(?:pem|key|p12)$)', path, re.I)) or path.endswith('.sql')


def inventory():
    OUT.mkdir(parents=True, exist_ok=True)
    versions = {s: tree(s) for s in (BASE, TARGET, OBSERVED)}
    registry = [json.loads(line) for p in (ROOT / 'docs/17-indexes/registry').glob('*.jsonl')
                for line in p.read_text().splitlines()]
    docs = collections.defaultdict(set)
    for r in registry:
        if r['type'] in ('file', 'view') and r['doc_path']:
            docs[r['source_path']].add(r['doc_path'])
    fields = ['path', 'mode', 'kind', 'bytes', 'blob_sha', 'lines', 'line_result',
              'classification', 'registered_doc_paths']
    metrics, symbols = {}, []
    blobs = {}
    all_entries = {}
    for entries in versions.values():
        for path, entry in entries.items():
            all_entries[(path, entry['blob_sha'])] = entry
    # Only candidate application source/config/routes/tests/views are read.
    # Other text line counts remain an explicit A01 gap, not an exclusion claim.
    prefixes = tuple('project/project/' + x + '/' for x in
                     ('app', 'config', 'routes', 'tests', 'database', 'resources', 'bootstrap'))
    for (path, oid), entry in all_entries.items():
        if sensitive(path):
            metrics[(path, oid)] = ('', 'METADATA_ONLY_SENSITIVE_PATH')
        elif entry['kind'] != 'blob':
            metrics[(path, oid)] = ('', 'NOT_A_BLOB')
        elif path.startswith(prefixes) and Path(path).suffix in ('.php', '.json', '.js', '.css'):
            raw = blobs.setdefault(oid, git('cat-file', 'blob', oid))
            if b'\0' in raw:
                metrics[(path, oid)] = ('', 'BINARY_NUL')
            else:
                lines = raw.count(b'\n') + bool(raw and not raw.endswith(b'\n'))
                metrics[(path, oid)] = (lines, 'MEASURED_LF')
        else:
            metrics[(path, oid)] = ('', 'NOT_MEASURED_OUTSIDE_SOURCE_SUBSET')

    def row(path, entry):
        lines, result = metrics[(path, entry['blob_sha'])]
        return dict(path=path, **entry, lines=lines, line_result=result,
                    classification=category(path), registered_doc_paths=';'.join(sorted(docs[path])))

    def csv_bytes(rows, names):
        stream = io.StringIO(newline='')
        writer = csv.DictWriter(stream, fieldnames=names, lineterminator='\n')
        writer.writeheader()
        writer.writerows(rows)
        return stream.getvalue().encode()

    baseline_raw = csv_bytes((row(p, e) for p, e in sorted(versions[BASE].items())), fields)
    (OUT / 'A01-baseline-files.csv.gz').write_bytes(gzip.compress(baseline_raw, mtime=0))
    deltas = {}
    for label, old, new in [('baseline-target', BASE, TARGET), ('target-observed', TARGET, OBSERVED)]:
        changes = []
        for path in sorted(versions[old].keys() | versions[new].keys()):
            a, b = versions[old].get(path), versions[new].get(path)
            if a == b:
                continue
            r = row(path, b or a)
            r.update(change='A' if a is None else 'D' if b is None else 'M',
                     previous_blob_sha=a['blob_sha'] if a else '', source_sha=new)
            changes.append(r)
        (OUT / ('A01-' + label + '.csv')).write_bytes(csv_bytes(changes, ['change', 'source_sha', 'previous_blob_sha'] + fields))
        deltas[label] = {'files': len(changes), 'statuses': dict(collections.Counter(r['change'] for r in changes))}
        rebuilt = dict(versions[old])
        for r in changes:
            if r['change'] == 'D':
                del rebuilt[r['path']]
            else:
                rebuilt[r['path']] = {k: r[k] for k in ('mode', 'kind', 'blob_sha', 'bytes')}
        assert rebuilt == versions[new], label

    # Complete tracked app/*.php filename scope, lexical class/function candidates.
    # Comments/strings may match; do not label the result as a true symbol denominator.
    for ref, entries in versions.items():
        for path, e in sorted(entries.items()):
            if not path.startswith('project/project/app/') or not path.endswith('.php') or sensitive(path):
                continue
            text = blobs[e['blob_sha']].decode('utf-8')
            for n, line in enumerate(text.splitlines(), 1):
                for match in re.finditer(r'\b(class|interface|trait|enum|function)\s+(&\s*)?([A-Za-z_][A-Za-z_0-9]*)', line):
                    symbols.append({'source_sha': ref, 'path': path, 'line': n,
                                    'kind': match[1], 'candidate': match[3], 'blob_sha': e['blob_sha']})
    symraw = csv_bytes(symbols, ['source_sha', 'path', 'line', 'kind', 'candidate', 'blob_sha'])
    (OUT / 'A01-php-symbol-candidates.csv.gz').write_bytes(gzip.compress(symraw, mtime=0))
    summary = {
        'batch': 'A01-R01', 'documentation_head': git('rev-parse', 'HEAD').decode().strip(),
        'method': 'git ls-tree -r -l -z for complete pinned trees; exact delta reconstruction',
        'versions': {ref: {'tree_sha': git('rev-parse', ref + '^{tree}').decode().strip(),
                           'tracked_files': len(entries),
                           'top_level': dict(collections.Counter(p.split('/')[0] for p in entries)),
                           'classification': dict(collections.Counter(category(p) for p in entries)),
                           'line_results': dict(collections.Counter(metrics[(p, e['blob_sha'])][1] for p, e in entries.items())),
                           'app_php_files': sum(p.startswith('project/project/app/') and p.endswith('.php') for p in entries),
                           'php_symbol_candidates': sum(r['source_sha'] == ref for r in symbols),
                           'registered_file_view_paths': sum(bool(docs[p]) for p in entries)}
                     for ref, entries in versions.items()},
        'deltas': deltas, 'checks': {'all_tree_entries_parsed': True, 'both_delta_reconstructions': True,
                                    'baseline_csv_rows': len(list(csv.DictReader(io.StringIO(baseline_raw.decode()))))},
        'limitations': ['No AST/symbol completeness, semantic file review or live deployment verification.',
                        'Not every text file has a line count. Sensitive-named files and SQL are metadata-only.',
                        'Classifications describe paths, not proof of original authorship or licenses.',
                        'Registered document links do not prove semantic completeness or freshness.'],
        'artifacts': {p.name: {'bytes': p.stat().st_size, 'sha256': hashlib.sha256(p.read_bytes()).hexdigest()}
                      for p in sorted(OUT.glob('A01-*')) if p.name != 'A01-measurements.json'}}
    (OUT / 'A01-measurements.json').write_text(json.dumps(summary, ensure_ascii=False, indent=2) + '\n')
    print(json.dumps(summary, ensure_ascii=False))


if __name__ == '__main__':
    inventory()
