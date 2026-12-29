#!/usr/bin/env python3
"""Read-only KYC schema/consumer evidence; sanitized prior DDL, never customer rows.

Meanings and direct edges are reviewed specifications. The separate lexical scan
is only a candidate inventory, not complete semantic coverage.
"""
import hashlib
import json
import re
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[3]
TARGET = 'b405dd9107583929ea280e091a945f0ced4ccba8'
OBSERVED = '55e286591ac09b60129153c364212d4d5f1067aa'
PREFIX = 'project/project/'
ADMIN = PREFIX + 'app/Http/Controllers/Admin/KycController.php'
WEB = PREFIX + 'app/Http/Controllers/User/KycVerificationController.php'
API = PREFIX + 'app/Http/Controllers/Api/ProfileController.php'
WEB_GATE = PREFIX + 'app/Http/Middleware/KYC.php'
API_GATE = PREFIX + 'app/Http/Middleware/apiKYC.php'
KYCM = PREFIX + 'app/Models/Kyc.php'
USERM = PREFIX + 'app/Models/UserKyc.php'
HOME = PREFIX + 'app/Http/Controllers/User/HomeController.php'
USERS = PREFIX + 'app/Http/Controllers/Admin/UsersController.php'
STAMP = PREFIX + 'vendor/laravel/framework/src/Illuminate/Database/Eloquent/Concerns/HasTimestamps.php'
MEANINGS = {
    'kycs.id': 'Generated definition identifier; user_kycs.kyc_id relates logically to this field, without a physical FK in the source dump.',
    'kycs.name': 'Administrative KYC definition label; copied into user_kycs.kyc_type at submission as a historical display snapshot.',
    'kycs.slug': 'Label-derived slug written by definition create/update; no explicit slug route consumer identified in the reviewed subset.',
    'kycs.input_form': 'Dynamic form specification cast to object; keyed by cleaned field name with field_name/field_label/type/validation. Controls user input rules and display, with no explicit version identifier.',
    'kycs.status': 'Definition activation flag, source default 0; both submission channels and resource guards select status=1 definitions.',
    'kycs.created_at': 'ORM creation timestamp when timestamps are enabled. No separate definition-specific business reader identified in this subset.',
    'kycs.updated_at': 'ORM update timestamp when enabled; not an explicit immutable schema version in the reviewed workflow.',
    'user_kycs.id': 'Generated submission identifier used for admin view/action and history ordering; no physical uniqueness by user/type in source DDL.',
    'user_kycs.user_id': 'Logical owner id referencing users through belongsTo; auth id writes and guard/history filters read it. DDL has a nonunique index, not an FK.',
    'user_kycs.kyc_id': 'Logical KYC definition id; compared by active-type guards and submission lookups. Source int field differs from unsigned bigint definition id and is not physically FK constrained in the dump.',
    'user_kycs.kyc_type': 'KYC name snapshot copied at creation and used by admin/user history; changing the definition name does not explicitly rewrite historical snapshots.',
    'user_kycs.kyc_info': 'Sensitive submitted values plus field metadata and optional file path/driver, cast to object. Web/API metadata shapes differ; live content is never read by this review.',
    'user_kycs.status': 'Submission state: 0 pending, 1 approved, 2 rejected in the reviewed handlers. Source default 0; guards inspect all matching rows for any approval, not the latest per type.',
    'user_kycs.reason': 'Rejection explanation written by the admin reject branch; approval and pending updates do not explicitly clear it in their bodies.',
    'user_kycs.approved_at': 'Timestamp assigned explicitly on admin approval; reject does not clear an earlier timestamp. Not in fillable, but assigned directly in action().',
    'user_kycs.created_at': 'ORM creation time consumed by latest() detail lookup, history ordering/report filtering, and date display; submit lookup first() has no latest ordering.',
    'user_kycs.updated_at': 'ORM update time, not an explicit decision history/version. No dedicated business reader identified in this subset.',
}
DIRECT_CONSUMERS = {
    KYCM: ['kycs.id', 'user_kycs.kyc_id'],
    USERM: ['user_kycs.user_id', 'user_kycs.kyc_id', 'kycs.id', 'user_kycs.kyc_info'],
    ADMIN: ['kycs.id', 'kycs.name', 'kycs.slug', 'kycs.input_form', 'kycs.status',
            'user_kycs.id', 'user_kycs.user_id', 'user_kycs.kyc_type', 'user_kycs.status', 'user_kycs.created_at', 'user_kycs.reason', 'user_kycs.approved_at'],
    WEB: ['kycs.id', 'kycs.name', 'kycs.input_form', 'kycs.status',
          'user_kycs.id', 'user_kycs.user_id', 'user_kycs.kyc_id', 'user_kycs.kyc_type', 'user_kycs.kyc_info', 'user_kycs.status', 'user_kycs.reason', 'user_kycs.created_at'],
    API: ['kycs.id', 'kycs.name', 'kycs.input_form', 'kycs.status',
          'user_kycs.user_id', 'user_kycs.kyc_id', 'user_kycs.kyc_type', 'user_kycs.kyc_info', 'user_kycs.status'],
    WEB_GATE: ['kycs.id', 'kycs.status', 'user_kycs.user_id', 'user_kycs.kyc_id', 'user_kycs.status'],
    API_GATE: ['kycs.id', 'kycs.status', 'user_kycs.user_id', 'user_kycs.kyc_id', 'user_kycs.status'],
    HOME: ['kycs.status'],
    USERS: ['user_kycs.id', 'user_kycs.user_id', 'user_kycs.kyc_type', 'user_kycs.status', 'user_kycs.created_at'],
}
REVIEWED_RANGES = {
    KYCM: 'L8-21: fillable/cast/hasMany', USERM: 'L10-37: fillable/cast/belongsTo/saved cache hook',
    ADMIN: 'L20-357: definition, list/search/action, notifications and mandatory writer',
    WEB: 'L18-126: details/submission/history', API: 'L150-238: kycSubmit; unrelated methods not exercised',
    WEB_GATE: 'L20-38: active definitions and matching submission states',
    API_GATE: 'L23-43: active definitions and matching submission states',
    HOME: 'L207-216: active definitions', USERS: 'L1018-1093: customer KYC list/search',
    PREFIX + 'app/Jobs/UserAllRecordDeleteJob.php': 'L35-75: inspected cleanup body only; not executed',
    PREFIX + 'resources/views/admin/kyc/list.blade.php': 'L1-175: type list and global mandatory toggle',
    PREFIX + 'resources/views/admin/kyc/view.blade.php': 'L68-129: state/metadata/file URL/reason display',
    PREFIX + 'resources/views/themes/dark/user/daybreak/profile/kyc_history.blade.php': 'L18-64: state and submitted/approved timestamps',
    PREFIX + 'resources/views/themes/dark/user/nightfall/profile/kyc_history.blade.php': 'L13-59: state and submitted/approved timestamps',
    PREFIX + 'app/Http/Kernel.php': 'L79-81: middleware aliases',
    PREFIX + 'routes/admin.php': 'L394-395,L451-463: KYC routes and context',
    PREFIX + 'routes/web.php': 'L92-98: submit/read outside KYC resource gate',
    PREFIX + 'routes/api.php': 'L55-74: authentication/status groups; submit before apiKYC',
    STAMP: 'L14,L62-79,L132-135: ORM timestamp lifecycle, read only',
}


