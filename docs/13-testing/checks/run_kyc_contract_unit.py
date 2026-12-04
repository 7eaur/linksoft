#!/usr/bin/env python3
"""Run a reviewed KYC subset using pinned source and synthetic memory-only fixtures."""
import argparse
import hashlib
import json
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[3]
TARGET = 'b405dd9107583929ea280e091a945f0ced4ccba8'
SOURCES = [
    'app/Traits/ApiValidation.php', 'app/Models/Kyc.php', 'app/Models/UserKyc.php',
    'app/Http/Middleware/KYC.php', 'app/Http/Middleware/apiKYC.php',
    'app/Http/Controllers/User/KycVerificationController.php',
    'app/Http/Controllers/Api/ProfileController.php', 'app/Http/Controllers/Admin/KycController.php',
]


def run(php):
    sources = []
    for path in SOURCES:
        path = 'project/project/' + path
        raw = subprocess.check_output(['git', 'show', TARGET + ':' + path], cwd=ROOT)
        sources.append(dict(path=path, source=raw.decode(), sha256=hashlib.sha256(raw).hexdigest()))
    process = subprocess.run([
        php, '-n', '-d', 'allow_url_fopen=0', '-d',
        'disable_functions=exec,shell_exec,system,passthru,popen,proc_open,fsockopen,pfsockopen,stream_socket_client',
        str(Path(__file__).with_name('kyc_contract_unit.php')),
    ], input=json.dumps(dict(source_sha=TARGET, sources=sources)).encode(), capture_output=True, timeout=20)
    if not process.stdout.lstrip().startswith(b'{'):
        raise RuntimeError('Isolated fixture did not produce JSON. Inspect local stderr/harness before reporting a result. ' + process.stdout.decode()[:500])
    result = json.loads(process.stdout)
    assert result['exit_code'] == process.returncode
    result['sources'] = [{k: v for k, v in source.items() if k != 'source'} for source in sources]
    return result


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--php', required=True)
    args = parser.parse_args()
    result = run(args.php)
    print(json.dumps(result, ensure_ascii=False, indent=2))
    raise SystemExit(result['exit_code'])
