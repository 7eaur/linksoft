#!/usr/bin/env node
'use strict';
// Execute pinned view handlers with a minimal jQuery contract double.
// No browser, PHP, DataTables, HTTP, server, app bootstrap or real codes.
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const crypto = require('node:crypto');
const {execFileSync} = require('node:child_process');

const root = path.resolve(__dirname, '../../..');
const sourceSha = process.argv[2] || 'b405dd9107583929ea280e091a945f0ced4ccba8';
if (!/^[0-9a-f]{40}$/.test(sourceSha)) throw Error('A full pinned SHA is required');
const sourcePath = 'project/project/resources/views/admin/card/code/index.blade.php';
const source = execFileSync('git', ['show', `${sourceSha}:${sourcePath}`], {cwd: root, encoding: 'utf8'});
const startMarker = "$(document).on('click', '#datatableCheckAll'";
const endMarker = '\n        });\n    </script>';
const start = source.indexOf(startMarker);
const end = source.indexOf(endMarker, start);
if (start < 0 || end < 0) throw Error('Pinned handler boundaries changed; review extraction first');
const handlersSource = source.slice(start, end);
const script = new vm.Script(handlersSource, {filename: sourcePath});
const documentDouble = {};
const themePath = 'project/project/assets/admin/js/theme.min.js';
const themeSource = execFileSync('git', ['show', `${sourceSha}:${themePath}`], {cwd: root, encoding: 'utf8'});
const selectStart = themeSource.indexOf('select:function(t,e){');
if (selectStart < 0) throw Error('HSCore select wrapper boundary changed');
const functionStart = selectStart + 'select:'.length;
let braces = 0, quote = null, escaped = false, selectEnd = -1;
for (let i = themeSource.indexOf('{', functionStart); i < themeSource.length; i++) {
  const char = themeSource[i];
  if (quote) {
    if (escaped) escaped = false;
    else if (char === '\\') escaped = true;
    else if (char === quote) quote = null;
  } else if (char === '"' || char === "'") quote = char;
  else if (char === '{') braces++;
  else if (char === '}' && --braces === 0) { selectEnd = i + 1; break; }
}
if (selectEnd < 0) throw Error('Cannot extract HSCore select function');
const selectSource = themeSource.slice(functionStart, selectEnd);
const selectScript = new vm.Script(`(${selectSource})`, {filename: themePath});

