<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Acceso no autorizado");
}

$id = $_GET['id'] ?? null;
$type = $_GET['type'] ?? 'entrenador';

if (!$id) die("ID no proporcionado.");

$zip = new ZipArchive();
$temp_zip = sys_get_temp_dir() . '/Expediente_' . time() . '.zip';

if ($zip->open($temp_zip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("No se pudo crear el archivo ZIP.");
}

if ($type === 'deportista') {
    // ---------------------------------------------------------
    // LOGICA PARA DEPORTISTA
    // ---------------------------------------------------------
    $stmt = $pdo->prepare("SELECT id, nombre, apellidos FROM deportistas WHERE id = ?");
    $stmt->execute([$id]);
    $deportista = $stmt->fetch();

    if (!$deportista) die("Deportista no encontrado.");

    $name_sanitized = preg_replace('/[^A-Za-z0-9_\-]/', '_', $deportista['nombre'] . '_' . $deportista['apellidos']);
    $zip_filename = "Expediente_Deportista_" . $name_sanitized . ".zip";

    // Add Documents
    $docs_dir = __DIR__ . '/../../uploads/deportistas/' . $id . '/';
    if (is_dir($docs_dir)) {
        $files = scandir($docs_dir);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            $zip->addFile($docs_dir . $file, $file);
        }
    } else {
        $zip->addFromString("info.txt", "No hay documentos digitales cargados para este deportista.");
    }

} else {
    // ---------------------------------------------------------
    // LOGICA PARA ENTRENADOR (EXISTENTE)
    // ---------------------------------------------------------
    $stmt = $pdo->prepare("SELECT id, nombre, apellidos FROM entrenadores WHERE id = ?");
    $stmt->execute([$id]);
    $trainer = $stmt->fetch();

    if (!$trainer) die("Entrenador no encontrado.");

    $trainer_name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $trainer['nombre'] . '_' . $trainer['apellidos']);
    $zip_filename = "Expediente_Entrenador_" . $trainer_name . ".zip";

    // 1. Add Trainer Documents
    $trainer_docs_dir = __DIR__ . '/../../uploads/entrenadors/' . $id . '/'; // Note: check folder name 'entrenadors' vs 'entrenadores' - keeping original for safety
    if (is_dir($trainer_docs_dir)) {
        $files = scandir($trainer_docs_dir);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            $zip->addFile($trainer_docs_dir . $file, "Entrenador/" . $file);
        }
    }

    // 2. Add Athletes Documents
    $stmtAthletes = $pdo->prepare("SELECT id, nombre, apellidos FROM deportistas WHERE entrenador_id = ?");
    $stmtAthletes->execute([$id]);
    $athletes = $stmtAthletes->fetchAll();

    if (count($athletes) > 0) {
        foreach ($athletes as $athlete) {
            $athlete_name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $athlete['nombre'] . '_' . $athlete['apellidos']);
            $athlete_docs_dir = __DIR__ . '/../../uploads/deportistas/' . $athlete['id'] . '/';
            
            if (is_dir($athlete_docs_dir)) {
                $files = scandir($athlete_docs_dir);
                foreach ($files as $file) {
                    if ($file === '.' || $file === '..') continue;
                    $zip->addFile($athlete_docs_dir . $file, "Atletas/" . $athlete_name . "/" . $file);
                }
            }
        }
    }
}

$zip->close();

if (file_exists($temp_zip)) {
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    // Serve the zip file
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . $zip_filename . '"');
    header('Content-Length: ' . filesize($temp_zip));
    header('Pragma: public');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header('Expires: 0');
    
    readfile($temp_zip);
    
    // Delete temporary file
    unlink($temp_zip);
} else {
    die("Error al generar el archivo ZIP.");
}
exit;
