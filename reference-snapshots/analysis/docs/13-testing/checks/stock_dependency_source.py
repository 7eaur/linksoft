#!/usr/bin/env python3
"""Check stock-scope identities and selected consumer -> dependency edges.

Offline source/registry checks only. No PHP, database or external connections.
Print JSON; exit nonzero for missing evidence/identity/required registered edge.
"""
import json
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[3]
SHA = 'b405dd9107583929ea280e091a945f0ced4ccba8'
PREFIX = 'project/project/'
CONTROLLER = PREFIX + 'app/Http/Controllers/Admin/Module/CardServiceCodeController.php'
SAMPLE = PREFIX + 'app/Traits/Sample.php'
CODE = PREFIX + 'app/Models/Code.php'
EXPORT = PREFIX + 'app/Exports/CodeExport.php'
IMPORT = PREFIX + 'app/Imports/CodeImport.php'
HELPERS = PREFIX + 'app/Helpers/helpers.php'
ALIASES = {f'CARDS-STOCK-0{n}': f'SCOPE:CARDS-STOCK-0{n}' for n in (1, 2)}


def requirements():
    # Both a reference/import and an actual use are required where applicable.
    out = []
    for dependency, needles in [
        (EXPORT, ['use App\\Exports\\CodeExport;', 'new CodeExport($data)']),
        (IMPORT, ['use App\\Imports\\CodeImport;', 'new CodeImport($data)']),
        (PREFIX + 'app/Models/CardService.php', ['use App\\Models\\CardService;', 'CardService::']),
        (CODE, ['use App\\Models\\Code;', 'Code::']),
        (SAMPLE, ['use App\\Traits\\Sample;', 'use Sample;', '$this->csvSampleDownload(']),
        (PREFIX + 'app/Http/Controllers/Controller.php',
         ['use App\\Http\\Controllers\\Controller;', 'extends Controller']),
        ('VIEW:' + PREFIX + 'resources/views/admin/card/code/index.blade.php',
         ["view('admin.card.code.index', $data)"]),
        (HELPERS, ['dateTime(', 'basicControl()']),
    ]:
        out.append((CONTROLLER, dependency, needles))
    out += [(IMPORT, CODE, ['use App\\Models\\Code;', 'Code::firstOrCreate(']),
            (EXPORT, CODE, ['use App\\Models\\Code;', 'Code::where(']),
            (EXPORT, HELPERS, ['basicControl()', 'dateTime(']),
            (CODE, 'DB:codes', ['class Code extends Model', 'morphTo()'])]
    for name in ('CardServiceController', 'TopUpServiceController'):
        out.append((PREFIX + 'app/Http/Controllers/Admin/Module/' + name + '.php',
                    SAMPLE, ['use App\\Traits\\Sample;', 'use Upload, Sample;', '$this->csvSampleDownload(']))
    return out


def main():
    rows = [json.loads(line) for p in (ROOT / 'docs/17-indexes/registry').glob('*.jsonl')
            for line in p.read_text().splitlines()]
    by_id = {r['id']: r for r in rows}
    cache, checks = {}, []

    def source(path):
        if path not in cache:
            cache[path] = subprocess.check_output(['git', 'show', SHA + ':' + path], cwd=ROOT).decode()
        return cache[path]

    for alias, identity in ALIASES.items():
        r = by_id[identity]
        doc = (ROOT / r['doc_path']).read_text()
        checks.append({'id': alias + '-identity', 'registry_id': identity,
                       'passed': alias in r['aliases'] and alias in doc,
                       'kind': 'HISTORICAL_SCOPE_IDENTITY_NOT_RUNTIME_EDGE', 'document': r['doc_path']})
    for consumer, dependency, needles in requirements():
        c = 'FILE:' + consumer
        d = dependency if dependency.startswith(('VIEW:', 'DB:')) else 'FILE:' + dependency
        text = source(consumer)
        evidence_ok = all(needle in text for needle in needles)
        if consumer == CODE:
            model = source(PREFIX + 'vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php')
            evidence_ok &= '$table' not in text and 'Str::snake(Str::pluralStudly(class_basename($this)))' in model
        if dependency == HELPERS:
            helper = source(HELPERS)
            evidence_ok &= 'function dateTime(' in helper and 'function basicControl(' in helper
        checks.append({'id': c + ' -> ' + d, 'passed': bool(evidence_ok and d in by_id[c]['dependencies']),
                       'kind': 'SOURCE_EDGE_OR_ORM_CONVENTION_NOT_RUNTIME_TEST', 'source_path': consumer,
                       'matching_lines': [n for n, line in enumerate(text.splitlines(), 1)
                                          if any(needle in line for needle in needles)]})
    dangling = [{'id': r['id'], 'reference': x} for r in rows
                for x in r['unresolved_dependencies'] if x in ALIASES]
    checks.append({'id': 'no-unresolved-legacy-scope-identities', 'passed': not dangling,
                   'kind': 'IDENTITY_RESOLUTION_ONLY', 'remaining': dangling})
    result = {'batch': 'A02-R03', 'source_sha': SHA, 'checks': checks,
              'counts': {'pass': sum(c['passed'] for c in checks), 'fail': sum(not c['passed'] for c in checks)},
              'direct_edge_requirements': len(requirements()), 'inspected_source_paths': sorted(cache),
              'limits': ['These are selected required edges, not a complete dynamic dependency graph.',
                         'Historical scope references are not converted into runtime dependencies.',
                         'No PHP/DB/CSV/download/browser/authorization or transaction test.']}
    print(json.dumps(result, ensure_ascii=False, indent=2))
    return bool(result['counts']['fail'])


if __name__ == '__main__':
    raise SystemExit(main())
