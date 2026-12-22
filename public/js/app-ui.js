(function () {
    const THEME_KEY = 'sim_ruang_theme';
    const SIDEBAR_KEY = 'sim_ruang_sidebar_mode';

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-bs-theme', theme);
        localStorage.setItem(THEME_KEY, theme);
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            const icon = btn.querySelector('i');
            const label = btn.querySelector('.theme-label');
            if (icon) {
                icon.className = theme === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars-fill';
            }
            if (label) {
                label.textContent = theme === 'dark' ? 'Light Mode' : 'Dark Mode';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const savedTheme = localStorage.getItem(THEME_KEY) || 'light';
        applyTheme(savedTheme);

        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const current = document.documentElement.getAttribute('data-bs-theme') || 'light';
                applyTheme(current === 'dark' ? 'light' : 'dark');
            });
        });

        // Sidebar collapse mode: 'full' (icon + nama menu) or 'icon-only' (hanya ikon)
        const adminShell = document.getElementById('adminShell');
        if (adminShell) {
            const savedSidebar = localStorage.getItem(SIDEBAR_KEY) || 'full';
            if (savedSidebar === 'icon-only') {
                adminShell.classList.add('sidebar-icon-only');
            }

            document.querySelectorAll('[data-sidebar-mode-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const isIconOnly = adminShell.classList.toggle('sidebar-icon-only');
                    localStorage.setItem(SIDEBAR_KEY, isIconOnly ? 'icon-only' : 'full');
                    updateSidebarModeButtons(isIconOnly);
                });
            });

            updateSidebarModeButtons(adminShell.classList.contains('sidebar-icon-only'));

            // Mobile drawer toggle
            document.querySelectorAll('[data-mobile-sidebar-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    adminShell.classList.toggle('mobile-sidebar-open');
                });
            });
        }

        // Move all Bootstrap modals directly under <body> so no parent container/stacking context blocks inputs
        document.querySelectorAll('.modal').forEach(function (modalEl) {
            if (modalEl.parentElement !== document.body) {
                document.body.appendChild(modalEl);
            }
        });

        // Auto-show Bootstrap toasts
        if (window.bootstrap) {
            document.querySelectorAll('.toast.auto-show').forEach(function (el) {
                const t = new window.bootstrap.Toast(el, { delay: 5000 });
                t.show();
            });
        }
    });

    function updateSidebarModeButtons(isIconOnly) {
        document.querySelectorAll('[data-sidebar-mode-toggle]').forEach(function (btn) {
            const text = btn.querySelector('.sidebar-toggle-text');
            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = isIconOnly ? 'bi bi-layout-sidebar-inset' : 'bi bi-arrows-angle-contract';
            }
            if (text) {
                text.textContent = isIconOnly ? 'Ikon + Nama Menu' : 'Hanya Ikon';
            }
        });
    }
})();
