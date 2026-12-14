(function(){
'use strict';
const root=document.getElementById('ev-duty-live');if(!root)return;
const health=document.getElementById('ev-duty-health'),tracking=document.getElementById('ev-duty-tracking');
const rows=new Map(Array.from(document.querySelectorAll('[data-duty-assignment]')).map(el=>[Number(el.dataset.dutyAssignment),el]));
let fetching=false,acting=false,revoked=false,ready=false;const current=new Map();
const toast=(type,text,key='duty-monitor')=>window.EduvelisToast?.show(type,text,{key});
function label(s){return s?s.replace(/_/g,' ').replace(/^./,v=>v.toUpperCase()):'Not started';}
function time(n){return n===null?'—':Math.floor(n/60)+':'+String(n%60).padStart(2,'0');}
function field(el,key,value){el.querySelector('[data-duty-field="'+key+'"]').textContent=value;}
function controls(el,r,permissions){const panel=el.querySelector('[data-duty-controls]'),form=panel.querySelector('form'),select=form.elements.operation;
 for(const o of select.options)if(o.value)o.disabled=!permissions[o.value];
 const allowed=Object.values(permissions).some(Boolean),show=r.actionable&&allowed&&ready&&!revoked;
 if(select.value&&!permissions[select.value]){select.value='';select.dispatchEvent(new Event('change'));}
 panel.hidden=!show;form.querySelector('button').disabled=!show||acting;
 field(el,'availability',show?'':r.actionable?'Read-only':'No active attempt');
}
function clearRows(){current.clear();for(const el of rows.values()){el.hidden=true;el.querySelector('[data-duty-controls]').hidden=true;}for(const el of root.querySelectorAll('[data-stat]'))el.textContent='—';}
function lock(message,permanent){ready=false;revoked=permanent;health.dataset.stale='true';health.textContent=message;for(const el of rows.values()){el.querySelector('[data-duty-controls]').hidden=true;el.querySelector('button').disabled=true;}if(permanent)clearRows();toast('error',message);}
async function refresh(){if(fetching||acting||revoked)return;fetching=true;try{
 const res=await fetch(root.dataset.url,{headers:{Accept:'application/json'},credentials:'same-origin',cache:'no-store'});
 if([401,403,404,419].includes(res.status)){lock('Duty access is no longer available. Sign in again or contact your administrator.',true);return;}
 if(!res.ok)throw Error('Live refresh failed ('+res.status+').');const data=await res.json();
 ready=true;health.dataset.stale='false';health.textContent='Last updated: '+new Date(data.server_now*1000).toLocaleTimeString()+' · Automatic refresh every 15 seconds'+(data.open?'':' · Examination window not active');window.EduvelisToast?.clear('duty-monitor');
 tracking.textContent=(data.tracking?'Activity tracking enabled. ':'Activity tracking disabled; historical counts may still appear. ')+'Connection and fullscreen indicators are not proof of malpractice.';
 for(const [key,val] of Object.entries(data.stats)){const el=root.querySelector('[data-stat="'+key+'"]');if(el)el.textContent=String(val);}
 const seen=new Set();for(const r of data.rows){const el=rows.get(r.assignment);if(!el)continue;seen.add(r.assignment);el.hidden=false;current.set(r.assignment,r);field(el,'status',label(r.status));el.querySelector('[data-duty-field="status"]').dataset.state=r.status||'';field(el,'contact',r.contact? r.contact+'\n'+time(r.remaining):'—');field(el,'progress',r.attempt?r.answered+'/'+r.total:'—');field(el,'events',r.attempt?'Fullscreen: '+r.fullscreen+' · Tab: '+r.tab_hidden+' · Blur: '+r.blur+'\nIncidents: '+r.incidents+' · Warnings: '+r.warnings:'—');controls(el,r,data.permissions);}
 for(const [id,el] of rows)if(!seen.has(id)){el.hidden=true;current.delete(id);}
 if(data.rows.some(r=>!rows.has(r.assignment)))health.textContent+=' · Roster changed; use Refresh roster to reload names.';
 }catch(e){lock('Live refresh failed. Displayed data may be stale. Use Refresh roster to retry.',false);}finally{fetching=false;}}
for(const [id,el] of rows){const form=el.querySelector('form');if(!form)continue;form.elements.operation.addEventListener('change',()=>{const extra=form.elements.operation.value==='extra';form.querySelector('[data-duty-minutes]').hidden=!extra;form.elements.minutes.disabled=!extra;form.elements.minutes.required=extra;});
 form.addEventListener('submit',async e=>{e.preventDefault();const row=current.get(id);if(acting||!ready||revoked||!row?.actionable||!form.reportValidity())return;if(fetching){toast('info','Roster is refreshing. Try the action again when it finishes.','duty-action');return;}const op=form.elements.operation.value,reason=form.elements.reason.value.trim();if(!reason)return;acting=true;form.querySelector('button').disabled=true;
 try{if(!window.EduvelisDialog){toast('error','Confirmation unavailable. Reload the page.','duty-action');return;}const approved=await window.EduvelisDialog.confirm(op==='submit'?'Force submission using the candidate’s server-saved answers? This cannot be undone.':'Apply this intervention to the selected candidate?',{title:label(op==='extra'?'Grant extra time':op==='flag'?'Record incident':op==='warn'?'Send warning':'Force submit'),confirmLabel:'Apply intervention',danger:op==='submit'});if(!approved)return;
 const payload={operation:op,reason,confirmed:true};if(op==='extra')payload.minutes=Number(form.elements.minutes.value);
 const res=await fetch(root.dataset.action.replace(/999999999$/,String(row.attempt)),{method:'POST',credentials:'same-origin',headers:{Accept:'application/json','Content-Type':'application/json','X-CSRF-TOKEN':root.dataset.token},body:JSON.stringify(payload)});
 if([401,403,404,419].includes(res.status)){lock('Intervention access denied or duty changed. Refresh the roster.',true);return;}const data=await res.json().catch(()=>({}));if(!res.ok){toast('error',res.status===429?'Too many intervention requests. Retry after the server allowance resets.':Object.values(data.errors||{}).flat().join(' ')||'Intervention failed. Refresh and check the attempt before retrying.','duty-action');return;}
 window.EduvelisToast?.clear('duty-action');window.EduvelisToast?.success(data.message||'Intervention recorded.');form.reset();form.elements.operation.dispatchEvent(new Event('change'));el.querySelector('[data-duty-controls]').open=false;
 }catch(_){toast('error','Intervention response not confirmed. Refresh and check the attempt before retrying.','duty-action');}finally{acting=false;form.querySelector('button').disabled=true;void refresh();}
 });}
void refresh();setInterval(()=>{if(!document.hidden)void refresh();},15000);document.addEventListener('visibilitychange',()=>{if(!document.hidden)void refresh();});
})();
