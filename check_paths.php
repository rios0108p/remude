<?php
require_once __DIR__ . '/config/db.php';

// Check what's in the database for Dennis's documents
$stmt = $pdo->prepare("SELECT tipo_documento, ruta_archivo FROM documentos WHERE entidad_tipo = 'deportista' AND entidad_id = 101");
$stmt->execute();
$docs = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "=== DENNIS DOCUMENTS IN DATABASE ===\n\n";
foreach ($docs as $doc) {
    echo "Type: {$doc['tipo_documento']}\n";
    echo "Path in DB: {$doc['ruta_archivo']}\n";
    
    // Check if it's a full path or just filename
    if (strpos($doc['ruta_archivo'], '\\') !== false || strpos($doc['ruta_archivo'], '/') !== false) {
        echo "⚠️ WARNING: Contains path separators (needs cleaning)\n";
        $basename = basename($doc['ruta_archivo']);
        echo "Should be: $basename\n";
    } else {
        echo "✓ Clean filename\n";
    }
    
    $file_path = __DIR__ . '/uploads/documentos/' . basename($doc['ruta_archivo']);
    echo "Full server path: $file_path\n";
    echo "File exists: " . (file_exists($file_path) ? 'YES ✓' : 'NO ✗') . "\n";
    echo "---\n";
}
?>
