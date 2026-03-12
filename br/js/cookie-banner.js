// Banner de Cookies para Numeragic
// Gestão de consentimento de cookies seguindo melhores práticas

class NumeragicCookieBanner {
    constructor() {
        this.cookieName = 'numeragic_cookie_consent';
        this.cookieExpiry = 365; // dias
        this.init();
    }

    init() {
        // Só mostrar banner se não há consentimento prévio
        if (!this.hasConsent()) {
            this.createBanner();
            this.showBanner();
        } else {
            // Se já há consentimento, carregar scripts de terceiros
            this.loadThirdPartyScripts();
        }
    }

    hasConsent() {
        const consent = this.getCookie(this.cookieName);
        return consent === 'accepted' || consent === 'customized';
    }

    createBanner() {
        const banner = document.createElement('div');
        banner.id = 'cookie-banner';
        banner.className = 'cookie-banner';
        banner.innerHTML = `
            <div class="cookie-banner-content">
                <div class="cookie-banner-text">
                    <h3>🍪 Uso de Cookies</h3>
                    <p>Utilizamos cookies próprios e de terceiros (Google Analytics e Google AdSense) para analisar o uso do site e mostrar publicidade personalizada. Você pode aceitar todos, apenas os essenciais, ou personalizar suas preferências.</p>
                </div>
                <div class="cookie-banner-buttons">
                    <button id="cookie-accept-all" class="cookie-btn cookie-btn-primary">
                        ✓ Aceitar Tudo
                    </button>
                    <button id="cookie-customize" class="cookie-btn cookie-btn-secondary">
                        ⚙️ Personalizar
                    </button>
                    <button id="cookie-reject" class="cookie-btn cookie-btn-minimal">
                        Apenas Necessários
                    </button>
                    <a href="/br/politica-cookies" class="cookie-link" target="_blank">
                        Mais informações
                    </a>
                </div>
            </div>
        `;

        document.body.appendChild(banner);
        this.attachEventListeners();
    }

