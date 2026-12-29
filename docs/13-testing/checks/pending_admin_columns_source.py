#!/usr/bin/env python3
"""Read-only, pinned evidence for migration journal, role and subscriber columns.
Never reads SQL INSERT values, boots PHP, executes SQL or contacts the application.
Source assertions are not runtime tests or complete consumer discovery.
"""
import hashlib
import json
import shutil
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[3]
TARGET = 'b405dd9107583929ea280e091a945f0ced4ccba8'
OBSERVED = '55e286591ac09b60129153c364212d4d5f1067aa'
P = 'project/project/'
REPO = P + 'vendor/laravel/framework/src/Illuminate/Database/Migrations/DatabaseMigrationRepository.php'
MIGRATOR = P + 'vendor/laravel/framework/src/Illuminate/Database/Migrations/Migrator.php'
ROLE = P + 'app/Http/Controllers/Admin/RolePermissionController.php'
SUB = P + 'app/Http/Controllers/Admin/SubscribeController.php'
FRONT = P + 'app/Http/Controllers/FrontendController.php'
MIDDLE = P + 'app/Http/Middleware/AdminAuthorizeMiddleware.php'
HELPER = P + 'app/Helpers/helpers.php'
RANGES = {
 REPO: 'L43-171,L180-206: journal readers/writers/schema declaration; NONE EXECUTED',
 MIGRATOR: 'L118-149,L175-192,L211-229,L267-315,L380-398: pending/step/log/rollback consumer; NONE EXECUTED',
 P+'vendor/laravel/framework/src/Illuminate/Database/MigrationServiceProvider.php': 'L59-65,L78-81: config binding',
 P+'config/database.php': 'L101-109: journal table name only',
 'railway/start.sh': 'L40-66: table/name probe and selected migration command; NEVER EXECUTED',
 ROLE: 'L18-49,L57-126,L129-145,L194-304: role list/read/create/update/delete/staff assignment',
 P+'app/Models/Role.php': 'L8-21: guarded id, permission cast, roleUsers',
 P+'app/Models/Admin.php': 'L86-89: role relation',
 MIDDLE: 'L16-26: permission consumer and empty-permission branch',
 HELPER: 'L1196-1208: adminAccessRoute permission consumer',
 P+'config/role.php': 'L3-18: flat module vocabulary',
 P+'app/Jobs/UserAllRecordDeleteJob.php': 'L35-71: roles.user_id cleanup reader, NEVER EXECUTED',
 P+'resources/views/admin/role_permission/index.blade.php': 'L30-44,L150-230,L246-320: form name/status/access and hidden role id',
 P+'app/Models/Subscriber.php': 'L7-11: table and guarded id',
 FRONT: 'L140-154: subscribe validation/write/redirect',
 SUB: 'L13-74: count, email/date filtering, DataTables output',
 P+'resources/views/admin/subscribe/list.blade.php': 'L1-105,L297-345: stats and AJAX field readers/filter; VISUAL_NOT_TESTED',
 P+'routes/web.php': 'L74,L161: maintenance group and public subscribe declaration',
 P+'routes/admin.php': 'L102-145,L416-421: auth/demo/Manage Staff and All Marketing declarations',
 P+'vendor/laravel/framework/src/Illuminate/Database/Eloquent/Concerns/HasTimestamps.php': 'L14,L62-79,L132-135: ORM timestamp writer when enabled',
}
MEANINGS = {
 'migrations': {
  'id': 'Database-generated surrogate primary key for a journal row; repository operations identify a migration by name rather than this id.',
  'migration': 'Migration basename used to exclude already recorded files and to locate rollback files; log inserts it and delete removes rows by name. No unique name constraint in the source dump.',
  'batch': 'Execution group assigned from max(batch)+1; read by chronological history, last group, step and explicit batch rollback. Step mode increments per file. No timestamps in this table.',
 },
 'roles': {
  'id': 'Role primary key used by role CRUD, Admin.role_id and Role.roleUsers; used-role deletion checks the Admin relationship.',
  'user_id': 'Owner written from the authenticated administrator by roleCreate; source dump FK instead targets users.id. Cleanup also filters this value. A07-S39 remains unresolved.',
  'name': 'Staff role display label and role-list search value, required on create/update; source varchar255 but local validation only requires presence.',
  'permission': 'Text serialized through Eloquent array cast; admin access[] values replace the array. Middleware and adminAccessRoute compare module names; an empty/missing permission list permits continuation in those bodies.',
  'status': 'Role activation marker, required boolean on write; available-role selectors filter status=1. The reviewed permission consumers do not check role.status directly; existing assignment revocation needs integration tests.',
  'created_at': 'ORM creation timestamp when timestamps are enabled; generic role JSON can serialize it. No explicit role-specific business ordering by this field in the reviewed methods.',
  'updated_at': 'ORM update timestamp when timestamps are enabled; generic role JSON can serialize it. No explicit role-specific business rule reads it in the reviewed methods.',
 },
 'subscribers': {
  'id': 'Database-generated subscription primary key, used for COUNT(id) statistics and descending administrative ordering.',
  'email': 'Public newsletter address written after required/email/min8/max100/unique validation; admin displays it and performs LIKE filters. Source varchar255, with no email unique constraint in the dump.',
  'created_at': 'ORM creation timestamp consumed by today/week/month/year statistics, single/range date filters and formatted subscription date.',
  'updated_at': 'ORM update timestamp when enabled; no subscriber-specific business read or update endpoint was found in the reviewed controller methods. Generic serialization remains possible.',
 },
}
EDGES = {
 ROLE: ['roles.'+x for x in ['id','user_id','name','status','permission']],
 P+'app/Models/Role.php': ['roles.id','roles.permission'],
 P+'app/Models/Admin.php': ['roles.id'],
 MIDDLE: ['roles.permission'], HELPER: ['roles.permission'],
 P+'app/Jobs/UserAllRecordDeleteJob.php': ['roles.user_id'],
 FRONT: ['subscribers.email'],
 SUB: ['subscribers.id','subscribers.email','subscribers.created_at'],
}

