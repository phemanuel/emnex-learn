(() => {
 const form=document.getElementById('ex-bulk-manual'); if(!form)return;
 const all=document.getElementById('ex-bulk-all'), count=document.getElementById('ex-bulk-count'), submit=document.getElementById('ex-bulk-submit');
 const boxes=Array.from(document.querySelectorAll('input[form="ex-bulk-manual"][name="questions[]"]')).filter(b=>!b.disabled);
 const sync=()=>{const n=boxes.filter(b=>b.checked).length; count.textContent=`${n} of ${boxes.length} selectable questions selected`; all.checked=boxes.length>0&&n===boxes.length;all.indeterminate=n>0&&n<boxes.length;all.disabled=!boxes.length;submit.disabled=!n||!form.elements.section.value;submit.textContent=n?`Add ${n} selected question${n===1?'':'s'}`:'Add selected questions';};
 all.addEventListener('change',()=>{boxes.forEach(b=>b.checked=all.checked);sync();}); boxes.forEach(b=>b.addEventListener('change',sync));form.elements.section.addEventListener('change',sync);sync();
})();