    createModal() {
        const modal = document.createElement('div');
        modal.id = 'cookie-modal';
        modal.className = 'cookie-modal';
        modal.innerHTML = `
            <div class="cookie-modal-backdrop"></div>
            <div class="cookie-modal-content">
                <div class="cookie-modal-header">
                    <h3>🍪 Configuração de Cookies</h3>
                    <button id="cookie-modal-close" class="cookie-modal-close">×</button>
                </div>
                <div class="cookie-modal-body">
                    <p>Personalize quais cookies deseja aceitar. Você pode alterar suas preferências a qualquer momento.</p>
                    
                    <div class="cookie-category">
                        <div class="cookie-category-header">
                            <label class="cookie-toggle">
                                <input type="checkbox" id="essential-cookies" checked disabled>
                                <span class="cookie-toggle-slider"></span>
                            </label>
                            <span class="cookie-category-title">Cookies Essenciais</span>
                            <span class="cookie-required">Obrigatório</span>
                        </div>
                        <p class="cookie-category-description">
                            Necessários para o funcionamento básico do site. Incluem navegação, segurança e funcionalidades fundamentais.
                        </p>
                    </div>

                    <div class="cookie-category">
                        <div class="cookie-category-header">
                            <label class="cookie-toggle">
                                <input type="checkbox" id="analytics-cookies">
                                <span class="cookie-toggle-slider"></span>
                            </label>
                            <span class="cookie-category-title">Cookies Analíticos</span>
                            <span class="cookie-optional">Opcional</span>
                        </div>
                        <p class="cookie-category-description">
                            Nos ajudam a entender como os visitantes interagem com o site, coletando informações de forma anônima. Inclui Google Analytics.
                        </p>
                    </div>

                    <div class="cookie-category">
                        <div class="cookie-category-header">
                            <label class="cookie-toggle">
                                <input type="checkbox" id="advertising-cookies">
                                <span class="cookie-toggle-slider"></span>
                            </label>
                            <span class="cookie-category-title">Cookies Publicitários</span>
                            <span class="cookie-optional">Opcional</span>
                        </div>
                        <p class="cookie-category-description">
                            Usados para mostrar anúncios relevantes aos seus interesses e medir a eficácia das campanhas publicitárias. Inclui Google AdSense.
                        </p>
                    </div>
                </div>
                <div class="cookie-modal-footer">
                    <button id="cookie-save-preferences" class="cookie-btn cookie-btn-primary">
                        💾 Salvar Preferências
                    </button>
                    <button id="cookie-accept-all-modal" class="cookie-btn cookie-btn-secondary">
                        ✓ Aceitar Tudo
                    </button>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
        this.attachModalEventListeners();
    }

    attachEventListeners() {
        document.getElementById('cookie-accept-all').addEventListener('click', () => {
            this.acceptAllCookies();
        });

        document.getElementById('cookie-customize').addEventListener('click', () => {
            this.showCustomizationModal();
        });

        document.getElementById('cookie-reject').addEventListener('click', () => {
            this.acceptOnlyEssential();
        });
    }

    attachModalEventListeners() {
        document.getElementById('cookie-modal-close').addEventListener('click', () => {
            this.hideModal();
        });

        document.getElementById('cookie-save-preferences').addEventListener('click', () => {
            this.saveCustomPreferences();
        });

        document.getElementById('cookie-accept-all-modal').addEventListener('click', () => {
            this.acceptAllCookies();
            this.hideModal();
        });

        // Fechar modal ao clicar no backdrop
        document.querySelector('.cookie-modal-backdrop').addEventListener('click', () => {
            this.hideModal();
        });
    }

    showBanner() {
        const banner = document.getElementById('cookie-banner');
        if (banner) {
            setTimeout(() => {
                banner.classList.add('show');
            }, 1000); // Mostrar após 1 segundo
        }
    }

    hideBanner() {
        const banner = document.getElementById('cookie-banner');
        if (banner) {
            banner.classList.add('hide');
            setTimeout(() => {
                banner.remove();
            }, 300);
        }
    }

    showCustomizationModal() {
        this.createModal();
        const modal = document.getElementById('cookie-modal');
        if (modal) {
            setTimeout(() => {
                modal.classList.add('show');
            }, 50);
        }
    }

    hideModal() {
        const modal = document.getElementById('cookie-modal');
        if (modal) {
            modal.classList.add('hide');
            setTimeout(() => {
                modal.remove();
            }, 300);
        }
    }

    acceptAllCookies() {
        this.setCookie(this.cookieName, 'accepted', this.cookieExpiry);
        this.loadThirdPartyScripts();
        this.hideBanner();
        this.showToast('Todas as configurações de cookies foram salvas com sucesso! ✅');
    }

    acceptOnlyEssential() {
        this.setCookie(this.cookieName, 'essential_only', this.cookieExpiry);
        this.hideBanner();
        this.showToast('Preferências de cookies salvas. Apenas cookies essenciais serão utilizados. ⚡');
    }

    saveCustomPreferences() {
        const analytics = document.getElementById('analytics-cookies').checked;
        const advertising = document.getElementById('advertising-cookies').checked;
        
        const preferences = {
            essential: true,
            analytics: analytics,
            advertising: advertising
        };
        
        this.setCookie(this.cookieName, 'customized', this.cookieExpiry);
        this.setCookie('numeragic_cookie_preferences', JSON.stringify(preferences), this.cookieExpiry);
        
        if (analytics || advertising) {
            this.loadThirdPartyScripts();
        }
        
        this.hideModal();
        this.hideBanner();
        this.showToast('Suas preferências de cookies foram salvas com sucesso! ⚙️');
    }

    loadThirdPartyScripts() {
        // Carregar Google Analytics se permitido
        if (this.isAnalyticsAllowed()) {
            // GA já está carregado no header, apenas garantir que está ativo
            if (typeof gtag !== 'undefined') {
                gtag('consent', 'update', {
                    'analytics_storage': 'granted'
                });
            }
        }

        // Carregar scripts de publicidade se permitido
        if (this.isAdvertisingAllowed()) {
            if (typeof gtag !== 'undefined') {
                gtag('consent', 'update', {
                    'ad_storage': 'granted'
                });
            }
        }
    }

    isAnalyticsAllowed() {
        const consent = this.getCookie(this.cookieName);
        if (consent === 'accepted') return true;
        if (consent === 'customized') {
            const preferences = this.getCookie('numeragic_cookie_preferences');
            if (preferences) {
                const parsed = JSON.parse(preferences);
                return parsed.analytics;
            }
        }
        return false;
    }

    isAdvertisingAllowed() {
        const consent = this.getCookie(this.cookieName);
        if (consent === 'accepted') return true;
        if (consent === 'customized') {
            const preferences = this.getCookie('numeragic_cookie_preferences');
            if (preferences) {
                const parsed = JSON.parse(preferences);
                return parsed.advertising;
            }
        }
        return false;
    }

    showToast(message) {
        const toast = document.createElement('div');
        toast.className = 'cookie-toast';
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('show');
        }, 100);

        setTimeout(() => {
            toast.classList.add('hide');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }, 3000);
    }

    setCookie(name, value, days) {
        const expires = new Date();
        expires.setTime(expires.getTime() + (days * 24 * 60 * 60 * 1000));
        document.cookie = `${name}=${value}; expires=${expires.toUTCString()}; path=/; SameSite=Lax`;
    }

    getCookie(name) {
        const nameEQ = name + "=";
        const ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    deleteCookie(name) {
        document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
    }

    // Método público para abrir configurações de qualquer parte do site
    static openSettings() {
        const instance = new NumeragicCookieBanner();
        instance.showCustomizationModal();
    }
}

// Estilos CSS para o banner de cookies
const cookieStyles = `
<style>
.cookie-banner {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    box-shadow: 0 -5px 25px rgba(0,0,0,0.3);
    z-index: 10000;
    transform: translateY(100%);
    transition: transform 0.3s ease;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.cookie-banner.show {
    transform: translateY(0);
}

.cookie-banner.hide {
    transform: translateY(100%);
}

.cookie-banner-content {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.cookie-banner-text {
    flex: 1;
    min-width: 300px;
}

.cookie-banner-text h3 {
    margin: 0 0 10px 0;
    font-size: 1.2em;
    font-weight: 600;
}

.cookie-banner-text p {
    margin: 0;
    font-size: 0.95em;
    line-height: 1.4;
    opacity: 0.95;
}

.cookie-banner-buttons {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
}

.cookie-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-weight: 600;
    font-size: 0.9em;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.cookie-btn-primary {
    background: white;
    color: #667eea;
}

.cookie-btn-primary:hover {
    background: #f0f0f0;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.cookie-btn-secondary {
    background: rgba(255,255,255,0.2);
    color: white;
    border: 2px solid white;
}

.cookie-btn-secondary:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-2px);
}

.cookie-btn-minimal {
    background: transparent;
    color: white;
    border: 1px solid rgba(255,255,255,0.5);
    font-size: 0.85em;
}

.cookie-btn-minimal:hover {
    background: rgba(255,255,255,0.1);
    border-color: white;
}

.cookie-link {
    color: white;
    text-decoration: underline;
    font-size: 0.85em;
    opacity: 0.9;
    margin-left: 5px;
}

.cookie-link:hover {
    opacity: 1;
    color: white;
}

/* Modal Styles */
.cookie-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 10001;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.cookie-modal.show {
    opacity: 1;
    visibility: visible;
}

.cookie-modal.hide {
    opacity: 0;
    visibility: hidden;
}

.cookie-modal-backdrop {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(3px);
}

.cookie-modal-content {
    position: relative;
    background: white;
    border-radius: 15px;
    max-width: 600px;
    margin: 50px auto;
    max-height: 80vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}

.cookie-modal-header {
    padding: 25px 30px 20px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.cookie-modal-header h3 {
    margin: 0;
    color: #2d3748;
    font-size: 1.3em;
    font-weight: 600;
}

.cookie-modal-close {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #718096;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.cookie-modal-close:hover {
    background: #f7fafc;
    color: #2d3748;
}

.cookie-modal-body {
    padding: 20px 30px;
}

.cookie-modal-body > p {
    color: #4a5568;
    line-height: 1.6;
    margin-bottom: 25px;
}

.cookie-category {
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f1f5f9;
}

.cookie-category:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.cookie-category-header {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
}

.cookie-toggle {
    position: relative;
    width: 50px;
    height: 24px;
    margin-right: 15px;
    cursor: pointer;
}

.cookie-toggle input {
    opacity: 0;
    width: 0;
    height: 0;
}

.cookie-toggle-slider {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #cbd5e0;
    border-radius: 24px;
    transition: 0.3s;
}

.cookie-toggle-slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    border-radius: 50%;
    transition: 0.3s;
}

.cookie-toggle input:checked + .cookie-toggle-slider {
    background-color: #667eea;
}

.cookie-toggle input:checked + .cookie-toggle-slider:before {
    transform: translateX(26px);
}

.cookie-toggle input:disabled + .cookie-toggle-slider {
    background-color: #38a169;
    opacity: 0.8;
    cursor: not-allowed;
}

.cookie-category-title {
    font-weight: 600;
    color: #2d3748;
    font-size: 1.05em;
    line-height: 1.4;
}

.cookie-required {
    background: #38a169;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.75em;
    font-weight: 600;
    margin-left: 8px;
}

.cookie-optional {
    background: #4299e1;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.75em;
    font-weight: 600;
    margin-left: 8px;
}

.cookie-category-description {
    color: #718096;
    font-size: 0.9em;
    line-height: 1.5;
    margin: 0;
    margin-left: 65px;
}

.cookie-modal-footer {
    padding: 20px 30px 25px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    gap: 15px;
    justify-content: flex-end;
}

/* Toast Styles */
.cookie-toast {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #38a169;
    color: white;
    padding: 15px 25px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    z-index: 10002;
    transform: translateX(100%);
    transition: transform 0.3s ease;
    font-weight: 500;
}

.cookie-toast.show {
    transform: translateX(0);
}

.cookie-toast.hide {
    transform: translateX(100%);
}

/* Responsive */
@media (max-width: 768px) {
    .cookie-banner-content {
        flex-direction: column;
        align-items: stretch;
        gap: 15px;
    }

    .cookie-banner-buttons {
        justify-content: center;
    }

    .cookie-btn {
        flex: 1;
        text-align: center;
        min-width: 120px;
    }

    .cookie-modal-content {
        margin: 20px;
        max-height: 90vh;
    }

    .cookie-modal-header,
    .cookie-modal-body,
    .cookie-modal-footer {
        padding-left: 20px;
        padding-right: 20px;
    }

    .cookie-modal-footer {
        flex-direction: column;
    }

    .cookie-toast {
        right: 10px;
        left: 10px;
        text-align: center;
    }

    .cookie-category-description {
        margin-left: 0;
        margin-top: 8px;
    }
}
</style>
`;

// Injetar estilos
document.head.insertAdjacentHTML('beforeend', cookieStyles);

// Inicializar quando o DOM estiver pronto
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new NumeragicCookieBanner();
    });
} else {
    new NumeragicCookieBanner();
}

// Exportar para uso global
window.NumeragicCookieBanner = NumeragicCookieBanner;