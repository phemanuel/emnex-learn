// Structural compatibility checks; optional Chromium and Laravel tests exercise behaviour.
const assert=require('node:assert/strict'), fs=require('node:fs'), path=require('node:path'), cp=require('node:child_process');
const root=path.join(__dirname,'..'), read=p=>fs.readFileSync(path.join(root,p),'utf8');
const js=read('public/js/eduvelis-candidate.js'), view=read('resources/views/candidate/attempt-content.blade.php'), controller=read('app/Http/Controllers/Candidate/PortalController.php'), service=read('app/Services/Cbt/CandidateAttemptService.php');
let n=0;function check(ok,label){assert.ok(ok,label);console.log('PASS: '+label);n++;}
cp.execFileSync(process.execPath,['--check',path.join(root,'public/js/eduvelis-candidate.js')]);
check(!/location\.reload\(|location\.href\s*=|HTMLFormElement\.prototype\.submit/.test(js),'No full-page question navigation or native start/submit');
check(js.includes('grid().replaceWith(nextGrid)')&&js.includes('history.replaceState')&&js.includes('math($(\'cp-math\'))'),'Question fragment replacement, same document, math rerender');
check(js.includes('pending?await pending')&&js.includes('data-save-url')&&js.includes('new FormData(form())'),'Navigation waits for pending saves and uses explicit save endpoint');
check(js.includes('retryOp||operation(action)')&&service.includes('last_save_request')&&service.includes('hash_equals'),'Save retry carries same idempotency key and server payload fingerprint');
check(service.includes("whereJsonContains('settings_snapshot->start_request_ids',$requestId)")&&js.includes("fd.set('request_id',entry.id)"),'Start retry is scoped to the original attempt');
check(js.includes('()=>retryLoad(url)')&&js.includes('async function retryLoad'),'Question-load retry does not repeat navigation save');
check(js.includes('requestFullscreen()')&&js.includes('grid().inert=busy||blocked||expired||!document.fullscreenElement'),'Fullscreen and request gates remain active');
check(js.includes('clockExpiry')&&js.includes('lastServer')&&js.includes('setInterval(heartbeat,15000)'),'Persistent timer and heartbeat with stale-clock protection');
check(js.includes('freeze')===false&&js.includes('data.feedback)feedback(data.feedback)')&&js.includes('el.disabled=true'),'Practice feedback locks checked responses');
check(controller.includes("'html'=>view('candidate.attempt-content',$page)->render()")&&controller.includes("'private, no-store'")&&!controller.includes("'grading_snapshot'"),'Private server-rendered fragment; no grading snapshot JSON');
check(view.includes('data-attempt-url')&&view.includes('cp-retry')&&view.includes('cp-recover')&&view.includes('cp-question-heading'),'All required attempt elements present');
check(!/Maximum marks|Pass mark:|number_format\(\(float\)\$question\['marks'\]/.test(view+read('resources/views/candidate/details.blade.php')),'Candidate marks remain hidden');
check(!/name="fullscreen"/.test(read('resources/views/client-admin/cbt/monitoring.blade.php')),'No contradictory optional fullscreen switch');
check(!view.includes('<noscript>')&&read('resources/views/candidate/attempt.blade.php').includes('<noscript>'),'No JavaScript-disabled stylesheet in AJAX fragment');
check(js.includes("querySelectorAll('noscript').forEach(el=>el.remove())"),'Legacy fallback nodes stripped before DOM insertion');
console.log(`${n} AJAX structural checks passed. Run the optional browser and disposable-MySQL integration tests for behaviour.`);
