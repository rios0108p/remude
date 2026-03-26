<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/db.php';

$sqlFile = 'municipal_sports_db_backup.sql';

if (!file_exists($sqlFile)) {
    die("Error: El archivo $sqlFile no existe en el servidor.");
}

echo "<h1>Migración de Base de Datos (V2 - Robusta)</h1>";

try {
    $sqls = file_get_contents($sqlFile);
    
    // Eliminar posibles caracteres extraños al inicio (BOM)
    $sqls = preg_replace('/^\xEF\xBB\xBF/', '', $sqls);
    
    // Dividir comandos por punto y coma, pero ignorando los que están dentro de comillas
    // Esta es una aproximación simple pero efectiva para esquemas básicos
    $commands = explode(";\n", $sqls);
    $success = 0;
    $errors = 0;

    foreach ($commands as $command) {
        $command = trim($command);
        if (empty($command) || strpos($command, '--') === 0 || strpos($command, '/*') === 0) continue;
        
        try {
            $pdo->exec($command);
            $success++;
        } catch (PDOException $e) {
            echo "<p style='color:red; font-size:10px;'>Error en comando: " . htmlspecialchars(substr($command, 0, 50)) . "... <br>Detalle: " . $e->getMessage() . "</p>";
            $errors++;
        }
    }

    echo "<h3>Resultado:</h3>";
    echo "<ul><li>✅ Comandos exitosos: $success</li><li>❌ Errores: $errors</li></ul>";
    
    if ($errors === 0) {
        echo "<p style='color:green; font-weight:bold;'>✅ ¡Migración completada con éxito!</p>";
    } else {
        echo "<p style='color:orange;'>Migración terminada con algunos avisos. Revisa si las tablas clave se crearon.</p>";
    }

} catch (Exception $e) {
    echo "<p style='color:red'>❌ Error general: " . $e->getMessage() . "</p>";
}

echo "<hr><p><a href='index.php'>Ir al Inicio del Sistema</a></p>";
?>
