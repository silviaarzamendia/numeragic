// Cookie Banner para Numeragic
// Gestión de consentimiento de cookies según mejores prácticas

class NumeragicCookieBanner {
    constructor() {
        this.cookieName = 'numeragic_cookie_consent';
        this.cookieExpiry = 365; // días
        this.init();
    }

    init() {
        // Solo mostrar banner si no hay consentimiento previo
        if (!this.hasConsent()) {
            this.createBanner();
            this.showBanner();
        } else {
            // Si ya hay consentimiento, cargar scripts de terceros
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
                    <p>Utilizamos cookies propias y de terceros (Google Analytics y Google AdSense) para analizar el uso del sitio y mostrarte publicidad personalizada. Podés aceptar todas, solo las necesarias, o personalizar tus preferencias.</p>
                </div>
                <div class="cookie-banner-buttons">
                    <button id="cookie-accept-all" class="cookie-btn cookie-btn-primary">
                        ✓ Aceptar Todo
                    </button>
                    <button id="cookie-customize" class="cookie-btn cookie-btn-secondary">
                        ⚙️ Personalizar
                    </button>
                    <button id="cookie-reject" class="cookie-btn cookie-btn-minimal">
                        Solo Necesarias
                    </button>
                    <a href="/politica-cookies" class="cookie-link" target="_blank">
                        Más información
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
                    <h3>🍪 Configuración de Cookies</h3>
                    <button id="cookie-modal-close" class="cookie-modal-close">×</button>
                </div>
                <div class="cookie-modal-body">
                    <p>Personaliza qué cookies quieres aceptar. Puedes cambiar estas preferencias en cualquier momento.</p>
                    
                    <div class="cookie-category">
                        <div class="cookie-category-header">
                            <input type="checkbox" id="essential-cookies" checked disabled>
                            <label for="essential-cookies">
                                <strong>Cookies Esenciales</strong>
                                <span class="cookie-required">(Siempre activas)</span>
                            </label>
                        </div>
                        <p class="cookie-category-description">
                            Necesarias para el funcionamiento básico del sitio web. Incluyen preferencias de cookies y funcionalidad básica.
                        </p>
                    </div>

                    <div class="cookie-category">
                        <div class="cookie-category-header">
                            <input type="checkbox" id="analytics-cookies" checked>
                            <label for="analytics-cookies">
                                <strong>Cookies Analíticas</strong>
                                <span class="cookie-optional">(Opcional)</span>
                            </label>
                        </div>
                        <p class="cookie-category-description">
                            Nos ayudan a entender cómo usas el sitio web para mejorarlo. Incluye Google Analytics.
                        </p>
                    </div>

                    <div class="cookie-category">
                        <div class="cookie-category-header">
                            <input type="checkbox" id="advertising-cookies" checked>
                            <label for="advertising-cookies">
                                <strong>Cookies de Publicidad</strong>
                                <span class="cookie-optional">(Opcional)</span>
                            </label>
                        </div>
                        <p class="cookie-category-description">
                            Permiten mostrar anuncios relevantes y medir su efectividad. Incluye Google AdSense.
                        </p>
                    </div>
                </div>
                <div class="cookie-modal-footer">
                    <button id="cookie-save-preferences" class="cookie-btn cookie-btn-primary">
                        💾 Guardar Preferencias
                    </button>
                    <button id="cookie-accept-all-modal" class="cookie-btn cookie-btn-secondary">
                        ✓ Aceptar Todo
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

        // Cerrar modal al hacer click en el backdrop
        document.querySelector('.cookie-modal-backdrop').addEventListener('click', () => {
            this.hideModal();
        });
    }

    showBanner() {
        const banner = document.getElementById('cookie-banner');
        if (banner) {
            setTimeout(() => {
                banner.classList.add('show');
            }, 1000); // Mostrar después de 1 segundo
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
            }, 10);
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
        this.hideModal();
        this.showToast('✓ Todas las cookies han sido aceptadas');
    }

    acceptOnlyEssential() {
        this.setCookie(this.cookieName, 'essential_only', this.cookieExpiry);
        this.removeThirdPartyCookies();
        this.hideBanner();
        this.showToast('✓ Solo cookies esenciales aceptadas');
    }

