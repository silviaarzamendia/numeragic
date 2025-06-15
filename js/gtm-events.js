// Eventos de enlaces internos
document.addEventListener('DOMContentLoaded', function() {
    // Trackear clicks en enlaces de calculadoras
    const calculatorLinks = document.querySelectorAll('a[href*="empresas"], a[href*="compatibilidad"], a[href*="numero-vida"]');
    
    calculatorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const destination = this.getAttribute('href');
            const linkText = this.textContent.trim();
            
            gtag('event', 'internal_link_click', {
                'link_destination': destination,
                'link_text': linkText,
                'source_page': window.location.pathname
            });
        });
    });
    
    // Trackear tiempo en página (30 segundos)
    setTimeout(() => {
        gtag('event', 'page_engagement', {
            'engagement_time': '30_seconds',
            'page_type': 'calculator'
        });
    }, 30000);
});