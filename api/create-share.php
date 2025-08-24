<?php
/**
 * API: Crear enlace compartido para calculadoras Numeragic
 * Ruta: /api/create-share.php
 */

// Headers CORS más permisivos
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Max-Age: 3600');

// Manejar preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Usar tu configuración existente del blog-system
require_once '../blog-system/config/database.php';

/**
 * Generar ID corto único
 */
function generateShortId($length = 8) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    do {
        $id = '';
        for ($i = 0; $i < $length; $i++) {
            $id .= $chars[random_int(0, strlen($chars) - 1)];
        }
        
        // Verificar que sea único
        $db = getDB();
        $existing = $db->fetch("SELECT id FROM shared_calculations WHERE short_id = ?", [$id]);
    } while ($existing);
    
    return $id;
}

/**
 * Encriptar datos de la calculadora
 */
function encryptData($data) {
    $key = hash('sha256', 'numeragic_sharing_key_2025_secure', true); 
    $iv = substr(hash('sha256', 'numeragic_iv_2025'), 0, 16);
    
    $encrypted = openssl_encrypt(
        json_encode($data), 
        'AES-256-CBC', 
        $key, 
        0, 
        $iv
    );
    
    return base64_encode($encrypted);
}

// Solo permitir POST (con mejor debugging)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN';
    http_response_code(405);
    echo json_encode([
        'error' => 'Método no permitido', 
        'method_received' => $method,
        'expected' => 'POST',
        'debug' => 'API funcionando, pero método incorrecto'
    ]);
    exit;
}

try {
    // Leer datos JSON
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validar datos requeridos
    if (!$input || !isset($input['calculatorType'], $input['data'], $input['language'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Datos incompletos']);
        exit;
    }
    
    // Validar idioma
    if (!in_array($input['language'], ['es', 'en', 'pt'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Idioma no válido']);
        exit;
    }
    
    // Validar tipo de calculadora
    $validTypes = ['compatibility', 'life-path', 'destiny', 'personality', 'lucky-numbers', 'business'];
    if (!in_array($input['calculatorType'], $validTypes)) {
        http_response_code(400);
        echo json_encode(['error' => 'Tipo de calculadora no válido']);
        exit;
    }
    
    // Generar datos
    $shortId = generateShortId();
    $encryptedData = encryptData($input['data']);
    $expiresAt = date('Y-m-d H:i:s', strtotime('+7 days'));
    
    // Guardar en base de datos
    $db = getDB();
    $db->query(
        "INSERT INTO shared_calculations (short_id, calculator_type, encrypted_data, language, expires_at) VALUES (?, ?, ?, ?, ?)",
        [$shortId, $input['calculatorType'], $encryptedData, $input['language'], $expiresAt]
    );
    
    // Log de actividad (usando tu sistema existente)
    logActivity('share_created', "Tipo: {$input['calculatorType']}, Idioma: {$input['language']}");
    
    // Respuesta exitosa
    echo json_encode([
        'success' => true,
        'shareUrl' => "https://numeragic.com/s/{$shortId}",
        'shortId' => $shortId,
        'expiresAt' => $expiresAt
    ]);
    
} catch (Exception $e) {
    error_log("Error creating share: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error interno del servidor']);
}