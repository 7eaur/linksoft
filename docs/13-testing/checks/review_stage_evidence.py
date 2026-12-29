#!/usr/bin/env python3
"""Revalidate selected existing source claims. PASS_STATIC is not PHP behavior.

Print safe JSON (paths, hashes, source line locations and booleans), no source
values, credentials, SQL or network. This deliberately does not assert closure.
"""
import argparse
import hashlib
import json
import re
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[3]


def run(stage, sha):
    files, checks = {}, []

    def source(path):
        path = 'project/project/' + path
        if path not in files:
            raw = subprocess.check_output(['git', 'show', sha + ':' + path], cwd=ROOT)
            files[path] = {'raw': raw.decode(), 'sha256': hashlib.sha256(raw).hexdigest(),
                           'blob_sha': subprocess.check_output(['git', 'rev-parse', sha + ':' + path], cwd=ROOT).decode().strip()}
        return path, files[path]['raw']

    def method(path, name):
        p, code = source(path)
        found = re.search(r'\bfunction\s+' + re.escape(name) + r'\s*\(', code)
        if not found:
            raise ValueError('Named method not found: ' + name)
        rest = code[found.end():]
        nxt = re.search(r'\n\s*(?:public|protected|private)\s+(?:static\s+)?function\s', rest)
        return p, code[found.start():found.end() + (nxt.start() if nxt else len(rest))]

    def check(key, issue, paths, ok, needles=()):
        locations = []
        for p in paths:
            code = files[p]['raw']
            locations.append({'path': p, 'blob_sha': files[p]['blob_sha'],
                              'matching_lines': sorted({n for n, line in enumerate(code.splitlines(), 1)
                                                        if any(word in line for word in needles)})})
        checks.append({'id': key, 'existing_issue': issue,
                       'result': 'PASS_STATIC' if ok else 'FAIL_STATIC', 'evidence': locations})

    if stage == 'A03':
        for request in ('CardServiceRequest', 'TopUpServiceRequest'):
            p, code = source('app/Http/Requests/' + request + '.php')
            check('discount-domain-' + request, 'A03-S02', [p],
                  "'discount' => 'numeric|min:0'" in code and "'price' => 'required|numeric|min:0'" in code,
                  ("'discount'", "'price'", "'discount_type'"))
        card, c = method('app/Models/CardService.php', 'getDiscount')
        topup, t = method('app/Models/TopUpService.php', 'getDiscount')
        check('discount-formula', 'A03-S02', [card, topup],
              all('($this->discount * $this->price) / 100' in s and '$discount = $this->discount;' in s for s in (c, t)),
              ('getDiscount', '$discount'))
        check('discount-rounding-difference', 'A03-T03', [card, topup],
              'return $discount;' in c and 'return round($discount, 2);' in t,
              ('return $discount;', 'return round($discount, 2);'))
    elif stage == 'A04':
        route, r = source('routes/api.php')
        shop, s = source('app/Http/Controllers/Api/ShopController.php')
        check('wallet-route-local-handler', 'A04-O09', [route, shop],
              'walletPayment' in r and re.search(r'function\s+walletPayment\s*\(', s) is None,
              ('walletPayment',))
        _, pay = method('app/Http/Controllers/Api/ShopController.php', 'cardMakePayment')
        check('card-currency-field-contract', 'A04-O04', [shop],
              'selectedCurrency' in pay and 'supported_currency' in pay,
              ('selectedCurrency', 'supported_currency'))
    elif stage == 'A05':
        order, c = method('app/Traits/MakeOrder.php', 'orderCompleteAction')
        check('card-delivery-branch', 'A05-P01', [order],
              "if ($order->order_for == 'card')" in c and 'dispatch(new CodeSendBuyer($order))' in c,
              ('orderCompleteAction', 'CodeSendBuyer'))
        importer, i = source('app/Imports/TopUpServiceImport.php')
        check('local-import-not-upsert', 'A03-S04', [importer],
              'TopUpService::firstOrCreate(' in i and 'updateOrCreate' not in i,
              ('firstOrCreate', "'top_up_id'", "'name'"))
        gate, g = source('app/Http/Middleware/CheckModuleApi.php')
        check('module-flag-gate', 'A05-P02', [gate],
              'basicControl()->{$role} == 0' in g and 'return $next($request)' in g,
              ('basicControl', 'return $next'))
    elif stage == 'A06':
        basic, pay = method('app/Services/BasicService.php', 'preparePaymentUpgradation')
        check('deposit-save-before-dependent-effects', 'A03-CA10', [basic],
              '$deposit->save();' in pay and 'orderCompleteAction' in pay and
              pay.index('$deposit->save();') < pay.index('orderCompleteAction'),
              ('preparePaymentUpgradation', '$deposit->save();', 'orderCompleteAction'))
        _, transaction = method('app/Services/BasicService.php', 'makeTransaction')
        check('ledger-reference-local-omission', 'A04-O07', [basic],
              '$trxId' in transaction and '$charge_in_base_currency' in transaction and
              '$transaction->trx_id' not in transaction and '$transaction->charge' not in transaction,
              ('makeTransaction', '$transaction->'))
        wallet, w = method('app/Traits/MakeOrder.php', 'payByWallet')
        check('wallet-save-before-completion', 'A02-P01', [wallet],
              '$user->balance -= $order->amount;' in w and w.index('$user->save();') < w.index('orderCompleteAction'),
              ('payByWallet', '$user->balance', 'orderCompleteAction'))
    elif stage == 'A07':
        guard, g = source('app/Http/Middleware/AdminAuthorizeMiddleware.php')
        check('empty-permission-policy', 'A07-S01', [guard],
              re.search(r'if\s*\(!\$permissionLists\)\s*\{\s*return \$next\(\$request\);', g) is not None,
              ('permissionLists', 'return $next'))
        csrf, c = source('app/Http/Middleware/VerifyCsrfToken.php')
        check('csrf-exception-breadth', 'A02', [csrf],
              "'*sort*'" in c and "'*payment*'" in c,
              ('protected $except', "'*sort*'", "'*payment*'"))
    else:
        raise ValueError(stage)
    return {'stage': stage, 'source_sha': sha, 'method': 'selected literal source claims and local named method slices; not AST/runtime',
            'files': [{'path': p, 'blob_sha': v['blob_sha'], 'sha256': v['sha256'],
                       'lines': len(v['raw'].splitlines())} for p, v in files.items()],
            'checks': checks, 'pass_static': sum(c['result'] == 'PASS_STATIC' for c in checks),
            'fail_static': sum(c['result'] == 'FAIL_STATIC' for c in checks),
            'limits': ['Named-method slices are lexical; no dynamic dispatch, inheritance, PHP, database or browser tested.',
                       'Absence is confined to the inspected local source; no global absence or live exploit claim.',
                       'This source subset is not a phase denominator or closure assessment.']}


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('stage', choices=['A03', 'A04', 'A05', 'A06', 'A07'])
    parser.add_argument('--source', default='b405dd9107583929ea280e091a945f0ced4ccba8')
    args = parser.parse_args()
    if not re.fullmatch('[0-9a-f]{40}', args.source):
        parser.error('A full pinned SHA is required')
    result = run(args.stage, args.source)
    print(json.dumps(result, ensure_ascii=False, indent=2))
    raise SystemExit(bool(result['fail_static']))