function fixture(withHsSelect = false) {
  const header = {id: 'datatableCheckAll', checked: false, role: 'header', attrs: {}};
  const rows = ['fixture-row-a', 'fixture-row-b'].map(id => ({id, role: 'row', checked: false,
    attrs: {'data-id': id}}));
  // Deliberately outside the table. Its existence in a live layout is unproven.
  const unrelated = {id: 'fixture-unrelated-setting', role: 'other', checked: false, attrs: {}};
  const checkboxes = [header, ...rows, unrelated];
  const bindings = new Map(), directBindings = new Map(), tableBindings = new Map();
  const calls = [], reloads = [], selected = new Set();
  const counter = {id: 'datatableCounter', text: '', attrs: {}},
    counterInfo = {id: 'datatableCounterInfo', visible: false, attrs: {}};
  const meta = {attrs: {content: 'fixture-not-a-real-csrf-token'}};
  function wrap(elements) {
    return {
      length: elements.length,
      on(event, selector, handler) {
        if (typeof selector === 'function') directBindings.set(`${event}:${elements[0].id}`, selector);
        else bindings.set(`${event}:${selector}`, handler);
        return this;
      },
      not(element) { return wrap(elements.filter(e => e !== element)); },
      prop(key, value) {
        if (arguments.length === 1) return elements[0]?.[key];
        for (const element of elements) element[key] = value;
        return this;
      },
      each(handler) { elements.forEach((element, index) => handler.call(element, index, element)); return this; },
      attr(key) { return elements[0]?.attrs[key]; },
      is(selector) { if (selector !== ':checked') throw Error('Unmodeled is'); return !!elements[0]?.checked; },
      text(value) { for (const e of elements) e.text = value; return this; },
      show() { for (const e of elements) e.visible = true; return this; },
      hide() { for (const e of elements) e.visible = false; return this; },
      find(selector) {
        if (selector !== 'td:first-child input[type="checkbox"]') throw Error('Unmodeled row selector');
        return wrap(elements.map(e => e.input));
      },
    };
  }
  function $(selector) {
    if (selector === documentDouble) return wrap([documentDouble]);
    if (typeof selector === 'object') return wrap([selector]);
    if (selector === 'input:checkbox') return wrap(checkboxes);
    if (selector === '.row-tic') return wrap(rows);
    if (selector === '.row-tic:checked') return wrap(rows.filter(r => r.checked));
    if (selector === 'meta[name="csrf-token"]') return wrap([meta]);
    if (selector.startsWith('#')) return wrap([...checkboxes, counter, counterInfo].filter(e => e.id === selector.slice(1)));
    throw Error(`Unmodeled jQuery selector: ${selector}`);
  }
  $.ajax = options => {
    // Capture only synthetic inputs. Never invoke success or issue a request.
    calls.push({ids: Array.from(options.data.strIds), method: options.type,
      action: options.url.includes('multipleStatusChange') ? 'change' :
        options.url.includes('multipleDelete') ? 'delete' : 'unresolved'});
  };
  const context = vm.createContext({$: $, document: documentDouble,
    location: {reload() { reloads.push('reload'); }}});
  script.runInContext(context, {timeout: 1000});
  if (bindings.size !== 4) throw Error(`Expected four delegated handler registrations, got ${bindings.size}`);
  const table = {
    rows(selector) {
      const selectedRows = selector === '.selected' ? rows.filter(r => selected.has(r.id)) : rows;
      return {
        data() { return selectedRows; },
        nodes() { return {each(fn) { selectedRows.forEach(input => fn({input})); }}; },
        select() { rows.forEach(r => selected.add(r.id)); table.emit('select'); },
        deselect() { selected.clear(); table.emit('deselect'); },
      };
    },
    on(event, fn) { tableBindings.set(event, fn); return this; },
    emit(event) { tableBindings.get(event)?.(); },
  };
  if (withHsSelect) {
    const hsSelect = selectScript.runInContext(context, {timeout: 1000});
    hsSelect({selector: 'td:first-child input[type="checkbox"]',
      classMap: {checkAll: '#datatableCheckAll', counter: '#datatableCounter', counterInfo: '#datatableCounterInfo'}}, table);
  }
  function fire(event, selector, element = {}) {
    directBindings.get(`${event}:${element.id}`)?.call(element);
    const fn = bindings.get(`${event}:${selector}`);
    if (!fn) throw Error('Unregistered handler');
    fn.call(element, {preventDefault() {}});
  }
  return {header, rows, unrelated, calls, reloads, fire, selected, table, counter, counterInfo};
}

