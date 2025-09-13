<?php
// Activar visualización de errores
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>🔍 Debug - Admin Numeragic</h1>";

// Verificar archivos requeridos
echo "<h2>1. Verificando archivos:</h2>";
$required_files = [
    '../blog-system/config/database.php',
    '../blog-system/classes/Auth.php', 
    '../blog-system/classes/BlogManager.php',
    '../blog-system/classes/CategoryTagManager.php',
    '../blog-system/classes/FileGenerator.php'
];

foreach ($required_files as $file) {
    if (file_exists($file)) {
        echo "✅ Existe: $file<br>";
    } else {
        echo "❌ NO EXISTE: $file<br>";
    }
}

// Intentar incluir archivos uno por uno
echo "<h2>2. Incluyendo archivos paso a paso:</h2>";

try {
    echo "Incluyendo database.php...<br>";
    require_once '../blog-system/config/database.php';
    echo "✅ Database incluido<br>";
    
    echo "Incluyendo Auth.php...<br>";
    require_once '../blog-system/classes/Auth.php';
    echo "✅ Auth incluido<br>";
    
    echo "Incluyendo BlogManager.php...<br>";
    require_once '../blog-system/classes/BlogManager.php';
    echo "✅ BlogManager incluido<br>";
    
    echo "Incluyendo CategoryTagManager.php...<br>";
    require_once '../blog-system/classes/CategoryTagManager.php';
    echo "✅ CategoryTagManager incluido<br>";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "<br>";
    echo "En archivo: " . $e->getFile() . " línea: " . $e->getLine() . "<br>";
    die();
}

// Verificar funciones necesarias
echo "<h2>3. Verificando funciones:</h2>";
$required_functions = ['requireAuth', 'verifyCSRFToken', 'generateCSRFToken', 'logActivity', 'getDB'];

foreach ($required_functions as $func) {
    if (function_exists($func)) {
        echo "✅ Función existe: $func<br>";
    } else {
        echo "❌ Función NO EXISTE: $func<br>";
    }
}

// Probar conexión a base de datos
echo "<h2>4. Probando base de datos:</h2>";
try {
    $db = getDB();
    echo "✅ Conexión a base de datos establecida<br>";
    
    $count = $db->count("SELECT COUNT(*) FROM posts");
    echo "✅ Query de prueba ejecutada. Posts encontrados: $count<br>";
    
} catch (Exception $e) {
    echo "❌ ERROR DE BASE DE DATOS: " . $e->getMessage() . "<br>";
}

// Intentar crear clases
echo "<h2>5. Creando instancias de clases:</h2>";
try {
    $blog_manager = new BlogManager();
    echo "✅ BlogManager creado<br>";
    
    $category_manager = new CategoryTagManager();
    echo "✅ CategoryTagManager creado<br>";
    
    echo "<h2>✅ DIAGNÓSTICO COMPLETADO</h2>";
    echo "<p>Si llegaste hasta aquí sin errores, el problema puede estar en la autenticación o en otro lugar específico del código.</p>";
    
} catch (Exception $e) {
    echo "❌ ERROR AL CREAR CLASES: " . $e->getMessage() . "<br>";
    echo "En archivo: " . $e->getFile() . " línea: " . $e->getLine() . "<br>";
}

echo "<h2>6. Información del servidor:</h2>";
echo "PHP Version: " . PHP_VERSION . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Current Path: " . __DIR__ . "<br>";
?>