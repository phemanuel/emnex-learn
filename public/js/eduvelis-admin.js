(() => {
    const shell = document.getElementById('admin-shell');
    const toggle = document.getElementById('sidebar-toggle');
    const overlay = document.querySelector('.ev-overlay');
    const profile = document.querySelector('.ev-profile');
    if (!shell || !toggle || !overlay) return;
    const mobile = window.matchMedia('(max-width: 900px)');
    try { shell.classList.toggle('is-collapsed', localStorage.getItem('eduvelis-sidebar-collapsed') === '1'); } catch (_) {}
    function sync() {
        const open = mobile.matches ? shell.classList.contains('is-mobile-open') : !shell.classList.contains('is-collapsed');
        toggle.setAttribute('aria-expanded', String(open));
        overlay.hidden = !(mobile.matches && open);
    }
    function closeMobile() { shell.classList.remove('is-mobile-open'); sync(); }
    toggle.addEventListener('click', () => {
        if (mobile.matches) shell.classList.toggle('is-mobile-open');
        else {
            shell.classList.toggle('is-collapsed');
            try { localStorage.setItem('eduvelis-sidebar-collapsed', shell.classList.contains('is-collapsed') ? '1' : '0'); } catch (_) {}
        }
        sync();
    });
    overlay.addEventListener('click', () => { closeMobile(); toggle.focus(); });
    mobile.addEventListener('change', closeMobile);
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            if (shell.classList.contains('is-mobile-open')) { closeMobile(); toggle.focus(); }
            if (profile?.open) { profile.open = false; profile.querySelector('summary')?.focus(); }
        }
    });
    document.addEventListener('click', event => { if (profile?.open && !profile.contains(event.target)) profile.open = false; });
    sync();
})();
