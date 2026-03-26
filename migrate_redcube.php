<?php
require_once __DIR__ . '/config/db.php';

try {
    $pdo->exec("USE municipal_sports_db");
    
    $queries = [
        "ALTER TABLE deportistas ADD COLUMN IF NOT EXISTS seguro_social VARCHAR(20)",
        "ALTER TABLE deportistas ADD COLUMN IF NOT EXISTS tipo_sangre VARCHAR(10)",
        "ALTER TABLE deportistas ADD COLUMN IF NOT EXISTS alergias TEXT",
        "ALTER TABLE deportistas ADD COLUMN IF NOT EXISTS clave_elector VARCHAR(20)",
        "ALTER TABLE entrenadores ADD COLUMN IF NOT EXISTS seguro_social VARCHAR(20)",
        "ALTER TABLE entrenadores ADD COLUMN IF NOT EXISTS tipo_sangre VARCHAR(10)",
        "ALTER TABLE entrenadores ADD COLUMN IF NOT EXISTS alergias TEXT",
        "ALTER TABLE entrenadores ADD COLUMN IF NOT EXISTS clave_elector VARCHAR(20)"
    ];

    foreach ($queries as $q) {
        try {
            $pdo->exec($q);
            echo "Executed: $q\n";
        } catch (PDOException $e) {
            echo "Failed: $q - " . $e->getMessage() . "\n";
        }
    }
    echo "Migration completed.\n";
} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
