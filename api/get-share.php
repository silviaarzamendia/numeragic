<?php
/**
 * API: Obtener datos de enlace compartido
 * Ruta: /api/get-share.php
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Usar tu configuración existente del blog-system
require_once '../blog-system/config/database.php';

/**
 * Desencriptar datos de la calculadora
 */
function decryptData($encryptedData) {
    $key = hash('sha256', 'numeragic_sharing_key_2025_secure', true);
    $iv = substr(hash('sha256', 'numeragic_iv_2025'), 0, 16);
    
    // DEBUG COMPLETO
    error_log("=== DECRYPT DEBUG ===");
    error_log("Raw encrypted data length: " . strlen($encryptedData));
    error_log("Base64 decoded length: " . strlen(base64_decode($encryptedData)));
    error_log("Key length: " . strlen($key));
    error_log("IV length: " . strlen($iv));
    
    $decoded = base64_decode($encryptedData);
    if ($decoded === false) {
        error_log("Base64 decode failed");
        return null;
    }
    
    $decrypted = openssl_decrypt($decoded, 'AES-256-CBC', $key, 0, $iv);
    
    if ($decrypted === false) {
        error_log("OpenSSL decrypt failed: " . openssl_error_string());
        return null;
    }
    
    error_log("Decrypted data length: " . strlen($decrypted));
    error_log("First 100 chars of decrypted: " . substr($decrypted, 0, 100));
    
    return json_decode($decrypted, true);
}

// Solo permitir GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

try {
    // Obtener ID del enlace
    $shortId = $_GET['id'] ?? '';
    
    if (!$shortId) {
        http_response_code(400);
        echo json_encode(['error' => 'ID del enlace requerido']);
        exit;
    }
    
    // Validar formato del ID (solo letras y números)
    if (!preg_match('/^[a-zA-Z0-9]{6,10}$/', $shortId)) {
        http_response_code(400);
        echo json_encode(['error' => 'Formato de ID inválido']);
        exit;
    }
    
    // Buscar en base de datos
    $db = getDB();
    $result = $db->fetch(
        "SELECT *, 
        CASE WHEN expires_at > NOW() THEN 'ACTIVE' ELSE 'EXPIRED' END as status,
        NOW() as server_time
        FROM shared_calculations WHERE short_id = ?",
        [$shortId]
    );
    
    if (!$result) {
        logActivity('share_access_failed', "ID: $shortId, IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        http_response_code(404);
        echo json_encode(['error' => 'Link no encontrado', 'code' => 'NOT_FOUND']);
        exit;
    }

    // DEBUG: Verificar expiración
    if ($result['status'] === 'EXPIRED') {
        echo json_encode([
            'error' => 'Link expirado',
            'debug' => [
                'server_time' => $result['server_time'],
                'expires_at' => $result['expires_at'],
                'status' => $result['status']
            ]
        ]);
        exit;
    }
    
    // Incrementar contador de vistas
    $db->query(
        "UPDATE shared_calculations SET views = views + 1 WHERE short_id = ?",
        [$shortId]
    );
    
    // Desencriptar datos
    $decryptedData = decryptData($result['encrypted_data']);
    
    if (!$decryptedData) {
        error_log("Failed to decrypt data for share ID: $shortId");
        http_response_code(500);
        echo json_encode(['error' => 'Error al recuperar datos']);
        exit;
    }
    
    // Log de acceso exitoso
    logActivity('share_accessed', "ID: $shortId, Tipo: {$result['calculator_type']}, Vistas: " . ($result['views'] + 1));
    
    // Respuesta exitosa
    echo json_encode([
        'success' => true,
        'calculatorType' => $result['calculator_type'],
        'data' => $decryptedData,
        'language' => $result['language'],
        'createdAt' => $result['created_at'],
        'views' => $result['views'] + 1, // Incluir el incremento
        'expiresAt' => $result['expires_at']
    ]);
    
} catch (Exception $e) {
    error_log("Error getting share: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error interno del servidor']);
}