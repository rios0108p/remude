<?php
// Base URL configuration - Update this if folder name changes
// Base URL configuration - Dynamic detection
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];

// If running on port 8080 (PHP CLI default often), assume root. 
// Otherwise assume XAMPP subdirectory structure.
if (strpos($host, ':8080') !== false) {
    define('BASE_URL', ''); 
} else {
    // Check if the script name implies we are in the subfolder
    if (strpos($_SERVER['SCRIPT_NAME'], '/Sistema_de_registro_de_ entrenadores_municipal') !== false) {
         define('BASE_URL', '/Sistema_de_registro_de_ entrenadores_municipal');
    } elseif (strpos($_SERVER['SCRIPT_NAME'], '/entrenadores') !== false) {
         define('BASE_URL', '/entrenadores');
    } else {
         $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
         // Clean folder name from deep paths like /entrenadores/modules/auth
         if (preg_match('#^(/entrenadores|/Sistema_de_registro_de_ entrenadores_municipal)#i', $_SERVER['SCRIPT_NAME'], $matches)) {
             define('BASE_URL', $matches[1]);
         } else {
             define('BASE_URL', ''); // Fallback 
         }
    }
}

// Versioning for assets
define('APP_VERSION', '1.0.0');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
