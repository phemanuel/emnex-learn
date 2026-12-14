'use strict';
(() => {
    const form = document.getElementById('client-create');
    if (!form) return;
    const token = document.getElementById('quote-token');
    const submit = document.getElementById('activate-client');
    const message = document.getElementById('quote-message');
    const items = document.getElementById('quote-items');
    const totals = ['recurring','setup','total'].map(k => document.getElementById('quote-'+k));
    let sequence = 0, controller;
    function money(value) {
        const n = BigInt(String(value));
        return '₦' + (n / 100n).toLocaleString('en-NG') + '.' + String(n % 100n).padStart(2,'0');
    }
    function reset() {
        token.value = ''; submit.disabled = true;
        items.replaceChildren(); totals.forEach(el => el.textContent = '—');
    }
    async function refresh() {
        const id = ++sequence;
        if (controller) controller.abort();
        reset();
        const selected = [...form.querySelectorAll('input[name="features[]"]:checked')].map(el => Number(el.value));
        if (!selected.length) { message.textContent = 'Select at least one feature.'; return; }
        const cycle = form.elements.cycle.value;
        controller = new AbortController();
        message.textContent = 'Calculating current fees and dependencies…';
        try {
            const response = await fetch(form.dataset.quoteUrl, {
                method:'POST', credentials:'same-origin', signal:controller.signal,
                headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':form.elements._token.value},
                body:JSON.stringify({features:selected,cycle})
            });
            const data = await response.json();
            if (id !== sequence) return;
            if (!response.ok) throw new Error(Object.values(data.errors || {}).flat().join(' ') || data.message || 'Unable to calculate the quote.');
            for (const item of data.items) {
                const row = document.createElement('div'); row.className='client-quote-row';
                const left = document.createElement('div'); const name=document.createElement('strong'); name.textContent=item.name; left.append(name);
                const detail=document.createElement('small'); detail.textContent=(item.automatic?'Automatically included · ':'Selected · ')+item.code; left.append(detail);
                const price=document.createElement('div'); price.textContent=money(item.recurring_minor); const setup=document.createElement('small'); setup.textContent='Setup '+money(item.setup_minor); price.append(setup); row.append(left,price); items.append(row);
            }
            totals[0].textContent=money(data.recurring_minor)+(cycle==='monthly'?' / month':' / year');
            totals[1].textContent=money(data.setup_minor); totals[2].textContent=money(data.total_minor);
            token.value=data.token; submit.disabled=false;window.EduvelisToast?.clear('quote-error');
            message.textContent=data.items.length+' features included. Review before confirming.';
        } catch(error) {
            if (id !== sequence || error.name==='AbortError') return;
            reset(); message.textContent=error.message || 'Quote unavailable.';window.EduvelisToast?.error(message.textContent,{key:'quote-error'});
        }
    }
    form.addEventListener('change', e => { if (e.target.name==='cycle' || e.target.name==='features[]') refresh(); });
    form.addEventListener('submit', e => { if (!token.value) {e.preventDefault();refresh();} else submit.disabled=true; });
    document.getElementById('refresh-quote').addEventListener('click',refresh);
    refresh();
})();
