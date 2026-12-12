/* Eduvelis accessible, asynchronous in-page dialogs. No native JS popups. */
(() => {
    'use strict';
    let active = null, serial = 0;
    const pendingForms = new WeakSet(), replayingForms = new WeakSet();
    function show(message, options = {}, isAlert = false) {
        if (active) return Promise.resolve(false);
        const owner = document.activeElement;
        const fullscreen = document.fullscreenElement;
        return new Promise(resolve => {
            const dialog = document.createElement('dialog');
            dialog.className = 'ev-ui-dialog';
            const id = `ev-ui-dialog-${++serial}`;
            dialog.setAttribute('aria-labelledby', `${id}-title`);
            dialog.setAttribute('aria-describedby', `${id}-description`);
            const panel = document.createElement('div'); panel.className = 'ev-ui-dialog-panel';
            const brand = document.createElement('div'); brand.className = 'ev-ui-dialog-brand'; brand.textContent = 'EDUVELIS';
            const title = document.createElement('h2'); title.id = `${id}-title`; title.textContent = options.title || (isAlert ? 'Action required' : 'Confirm action');
            const description = document.createElement('p'); description.id = `${id}-description`; description.textContent = String(message);
            const actions = document.createElement('div'); actions.className = 'ev-ui-dialog-actions';
            const cancel = document.createElement('button'); cancel.type = 'button'; cancel.className = 'ev-ui-dialog-cancel'; cancel.textContent = options.cancelLabel || 'Cancel';
            const accept = document.createElement('button'); accept.type = 'button'; accept.className = `ev-ui-dialog-accept${options.danger ? ' ev-ui-dialog-danger' : ''}`; accept.textContent = options.confirmLabel || (isAlert ? 'OK' : 'Continue');
            if (!isAlert) actions.append(cancel); actions.append(accept); panel.append(brand, title, description, actions); dialog.append(panel);
            let settled = false;
            function finish(result) {
                if (settled) return;
                settled = true; active = null;
                document.removeEventListener('fullscreenchange', onFullscreen);
                if (dialog.open) dialog.close();
                dialog.remove();
                if (owner?.isConnected && (!fullscreen || document.fullscreenElement)) owner.focus({preventScroll:true});
                resolve(result);
            }
            function onFullscreen() { if (fullscreen && document.fullscreenElement !== fullscreen) finish(false); }
            cancel.addEventListener('click', () => finish(false));
            accept.addEventListener('click', () => finish(true));
            dialog.addEventListener('cancel', event => { event.preventDefault(); finish(false); });
            dialog.addEventListener('close', () => finish(false));
            active = dialog;
            // The dialog stays inside the fullscreen assessment, including its top layer.
            (fullscreen && !fullscreen.contains(document.body) ? fullscreen : document.body).append(dialog);
            document.addEventListener('fullscreenchange', onFullscreen);
            try { dialog.showModal(); (isAlert ? accept : cancel).focus({preventScroll:true}); }
            catch (_) { finish(false); } // Never approve if a modal cannot open.
        });
    }
    function confirmSubmit(event, message, options = {}) {
        const form = event.currentTarget;
        if (!(form instanceof HTMLFormElement)) { event.preventDefault(); return false; }
        if (replayingForms.has(form)) return true;
        // Cancel synchronously, before awaiting. Replay a normal validated submit, not form.submit().
        event.preventDefault();
        if (pendingForms.has(form)) return false;
        const submitter = event.submitter;
        pendingForms.add(form);
        void show(message, options).then(approved => {
            if (!approved || !form.isConnected || (submitter && (!submitter.isConnected || submitter.form !== form || submitter.disabled))) return;
            replayingForms.add(form);
            try { if (submitter) HTMLFormElement.prototype.requestSubmit.call(form, submitter); else HTMLFormElement.prototype.requestSubmit.call(form); }
            finally { replayingForms.delete(form); }
        }).finally(() => pendingForms.delete(form));
        return false;
    }
    window.EduvelisDialog = Object.freeze({confirm: (message, options) => show(message, options), alert: (message, options) => show(message, options, true), confirmSubmit});
})();
