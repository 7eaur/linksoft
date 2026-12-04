#!/usr/bin/env python3
"""Pinned source identity-domain check. No account, queue, SQL or DB execution.

Exit1 on a source contract mismatch; a reproducible mismatch is not PASS.
Uses the DDL parser in memory and exports only safe metadata and line locations.
"""
import json
import re
import subprocess
import sys
from pathlib import Path

sys.dont_write_bytecode = True
from ddl_source_census import parse_sql

ROOT = Path(__file__).resolve().parents[3]
SHA = 'b405dd9107583929ea280e091a945f0ced4ccba8'


def main():
    evidence, checks = {}, []

    def source(path):
        text = subprocess.check_output(['git', 'show', SHA + ':' + path], cwd=ROOT).decode()
        evidence[path] = {'blob_sha': subprocess.check_output(['git', 'rev-parse', SHA + ':' + path], cwd=ROOT).decode().strip()}
        return text

    def check(name, path, text, tokens, evidence_text=None):
        passed = all(t in text for t in tokens)
        locations = evidence_text if evidence_text is not None else text
        checks.append({'id': name, 'result': 'PASS_SOURCE_EVIDENCE' if passed else 'UNRESOLVED_SOURCE_EVIDENCE',
                       'path': path, 'matching_lines': [n for n, l in enumerate(locations.splitlines(), 1) if any(t in l for t in tokens)]})
        return passed

    p = 'project/project/routes/admin.php'
    route = source(p)
    check('guard-and-role-registration', p, route,
          ["Route::middleware(['auth:admin','demo'])", "'permission:Manage Staff'",
           "Route::controller(RolePermissionController::class)", "Route::post('role/create', 'roleCreate')"])
    p = 'project/project/app/Http/Kernel.php'
    text = source(p)
    check('auth-middleware-binding', p, text, ["'auth' => \\App\\Http\\Middleware\\Authenticate::class"])
    p = 'project/project/app/Http/Middleware/Authenticate.php'
    text = source(p)
    check('app-auth-inherits-framework', p, text,
          ['use Illuminate\\Auth\\Middleware\\Authenticate as Middleware;', 'class Authenticate extends Middleware'])
    p = 'project/project/vendor/laravel/framework/src/Illuminate/Auth/Middleware/Authenticate.php'
    text = source(p)
    check('successful-guard-becomes-default', p, text,
          ['$this->auth->guard($guard)->check()', '$this->auth->shouldUse($guard)'])
    p = 'project/project/config/auth.php'
    text = source(p)
    guard = re.search(r"'admin'\s*=>\s*\[(.*?)\]", text, re.S)
    provider = re.search(r"'admins'\s*=>\s*\[(.*?)\]", text, re.S)
    check('admin-provider-model', p, (guard[1] if guard else '') + (provider[1] if provider else ''),
          ["'provider' => 'admins'", "App\\Models\\Admin::class"], evidence_text=text)
    p = 'project/project/app/Models/Admin.php'
    text = source(p)
    ok = check('admin-model', p, text,
               ['use Illuminate\\Foundation\\Auth\\User as Authenticatable;', 'class Admin extends Authenticatable'])
    no_table_override = not re.search(r'(?:protected|public)\s+\$table\s*=|\bfunction\s+getTable\s*\(', text)
    p = 'project/project/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php'
    model = source(p)
    check('eloquent-table-convention', p, model, ['Str::snake(Str::pluralStudly(class_basename($this)))'])
    p = 'project/project/vendor/laravel/framework/src/Illuminate/Foundation/Auth/User.php'
    text = source(p)
    check('authenticatable-model-chain', p, text, ['class User extends Model'])
    p = 'project/project/app/Http/Controllers/Admin/RolePermissionController.php'
    text = source(p)
    begin, end = text.find('public function roleCreate('), text.find('public function roleUpdate(')
    body = text[begin:end] if begin >= 0 and end > begin else ''
    check('role-writer-owner', p, text, ['public function roleCreate(', '$role->user_id = auth()->id();'])
    writer_uses_actor = '$role->user_id = auth()->id();' in body
    p = 'project/project/app/Jobs/UserAllRecordDeleteJob.php'
    text = source(p)
    check('cleanup-reuses-owner-column', p, text,
          ["DB::table('roles')->where('user_id', $this->userID)->delete();"])
    p = 'project/project/app/Http/Controllers/Admin/UsersController.php'
    text = source(p)
    check('existing-account-cleanup-contract', p, text,
          ['UserAllRecordDeleteJob::dispatch($user);', '$user->forceDelete();'])
    sqlpath = 'project/SQL/install.sql'
    ddl = parse_sql(source(sqlpath))
    fks = [c for c in ddl['tables']['roles']['constraints']
           if c['kind'] == 'FOREIGN' and c['columns'] == ['user_id']]
    complete = all(c['result'] == 'PASS_SOURCE_EVIDENCE' for c in checks) and ok and no_table_override and writer_uses_actor and len(fks) == 1
    actor_table = 'admins' if complete else 'UNRESOLVED'
    foreign_table = fks[0]['references_table'] if len(fks) == 1 else 'UNRESOLVED'
    mismatch = complete and actor_table != foreign_table
    migration_paths = subprocess.check_output(['git', 'ls-tree', '-r', '--name-only', SHA,
                                               'project/project/database/migrations'], cwd=ROOT).decode().splitlines()
    hits, scanned = [], 0
    for path in migration_paths:
        if not path.endswith('.php'):
            continue
        scanned += 1
        text = subprocess.check_output(['git', 'show', SHA + ':' + path], cwd=ROOT).decode()
        hits.extend({'path': path, 'line': n} for n, line in enumerate(text.splitlines(), 1)
                    if re.search(r"['\"]roles['\"]", line))
    result = {'batch': 'A07-R02', 'source_sha': SHA, 'source_evidence': checks,
              'source_evidence_counts': {'pass': sum(c['result'] == 'PASS_SOURCE_EVIDENCE' for c in checks),
                                         'unresolved': sum(c['result'] != 'PASS_SOURCE_EVIDENCE' for c in checks)},
              'owner_contract': {'actor_table_by_guard_and_orm_source': actor_table,
                                 'foreign_key_table_in_dump': foreign_table,
                                 'foreign_key': fks[0] if len(fks) == 1 else None,
                                 'result': 'FAIL_SOURCE_CONTRACT' if mismatch else 'UNRESOLVED' if not complete else 'PASS_SOURCE_CONTRACT'},
              'migration_literal_scan': {'php_files': scanned, 'pattern': 'quoted roles table literal',
                                         'hits': hits, 'not_a_dynamic_migration_absence_proof': True},
              'files': evidence,
              'limits': ['No PHP/DB/queue/HTTP execution or account deletion. Source contract mismatch is not a live incident.',
                         'Inference assumes the pinned guards/providers and middleware are used without runtime overrides.',
                         'Foreign-key enforcement, installed schema and migration path require an isolated SQL engine check.',
                         'Cleanup receives a User model in existing callers; Q04/A07-S20 remains independent and unresolved.',
                         'No claim that cleanup currently deletes roles or that a real role creation failed.']}
    print(json.dumps(result, ensure_ascii=False, indent=2))
    return 1 if mismatch or not complete else 0


if __name__ == '__main__':
    raise SystemExit(main())
