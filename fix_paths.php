<?php
/**
 * SCRIPT PARA CORREGIR RUTAS EN SERVIDORES LINUX (V2)
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Corrigiendo Estructura de Carpetas (V2)</h1>";

$files = scandir('./');
$count = 0;

foreach ($files as $file) {
    if ($file === '.' || $file === '..') continue;

    // Si el nombre del archivo contiene una barra invertida
    if (strpos($file, '\\') !== false) {
        $cleanName = rtrim($file, '\\'); // Quitar barra al final si existe
        $newName = str_replace('\\', '/', $cleanName);
        $dir = dirname($newName);
        
        // Crear el directorio si no existe (y no es el actual)
        if ($dir !== '.' && !is_dir($dir)) {
            if (mkdir($dir, 0755, true)) {
                echo "<p style='color:blue'>Carpeta creada: $dir</p>";
            }
        }
        
        // Si el archivo original termina en \, es un directorio
        if (substr($file, -1) === '\\') {
             // Es un directorio que se extrajo como archivo con nombre raro?
             // En InfinityFree a veces los vacíos se ven así.
             // Intentamos crear el directorio y borrar el "archivo" falso
             if (!is_dir($newName)) @mkdir($newName, 0755, true);
             @unlink($file);
             echo "<p style='color:orange'>Directorio corregido: <b>$file</b></p>";
             $count++;
             continue;
        }

        // Mover/Renombrar el archivo real
        if (file_exists($file)) {
            if (rename($file, $newName)) {
                echo "<p style='color:green'>Archivo movido: <b>$file</b> -> <b>$newName</b></p>";
                $count++;
            } else {
                echo "<p style='color:red'>Error al mover: $file</p>";
            }
        }
    }
}

echo "<h3>Proceso finalizado. Se corrigieron $count elementos.</h3>";
echo "<p><a href='debug_server.php'>Ir al Diagnóstico</a> | <a href='index.php'>Ir al Inicio</a></p>";
?>
