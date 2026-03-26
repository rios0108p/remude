<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado");
}

$type = $_GET['type'] ?? 'deportista';
$id = $_GET['id'] ?? 0;

// Fetch documents
$stmt = $pdo->prepare("SELECT * FROM documentos WHERE entidad_tipo = ? AND entidad_id = ?");
$stmt->execute([$type, $id]);
$docs = $stmt->fetchAll();

if (empty($docs)) {
    die("No hay documentos para descargar.");
}

// Create ZIP
$zip = new ZipArchive();
$zipName = "Documentos_" . ucfirst($type) . "_" . $id . "_" . time() . ".zip";
$tempZipPath = sys_get_temp_dir() . '/' . $zipName;

if ($zip->open($tempZipPath, ZipArchive::CREATE) !== TRUE) {
    die("No se pudo iniciar la creación del ZIP");
}

foreach ($docs as $doc) {
    $filePath = $doc['ruta_archivo'];
    if (file_exists($filePath)) {
        // Add file with a nice name inside zip
        $localName = $doc['tipo_documento'] . "_" . basename($doc['nombre_archivo']);
        $zip->addFile($filePath, $localName);
    }
}

$zip->close();

// Serve ZIP
if (file_exists($tempZipPath)) {
    // CRITICAL: Clean any output buffers before sending headers and the file
    if (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . $zipName . '"');
    header('Content-Length: ' . filesize($tempZipPath));
    readfile($tempZipPath);
    // clean up
    unlink($tempZipPath);
    exit;
} else {
    die("Error al generar archivo ZIP");
}
?>
