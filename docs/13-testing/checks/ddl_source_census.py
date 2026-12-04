#!/usr/bin/env python3
"""Offline MySQL dump DDL census. No SQL execution, INSERT values or raw DDL export.

Only structural identifiers/types/constraints are emitted. Nonempty string
defaults, enum members, comments, CHECK expressions and sequence values are
deliberately omitted. Unsupported DDL prevents a clean census result.
"""
import argparse
import hashlib
import json
import re
import subprocess
from collections import Counter
from pathlib import Path

ROOT = Path(__file__).resolve().parents[3]
SQL_PATH = 'project/SQL/install.sql'
REFS = ['d166a513988abce8b705de057665f63a3fe04e70',
        'b405dd9107583929ea280e091a945f0ced4ccba8',
        '55e286591ac09b60129153c364212d4d5f1067aa']
NUMERIC = {'bigint', 'int', 'integer', 'smallint', 'tinyint', 'mediumint',
           'decimal', 'numeric', 'float', 'double', 'real', 'bit', 'boolean', 'bool'}


def lex(text):
    i, line = 0, 1
    while i < len(text):
        char = text[i]
        if char.isspace():
            line += char == '\n'
            i += 1
            continue
        if text.startswith('/*', i):
            end = text.find('*/', i + 2)
            if end < 0:
                raise ValueError('Unterminated SQL comment')
            if text.startswith('/*!', i) and re.search(r'\b(?:CREATE|ALTER|DROP|RENAME)\b', text[i:end], re.I):
                raise ValueError('DDL inside executable SQL comment is not supported')
            line += text.count('\n', i, end + 2)
            i = end + 2
            continue
        if char == '#' or (text.startswith('--', i) and
                           (i + 2 == len(text) or text[i + 2].isspace())):
            end = text.find('\n', i)
            i = len(text) if end < 0 else end
            continue
        if char in "'\"`":
            quote, start, at = char, i, line
            i += 1
            while i < len(text):
                if text[i] == '\\' and quote != '`':
                    i += 2
                elif text[i] == quote:
                    if i + 1 < len(text) and text[i + 1] == quote:
                        i += 2
                    else:
                        i += 1
                        break
                else:
                    i += 1
            else:
                raise ValueError('Unterminated SQL quoted token')
            raw = text[start:i]
            line += raw.count('\n')
            yield ('id' if quote == '`' else 'string', raw[1:-1], at)
            continue
        match = re.match(r'[A-Za-z_][A-Za-z_0-9$]*|\d+(?:\.\d+)?(?:[eE][+-]?\d+)?', text[i:])
        if match:
            value = match[0]
            yield ('number' if value[0].isdigit() else 'word', value, line)
            i += len(value)
        else:
            yield ('symbol', char, line)
            i += 1


def statements(text):
    current = []
    for token in lex(text):
        if token[:2] == ('symbol', ';'):
            if current:
                yield current
            current = []
        else:
            current.append(token)
    if current:
        yield current


def upper(t):
    return t[1].upper() if t[0] == 'word' else ''


def split_parts(tokens):
    depth, start = 0, 0
    for i, t in enumerate(tokens):
        if t[:2] == ('symbol', '('):
            depth += 1
        elif t[:2] == ('symbol', ')'):
            depth -= 1
        elif t[:2] == ('symbol', ',') and depth == 0:
            yield tokens[start:i]
            start = i + 1
    if start < len(tokens):
        yield tokens[start:]


def group(tokens, start):
    if tokens[start][:2] != ('symbol', '('):
        raise ValueError('Expected DDL parenthesis')
    depth = 0
    for i in range(start, len(tokens)):
        if tokens[i][:2] == ('symbol', '('):
            depth += 1
        elif tokens[i][:2] == ('symbol', ')'):
            depth -= 1
            if depth == 0:
                return tokens[start + 1:i], i + 1
    raise ValueError('Unclosed DDL parenthesis')


def identifiers(tokens):
    return [t[1] for t in tokens if t[0] == 'id']


