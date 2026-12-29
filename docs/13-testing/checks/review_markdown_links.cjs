#!/usr/bin/env node
'use strict';
// Offline Markdown structure only: never render HTML, fetch URLs, or execute app code.
const fs = require('node:fs');
const path = require('node:path');
const crypto = require('node:crypto');
const { pathToFileURL } = require('node:url');
const { execFileSync } = require('node:child_process');
const { lexer, walkTokens } = require('marked');

const ROOT = path.resolve(__dirname, '../../..');
const MARKED_VERSION = require('marked/package.json').version;
if (MARKED_VERSION !== '17.0.5') throw new Error('Review requires pinned marked 17.0.5; record any parser upgrade separately.');
const sha256 = value => crypto.createHash('sha256').update(value).digest('hex');

function decodeEntities(text) {
  const named = { amp: '&', lt: '<', gt: '>', quot: '"', apos: "'", nbsp: '\u00a0' };
  return text.replace(/&(#x[\da-f]+|#\d+|amp|lt|gt|quot|apos|nbsp);/gi, (all, key) => {
    if (!key.startsWith('#')) return named[key.toLowerCase()] ?? all;
    const value = key[1].toLowerCase() === 'x' ? parseInt(key.slice(2), 16) : parseInt(key.slice(1), 10);
    return value > 0 && value <= 0x10ffff ? String.fromCodePoint(value) : '\ufffd';
  });
}

function plainText(tokens) {
  return tokens.map(token => {
    if (token.tokens) return plainText(token.tokens);
    if (token.type === 'html') return decodeEntities(token.text.replace(/<[^>]*>/g, ''));
    if (token.type === 'br') return '';
    return decodeEntities(token.text ?? '');
  }).join('');
}

function parseDocument(text, Slugger) {
  const tokens = lexer(text, { gfm: true });
  const slugger = new Slugger();
  const headings = [], explicitAnchors = [], links = [], unresolved = [], malformed = [];
  let linkCursor = 0, headingCursor = 0;
  walkTokens(tokens, token => {
    if (token.type === 'heading') {
      const at = text.indexOf(token.raw, headingCursor);
      if (at >= 0) headingCursor = at + token.raw.length;
      const label = plainText(token.tokens);
      headings.push({ text: label, slug: slugger.slug(label),
        line: at < 0 ? null : text.slice(0, at).split('\n').length });
    }
    if (token.type === 'html' && !/^\s*<(?:!--|script\b|style\b|pre\b)/i.test(token.text)) {
      for (const found of token.text.matchAll(/<[a-z][\w:-]*\b[^>]*\b(?:id|name)\s*=\s*["']([^"']+)["'][^>]*>/gi)) {
        explicitAnchors.push(decodeEntities(found[1]));
      }
    }
    if (token.type === 'link' || token.type === 'image') {
      const at = text.indexOf(token.raw, linkCursor);
      if (at >= 0) linkCursor = at + token.raw.length;
      links.push({ href: token.href, raw: token.raw, type: token.type,
        line: at < 0 ? null : text.slice(0, at).split('\n').length,
        location: at < 0 ? 'RAW_TOKEN_LOCATION_UNKNOWN' : 'EXACT_RAW_TOKEN' });
    }
    // Unresolved full reference syntax remains text in marked. Candidates need review.
    if (token.type === 'text' && !token.tokens) {
      for (const match of (token.raw ?? '').matchAll(/(?<!!)\[[^\]\n]+\]\[([^\]\n]+)\]/g)) {
        unresolved.push({ raw: match[0], label: match[1], result: 'UNRESOLVED_REFERENCE_CANDIDATE' });
      }
      for (const match of (token.raw ?? '').matchAll(/\[[^\]\n]+\]\(([^)\n]*)$/g)) {
        const at = text.indexOf(match[0]);
        malformed.push({ prefix: match[0].slice(0, 120), line: at < 0 ? null : text.slice(0, at).split('\n').length, result: 'MALFORMED_INLINE_LINK_CANDIDATE' });
      }
    }
  });
  return { headings, explicitAnchors: [...new Set(explicitAnchors)], links, unresolved, malformed,
    definitionCount: Object.keys(tokens.links ?? {}).length };
}

function resolveTarget(document, href, root) {
  if (/^[a-z][a-z\d+.-]*:/i.test(href) || href.startsWith('//')) return { kind: 'EXTERNAL_NOT_REQUESTED' };
  let local = href.split('?')[0];
  const hash = href.indexOf('#');
  const rawPath = (hash < 0 ? href : href.slice(0, hash)).split('?')[0];
  let fragment;
  try { local = decodeURIComponent(rawPath); fragment = hash < 0 ? '' : decodeURIComponent(href.slice(hash + 1)); }
  catch { return { kind: 'INVALID_PERCENT_ENCODING' }; }
  const target = local ? path.resolve(path.dirname(document), local) : document;
  if (target !== root && !target.startsWith(root + path.sep)) return { kind: 'OUTSIDE_REPOSITORY_NOT_READ' };
  return { kind: 'LOCAL', target, fragment };
}

