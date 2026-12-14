const assert=require('node:assert/strict'),fs=require('node:fs'),vm=require('node:vm'),path=require('node:path');
const src=fs.readFileSync(path.join(__dirname,'../public/js/eduvelis-candidate.js'),'utf8');
// Export only the production request helper in an isolated VM; no browser or server needed.
const idx=src.lastIndexOf('    initAttempt();');assert.ok(idx>=0);
const code=src.slice(0,idx)+src.slice(idx).replace('    initAttempt();','    globalThis.testRequest=request;');
let response;const ctx={URL,AbortController,setTimeout,clearTimeout,location:{href:'http://localhost/test',origin:'http://localhost'},document:{querySelector:()=>({content:'mock-csrf'}),addEventListener(){},getElementById:()=>null},window:{addEventListener(){}},fetch:async()=>response};
vm.createContext(ctx);vm.runInContext(code,ctx);
const make=(status,header,body)=>({status,ok:status===200,headers:{get:()=>header},json:async()=>{if(body===undefined)throw Error('not json');return body;}});
(async()=>{let n=0;const check=async(status,header,body,test)=>{response=make(status,header,body);await assert.rejects(ctx.testRequest('/submit','{}'),test);n++;};
 await check(429,'18',{message:'Too Many Attempts.'},e=>e.status===429&&e.retryAfter===18&&e.message.includes('18 seconds'));
 await check(429,'18',undefined,e=>e.status===429&&e.retryAfter===18);
 await check(429,null,{},e=>e.retryAfter===60);
 await check(429,'garbage',{},e=>e.retryAfter===60);
 await check(429,'0',{},e=>e.retryAfter===1);
 await check(419,null,{},e=>e.status===419&&e.message.includes('session'));
 response=make(200,null,{status:'submitted',url:'/result'});assert.equal((await ctx.testRequest('/submit','{}')).status,'submitted');n++;
 console.log(`${n} mocked HTTP response checks passed.`);
})().catch(e=>{console.error(e);process.exit(1)});
