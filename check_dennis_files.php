<?php
require_once __DIR__ . '/config/db.php';

// Check Dennis specifically
$stmt = $pdo->prepare("SELECT id, nombre, apellidos, foto_perfil, verification_uuid FROM deportistas WHERE id = 101");
$stmt->execute();
$dennis = $stmt->fetch(PDO::FETCH_ASSOC);

echo "Dennis Data:\n";
print_r($dennis);

// Check if photo file exists
if (!empty($dennis['foto_perfil'])) {
    $photo_path = __DIR__ . '/uploads/fotos_perfil/' . $dennis['foto_perfil'];
    echo "\nPhoto path: $photo_path\n";
    echo "File exists: " . (file_exists($photo_path) ? 'YES' : 'NO') . "\n";
    
    if (file_exists($photo_path)) {
        echo "File size: " . filesize($photo_path) . " bytes\n";
    }
} else {
    echo "\nNo foto_perfil in database\n";
}

// Check documents
$stmt = $pdo->prepare("SELECT tipo_documento, ruta_archivo FROM documentos WHERE entidad_tipo = 'deportista' AND entidad_id = 101 LIMIT 5");
$stmt->execute();
$docs = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "\nDocuments:\n";
foreach ($docs as $doc) {
    $doc_path = __DIR__ . '/uploads/documentos/' . $doc['ruta_archivo'];
    echo "- {$doc['tipo_documento']}: {$doc['ruta_archivo']} - Exists: " . (file_exists($doc_path) ? 'YES' : 'NO') . "\n";
}
?>
