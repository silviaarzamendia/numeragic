<?php
$page_title = "Política de Cookies | Numeragic - Calculadora de Numerologia";
$page_description = "Informações sobre o uso de cookies no Numeragic. Saiba quais cookies usamos, para que os usamos e como você pode gerenciá-los.";
$page_keywords = "política cookies, cookies numeragic, google analytics, adsense, gestão cookies";
$current_page = "politica-cookies";

include 'includes/header.php';
?>

<div class="legal-container">
    <div class="legal-content">
        <h1>Política de Cookies</h1>
        <p class="last-updated">Última atualização: <?php echo date('d/m/Y'); ?></p>
        
        <div class="legal-section">
            <h2>1. O que são Cookies?</h2>
            <p>Cookies são pequenos arquivos de texto que são armazenados no seu dispositivo quando você visita um site. Eles nos ajudam a lembrar suas preferências e melhorar sua experiência de navegação.</p>
        </div>

        <div class="legal-section">
            <h2>2. Que Cookies Utilizamos?</h2>
            
            <h3>2.1 Cookies Essenciais</h3>
            <div class="cookie-table">
                <table>
                    <thead>
                        <tr>
                            <th>Cookie</th>
                            <th>Propósito</th>
                            <th>Duração</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>cookies_accepted</td>
                            <td>Lembrar sua preferência sobre cookies</td>
                            <td>1 ano</td>
                            <td>Próprio</td>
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

            <h3>2.2 Cookies do Google Analytics</h3>
            <div class="cookie-table">
                <table>
                    <thead>
                        <tr>
                            <th>Cookie</th>
                            <th>Propósito</th>
                            <th>Duração</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>_ga</td>
                            <td>Distinguir usuários únicos</td>
                            <td>2 anos</td>
                            <td>Terceiros (Google)</td>
                        </tr>
                        <tr>
                            <td>_ga_[ID]</td>
                            <td>Persistir estado de sessão</td>
                            <td>2 anos</td>
                            <td>Terceiros (Google)</td>
                        </tr>
                        <tr>
                            <td>_gid</td>
                            <td>Distinguir usuários únicos</td>
                            <td>24 horas</td>
                            <td>Terceiros (Google)</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h3>2.3 Cookies do Google AdSense (Futuro)</h3>
            <div class="cookie-table">
                <table>
                    <thead>
                        <tr>
                            <th>Cookie</th>
                            <th>Propósito</th>
                            <th>Duração</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>_gcl_au</td>
                            <td>Publicidade e conversões</td>
                            <td>90 dias</td>
                            <td>Terceiros (Google)</td>
                        </tr>
                        <tr>
                            <td>__gads</td>
                            <td>Publicidade personalizada</td>
                            <td>2 anos</td>
                            <td>Terceiros (Google)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="legal-section">
            <h2>3. Classificação de Cookies</h2>
            
            <h3>3.1 Por finalidade:</h3>
            <ul>
                <li><strong>Técnicos:</strong> Necessários para o funcionamento do site</li>
                <li><strong>Analíticos:</strong> Para medir e analisar o uso do site</li>
                <li><strong>Publicitários:</strong> Para mostrar anúncios relevantes</li>
            </ul>

            <h3>3.2 Por duração:</h3>
            <ul>
                <li><strong>De sessão:</strong> Eliminados ao fechar o navegador</li>
                <li><strong>Persistentes:</strong> Permanecem até sua expiração ou eliminação manual</li>
            </ul>

            <h3>3.3 Por origem:</h3>
            <ul>
                <li><strong>Próprios:</strong> Estabelecidos por numeragic.com</li>
                <li><strong>De terceiros:</strong> Estabelecidos por Google e outros serviços</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>4. Para que Usamos os Cookies?</h2>
            <ul>
                <li><strong>Funcionalidade:</strong> Lembrar preferências e configuração</li>
                <li><strong>Análise:</strong> Entender como você usa o site para melhorá-lo</li>
                <li><strong>Publicidade:</strong> Mostrar anúncios relevantes e interessantes</li>
                <li><strong>Segurança:</strong> Detectar atividade fraudulenta</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>5. Base Legal</h2>
            <p>O uso de cookies baseia-se em:</p>
            <ul>
                <li><strong>Consentimento:</strong> Para cookies analíticos e publicitários</li>
                <li><strong>Interesse legítimo:</strong> Para cookies técnicos essenciais</li>
                <li><strong>Cumprimento legal:</strong> Segundo normativas aplicáveis</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>6. Gestão de Cookies</h2>
            
            <h3>6.1 Em nosso site:</h3>
            <p>Você pode gerenciar suas preferências de cookies através do nosso banner de cookies ou:</p>
            <div class="cookie-controls">
                <button id="openCookieSettings" class="btn cookie-btn">⚙️ Configurar Cookies</button>
                <button id="deleteCookies" class="btn cookie-btn">🗑️ Eliminar Cookies</button>
            </div>

            <h3>6.2 Em seu navegador:</h3>
            <p>Você também pode gerenciar cookies diretamente em seu navegador:</p>
            <ul>
                <li><strong>Chrome:</strong> Configurações > Privacidade e segurança > Cookies</li>
                <li><strong>Firefox:</strong> Preferências > Privacidade e segurança</li>
                <li><strong>Safari:</strong> Preferências > Privacidade</li>
                <li><strong>Edge:</strong> Configurações > Cookies e permissões do site</li>
            </ul>

            <h3>6.3 Cookies do Google:</h3>
            <p>Para cookies do Google especificamente:</p>
            <ul>
                <li><a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Política de Privacidade do Google</a></li>
                <li><a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener">Desativar Google Analytics</a></li>
                <li><a href="https://www.google.com/settings/ads" target="_blank" rel="noopener">Configurar anúncios do Google</a></li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>7. Consequências de Desabilitar Cookies</h2>
            <p>Se você desabilitar os cookies:</p>
            <ul>
                <li>✅ <strong>Você ainda poderá usar</strong> todas as calculadoras</li>
                <li>❌ <strong>Não poderemos lembrar</strong> suas preferências</li>
                <li>❌ <strong>Não poderemos melhorar</strong> o site baseado no uso</li>
                <li>❌ <strong>Os anúncios</strong> poderão ser menos relevantes</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>8. Cookies de Terceiros</h2>
            <p>Trabalhamos com os seguintes terceiros que podem estabelecer cookies:</p>
            
            <h3>8.1 Google Analytics:</h3>
            <ul>
                <li>Análise de uso do site</li>
                <li>Relatórios de desempenho</li>
                <li>Dados anônimos e agregados</li>
            </ul>

            <h3>8.2 Google AdSense (Futuro):</h3>
            <ul>
                <li>Publicidade personalizada</li>
                <li>Medição de eficácia</li>
                <li>Prevenção de fraude</li>
            </ul>

            <h3>8.3 Hostinger (Hospedagem):</h3>
            <ul>
                <li>Cookies técnicos do servidor</li>
                <li>Segurança e desempenho</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>9. Atualizações desta Política</h2>
            <p>Esta política pode ser atualizada quando:</p>
            <ul>
                <li>Adicionarmos novos serviços ou cookies</li>
                <li>Mudarem as normativas legais</li>
                <li>Melhorarmos nossos serviços</li>
            </ul>
            <p>Notificaremos mudanças importantes através do banner de cookies.</p>
        </div>

        <div class="legal-section">
            <h2>10. Contato</h2>
            <p>Para perguntas sobre cookies ou esta política:</p>
            <ul>
                <li><strong>Email:</strong> hola@numeragic.com</li>
                <li><strong>Assunto sugerido:</strong> "Consulta sobre Cookies"</li>
            </ul>
        </div>

        <div class="legal-section disclaimer">
            <p><strong>Nota:</strong> Esta política cumpre com as melhores práticas internacionais e a legislação paraguaia aplicável.</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Botão para abrir configuração de cookies
    const openCookieSettings = document.getElementById('openCookieSettings');
    if (openCookieSettings) {
        openCookieSettings.addEventListener('click', function() {
            // Aqui se abriria o modal de configuração
            alert('Esta funcionalidade será implementada com o banner de cookies');
        });
    }

    // Botão para eliminar cookies
    const deleteCookies = document.getElementById('deleteCookies');
    if (deleteCookies) {
        deleteCookies.addEventListener('click', function() {
            if (confirm('Tem certeza de que deseja eliminar todos os cookies do Numeragic?')) {
                // Eliminar cookies específicos do Numeragic
                document.cookie.split(";").forEach(function(c) { 
                    document.cookie = c.replace(/^ +/, "").replace(/=.*/, "=;expires=" + new Date().toUTCString() + ";path=/"); 
                });
                alert('Cookies eliminados. A página será recarregada.');
                location.reload();
            }
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>