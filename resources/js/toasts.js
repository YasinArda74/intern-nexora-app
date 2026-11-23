const DURATION = 5000;

const TYPES = {
    success: {
        icon: 'fa-circle-check',
        role: 'status',
    },
    error: {
        icon: 'fa-circle-exclamation',
        role: 'alert',
    },
    warning: {
        icon: 'fa-triangle-exclamation',
        role: 'alert',
    },
};

function region() {
    let element = document.querySelector('[data-toast-region]');

    if (! element) {
        element = document.createElement('div');
        element.className = 'toast-region';
        element.dataset.toastRegion = '';
        document.body.append(element);
    }

    return element;
}

function normalizeType(type) {
    return Object.hasOwn(TYPES, type) ? type : 'success';
}

function show(message, type = 'success') {
    if (typeof message !== 'string' || message.trim() === '') {
        return;
    }

    const kind = normalizeType(type);
    const toast = document.createElement('article');
    const icon = document.createElement('i');
    const text = document.createElement('p');
    const closeButton = document.createElement('button');
    const closeIcon = document.createElement('i');
    const timer = document.createElement('span');

    toast.className = `toast toast-${kind}`;
    toast.setAttribute('role', TYPES[kind].role);

    icon.className = `toast-icon fa-solid ${TYPES[kind].icon}`;
    icon.setAttribute('aria-hidden', 'true');

    text.textContent = message;

    closeButton.type = 'button';
    closeButton.className = 'toast-close';
    closeButton.setAttribute('aria-label', 'Kapat');
    closeIcon.className = 'fa-solid fa-xmark';
    closeIcon.setAttribute('aria-hidden', 'true');
    closeButton.append(closeIcon);

    timer.className = 'toast-timer';
    timer.style.animationDuration = `${DURATION}ms`;

    toast.append(icon, text, closeButton, timer);
    region().append(toast);

    let remaining = DURATION;
    let startedAt = Date.now();
    let hideTimer = window.setTimeout(close, DURATION);
    let closed = false;

    function close() {
        if (closed) {
            return;
        }

        closed = true;
        window.clearTimeout(hideTimer);
        toast.classList.add('is-leaving');

        window.setTimeout(() => {
            toast.remove();
        }, 180);
    }

    closeButton.addEventListener('click', close);

    toast.addEventListener('mouseenter', () => {
        window.clearTimeout(hideTimer);
        remaining -= Date.now() - startedAt;
        timer.style.animationPlayState = 'paused';
    });

    toast.addEventListener('mouseleave', () => {
        if (closed) {
            return;
        }

        startedAt = Date.now();
        timer.style.animationPlayState = 'running';
        hideTimer = window.setTimeout(close, Math.max(remaining, 0));
    });
}

function boot() {
    const source = document.getElementById('toast-flashes');

    if (! source) {
        return;
    }

    let items = [];

    try {
        items = JSON.parse(source.textContent || '[]');
    } catch {
        items = [];
    }

    if (! Array.isArray(items)) {
        return;
    }

    items.forEach((item, index) => {
        if (! item || typeof item.message !== 'string') {
            return;
        }

        window.setTimeout(() => {
            show(item.message, item.type);
        }, index * 80);
    });
}

window.toast = show;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
