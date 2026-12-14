(() => {
  function init() {
    document.querySelectorAll('[data-pool-url]').forEach(root => {
      const report = root.querySelector('[data-pool-report]');
      if (!report) return;
      const bank = root.querySelector('[name=bank_id], [name=question_bank_id]');
      const topic = root.querySelector('[name=topic_id]');
      const difficulty = root.querySelector('[name=difficulty]');
      const count = root.querySelector('[name=question_count]');
      let latest = null, seq = 0, timer, pending;
      const button = root.matches('form') && !root.dataset.poolDraft ? root.querySelector('button[type=submit]') : null;
      const draw = () => {
        if (!latest) return;
        const requested = Number(count?.value || 0), a = latest;
        const lines = [`${a.eligible} eligible of ${a.total} total questions (${a.matched} match filters).`, `Excluded: ${a.filtered_out} by filters; ${a.excluded.inactive} inactive; ${a.excluded.disabled} disabled; ${a.excluded.access} restricted access; ${a.excluded.missing_version} missing version; ${a.excluded.unsupported_type} unsupported type.`];
        const valid = Number.isInteger(requested) && requested > 0 && requested <= a.eligible && a.eligible <= a.pool_limit;
        lines.push(a.eligible > a.pool_limit ? 'Narrow the pool to 10,000 eligible questions.' : requested > a.eligible ? `Requested ${requested}; ${requested-a.eligible} more eligible questions required.` : valid ? 'Enough eligible questions for this pool. Publication also checks assignments and overlapping pools.' : 'Enter a valid question quantity.');
        report.replaceChildren(...lines.map((line,i)=>{const el=document.createElement(i===0?'strong':'p');el.textContent=line;return el;}));
        for(const b of a.blockers || []) {
          const item=document.createElement('p');
          item.textContent=`${b.count} question(s): ${b.name} (${b.type}) — ${b.setting}. ${b.instruction} `;
          if(b.url){const link=document.createElement('a');const dest=new URL(b.url,location.href);if(dest.origin===location.origin){link.href=dest.href;link.target='_blank';link.rel='noopener';link.textContent='Open Question Bank settings';item.append(link);}}
          report.append(item);
        }
        if(a.other_blocked_questions){const p=document.createElement('p');p.textContent=`${a.other_blocked_questions} more blocked question(s). Open the bank to review individual restrictions.`;report.append(p);}
        if(a.blockers?.length){const p=document.createElement('p');p.textContent='After correcting approved settings, return here and select Recheck availability. Never enable confidential exam questions for practice unless authorised.';report.append(p);}
        const recheck=document.createElement('button');recheck.type='button';recheck.className='cat-secondary';recheck.textContent='Recheck availability';recheck.addEventListener('click',refresh);report.append(recheck);
        report.style.color=valid?'#047857':'#92400e';
        if(button)button.disabled=!valid;
      };
      function filterTopics() {
        if (bank?.tagName !== 'SELECT' || topic?.tagName !== 'SELECT') return;
        const subject = bank.selectedOptions[0]?.dataset.subject;
        Array.from(topic.options).forEach(option => {
          const hide = Boolean(option.value && subject && option.dataset.subject !== subject);
          option.hidden = hide; option.disabled = hide;
          if(hide && option.selected) topic.value='';
        });
      }
      const refresh = async () => {
        filterTopics();
        const request=++seq; pending?.abort(); latest=null;
        if(button)button.disabled=true;
        if(!bank?.value){report.textContent='Select a question bank to check availability.';return;}
        report.textContent='Checking question availability…';report.style.color='#475569';
        pending=new AbortController();
        const url=new URL(root.dataset.poolUrl, location.href);
        url.searchParams.set('bank_id',bank.value);
        if(topic?.value)url.searchParams.set('topic_id',topic.value);
        if(difficulty?.value)url.searchParams.set('difficulty',difficulty.value);
        try {
          const response=await fetch(url,{headers:{Accept:'application/json'},signal:pending.signal,cache:'no-store'});
          if(!response.ok)throw Error('Availability request failed');
          const result=await response.json();if(request!==seq)return;latest=result;draw();window.EduvelisToast?.clear(root);
        }catch(e){if(request!==seq||e.name==='AbortError')return;report.textContent='Unable to check availability. Verify the bank/topic selection or refresh the page. Server validation still applies.';window.EduvelisToast?.error(report.textContent,{key:root});if(button)button.disabled=false;}
      };
      [bank,topic,difficulty].forEach(el=>el?.addEventListener('change',()=>{++seq;pending?.abort();latest=null;filterTopics();if(button)button.disabled=true;clearTimeout(timer);timer=setTimeout(refresh,200);}));
      count?.addEventListener('input',draw);refresh();
    });
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