const cases = [];
function test(id, expected, actual, scope) {
  cases.push({id, scope, expected, actual,
    result: JSON.stringify(expected) === JSON.stringify(actual) ? 'PASS_UNIT_JS' : 'FAIL_UNIT_JS'});
}
{
  const f = fixture(); f.header.checked = true; f.fire('click', '#datatableCheckAll', f.header);
  test('select-all-selects-table-rows', [true, true], f.rows.map(r => r.checked), 'header click handler');
  test('select-all-preserves-unrelated-checkbox', false, f.unrelated.checked,
    'synthetic checkbox outside table; live presence/integration not established');
}
{
  const f = fixture(); f.rows.forEach(r => r.checked = true); f.fire('change', '.row-tic', f.rows[1]);
  test('all-individual-rows-check-real-header', true, f.header.checked, 'local change handler only');
}
{
  const f = fixture(); f.header.checked = true; f.rows[0].checked = true;
  f.fire('change', '.row-tic', f.rows[1]);
  test('deselect-one-clears-real-header', false, f.header.checked, 'local change handler only');
}
for (const [selector, action] of [['.delete-multiple', 'delete'], ['.change-multiple', 'change']]) {
  const f = fixture(); f.rows[0].checked = true; f.fire('click', selector);
  test(`bulk-${action}-sends-selected-row-only`, [{ids: ['fixture-row-a'], method: 'post', action}],
    f.calls, 'AJAX contract double; URL rendering/server/authorization not tested');
  if (f.reloads.length) throw Error('No success callback should execute in this fixture');
}
{
  const f = fixture(true); f.header.checked = true; f.fire('click', '#datatableCheckAll', f.header);
  test('hs-select-all-updates-rows-counter', {checked: [true, true], selected: 2, count: 2, info: true},
    {checked: f.rows.map(r => r.checked), selected: f.selected.size, count: f.counter.text, info: f.counterInfo.visible},
    'original HSCore select wrapper plus DataTable contract double');
  test('hs-and-local-header-still-preserve-unrelated-checkbox', false, f.unrelated.checked,
    'original direct wrapper handler then local delegated handler; fixture-only outside checkbox');
}
{
  const f = fixture(true); f.rows[0].checked = true; f.selected.add(f.rows[0].id);
  f.table.emit('select'); f.fire('change', '.row-tic', f.rows[0]);
  test('hs-partial-selection-keeps-header-clear', false, f.header.checked,
    'DataTable select event modeled; real plugin event emission not executed');
  f.rows[1].checked = true; f.selected.add(f.rows[1].id);
  f.table.emit('select'); f.fire('change', '.row-tic', f.rows[1]);
  test('hs-select-event-corrects-header-despite-local-mismatch', true, f.header.checked,
    'source-backed compensating listener; not browser integration');
  f.rows[1].checked = false; f.selected.delete(f.rows[1].id);
  f.table.emit('deselect'); f.fire('change', '.row-tic', f.rows[1]);
  test('hs-deselect-event-corrects-header-despite-local-mismatch', false, f.header.checked,
    'source-backed compensating listener; not browser integration');
}
const output = {
  batch: 'A02-R02', source_sha: sourceSha, source_path: sourcePath,
  blob_sha: execFileSync('git', ['rev-parse', `${sourceSha}:${sourcePath}`], {cwd: root, encoding: 'utf8'}).trim(),
  extracted_sha256: crypto.createHash('sha256').update(handlersSource).digest('hex'),
  extracted_range: {start_line: source.slice(0, start).split('\n').length,
    end_line: source.slice(0, end).split('\n').length},
  hs_select: {path: themePath,
    blob_sha: execFileSync('git', ['rev-parse', `${sourceSha}:${themePath}`], {cwd: root, encoding: 'utf8'}).trim(),
    extracted_sha256: crypto.createHash('sha256').update(selectSource).digest('hex'),
    byte_range: [Buffer.byteLength(themeSource.slice(0, functionStart)), Buffer.byteLength(themeSource.slice(0, selectEnd))]},
  environment: {node: process.version, browser: 'NOT_RUN', jquery: 'CONTRACT_DOUBLE',
    ajax: 'CAPTURE_ONLY', php: 'NOT_RUN', datatables: 'CONTRACT_DOUBLE_FOR_HS_SELECT_CASES'},
  cases, counts: {pass: cases.filter(c => c.result === 'PASS_UNIT_JS').length,
    fail: cases.filter(c => c.result === 'FAIL_UNIT_JS').length},
  limits: ['Original four handler bodies execute unchanged; extraction omits the ready wrapper and initialization.',
    'jQuery selector/prop/on/each/attr operations are modeled, not a real DOM or jQuery execution.',
    'Original HSCore select wrapper also executes in five cases, with direct-before-delegated dispatch modeled.',
    'DataTable selection events are explicit fixture calls, not the real plugin; integrated page behavior remains untested.',
    'No HTML rendering, CSS, accessibility, pagination, filtering, server, DB, CSRF or authorization test.',
    'Failing acceptance expectations concern this unit fixture; no live defect or transaction is proven.'],
};
const serialized = JSON.stringify(output, null, 2) + '\n';
if (process.argv[3]) fs.writeFileSync(process.argv[3], serialized);
else process.stdout.write(serialized);
console.error(JSON.stringify({source_sha: sourceSha, pass: output.counts.pass, fail: output.counts.fail,
  kind: 'UNIT_JS_WITH_JQUERY_CONTRACT_DOUBLE'}));
process.exitCode = output.counts.fail ? 1 : 0;
