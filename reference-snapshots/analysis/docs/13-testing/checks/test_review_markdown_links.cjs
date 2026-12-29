'use strict';
const { test } = require('node:test');
const assert = require('node:assert/strict');
const path = require('node:path');
const { pathToFileURL } = require('node:url');
const { parseDocument, resolveTarget, auditDocuments, decodeEntities } = require('./review_markdown_links.cjs');
const ready = import(pathToFileURL(path.join(__dirname, 'vendor/github-slugger/index.js')));
const root = '/__synthetic_link_review__';
const file = path.join(root, 'a.md');
const parsed = async md => parseDocument(md, (await ready).default);
const audit = async entries => auditDocuments(new Map(entries.map(([p, s]) => [path.join(root, p), s])), root, (await ready).default);

test('Arabic headings and duplicate collision suffixes are preserved', async () => {
  const model = await parsed('# أدوار وصلاحيات\n# A\n# A\n# A-1\n# A\n');
  assert.deepEqual(model.headings.map(h => h.slug), ['أدوار-وصلاحيات', 'a', 'a-1', 'a-1-1', 'a-2']);
});
test('inline code and emphasis contribute visible heading text', async () => {
  const model = await parsed('## A `code` **bold** [label](target.md)\n');
  assert.equal(model.headings[0].slug, 'a-code-bold-label');
});
test('setext headings are included', async () => {
  const model = await parsed('Section\n=======\n\nSubsection\n----------\n');
  assert.deepEqual(model.headings.map(h => h.slug), ['section', 'subsection']);
});
test('full reference links resolve their definitions including titles', async () => {
  const model = await parsed('[go][ref]\n\n[ref]: target.md#section "title"\n');
  assert.equal(model.definitionCount, 1);
  assert.equal(model.links[0].href, 'target.md#section');
  assert.equal(model.unresolved.length, 0);
});
test('collapsed and shortcut reference links resolve', async () => {
  const model = await parsed('[ref][] [ref]\n\n[ref]: target.md\n');
  assert.deepEqual(model.links.map(l => l.href), ['target.md', 'target.md']);
});
test('links in fenced code are not counted', async () => {
  assert.equal((await parsed('```md\n[x](missing.md)\n```\n')).links.length, 0);
});
test('inline code containing bracket syntax is not a link candidate', async () => {
  const model = await parsed('`templates[id][mail/sms]` and `[x](missing.md)`\n');
  assert.equal(model.links.length, 0);
  assert.equal(model.unresolved.length, 0);
});
test('ordinary array text is an unresolved-reference candidate, not a proven bad link', async () => {
  const model = await parsed('templates[id][mail/sms]\n');
  assert.equal(model.links.length, 0);
  assert.equal(model.unresolved[0].result, 'UNRESOLVED_REFERENCE_CANDIDATE');
});
test('image targets are included', async () => {
  const model = await parsed('![alt](image.png)\n');
  assert.equal(model.links[0].type, 'image');
});
test('parentheses in filenames are not truncated', async () => {
  assert.equal((await parsed('[x](a(b).md#section)\n')).links[0].href, 'a(b).md#section');
});
test('percent encoded paths and Arabic fragments are decoded', () => {
  assert.deepEqual(resolveTarget(file, 'space%20name.md#%D9%82%D8%B3%D9%85', root), {
    kind: 'LOCAL', target: path.join(root, 'space name.md'), fragment: 'قسم'
  });
});
test('external links are classified without fetching them', () => {
  assert.equal(resolveTarget(file, 'https://example.invalid/a#b', root).kind, 'EXTERNAL_NOT_REQUESTED');
  assert.equal(resolveTarget(file, '//example.invalid/a', root).kind, 'EXTERNAL_NOT_REQUESTED');
});
test('paths outside the repository are never read', () => {
  assert.equal(resolveTarget(file, '../outside.md', root).kind, 'OUTSIDE_REPOSITORY_NOT_READ');
});
test('invalid percent escapes have a distinct error', () => {
  assert.equal(resolveTarget(file, 'b.md#%XY', root).kind, 'INVALID_PERCENT_ENCODING');
});
test('a valid destination heading and a missing fragment are distinguished', async () => {
  const result = await audit([['a.md', '[ok](b.md#section) [bad](b.md#other)\n'], ['b.md', '# Section\n']]);
  assert.deepEqual(result.rows.map(r => r.result), ['PASS_HEADING_FRAGMENT_MODEL', 'MISSING_FRAGMENT_CANDIDATE']);
});
test('same-document fragments are checked', async () => {
  const result = await audit([['a.md', '# Local\n\n[x](#local)\n']]);
  assert.equal(result.rows[0].result, 'PASS_HEADING_FRAGMENT_MODEL');
});
test('explicit HTML anchors are modeled without rendering', async () => {
  const result = await audit([['a.md', '<a id="custom"></a>\n\n[x](#custom)\n']]);
  assert.equal(result.rows[0].result, 'PASS_EXPLICIT_ANCHOR_MODEL');
});
test('missing files are reported before fragment checks', async () => {
  const result = await audit([['a.md', '[x](absent.md#section)\n']]);
  assert.equal(result.rows[0].result, 'MISSING_LOCAL_TARGET');
});
test('entities contribute decoded heading text', () => {
  assert.equal(decodeEntities('A &amp; &#65; &#x42;'), 'A & A B');
});
test('source line numbers refer to the exact token occurrence', async () => {
  const model = await parsed('# Heading\n\ntext\n\n[x](b.md)\n');
  assert.equal(model.links[0].line, 5);
  assert.equal(model.links[0].location, 'EXACT_RAW_TOKEN');
});
test('unterminated inline links are candidates rather than silently ignored', async () => {
  const model = await parsed('[tool](checks/file.py; missing close\n');
  assert.equal(model.links.length, 0);
  assert.equal(model.malformed[0].result, 'MALFORMED_INLINE_LINK_CANDIDATE');
});
test('HTML comments do not introduce anchors', async () => {
  const model = await parsed('<!-- <a id="fake"></a> -->\n');
  assert.deepEqual(model.explicitAnchors, []);
});
test('escaped brackets do not create reference candidates', async () => {
  const model = await parsed('\\[example][undefined]\n');
  assert.equal(model.unresolved.length, 0);
});
