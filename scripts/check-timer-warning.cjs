const assert=require('node:assert/strict'),fs=require('node:fs'),path=require('node:path'),vm=require('node:vm');
const root=path.join(__dirname,'..'); const read=p=>fs.readFileSync(path.join(root,p),'utf8');
const js=read('public/js/eduvelis-candidate.js'),css=read('public/css/eduvelis-candidate.css'),blade=read('resources/views/candidate/attempt-content.blade.php'),layout=read('resources/views/layouts/eduvelis-candidate.blade.php');
const policy=js.match(/function timerWarningLevel\(seconds, expiry, started\)\{[\s\S]*?\n    \}/)[0];
const level=vm.runInNewContext('('+policy+')'); let count=0;
function eq(a,b){assert.equal(a,b);count++;}
const start=100000; const test=(d,s,l)=>eq(level(s,start+d,start),l);
for(const [d,w,c] of [[60,15,5],[300,30,10],[600,60,20],[1800,180,60],[3600,300,60],[7200,300,60]]){test(d,w+1,'normal');test(d,w,'warning');test(d,c+1,'warning');test(d,c,'critical');test(d,0,'expired');}
eq(level(null,null,start),'normal');eq(level(20,start+300,NaN),'normal');test(300,40,'normal');test(600,40,'warning');test(120,1,'critical');
// Execute the exact rendering function against mock DOM; verify no repeated announcements.
const render=js.match(/function renderTimerWarning\(seconds\)\{[\s\S]*?\n        \}/)[0];
let updates=0;const label={set textContent(v){this.value=v;updates++;}};const timer={dataset:{started:String(start)}};
const ctx={timer,timerWarningLevel:level,clockExpiry:start+300,$:()=>label};const renderFn=vm.runInNewContext('('+render+')',ctx);
renderFn(31);eq(timer.dataset.timeLevel,'normal');renderFn(30);eq(label.value,'Time running low');renderFn(29);eq(updates,2);renderFn(10);eq(label.value,'Time almost up');ctx.clockExpiry=start+600;renderFn(200);eq(label.value,'');renderFn(0);eq(label.value,'Time expired');renderFn(null);eq(label.value,'');
for(const [text,needle] of [[css,'prefers-reduced-motion'],[css,'animation:cp-time-pulse 2s'],[blade,'data-started='],[blade,'id="cp-time-warning"'],[blade,'aria-live="polite"'],[js,'renderTimerWarning(seconds);if(!seconds&&!expired)'],[js,'renderTimerWarning(null)'],[js,"grid().replaceWith(nextGrid);$('cp-question-heading').replaceWith(nextHeading)"],[layout,'eduvelis-candidate.js\') }}?v=4918'],[layout,'eduvelis-candidate.css\') }}?v=4918']])eq(text.includes(needle),true);
console.log(`${count} timer warning policy, mocked-render and structural checks passed.`);
