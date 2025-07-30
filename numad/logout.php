<?php
/**
 * Logout del Admin - Sistema de Blog Numeragic
 */

// Incluir configuración y clases
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';

$auth = new Auth();

// Hacer logout
$auth->logout();

// Redireccionar al login con mensaje
header('Location: login.php?message=logout_success');
exit;
?>