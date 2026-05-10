export function initDrawer() {
    function getDrawer() {
        return document.getElementById('tu-drawer');
    }

    function getBackdrop() {
        return document.getElementById('tu-drawer-backdrop');
    }

    function openDrawer() {
        const d = getDrawer();
        const b = getBackdrop();
        if (!d || !b) return;

        d.classList.add('is-open');
        b.classList.add('is-open');
        document.body.classList.add('overflow-hidden');
    }

    function closeDrawer() {
        const d = getDrawer();
        const b = getBackdrop();
        if (!d || !b) return;

        d.classList.remove('is-open');
        b.classList.remove('is-open');
        document.body.classList.remove('overflow-hidden');
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('#tu-drawer-open')) {
            e.preventDefault();
            openDrawer();
            return;
        }

        if (e.target.closest('#tu-drawer-close')) {
            e.preventDefault();
            closeDrawer();
            return;
        }

        if (e.target.closest('#tu-drawer-backdrop')) {
            closeDrawer();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeDrawer();
        }
    });
}