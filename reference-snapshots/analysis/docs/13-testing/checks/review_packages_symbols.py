#!/usr/bin/env python3
"""Pinned PHP syntax/symbols and package identities. No application bootstrap."""
import argparse,collections,csv,hashlib,io,json,os,subprocess
from pathlib import Path
ROOT=Path(__file__).resolve().parents[3]
TARGET='b405dd9107583929ea280e091a945f0ced4ccba8'
def git(*args):return subprocess.check_output(['git',*args],cwd=ROOT)
def source(path):return git('show',TARGET+':'+path)
def run(php,extension_dir):
 paths=git('ls-tree','-r','--name-only',TARGET).decode().splitlines()
 files=[dict(path=p,source=source(p).decode()) for p in paths if p.startswith('project/project/app/') and p.endswith('.php')]
 proc=subprocess.run([php,'-n','-d','extension_dir='+extension_dir,'-d','extension=tokenizer',str(Path(__file__).with_name('source_symbol_tokens.php'))],input=json.dumps(files).encode(),capture_output=True,check=True)
 symbols=json.loads(proc.stdout)
 for r,f in zip(symbols['files'],files):r['blob_sha']=hashlib.sha1(b'blob '+str(len(f['source'].encode())).encode()+b'\0'+f['source'].encode()).hexdigest()
 lock=json.loads(source('project/project/composer.lock'))
 packages={p['name']:dict(version=p['version'],license=p.get('license',[]),group=g) for k,g in [('packages','production'),('packages-dev','dev')] for p in lock[k]}
 inventory={r['name']:r for r in csv.DictReader((ROOT/'docs/17-indexes/inventory/composer-packages.csv').open())}
 installed=json.loads(source('project/project/vendor/composer/installed.json'))['packages']
 installed={p['name']:p['version'] for p in installed}
 mismatches=[dict(name=n,lock=p,inventory=inventory.get(n),installed_version=installed.get(n)) for n,p in packages.items() if n not in inventory or any([p['version']!=inventory[n]['version'], ';'.join(p['license'])!=inventory[n]['license'],p['group']!=inventory[n]['group'],installed.get(n)!=p['version']])]
 mobile=[p for p in paths if '/vendor/' not in p and '/node_modules/' not in p and (p.endswith(('.dart','.apk','.ipa','.aab')) or Path(p).name in ('pubspec.yaml','AndroidManifest.xml','Podfile') or '.xcodeproj/' in p)]
 return dict(source_sha=TARGET,documentation_head=git('rev-parse','HEAD').decode().strip(),php=symbols['php_version'],syntax_files=len(files),syntax_failures=[r for r in symbols['files'] if r['parse']!='PASS_PHP_SYNTAX'],named_declarations=sum(len(r['symbols']) for r in symbols['files']),declaration_kinds=dict(collections.Counter(s['kind'] for r in symbols['files'] for s in r['symbols'])),files=symbols['files'],packages=packages,package_count=len(packages),inventory_count=len(inventory),installed_count=len(installed),mismatches=mismatches,inventory_only=sorted(inventory.keys()-packages.keys()),installed_only=sorted(installed.keys()-packages.keys()),first_party_mobile_candidate_paths=mobile,limits=['PHP tokenizer named declarations, not AST/semantic documentation, closures, ownership or complete symbol relations.','composer.lock vs installed.json is metadata only; vendor files/lock references and license texts are not verified.','No vulnerability database or legal compliance assertion; no external requests.','Mobile search uses filenames/extensions in this repository; external repository/client is unknown.'])
if __name__=='__main__':
 p=argparse.ArgumentParser();p.add_argument('--php',required=True);p.add_argument('--extension-dir',required=True);args=p.parse_args();result=run(args.php,args.extension_dir);print(json.dumps(result,ensure_ascii=False,indent=2));raise SystemExit(bool(result['syntax_failures'] or result['mismatches'] or result['inventory_only'] or result['installed_only']))
