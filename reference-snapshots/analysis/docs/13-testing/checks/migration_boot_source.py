#!/usr/bin/env python3
"""Pinned migration-file/history/boot comparison. Never executes PHP, SQL or shell.

Only strict migration filenames are exported from the shipped `migrations`
journal. No row IDs, batch values, other INSERT data or PHP string values are
exported. PHP call scanning is bounded lexical evidence, not an AST or simulator.
"""
import json
import re
import subprocess
import sys
from collections import Counter, defaultdict
from pathlib import Path

sys.dont_write_bytecode = True
from ddl_source_census import statements, group, split_parts, upper, parse_sql

ROOT = Path(__file__).resolve().parents[3]
REFS = ['d166a513988abce8b705de057665f63a3fe04e70',
        'b405dd9107583929ea280e091a945f0ced4ccba8',
        '55e286591ac09b60129153c364212d4d5f1067aa']
MIGRATION = re.compile(r'\d{4}_\d{2}_\d{2}_\d{6}_[A-Za-z0-9_.-]+')
TABLE = re.compile(r'[A-Za-z_][A-Za-z0-9_]*')


def journal_names(sql):
    names, unsupported = [], []
    for st in statements(sql):
        if len(st) < 4 or upper(st[0]) != 'INSERT' or upper(st[1]) != 'INTO' or st[2][1] != 'migrations':
            continue
        if st[3][:2] != ('symbol', '('):
            unsupported.append({'line': st[0][2], 'kind': 'MIGRATION_JOURNAL_COLUMNS_NOT_EXPLICIT'})
            continue
        columns, end = group(st, 3)
        columns = [t[1] for t in columns if t[0] == 'id']
        if 'migration' not in columns or end >= len(st) or upper(st[end]) != 'VALUES':
            unsupported.append({'line': st[0][2], 'kind': 'MIGRATION_JOURNAL_SHAPE_NOT_SUPPORTED'})
            continue
        index = columns.index('migration')
        for row in split_parts(st[end + 1:]):
            values, _ = group(row, 0)
            values = list(split_parts(values))
            item = values[index] if index < len(values) else []
            if len(item) == 1 and item[0][0] == 'string' and MIGRATION.fullmatch(item[0][1]):
                names.append(item[0][1])
            else:
                unsupported.append({'line': row[0][2], 'kind': 'MIGRATION_NAME_NOT_ALLOWLISTED'})
    return {'names': sorted(set(names)), 'name_occurrences': len(names),
            'duplicate_names': sorted(n for n, count in Counter(names).items() if count > 1),
            'unsupported': unsupported}


PHP_TOKEN = re.compile(
    r"//[^\n]*|/\*[\s\S]*?\*/|\#[^\n]*|'(?:\\.|[^'\\])*'|\"(?:\\.|[^\"\\])*\"|"
    r"[A-Za-z_][A-Za-z0-9_]*|::|->|\S")


