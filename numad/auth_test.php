<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>🔐 Test de Autenticación</h1>";

// Incluir solo lo mínimo necesario
echo "1. Incluyendo archivos...<br>";
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';

echo "2. Archivos incluidos exitosamente<br>";

// Probar la función requireAuth específicamente
echo "3. Probando requireAuth()...<br>";

try {
    echo "3.1. Llamando a requireAuth()...<br>";
    $auth = requireAuth();
    echo "✅ requireAuth() ejecutado exitosamente<br>";
    
    echo "3.2. Obteniendo información de sesión...<br>";
    $session_info = $auth->getSessionInfo();
    echo "✅ Información de sesión obtenida<br>";
    
    echo "<h2>✅ AUTENTICACIÓN FUNCIONA CORRECTAMENTE</h2>";
    echo "<p>El problema debe estar en otra parte del index.php</p>";
    
    echo "<h3>Info de sesión:</h3>";
    echo "<pre>";
    print_r($session_info);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "❌ ERROR EN requireAuth(): " . $e->getMessage() . "<br>";
    echo "Archivo: " . $e->getFile() . "<br>";
    echo "Línea: " . $e->getLine() . "<br>";
    
    echo "<h3>Stack trace:</h3>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<hr>";
echo "<p><a href='index.php'>← Volver al dashboard</a></p>";
?>