function auditDocuments(documents, root, Slugger) {
  const parsed = new Map([...documents].map(([file, text]) => [file, parseDocument(text, Slugger)]));
  const rows = [], unresolved = [], malformed = [];
  for (const [file, model] of parsed) {
    malformed.push(...model.malformed.map(candidate => ({ document: path.relative(root, file), ...candidate })));
    unresolved.push(...model.unresolved.map(candidate => ({ document: path.relative(root, file), ...candidate })));
    for (const link of model.links) {
      const row = { document: path.relative(root, file), line: link.line, href: link.href, kind: link.type, location: link.location };
      const resolved = resolveTarget(file, link.href, root);
      if (resolved.kind !== 'LOCAL') { rows.push({ ...row, result: resolved.kind }); continue; }
      row.target = path.relative(root, resolved.target);
      row.fragment = resolved.fragment;
      if (!documents.has(resolved.target) && !fs.existsSync(resolved.target)) { rows.push({ ...row, result: 'MISSING_LOCAL_TARGET' }); continue; }
      if (!resolved.fragment) { rows.push({ ...row, result: 'PASS_LOCAL_TARGET' }); continue; }
      if (!parsed.has(resolved.target)) { rows.push({ ...row, result: 'NON_MARKDOWN_FRAGMENT_NOT_CHECKED' }); continue; }
      const destination = parsed.get(resolved.target);
      const heading = destination.headings.find(item => item.slug === resolved.fragment);
      if (heading) { rows.push({ ...row, result: 'PASS_HEADING_FRAGMENT_MODEL', heading_line: heading.line }); continue; }
      if (destination.explicitAnchors.includes(resolved.fragment)) { rows.push({ ...row, result: 'PASS_EXPLICIT_ANCHOR_MODEL' }); continue; }
      rows.push({ ...row, result: 'MISSING_FRAGMENT_CANDIDATE', available_headings: destination.headings });
    }
  }
  return { rows, unresolved, malformed };
}

async function run() {
  const { default: Slugger } = await import(pathToFileURL(path.join(__dirname, 'vendor/github-slugger/index.js')));
  const documents = new Map();
  function scan(dir) {
    for (const entry of fs.readdirSync(dir, { withFileTypes: true }).sort((a, b) => a.name.localeCompare(b.name))) {
      const file = path.join(dir, entry.name);
      if (entry.isDirectory()) scan(file);
      else if (entry.isFile() && entry.name.endsWith('.md')) documents.set(file, fs.readFileSync(file, 'utf8'));
    }
  }
  scan(path.join(ROOT, 'docs'));
  documents.set(path.join(ROOT, 'AGENTS.md'), fs.readFileSync(path.join(ROOT, 'AGENTS.md'), 'utf8'));
  const audit = auditDocuments(documents, ROOT, Slugger);
  const counts = {};
  for (const row of audit.rows) counts[row.result] = (counts[row.result] ?? 0) + 1;
  const state = JSON.parse(fs.readFileSync(path.join(ROOT, 'docs/00-governance/ANALYSIS-STATE.json')));
  const output = {
    batch: 'A00-R03', documentation_head: execFileSync('git', ['rev-parse', 'HEAD'], { cwd: ROOT, encoding: 'utf8' }).trim(),
    target_source_sha: state.target_source_sha, node: process.version, marked_version: MARKED_VERSION,
    slugger_upstream_commit: '3461c4350868329c8530904d170358bca1d31448',
    document_count: documents.size, parsed_link_count: audit.rows.length, counts,
    tool_sha256: sha256(fs.readFileSync(__filename)),
    marked_module_sha256: sha256(fs.readFileSync(require.resolve('marked'))),
    slugger_provenance: JSON.parse(fs.readFileSync(path.join(__dirname, 'vendor/github-slugger/UPSTREAM.json'), 'utf8')),
    unresolved_reference_candidates: audit.unresolved,
    malformed_inline_link_candidates: audit.malformed,
    failures: audit.rows.filter(row => ['MISSING_LOCAL_TARGET', 'MISSING_FRAGMENT_CANDIDATE', 'INVALID_PERCENT_ENCODING'].includes(row.result)),
    checked_fragments: audit.rows.filter(row => row.result.startsWith('PASS_') && row.fragment),
    inputs: [...documents].map(([file, text]) => ({ path: path.relative(ROOT, file), sha256: sha256(text) })),
    limits: ['Offline marked lexer and pinned github-slugger heading model; not GitHub-rendered HTML or browser verification.',
      'HTML entities beyond six common names/numeric forms, sanitization, unusual HTML and unresolved shortcut references need manual review.',
      'Existing non-Markdown fragment semantics and external URLs are not checked; no network requests or app execution.',
      'Missing fragments are candidates until compared with the actual heading and intended section; no automatic fuzzy edits.',
      'Reference definitions resolve through marked; unresolved full-reference candidates are distinct from validated links.']
  };
  process.stdout.write(JSON.stringify(output, null, 2) + '\n');
  process.exitCode = output.failures.length || audit.unresolved.length || audit.malformed.length ? 1 : 0;
}

module.exports = { parseDocument, resolveTarget, auditDocuments, decodeEntities };
if (require.main === module) run().catch(error => { console.error(error); process.exitCode = 2; });
