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
    } else {
         define('BASE_URL', ''); // Fallback to root if folder name differs
    }
}

// Versioning for assets
define('APP_VERSION', '1.0.0');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
