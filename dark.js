(function () {
    const STORAGE_KEY = 'kinoteka-theme';

    function getPreferredTheme() {
        const stored = localStorage.getItem(STORAGE_KEY);
        if (stored === 'light' || stored === 'dark') return stored;
        return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        updateToggleIcon(theme);
    }

    function updateToggleIcon(theme) {
        document.querySelectorAll('.theme-toggle i').forEach(icon => {
            icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        });
    }

    function toggleTheme() {
        const current = document.documentElement.getAttribute('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        localStorage.setItem(STORAGE_KEY, next);
        applyTheme(next);
    }

    applyTheme(getPreferredTheme());

    document.addEventListener('DOMContentLoaded', () => {
        applyTheme(getPreferredTheme());


        document.querySelectorAll('.nav-menu').forEach(menu => {
            const subscribeItem = menu.querySelector('.btn-subscribe')?.closest('li');
            const li = document.createElement('li');
            li.innerHTML = '<button class="theme-toggle" title="Переключить тему"><i class="fas fa-sun"></i></button>';
            if (subscribeItem) {
                menu.insertBefore(li, subscribeItem);
            } else {
                menu.appendChild(li);
            }
            li.querySelector('.theme-toggle').addEventListener('click', toggleTheme);
        });

        updateToggleIcon(document.documentElement.getAttribute('data-theme'));
    });
})();