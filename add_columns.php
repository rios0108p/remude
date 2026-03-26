<?php
require_once __DIR__ . '/config/db.php';

$columns = [
    'talla_camisa' => "VARCHAR(20) DEFAULT NULL",
    'talla_pantalon' => "VARCHAR(20) DEFAULT NULL",
    'talla_short' => "VARCHAR(20) DEFAULT NULL",
    'talla_zapato' => "VARCHAR(20) DEFAULT NULL",
    'talla_chamarra' => "VARCHAR(20) DEFAULT NULL",
    'peso' => "VARCHAR(20) DEFAULT NULL",
    'estatura' => "VARCHAR(20) DEFAULT NULL"
];

try {
    foreach ($columns as $col => $def) {
        try {
            // Attempt to add column. Will fail if exists.
            $sql = "ALTER TABLE entrenadores ADD COLUMN $col $def";
            $pdo->exec($sql);
            echo "Added column: $col<br>";
        } catch (PDOException $e) {
            // Ignore duplicate column error
            echo "Column $col might already exist or error: " . $e->getMessage() . "<br>";
        }
    }
    echo "Migration completed.";
} catch (Exception $e) {
    echo "General Error: " . $e->getMessage();
}
?>
