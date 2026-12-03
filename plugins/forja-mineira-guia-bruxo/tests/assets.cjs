const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');
const base = path.resolve(__dirname, '..');
const css = fs.readFileSync(path.join(base, 'assets/css/guide.css'), 'utf8');
for (const match of css.replace(/\/\*[\s\S]*?\*\//g, '').matchAll(/([^{}]+)\{/g)) {
  for (const selector of match[1].split(',')) assert.match(selector.trim(), /^\.fmwlk-guide(?:\s|$)/);
}
const js = fs.readFileSync(path.join(base, 'assets/js/guide.js'), 'utf8');
const root = {dataset:{}}, outside = {dataset:{}};
let listener;
const doc = {readyState:'loading', querySelectorAll(sel) { assert.equal(sel, '[data-fmwlk-root]'); return [root]; }, addEventListener(event, fn, opts) { assert.equal(event,'DOMContentLoaded'); assert.equal(opts.once,true); listener=fn; }};
vm.runInNewContext(js, {document:doc});
assert.equal(root.dataset.fmwlkReady, undefined);
listener(); listener();
assert.equal(root.dataset.fmwlkReady, 'true');
assert.equal(outside.dataset.fmwlkReady, undefined);
const immediate = {dataset:{}};
vm.runInNewContext(js,{document:{readyState:'complete',querySelectorAll:()=>[immediate]}});
assert.equal(immediate.dataset.fmwlkReady,'true');
console.log('PASS: CSS scoped; JS deferred/immediate, idempotent and root-only');
