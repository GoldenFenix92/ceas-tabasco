// Language Management System
class LanguageManager {
    constructor() {
        this.currentLang = localStorage.getItem('language') || 'es';
        this.translations = {};
        this.isLoaded = false;
        this.loadTranslations();
    }

    async loadTranslations() {
        try {
            const response = await fetch('/translations.json');

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            this.translations = await response.json();
            this.isLoaded = true;

            // Apply translations immediately after loading
            this.applyTranslations();
        } catch (error) {
            console.error('[i18n] Error loading translations:', error);
        }
    }

    setLanguage(lang) {
        if (this.translations[lang]) {
            this.currentLang = lang;
            localStorage.setItem('language', lang);
            this.applyTranslations();

            // Show translated alert
            this.showAlert(this.t('alerts.languageChanged'));

            // Dispatch event for other components
            window.dispatchEvent(new CustomEvent('languageChanged', { detail: { lang } }));
        }
    }

    t(key) {
        const keys = key.split('.');
        let value = this.translations[this.currentLang];

        for (const k of keys) {
            value = value?.[k];
        }

        return value || key;
    }

    applyTranslations() {
        if (!this.isLoaded) {
            setTimeout(() => this.applyTranslations(), 100);
            return;
        }

        // Translate elements with data-i18n
        document.querySelectorAll('[data-i18n]').forEach(element => {
            const key = element.getAttribute('data-i18n');
            const translation = this.t(key);

            if (element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
                element.placeholder = translation;
            } else {
                element.textContent = translation;
            }
        });

        // Translate placeholders with data-i18n-placeholder
        document.querySelectorAll('[data-i18n-placeholder]').forEach(element => {
            const key = element.getAttribute('data-i18n-placeholder');
            const translation = this.t(key);
            element.placeholder = translation;
        });

        // Translate titles with data-i18n-title
        document.querySelectorAll('[data-i18n-title]').forEach(element => {
            const key = element.getAttribute('data-i18n-title');
            const translation = this.t(key);
            element.title = translation;
        });

        // Update language toggle button
        this.updateLanguageButton();
    }

    updateLanguageButton() {
        const langButton = document.getElementById('language-toggle');
        if (langButton) {
            const langText = langButton.querySelector('.lang-text');
            const langFlag = langButton.querySelector('.lang-flag');

            const targetLang = this.currentLang === 'es' ? 'en' : 'es';

            if (langText) {
                langText.textContent = this.t('button.' + (targetLang === 'es' ? 'spanish' : 'english'));
            }

            if (langFlag) {
                langFlag.innerHTML = targetLang === 'es'
                    ? '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 12" width="18" height="12"><rect width="6" height="12" fill="#006847"/><rect x="6" width="6" height="12" fill="#fff"/><rect x="12" width="6" height="12" fill="#ce1126"/></svg>'
                    : '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 12" width="18" height="12"><rect y="0" width="18" height="0.923" fill="#b22234"/><rect y="1.846" width="18" height="0.923" fill="#b22234"/><rect y="3.692" width="18" height="0.923" fill="#b22234"/><rect y="5.538" width="18" height="0.923" fill="#b22234"/><rect y="7.385" width="18" height="0.923" fill="#b22234"/><rect y="9.231" width="18" height="0.923" fill="#b22234"/><rect y="11.077" width="18" height="0.923" fill="#b22234"/><rect width="7.2" height="6.462" fill="#3b3b6d"/></svg>';
            }
        }
    }

    showAlert(message, type = 'success') {
        // Create or get alert container
        let alertContainer = document.getElementById('app-alerts');
        if (!alertContainer) {
            alertContainer = document.createElement('div');
            alertContainer.id = 'app-alerts';
            alertContainer.style.cssText = 'position:fixed;top:20px;left:50%;transform:translateX(-50%);z-index:9999;min-width:400px;max-width:600px';
            document.body.appendChild(alertContainer);
        }

        // Create alert element
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} alert-dismissible fade show`;
        alert.style.cssText = 'margin-bottom:10px;box-shadow:0 4px 12px rgba(0,0,0,0.15)';
        alert.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        alertContainer.appendChild(alert);

        // Auto remove after 3 seconds
        setTimeout(() => {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 300);
        }, 3000);
    }

    getCurrentLanguage() {
        return this.currentLang;
    }
}

// Initialize language manager
const i18n = new LanguageManager();

// Apply translations when DOM is ready
document.addEventListener('DOMContentLoaded', function () {
    // Apply translations after a short delay to ensure DOM is fully ready
    setTimeout(() => {
        i18n.applyTranslations();
    }, 300);

    // Language toggle functionality
    const languageToggle = document.getElementById('language-toggle');

    if (languageToggle) {
        languageToggle.addEventListener('click', function () {
            const currentLang = i18n.getCurrentLanguage();
            const newLang = currentLang === 'es' ? 'en' : 'es';
            i18n.setLanguage(newLang);
        });
    }
});

// Also apply on window load (backup)
window.addEventListener('load', function () {
    setTimeout(() => {
        i18n.applyTranslations();
    }, 500);
});

// Export for use in other scripts
window.i18n = i18n;
