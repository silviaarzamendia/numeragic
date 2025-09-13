<?php
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';

echo "1. Archivos cargados<br>";

$auth = requireAuth();
echo "2. Auth OK<br>";

$token = generateCSRFToken();
echo "3. Token generado: " . substr($token, 0, 10) . "...<br>";

echo "4. Test completado exitosamente<br>";
?>