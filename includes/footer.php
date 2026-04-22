</div> <!-- Cierra .container del header -->
    
    <footer class="footer" style="padding-bottom: 20px">
        <p>© <?php echo date('Y'); ?> - Numeragic | Calculadora gratuita</p>
        <p style="font-size: 0.78em; color: rgba(255,255,255,0.7); margin: 4px 0;">Contenido creado por Silvia · <a href="/acerca-de" style="color: rgba(255,255,255,0.7);">Acerca de Numeragic</a></p>
        <p><small>Herramienta de entretenimiento y autoconocimiento basada en numerología tradicional.<br>Los resultados no constituyen asesoramiento profesional ni garantizan resultados específicos. Para decisiones importantes, consulte profesionales calificados.</small></p>
        <a href="/politica-privacidad">Política de Privacidad</a>
        <a href="/politica-cookies">Cookies</a>  
        <a href="/terminos-uso">Términos de Uso</a>
        <a href="/aviso-legal">Aviso Legal</a>
        <a href="/acerca-de">Acerca de</a>
        <a href="/contacto">Contacto</a>
        <a href="https://forms.gle/9ci6nFRgAumb4Kf79" target="_blank">🎯 Encuesta</a>
    </footer>

    <script>
        // Funcionalidad del menú móvil
        document.addEventListener('DOMContentLoaded', function() {
            const navToggle = document.getElementById('navToggle');
            const navMenu = document.getElementById('navMenu');
            
            if (navToggle && navMenu) {
                navToggle.addEventListener('click', function() {
                    navToggle.classList.toggle('active');
                    navMenu.classList.toggle('active');
                });

                // Cerrar menú al hacer click en un enlace (móvil)
                const navLinks = document.querySelectorAll('.nav-link');
                navLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        navToggle.classList.remove('active');
                        navMenu.classList.remove('active');
                    });
                });

                // Cerrar menú al hacer click fuera (móvil)
                document.addEventListener('click', function(e) {
                    if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
                        navToggle.classList.remove('active');
                        navMenu.classList.remove('active');
                    }
                });
            }
        });
    </script>
    <script src="/js/cookie-banner.js"></script>
    <script src="/js/gtm-events-v3.js?v=<?php echo time(); ?>"></script>    