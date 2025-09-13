<?php
$page_title = "Cookie Policy | Numeragic - Numerology Calculator";
$page_description = "Information about the use of cookies on Numeragic. Learn what cookies we use, what we use them for and how you can manage them.";
$page_keywords = "cookie policy, numeragic cookies, google analytics, adsense, cookie management";
$current_page = "cookie-policy";

include 'includes/header.php';
?>

<div class="legal-container">
    <div class="legal-content">
        <h1>Cookie Policy</h1>
        <p class="last-updated">Last updated: <?php echo date('m/d/Y'); ?></p>
        
        <div class="legal-section">
            <h2>1. What are Cookies?</h2>
            <p>Cookies are small text files that are stored on your device when you visit a website. They help us remember your preferences and improve your browsing experience.</p>
        </div>

        <div class="legal-section">
            <h2>2. What Cookies Do We Use?</h2>
            
            <h3>2.1 Essential Cookies</h3>
            <div class="cookie-table">
                <table>
                    <thead>
                        <tr>
                            <th>Cookie</th>
                            <th>Purpose</th>
                            <th>Duration</th>
                            <th>Type</th>
                        </tr>
                    </thead> 
                    <tbody>
                        <tr>
                            <td>cookies_accepted</td>
                            <td>Remember your cookie preference</td>
                            <td>1 year</td>
                            <td>Own</td>
                        </tr>
                        <tr>
                            <td>survey_closed_es/en/br</td>
                            <td>Lembrar se você fechou o banner da pesquisa (por idioma)</td>
                            <td>30 dias</td>
                            <td>Próprio</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h3>2.2 Google Analytics Cookies</h3>
            <div class="cookie-table">
                <table>
                    <thead>
                        <tr>
                            <th>Cookie</th>
                            <th>Purpose</th>
                            <th>Duration</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>_ga</td>
                            <td>Distinguish users</td>
                            <td>2 years</td>
                            <td>Third-party</td>
                        </tr>
                        <tr>
                            <td>_ga_*</td>
                            <td>Session state persistence</td>
                            <td>2 years</td>
                            <td>Third-party</td>
                        </tr>
                        <tr>
                            <td>_gid</td>
                            <td>Distinguish users</td>
                            <td>24 hours</td>
                            <td>Third-party</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h3>2.3 Google AdSense Cookies (Future)</h3>
            <div class="cookie-table">
                <table>
                    <thead>
                        <tr>
                            <th>Cookie</th>
                            <th>Purpose</th>
                            <th>Duration</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Various</td>
                            <td>Personalized advertising</td>
                            <td>Variable</td>
                            <td>Third-party</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="legal-section">
            <h2>3. Cookie Classification</h2>
            
            <h3>3.1 By purpose:</h3>
            <ul>
                <li><strong>Technical:</strong> Necessary for site operation</li>
                <li><strong>Analytics:</strong> To measure and analyze site usage</li>
                <li><strong>Advertising:</strong> To show relevant ads</li>
            </ul>

            <h3>3.2 By duration:</h3>
            <ul>
                <li><strong>Session:</strong> Deleted when closing browser</li>
                <li><strong>Persistent:</strong> Remain until expiration or manual deletion</li>
            </ul>

            <h3>3.3 By origin:</h3>
            <ul>
                <li><strong>Own:</strong> Set by numeragic.com</li>
                <li><strong>Third-party:</strong> Set by Google and other services</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>4. What Do We Use Cookies For?</h2>
            <ul>
                <li><strong>Functionality:</strong> Remember preferences and settings</li>
                <li><strong>Analysis:</strong> Understand how you use the site to improve it</li>
                <li><strong>Advertising:</strong> Show relevant and interesting ads</li>
                <li><strong>Security:</strong> Detect fraudulent activity</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>5. Legal Basis</h2>
            <p>Cookie usage is based on:</p>
            <ul>
                <li><strong>Consent:</strong> For analytics and advertising cookies</li>
                <li><strong>Legitimate interest:</strong> For essential technical cookies</li>
                <li><strong>Legal compliance:</strong> According to applicable regulations</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>6. Cookie Management</h2>
            
            <h3>6.1 On our site:</h3>
            <p>You can manage your cookie preferences through our cookie banner or:</p>
            <div class="cookie-controls">
                <button id="openCookieSettings" class="btn cookie-btn">⚙️ Configure Cookies</button>
                <button id="deleteCookies" class="btn cookie-btn">🗑️ Delete Cookies</button>
            </div>

            <h3>6.2 In your browser:</h3>
            <p>You can also manage cookies directly in your browser:</p>
            <ul>
                <li><strong>Chrome:</strong> Settings > Privacy and security > Cookies</li>
                <li><strong>Firefox:</strong> Preferences > Privacy and security</li>
                <li><strong>Safari:</strong> Preferences > Privacy</li>
                <li><strong>Edge:</strong> Settings > Cookies and site permissions</li>
            </ul>

            <h3>6.3 Google Cookies:</h3>
            <p>For Google cookies specifically:</p>
            <ul>
                <li><a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Google Privacy Policy</a></li>
                <li><a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener">Disable Google Analytics</a></li>
                <li><a href="https://www.google.com/settings/ads" target="_blank" rel="noopener">Configure Google Ads</a></li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>7. Consequences of Disabling Cookies</h2>
            <p>If you disable cookies:</p>
            <ul>
                <li>✅ <strong>You can still use</strong> all calculators</li>
                <li>❌ <strong>We cannot remember</strong> your preferences</li>
                <li>❌ <strong>We cannot improve</strong> the site based on usage</li>
                <li>❌ <strong>Ads</strong> might be less relevant</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>8. Third-Party Cookies</h2>
            <p>We work with the following third parties that may set cookies:</p>
            
            <h3>8.1 Google Analytics:</h3>
            <ul>
                <li>Site usage analysis</li>
                <li>Performance reports</li>
                <li>Anonymous and aggregated data</li>
            </ul>

            <h3>8.2 Google AdSense (Future):</h3>
            <ul>
                <li>Personalized advertising</li>
                <li>Effectiveness measurement</li>
                <li>Fraud prevention</li>
            </ul>

            <h3>8.3 Hostinger (Hosting):</h3>
            <ul>
                <li>Technical server cookies</li>
                <li>Security and performance</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>9. Updates to This Policy</h2>
            <p>This policy may be updated when:</p>
            <ul>
                <li>We add new services or cookies</li>
                <li>Legal regulations change</li>
                <li>We improve our services</li>
            </ul>
            <p>We will notify you of important changes through the cookie banner.</p>
        </div>

        <div class="legal-section">
            <h2>10. Contact</h2>
            <p>For questions about cookies or this policy:</p>
            <ul>
                <li><strong>Email:</strong> hola@numeragic.com</li>
                <li><strong>Suggested subject:</strong> "Cookie Inquiry"</li>
            </ul>
        </div>

        <div class="legal-section disclaimer">
            <p><strong>Note:</strong> This policy complies with international best practices and applicable Paraguayan legislation.</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Button to open cookie settings
    const openCookieSettings = document.getElementById('openCookieSettings');
    if (openCookieSettings) {
        openCookieSettings.addEventListener('click', function() {
            // Here the configuration modal would open
            alert('This functionality will be implemented with the cookie banner');
        });
    }

    // Button to delete cookies
    const deleteCookies = document.getElementById('deleteCookies');
    if (deleteCookies) {
        deleteCookies.addEventListener('click', function() {
            if (confirm('Are you sure you want to delete all Numeragic cookies?')) {
                // Delete specific Numeragic cookies
                document.cookie.split(";").forEach(function(c) { 
                    document.cookie = c.replace(/^ +/, "").replace(/=.*/, "=;expires=" + new Date().toUTCString() + ";path=/"); 
                });
                alert('Cookies deleted. The page will reload.');
                location.reload();
            }
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>