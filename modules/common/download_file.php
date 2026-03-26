<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check (Basic)
if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado");
}

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM documentos WHERE id = ?");
$stmt->execute([$id]);
$doc = $stmt->fetch();

if (!$doc) die("Archivo no encontrado en BD");

$filepath = $doc['ruta_archivo'];

if (file_exists($filepath)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf'); // We only allow PDF for now
    header('Content-Disposition: attachment; filename="' . basename($doc['tipo_documento'] . '_' . $doc['nombre_archivo']) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($filepath));
    readfile($filepath);
    exit;
} else {
    die("El archivo físico no existe.");
}
?>
