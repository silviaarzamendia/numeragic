</div> <!-- Closes .container from header -->
    
    <footer class="footer" style="padding-bottom: 20px">
        <p>© <?php echo date('Y'); ?> - Numeragic | Free calculator</p>
        <p><small>Entertainment and self-knowledge tool based on traditional numerology.<br>Results do not constitute professional advice nor guarantee specific outcomes. For important decisions, consult qualified professionals.</small></p>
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
    <!-- Google Tag Manager Events -->
<script src="/en/js/gtm-events-v3.js?v=<?php echo time(); ?>"></script> 
</body>
</html>