def safe_default(tokens, i, dtype):
    token = tokens[i]
    if upper(token) == 'NULL':
        return {'kind': 'NULL'}, i + 1
    if upper(token) in {'CURRENT_TIMESTAMP', 'CURRENT_DATE', 'CURRENT_TIME'}:
        result, end = {'kind': 'SQL_TIME_FUNCTION', 'function': upper(token)}, i + 1
        if end < len(tokens) and tokens[end][:2] == ('symbol', '('):
            _, end = group(tokens, end)
        return result, end
    if token[0] == 'string':
        return {'kind': 'EMPTY_STRING' if token[1] == '' else 'NONEMPTY_STRING_NOT_EXPORTED'}, i + 1
    if token[:2] in [('symbol', '-'), ('symbol', '+')] and i + 1 < len(tokens):
        sign, token, end = token[1], tokens[i + 1], i + 2
    else:
        sign, end = '', i + 1
    if token[0] == 'number' and dtype in NUMERIC:
        return {'kind': 'NUMBER', 'value': sign + token[1]}, end
    return {'kind': 'EXPRESSION_OR_LITERAL_NOT_EXPORTED'}, end


def column(tokens):
    if len(tokens) < 2 or tokens[0][0] not in {'id', 'word'} or tokens[1][0] != 'word':
        raise ValueError('Unsupported DDL column declaration')
    name, dtype, i = tokens[0][1], tokens[1][1].lower(), 2
    result = {'name': name, 'data_type': dtype, 'type_numbers': [],
              'nullable_clause': 'UNSPECIFIED', 'unsigned': False, 'auto_increment': False,
              'default': {'kind': 'ABSENT'}, 'source_lines': [tokens[0][2]], 'check_count': 0}
    if i < len(tokens) and tokens[i][:2] == ('symbol', '('):
        args, i = group(tokens, i)
        if dtype in {'enum', 'set'}:
            result['member_count'] = sum(t[0] == 'string' for t in args)
            result['members'] = 'NOT_EXPORTED'
        else:
            result['type_numbers'] = [t[1] for t in args if t[0] == 'number']
    while i < len(tokens):
        key = upper(tokens[i])
        if key == 'NOT' and i + 1 < len(tokens) and upper(tokens[i + 1]) == 'NULL':
            result['nullable_clause'], i = 'NOT NULL', i + 2
        elif key == 'NULL':
            result['nullable_clause'], i = 'NULL', i + 1
        elif key == 'DEFAULT':
            result['default'], i = safe_default(tokens, i + 1, dtype)
        elif key == 'ON' and i + 1 < len(tokens) and upper(tokens[i + 1]) == 'UPDATE':
            result['on_update'], i = safe_default(tokens, i + 2, dtype)
        elif key in {'UNSIGNED', 'AUTO_INCREMENT'}:
            result[key.lower()], i = True, i + 1
        elif key == 'COLLATE' and i + 1 < len(tokens):
            result['collation'], i = tokens[i + 1][1], i + 2
        elif key == 'CHARACTER' and i + 2 < len(tokens) and upper(tokens[i + 1]) == 'SET':
            result['character_set'], i = tokens[i + 2][1], i + 3
        elif key == 'COMMENT':
            result['comment'] = 'NOT_EXPORTED'
            i += 2
        elif key == 'CHECK' and i + 1 < len(tokens):
            _, i = group(tokens, i + 1)
            result['check_count'] += 1
        elif key == 'PRIMARY' and i + 1 < len(tokens) and upper(tokens[i + 1]) == 'KEY':
            result['inline_primary'], i = True, i + 2
        elif key == 'UNIQUE':
            result['inline_unique'], i = True, i + 1
        else:
            # Keep a bounded flag, not arbitrary token text or expression values.
            result['other_attributes_not_interpreted'] = True
            i += 1
    return result


