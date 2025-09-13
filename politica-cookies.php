<?php
$page_title = "Política de Cookies | Numeragic - Calculadora de Numerología";
$page_description = "Información sobre el uso de cookies en Numeragic. Conoce qué cookies utilizamos, para qué las usamos y cómo puedes gestionarlas.";
$page_keywords = "política cookies, cookies numeragic, google analytics, adsense, gestión cookies";
$current_page = "politica-cookies";

include 'includes/header.php';
?>

<div class="legal-container">
    <div class="legal-content">
        <h1>Política de Cookies</h1>
        <p class="last-updated">Última actualización: <?php echo date('d/m/Y'); ?></p>
        
        <div class="legal-section">
            <h2>1. ¿Qué son las Cookies?</h2>
            <p>Las cookies son pequeños archivos de texto que se almacenan en tu dispositivo cuando visitas un sitio web. Nos ayudan a recordar tus preferencias y mejorar tu experiencia de navegación.</p>
        </div>

        <div class="legal-section">
            <h2>2. ¿Qué Cookies Utilizamos?</h2>
            
            <h3>2.1 Cookies Esenciales</h3>
            <div class="cookie-table">
                <table>
                    <thead>
                        <tr>
                            <th>Cookie</th>
                            <th>Propósito</th>
                            <th>Duración</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>cookies_accepted</td>
                            <td>Recordar tu preferencia sobre cookies</td>
                            <td>1 año</td>
                            <td>Propia</td>
                        </tr>
                        <tr> 
                            <td>survey_closed_es/en/br</td>
                            <td>Recordar si cerraste el banner de encuesta (por idioma)</td>
                            <td>30 días</td>
                            <td>Propia</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h3>2.2 Cookies de Google Analytics</h3>
            <div class="cookie-table">
                <table>
                    <thead>
                        <tr>
                            <th>Cookie</th>
                            <th>Propósito</th>
                            <th>Duración</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>_ga</td>
                            <td>Distinguir usuarios únicos</td>
                            <td>2 años</td>
                            <td>Terceros (Google)</td>
                        </tr>
                        <tr>
                            <td>_ga_[ID]</td>
                            <td>Persistir estado de sesión</td>
                            <td>2 años</td>
                            <td>Terceros (Google)</td>
                        </tr>
                        <tr>
                            <td>_gid</td>
                            <td>Distinguir usuarios únicos</td>
                            <td>24 horas</td>
                            <td>Terceros (Google)</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h3>2.3 Cookies de Google AdSense (Futuro)</h3>
            <div class="cookie-table">
                <table>
                    <thead>
                        <tr>
                            <th>Cookie</th>
                            <th>Propósito</th>
                            <th>Duración</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>_gcl_au</td>
                            <td>Publicidad y conversiones</td>
                            <td>90 días</td>
                            <td>Terceros (Google)</td>
                        </tr>
                        <tr>
                            <td>__gads</td>
                            <td>Publicidad personalizada</td>
                            <td>2 años</td>
                            <td>Terceros (Google)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="legal-section">
            <h2>3. Clasificación de Cookies</h2>
            
            <h3>3.1 Por finalidad:</h3>
            <ul>
                <li><strong>Técnicas:</strong> Necesarias para el funcionamiento del sitio</li>
                <li><strong>Analíticas:</strong> Para medir y analizar el uso del sitio</li>
                <li><strong>Publicitarias:</strong> Para mostrar anuncios relevantes</li>
            </ul>

            <h3>3.2 Por duración:</h3>
            <ul>
                <li><strong>De sesión:</strong> Se eliminan al cerrar el navegador</li>
                <li><strong>Persistentes:</strong> Permanecen hasta su expiración o eliminación manual</li>
            </ul>

            <h3>3.3 Por origen:</h3>
            <ul>
                <li><strong>Propias:</strong> Establecidas por numeragic.com</li>
                <li><strong>De terceros:</strong> Establecidas por Google y otros servicios</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>4. ¿Para qué Usamos las Cookies?</h2>
            <ul>
                <li><strong>Funcionalidad:</strong> Recordar preferencias y configuración</li>
                <li><strong>Análisis:</strong> Entender cómo usas el sitio para mejorarlo</li>
                <li><strong>Publicidad:</strong> Mostrar anuncios relevantes e interesantes</li>
                <li><strong>Seguridad:</strong> Detectar actividad fraudulenta</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>5. Base Legal</h2>
            <p>El uso de cookies se basa en:</p>
            <ul>
                <li><strong>Consentimiento:</strong> Para cookies analíticas y publicitarias</li>
                <li><strong>Interés legítimo:</strong> Para cookies técnicas esenciales</li>
                <li><strong>Cumplimiento legal:</strong> Según normativas aplicables</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>6. Gestión de Cookies</h2>
            
            <h3>6.1 En nuestro sitio:</h3>
            <p>Puedes gestionar tus preferencias de cookies a través de nuestro banner de cookies o:</p>
            <div class="cookie-controls">
                <button id="openCookieSettings" class="btn cookie-btn">⚙️ Configurar Cookies</button>
                <button id="deleteCookies" class="btn cookie-btn">🗑️ Eliminar Cookies</button>
            </div>

            <h3>6.2 En tu navegador:</h3>
            <p>También puedes gestionar cookies directamente en tu navegador:</p>
            <ul>
                <li><strong>Chrome:</strong> Configuración > Privacidad y seguridad > Cookies</li>
                <li><strong>Firefox:</strong> Preferencias > Privacidad y seguridad</li>
                <li><strong>Safari:</strong> Preferencias > Privacidad</li>
                <li><strong>Edge:</strong> Configuración > Cookies y permisos del sitio</li>
            </ul>

            <h3>6.3 Cookies de Google:</h3>
            <p>Para cookies de Google específicamente:</p>
            <ul>
                <li><a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Política de Privacidad de Google</a></li>
                <li><a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener">Desactivar Google Analytics</a></li>
                <li><a href="https://www.google.com/settings/ads" target="_blank" rel="noopener">Configurar anuncios de Google</a></li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>7. Consecuencias de Deshabilitar Cookies</h2>
            <p>Si deshabilitas las cookies:</p>
            <ul>
                <li>✅ <strong>Seguirás pudiendo usar</strong> todas las calculadoras</li>
                <li>❌ <strong>No podremos recordar</strong> tus preferencias</li>
                <li>❌ <strong>No podremos mejorar</strong> el sitio basándanos en uso</li>
                <li>❌ <strong>Los anuncios</strong> podrían ser menos relevantes</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>8. Cookies de Terceros</h2>
            <p>Trabajamos con los siguientes terceros que pueden establecer cookies:</p>
            
            <h3>8.1 Google Analytics:</h3>
            <ul>
                <li>Análisis de uso del sitio</li>
                <li>Informes de rendimiento</li>
                <li>Datos anónimos y agregados</li>
            </ul>

            <h3>8.2 Google AdSense (Futuro):</h3>
            <ul>
                <li>Publicidad personalizada</li>
                <li>Medición de eficacia</li>
                <li>Prevención de fraude</li>
            </ul>

            <h3>8.3 Hostinger (Hosting):</h3>
            <ul>
                <li>Cookies técnicas de servidor</li>
                <li>Seguridad y rendimiento</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>9. Actualizaciones de esta Política</h2>
            <p>Esta política puede actualizarse cuando:</p>
            <ul>
                <li>Agreguemos nuevos servicios o cookies</li>
                <li>Cambien las normativas legales</li>
                <li>Mejoremos nuestros servicios</li>
            </ul>
            <p>Te notificaremos cambios importantes a través del banner de cookies.</p>
        </div>

        <div class="legal-section">
            <h2>10. Contacto</h2>
            <p>Para preguntas sobre cookies o esta política:</p>
            <ul>
                <li><strong>Email:</strong> hola@numeragic.com</li>
                <li><strong>Asunto sugerido:</strong> "Consulta sobre Cookies"</li>
            </ul>
        </div>

        <div class="legal-section disclaimer">
            <p><strong>Nota:</strong> Esta política cumple con las mejores prácticas internacionales y la legislación paraguaya aplicable.</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Botón para abrir configuración de cookies
    const openCookieSettings = document.getElementById('openCookieSettings');
    if (openCookieSettings) {
        openCookieSettings.addEventListener('click', function() {
            // Aquí se abriría el modal de configuración
            alert('Esta funcionalidad se implementará con el banner de cookies');
        });
    }

    // Botón para eliminar cookies
    const deleteCookies = document.getElementById('deleteCookies');
    if (deleteCookies) {
        deleteCookies.addEventListener('click', function() {
            if (confirm('¿Estás seguro de que quieres eliminar todas las cookies de Numeragic?')) {
                // Eliminar cookies específicas de Numeragic
                document.cookie.split(";").forEach(function(c) { 
                    document.cookie = c.replace(/^ +/, "").replace(/=.*/, "=;expires=" + new Date().toUTCString() + ";path=/"); 
                });
                alert('Cookies eliminadas. La página se recargará.');
                location.reload();
            }
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>