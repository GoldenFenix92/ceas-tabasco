interface Translations {
    [lang: string]: {
        [key: string]: unknown;
    };
}

interface AlertContainer extends HTMLElement {
    // Extension for our custom alert container
}

interface Window {
    i18n: LanguageManager;
}

class LanguageManager {
    private currentLang: string;
    private translations: Translations = {};
    private isLoaded = false;

    constructor() {
        this.currentLang = localStorage.getItem('language') || 'es';
        this.loadTranslations();
    }

    async loadTranslations(): Promise<void> {
        try {
            const response = await fetch('/translations.json');

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            this.translations = await response.json() as Translations;
            this.isLoaded = true;
            this.applyTranslations();
        } catch (error) {
            console.error('[i18n] Error loading translations:', error);
        }
    }

    setLanguage(lang: string): void {
        if (this.translations[lang]) {
            this.currentLang = lang;
            localStorage.setItem('language', lang);
            this.applyTranslations();
            this.showAlert(this.t('alerts.languageChanged'));
            window.dispatchEvent(new CustomEvent('languageChanged', { detail: { lang } }));
        }
    }

    t(key: string): string {
        const keys = key.split('.');
        let value: unknown = this.translations[this.currentLang];

        for (const k of keys) {
            if (value && typeof value === 'object' && k in value) {
                value = (value as Record<string, unknown>)[k];
            } else {
                return key;
            }
        }

        return typeof value === 'string' ? value : key;
    }

    applyTranslations(): void {
        if (!this.isLoaded) {
            setTimeout(() => this.applyTranslations(), 100);
            return;
        }

        document.querySelectorAll<HTMLElement>('[data-i18n]').forEach(element => {
            const key = element.getAttribute('data-i18n');
            if (!key) return;
            const translation = this.t(key);

            if (element instanceof HTMLInputElement || element instanceof HTMLTextAreaElement) {
                element.placeholder = translation;
            } else {
                element.textContent = translation;
            }
        });

        document.querySelectorAll<HTMLElement>('[data-i18n-placeholder]').forEach(element => {
            const key = element.getAttribute('data-i18n-placeholder');
            if (!key) return;
            element.setAttribute('placeholder', this.t(key));
        });

        document.querySelectorAll<HTMLElement>('[data-i18n-title]').forEach(element => {
            const key = element.getAttribute('data-i18n-title');
            if (!key) return;
            element.setAttribute('title', this.t(key));
        });

        this.updateLanguageButton();
    }

    updateLanguageButton(): void {
        const langButton = document.getElementById('language-toggle');
        if (!langButton) return;

        const langText = langButton.querySelector<HTMLElement>('.lang-text');
        const langFlag = langButton.querySelector<HTMLElement>('.lang-flag');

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

    showAlert(message: string, type: string = 'success'): void {
        let alertContainer = document.getElementById('app-alerts');

        if (!alertContainer) {
            alertContainer = document.createElement('div');
            alertContainer.id = 'app-alerts';
            alertContainer.style.cssText = 'position:fixed;top:20px;left:50%;transform:translateX(-50%);z-index:9999;min-width:400px;max-width:600px';
            document.body.appendChild(alertContainer);
        }

        const alert = document.createElement('div');
        alert.className = `alert alert-${type} alert-dismissible fade show`;
        alert.style.cssText = 'margin-bottom:10px;box-shadow:0 4px 12px rgba(0,0,0,0.15)';
        alert.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        alertContainer.appendChild(alert);

        setTimeout(() => {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 300);
        }, 3000);
    }

    getCurrentLanguage(): string {
        return this.currentLang;
    }
}

const i18n = new LanguageManager();
window.i18n = i18n;

document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        i18n.applyTranslations();
    }, 300);

    const languageToggle = document.getElementById('language-toggle');
    if (languageToggle) {
        languageToggle.addEventListener('click', () => {
            const currentLang = i18n.getCurrentLanguage();
            const newLang = currentLang === 'es' ? 'en' : 'es';
            i18n.setLanguage(newLang);
        });
    }
});

window.addEventListener('load', () => {
    setTimeout(() => {
        i18n.applyTranslations();
    }, 500);
});