def constraint(tokens):
    if not tokens:
        return None
    start, name = 0, None
    if upper(tokens[0]) == 'CONSTRAINT':
        name, start = tokens[1][1], 2
    key = upper(tokens[start])
    if key == 'CHECK':
        return {'kind': 'CHECK', 'name': name, 'expression': 'NOT_EXPORTED', 'line': tokens[0][2]}
    if key not in {'PRIMARY', 'UNIQUE', 'KEY', 'INDEX', 'FULLTEXT', 'SPATIAL', 'FOREIGN'}:
        return None
    paren = next((i for i in range(start, len(tokens)) if tokens[i][:2] == ('symbol', '(')), None)
    if paren is None:
        return None
    cols, end = group(tokens, paren)
    if name is None:
        named = [t[1] for t in tokens[start:paren] if t[0] == 'id']
        name = named[0] if named else 'PRIMARY' if key == 'PRIMARY' else None
    result = {'kind': 'INDEX' if key in {'KEY', 'INDEX'} else key,
              'name': name, 'columns': identifiers(cols), 'line': tokens[0][2]}
    prefixes = [t[1] for t in cols if t[0] == 'number']
    if prefixes:
        result['prefix_lengths'] = prefixes
    if key == 'FOREIGN':
        ref = next((i for i in range(end, len(tokens)) if upper(tokens[i]) == 'REFERENCES'), None)
        if ref is None:
            return None
        result['references_table'] = tokens[ref + 1][1]
        refcols, finish = group(tokens, ref + 2)
        result['references_columns'] = identifiers(refcols)
        for action in ('DELETE', 'UPDATE'):
            for i in range(finish, len(tokens) - 2):
                if upper(tokens[i]) == 'ON' and upper(tokens[i + 1]) == action:
                    words = [upper(t) for t in tokens[i + 2:i + 4]]
                    result['on_' + action.lower()] = ' '.join(words) if words[0] in {'SET', 'NO'} else words[0]
    return result