def git(*args):
 return subprocess.check_output(['git',*args],cwd=ROOT)

def run():
 census=json.loads((ROOT/'docs/17-indexes/machine/manual/A01-install-ddl-census.json').read_text())
 assert census['source_sha']==TARGET
 for name, fields in MEANINGS.items():
  assert set(fields)==set(census['tables'][name]['columns'])
 files=[]; codes={}
 for path, section in RANGES.items():
  raw=git('show',TARGET+':'+path); codes[path]=raw.decode()
  files.append(dict(path=path,reviewed_range=section,sha256=hashlib.sha256(raw).hexdigest(),target_blob=git('rev-parse',TARGET+':'+path).decode().strip(),observed_blob=git('rev-parse',OBSERVED+':'+path).decode().strip()))
 checks=[]
 def check(key,path,tokens):
  ok=all(x in codes[path] for x in tokens)
  checks.append(dict(id=key,path=path,result='PASS_SOURCE_EVIDENCE' if ok else 'UNRESOLVED_SOURCE_EVIDENCE',matching_lines=[i for i,l in enumerate(codes[path].splitlines(),1) if any(x in l for x in tokens)]))
 check('journal-name-read-write-delete',REPO,["->pluck('migration')->all()","$record = ['migration' => $file, 'batch' => $batch];","->where('migration', $migration->migration)->delete();"])
 check('journal-batch-read',REPO,["->max('batch')","->where('batch', $batch)","->pluck('batch', 'migration')->all()"])
 check('journal-schema-declaration',REPO,["$table->increments('id');","$table->string('migration');","$table->integer('batch');"])
 check('pending-and-log-consumers',MIGRATOR,['$this->repository->getRan()','$this->repository->log($name, $batch);','$this->repository->delete($migration);'])
 check('missing-rollback-file-skips',MIGRATOR,["Arr::get($files, $migration->migration)",'Migration not found', 'continue;'])
 check('role-owner-writer',ROLE,['$role->user_id = auth()->id();'])
 check('role-write-fields',ROLE,["'status' => 'required|boolean'","'access' => 'required|array|min:1'",'$role->permission =',"Role::where('status',1)->get()"])
 check('role-cast-and-assignment',P+'app/Models/Role.php',["'permission' => 'array'","$this->hasMany(Admin::class, 'role_id')"])
 check('middleware-permission-not-status-consumer',MIDDLE,['$permissionLists =', 'if (!$permissionLists)', 'return $next($request);'])
 check('newsletter-write-contract',FRONT,["'email' => 'required|email|min:8|max:100|unique:subscribers'",'$subscribe->email = $purifiedData->email;','$subscribe->save();'])
 check('newsletter-field-readers',SUB,["COUNT(id)","DATE(created_at)","where('email', 'LIKE'","dateTime($item->created_at"])
 fields=[dict(id='COLUMN:'+table+'.'+name,meaning=meaning,ddl=census['tables'][table]['columns'][name]) for table,names in MEANINGS.items() for name,meaning in names.items()]
 return dict(batch='A01-R07',source_sha=TARGET,observed_sha=OBSERVED,documentation_parent=git('rev-parse','HEAD').decode().strip(),fields=fields,tables={n:census['tables'][n] for n in MEANINGS},reviewed_files=files,direct_consumers=EDGES,source_checks=checks,observed_boot_delta={'target': 'L41-66: three selected names, applied count 3', 'observed': 'L41-68: identity migration added, four selected names, applied count 4', 'meaning': 'Existing observed overlay from SOURCE-DELTA; target retained; not boot execution'},environment={'php_cli':shutil.which('php'),'python':__import__('sys').version.split()[0]},limits=['DDL metadata only reused; no SQL INSERT rows or customer addresses exported.','Source checks assert bounded source evidence, not PHP execution, global consumer completeness, actual database schema, or functional/visual acceptance.','No migrations, seeders, worker, cron, database, HTTP, email, live roles or subscriber writes executed.','Source permissions and owner mismatch retain A07-S01/S02/S04/S39 and Q04/S20; no new duplicate issue identities.'])

if __name__=='__main__':
 result=run();print(json.dumps(result,ensure_ascii=False,indent=2));raise SystemExit(any(x['result']!='PASS_SOURCE_EVIDENCE' for x in result['source_checks']))
