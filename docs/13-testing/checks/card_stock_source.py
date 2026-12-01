"""Pinned, literal source census; no application execution, DB, secrets or network.
Run from repository root: python docs/13-testing/checks/card_stock_source.py
"""
import subprocess,json,re,hashlib
from pathlib import Path
BASE='d166a513988abce8b705de057665f63a3fe04e70'
def git(*args):return subprocess.check_output(['git',*args])
paths=git('ls-tree','-r','--name-only',BASE,'project/project/app').decode().splitlines()
patterns={
 'import_export_sample':r'\b(?:CodeImport|CodeExport|csvSampleDownload)\b',
 'stock_relation':r'\bactiveCodes\b|->codes\s*\(',
 'delivery_dispatch':r'\bCodeSendBuyer\b',
}
rows=[]
for path in paths:
 if not path.endswith('.php'):continue
 raw=git('show',f'{BASE}:{path}');text=raw.decode()
 for number,line in enumerate(text.splitlines(),1):
  for kind,pattern in patterns.items():
   if re.search(pattern,line):rows.append({'path':path,'line':number,'kind':kind,'blob_sha':git('rev-parse',f'{BASE}:{path}').decode().strip()})
# Assertions check the evidence claimed in the report, not functional behavior.
def source(path):return git('show',f'{BASE}:project/project/{path}').decode()
job=source('app/Jobs/CodeSendBuyer.php');imp=source('app/Imports/CodeImport.php')
checks={
 'scoped_active_stock_read':"$service->codes()->where('status', 1)->take($detail->qty)" in job,
 'order_snapshot_before_stock_delete':job.index('$detail->save();')<job.index('$code->delete();'),
 'no_explicit_lock_in_job':'lockForUpdate' not in job,
 'no_explicit_transaction_in_job':'transaction(' not in job,
 'delivery_dispatched_for_card':"if ($order->order_for == 'card')" in source('app/Traits/MakeOrder.php') and 'dispatch(new CodeSendBuyer($order))' in source('app/Traits/MakeOrder.php'),
 'import_catches_exception_and_continues':bool(re.search(r'catch\s*\(\\Exception\s+\$e\)\s*\{\s*continue;',imp)),
 'three_sample_call_sites':len({r['path'] for r in rows if r['kind']=='import_export_sample' and '/Controllers/' in r['path'] and 'csvSampleDownload' in git('show',f"{BASE}:{r['path']}").decode().splitlines()[r['line']-1]})==3,
}
assert all(checks.values()), checks
out={'baseline_sha':BASE,'method':'literal scan of all tracked app PHP files, no AST/runtime','scanned_php_files':sum(p.endswith('.php') for p in paths),'matches':len(rows),'unique_matched_files':len({r['path'] for r in rows}),'checks':checks,'limitations':['Literal references are not complete dynamic dependency resolution.','No PHP/Laravel/DB/browser execution.','Job-local absence of locks is not proof of absence in callers.'],'rows':rows}
Path('docs/17-indexes/machine/manual/card-stock-consumers.json').write_text(json.dumps(out,ensure_ascii=False,indent=2)+'\n')
print(json.dumps({k:v for k,v in out.items() if k!='rows'},ensure_ascii=False))
