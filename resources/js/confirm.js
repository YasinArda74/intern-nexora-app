let pendingForm = null;
let returnFocus = null;

function modal() {
    return document.querySelector('[data-confirm-modal]');
}

function open(form) {
    const dialog = modal();

    if (! dialog) {
        form.submit();

        return;
    }

    pendingForm = form;
    returnFocus = document.activeElement instanceof HTMLElement ? document.activeElement : null;

    dialog.querySelector('[data-confirm-title]').textContent = form.getAttribute('data-confirm-title') || 'Emin misiniz?';
    dialog.querySelector('[data-confirm-message]').textContent = form.getAttribute('data-confirm') || 'Bu işlemi yapmak istediğinize emin misiniz?';
    dialog.querySelector('[data-confirm-accept]').textContent = form.getAttribute('data-confirm-accept') || 'Onayla';

    dialog.hidden = false;
    document.body.classList.add('overflow-hidden');
    dialog.querySelector('button[data-confirm-dismiss]').focus();
}

function close() {
    const dialog = modal();

    if (! dialog || dialog.hidden) {
        return;
    }

    dialog.hidden = true;
    document.body.classList.remove('overflow-hidden');
    pendingForm = null;
    returnFocus?.focus();
    returnFocus = null;
}

function accept() {
    const form = pendingForm;

    close();

    if (form) {
        form.submit();
    }
}

function boot() {
    const dialog = modal();

    if (! dialog) {
        return;
    }

    dialog.addEventListener('click', (event) => {
        if (event.target.closest('[data-confirm-accept]')) {
            accept();

            return;
        }

        if (event.target.closest('[data-confirm-dismiss]')) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (dialog.hidden) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            close();

            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const items = [...dialog.querySelectorAll('button')];
        const first = items[0];
        const last = items[items.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (! event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (! (form instanceof HTMLFormElement) || ! form.hasAttribute('data-confirm')) {
            return;
        }

        event.preventDefault();
        open(form);
    }, true);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
