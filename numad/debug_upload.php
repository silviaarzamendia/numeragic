<?php
/**
 * DEBUG COMPLETO - Test subida de imágenes
 * Crear como: numad/debug_upload.php
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>🔍 DEBUG: Sistema de Subida de Imágenes</h2>";

// PASO 1: Verificar archivos de configuración
echo "<h3>📁 Verificando archivos necesarios:</h3>";
$required_files = [
    '../blog-system/config/database.php',
    '../blog-system/classes/Auth.php'
];

foreach ($required_files as $file) {
    if (file_exists($file)) {
        echo "✅ $file<br>";
    } else {
        echo "❌ NO EXISTE: $file<br>";
    }
}

// PASO 2: Incluir archivos básicos
try {
    require_once '../blog-system/config/database.php';
    echo "✅ Database config incluido<br>";
    
    require_once '../blog-system/classes/Auth.php';
    echo "✅ Auth incluido<br>";
} catch (Exception $e) {
    echo "❌ ERROR incluyendo archivos: " . $e->getMessage() . "<br>";
    die();
}

// PASO 3: Verificar funciones esenciales
echo "<h3>🔧 Verificando funciones:</h3>";
$functions = ['getDB', 'logActivity', 'requireAuth', 'verifyCSRFToken', 'generateCSRFToken'];
foreach ($functions as $func) {
    if (function_exists($func)) {
        echo "✅ $func<br>";
    } else {
        echo "❌ NO EXISTE: $func<br>";
    }
}

// PASO 4: Verificar directorio de imágenes
echo "<h3>📂 Verificando directorio de imágenes:</h3>";
$upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/images/blog/';
echo "Directorio objetivo: $upload_dir<br>";

if (is_dir($upload_dir)) {
    echo "✅ Directorio existe<br>";
    echo "Permisos: " . substr(sprintf('%o', fileperms($upload_dir)), -4) . "<br>";
    echo "Escribible: " . (is_writable($upload_dir) ? "✅ SÍ" : "❌ NO") . "<br>";
} else {
    echo "⚠️ Directorio no existe. Intentando crear...<br>";
    if (mkdir($upload_dir, 0755, true)) {
        echo "✅ Directorio creado exitosamente<br>";
    } else {
        echo "❌ Error creando directorio<br>";
    }
}

// PASO 5: Test de conexión a base de datos
echo "<h3>🗄️ Test de conexión a base de datos:</h3>";
try {
    $db = getDB();
    echo "✅ Conexión a BD exitosa<br>";
    
    // Test de tabla system_logs
    $test_log = $db->fetch("SHOW TABLES LIKE 'system_logs'");
    if ($test_log) {
        echo "✅ Tabla system_logs existe<br>";
    } else {
        echo "⚠️ Tabla system_logs NO existe<br>";
    }
} catch (Exception $e) {
    echo "❌ Error de BD: " . $e->getMessage() . "<br>";
}

// PASO 6: Simulación de subida si hay POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['test_image'])) {
    echo "<h3>📤 Procesando archivo de test:</h3>";
    
    $file = $_FILES['test_image'];
    echo "Nombre: " . $file['name'] . "<br>";
    echo "Tipo: " . $file['type'] . "<br>";
    echo "Tamaño: " . round($file['size'] / 1024, 1) . " KB<br>";
    echo "Error: " . $file['error'] . "<br>";
    echo "Archivo temporal: " . $file['tmp_name'] . "<br>";
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        // Generar nombre único
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = 'test_' . date('Ymd_His') . '_' . uniqid() . '.' . $extension;
        $filepath = $upload_dir . $filename;
        
        echo "Archivo destino: $filepath<br>";
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            echo "✅ Archivo movido exitosamente<br>";
            echo "URL: <a href='/images/blog/$filename' target='_blank'>/images/blog/$filename</a><br>";
            
            // Test de logging
            try {
                if (function_exists('logActivity')) {
                    logActivity('test_upload', "Archivo test: $filename");
                    echo "✅ Log registrado<br>";
                } else {
                    echo "⚠️ Función logActivity no disponible<br>";
                }
            } catch (Exception $e) {
                echo "⚠️ Error en log: " . $e->getMessage() . "<br>";
            }
        } else {
            echo "❌ Error moviendo archivo<br>";
        }
    } else {
        echo "❌ Error en el archivo: " . $file['error'] . "<br>";
    }
}

// PASO 7: Formulario de test
echo "<h3>🧪 Test de subida:</h3>";
echo '<form method="POST" enctype="multipart/form-data">
    <input type="file" name="test_image" accept="image/*" required>
    <button type="submit">Test Upload</button>
</form>';

// PASO 8: Información del sistema
echo "<h3>ℹ️ Información del sistema:</h3>";
echo "PHP Version: " . PHP_VERSION . "<br>";
echo "Upload Max Filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "Post Max Size: " . ini_get('post_max_size') . "<br>";
echo "Memory Limit: " . ini_get('memory_limit') . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";

// PASO 9: Verificar permisos específicos
echo "<h3>🔐 Verificando permisos detallados:</h3>";
$paths_to_check = [
    $_SERVER['DOCUMENT_ROOT'] . '/images/',
    $_SERVER['DOCUMENT_ROOT'] . '/images/blog/',
    $_SERVER['DOCUMENT_ROOT'] . '/numad/',
    $_SERVER['DOCUMENT_ROOT'] . '/blog-system/'
];

foreach ($paths_to_check as $path) {
    if (is_dir($path)) {
        echo "$path - Permisos: " . substr(sprintf('%o', fileperms($path)), -4);
        echo " - Escribible: " . (is_writable($path) ? "✅" : "❌") . "<br>";
    } else {
        echo "$path - ❌ No existe<br>";
    }
}

echo "<h3>🎯 SIGUIENTES PASOS:</h3>";
echo "<ol>";
echo "<li>Ejecuta este script: <code>/numad/debug_upload.php</code></li>";
echo "<li>Verifica que todas las ✅ estén en verde</li>";
echo "<li>Haz un test de subida con el formulario</li>";
echo "<li>Si funciona aquí, el problema está en post-edit.php</li>";
echo "<li>Si no funciona, revisa permisos de directorio</li>";
echo "</ol>";
?>