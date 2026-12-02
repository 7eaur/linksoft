"""Static inventory checks only. Never imports or executes audited PHP.
Usage: python3 security_autoload_boundary.py SOURCE_APP_ROOT OUTPUT_DIRECTORY
Does not establish PHP syntax validity or runtime safety.
"""
from pathlib import Path
import re,json,hashlib,collections,os,sys
if len(sys.argv)!=3: raise SystemExit(__doc__)
out=Path(sys.argv[2]); out.mkdir(parents=True,exist_ok=True)
base=Path(sys.argv[1]).resolve();vendor=base/'vendor';c=vendor/'composer'
quoted=rb"'((?:\\.|[^'\\])*)'"
def unescape(b):return b.replace(b"\\'",b"'").replace(b'\\\\',b'\\')
def pairs(p,kind):
 data=p.read_bytes()
 if kind=='normal':
  regex=quoted+rb'\s*=>\s*(\$vendorDir|\$baseDir)\s*\.\s*'+quoted
  return {unescape(k):(vendor if r==b'$vendorDir' else base)/os.fsdecode(unescape(v).lstrip(b'/')) for k,r,v in re.findall(regex,data)}
 regex=quoted+rb"\s*=>\s*__DIR__\s*\.\s*'(/\.\.(?:/\.\.)?)'\s*\.\s*"+quoted
 return {unescape(k):(vendor if prefix==b'/..' else base)/os.fsdecode(unescape(v).lstrip(b'/')) for k,prefix,v in re.findall(regex,data)}
classes=pairs(c/'autoload_classmap.php','normal');files=pairs(c/'autoload_files.php','normal');static=pairs(c/'autoload_static.php','static')
assert all(static.get(k)==v for k,v in (classes|files).items())
assert len(static)==len(classes)+len(files)
paths=list(classes.values())+list(files.values());escaped=[str(p) for p in paths if base not in p.resolve().parents];missing=[str(p.relative_to(base)) for p in paths if not p.is_file()]
meta=json.loads((c/'installed.json').read_text())['packages'];declared={}
for pkg in meta:
 for file in pkg.get('autoload',{}).get('files',[]):
  p=(c/pkg['install-path']/file).resolve();declared[p]=pkg['name']
root=json.loads((base/'composer.json').read_text());declared.update({(base/p).resolve():'ROOT' for p in root['autoload'].get('files',[])})
actual={p.resolve() for p in files.values()};additional=[str(p.relative_to(base)) for p in actual-declared.keys()];omitted=[str(p.relative_to(base)) for p in declared.keys()-actual]
all_mapped=set()
for p in (c/'autoload_psr4.php',c/'autoload_namespaces.php'):
 for r,v in re.findall(rb'(\$vendorDir|\$baseDir)\s*\.\s*'+quoted,p.read_bytes()):
  all_mapped.add((vendor if r==b'$vendorDir' else base)/os.fsdecode(unescape(v).lstrip(b'/')))
checks={'classmap_entries':len(classes),'autoload_files_entries':len(files),'static_map_entries':len(static),'map_path_escape':escaped,'missing_files':missing,'files_extra_to_manifest':additional,'files_omitted_from_manifest':omitted,'psr_directories':len(all_mapped),'psr_dir_escape':sum(base not in p.resolve().parents and base!=p.resolve() for p in all_mapped),'psr_missing':sorted(str(p.relative_to(base)) for p in all_mapped if not p.is_dir())}
metadata=(c/'installed.php').read_text()
rows={name:body for name,body in re.findall(r"^        '([^']+)' => array\(\n(.*?)^        \),",metadata,re.M|re.S)}
checks['installed_php_package_rows']=len(rows)
checks['installed_metadata_mismatches']=[]
for pkg in meta:
 body=rows.get(pkg['name'],'');ref=re.search(r"'reference' => '([^']*)'",body);ver=re.search(r"'pretty_version' => '([^']*)'",body)
 if not ref or ref[1]!=pkg.get('source',{}).get('reference') or not ver or ver[1]!=pkg['version']:checks['installed_metadata_mismatches'].append(pkg['name'])
print(json.dumps(checks,indent=2))
(out/'autoload-check-results.json').write_text(json.dumps(checks,indent=2))
lockbins={}
for pkg in meta:
 for file in pkg.get('bin',[]):lockbins[Path(file).name]=(c/pkg['install-path']/file).resolve()
manifestbins={}
for pkg in meta:
 p=(c/pkg['install-path']/'composer.json').resolve()
 if p.is_file():
  obj=json.loads(p.read_text())
  for file in obj.get('bin',[]):manifestbins[Path(file).name]=(p.parent/file).resolve()
checksbin=[]
for file in sorted((vendor/'bin').glob('*')):
 data=file.read_bytes();text=data.decode();target=None;style='windows' if file.suffix=='.bat' else 'shell' if '#!/usr/bin/env sh' in text else 'php'
 if style=='php':
  matches=re.findall(rb"return include __DIR__ \. '/\.\.'\.'([^']+)'",data)
  if matches:target=(vendor/os.fsdecode(matches[-1]).lstrip('/')).resolve()
 elif style=='windows':
  match=re.search(r'SET BIN_TARGET=%~dp0/([^\r\n]+)',text)
  if match:target=(vendor/'bin'/match[1]).resolve()
 elif file.name=='sail':target=(vendor/'laravel/sail/bin/sail').resolve()
 entry={'file':str(file.relative_to(base)),'style':style,'target':str(target.relative_to(base)) if target and base in target.parents else 'unresolved','target_exists':bool(target and target.is_file()),'declared_bin_matches':target==manifestbins.get(file.stem if file.suffix=='.bat' else file.name) if style!='windows' else (target==manifestbins.get(file.stem) if file.name=='sail.bat' else target==file.with_suffix('').resolve()),'sha256':hashlib.sha256(data).hexdigest()}
 checksbin.append(entry)
print('bin',len(checksbin),'unresolved',sum(x['target']=='unresolved' for x in checksbin),'not-declared',sum(not x['declared_bin_matches'] for x in checksbin))
(out/'bin-check-results.json').write_text(json.dumps(checksbin,indent=2))

assert not escaped and not missing and not additional and not omitted
assert not checks["installed_metadata_mismatches"]
assert all(x["target_exists"] and x["declared_bin_matches"] for x in checksbin)
