<?php
require_once __DIR__ . '/config/db.php';

try {
    echo "<h2>Entrenadores Columns:</h2>";
    $stmt = $pdo->query("DESCRIBE entrenadores");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<pre>" . print_r($columns, true) . "</pre>";

    echo "<h2>Deportistas Columns:</h2>";
    $stmt = $pdo->query("DESCRIBE deportistas");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<pre>" . print_r($columns, true) . "</pre>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
