// Theme Toggle Functionality
document.addEventListener('DOMContentLoaded', function () {
    // Get theme from localStorage or default to light
    const currentTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', currentTheme);

    // Update theme icon
    updateThemeIcon(currentTheme);
    updateFavicon(currentTheme);

    // Theme toggle button
    const themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            const theme = document.documentElement.getAttribute('data-theme');
            const newTheme = theme === 'light' ? 'dark' : 'light';

            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
            updateFavicon(newTheme);

            // Show translated alert after a short delay to ensure i18n is loaded
            setTimeout(() => {
                if (window.i18n && window.i18n.showAlert) {
                    window.i18n.showAlert(window.i18n.t('alerts.themeChanged'), 'success');
                }
            }, 100);
        });
    }

    // Sidebar toggle
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');

    if (sidebarToggle && sidebar && mainContent) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');

            // Save state to localStorage
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        });

        // Restore sidebar state
        const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (sidebarCollapsed) {
            sidebar.classList.add('collapsed');
            mainContent.classList.add('expanded');
        }
    }

    // Mobile sidebar toggle
    const mobileSidebarToggle = document.getElementById('mobile-sidebar-toggle');
    if (mobileSidebarToggle && sidebar) {
        mobileSidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function (event) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !mobileSidebarToggle.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    }
});

function updateThemeIcon(theme) {
    const themeIcon = document.getElementById('theme-icon');
    if (themeIcon) {
        // Using the same icon for both themes as requested previously, but keeping the function structure
        // in case different icons are needed later.
        themeIcon.className = 'bi bi-brightness-high-fill';
    }
}

function updateFavicon(theme) {
    const favicon = document.getElementById('favicon');
    if (favicon) {
        // Switch between dark and light logo for favicon
        // Note: Assuming these images exist in public/images/
        const isDark = theme === 'dark';
        // Using logo-dark.png for dark theme and logo-light.png for light theme
        // Adjust paths if you have specific favicon files (e.g., favicon-dark.png)
        favicon.href = isDark ? '/images/logo-dark.png' : '/images/logo-light.png';
    }
}
