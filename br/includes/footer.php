</div> <!-- Fecha .container do header -->
    
    <footer class="footer" style="padding-bottom: 20px">
        <p>© <?php echo date('Y'); ?> - Numeragic | Calculadora gratuita</p>
        <p><small>Ferramenta de entretenimento e autoconhecimento baseada em numerologia tradicional.<br>Os resultados não constituem aconselhamento profissional nem garantem resultados específicos. Para decisões importantes, consulte profissionais qualificados.</small></p>
        <a href="/br/politica-privacidade">Política de Privacidade</a>
        <a href="/br/politica-cookies">Cookies</a>  
        <a href="/br/termos-uso">Termos de Uso</a>
        <a href="/br/aviso-legal">Aviso Legal</a>
        <a href="/br/sobre">Sobre</a>
        <a href="/br/contato">Contato</a>
        <a href="https://forms.gle/9ci6nFRgAumb4Kf79" target="_blank">🎯 Enquete</a>
    </footer>

    <script>
        // Funcionalidade do menu móvel
        document.addEventListener('DOMContentLoaded', function() {
            const navToggle = document.getElementById('navToggle');
            const navMenu = document.getElementById('navMenu');
            
            if (navToggle && navMenu) {
                navToggle.addEventListener('click', function() {
                    navToggle.classList.toggle('active');
                    navMenu.classList.toggle('active');
                });

                // Fechar menu ao clicar em um link (móvel)
                const navLinks = document.querySelectorAll('.nav-link');
                navLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        navToggle.classList.remove('active');
                        navMenu.classList.remove('active');
                    });
                });

                // Fechar menu ao clicar fora (móvel)
                document.addEventListener('click', function(e) {
                    if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
                        navToggle.classList.remove('active');
                        navMenu.classList.remove('active');
                    }
                });
            }
        });
    </script>
    <script src="/br/js/cookie-banner.js"></script>
    <script src="/br/js/gtm-events-v3.js?v=<?php echo time(); ?>"></script>
</body>
</html>