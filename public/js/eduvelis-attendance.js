(function () {
    'use strict';
    var print = document.querySelector('[data-attendance-print]');
    if (print) print.addEventListener('click', function () { window.print(); });
    var form = document.getElementById('ev-attendance-form');
    if (!form) return;
    var select = document.getElementById('ev-attendance-status');
    var all = document.getElementById('ev-attendance-all');
    var boxes = Array.prototype.slice.call(form.querySelectorAll('[data-attendance-options]'));
    function sync() {
        var eligible = boxes.filter(function (b) { return !b.disabled; });
        var selected = eligible.filter(function (b) { return b.checked; }).length;
        all.disabled = !eligible.length;
        all.checked = eligible.length > 0 && selected === eligible.length;
        all.indeterminate = selected > 0 && selected < eligible.length;
        form.querySelector('button[type="submit"]').disabled = !selected;
    }
    function apply() {
        boxes.forEach(function (b) { b.disabled = !select.value || b.getAttribute('data-attendance-options').split(',').indexOf(select.value) === -1; if (b.disabled) b.checked = false; });
        sync();
    }
    select.addEventListener('change', apply);
    all.addEventListener('change', function () { boxes.forEach(function (b) { if (!b.disabled) b.checked = all.checked; }); sync(); });
    boxes.forEach(function (b) { b.addEventListener('change', sync); });
    apply();
})();
