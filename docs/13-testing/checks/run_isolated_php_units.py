#!/usr/bin/env python3
"""Run reviewed pinned classes in a standalone PHP process with memory doubles."""
import argparse,hashlib,json,subprocess
from pathlib import Path
ROOT=Path(__file__).resolve().parents[3]
TARGET='b405dd9107583929ea280e091a945f0ced4ccba8'
SOURCES={'A05':['app/Traits/ApiValidation.php','app/Http/Middleware/CheckModuleApi.php','app/Traits/MakeOrder.php','app/Jobs/CodeSendBuyer.php','app/Models/TopUpService.php','app/Imports/TopUpServiceImport.php'],'A04':['app/Traits/MakeOrder.php','app/Jobs/CodeSendBuyer.php'],'A03':['app/Models/CardService.php','app/Models/TopUpService.php','app/Http/Requests/CardServiceRequest.php','app/Http/Requests/TopUpServiceRequest.php'],'A02':['app/Jobs/CodeSendBuyer.php','app/Imports/CodeImport.php','app/Exports/CodeExport.php']}
def run(stage,php):
 files=[]
 for path in SOURCES[stage]:
  path='project/project/'+path;raw=subprocess.check_output(['git','show',TARGET+':'+path],cwd=ROOT)
  files.append(dict(path=path,source=raw.decode(),sha256=hashlib.sha256(raw).hexdigest()))
 proc=subprocess.run([php,'-n','-d','disable_functions=exec,shell_exec,system,passthru,popen,proc_open,fsockopen,pfsockopen,stream_socket_client','-d','allow_url_fopen=0',str(Path(__file__).with_name('isolated_php_units.php'))],input=json.dumps(dict(stage=stage,source_sha=TARGET,sources=files)).encode(),capture_output=True,timeout=30)
 result=json.loads(proc.stdout);result['exit_code']=proc.returncode;result['sources']=[{k:v for k,v in f.items() if k!='source'} for f in files];return result
if __name__=='__main__':
 p=argparse.ArgumentParser();p.add_argument('stage',choices=SOURCES);p.add_argument('--php',required=True);a=p.parse_args();r=run(a.stage,a.php);print(json.dumps(r,ensure_ascii=False,indent=2));raise SystemExit(r['exit_code'])
