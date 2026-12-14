(function () {
    'use strict';
    function base(name) {
        var code = name.replace(/[A-Z]/g, function(c) { return c.toLowerCase(); }).replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '') || 'role';
        if (/^[0-9]/.test(code)) code = 'role_' + code;
        return code.slice(0, 80).replace(/_+$/g, '');
    }
    function init() {
        var outputs = document.querySelectorAll('[data-role-code-preview]');
        for (var i = 0; i < outputs.length; i++) {
            (function(output) {
                var form = output.form, name = form && form.querySelector('[name="name"]');
                if (!name) return;
                function update() { output.value = name.value.trim() ? base(name.value) : ''; }
                name.addEventListener('input', update);
                update();
            })(outputs[i]);
        }
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
