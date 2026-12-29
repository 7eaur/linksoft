#!/usr/bin/env python3
"""Cross-reference existing security audit using Git metadata and bounded source.

Does not execute license/installer/cleanup code or read license state/secrets.
"""
import json,re,subprocess
from pathlib import Path
ROOT=Path(__file__).resolve().parents[3]
TARGET='b405dd9107583929ea280e091a945f0ced4ccba8'
OBSERVED='55e286591ac09b60129153c364212d4d5f1067aa'
AUDIT='119e6463c94efeaa2a00d4c31263640cf47fde68'
def git(*a):return subprocess.check_output(['git',*a],cwd=ROOT).decode()
def blob(sha,path):return git('rev-parse',sha+':'+path).strip()
def run():
 prefixes=['project/project/vendor/strilluminate/default/','project/project/vendor/xsoap/init/']
 paths=[p for p in git('ls-tree','-r','--name-only',TARGET).splitlines() if p.startswith(tuple(prefixes))]
 pairs=[dict(path=p,target_blob=blob(TARGET,p),observed_blob=blob(OBSERVED,p)) for p in paths]
 selected={
 'project/project/vendor/xsoap/init/src/Cont/RT.php':['pushMiddlewareToGroup'],
 'project/project/vendor/xsoap/init/src/Draug/MD.php':['Ai::getData'],
 'project/project/vendor/xsoap/init/src/Ars/Ai.php':['class_exists','rrmdir'],
 'project/project/vendor/xsoap/init/src/Cri/MT.php':['filetype','unlink','rmdir'],
 'project/project/vendor/strilluminate/default/src/Activewor/IN.php':['function getToken','http_build_query','www:','function setEnv','fopen','fwrite'],
 'project/project/vendor/strilluminate/default/src/Activewor/RR.php':['curl_exec','function fwCircuit','file_put_contents'],
 'project/project/bootstrap/cache/packages.php':['strilluminate/default','xsoap/init'],
 'project/project/app/Http/Middleware/AdminAuthorizeMiddleware.php':['permissionLists','return $next'],
 'project/project/app/Http/Middleware/CheckStatusApi.php':['diffInSeconds','return $next'],
 'project/project/app/Helpers/GoogleAuthenticator.php':['chart.googleapis.com','secret='],
 }
 evidence=[]
 for p,needles in selected.items():
  code=git('show',TARGET+':'+p)
  evidence.append(dict(path=p,target_blob=blob(TARGET,p),observed_blob=blob(OBSERVED,p),matching_lines={needle:[n for n,line in enumerate(code.splitlines(),1) if needle in line] for needle in needles}))
 issues=[]
 for n,line in enumerate((ROOT/'docs/KNOWN-ISSUES.md').read_text().splitlines(),1):
  m=re.match(r'- (A07-S\d+) \[([^]]+)\]',line)
  if m:
   id=m[1];unit=id in ('A07-S01','A07-S09','A07-S10')
   issues.append(dict(id=id,line=n,prior_classification=m[2],review='ISOLATED_UNIT_SUBSET_FAILS_OPEN' if unit else 'PRIOR_SOURCE_CONTRACT_FAIL_OPEN' if id=='A07-S39' else 'PRIOR_EVIDENCE_READ_INTEGRATION_NOT_RUN',status='OPEN_NO_ACCEPTANCE_CHANGE'))
 return dict(target_source_sha=TARGET,observed_source_sha=OBSERVED,independent_security_docs_sha=AUDIT,documentation_parent=git('rev-parse','HEAD').strip(),package_files=len(pairs),package_same_blobs=sum(p['target_blob']==p['observed_blob'] for p in pairs),package_identity=pairs,source_locations=evidence,security_issue_count=len(issues),issue_review=issues,limits=['Package metadata identity does not prove upstream provenance, absence of malicious code, or live runtime state.','Independent audit findings retain original SEC-AUDIT IDs and pinned documents; advisory queries and remote account permissions are historical, not revalidated here.','No license state file content, secrets, phpinfo, live HTTP, installer, deletion, migration, seeder or worker executed.','Only selected source locations and unit subset revalidated; other security issues remain open pending full synthetic integration.'])
if __name__=='__main__':print(json.dumps(run(),ensure_ascii=False,indent=2))
