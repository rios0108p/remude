<?php
// Script para diagnosticar el Error 500
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Diagnóstico del Sistema</h1>";

// 1. Verificar PHP
echo "<p>Versión de PHP: " . PHP_VERSION . "</p>";

// Listar archivos para ver qué hay realmente
echo "<h3>Contenido del directorio htdocs actual:</h3><pre>";
try {
    $files = scandir('./');
    foreach($files as $file) {
        $type = is_dir($file) ? '[DIR]' : '[FILE]';
        echo $type . " " . $file . "\n";
    }
} catch (Exception $e) {
    echo "Error al listar archivos: " . $e->getMessage();
}
echo "</pre>";

// 2. Verificar archivos críticos
$db_file = 'config/db.php';
if (file_exists($db_file)) {
    echo "<p>✅ Archivo config/db.php encontrado.</p>";
    if (is_readable($db_file)) {
        echo "<p>✅ Archivo config/db.php es legible.</p>";
    } else {
        echo "<p>❌ Error: No tengo permisos para leer config/db.php.</p>";
    }
} else {
    echo "<p>❌ Error: No se encuentra config/db.php. ¿Extrajiste el ZIP?</p>";
}

// 3. Probar inclusión
echo "<h3>Probando conexión:</h3>";
if (file_exists($db_file)) {
    include_once 'config/db.php';
    if (defined('DB_HOST')) {
        echo "<p>Configuración actual registrada:</p>";
        echo "<ul>";
        echo "<li>Host: " . DB_HOST . "</li>";
        echo "<li>User: " . DB_USER . "</li>";
        echo "<li>DB: " . DB_NAME . "</li>";
        echo "</ul>";
        
        try {
            $test_pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            echo "<p style='color:green'>✅ ¡Conexión a la base de datos exitosa!</p>";
        } catch (Exception $e) {
            echo "<p style='color:red'>❌ Error de conexión: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p>⚠️ db.php existe pero no define DB_HOST. Tal vez sea la plantilla (.example).</p>";
    }
} else {
    echo "<p>No se puede probar la conexión sin config/db.php</p>";
}
?>