def git(*args):
    return subprocess.check_output(['git', *args], cwd=ROOT)


def run():
    census = json.loads((ROOT / 'docs/17-indexes/machine/manual/A01-install-ddl-census.json').read_text())
    assert census['source_sha'] == TARGET
    tables = {table: census['tables'][table] for table in ('kycs', 'user_kycs')}
    fields = []
    for name, table in tables.items():
        for column, ddl in table['columns'].items():
            key = name + '.' + column
            fields.append(dict(id='COLUMN:' + key, ddl=ddl, meaning=MEANINGS[key]))
    assert len(fields) == len(MEANINGS) == 17
    candidates, migration_hits = [], []
    paths = git('ls-tree', '-r', '--name-only', TARGET).decode().splitlines()
    prefixes = tuple(PREFIX + p for p in ('app/', 'resources/views/', 'routes/', 'database/migrations/', 'database/seeders/', 'tests/'))
    count = 0
    for source_path in paths:
        if not source_path.startswith(prefixes) or not source_path.endswith('.php'):
            continue
        count += 1
        code = git('show', TARGET + ':' + source_path).decode()
        lines = [n for n, line in enumerate(code.splitlines(), 1) if re.search(r'kyc', line, re.I)]
        if lines:
            candidates.append(dict(path=source_path, matching_lines=lines, meaning='LEXICAL_CANDIDATE_ONLY'))
            if '/database/migrations/' in source_path:
                migration_hits.append(source_path)
    reviewed = []
    for source_path, section in REVIEWED_RANGES.items():
        raw = git('show', TARGET + ':' + source_path)
        reviewed.append(dict(path=source_path, reviewed_range=section, sha256=hashlib.sha256(raw).hexdigest(),
                             target_blob=git('rev-parse', TARGET + ':' + source_path).decode().strip(),
                             observed_blob=git('rev-parse', OBSERVED + ':' + source_path).decode().strip()))
    return dict(batch='A01-R06', source_sha=TARGET, observed_sha=OBSERVED,
                documentation_parent=git('rev-parse', 'HEAD').decode().strip(),
                tables=tables, fields=fields, direct_consumers=DIRECT_CONSUMERS, reviewed_files=reviewed,
                lexical_scan_php_paths=count, lexical_candidate_files=candidates, kyc_literal_migration_hits=migration_hits,
                cleanup_job_contains_user_kycs_literal='user_kycs' in git('show', TARGET + ':' + PREFIX + 'app/Jobs/UserAllRecordDeleteJob.php').decode(),
                limits=['Prior redacted DDL only; no SQL row values, uploaded files or live identity read.',
                        'Reviewed ranges and lexical candidates are not full semantic/global/dynamic consumer closure.',
                        'No actual schema, migration, seed, cleanup job, cache event, notification, storage or application execution by this script.',
                        'All column/phase acceptance remains PARTIAL pending real constraints, HTTP authorization, privacy, lifecycle and concurrency tests.'])


if __name__ == '__main__':
    print(json.dumps(run(), ensure_ascii=False, indent=2))
