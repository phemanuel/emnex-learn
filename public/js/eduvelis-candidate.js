(() => {
    'use strict';
    const $ = id => document.getElementById(id);
    const requestId=()=>typeof crypto.randomUUID==='function'?crypto.randomUUID():Array.from(crypto.getRandomValues(new Uint8Array(16)),v=>v.toString(16).padStart(2,'0')).join('');
    const csrf = () => document.querySelector('meta[name="csrf-token"]').content;
    const math = root => { if(root && typeof window.renderMathInElement==='function') window.renderMathInElement(root,{delimiters:[{left:'\\(',right:'\\)',display:false},{left:'\\[',right:'\\]',display:true}],throwOnError:false,trust:false,maxExpand:200,maxSize:20}); };
    const sameOrigin = url => {const u=new URL(url,location.href); if(u.origin!==location.origin)throw Error('Unexpected assessment address.');return u;};
    async function request(url, body, timeout=20000) {
        const ac=new AbortController(), deadline=setTimeout(()=>ac.abort(),timeout);
        try {
            const r=await fetch(sameOrigin(url),{method:body===undefined?'GET':'POST',body,headers:{Accept:'application/json','X-CSRF-TOKEN':csrf(),...(typeof body==='string'?{'Content-Type':'application/json'}:{})},credentials:'same-origin',cache:'no-store',redirect:'error',signal:ac.signal});
            if(r.status===429){const raw=r.headers.get('Retry-After');const seconds=raw!==null&&/^\d+$/.test(raw)?Number(raw):raw?Math.ceil((Date.parse(raw)-Date.now())/1000):60;const retryAfter=Number.isFinite(seconds)?Math.max(1,seconds):60;throw Object.assign(Error('The server is limiting requests. Try again in '+retryAfter+' seconds.'),{status:429,retryAfter});}
            let data;try{data=await r.json();}catch(_){throw Object.assign(Error('The server returned an unexpected response. Check your session and connection.'),{status:r.status});}
            if(!r.ok)throw Object.assign(Error(r.status===419?'Your session has expired. Sign in again and reopen this assessment.':Object.values(data.errors||{}).flat()[0]||data.message||`Request failed (${r.status}).`),{status:r.status});
            return data;
        }catch(e){if(e.name==='AbortError')throw Error('The server took too long to respond. Check your connection and retry.');throw e;}finally{clearTimeout(deadline);}
    }
    let session=null, entry=null, entering=false, terminal=false;
    function gate(){return $('cp-fullscreen-dialog');}
    function showGate(){const d=gate();if(!d||d.open||terminal)return;
        $('cp-fs-title').textContent=session?'Fullscreen required':'Enter fullscreen';
        $('cp-fs-description').textContent=session?'Restore fullscreen to continue. Your deadline continues and saved answers are retained.':entry?.url?'Your assessment will open in fullscreen. Your existing deadline continues.':'This assessment is taken in fullscreen. Your timer starts when the server creates your attempt.';
        $('cp-fs-cancel').hidden=!!session; $('cp-fs-error').hidden=true; $('cp-fs-enter').textContent='Enter fullscreen'; d.showModal();
    }
    function syncGate(){if(!session||terminal)return;if(document.fullscreenElement){if(gate()?.open)gate().close();}else showGate();session.applyLock();}
    function gateError(message){const el=$('cp-fs-error');if(el){el.textContent=message;el.hidden=false;window.EduvelisToast?.error(message,{key:'assessment-entry'});}}
    function closeSession(url){if(terminal)return;terminal=true;session?.stop();if(gate()?.open)gate().close();location.assign(sameOrigin(url).href);}
    function fragment(data){const t=document.createElement('template');t.innerHTML=data.html;/* Template parsing activates noscript children when adopted. Never import fallback content. */t.content.querySelectorAll('noscript').forEach(el=>el.remove());return t.content;}
    function displayEntry(data){if(data.status==='submitted'){closeSession(data.url);return;}
        if(data.status!=='in_progress'){if(typeof data.html!=='string')throw Error('Assessment is unavailable.');document.querySelector('.cp-main').replaceChildren(fragment(data));entry=null;history.replaceState(null,'',sameOrigin(data.url).href);if(document.fullscreenElement)document.exitFullscreen?.().catch(()=>{});return;}
        const f=fragment(data);if(!f.querySelector('#cp-answer')||!f.querySelector('#cp-timer'))throw Error('The assessment response is incomplete. Retry loading.');
        document.querySelector('.cp-main').replaceChildren(f);history.replaceState(null,'',sameOrigin(data.url).href);entry=null;initAttempt();
    }
    document.addEventListener('cancel',e=>{if(e.target===gate()&&(session||entering))e.preventDefault();},true);
    document.addEventListener('submit',e=>{if(e.target.id!=='cp-start-assessment')return;e.preventDefault();if(entering)return;entry={form:e.target,url:null,id:requestId()};showGate();});
    document.addEventListener('click',async e=>{
        const resume=e.target.closest?.('[data-cp-resume]');if(resume){e.preventDefault();if(entering)return;entry={url:resume.href};showGate();return;}
        if(e.target.id==='cp-fs-cancel'){if(!entering&&!session){gate().close();entry=null;if(document.fullscreenElement)document.exitFullscreen?.().catch(()=>{});}return;}
        if(e.target.id!=='cp-fs-enter'||entering)return;
        entering=true;window.EduvelisToast?.clear('assessment-entry');const button=e.target;button.disabled=true;$('cp-fs-cancel').disabled=true;$('cp-fs-error').hidden=true;
        try{
            if(!document.fullscreenElement){if(typeof document.documentElement.requestFullscreen!=='function')throw Error('Fullscreen is unavailable. Use a supported desktop browser or contact your institution.');await document.documentElement.requestFullscreen();}
            if(!document.fullscreenElement)throw Error('Fullscreen was not entered. Allow fullscreen and try again.');
            if(session){syncGate();return;}
            if(!entry)throw Error('Open your assessment and try again.');
            button.textContent='Starting assessment…';
            if(!entry.url){if(!entry.form.reportValidity())throw Error('Read and acknowledge the assessment instructions first.');
                const fd=new FormData(entry.form);fd.set('request_id',entry.id);const data=await request(entry.form.getAttribute('action'),fd);entry.url=data.url;
                if(!entry.url)throw Error('The assessment did not return an address. Check your assessment history before starting again.');}
            displayEntry(await request(entry.url));
        }catch(e){gateError(e.message||'Fullscreen or assessment loading failed. Try again.');button.textContent=entry?.url?'Retry loading assessment':'Enter fullscreen / retry';}
        finally{entering=false;button.disabled=false;if($('cp-fs-cancel'))$('cp-fs-cancel').disabled=false;}
    });
    document.addEventListener('fullscreenchange',()=>syncGate());
    window.addEventListener('pageshow',()=>syncGate());
    // eduvelis-timer-warning: presentation only; use the authoritative attempt window.
    function timerWarningLevel(seconds, expiry, started){
        if(seconds===null)return 'normal';
        if(seconds<=0)return 'expired';
        const duration=Number(expiry)-Number(started);
        if(!Number.isFinite(duration)||duration<=0||!Number.isFinite(started)||started<=0)return 'normal';
        const warning=Math.min(duration,300,Math.max(15,Math.ceil(duration*.10)));
        const critical=Math.min(60,Math.max(1,Math.ceil(warning/3)));
        return seconds<=critical?'critical':seconds<=warning?'warning':'normal';
    }
    function initAttempt(){
        if(session||!$('cp-answer')||!$('cp-timer'))return;
        const timer=$('cp-timer'), attemptUrl=timer.dataset.attemptUrl, events=new Map();
        let policy={tracking:$('cp-monitor-notice')?.dataset.tracking==='1'}, serial=0, pending=null, retryOp=null, dirty=false, version=0, busy=false, expired=false, blocked=false, stopped=false, retryTask=null, debounce=null, heartbeatBusy=false;
        let remain=null, base=performance.now(), clockExpiry=null, lastServer=-1, submitRetryAt=0, submitRetryTimer=null;
        const form=()=>$('cp-answer'), grid=()=>$('cp-monitor-content');
        const note=(message,error=false,state=error?'error':'idle',notify=true)=>{const el=$('cp-save-status');if(el){if(el.textContent!==message)el.textContent=message;el.dataset.error=String(error);el.dataset.state=state;if(error&&notify)window.EduvelisToast?.error(message,{key:'assessment-save'});else window.EduvelisToast?.clear('assessment-save');}};
        const questionStatus=()=>{if(expired)return;note(document.querySelector('.cp-num.current.answered')?'Answer saved':'No answer yet — autosave is on',false,document.querySelector('.cp-num.current.answered')?'saved':'idle');};
        function notice(message='',retry=null,recover=false,error=true){clearTimeout(submitRetryTimer);submitRetryTimer=null;if($('cp-retry'))$('cp-retry').disabled=false;retryTask=retry;const box=$('cp-request-notice');if(!box)return;box.hidden=!message;box.dataset.error=String(error);$('cp-request-message').textContent=message;$('cp-retry').hidden=!retry;$('cp-recover').hidden=!recover;if(message)window.EduvelisToast?.show(error?'error':'info',message,{key:'assessment-request'});else window.EduvelisToast?.clear('assessment-request');}
        function applyLock(){if(grid()){grid().inert=busy||blocked||expired||!document.fullscreenElement;grid().setAttribute('aria-busy',String(busy));}}
        function setClock(expiry,server){server=Number(server);expiry=expiry===null||expiry===''?null:Number(expiry);if(server<lastServer||(server===lastServer&&clockExpiry!==null&&expiry!==null&&expiry<clockExpiry))return;const now=performance.now();let next=expiry===null?null:Math.max(0,(expiry-server)*1000);if(next!==null&&remain!==null&&expiry===clockExpiry)next=Math.min(next,Math.max(0,remain-(now-base)));remain=next;clockExpiry=expiry;lastServer=server;base=now;expired=remain!==null&&remain<=0;applyLock();tick();}
        function renderTimerWarning(seconds){
            const level=timerWarningLevel(seconds,clockExpiry,Number(timer.dataset.started));
            if(timer.dataset.timeLevel===level)return;
            timer.dataset.timeLevel=level;
            const label=$('cp-time-warning');
            if(label)label.textContent=level==='critical'?'Time almost up':level==='warning'?'Time running low':level==='expired'?'Time expired':'';
        }
        function tick(){if(stopped)return;if(remain===null){timer.textContent='Untimed';renderTimerWarning(null);return;}const seconds=Math.max(0,Math.ceil((remain-(performance.now()-base))/1000));timer.textContent=`${String(Math.floor(seconds/60)).padStart(2,'0')}:${String(seconds%60).padStart(2,'0')}`;renderTimerWarning(seconds);if(!seconds&&!expired){expired=true;clearTimeout(debounce);applyLock();note('Time expired. Finalizing server-saved answers…',false,'waiting');void heartbeat();}}
        function finish(){closeSession(attemptUrl);}
        function applyState(s){if(!s||stopped)return false;if(s.status!=='in_progress'||!s.available){finish();return false;}policy=s.monitoring||{};const w=$('cp-monitor-warning');if(w){w.textContent=(s.warnings||[]).map(v=>v.text).join(' • ');$('cp-monitor-notice').hidden=!w.textContent;if(w.textContent)window.EduvelisToast?.warning(w.textContent,{key:'assessment-monitor-warning'});else window.EduvelisToast?.clear('assessment-monitor-warning');}const wasExpired=expired;setClock(s.expires_at,s.server_now);if(wasExpired&&!expired)note('Deadline extended. You may continue.');return true;}
        async function heartbeat(){if(heartbeatBusy||stopped)return;heartbeatBusy=true;const batch=[...events];try{const s=await request(timer.dataset.heartbeat,JSON.stringify({events:batch.map(([name])=>name)}));for(const [name,seq] of batch)if(events.get(name)===seq)events.delete(name);if(applyState(s)&&$('cp-save-status')?.dataset.state==='connection'&&!dirty&&!pending&&!blocked&&!expired)questionStatus();}catch(e){if(!stopped&&!dirty&&!pending&&!blocked&&!expired)note(e.status===429?'Server request limit reached. Monitoring will retry automatically; timer continues.':'Connection unavailable — check your internet. Timer continues.',true,'connection');}finally{heartbeatBusy=false;}}
        function record(name){if(policy.tracking&&!stopped)events.set(name,++serial);}
        const onVisibility=()=>{if(document.hidden)record('tab_hidden');};const onFullscreen=()=>{if(!document.fullscreenElement)record('fullscreen_exit');applyLock();};const onBlur=()=>record('window_blur');
        function updateNavigator(fd){const current=document.querySelector('.cp-num.current');if(!current)return;const text=fd.get('response'), values=fd.getAll('response[]');if(form().dataset.checked!=='1'||values.length||(typeof text==='string'&&text.trim()!==''))current.classList.toggle('answered',values.length>0||(typeof text==='string'&&text.trim()!==''));current.classList.toggle('flagged',fd.has('flag'));$('cp-answered-count').textContent=`${document.querySelectorAll('.cp-num.answered').length} of ${document.querySelectorAll('.cp-num').length} answered`;}
        function feedback(data){const f=form();f.dataset.checked='1';f.querySelectorAll('[name="response[]"], [name="response"], #cp-clear, #cp-check').forEach(el=>el.disabled=true);const box=$('cp-feedback');if(!box)return;box.hidden=false;box.replaceChildren();for(const text of [data.correct?'Correct answer':'Incorrect answer','Accepted answer: '+data.expected,data.explanation])if(text){const p=document.createElement('p');p.textContent=text;box.append(p);}math(box);}
        function operation(action){const fd=new FormData(form());fd.set('action',action);fd.set('request_id',requestId());return {fd,action,version,endpoint:form().getAttribute('data-save-url')};}
        async function save(action='save'){
            if(pending)return pending;if(stopped||expired)return false;clearTimeout(debounce);
            const op=retryOp||operation(action);retryOp=op;note('Saving answer…',false,'saving');
            pending=(async()=>{try{const data=await request(op.endpoint,op.fd);if(stopped)return false;if(data.status==='submitted'){finish();return false;}
                form().querySelector('[name="revision"]').value=data.revision;updateNavigator(op.fd);if(data.feedback)feedback(data.feedback);retryOp=null;dirty=version!==op.version;note(dirty?'Saving latest changes…':'Answer saved',false,dirty?'saving':'saved');return {...data,action:op.action};
            }catch(e){dirty=true;note('Answer not confirmed. '+e.message,true);if([401,403,419,422].includes(e.status)){blocked=true;notice(e.message+' Reload the server-saved question to resolve the conflict, or sign in again if required.',null,true);}else{blocked=true;notice('Save not confirmed. Retry uses the same request, so an already accepted save is not repeated.',()=>run(op.action),true);}applyLock();return false;}finally{pending=null;}})();return pending;
        }
        function changed(immediate=false){if(stopped||expired||busy||blocked)return;version++;dirty=true;note('Saving answer…',false,'saving');clearTimeout(debounce);debounce=setTimeout(()=>{if(!pending&&!busy&&!blocked&&dirty)void save();},immediate?0:350);}
        function target(position){const u=sameOrigin(attemptUrl);if(position!==undefined&&position!==null)u.searchParams.set('position',position);return u.href;}
        async function loadQuestion(url){
            const data=await request(url);if(stopped)return false;if(data.status==='submitted'){closeSession(data.url);return false;}if(data.status!=='in_progress'){finish();return false;}
            const f=fragment(data), nextGrid=f.querySelector('#cp-monitor-content'), nextHeading=f.querySelector('#cp-question-heading');if(!nextGrid||!nextHeading||!nextGrid.querySelector('#cp-answer'))throw Error('Incomplete question response.');
            grid().replaceWith(nextGrid);$('cp-question-heading').replaceWith(nextHeading);history.replaceState(null,'',sameOrigin(data.url).href);version=0;dirty=false;retryOp=null;blocked=false;notice();if(applyState(data.state))questionStatus();math($('cp-math'));applyLock();nextHeading.focus({preventScroll:true});window.scrollTo({top:0,behavior:'instant'});return true;
        }
        async function move(url){note('Loading question…',false,'waiting');try{return await loadQuestion(url);}catch(e){blocked=true;note('Question not loaded — retry',true);notice('Question could not load. Your last confirmed answer is saved. Retry loading the question.',()=>retryLoad(url),true);applyLock();return false;}}
        async function retryLoad(url){if(busy||stopped||expired)return;busy=true;applyLock();try{await move(url);}finally{busy=false;applyLock();}}
        async function run(action,href=null){
            if(busy||stopped||expired||(!document.fullscreenElement))return;busy=true;applyLock();clearTimeout(debounce);notice();
            try{
                let prior=pending?await pending:null;if(stopped||expired)return;if(prior===false)return;
                // A lost response is retried with the same request ID, never a second navigation action.
                if(retryOp){const saved=await save();if(!saved)return;blocked=false;prior=saved;if(saved.action==='next'||saved.action==='previous'){await move(target(saved.position));return;}if(saved.action==='check'&&action==='check')return;}
                if(blocked)return;
                if(action==='check'){const fd=new FormData(form());if(!fd.getAll('response[]').length&&!String(fd.get('response')??'').trim()){note('Select or enter an answer before checking it.',true);return;}}
                if(action==='next'||action==='previous'||action==='check'){const result=await save(action);if(!result||stopped)return;if(action!=='check')await move(target(result.position));return;}
                if(dirty){const result=await save();if(!result||dirty||stopped)return;}
                if(action==='jump'){await move(href);return;}
                if(action==='submit'){
                    note('Submitting assessment…',false,'waiting');
                    try{const result=await request($('cp-submit').getAttribute('action'),new FormData($('cp-submit')));if(result.status!=='submitted')throw Error('Submission not confirmed.');closeSession(result.url||attemptUrl);}
                    catch(e){blocked=true;
                        if(e.status===429){submitRetryAt=Date.now()+e.retryAfter*1000;note('Server request limit reached',true,'error',false);notice('Submission temporarily rate-limited by the server. Retry will become available in '+e.retryAfter+' seconds. Your confirmed answers are retained; the exam timer continues.',()=>retrySubmit(),false);const retry=$('cp-retry');if(retry)retry.disabled=true;submitRetryTimer=setTimeout(()=>{if(!stopped&&$('cp-retry'))$('cp-retry').disabled=false;},e.retryAfter*1000);}
                        else if([401,403,419,422].includes(e.status)){note('Submission rejected by the server',true,'error',false);notice(e.status===419||e.status===401?'Session expired. Sign in again and reopen this assessment. Your confirmed answers are retained.':e.status===403?'Submission not authorised. Contact your invigilator.':'Submission validation failed. Reload the saved question or contact your invigilator.',null,true);}
                        else {note('Submission not confirmed — retry',true,'error',false);notice('Submission not confirmed. Retry safely; if already submitted, the server will return your existing result.',()=>retrySubmit(),true);}
                    }
                }
            }finally{busy=false;applyLock();}
        }
        async function retrySubmit(){if(busy||stopped||expired||Date.now()<submitRetryAt||!document.fullscreenElement)return;blocked=false;await run('submit');}
        async function recover(){if(busy||stopped||expired)return;if(!await EduvelisDialog.confirm('Reload the server-saved question? Unconfirmed local changes will be discarded.',{title:'Reload saved question',confirmLabel:'Reload question',danger:true}))return;if(busy||stopped||expired||!document.fullscreenElement)return;busy=true;applyLock();try{await move(attemptUrl);}finally{busy=false;applyLock();}}
        const onChange=e=>{if(form()?.contains(e.target)&&e.target.matches('input[type=radio],input[type=checkbox]'))changed(true);};
        const onInput=e=>{if(form()?.contains(e.target)&&e.target.matches('textarea'))changed();};
        const onClick=e=>{const a=e.target.closest?.('a.cp-num');if(a){e.preventDefault();if(!blocked)void run('jump',a.href);return;}if(e.target.id==='cp-clear'){form().querySelectorAll('[name="response[]"]').forEach(el=>el.checked=false);changed(true);}else if(e.target.id==='cp-check'){if(!blocked&&form().dataset.checked!=='1')void run('check');}else if(e.target.id==='cp-retry'){if(retryTask)void retryTask();}else if(e.target.id==='cp-recover')void recover();};
        const onSubmit=async e=>{if(e.target.id==='cp-answer'){e.preventDefault();if(!blocked)void run(e.submitter?.dataset.action||'next');}else if(e.target.id==='cp-submit'){e.preventDefault();if(!blocked&&!busy&&!expired&&!stopped&&await EduvelisDialog.confirm('Submit this assessment? You cannot change your answers afterwards.',{title:'Submit assessment',confirmLabel:'Submit assessment',danger:true})&&!blocked&&!busy&&!expired&&!stopped&&document.fullscreenElement)void run('submit');}};
        const beforeUnload=e=>{if(!stopped&&(dirty||pending||retryOp)){e.preventDefault();e.returnValue='';}};
        const retryTimer=setInterval(()=>{if(dirty&&!pending&&!busy&&!blocked&&!expired&&!stopped)void save();},1500), beatTimer=setInterval(heartbeat,15000), clockTimer=setInterval(tick,250);
        session={applyLock,stop(){stopped=true;clearTimeout(submitRetryTimer);clearInterval(retryTimer);clearInterval(beatTimer);clearInterval(clockTimer);clearTimeout(debounce);document.removeEventListener('visibilitychange',onVisibility);document.removeEventListener('fullscreenchange',onFullscreen);window.removeEventListener('blur',onBlur);document.removeEventListener('change',onChange);document.removeEventListener('input',onInput);document.removeEventListener('click',onClick);document.removeEventListener('submit',onSubmit);window.removeEventListener('beforeunload',beforeUnload);}};
        document.body.classList.add('cp-active-assessment');document.addEventListener('visibilitychange',onVisibility);document.addEventListener('fullscreenchange',onFullscreen);window.addEventListener('blur',onBlur);document.addEventListener('change',onChange);document.addEventListener('input',onInput);document.addEventListener('click',onClick);document.addEventListener('submit',onSubmit);window.addEventListener('beforeunload',beforeUnload);
        setClock(timer.dataset.untimed==='1'?null:timer.dataset.expiry,timer.dataset.server);if(!expired)questionStatus();math($('cp-math'));syncGate();void heartbeat();
    }
    initAttempt();
})();
