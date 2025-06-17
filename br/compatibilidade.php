<?php
$page_title = "Compatibilidade Numerológica | Calcule a Compatibilidade entre Números";
$page_description = "Descubra a compatibilidade numerológica entre duas pessoas ou empresas. Análise detalhada de relacionamentos, sociedades e vínculos segundo a numerologia.";
$page_keywords = "compatibilidade numerologia, números compatíveis, relacionamentos numerologia, compatibilidade casal numerologia, sócios numerologia, análise relacionamentos";
$current_page = "compatibilidade";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Compatibilidade Numerológica ✨</h1>
    <p>Descubra a compatibilidade entre dois números e seu potencial de relacionamento</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calcule a Compatibilidade entre Números</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 20px;">
            <div class="person-input">
                <h3 style="color: #667eea; margin-bottom: 15px;">Primeira Pessoa/Empresa</h3>
                <div class="input-group">
                    <label for="person1Name">Nome:</label>
                    <input type="text" id="person1Name" placeholder="Ex: João Silva" maxlength="60">
                </div>
                <div class="input-group">
                    <label for="person1Type">Tipo de cálculo:</label>
                    <select id="person1Type">
                        <option value="destino">Número do Destino (nome completo)</option>
                        <option value="vida">Número da Vida (data nascimento)</option>
                        <option value="personalidade">Número da Personalidade (consoantes)</option>
                    </select>
                </div>
                <div id="person1DateFields" style="display: none;">
                    <div class="input-group">
                        <label for="person1Day">Dia:</label>
                        <input type="number" id="person1Day" min="1" max="31" placeholder="15">
                    </div>
                    <div class="input-group">
                        <label for="person1Month">Mês:</label>
                        <select id="person1Month">
                            <option value="">Mês</option>
                            <option value="1">Janeiro</option>
                            <option value="2">Fevereiro</option>
                            <option value="3">Março</option>
                            <option value="4">Abril</option>
                            <option value="5">Maio</option>
                            <option value="6">Junho</option>
                            <option value="7">Julho</option>
                            <option value="8">Agosto</option>
                            <option value="9">Setembro</option>
                            <option value="10">Outubro</option>
                            <option value="11">Novembro</option>
                            <option value="12">Dezembro</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="person1Year">Ano:</label>
                        <input type="number" id="person1Year" min="1900" max="2025" placeholder="1985">
                    </div>
                </div>
            </div>
            
            <div class="person-input">
                <h3 style="color: #764ba2; margin-bottom: 15px;">Segunda Pessoa/Empresa</h3>
                <div class="input-group">
                    <label for="person2Name">Nome:</label>
                    <input type="text" id="person2Name" placeholder="Ex: Maria Santos" maxlength="60">
                </div>
                <div class="input-group">
                    <label for="person2Type">Tipo de cálculo:</label>
                    <select id="person2Type">
                        <option value="destino">Número do Destino (nome completo)</option>
                        <option value="vida">Número da Vida (data nascimento)</option>
                        <option value="personalidade">Número da Personalidade (consoantes)</option>
                    </select>
                </div>
                <div id="person2DateFields" style="display: none;">
                    <div class="input-group">
                        <label for="person2Day">Dia:</label>
                        <input type="number" id="person2Day" min="1" max="31" placeholder="20">
                    </div>
                    <div class="input-group">
                        <label for="person2Month">Mês:</label>
                        <select id="person2Month">
                            <option value="">Mês</option>
                            <option value="1">Janeiro</option>
                            <option value="2">Fevereiro</option>
                            <option value="3">Março</option>
                            <option value="4">Abril</option>
                            <option value="5">Maio</option>
                            <option value="6">Junho</option>
                            <option value="7">Julho</option>
                            <option value="8">Agosto</option>
                            <option value="9">Setembro</option>
                            <option value="10">Outubro</option>
                            <option value="11">Novembro</option>
                            <option value="12">Dezembro</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="person2Year">Ano:</label>
                        <input type="number" id="person2Year" min="1900" max="2025" placeholder="1985">
                    </div>
                </div>
            </div>
        </div>

        <div style="text-align: center;">
            <button class="btn" onclick="calculateCompatibility()" type="button" aria-label="Calcular compatibilidade numerológica">
                Calcular Compatibilidade
            </button>
        </div>
    </section>

    <section id="compatibilityResult" class="result" aria-live="polite">
        <h2>Compatibilidade entre: <span id="compatibilityNames"></span></h2>
        <div style="display: flex; justify-content: center; align-items: center; gap: 30px; margin: 20px 0;">
            <div style="text-align: center;">
                <div class="number-display" id="number1Display" style="color: #667eea; font-size: 3em;"></div>
                <p id="person1Info" style="color: #4a5568; font-weight: 600;"></p>
            </div>
            <div style="font-size: 2em; color: #e53e3e;">💕</div>
            <div style="text-align: center;">
                <div class="number-display" id="number2Display" style="color: #764ba2; font-size: 3em;"></div>
                <p id="person2Info" style="color: #4a5568; font-weight: 600;"></p>
            </div>
        </div>
        
        <div class="meaning" id="compatibilityMeaning">
            <!-- O conteúdo será gerado dinamicamente -->
        </div>
    </section>
</main>

<aside class="card info-section">
    <h3>O que é a Compatibilidade Numerológica?</h3>
    <p>A compatibilidade numerológica analisa como diferentes números interagem entre si, revelando o potencial de harmonia, desafios e complementaridade em qualquer tipo de relacionamento.</p>
    
    <h4>Tipos de relacionamentos que você pode analisar:</h4>
    <ul>
        <li><strong>Casais românticos:</strong> Compatibilidade amorosa e potencial de relacionamento duradouro</li>
        <li><strong>Sócios comerciais:</strong> Como funcionariam juntos em um negócio ou projeto</li>
        <li><strong>Amizades:</strong> Nível de compreensão mútua e afinidade natural</li>
        <li><strong>Relacionamentos familiares:</strong> Dinâmicas entre pais e filhos, irmãos, etc.</li>
        <li><strong>Equipes de trabalho:</strong> Colaboração profissional e sinergia no trabalho</li>
        <li><strong>Empresas associadas:</strong> Compatibilidade entre marcas ou organizações</li>
    </ul>
    
    <h4>Níveis de compatibilidade:</h4>
    <ul>
        <li><strong>🔥 Excelente (90-100%):</strong> Harmonia natural, compreensão intuitiva</li>
        <li><strong>💚 Muito boa (75-89%):</strong> Grande potencial com pequenos ajustes</li>
        <li><strong>👍 Boa (60-74%):</strong> Compatível com esforço mútuo</li>
        <li><strong>⚖️ Moderada (45-59%):</strong> Requer trabalho e compreensão</li>
        <li><strong>⚠️ Desafiadora (30-44%):</strong> Possível com muito esforço e paciência</li>
        <li><strong>❌ Difícil (0-29%):</strong> Grandes diferenças que requerem transformação</li>
    </ul>
    
    <h4>Calcule todos os seus números:</h4>
    <p><strong>Número do Destino:</strong> Seu propósito de vida (nome completo). <a href="nomes-pessoais" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Vida:</strong> Seu caminho de vida (data de nascimento). <a href="caminho-vida" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Personalidade:</strong> Sua imagem exterior (consoantes do nome). <a href="numero-personalidade" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Numerologia Empresarial:</strong> Energia de marcas e empresas. <a href="empresas" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="/br/js/compatibility.js"></script>
</body>
</html>