def php_calls(text):
    tokens = []
    for m in PHP_TOKEN.finditer(text):
        value = m[0]
        if value.startswith(('//', '/*', '#')):
            continue
        kind = 'string' if value[:1] in {'\"', "'"} else 'word' if re.fullmatch(r'[A-Za-z_][A-Za-z0-9_]*', value) else 'symbol'
        tokens.append((kind, value[1:-1] if kind == 'string' else value, text.count('\n', 0, m.start()) + 1))
    ranges, calls, unsupported = [], [], []
    for i in range(len(tokens) - 1):
        if tokens[i][:2] != ('word', 'function') or tokens[i + 1][1] not in {'up', 'down'}:
            continue
        begin = next((j for j in range(i + 2, len(tokens)) if tokens[j][1] in {'{', ';'}), None)
        if begin is None or tokens[begin][1] != '{':
            unsupported.append({'line': tokens[i][2], 'kind': 'METHOD_BODY_NOT_FOUND'})
            continue
        depth, end = 0, None
        for j in range(begin, len(tokens)):
            if tokens[j][:2] == ('symbol', '{'):
                depth += 1
            elif tokens[j][:2] == ('symbol', '}'):
                depth -= 1
                if depth == 0:
                    end = j
                    break
        if end is None:
            unsupported.append({'line': tokens[i][2], 'kind': 'METHOD_BODY_UNCLOSED'})
        else:
            ranges.append((begin, end, tokens[i + 1][1]))
    for i in range(len(tokens) - 4):
        facade, op, method, opening, arg = tokens[i:i + 5]
        if facade[0] != 'word' or facade[1] not in {'Schema', 'DB'} or op[1] != '::' or method[0] != 'word' or opening[1] != '(':
            continue
        scope = next((name for start, end, name in ranges if start < i < end), 'OUTSIDE_UP_DOWN')
        if facade[1] == 'DB' and method[1] in {'statement', 'unprepared'}:
            calls.append({'facade': 'DB', 'method': method[1], 'scope': scope, 'line': facade[2], 'raw_sql': 'NOT_EXPORTED_OR_INTERPRETED'})
            continue
        allowed = {'create', 'table', 'drop', 'dropIfExists', 'rename', 'hasTable', 'hasColumn'} if facade[1] == 'Schema' else {'table'}
        if method[1] not in allowed:
            if facade[1] == 'Schema':
                unsupported.append({'line': facade[2], 'kind': 'SCHEMA_METHOD_NOT_INTERPRETED'})
            continue
        call = {'facade': facade[1], 'method': method[1], 'scope': scope, 'line': facade[2]}
        literal = arg[0] == 'string' and TABLE.fullmatch(arg[1]) and i + 5 < len(tokens) and tokens[i + 5][1] in {',', ')'}
        if literal:
            call['table'] = arg[1]
        else:
            call['table'] = 'DYNAMIC_OR_NON_SIMPLE_ARGUMENT'
        calls.append(call)
    if '<<<' in text:
        unsupported.append({'kind': 'HEREDOC_NOT_SUPPORTED'})
    return {'calls': calls, 'unsupported': unsupported,
            'method_ranges': [{'name': name, 'start_line': tokens[start][2], 'end_line': tokens[end][2]} for start, end, name in ranges]}


def boot_selection(text):
    lines = text.splitlines()
    bindings = {}
    for line in lines:
        m = re.fullmatch(r'\s*([A-Za-z_][A-Za-z0-9_]*_migration)=([A-Za-z0-9_.-]+)\s*', line)
        if m and MIGRATION.fullmatch(m[2]):
            bindings[m[1]] = m[2]
    commands = []
    for i, line in enumerate(lines):
        if not re.match(r'\s*php\s+artisan\s+migrate(?:\s|$)', line):
            continue
        end, joined = i, line
        while lines[end].rstrip().endswith('\\') and end + 1 < len(lines):
            end += 1
            joined += '\n' + lines[end]
        selected, unresolved = [], []
        for variable in re.findall(r'--path="database/migrations/\$([A-Za-z_][A-Za-z0-9_]*)\.php"', joined):
            if variable in bindings:
                selected.append(bindings[variable])
            else:
                unresolved.append(variable)
        commands.append({'line_start': i + 1, 'line_end': end + 1, 'selected_names': selected,
                         'unresolved_path_variables': unresolved, 'force_option_present': '--force' in joined})
    guard = re.search(r'if\s+\[\s+"\$applied"\s+!=\s+"(\d+)"', text)
    threshold = re.search(r'\[\s+"\$tables"\s+-ge\s+(\d+)', text)
    return {'migrate_commands': commands, 'applied_name_count_guard': int(guard[1]) if guard else None,
            'table_count_threshold': int(threshold[1]) if threshold else None,
            'source_import_if_table_count_zero': 'if [ "$tables" = "0" ]; then' in text and 'mysql_cmd < /opt/linksoft/install.sql' in text,
            'not_an_execution_or_shell_interpreter': True}


