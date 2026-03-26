<?php
/**
 * Script para reparar las rutas de archivos en la base de datos
 * Problema: La BD tiene nombres antiguos que no coinciden con los archivos reales
 */

require_once __DIR__ . '/config/db.php';

echo "=== REPARACIÓN DE RUTAS DE DOCUMENTOS ===\n\n";

try {
    // Para cada deportista, buscar sus documentos y corregir las rutas
    $deportistas = $pdo->query("SELECT DISTINCT entidad_id FROM documentos WHERE entidad_tipo = 'deportista'")->fetchAll(PDO::FETCH_COLUMN);
    
    $fixed_count = 0;
    $error_count = 0;
    
    foreach ($deportistas as $deportista_id) {
        echo "\nRevisando Deportista ID: $deportista_id\n";
        
        // Obtener documentos de este deportista
        $stmt = $pdo->prepare("SELECT id, tipo_documento, ruta_archivo FROM documentos WHERE entidad_tipo = 'deportista' AND entidad_id = ?");
        $stmt->execute([$deportista_id]);
        $docs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($docs as $doc) {
            $current_path = $doc['ruta_archivo'];
            $server_file = __DIR__ . '/uploads/documentos/' . $current_path;
            
            // Si el archivo NO existe con el nombre actual
            if (!file_exists($server_file)) {
                echo "  ✗ {$doc['tipo_documento']}: $current_path NO EXISTE\n";
                
                // Buscar el archivo real con el patrón correcto
                $pattern = __DIR__ . '/uploads/documentos/deportista_' . $deportista_id . '_' . $doc['tipo_documento'] . '_*.pdf';
                $matches = glob($pattern);
                
                if (!empty($matches)) {
                    $correct_filename = basename($matches[0]);
                    echo "    → ENCONTRADO: $correct_filename\n";
                    
                    // Actualizar en la BD
                    $updateStmt = $pdo->prepare("UPDATE documentos SET ruta_archivo = ? WHERE id = ?");
                    $updateStmt->execute([$correct_filename, $doc['id']]);
                    
                    echo "    ✓ ACTUALIZADO en BD\n";
                    $fixed_count++;
                } else {
                    echo "    ✗ NO SE ENCONTRÓ ARCHIVO FÍSICO\n";
                    $error_count++;
                }
            } else {
                echo "  ✓ {$doc['tipo_documento']}: OK\n";
            }
        }
    }
    
    echo "\n\n=== RESUMEN ===\n";
    echo "Archivos corregidos: $fixed_count\n";
    echo "Archivos con error: $error_count\n";
    echo "\n✓ Reparación completada\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
