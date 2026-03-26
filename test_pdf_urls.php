<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/config.php';

echo "BASE_URL: " . BASE_URL . "\n\n";

// Get Dennis's documents
$stmt = $pdo->prepare("SELECT tipo_documento, ruta_archivo FROM documentos WHERE entidad_tipo = 'deportista' AND entidad_id = 101");
$stmt->execute();
$docs = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "=== DENNIS DOCUMENTS ===\n\n";
foreach ($docs as $doc) {
    $clean_filename = basename($doc['ruta_archivo']);
    $url = BASE_URL . "/uploads/documentos/" . $clean_filename;
    $server_path = __DIR__ . "/uploads/documentos/" . $clean_filename;
    
    echo "Type: {$doc['tipo_documento']}\n";
    echo "DB Path: {$doc['ruta_archivo']}\n";
    echo "Clean Filename: $clean_filename\n";
    echo "Generated URL: $url\n";
    echo "Server Path: $server_path\n";
    echo "File Exists: " . (file_exists($server_path) ? "YES ✓" : "NO ✗") . "\n";
    echo "---\n";
}

// Test actual URL
echo "\n=== TEST ACTUAL URL ===\n";
$test_url = BASE_URL . "/uploads/documentos/deportista_101_curp_doc_1770574787.pdf";
echo "Test URL: $test_url\n";
echo "This should be: http://localhost/Sistema_de_registro_de_%20entrenadores_municipal/uploads/documentos/deportista_101_curp_doc_1770574787.pdf\n";
?>
