import '../css/app.css';

const root = document.documentElement;
const storedTheme = document.documentElement.dataset.theme;
if (storedTheme) root.classList.toggle('dark', storedTheme === 'dark');

for (const button of document.querySelectorAll('[data-theme-toggle]')) {
    button.addEventListener('click', () => {
        const isDark = root.classList.toggle('dark');
        root.dataset.theme = isDark ? 'dark' : 'light';
        try { localStorage.setItem('store-theme', root.dataset.theme); } catch {}
        button.setAttribute('aria-label', isDark ? 'Açık temaya geç' : 'Koyu temaya geç');
    });
}

import './tom-select.js';
import './toasts.js';
import './confirm.js';
