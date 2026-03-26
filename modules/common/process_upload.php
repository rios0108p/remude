<?php
// Report all errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../config/db.php';

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$type = $_POST['type'] ?? '';
$id = $_POST['id'] ?? 0;

if (!$id || !$type) {
    die("Datos invalidos: Missing ID or Type");
}

// Validate type
if (!in_array($type, ['deportista', 'entrenador'])) {
    die("Tipo invalido: " . htmlspecialchars($type));
}

// Upload directory
$upload_dir = __DIR__ . '/../../uploads/documentos/';
if (!file_exists($upload_dir)) {
    if (!mkdir($upload_dir, 0777, true)) {
        die("Error creando directorio de subida: " . $upload_dir);
    }
}

$success_count = 0;
$errors = [];

// Process each file
foreach ($_FILES as $doc_type => $file) {
    // Skip if no file uploaded
    if (empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        continue;
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Error al subir {$doc_type} (Error Code: {$file['error']})";
        continue;
    }
    
    // Validate file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if ($mime !== 'application/pdf') {
        $errors[] = "{$doc_type}: Solo se permiten archivos PDF (Tipo detectado: {$mime})";
        continue;
    }
    
    // Validate file size (10MB max)
    if ($file['size'] > 10 * 1024 * 1024) {
        $errors[] = "{$doc_type}: El archivo es demasiado grande (max 10MB)";
        continue;
    }
    
    // Generate unique filename
    $extension = 'pdf';
    $filename = $type . '_' . $id . '_' . $doc_type . '_' . time() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        $errors[] = "{$doc_type}: Error al guardar el archivo en disco";
        continue;
    }
    
    // Get expiry date if provided
    $expiry_key = 'expiry_' . $doc_type;
    $expiry_date = $_POST[$expiry_key] ?? null;
    if (empty($expiry_date)) {
        $expiry_date = null;
    }
    
    // Check if document already exists
    try {
        $stmt = $pdo->prepare("SELECT id FROM documentos WHERE entidad_tipo = ? AND entidad_id = ? AND tipo_documento = ?");
        $stmt->execute([$type, $id, $doc_type]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update existing document
            $sql = "UPDATE documentos SET ruta_archivo = ?, fecha_vencimiento = ?, subido_en = NOW() WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$filename, $expiry_date, $existing['id']]);
        } else {
            // Insert new document
            $sql = "INSERT INTO documentos (entidad_tipo, entidad_id, tipo_documento, ruta_archivo, nombre_archivo, fecha_vencimiento, subido_en) VALUES (?, ?, ?, ?, ?, ?, NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$type, $id, $doc_type, $filename, $filename, $expiry_date]);
        }
        $success_count++;
    } catch (PDOException $e) {
        // Log the error and add to errors array
        $errors[] = "Error en base de datos para {$doc_type}: " . $e->getMessage();
        // For development debugging, we can print the query if it fails
        // die("DEBUG SQL ERROR: " . $e->getMessage() . " | SQL: " . ($sql ?? 'SELECT'));
    }
}

// Redirect back with message
$redirect_url = "upload_docs.php?type={$type}&id={$id}";

if ($success_count > 0) {
    $_SESSION['success_message'] = "Se guardaron {$success_count} documento(s) correctamente";
}

if (!empty($errors)) {
    $_SESSION['error_message'] = implode('; ', $errors);
}

header("Location: $redirect_url");
exit;
?>