def main():
    sql = subprocess.check_output(['git', 'show', REFS[1] + ':project/SQL/install.sql'], cwd=ROOT).decode()
    journal = journal_names(sql)
    ddl = parse_sql(sql)
    versions = {}
    for ref in REFS:
        all_paths = subprocess.check_output(['git', 'ls-tree', '-r', '--name-only', ref], cwd=ROOT).decode().splitlines()
        paths = [p for p in all_paths if p.startswith('project/project/database/migrations/') and p.endswith('.php')]
        files, creates = [], defaultdict(list)
        for path in paths:
            text = subprocess.check_output(['git', 'show', ref + ':' + path], cwd=ROOT).decode()
            scan = php_calls(text)
            row = {'path': path, 'name': Path(path).stem,
                   'blob_sha': subprocess.check_output(['git', 'rev-parse', ref + ':' + path], cwd=ROOT).decode().strip(), **scan}
            files.append(row)
            for c in scan['calls']:
                if c['facade'] == 'Schema' and c['method'] == 'create' and c['scope'] == 'up':
                    creates[c['table']].append(path)
        names = {r['name'] for r in files}
        shipped = set(journal['names'])
        boot = boot_selection(subprocess.check_output(['git', 'show', ref + ':railway/start.sh'], cwd=ROOT).decode())
        selected = {n for c in boot['migrate_commands'] for n in c['selected_names']}
        other = {n: [p for p in all_paths if p.endswith('/' + n + '.php')]
                 for n in sorted(shipped - names)}
        versions[ref] = {'migration_files': files, 'file_count': len(files),
                         'file_names_not_in_shipped_journal': sorted(names - shipped),
                         'shipped_journal_names_not_in_app_directory': sorted(shipped - names),
                         'same_names_elsewhere_in_tracked_paths': other,
                         'repeated_up_create_tables': {n: p for n, p in creates.items() if len(p) > 1},
                         'boot': boot, 'selected_names_missing_file': sorted(selected - names),
                         'selected_names_absent_from_shipped_journal': sorted(selected - shipped),
                         'not_selected_files': sorted(names - selected)}
    collection_name = '2024_09_03_103145_create_collections_table'
    result = {'batch': 'A01-R03', 'source_target': REFS[1], 'shipped_journal': journal,
              'versions': versions,
              'collections_source_case': {'create_in_dump': 'collections' in ddl['tables'],
                                          'creation_name_in_shipped_journal': collection_name in journal['names'],
                                          'creation_file_in_target': any(f['name'] == collection_name for f in versions[REFS[1]]['migration_files']),
                                          'creation_selected_at_boot': any(collection_name in c['selected_names'] for c in versions[REFS[1]]['boot']['migrate_commands'])},
              'limits': ['Shipped journal metadata is not the live database migration history.',
                         'Only strictly validated migration names are exported from migrations INSERT; no row IDs, batch values or other INSERT contents.',
                         'PHP calls are lexical evidence scoped to up/down, not branch evaluation, AST, full schema simulation or runtime coverage.',
                         'Literal create candidates and history/name filtering do not prove installation, rollback, live table existence or a working feature.',
                         'No PHP/SQL/shell/queue/seeder/application execution or production connection.']}
    out = ROOT / 'docs/17-indexes/machine/manual/A01-migration-boot-source.json'
    out.write_text(json.dumps(result, ensure_ascii=False, indent=2) + '\n')
    summary = {ref: {'files': v['file_count'], 'journal_without_app': len(v['shipped_journal_names_not_in_app_directory']),
                     'app_without_journal': len(v['file_names_not_in_shipped_journal']),
                     'selected_at_boot': sum(len(c['selected_names']) for c in v['boot']['migrate_commands']),
                     'unsupported_lexical_items': sum(len(f['unsupported']) for f in v['migration_files'])} for ref, v in versions.items()}
    print(json.dumps({'journal_names': len(journal['names']), 'versions': summary,
                      'collections_source_case': result['collections_source_case']}))
    return bool(journal['unsupported'] or any(f['unsupported'] for v in versions.values() for f in v['migration_files']))


if __name__ == '__main__':
    raise SystemExit(main())
