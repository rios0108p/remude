<?php
require_once __DIR__ . '/../../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid method']);
    exit;
}

try {
    $deportista_id = $_POST['deportista_id'] ?? null;
    if (!$deportista_id) throw new Exception("ID de deportista no especificado");

    // Simple CRUD switch
    $action = $_POST['action'] ?? 'create';

    if ($action === 'create') {
        $stmt = $pdo->prepare("INSERT INTO logros_deportivos (deportista_id, evento, disciplina_id, categoria_id, modalidad, rama, representatividad, posicion, sede, fecha_logro, evidencia) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $deportista_id,
            $_POST['evento'],
            $_POST['disciplina_id'] ?: null,
            $_POST['categoria_id'] ?: null,
            $_POST['modalidad'],
            $_POST['rama'],
            $_POST['representatividad'],
            $_POST['posicion'],
            $_POST['sede'],
            $_POST['fecha_logro'],
            $_POST['evidencia'] ?? ''
        ]);
        echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    } elseif ($action === 'delete') {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM logros_deportivos WHERE id = ? AND deportista_id = ?");
        $stmt->execute([$id, $deportista_id]);
        echo json_encode(['success' => true]);
    } else {
        throw new Exception("Acción desconocida");
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
