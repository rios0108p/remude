<?php
// Simple script to add missing columns - NO AUTH REQUIRED
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/db.php';

echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>Agregar Columnas Faltantes</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
    </style>
</head>
<body>
<h2>Agregando Columnas Faltantes a la Base de Datos</h2>
<hr>";

try {
    // Add missing columns to deportistas table
    $columns = [
        'talla_chamarra' => 'VARCHAR(10)',
        'talla_pants' => 'VARCHAR(10)',
        'talla_tenis' => 'VARCHAR(20)',
        'talla_sandalia' => 'VARCHAR(20)',
        'cedar_residencia' => 'VARCHAR(100)'
    ];

    foreach ($columns as $column => $definition) {
        try {
            // Check if column exists
            $stmt = $pdo->query("SHOW COLUMNS FROM deportistas LIKE '$column'");
            
            if ($stmt->rowCount() == 0) {
                // Column doesn't exist, add it
                $pdo->exec("ALTER TABLE deportistas ADD COLUMN $column $definition");
                echo "<p class='success'>✅ Columna '$column' agregada exitosamente</p>";
            } else {
                echo "<p class='info'>ℹ️ Columna '$column' ya existe</p>";
            }
        } catch (PDOException $e) {
            echo "<p class='error'>❌ Error al agregar '$column': " . $e->getMessage() . "</p>";
        }
    }

    echo "<hr>
    <h3 class='success'>✅ Proceso completado</h3>
    <p><a href='modules/common/register_form.php?type=deportista&curp=RIPD030801HQRSLNA2'>Volver al formulario de registro</a></p>
    <p><a href='modules/admin/dashboard.php'>Ir al panel de administración</a></p>";

} catch (Exception $e) {
    echo "<p class='error'>❌ Error general: " . $e->getMessage() . "</p>";
}

echo "</body></html>";
?>
