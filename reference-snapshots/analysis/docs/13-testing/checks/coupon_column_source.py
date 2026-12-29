#!/usr/bin/env python3
"""Read-only evidence for the first pending column cohort. No SQL/seed/app execution.

The field meanings below are a reviewed specification. Lexical consumer candidates
are separately labeled and never treated as a complete dynamic dependency graph.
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
MODEL = PREFIX + 'app/Models/Coupon.php'
ADMIN = PREFIX + 'app/Http/Controllers/Admin/Module/CouponController.php'
API = PREFIX + 'app/Http/Controllers/Api/CouponController.php'
WEB = PREFIX + 'app/Http/Controllers/Frontend/TopUpController.php'
PAY = PREFIX + 'app/Traits/MakeOrder.php'
SEED = PREFIX + 'database/seeders/UpdateCardMarketingSeeder.php'
STAMP = PREFIX + 'vendor/laravel/framework/src/Illuminate/Database/Eloquent/Concerns/HasTimestamps.php'
MEANINGS = {
    'id': 'Generated primary key; orders.coupon_id refers to this key through an Eloquent belongsTo relationship. The dump declares no FK for this relationship.',
    'title': 'Administrative/display label; created and edited by staff and rendered by coupon list/edit views.',
    'code': 'Redeemable promotion identifier with unique(code) in source DDL; admin validation requires at least six characters. Orders keep a separate coupon_code snapshot.',
    'discount': 'Raw coupon flat amount or percentage. discountFor restores the pre-coupon subtotal, clamps the discount to [0,subtotal], and rounds to two decimals.',
    'discount_type': 'Coupon percent/flat discriminator; this percent spelling differs from the percentage spelling used by product service discounts.',
    'used_limit': 'Usage ceiling enforced only when is_unlimited is false; application checks used_limit against total_use before applying a coupon. No reservation is made here.',
    'is_unlimited': 'Flag bypassing the usage ceiling. Admin maps the yes form value to 1 and other values to 0; source DDL defaults to 1.',
    'top_up_list': 'JSON/array-cast allowlist of parent TopUp ids; appliesTo requires every order-detail parent_id to be included for a topup order.',
    'card_list': 'JSON/array-cast allowlist of parent Card ids; appliesTo requires every order-detail parent_id to be included for a card order.',
    'start_date': 'Start timestamp parsed by admin into a stored datetime. Apply queries accept start_date <= now; check_status display uses strict comparisons.',
    'end_date': 'Optional expiry; null means no expiry. Web applies only before end; API rejects end < now, so equality semantics differ. Display status uses strict > now.',
    'total_use': 'Counter incremented once per orderCompleteAction invocation with a coupon_id, after payment state save. This body does not provide local idempotency or atomic increment.',
    'status': 'Administrative activation flag read by application eligibility and display status; bulk actions toggle it.',
    'created_at': 'ORM creation timestamp, maintained through Eloquent HasTimestamps when enabled; latest() consumes creation ordering.',
    'updated_at': 'ORM update timestamp, maintained through Eloquent HasTimestamps when enabled; no explicit coupon-specific business read identified in this reviewed subset.',
}
# Consumer -> direct column dependencies, established from reviewed method bodies.
DIRECT_CONSUMERS = {
    MODEL: ['card_list', 'top_up_list', 'discount', 'discount_type', 'status', 'start_date', 'end_date'],
    ADMIN: ['id', 'title', 'code', 'discount', 'discount_type', 'used_limit', 'is_unlimited', 'start_date', 'end_date', 'status', 'card_list', 'top_up_list'],
    API: ['id', 'code', 'status', 'start_date', 'end_date', 'is_unlimited', 'used_limit', 'total_use'],
    WEB: ['id', 'code', 'status', 'start_date', 'end_date', 'is_unlimited', 'used_limit', 'total_use'],
    PAY: ['total_use'],
    SEED: ['title', 'code', 'discount_type', 'discount', 'card_list', 'top_up_list', 'start_date', 'end_date', 'status', 'is_unlimited', 'used_limit', 'total_use'],
}
REVIEWED_RANGES = {
    MODEL: 'L10-60: casts; appliesTo; discountFor; getCheckStatusAttribute',
    ADMIN: 'L14-190: list/create/edit/delete/bulk/allowlist writers',
    API: 'L18-97: coupons/couponApply',
    WEB: 'L264-319: couponApply',
    PAY: 'L87-109: orderCompleteAction coupon counter',
    SEED: 'L53-56 and L118-145: demo coupon initialization; SOURCE_ONLY, NEVER_EXECUTED',
    PREFIX + 'app/Models/Order.php': 'L48-52: belongsTo Coupon through coupon_id',
    PREFIX + 'resources/views/admin/coupon/list.blade.php': 'L114-170: list field readers and check_status',
    PREFIX + 'resources/views/admin/coupon/edit.blade.php': 'L30-183,L315,L464,L522: field readers and selection',
    STAMP: 'L14,L62-79,L132-135: enabled timestamps and created/updated writes',
    PREFIX + 'vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php': 'L1204-1205,L1289-1290: insert/update timestamp hooks',
}


def git(*args):
    return subprocess.check_output(['git', *args], cwd=ROOT)


def run():
    census = json.loads((ROOT / 'docs/17-indexes/machine/manual/A01-install-ddl-census.json').read_text())
    assert census['source_sha'] == TARGET
    ddl = census['tables']['coupons']
    assert set(ddl['columns']) == set(MEANINGS)
    paths = git('ls-tree', '-r', '--name-only', TARGET).decode().splitlines()
    prefixes = tuple(PREFIX + p for p in ('app/', 'resources/views/', 'routes/', 'database/migrations/', 'database/seeders/', 'tests/'))
    candidates, migration_hits = [], []
    php_count = 0
    for source_path in paths:
        if not source_path.startswith(prefixes) or not source_path.endswith('.php'):
            continue
        php_count += 1
        code = git('show', TARGET + ':' + source_path).decode()
        lines = [n for n, line in enumerate(code.splitlines(), 1) if re.search(r'\bcoupons?\b', line, re.I)]
        if lines:
            candidates.append({'path': source_path, 'matching_lines': lines, 'meaning': 'LEXICAL_CANDIDATE_NOT_COMPLETE_SEMANTIC_COVERAGE'})
            if '/database/migrations/' in source_path:
                migration_hits.append(source_path)
    files = []
    for source_path, section in REVIEWED_RANGES.items():
        raw = git('show', TARGET + ':' + source_path)
        files.append(dict(path=source_path, reviewed_range=section, sha256=hashlib.sha256(raw).hexdigest(),
                          target_blob=git('rev-parse', TARGET + ':' + source_path).decode().strip(),
                          observed_blob=git('rev-parse', OBSERVED + ':' + source_path).decode().strip()))
    return dict(batch='A01-R05', source_sha=TARGET, observed_sha=OBSERVED,
                documentation_parent=git('rev-parse', 'HEAD').decode().strip(),
                table='coupons', ddl=ddl, fields=[dict(id='COLUMN:coupons.' + name, ddl=definition, meaning=MEANINGS[name])
                                                for name, definition in ddl['columns'].items()],
                direct_consumers=DIRECT_CONSUMERS, reviewed_files=files,
                lexical_scan_php_paths=php_count, lexical_candidate_files=candidates,
                coupon_literal_migration_hits=migration_hits,
                order_coupon_code_definition=census['tables']['orders']['columns']['coupon_code'],
                apply_module_writer_not_in_source_ddl='apply_module' not in ddl['columns'] and "'apply_module' =>" in git('show', TARGET + ':' + ADMIN).decode(),
                limits=['No SQL INSERT values read from install.sql; DDL comes from the prior redacted census, which remains unchanged.',
                        'No migration, seeder, queue, cron, database, HTTP, live coupon or payment executed.',
                        'Lexical candidates and reviewed direct edges do not prove all dynamic/global consumers or live schema.',
                        'No dedicated coupons migration/literal in this search is not a global proof of absent dynamic DDL.',
                        'Column states may become PARTIAL after this reconciliation; no VERIFIED or final phase acceptance.'])


if __name__ == '__main__':
    print(json.dumps(run(), ensure_ascii=False, indent=2))
