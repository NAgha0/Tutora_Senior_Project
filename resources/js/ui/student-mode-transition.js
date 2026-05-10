export function initStudentModeTransition() {
    const link = document.getElementById('tu-switch-student');
    const overlay = document.getElementById('tu-mode-overlay');

    const resetOverlay = () => {
        if (!overlay) return;
        overlay.style.display = 'none';
        overlay.classList.remove('is-active');
        overlay.setAttribute('aria-hidden', 'true');
    };

    // Always reset when an overlay exists (e.g. student dashboard only has #tu-switch-tutor).
    // If the browser restores the page from BFCache, the overlay can remain visible.
    if (overlay) {
        resetOverlay();
        window.addEventListener('pageshow', resetOverlay);
    }

    if (!link || !overlay) return;

    link.addEventListener('click', function (e) {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        e.preventDefault();
        const url = link.getAttribute('href');

        overlay.style.display = 'block';
        overlay.classList.add('is-active');
        overlay.setAttribute('aria-hidden', 'false');

        window.setTimeout(function () {
            window.location.href = url;
        }, 580);
    });
}