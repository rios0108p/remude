<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'municipal_sports_db');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Check if the database doesn't exist to maybe redirect to an installer or show specific message
    // For now we just die
    die("Error de conexión: " . $e->getMessage());
}
?>
