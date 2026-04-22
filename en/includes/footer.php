</div> <!-- Closes .container from header -->
    
    <footer class="footer" style="padding-bottom: 20px">
        <p>© <?php echo date('Y'); ?> - Numeragic | Free calculator</p>
        <p><small>Entertainment and self-knowledge tool based on traditional numerology.<br>Results do not constitute professional advice nor guarantee specific results. For important decisions, consult qualified professionals.</small></p>
        <a href="/en/privacy-policy">Privacy Policy</a>
        <a href="/en/cookie-policy">Cookies</a>  
        <a href="/en/terms-of-use">Terms of Use</a>
        <a href="/en/legal-notice">Legal Notice</a>
        <a href="/en/about">About</a>
        <a href="/en/contact">Contact</a>
        <a href="https://forms.gle/bvm5rSfdiA4Vw8oc7" target="_blank">🎯 Survey</a>
    </footer>

    <script>
        // Mobile menu functionality
        document.addEventListener('DOMContentLoaded', function() {
            const navToggle = document.getElementById('navToggle');
            const navMenu = document.getElementById('navMenu');
            
            if (navToggle && navMenu) {
                navToggle.addEventListener('click', function() {
                    navToggle.classList.toggle('active');
                    navMenu.classList.toggle('active');
                });

                // Close menu when clicking on a link (mobile)
                const navLinks = document.querySelectorAll('.nav-link');
                navLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        navToggle.classList.remove('active');
                        navMenu.classList.remove('active');
                    });
                });

                // Close menu when clicking outside (mobile)
                document.addEventListener('click', function(e) {
                    if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
                        navToggle.classList.remove('active');
                        navMenu.classList.remove('active');
                    }
                });
            }
        });
    </script>
    <script src="/en/js/cookie-banner.js"></script>
    <script src="/en/js/gtm-events-v3.js?v=<?php echo time(); ?>"></script>
</body>
</html>