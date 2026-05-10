const VARIANT_CLASSES = {
    success: 'bg-emerald-50 text-emerald-700 border-emerald-200',
    danger: 'bg-rose-50 text-rose-700 border-rose-200',
    error: 'bg-rose-50 text-rose-700 border-rose-200',
    warning: 'bg-amber-50 text-amber-700 border-amber-200',
    info: 'bg-amber-50 text-amber-700 border-amber-200',
    neutral: 'bg-slate-50 text-slate-700 border-slate-200',
};

function resolveVariant(variant) {
    return VARIANT_CLASSES[variant] ? variant : 'info';
}

function modalElements() {
    return {
        root: document.getElementById('tu-confirm-modal'),
        icon: document.getElementById('tu-confirm-icon'),
        title: document.getElementById('tu-confirm-title'),
        message: document.getElementById('tu-confirm-message'),
        cancel: document.getElementById('tu-confirm-cancel'),
        submit: document.getElementById('tu-confirm-submit'),
        dismiss: document.querySelectorAll('[data-confirm-cancel]'),
    };
}

function iconForVariant(variant) {
    if (variant === 'danger' || variant === 'error') return '!';
    if (variant === 'warning') return '!';
    if (variant === 'success') return '✓';
    return 'i';
}

export function showConfirmModal({
    title = 'Confirm action',
    message = 'Are you sure you want to continue?',
    confirmText = 'Confirm',
    cancelText = 'Cancel',
    variant = 'danger',
    onConfirm = null,
} = {}) {
    const el = modalElements();
    if (!el.root) return Promise.resolve(false);

    const resolvedVariant = resolveVariant(variant);
    el.root.classList.remove('hidden');
    requestAnimationFrame(() => el.root.classList.add('is-open'));
    el.root.setAttribute('aria-hidden', 'false');

    el.title.textContent = title;
    el.message.textContent = message;
    el.cancel.textContent = cancelText;
    el.submit.textContent = confirmText;
    el.icon.textContent = iconForVariant(resolvedVariant);
    el.icon.className = `tu-confirm-icon ${VARIANT_CLASSES[resolvedVariant]}`;
    el.submit.className = `tu-confirm-btn tu-confirm-btn-submit ${VARIANT_CLASSES[resolvedVariant]}`;

    return new Promise((resolve) => {
        const close = (confirmed) => {
            el.root.classList.remove('is-open');
            el.root.setAttribute('aria-hidden', 'true');
            setTimeout(() => el.root.classList.add('hidden'), 180);
            cleanup();
            if (confirmed && typeof onConfirm === 'function') onConfirm();
            resolve(Boolean(confirmed));
        };

        const onCancel = () => close(false);
        const onSubmit = () => close(true);

        const cleanup = () => {
            el.cancel.removeEventListener('click', onCancel);
            el.submit.removeEventListener('click', onSubmit);
            el.dismiss.forEach((node) => node.removeEventListener('click', onCancel));
        };

        el.cancel.addEventListener('click', onCancel);
        el.submit.addEventListener('click', onSubmit);
        el.dismiss.forEach((node) => node.addEventListener('click', onCancel));
    });
}

export function showToast({ message = '', variant = 'info' } = {}) {
    const root = document.getElementById('tu-toast-root');
    if (!root || !message) return;
    const resolvedVariant = resolveVariant(variant);
    const toast = document.createElement('div');
    toast.className = `tu-toast-item ${VARIANT_CLASSES[resolvedVariant]}`;
    toast.textContent = message;
    root.appendChild(toast);
    requestAnimationFrame(() => toast.classList.add('is-open'));
    setTimeout(() => {
        toast.classList.remove('is-open');
        setTimeout(() => toast.remove(), 200);
    }, 2500);
}

function bindDataConfirmHandlers() {
    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.dataset.confirmHandled === '1') return;
        const message = form.dataset.confirm;
        if (!message) return;
        event.preventDefault();
        const confirmed = await showConfirmModal({
            title: form.dataset.confirmTitle || 'Please confirm',
            message,
            confirmText: form.dataset.confirmText || 'Confirm',
            cancelText: form.dataset.cancelText || 'Cancel',
            variant: form.dataset.confirmVariant || 'danger',
        });
        if (confirmed) {
            form.dataset.confirmHandled = '1';
            form.requestSubmit();
            form.dataset.confirmHandled = '0';
        }
    });
}

function dismissFlashElement(node, { afterMs = 3000 } = {}) {
    if (!(node instanceof HTMLElement)) return;
    if (node.dataset.tuFlashBound === '1') return;
    node.dataset.tuFlashBound = '1';

    // Prevent "full-width bar" look for flash messages that live in a flex column
    // (e.g. `.tu-inline-alerts` defaults to `align-items: stretch`).
    node.style.display = node.style.display || 'inline-flex';
    node.style.width = node.style.width || 'fit-content';
    node.style.maxWidth = node.style.maxWidth || '100%';

    const timeoutMs = Number(node.dataset.tuFlashTimeout || afterMs);
    const ms = Number.isFinite(timeoutMs) && timeoutMs > 0 ? timeoutMs : afterMs;

    window.setTimeout(() => {
        if (!node.isConnected) return;

        node.style.transition = 'opacity 220ms ease, transform 220ms ease';
        node.style.opacity = '0';
        node.style.transform = 'translateY(-4px)';

        window.setTimeout(() => node.remove(), 240);
    }, ms);
}

function initAutoDismissFlashAlerts() {
    const candidates = document.querySelectorAll([
        // Explicit opt-in (used by <x-flash-alert />)
        '[data-tu-flash]',

        // Tutora inline alerts used across many pages
        '.tu-alert-success',
        '.tu-alert-error',

        // Some pages use Tailwind palette directly for flash boxes
        'div.bg-emerald-50.border-emerald-200',
        'div.bg-rose-50.border-rose-200',
    ].join(','));

    candidates.forEach((node) => dismissFlashElement(node, { afterMs: 3000 }));
}

export function initAlerts() {
    window.showConfirmModal = showConfirmModal;
    window.showToast = showToast;
    bindDataConfirmHandlers();
    initAutoDismissFlashAlerts();
}
