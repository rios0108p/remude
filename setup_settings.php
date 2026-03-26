<?php
require_once __DIR__ . '/config/db.php';

try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(50) UNIQUE NOT NULL,
            setting_value TEXT,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Insert defaults if not exist
    $defaults = [
        'admin_name' => 'ADMINISTRADOR DEL SISTEMA',
        'sistema_nombre' => 'SISTEMA DEPORTIVO BACALAR',
        'logo_municipio' => 'logo_bacalar.png',
        'logo_sistema' => 'logo_deporte.png'
    ];

    foreach ($defaults as $key => $val) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
        $stmt->execute([$key, $val]);
    }

    echo "Settings table created and defaults initialized.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
