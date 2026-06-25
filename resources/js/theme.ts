function updateThemeIcon(theme: string): void {
    const themeIcon = document.getElementById('theme-icon');
    if (themeIcon) {
        themeIcon.className = 'bi bi-brightness-high-fill';
    }
}

function updateFavicon(theme: string): void {
    const favicon = document.getElementById('favicon') as HTMLLinkElement | null;
    if (favicon) {
        const isDark = theme === 'dark';
        favicon.href = isDark ? '/images/logo-dark.png' : '/images/logo-light.png';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const currentTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', currentTheme);

    updateThemeIcon(currentTheme);
    updateFavicon(currentTheme);

    const themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const theme = document.documentElement.getAttribute('data-theme');
            const newTheme = theme === 'light' ? 'dark' : 'light';

            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
            updateFavicon(newTheme);

            setTimeout(() => {
                const i18n = (window as unknown as { i18n?: { showAlert: (msg: string, type: string) => void } }).i18n;
                if (i18n?.showAlert) {
                    i18n.showAlert('Theme changed', 'success');
                }
            }, 100);
        });
    }

    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');

    if (sidebarToggle && sidebar && mainContent) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');

            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebarCollapsed', String(isCollapsed));
        });

        const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (sidebarCollapsed) {
            sidebar.classList.add('collapsed');
            mainContent.classList.add('expanded');
        }
    }

    const mobileSidebarToggle = document.getElementById('mobile-sidebar-toggle');
    if (mobileSidebarToggle && sidebar) {
        mobileSidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });

        document.addEventListener('click', (event) => {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target as Node) && !mobileSidebarToggle.contains(event.target as Node)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    }
});
