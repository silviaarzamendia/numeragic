<?php
/**
 * Página de enlaces compartidos - /s/index.php
 * Muestra calculadoras compartidas de Numeragic
 */

// Obtener ID del enlace desde la URL
$shortId = '';
$requestUri = $_SERVER['REQUEST_URI'] ?? '';

// Extraer ID de URLs como /s/ABC123 o /s/ABC123/
if (preg_match('/\/s\/([a-zA-Z0-9]{6,10})\/?/', $requestUri, $matches)) {
    $shortId = $matches[1];
}

// Si no hay ID, redirigir al home
if (!$shortId) {
    header("Location: /");
    exit;
}

// Obtener datos del enlace compartido
$shareData = null;
$error = null;

try {
    // Hacer request interno a la API get-share
    $apiUrl = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . '/api/get-share.php?id=' . urlencode($shortId);
    
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => 'User-Agent: Numeragic-Internal/1.0'
        ]
    ]);
    
    $response = @file_get_contents($apiUrl, false, $context);
    echo "<!-- DEBUG: " . $response . " -->";
    
    if ($response) {
        $result = json_decode($response, true);
        
        if ($result['success'] ?? false) {
            $shareData = $result;
        } else {
            $error = $result['error'] ?? 'Error desconocido';
        }
    } else {
        $error = 'No se pudo cargar el enlace';
    }
    
} catch (Exception $e) {
    $error = 'Error interno del servidor';
    error_log("Share page error: " . $e->getMessage());
}

// Configurar variables según el resultado
if ($error) {
    // Página de error
    $page_title = "Enlace no disponible | Numeragic";
    $page_description = "Este enlace compartido ha expirado o no es válido.";
    $current_page = "shared-error";
} else {
    // Página con datos
    $language = $shareData['language'];
    $calculatorType = $shareData['calculatorType'];
    $data = $shareData['data'];
    
    // Configurar según idioma
    switch ($language) {
        case 'en':
            $page_title = "Shared Numerology Result | Numeragic";
            $page_description = "Shared numerology calculation result from Numeragic.";
            break;
        case 'pt':
            $page_title = "Resultado Compartilhado | Numeragic";  
            $page_description = "Resultado de cálculo numerológico compartilhado do Numeragic.";
            break;
        default:
            $page_title = "Resultado Compartido | Numeragic";
            $page_description = "Resultado de cálculo numerológico compartido de Numeragic.";
    }
    
    $current_page = "shared-result";
}

// Incluir header
include '../includes/header.php';
?>

<?php if ($error): ?>
    <!-- Página de Error -->
    <div class="container" style="text-align: center; padding: 60px 20px;">
        <div style="max-width: 500px; margin: 0 auto; background: white; border-radius: 12px; padding: 20px;">
            <div style="font-size: 4rem; margin-bottom: 20px;">⏰</div>
            <h1 style="color: #ef4444; margin-bottom: 20px;">Enlace Expirado</h1>
            <p style="color: #666; margin-bottom: 30px; font-size: 1.1rem;">
                Este enlace compartido ya no está disponible. Los enlaces expiran después de 7 días por motivos de privacidad.
            </p>
            <a href="/" style="display: inline-block; background: #7c3aed; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: 500;">
                ← Volver al Inicio
            </a>
        </div>
    </div>

