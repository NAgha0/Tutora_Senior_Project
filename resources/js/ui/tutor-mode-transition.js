export function initTutorModeTransition() {
    const link = document.getElementById('tu-switch-tutor');
    const overlay = document.getElementById('tu-mode-overlay');

    const resetOverlay = () => {
        if (!overlay) return;
        overlay.style.display = 'none';
        overlay.classList.remove('is-active');
        overlay.setAttribute('aria-hidden', 'true');
    };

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