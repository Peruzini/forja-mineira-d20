const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const root = path.resolve(__dirname, '..');
const css = fs.readFileSync(path.join(root,'assets/css/guide.css'),'utf8').replace(/\/\*[\s\S]*?\*\//g,'');
const js = fs.readFileSync(path.join(root,'assets/js/guide.js'),'utf8');
let n=0;
// Source structural checks, not a browser simulation. CSS generated from parsed R25 rules.
for (const line of css.split('\n')) {
  const s=line.trim();
  if (!s || s.startsWith('@') || s==='}') continue;
  const i=s.indexOf('{');
  if(i<0) continue;
  assert.match(s.slice(0,i), /^\.fmwlk-guide(?:[\s.*:[#,]|$)/);
  n++;
}
assert.ok(n>400);
assert.equal((js.match(/document\.querySelectorAll\(/g)||[]).length,1);
assert.ok(js.includes("document.querySelectorAll('[data-fmwlk-root]')"));
assert.ok(js.includes("root.dataset.fmwlkReady='true'"));
assert.ok(!js.includes('document.documentElement'));
assert.ok(!js.includes('h6-show-cluster'));
assert.ok(!js.includes('[data-width]'));
assert.ok(js.includes('root.dataset.fmwlkAssets'));
assert.ok(!js.includes('window.H3'));
console.log('PASS: CSS scoped rule starts ('+n+'), JS initialization/root and QA exclusions');
