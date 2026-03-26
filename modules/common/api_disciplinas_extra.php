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

    $action = $_POST['action'] ?? 'create';

    if ($action === 'create') {
        $stmt = $pdo->prepare("INSERT INTO deportista_disciplinas (deportista_id, disciplina_id, anio_inicio, nivel) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $deportista_id,
            $_POST['disciplina_id'],
            $_POST['anio_inicio'],
            $_POST['nivel']
        ]);
        echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    } elseif ($action === 'delete') {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM deportista_disciplinas WHERE id = ? AND deportista_id = ?");
        $stmt->execute([$id, $deportista_id]);
        echo json_encode(['success' => true]);
    } else {
         $stmt = $pdo->prepare("
            SELECT dd.*, d.nombre as disciplina_nombre 
            FROM deportista_disciplinas dd 
            JOIN disciplinas d ON dd.disciplina_id = d.id 
            WHERE dd.deportista_id = ?
        ");
        $stmt->execute([$deportista_id]);
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
