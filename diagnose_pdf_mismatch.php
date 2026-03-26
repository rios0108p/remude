<?php
require_once __DIR__ . '/config/db.php';

echo "=== CHECKING DATABASE VS FILESYSTEM ===\n\n";

// Get all Dennis documents from DB
$stmt = $pdo->prepare("SELECT id, tipo_documento, ruta_archivo FROM documentos WHERE entidad_tipo = 'deportista' AND entidad_id = 101");
$stmt->execute();
$db_docs = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Documents in DATABASE for Dennis (ID 101):\n";
foreach ($db_docs as $doc) {
    echo "  - ID: {$doc['id']} | Type: {$doc['tipo_documento']} | Path: {$doc['ruta_archivo']}\n";
}

echo "\n\nFiles in FILESYSTEM (uploads/documentos/):\n";
$files = glob(__DIR__ . '/uploads/documentos/deportista_101_*.pdf');
foreach ($files as $file) {
    $basename = basename($file);
    echo "  - $basename\n";
}

echo "\n\n=== MISMATCH ANALYSIS ===\n";
foreach ($db_docs as $doc) {
    $db_file = $doc['ruta_archivo'];
    $server_path = __DIR__ . '/uploads/documentos/' . $db_file;
    $exists = file_exists($server_path);
    
    echo "\nType: {$doc['tipo_documento']}\n";
    echo "  DB says: $db_file\n";
    echo "  Exists: " . ($exists ? "YES ✓" : "NO ✗") . "\n";
    
    if (!$exists) {
        // Try to find a matching file
        $pattern = __DIR__ . '/uploads/documentos/deportista_101_' . $doc['tipo_documento'] . '_*.pdf';
        $matches = glob($pattern);
        if (!empty($matches)) {
            echo "  FOUND MATCH: " . basename($matches[0]) . "\n";
            echo "  SQL to fix: UPDATE documentos SET ruta_archivo = '" . basename($matches[0]) . "' WHERE id = {$doc['id']};\n";
        }
    }
}
?>
