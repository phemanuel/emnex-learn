const fs=require('node:fs'), vm=require('node:vm'), assert=require('node:assert/strict'),path=require('node:path');
let listener; const name={value:'',addEventListener:(event,fn)=>{assert.equal(event,'input');listener=fn;}};
const output={value:'',form:{querySelector:()=>name}};
vm.runInNewContext(fs.readFileSync(path.join(__dirname,'../public/js/eduvelis-role-code.js'),'utf8'),{document:{readyState:'complete',querySelectorAll:()=>[output]}});
let n=0; for(const [input,expected] of [['',''],['INVIG','invig'],['Exam Supervisor','exam_supervisor'],['123 Exam','role_123_exam'],['中文','role'],['a'.repeat(100),'a'.repeat(80)],[' A--B ','a_b']]){name.value=input;listener();assert.equal(output.value,expected);n++;}console.log(`${n} preview checks passed (mocked DOM).`);
