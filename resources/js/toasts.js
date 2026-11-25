const DURATION = 5000;

/*
 * Tailwind classes for each toast type. They are written out in full so Tailwind can find them.
 */
const TYPES = {
    success: {
        icon: 'fa-circle-check',
        role: 'status',
        border: 'border-forest/25',
        accent: 'text-forest',
        timer: 'bg-forest',
    },
    error: {
        icon: 'fa-circle-exclamation',
        role: 'alert',
        border: 'border-danger/25',
        accent: 'text-danger',
        timer: 'bg-danger',
    },
    warning: {
        icon: 'fa-triangle-exclamation',
        role: 'alert',
        border: 'border-clay/30',
        accent: 'text-clay',
        timer: 'bg-clay',
    },
};

const REGION_CLASSES = 'pointer-events-none fixed inset-x-3 top-3 z-80 flex flex-col gap-2.5 sm:inset-x-auto sm:top-5 sm:right-5 sm:w-105';
const TOAST_CLASSES = 'pointer-events-auto relative grid grid-cols-[auto_1fr_auto] items-start gap-2.5 overflow-hidden rounded-[14px] border bg-surface px-3.5 pt-3.5 pb-4 text-base leading-snug text-foreground shadow-[0_16px_36px] shadow-ink/12 animate-toast-in motion-reduce:animate-none';

function region() {
    let element = document.querySelector('[data-toast-region]');

    if (! element) {
        element = document.createElement('div');
        element.className = REGION_CLASSES;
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

    toast.className = `${TOAST_CLASSES} ${TYPES[kind].border}`;
    toast.setAttribute('role', TYPES[kind].role);

    icon.className = `mt-0.5 text-lg fa-solid ${TYPES[kind].icon} ${TYPES[kind].accent}`;
    icon.setAttribute('aria-hidden', 'true');

    text.textContent = message;

    closeButton.type = 'button';
    closeButton.className = 'inline-flex size-6 cursor-pointer items-center justify-center rounded-full text-muted hover:bg-sage hover:text-foreground';
    closeButton.setAttribute('aria-label', document.documentElement.lang === 'en' ? 'Close' : 'Kapat');
    closeIcon.className = 'fa-solid fa-xmark';
    closeIcon.setAttribute('aria-hidden', 'true');
    closeButton.append(closeIcon);

    timer.className = `absolute inset-x-0 bottom-0 h-0.5 origin-left animate-toast-timer motion-reduce:animate-none ${TYPES[kind].timer}`;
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
        toast.classList.replace('animate-toast-in', 'animate-toast-out');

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
