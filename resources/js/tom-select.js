import TomSelect from 'tom-select';
import 'tom-select/dist/css/tom-select.css';
import '../css/tom-select.css';

const defaults = {
    create: false,
    persist: false,
    allowEmptyOption: false,
    diacritics: true,
    maxOptions: null,
    hideSelected: false,
    openOnFocus: true,
    dropdownParent: 'body',
    plugins: {
        remove_button: {
            title: 'Kaldır',
            label: '×',
        },
    },
    render: {
        no_results: () => '<div class="no-results">Sonuç bulunamadı</div>',
    },
};

class NexoraTomSelect extends TomSelect {
    constructor(input, settings = {}) {
        const element = resolveElement(input);
        const multiple = isMultiple(element, settings);
        const searchAsYouType = settings.searchAsYouType === true;
        const userSettings = { ...settings };

        delete userSettings.searchAsYouType;

        super(input, {
            ...defaults,
            closeAfterSelect: ! multiple,
            plugins: multiple ? defaults.plugins : [],
            ...(searchAsYouType ? { openOnFocus: false } : {}),
            ...userSettings,
            render: {
                ...defaults.render,
                ...(settings.render ?? {}),
            },
        });

        this.searchAsYouType = searchAsYouType;
    }

    refreshOptions(triggerDropdown = true) {
        if (this.searchAsYouType && this.inputValue().trim() === '') {
            this.close(false);
            this.hasOptions = false;

            return;
        }

        super.refreshOptions(triggerDropdown);
    }
}

function resolveElement(input) {
    if (typeof input === 'string') {
        return document.querySelector(input);
    }

    if (input instanceof HTMLElement) {
        return input;
    }

    return null;
}

function isMultiple(element, settings) {
    if (Object.prototype.hasOwnProperty.call(settings, 'maxItems')) {
        return settings.maxItems !== 1;
    }

    if (settings.mode === 'multi') {
        return true;
    }

    return element instanceof HTMLSelectElement && element.multiple;
}

function readSettings(element) {
    const raw = element.getAttribute('data-tom-select');

    if (! raw || raw.trim() === '') {
        return {};
    }

    try {
        const parsed = JSON.parse(raw);

        return parsed && typeof parsed === 'object' ? parsed : {};
    } catch {
        return {};
    }
}

function boot() {
    document.querySelectorAll('[data-tom-select]').forEach((element) => {
        if (element.tomselect) {
            return;
        }

        new NexoraTomSelect(element, readSettings(element));
    });
}

window.TomSelect = NexoraTomSelect;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
