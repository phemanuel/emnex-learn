// Standalone mocked DOM/network regression checks, not a Laravel browser test.
const assert=require('node:assert/strict'), vm=require('node:vm'), fs=require('node:fs'),path=require('node:path');
const root=path.join(__dirname,'..');
const read=p=>fs.readFileSync(path.join(root,p),'utf8');
const el=()=>({handlers:{},dataset:{},disabled:false,value:'',addEventListener(n,f){this.handlers[n]=f},removeEventListener(n){delete this.handlers[n]},querySelectorAll(){return[]}});
(async()=>{
 const form=el(),revision=el(),timer=el(),status=el(),submit=el(),button=el(),radio=el();revision.value='0';radio.matches=()=>true;
 form.action={toString:()=> '[object RadioNodeList]'};form.getAttribute=n=>n==='data-save-url'?'/attempts/1/save':null;form.querySelector=()=>revision;form.querySelectorAll=()=>[button];submit.querySelectorAll=()=>[];timer.dataset={expiry:'1300',server:'1000',heartbeat:'/heartbeat'};
 const ids={'cp-answer':form,'cp-timer':timer,'cp-save-status':status,'cp-submit':submit};const calls=[];let resolveFirst,scheduled;const location={href:'http://localhost/attempts/1',reload(){}};
 const ctx={document:{getElementById:k=>ids[k],querySelector:s=>s.startsWith('meta')?{content:'csrf'}:null,querySelectorAll:()=>[]},window:el(),performance:{now:()=>0},location,URL,setInterval(){},clearTimeout(){},setTimeout(fn){scheduled=fn},FormData:class{constructor(){this.data={revision:revision.value,'response[]':'11'}}set(k,v){this.data[k]=v}},fetch:(url,opts)=>{calls.push([url,{...opts.body.data}]);const answer={ok:true,json:async()=>({status:'in_progress',revision:Number(opts.body.data.revision)+1,position:2})};return calls.length===1?new Promise(r=>resolveFirst=()=>r(answer)):Promise.resolve(answer)},HTMLFormElement:function(){},confirm:()=>true};
 // capture-listener mocks must not overwrite the ordinary handlers.
 form.addEventListener=function(n,f,capture){if(!capture)this.handlers[n]=f};form.removeEventListener=()=>{};
 vm.runInNewContext(read('public/js/eduvelis-candidate.js'),ctx);
 form.handlers.change({target:radio});scheduled();assert.equal(calls[0][0],'/attempts/1/save');assert.equal(calls[0][1].action,'save');
 form.handlers.submit({preventDefault(){},submitter:{dataset:{action:'next'}}});assert.equal(calls.length,1);resolveFirst();await new Promise(r=>setImmediate(r));assert.equal(calls.length,2);assert.equal(calls[1][1].revision,1);assert.equal(calls[1][1].action,'next');assert.match(location.href,/position=2/);console.log('PASS: explicit save endpoint; Next waits for autosave and uses latest revision');
 const loginForm=el(),loginButton=el(),text={textContent:'Sign in'},spinner={hidden:true},win=el();loginForm.querySelector=()=>loginButton;loginButton.querySelector=s=>s.includes('text')?text:spinner;loginButton.setAttribute=(k,v)=>loginButton[k]=v;loginButton.removeAttribute=k=>delete loginButton[k];
 vm.runInNewContext(read('public/js/emnex-login.js'),{document:{querySelector:s=>s.startsWith('form')?loginForm:null,getElementById:()=>null},window:win});
 loginForm.handlers.submit({preventDefault(){throw Error('unexpected')}});assert.equal(loginButton.disabled,true);assert.equal(text.textContent,'Signing in…');assert.equal(spinner.hidden,false);let prevented=false;loginForm.handlers.submit({preventDefault(){prevented=true}});assert(prevented);win.handlers.pageshow();assert.equal(loginButton.disabled,false);assert.equal(text.textContent,'Sign in');assert.equal(spinner.hidden,true);console.log('PASS: login loading state, duplicate prevention, reset');
 for(const f of ['attempt','details'])assert(!/Maximum marks|Pass mark:|number_format\(\(float\)\$question\['marks'\]/.test(read(`resources/views/candidate/${f}.blade.php`)));console.log('PASS: marks omitted from candidate attempt and details templates');
})().catch(e=>{console.error(e);process.exitCode=1});
