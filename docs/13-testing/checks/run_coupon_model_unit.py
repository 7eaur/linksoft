#!/usr/bin/env python3
"""Read one pinned class from Git and run reviewed pure methods with memory doubles."""
import argparse
import json
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[3]
TARGET = 'b405dd9107583929ea280e091a945f0ced4ccba8'


def run(php):
    raw = subprocess.check_output(['git', 'show', TARGET + ':project/project/app/Models/Coupon.php'], cwd=ROOT)
    process = subprocess.run([
        php, '-n', '-d', 'allow_url_fopen=0', '-d',
        'disable_functions=exec,shell_exec,system,passthru,popen,proc_open,fsockopen,pfsockopen,stream_socket_client',
        str(Path(__file__).with_name('coupon_model_unit.php')),
    ], input=json.dumps({'source_sha': TARGET, 'source': raw.decode()}).encode(), capture_output=True, timeout=15)
    if not process.stdout.lstrip().startswith(b'{'):
        raise RuntimeError('Standalone fixture did not produce JSON; inspect the local harness before claiming a result.')
    result = json.loads(process.stdout)
    assert result['exit_code'] == process.returncode
    return result


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--php', required=True)
    args = parser.parse_args()
    result = run(args.php)
    print(json.dumps(result, ensure_ascii=False, indent=2))
    raise SystemExit(result['exit_code'])
