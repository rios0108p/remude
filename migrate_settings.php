<?php
require_once __DIR__ . '/config/db.php';

try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(50) UNIQUE NOT NULL,
            setting_value TEXT,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    
    // Default value for registration
    $pdo->exec("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES ('public_registration', 'open')");
    
    echo "Tabla 'settings' creada/verificada con éxito.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
