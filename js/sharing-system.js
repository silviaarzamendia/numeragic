// Sistema de Sharing Universal - Captura HTML + CSS
class NumeragicSharing {
    constructor() {
        this.translations = {
            es: {
                shareTitle: 'Compartir Resultado',
                shareText: '¡Comparte tu cálculo numerológico!',
                copyButton: 'Copiar Enlace',
                copiedSuccess: '¡Enlace copiado!',
                expiryNotice: 'Expira en 7 días',
                privacyNotice: 'Al compartir, otros verán tu resultado completo',
                closeButton: 'Cerrar'
            },
            en: {
                shareTitle: 'Share Result',
                shareText: 'Share your numerology calculation!',
                copyButton: 'Copy Link',
                copiedSuccess: 'Link copied!',
                expiryNotice: 'Expires in 7 days',
                privacyNotice: 'When sharing, others will see your complete result',
                closeButton: 'Close'
            },
            pt: {
                shareTitle: 'Compartilhar Resultado',
                shareText: 'Compartilhe seu cálculo numerológico!',
                copyButton: 'Copiar Link',
                copiedSuccess: 'Link copiado!',
                expiryNotice: 'Expira em 7 dias',
                privacyNotice: 'Ao compartilhar, outros verão seu resultado completo',
                closeButton: 'Fechar'
            }
        };
    }

    getCurrentLanguage() {
        const path = window.location.pathname;
        if (path.startsWith('/en/')) return 'en';
        if (path.startsWith('/br/')) return 'pt';
        return 'es';
    }

    detectCalculatorType() {
        const path = window.location.pathname;
        if (path.includes('compatibilidad') || path.includes('compatibility')) return 'compatibility';
        if (path.includes('empresas') || path.includes('business')) return 'business';
        if (path.includes('suerte') || path.includes('lucky')) return 'lucky-numbers';
        if (path.includes('numero-vida') || path.includes('life-path')) return 'life-path';
        if (path.includes('personalidad') || path.includes('personality')) return 'personality';
        if (path.includes('nombres') || path.includes('names')) return 'destiny';
        return 'unknown';
    }

    extractAllCSS() {
        let allCSS = '';
        
        // CSS de stylesheets
        Array.from(document.styleSheets).forEach(sheet => {
            try {
                Array.from(sheet.cssRules || sheet.rules).forEach(rule => {
                    allCSS += rule.cssText + '\n';
                });
            } catch (e) {
                if (sheet.href) {
                    allCSS += `@import url('${sheet.href}');\n`;
                }
            }
        });

        // CSS inline
        document.querySelectorAll('style').forEach(style => {
            allCSS += style.innerHTML + '\n';
        });

        return allCSS;
    }

    extractCalculatorData() {
        // Buscar el contenedor principal de la calculadora
        const containers = [
            '.calculator-container',
            '.main-calculator', 
            '.white-box',
            '.container > div:last-child', // Fallback
            '.result-section'
        ];

        let calculatorContainer = null;
        for (let selector of containers) {
            calculatorContainer = document.querySelector(selector);
            if (calculatorContainer) break;
        }

        if (!calculatorContainer) {
            // Fallback: capturar todo el main content
            calculatorContainer = document.querySelector('main, .container, body > div');
        }

        return {
            rendered_html: calculatorContainer ? calculatorContainer.innerHTML : '',
            css_styles: this.extractAllCSS(),
            calculator_name: this.getCalculatorName(),
            calculator_url: window.location.pathname,
            page_title: document.title
        };
    }

    getCalculatorName() {
        const titleEl = document.querySelector('h1, h2, .calculator-title');
        return titleEl ? titleEl.textContent.trim() : 'Calculadora de Numerología';
    }

    async generateShareLink() {
        const language = this.getCurrentLanguage();
        const t = this.translations[language];
        
        try {
            const calculatorData = this.extractCalculatorData();
            
            const response = await fetch('/api/create-share.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    calculatorType: this.detectCalculatorType(),
                    language: language,
                    data: calculatorData
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showShareModal(result.shareUrl, language);
                
                // Analytics
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'share_generated', {
                        calculator_type: this.detectCalculatorType(),
                        language: language
                    });
                }
            } else {
                throw new Error(result.error);
            }
            
        } catch (error) {
            console.error('Error:', error);
            alert(t.errorMessage || 'Error al generar enlace');
        }
    }

    showShareModal(shareUrl, language) {
        const t = this.translations[language];
        
        const modalHTML = `
            <div id="shareModal" class="share-modal-overlay">
                <div class="share-modal">
                    <div class="share-modal-header">
                        <h3>${t.shareTitle}</h3>
                        <button onclick="closeShareModal()" class="close-btn">&times;</button>
                    </div>
                    <div class="share-modal-body">
                        <p>${t.shareText}</p>
                        <div class="share-url-container">
                            <input type="text" id="shareUrlInput" value="${shareUrl}" readonly>
                            <button onclick="copyShareLink()" id="copyBtn">${t.copyButton}</button>
                        </div>
                        <div class="share-notices">
                            <p class="expiry-notice">⏰ ${t.expiryNotice}</p>
                            <p class="privacy-notice">🔒 ${t.privacyNotice}</p>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        setTimeout(() => document.getElementById('shareModal').classList.add('active'), 10);
    }

    async copyToClipboard(text, language) {
        try {
            await navigator.clipboard.writeText(text);
            
            const copyBtn = document.getElementById('copyBtn');
            const originalText = copyBtn.textContent;
            
            copyBtn.textContent = this.translations[language].copiedSuccess;
            copyBtn.style.background = '#28a745';
            
            setTimeout(() => {
                copyBtn.textContent = originalText;
                copyBtn.style.background = '';
            }, 2000);
            
            if (typeof gtag !== 'undefined') {
                gtag('event', 'share_copied', { language: language });
            }
            
        } catch (error) {
            // Fallback
            const input = document.getElementById('shareUrlInput');
            input.select();
            document.execCommand('copy');
        }
    }
}

// Instancia global
const numeragicSharing = new NumeragicSharing();

// Funciones globales
function shareCalculation() {
    numeragicSharing.generateShareLink();
}

function copyShareLink() {
    const url = document.getElementById('shareUrlInput').value;
    const language = numeragicSharing.getCurrentLanguage();
    numeragicSharing.copyToClipboard(url, language);
}

function closeShareModal() {
    const modal = document.getElementById('shareModal');
    modal.classList.remove('active');
    setTimeout(() => modal.remove(), 300);
}