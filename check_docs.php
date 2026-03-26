<?php
require_once 'config/db.php';

echo "=== Checking documentos table structure ===\n\n";

// Show table structure
$stmt = $pdo->query("DESCRIBE documentos");
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Columns:\n";
foreach ($columns as $col) {
    echo "- {$col['Field']} ({$col['Type']}) " . ($col['Null'] === 'YES' ? 'NULL' : 'NOT NULL') . "\n";
}

echo "\n=== Documents for ID 101 ===\n\n";

// Show documents for this athlete
$stmt = $pdo->prepare("SELECT * FROM documentos WHERE entidad_id = 101");
$stmt->execute();
$docs = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($docs)) {
    echo "No documents found.\n";
} else {
    foreach ($docs as $doc) {
        echo "ID: {$doc['id']}\n";
        echo "Tipo: {$doc['tipo_documento']}\n";
        echo "Archivo: " . ($doc['archivo'] ?? 'NULL') . "\n";
        echo "Fecha vencimiento: " . ($doc['fecha_vencimiento'] ?? 'NULL') . "\n";
        echo "---\n";
    }
}

echo "\n=== Cleaning invalid documents (no archivo) ===\n\n";

// Delete documents without archivo
$stmt = $pdo->prepare("DELETE FROM documentos WHERE entidad_id = 101 AND (archivo IS NULL OR archivo = '')");
$stmt->execute();
echo "Deleted {$stmt->rowCount()} invalid documents.\n";

echo "\nDone!\n";
?>
