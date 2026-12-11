(() => {
    'use strict';
    const math = document.getElementById('cp-math');
    if (math && typeof window.renderMathInElement === 'function') {
        window.renderMathInElement(math, {delimiters:[{left:'\\(',right:'\\)',display:false},{left:'\\[',right:'\\]',display:true}],throwOnError:false,trust:false,maxExpand:200,maxSize:20});
    }
    const form = document.getElementById('cp-answer');
    const timer = document.getElementById('cp-timer');
    if (!form || !timer) return;
    const status = document.getElementById('cp-save-status');
    const submit = document.getElementById('cp-submit');
    // Named form controls can shadow native properties (e.g. form.action).
    const endpoint = form.getAttribute('data-save-url') || form.getAttribute('action');
    const revision = form.querySelector('input[name="revision"]');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    let dirty = false, pending = null, closed = false, leaving = false, navigating = false;
    let debounce, version = 0, heartbeatBusy = false;
    const untimed = timer.dataset.untimed === "1";
    let remain = (Number(timer.dataset.expiry) - Number(timer.dataset.server)) * 1000;
    let base = performance.now();
    let policy = {}, events = new Set(), expiryLocks=[];
    const monitor = document.getElementById('cp-monitor-notice'), content = document.getElementById('cp-monitor-content'), full = document.getElementById('cp-fullscreen'), msg = document.getElementById('cp-fullscreen-message'), warning = document.getElementById('cp-monitor-warning');
    if(monitor)policy={fullscreen:monitor.dataset.fullscreen==='1',tracking:monitor.dataset.tracking==='1'};
    function refreshFullscreen(){ if(!monitor)return; const required=!!policy.fullscreen && !document.fullscreenElement; content.inert=required; full.hidden=msg.hidden=!required; monitor.hidden=!required&&!warning.textContent; }
    full?.addEventListener('click',async()=>{try{await document.documentElement.requestFullscreen();}catch(_){msg.textContent='Fullscreen could not start. Use a supported browser or contact your invigilator.';}refreshFullscreen();});
    document.addEventListener('visibilitychange',()=>{if(document.hidden&&policy.tracking)events.add('tab_hidden');});
    document.addEventListener('fullscreenchange',()=>{if(!document.fullscreenElement&&policy.tracking)events.add('fullscreen_exit');refreshFullscreen();});
    window.addEventListener('blur',()=>{if(policy.tracking)events.add('window_blur');});
    const note = (message, error = false) => {status.textContent = message; status.dataset.error = String(error);};
    function freezeAnswer() {
        form.dataset.checked = '1';
        form.querySelectorAll('[name="response[]"], [name="response"], #cp-clear, #cp-check').forEach(el => el.disabled = true);
    }
    if (form.dataset.checked === '1') freezeAnswer();
    const controls = () => [...form.querySelectorAll('input:not([type=hidden]), textarea, button')];
    const lock = () => controls().filter(el => !el.disabled).map(el => {el.disabled = true; return el;});
    function expire() {
        if (closed) return;
        closed = true;
        clearTimeout(debounce);
        expiryLocks=lock();
        note('Time expired. Finalizing server-saved answers…');
        void heartbeat();
    }
    function tick() {
        if (untimed) return;
        const seconds = Math.max(0, Math.ceil((remain - (performance.now() - base)) / 1000));
        timer.textContent = `${String(Math.floor(seconds/60)).padStart(2,'0')}:${String(seconds%60).padStart(2,'0')}`;
        if (!seconds) expire();
    }
    async function heartbeat() {
        if (heartbeatBusy || leaving) return;
        heartbeatBusy = true;
        try {
            const batch=[...events]; const r = await fetch(timer.dataset.heartbeat, {method:'POST',headers:{'X-CSRF-TOKEN':csrf,Accept:'application/json','Content-Type':'application/json'},body:JSON.stringify({events:batch}),credentials:'same-origin',cache:'no-store'});
            if (!r.ok) throw new Error('Connection or access unavailable');
            const s = await r.json(); batch.forEach(e=>events.delete(e)); policy=s.monitoring||{}; if(warning)warning.textContent=(s.warnings||[]).map(w=>w.text).join(' • ');refreshFullscreen();
            if (s.status !== 'in_progress' || !s.available) {leaving = true; location.reload(); return;}
            remain = (s.expires_at-s.server_now)*1000; base = performance.now();
            if(closed && !untimed && remain>0){closed=false;expiryLocks.forEach(el=>el.disabled=false);expiryLocks=[];note('Deadline extended by your invigilator.');}
            if (!untimed && remain <= 0) expire();
        } catch (_) {note('Connection or access unavailable. Only confirmed saved answers are retained; the timer continues.', true);}
        finally {heartbeatBusy = false;}
    }
    function updateNavigator(fd) {
        const current = document.querySelector('.cp-num.current');
        if (!current) return;
        const values = fd.getAll('response[]');
        const text = fd.get('response');
        if(form.dataset.checked!=='1' || values.length || (typeof text==='string' && text.trim()!=='')) current.classList.toggle('answered', values.length > 0 || (typeof text === 'string' && text.trim() !== ''));
        current.classList.toggle('flagged', fd.has('flag'));
        const count = document.getElementById('cp-answered-count');
        if (count) count.textContent = `${document.querySelectorAll('.cp-num.answered').length} of ${document.querySelectorAll('.cp-num').length} answered`;
    }
    function save(action = 'save') {
        if (pending || closed || leaving) return pending || Promise.resolve(false);
        clearTimeout(debounce);
        const at = version;
        const fd = new FormData(form);
        fd.set('action', action);
        note('Saving…');
        pending = (async () => {
            try {
                const r = await fetch(endpoint, {method:'POST',body:fd,headers:{Accept:'application/json'},credentials:'same-origin',cache:'no-store'});
                const j = await r.json();
                if (!r.ok) throw new Error(j.message || 'Unable to save. Reload if another tab changed this answer.');
                if (j.status === 'submitted') {leaving = true; location.reload(); return false;}
                revision.value = j.revision;
                if (j.feedback) { freezeAnswer(); const f=document.getElementById("cp-feedback"); if(f){f.hidden=false; f.textContent=""; for(const text of [j.feedback.correct?"Correct answer":"Incorrect answer", "Accepted answer: "+j.feedback.expected, j.feedback.explanation]){if(text){const p=document.createElement("p");p.textContent=text;f.appendChild(p);}}} }
                dirty = version !== at;
                updateNavigator(fd);
                note(dirty ? 'Saving latest changes…' : 'Answer saved');
                return j;
            } catch (e) {dirty = true; note(`Answer not saved. ${e.message || 'Check your connection and try again.'}`, true); return false;}
            finally {pending = null;}
        })();
        return pending;
    }
    function changed(immediate = false) {
        if (closed || navigating || leaving) return;
        version++; dirty = true; note('Saving…'); clearTimeout(debounce);
        debounce = setTimeout(() => {if (!pending && !navigating && dirty) void save();}, immediate ? 0 : 350);
    }
    async function navigate(action, href = null) {
        if (navigating || closed || leaving) return;
        navigating = true; clearTimeout(debounce);
        // Wait for the current request before capturing the next revision.
        // Keep answer inputs enabled until FormData has captured them.
        const buttons = [...form.querySelectorAll('button'), ...submit.querySelectorAll('button')].filter(el => !el.disabled);
        buttons.forEach(el => el.disabled = true);
        // Freeze editing without disabling fields (disabled fields are omitted by FormData).
        const block = e => {e.preventDefault(); e.stopImmediatePropagation();};
        for (const event of ['click','beforeinput','keydown']) form.addEventListener(event, block, true);
        try {
            if (pending && !await pending) return;
            if (closed || leaving) return;
            if (action === 'next' || action === 'previous') {
                const result = await save(action);
                if (!result || closed || leaving) return;
                const url = new URL(location.href); url.searchParams.set('position', result.position);
                leaving = true; location.href = url.href;
            } else {
                if (dirty && !await save()) return;
                if (closed || leaving || dirty) return;
                leaving = true;
                if (action === 'submit') HTMLFormElement.prototype.submit.call(submit);
                else location.href = href;
            }
        } finally {
            for (const event of ['click','beforeinput','keydown']) form.removeEventListener(event, block, true);
            navigating = false;
            if (!closed && !leaving) buttons.forEach(el => el.disabled = false);
        }
    }
    // Choice changes save immediately; typed answers use a short debounce.
    form.addEventListener('change', e => {if (e.target.matches('input[type=radio], input[type=checkbox]')) changed(true);});
    form.addEventListener('input', e => {if (e.target.matches('textarea')) changed();});
    document.getElementById('cp-clear')?.addEventListener('click', () => {
        form.querySelectorAll('[name="response[]"]').forEach(el => el.checked = false); changed(true);
    });
    document.getElementById('cp-check')?.addEventListener('click', async () => {
        if(navigating || closed || leaving || form.dataset.checked==='1') return;
        navigating=true; clearTimeout(debounce);
        const block=e=>{e.preventDefault();e.stopImmediatePropagation();};
        for(const ev of ['click','beforeinput','keydown'])form.addEventListener(ev,block,true);
        try {if(pending && !await pending)return; if(!closed&&!leaving)await save('check');}
        finally {navigating=false;for(const ev of ['click','beforeinput','keydown'])form.removeEventListener(ev,block,true);}
    });
    form.addEventListener('submit', e => {e.preventDefault(); void navigate(e.submitter?.dataset.action || 'next');});
    document.querySelectorAll('a.cp-num').forEach(a => a.addEventListener('click', e => {e.preventDefault(); void navigate('jump', a.href);}));
    submit.addEventListener('submit', e => {e.preventDefault(); if (!navigating && !closed && !leaving && confirm('Submit this assessment? You cannot change your answers afterwards.')) void navigate('submit');});
    window.addEventListener('beforeunload', e => {if ((dirty || pending) && !leaving) {e.preventDefault(); e.returnValue = '';}});
    setInterval(() => {if (dirty && !pending && !closed && !navigating && !leaving) void save();}, 1500);
    refreshFullscreen(); void heartbeat(); setInterval(heartbeat, 15000); setInterval(tick, 250); tick();
})();