def parse_sql(text):
    tables, unsupported, operations = {}, [], Counter()
    for statement in statements(text):
        if len(statement) < 2:
            continue
        action, subject = upper(statement[0]), upper(statement[1])
        if action not in {'CREATE', 'ALTER', 'DROP', 'RENAME'}:
            continue  # Includes every INSERT/REPLACE/SET; never export its tokens.
        if subject != 'TABLE':
            unsupported.append({'line': statement[0][2], 'kind': 'NON_TABLE_DDL_NOT_SUPPORTED'})
            continue
        at = 2
        if [upper(t) for t in statement[at:at + 3]] == ['IF', 'NOT', 'EXISTS']:
            at += 3
        elif [upper(t) for t in statement[at:at + 2]] == ['IF', 'EXISTS']:
            at += 2
        name, at = statement[at][1], at + 1
        if action == 'DROP':
            tables.pop(name, None)
            operations['drop_table'] += 1
            continue
        if action == 'CREATE':
            if name in tables:
                unsupported.append({'line': statement[0][2], 'kind': 'DUPLICATE_CREATE_TABLE'})
                continue
            body, finish = group(statement, at)
            table = {'name': name, 'create_line': statement[0][2], 'columns': {}, 'constraints': [], 'options': {}}
            options = statement[finish:]
            for i, token in enumerate(options):
                key = upper(token)
                if key in {'ENGINE', 'CHARSET', 'COLLATE', 'ROW_FORMAT'}:
                    j = i + 1
                    if j < len(options) and options[j][:2] == ('symbol', '='):
                        j += 1
                    if j < len(options) and options[j][0] in {'word', 'id'}:
                        table['options'][key.lower()] = options[j][1]
                elif key in {'COMMENT', 'AUTO_INCREMENT'}:
                    table['options'][key.lower()] = 'NOT_EXPORTED'
            for part in split_parts(body):
                c = constraint(part)
                if c:
                    table['constraints'].append(c)
                elif part and part[0][0] in {'id', 'word'} and upper(part[0]) not in {'CONSTRAINT', 'CHECK'}:
                    c = column(part)
                    if c['name'] in table['columns']:
                        raise ValueError('Duplicate DDL column identity')
                    table['columns'][c['name']] = c
                else:
                    unsupported.append({'line': part[0][2], 'kind': 'CREATE_MEMBER_NOT_SUPPORTED'})
            tables[name] = table
            operations['create_table'] += 1
        elif action == 'ALTER' and name in tables:
            operations['alter_table'] += 1
            for part in split_parts(statement[at:]):
                key = upper(part[0])
                if key == 'ADD':
                    c = constraint(part[1:])
                    if c:
                        tables[name]['constraints'].append(c)
                        operations['add_constraint'] += 1
                    else:
                        start = 2 if upper(part[1]) == 'COLUMN' else 1
                        c = column(part[start:])
                        tables[name]['columns'][c['name']] = c
                        operations['add_column'] += 1
                elif key == 'MODIFY':
                    start = 2 if upper(part[1]) == 'COLUMN' else 1
                    c = column(part[start:])
                    old = tables[name]['columns'].get(c['name'])
                    if old is None:
                        raise ValueError('ALTER MODIFY references missing DDL column')
                    c['source_lines'] = old['source_lines'] + c['source_lines']
                    tables[name]['columns'][c['name']] = c
                    operations['modify_column'] += 1
                elif key == 'AUTO_INCREMENT':
                    operations['sequence_value_not_exported'] += 1
                else:
                    unsupported.append({'line': part[0][2], 'kind': 'ALTER_ACTION_NOT_SUPPORTED'})
        else:
            unsupported.append({'line': statement[0][2], 'kind': 'TABLE_DDL_TARGET_OR_OPERATION_NOT_SUPPORTED'})
    return {'tables': tables, 'operations': dict(operations), 'unsupported_ddl': unsupported}


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--output', default='docs/17-indexes/machine/manual/A01-install-ddl-census.json')
    args = parser.parse_args()
    versions = {sha: subprocess.check_output(['git', 'rev-parse', sha + ':' + SQL_PATH], cwd=ROOT).decode().strip() for sha in REFS}
    raw = subprocess.check_output(['git', 'show', REFS[1] + ':' + SQL_PATH], cwd=ROOT).decode()
    result = parse_sql(raw)
    columns = {(name, c) for name, t in result['tables'].items() for c in t['columns']}
    rows = [json.loads(line) for p in (ROOT / 'docs/17-indexes/registry').glob('*.jsonl') for line in p.read_text().splitlines()]
    registered_tables = {r['id'][3:] for r in rows if r['type'] == 'table'}
    registered_columns = {tuple(r['id'][7:].split('.', 1)) for r in rows if r['type'] == 'column'}
    registry_fingerprint = hashlib.sha256(''.join(json.dumps(r, sort_keys=True, ensure_ascii=False) + '\n'
                                                for r in sorted(rows, key=lambda r: r['id'])).encode()).hexdigest()
    result.update(batch='A01-R02', source_sha=REFS[1], source_path=SQL_PATH, source_blobs=versions,
                  registry_snapshot_sha256=registry_fingerprint,
                  identical_source_blobs=len(set(versions.values())) == 1,
                  counts={'tables': len(result['tables']), 'columns': len(columns),
                          'constraints': dict(Counter(c['kind'] for t in result['tables'].values() for c in t['constraints'])),
                          'auto_increment_columns': sum(c['auto_increment'] for t in result['tables'].values() for c in t['columns'].values()),
                          'column_checks': sum(c['check_count'] for t in result['tables'].values() for c in t['columns'].values())},
                  registry_comparison={'registered_tables': len(registered_tables), 'registered_columns': len(registered_columns),
                                       'ddl_tables_missing_registry': sorted(result['tables'].keys() - registered_tables),
                                       'registry_tables_not_in_dump': sorted(registered_tables - result['tables'].keys()),
                                       'ddl_columns_missing_registry': sorted('.'.join(c) for c in columns - registered_columns),
                                       'registry_columns_not_in_dump': sorted('.'.join(c) for c in registered_columns - columns)},
                  limits=['Source DDL metadata only. No database or migration/seed/application execution.',
                          'Nonempty default strings, enum members, CHECK expressions, comments, INSERT values and sequence values are not exported.',
                          'No live schema, business meaning, consumer completeness or migration compatibility claim.',
                          'One unique dump blob is parsed if the three pinned commits reference identical bytes.'])
    (ROOT / args.output).write_text(json.dumps(result, ensure_ascii=False, indent=2) + '\n')
    print(json.dumps({'counts': result['counts'], 'unsupported_ddl': result['unsupported_ddl'],
                      'missing_tables': len(result['registry_comparison']['ddl_tables_missing_registry']),
                      'missing_columns': len(result['registry_comparison']['ddl_columns_missing_registry']),
                      'registry_columns_outside_dump': len(result['registry_comparison']['registry_columns_not_in_dump'])}))
    return bool(result['unsupported_ddl'])


if __name__ == '__main__':
    raise SystemExit(main())
