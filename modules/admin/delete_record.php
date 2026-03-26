<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$id = $_POST['id'] ?? null;
$type = $_POST['type'] ?? null;

if (!$id || !$type) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    exit;
}

$table = '';
if ($type === 'entrenador') {
    $table = 'entrenadores';
} else if ($type === 'deportista') {
    $table = 'deportistas';
} else {
    echo json_encode(['success' => false, 'message' => 'Tipo inválido']);
    exit;
}

try {
    // Audit Log before delete?
    $stmt = $pdo->prepare("SELECT nombre, apellidos FROM $table WHERE id = ?");
    $stmt->execute([$id]);
    $record = $stmt->fetch();
    
    if (!$record) {
        echo json_encode(['success' => false, 'message' => 'Registro no encontrado']);
        exit;
    }

    $pdo->beginTransaction();

    // Delete Record
    $stmtDelete = $pdo->prepare("DELETE FROM $table WHERE id = ?");
    $stmtDelete->execute([$id]);

    // Log Action
    $admin_id = $_SESSION['user_id'];
    $details = "Eliminó al $type " . $record['nombre'] . ' ' . $record['apellidos'];
    $stmtLog = $pdo->prepare("INSERT INTO audit_logs (admin_id, action, details) VALUES (?, 'DELETE', ?)");
    $stmtLog->execute([$admin_id, $details]);

    $pdo->commit();
    echo json_encode(['success' => true]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
}
