/* Shared progressive disclosure. Never operates on the active assessment DOM. */
(() => {
  'use strict';
  const cardSelector = '.ex-card,.qb-panel,.ev-card,.client-panel,.ep-panel,.cp-card';
  // Only fold reviewed secondary panels; do not automatically hide lists, live controls,
  // import previews, primary edit forms, or student assessment content.
  const closed = new Set([
    'Results & visibility','Review and instructions','Schedules and assignments',
    'Publication and lifecycle','Configuration','Current pool availability','Actions',
    'Monitoring settings','Activity timeline — current candidate page',
    'Excel / CSV updates','Bulk academic enrolment / registration','Template rules',
    'Current document header','Organisation details','Organisation members','Subscriptions',
    'Subscribed features','Cancel subscription','Publish a new price','Price history',
    'General and support','New client defaults','Environment and future configuration',
    'Attempt information','Examination script','Previous attempts'
  ]);
  const expandable = (card, heading) => {
    if (card.matches('details,form') || card.closest('[data-ev-keep-open], .ev-print-paper, .ev-print-document, #cp-monitor-content, #cp-answer, #cp-attempt-heading, #monitor-data')) return false;
    if (card.matches('.qb-grid,.ev-table-wrap,.qb-table,.ev-grade-question')) return false;
    if (heading.querySelector('a,button,input,select,textarea')) return false;
    const title = heading.textContent.trim().replace(/\s+/g,' ');
    return closed.has(title) || title.startsWith('Result visibility —');
  };
  function reveal(el) {
    if (!(el instanceof Element)) return;
    if (el.matches(cardSelector)) {
      const panel=el.querySelector(':scope > details.ev-panel-disclosure');
      if(panel) panel.open=true;
    }
    for(let node=el;node;node=node.parentElement) {
      if(node instanceof HTMLDetailsElement) node.open=true;
    }
  }
  function fold(card, heading, errors) {
    const panel=document.createElement('details');
    panel.className='ev-panel-disclosure';
    const summary=document.createElement('summary');
    const body=document.createElement('div');body.className='ev-panel-body';
    // Move original nodes, not copies; preserve forms, IDs, listeners and input values.
    const children=Array.from(card.childNodes);
    summary.append(heading);
    for(const child of children) if(child!==heading) body.append(child);
    panel.append(summary,body);card.append(panel);card.classList.add('ev-folded-card');
    panel.open=errors || !!body.querySelector('[role="alert"],.ex-feedback,.is-invalid,[aria-invalid="true"]');
  }
  function revealHash() {
    if(!location.hash) return;
    let id;try{id=decodeURIComponent(location.hash.slice(1));}catch{return;}
    const target=document.getElementById(id);if(!target)return;
    reveal(target);
    // Preserve the existing post-save anchor workflow after panels are opened.
    if(target.closest('.ev-content,.cp-main')) requestAnimationFrame(()=>target.scrollIntoView({block:'start'}));
  }
  function init() {
    const root=document.querySelector('.ev-content,.cp-main');
    if(!root || root.querySelector('#cp-timer,#cp-answer,#cp-monitor-content'))return;
    const errors=document.querySelector('meta[name="ev-compact-errors"]')?.content==='1';
    for(const card of root.querySelectorAll(cardSelector)) {
      if(card.querySelector(':scope > details.ev-panel-disclosure'))continue;
      const heading=card.querySelector(':scope > h2,:scope > h3');
      if(heading && expandable(card,heading))fold(card,heading,errors);
    }
    // Native section cards and existing nested mark/schedule editors are revealed
    // on invalid submissions, so constraint validation can focus the real field.
    root.addEventListener('invalid',e=>reveal(e.target),true);
    for(const toolbar of root.querySelectorAll('.ev-compact-actions[hidden]'))toolbar.hidden=false;
    root.addEventListener('click',e=>{
      const button=e.target.closest('[data-ev-expand],[data-ev-collapse]');if(!button)return;
      const selector=button.getAttribute('data-ev-expand')||button.getAttribute('data-ev-collapse');
      if(!['#exam-sections .ev-exam-section','#ev-review-math .ev-grade-disclosure','#cp-math .ev-review-disclosure'].includes(selector))return;
      for(const panel of root.querySelectorAll(selector))panel.open=button.hasAttribute('data-ev-expand');
    });
    if(errors) for(const element of root.querySelectorAll('[role="alert"],.ex-error,[aria-invalid="true"],.is-invalid'))reveal(element);
    revealHash();window.addEventListener('hashchange',revealHash);
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});else init();
})();