<?php else: ?>
    <!-- Página de Resultado Compartido -->
    <div class="container" style="padding: 40px 20px;">
        <div style="max-width: 800px; margin: 0 auto;">
            
            <!-- Header de Resultado Compartido -->
            <div style="text-align: center; margin-bottom: 40px; padding: 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; color: white;">
                <div style="font-size: 2rem; margin-bottom: 10px;">📤</div>
                <h1 style="margin: 0 0 10px 0; font-size: 2rem;">Resultado Compartido</h1>
                <p style="margin: 0; opacity: 0.9;">Alguien compartió este cálculo numerológico contigo</p>
            </div>
            
            <!-- Contenedor del Resultado -->
            <div id="sharedCalculatorContainer" style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
                <div style="text-align: center; padding: 40px; color: #666;">
                    <div style="font-size: 1.5rem; margin-bottom: 10px;">⏳</div>
                    Cargando resultado...
                </div>
            </div>
            
            <!-- Footer de Acciones -->
            <div style="text-align: center; margin-top: 40px;">
                <a href="<?php echo ($language === 'en') ? '/en/' : (($language === 'pt') ? '/br/' : '/'); ?>" 
                   style="display: inline-block; background: #7c3aed; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: 500; margin-right: 15px;">
                    🔮 Hacer mi propio cálculo
                </a>
                <button onclick="shareThisResult()" 
                        style="background: #10b981; color: white; padding: 15px 30px; border: none; border-radius: 8px; font-weight: 500; cursor: pointer;">
                    📤 Compartir este resultado
                </button>
            </div>
        </div>
    </div>

    <style>
    /* CSS original capturado */
    <?php echo $shareData['data']['css_styles'] ?? ''; ?>
    
    /* Snapshot styling */
    .shared-calculator-snapshot {
        position: relative;
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    
    .shared-calculator-snapshot::before {
        content: "📸 Resultado Compartido - Solo Vista";
        display: block;
        text-align: center;
        padding: 10px;
        background: #f0f9ff;
        border: 1px solid #0ea5e9;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 0.9rem;
        color: #0369a1;
        font-weight: 500;
    }
    
    /* Deshabilitar inputs en snapshot */
    .shared-calculator-snapshot input,
    .shared-calculator-snapshot select, 
    .shared-calculator-snapshot button:not(.share-btn),
    .shared-calculator-snapshot textarea {
        pointer-events: none !important;
        opacity: 0.7 !important;
        cursor: not-allowed !important;
        background: #f5f5f5 !important;
    }
    
    /* Mantener responsive */
    @media (max-width: 768px) {
        .shared-calculator-snapshot {
            padding: 15px;
            margin: 15px;
        }
    }
    </style>
    <script>
        // Datos compartidos desde PHP
        const sharedData = <?php echo json_encode($shareData); ?>;
        
        // Renderizar calculadora según el tipo
        function renderSharedCalculator() {
            const container = document.getElementById('sharedCalculatorContainer');
            const type = sharedData.calculatorType;
            const data = sharedData.data;
            
            console.log('Rendering shared calculator:', type, data);
            
            // Crear HTML base del resultado
            let html = `
                <div style="text-align: center; margin-bottom: 30px;">
                    <h2 style="color: #333; margin-bottom: 10px;">
                        ${getCalculatorTitle(type, sharedData.language)}
                    </h2>
                    <p style="color: #666; font-size: 0.9rem;">
                        Compartido el ${formatDate(sharedData.createdAt)} • 
                        Visto ${sharedData.views} ${sharedData.views === 1 ? 'vez' : 'veces'}
                    </p>
                </div>
                
                <div style="background: #f8fafc; padding: 25px; border-radius: 8px; border-left: 4px solid #7c3aed;">
                    ${renderCalculatorData(type, data)}
                </div>
            `;
            
            container.innerHTML = html;
        }
        
        // Obtener título según tipo de calculadora
        function getCalculatorTitle(type, language) {
            const titles = {
                'compatibility': {
                    'es': '💕 Compatibilidad de Pareja',
                    'en': '💕 Couple Compatibility',
                    'pt': '💕 Compatibilidade de Casal'
                },
                'life-path': {
                    'es': '🛤️ Número de Vida',
                    'en': '🛤️ Life Path Number', 
                    'pt': '🛤️ Número da Vida'
                },
                'destiny': {
                    'es': '✨ Número de Destino',
                    'en': '✨ Destiny Number',
                    'pt': '✨ Número do Destino'
                },
                'personality': {
                    'es': '🎭 Número de Personalidad',
                    'en': '🎭 Personality Number',
                    'pt': '🎭 Número da Personalidade'
                },
                'lucky-numbers': {
                    'es': '🍀 Números de la Suerte',
                    'en': '🍀 Lucky Numbers',
                    'pt': '🍀 Números da Sorte'
                },
                'business': {
                    'es': '🏢 Numerología Empresarial',
                    'en': '🏢 Business Numerology',
                    'pt': '🏢 Numerologia Empresarial'
                }
            };
            
            return titles[type]?.[language] || `📊 ${type}`;
        }
        
        // Renderizar datos según tipo
        function renderCalculatorData(type, data) {
            switch(type) {
                case 'compatibility':
                    return renderCompatibilityData(data);
                case 'business':
                    return renderBusinessData(data);    
                case 'life-path':
                    return renderLifePathData(data);
                default:
                    return renderGenericData(data);
            }
        }
        
        // Renderizar compatibilidad
        function renderCompatibilityData(data) {
            return `
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <h3 style="margin: 0 0 10px 0; color: #7c3aed;">👤 Persona 1</h3>
                        <p><strong>Nombre:</strong> ${data.person1?.name || 'N/A'}</p>
                        <p><strong>Fecha:</strong> ${data.person1?.birthdate || 'N/A'}</p>
                    </div>
                    <div>
                        <h3 style="margin: 0 0 10px 0; color: #7c3aed;">👤 Persona 2</h3>
                        <p><strong>Nombre:</strong> ${data.person2?.name || 'N/A'}</p>
                        <p><strong>Fecha:</strong> ${data.person2?.birthdate || 'N/A'}</p>
                    </div>
                </div>
                <div style="text-align: center; padding: 20px; background: white; border-radius: 8px;">
                    <h3 style="color: #10b981; margin: 0 0 10px 0;">
                        Compatibilidad: ${data.results?.compatibility_score || 'N/A'}%
                    </h3>
                    <p style="margin: 0;">${data.results?.message || 'Sin mensaje adicional'}</p>
                </div>
            `;
        }

        // Renderizar business
function renderBusinessData(data) {
    return `
        <div style="text-align: center; margin-bottom: 20px;">
            <h3 style="margin: 0 0 10px 0; color: #7c3aed;">🏢 Empresa</h3>
            <p><strong>Nombre:</strong> ${data.company_name || data.rendered_html || 'N/A'}</p>
        </div>
        <div style="text-align: center; padding: 20px; background: white; border-radius: 8px;">
            <h3 style="color: #10b981; margin: 0 0 10px 0;">
                Resultado Numerológico
            </h3>
            <div style="font-size: 2rem; font-weight: bold; color: #7c3aed; margin: 10px 0;">
                ${data.main_number || data.result || 'N/A'}
            </div>
            <p style="margin: 0;">${data.meaning || data.analysis || 'Análisis numerológico empresarial'}</p>
        </div>
    `;
}
        
        // Renderizar datos genéricos
        function renderGenericData(data) {
            return `
                <pre style="background: white; padding: 15px; border-radius: 4px; overflow: auto; font-size: 0.9rem;">
${JSON.stringify(data, null, 2)}
                </pre>
            `;
        }
        
        // Formatear fecha
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('es-ES');
        }
        
        // Función para compartir este resultado
        function shareThisResult() {
            const url = window.location.href;
            if (navigator.share) {
                navigator.share({
                    title: 'Resultado de Numerología',
                    text: 'Mira este resultado de numerología',
                    url: url
                });
            } else {
                navigator.clipboard.writeText(url).then(() => {
                    alert('¡Enlace copiado al portapapeles!');
                });
            }
        }
        
        // Ejecutar cuando cargue la página
        document.addEventListener('DOMContentLoaded', function() {
            renderSharedCalculator();
        });
    </script>

<?php endif; ?>

<?php include '../includes/footer.php'; ?>