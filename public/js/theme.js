// Light and dark theme. The button in the header switches between them,
// and the choice is remembered in this browser.
const root = document.documentElement;

// This part runs at once, before the page is drawn.
// The saved choice wins; without one the setting of the device decides.
let savedTheme = null;

try {
    savedTheme = localStorage.getItem('theme');
} catch (error) {
    // Storage can be blocked; the device setting is used then.
}

root.dataset.theme = savedTheme ?? (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

// The button exists only after the page has been read.
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-theme-toggle]');

    // The label names the theme that a click will switch to.
    const showLabel = () => {
        toggle.textContent = root.dataset.theme === 'dark' ? 'Light theme' : 'Dark theme';
    };

    toggle.addEventListener('click', () => {
        root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';

        try {
            localStorage.setItem('theme', root.dataset.theme);
        } catch (error) {
            // Storage can be blocked; the theme then lasts until the next page.
        }

        showLabel();
    });

    showLabel();
    toggle.hidden = false;
});
