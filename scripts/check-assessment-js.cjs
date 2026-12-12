require('./check-ajax-assessment.cjs');
const assert=require('node:assert/strict'),vm=require('node:vm'),fs=require('node:fs'),path=require('node:path');
const read=p=>fs.readFileSync(path.join(__dirname,'..',p),'utf8');
const el=()=>({handlers:{},dataset:{},disabled:false,value:'',addEventListener(n,f){this.handlers[n]=f}});
 const loginForm=el(),loginButton=el(),text={textContent:'Sign in'},spinner={hidden:true},win=el();loginForm.querySelector=()=>loginButton;loginButton.querySelector=s=>s.includes('text')?text:spinner;loginButton.setAttribute=(k,v)=>loginButton[k]=v;loginButton.removeAttribute=k=>delete loginButton[k];
 vm.runInNewContext(read('public/js/emnex-login.js'),{document:{querySelector:s=>s.startsWith('form')?loginForm:null,getElementById:()=>null},window:win});
 loginForm.handlers.submit({preventDefault(){throw Error('unexpected')}});assert.equal(loginButton.disabled,true);assert.equal(text.textContent,'Signing in…');assert.equal(spinner.hidden,false);let prevented=false;loginForm.handlers.submit({preventDefault(){prevented=true}});assert(prevented);win.handlers.pageshow();assert.equal(loginButton.disabled,false);assert.equal(text.textContent,'Sign in');assert.equal(spinner.hidden,true);console.log('PASS: login loading state, duplicate prevention, reset');
