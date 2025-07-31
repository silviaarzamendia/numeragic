<?php
/**
 * Session Keep-Alive Endpoint
 * Crear este archivo en /numad/session_keepalive.php
 */

require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';

header('Content-Type: application/json');

$auth = new Auth();
$is_authenticated = $auth->isAuthenticated();

echo json_encode([
    'authenticated' => $is_authenticated,
    'timestamp' => time()
]);
?>