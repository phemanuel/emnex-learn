(function () {
    'use strict';
    function init() {
        const options = {
            delimiters: [{left:'\\(',right:'\\)',display:false},{left:'\\[',right:'\\]',display:true}],
            throwOnError:false, trust:false, maxExpand:200, maxSize:20
        };
        // Review text is escaped by Blade; render only content, never inputs or controls.
        const fields = document.querySelectorAll('#cp-math .ev-review-text, #ev-review-math .ev-review-text');
        if (typeof window.renderMathInElement === 'function') {
            fields.forEach(field => {
                if (field.dataset.evMathRendered) return;
                try {
                    window.renderMathInElement(field, options);
                    field.dataset.evMathRendered = '1';
                } catch (error) {
                    console.warn('Eduvelis: mathematical expression could not be rendered.', error);
                }
            });
        }
        const filter = document.querySelector('[data-review-filter]');
        if (filter) filter.addEventListener('change', () => {
            let count = 0;
            document.querySelectorAll('[data-review-state]').forEach(q => {
                q.hidden = filter.value !== 'all' && q.dataset.reviewState !== filter.value;
                if (!q.hidden) count++;
            });
            const empty = document.querySelector('[data-review-empty]');
            if (empty) empty.hidden = count !== 0;
        });
        const print = document.querySelector('[data-print-document]');
        if (print) print.addEventListener('click', async () => {
            print.disabled = true;
            try {
                await Promise.all(Array.from(document.images).map(i => i.decode ? i.decode().catch(() => {}) : Promise.resolve()));
                if (document.fonts) await document.fonts.ready;
                window.print();
            } finally { print.disabled = false; }
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, {once:true});
    else init();
})();
