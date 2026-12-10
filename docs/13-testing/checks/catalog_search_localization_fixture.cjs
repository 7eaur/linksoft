const { execFileSync } = require('node:child_process');
const vm = require('node:vm');
const assert = require('node:assert/strict');

const source = process.argv[2] ?? '55e286591ac09b60129153c364212d4d5f1067aa';
const root = source + ':project/project/resources/views/';
const consumers = [
  'themes/dark/partials/nav.blade.php',
  'themes/light/partials/nav.blade.php',
  'themes/dark/partials/user/daybreak/script.blade.php',
];
const tick = () => new Promise(resolve => setImmediate(resolve));

(async () => {
  for (const file of consumers) {
    const blade = execFileSync('git', ['show', root + file], {encoding: 'utf8'});
    const start = blade.indexOf('const searchInput =');
    const end = blade.indexOf("searchInput.addEventListener('focus'", start);
    assert.ok(start >= 0 && end > start);
    const listenerCode = blade.slice(start, end)
      .replace(/\{\{\s*route\('navSearch'\)\s*\}\}/g, '/axios/nav-search')
      .replace(/(?:@lang\('([^']+)'\)|\{\{\s*__\('([^']+)'\)\s*\}\})/g, (_, a, b) => 'DICT(' + (a ?? b) + ')');
    const input = {
      value: '',
      addEventListener(event, listener) {
        assert.equal(event, 'input');
        this.run = listener;
      },
    };
    const results = {
      _html: '', rows: [],
      set innerHTML(value) { this._html = value; this.rows.length = 0; },
      get innerHTML() { return this._html; },
      appendChild(item) { this.rows.push(item); }
    };
    const calls = [];
    const sandbox = {
      document: {
        getElementById(id) { return id === 'search-input' ? input : results; },
        createElement() { return { classList: { add() {} } }; }
      },
      axios: { get(path, options) {
        assert.equal(path, '/axios/nav-search');
        return new Promise((resolve, reject) => calls.push({ resolve, reject, query: options.params.query }));
      }},
      $: () => ({ removeClass() {} }),
      console: { error() {} },
    };
    vm.runInNewContext(listenerCode, sandbox, { filename: file });
    const send = query => {
      input.value = query;
      input.run();
      return calls.at(-1);
    };
    const item = name => ({ name, typeOf: 'card Service', preview: '/image', details_route: '/card/one' });
    send('غير موجود').resolve({ data: [] });
    await tick();
    assert.equal(results.innerHTML, '');
    assert.equal(results.rows.length, 0);
    const older = send('بط');
    const newer = send('بطاقة');
    assert.equal(older.query, 'بط');
    assert.equal(newer.query, 'بطاقة');
    newer.resolve({ data: [item('نتيجة أحدث')] });
    await tick();
    assert.match(results.rows[0].innerHTML, /نتيجة أحدث/);
    assert.match(results.rows[0].innerHTML, /card Service/);
    older.resolve({ data: [item('نتيجة أقدم')] });
    await tick();
    assert.match(results.rows[0].innerHTML, /نتيجة أقدم/);
    send('رفض').reject(new Error('fixture only'));
    await tick();
    assert.match(results.innerHTML, /DICT\(Error occurred while searching\.\)/);
    process.stdout.write(file + ' empty=REPRODUCED stale=REPRODUCED raw_badge=REPRODUCED localized_error=PASS\n');
  }
})().catch(error => {
  console.error(error);
  process.exitCode = 1;
});
