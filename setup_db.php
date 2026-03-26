<?php
// config/db.php handles the connection but usually connects to a specific DB. 
// We need to connect without DB first to create it, or handle it via PDO.
// However, our db.php assumes DB already exists or fails.
// Let's modify db.php to allow creating the DB or write a custom script here.

echo "Iniciando configuración de la base de datos...\n";

$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // Connect without DB selected
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read schema
    $sql = file_get_contents(__DIR__ . '/schema.sql');
    
    // Execute multiple statements
    // Note: PDO doesn't support multiple queries in one exec() call by default in some drivers, 
    // but usually mysqlnd does. Let's try splitting them if needed, but direct exec might work 
    // if we enable emulation or just loop. Best is to just exec the whole block if compatible.
    // Alternatively, split by ';'.
    
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $stmt) {
        if (!empty($stmt)) {
            $pdo->exec($stmt);
        }
    }
    
    echo "Base de datos y tablas creadas exitosamente.\n";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
