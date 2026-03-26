<?php
require_once __DIR__ . '/config/db.php';
try {
    echo "<h1>DB Fix Tool</h1>";
    $tables = ['deportistas', 'entrenadores'];
    foreach($tables as $table) {
        echo "<h2>Table: $table</h2>";
        $cols = $pdo->query("DESCRIBE $table")->fetchAll(PDO::FETCH_COLUMN);
        echo "Columns: " . implode(', ', $cols) . "<br>";
        
        if (!in_array('tipo_perfil', $cols)) {
            echo "<b style='color:red'>tipo_perfil is MISSING! Adding it...</b><br>";
            $pdo->exec("ALTER TABLE $table ADD COLUMN tipo_perfil ENUM('deportista', 'entrenador', 'staff_tecnico', 'promotor_deportivo', 'motociclista') DEFAULT '" . ($table == 'entrenadores' ? 'entrenador' : 'deportista') . "'");
            echo "Added Successfully.<br>";
        } else {
            echo "<b style='color:green'>tipo_perfil ALREADY EXISTS.</b><br>";
        }
    }
} catch (Exception $e) {
    echo "<b style='color:red'>Error: " . $e->getMessage() . "</b>";
}
