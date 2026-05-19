import 'bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('themeToggle');
    toggle?.addEventListener('click', () => {
        const html = document.documentElement;
        const theme = html.getAttribute('data-bs-theme');
        html.setAttribute('data-bs-theme', theme === 'dark' ? 'light' : 'dark');
    });
});