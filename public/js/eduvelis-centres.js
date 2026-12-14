(function () {
  'use strict';
  var form = document.getElementById('centre-allocation-form');
  var all = document.getElementById('centre-select-all');
  if (!form || !all) return;
  var apply = document.getElementById('centre-apply-allocation');
  var boxes = Array.prototype.slice.call(form.querySelectorAll('input[name="assignments[]"]'));
  function sync() {
    var count = boxes.filter(function (box) { return box.checked; }).length;
    all.checked = boxes.length > 0 && count === boxes.length;
    all.indeterminate = count > 0 && count < boxes.length;
    all.disabled = boxes.length === 0;
    if (apply) apply.disabled = count === 0;
  }
  all.addEventListener('change', function () {
    boxes.forEach(function (box) { box.checked = all.checked; }); sync();
  });
  boxes.forEach(function (box) { box.addEventListener('change', sync); });
  sync();
}());
