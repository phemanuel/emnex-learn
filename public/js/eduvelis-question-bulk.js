(() => {
  const init = () => {
    const form = document.getElementById('qb-bulk');
    const boxes = [...document.querySelectorAll('input[form="qb-bulk"][name="ids[]"]')];
    const all = document.querySelector('[data-bulk-all]');
    if (!form) { [...boxes, all].filter(Boolean).forEach(el => el.disabled = true); return; }
    const action = form.querySelector('[name=action]');
    const mode = form.querySelector('[data-bulk-mode]');
    const confirm = form.querySelector('[data-bulk-confirm]');
    const button = form.querySelector('button');
    const status = form.querySelector('[data-bulk-count]');
    const toggle = (label, active) => {
      if (!label) return;
      label.hidden = !active;
      label.style.display = active ? '' : 'none';
      label.querySelector('input,select').disabled = !active;
    };
    const refresh = () => {
      const count = boxes.filter(box => box.checked).length;
      toggle(mode, action.value === 'mode');
      toggle(confirm, action.value === 'purge');
      if (all) { all.checked = boxes.length > 0 && count === boxes.length; all.indeterminate = count > 0 && count < boxes.length; }
      status.textContent = `${count} selected on this page`;
      button.disabled = count === 0;
    };
    all?.addEventListener('change', () => { boxes.forEach(box => box.checked = all.checked); refresh(); });
    boxes.forEach(box => box.addEventListener('change', refresh));
    action.addEventListener('change', refresh);
    refresh();
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
