const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');
const source = fs.readFileSync(require('node:path').join(__dirname,'../public/js/eduvelis-review.js'),'utf8');
for (const readyState of ['loading','complete']) {
    const fields = Array.from({length:6},()=>({dataset:{}}));
    const calls=[]; let init;
    const document={readyState,addEventListener:(name,fn)=>{assert.equal(name,'DOMContentLoaded');init=fn;},querySelectorAll:sel=>{assert.equal(sel,'#cp-math .ev-review-text, #ev-review-math .ev-review-text');return fields;},querySelector:()=>null};
    const window={renderMathInElement:(field,opts)=>{calls.push(field);assert.equal(opts.trust,false);assert.equal(opts.delimiters[0].left,'\\(');assert.equal(opts.delimiters[1].left,'\\[');}};
    vm.runInNewContext(source,{document,window,console});
    if(init)init();
    assert.equal(calls.length,6);assert.ok(fields.every(f=>f.dataset.evMathRendered==='1'));
    if(init){init();assert.equal(calls.length,6);}
}
console.log('PASS: both review containers, math delimiters, safe rendering options, DOM readiness and duplicate-render protection (mocked DOM).');