    saveCustomPreferences() {
        const analytics = document.getElementById('analytics-cookies').checked;
        const advertising = document.getElementById('advertising-cookies').checked;
        
        const preferences = {
            essential: true, // Siempre true
            analytics: analytics,
            advertising: advertising
        };

        this.setCookie(this.cookieName, 'customized', this.cookieExpiry);
        this.setCookie('numeragic_cookie_preferences', JSON.stringify(preferences), this.cookieExpiry);
        
        if (analytics || advertising) {
            this.loadThirdPartyScripts(preferences);
        } else {
            this.removeThirdPartyCookies();
        }
        
        this.hideBanner();
        this.hideModal();
        this.showToast('✓ Preferencias guardadas correctamente');
    }

    loadThirdPartyScripts(preferences = null) {
        // Si no hay preferencias específicas, cargar todo
        const prefs = preferences || { analytics: true, advertising: true };
        
        // Cargar Google Analytics si está permitido
        if (prefs.analytics !== false) {
            this.loadGoogleAnalytics();
        }
        
        // Cargar Google AdSense si está permitido (futuro)
        if (prefs.advertising !== false) {
            this.loadGoogleAdSense();
        }
    }

    loadGoogleAnalytics() {
        // Solo cargar si no está ya cargado
        if (!window.gtag) {
            const script = document.createElement('script');
            script.async = true;
            script.src = 'https://www.googletagmanager.com/gtag/js?id=G-7X77S413P2';
            document.head.appendChild(script);

            script.onload = () => {
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());
                gtag('config', 'G-7X77S413P2');
            };
        }
    }

    loadGoogleAdSense() {
    // Actualizar consentimiento para Google AdSense
    if (typeof gtag !== 'undefined') {
        gtag('consent', 'update', {
            'ad_storage': 'granted',
            'ad_user_data': 'granted',
            'ad_personalization': 'granted'
        });
    }
}

    removeThirdPartyCookies() {
        // Eliminar cookies de Google Analytics
        this.deleteCookie('_ga');
        this.deleteCookie('_gid');
        this.deleteCookie('_gat');
        
        // Eliminar cookies de Google AdSense (futuro)
        this.deleteCookie('_gcl_au');
        this.deleteCookie('__gads');
        
        //console.log('Cookies de terceros eliminadas');
    }

    showToast(message) {
        const toast = document.createElement('div');
        toast.className = 'cookie-toast';
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('show');
        }, 10);

        setTimeout(() => {
            toast.classList.add('hide');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }, 3000);
    }

    // Utility functions para cookies
    setCookie(name, value, days) {
        const expires = new Date();
        expires.setTime(expires.getTime() + (days * 24 * 60 * 60 * 1000));
        document.cookie = `${name}=${value};expires=${expires.toUTCString()};path=/;SameSite=Lax`;
    }

    getCookie(name) {
        const nameEQ = name + "=";
        const ca = document.cookie.split(';');
        for(let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    deleteCookie(name) {
        document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
    }

    // Método público para abrir configuración desde cualquier parte del sitio
    static openSettings() {
        const instance = new NumeragicCookieBanner();
        instance.showCustomizationModal();
    }
}

// CSS Styles para el banner de cookies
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
}

.cookie-link {
    color: white;
    text-decoration: underline;
    font-size: 0.9em;
    opacity: 0.9;
}

.cookie-link:hover {
    opacity: 1;
}

/* Modal Styles */
.cookie-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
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
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(5px);
}

.cookie-modal-content {
    position: relative;
    max-width: 600px;
    margin: 50px auto;
    background: white;
    border-radius: 15px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    max-height: 80vh;
    overflow-y: auto;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
    font-size: 1.4em;
}

.cookie-modal-close {
    background: none;
    border: none;
    font-size: 1.5em;
    cursor: pointer;
    color: #718096;
    padding: 5px;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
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
    padding: 20px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #f9fafb;
}

.cookie-category-header {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 10px;
}

.cookie-category-header input[type="checkbox"] {
    margin-top: 3px;
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.cookie-category-header label {
    flex: 1;
    cursor: pointer;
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
    margin-left: 30px;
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
}
</style>
`;

// Inyectar estilos
document.head.insertAdjacentHTML('beforeend', cookieStyles);

// Inicializar cuando el DOM esté listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new NumeragicCookieBanner();
    });
} else {
    new NumeragicCookieBanner();
}

// Exportar para uso global
window.NumeragicCookieBanner = NumeragicCookieBanner;