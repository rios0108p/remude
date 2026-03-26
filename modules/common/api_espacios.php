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
        $stmt = $pdo->prepare("INSERT INTO deportista_espacios (deportista_id, espacio_id, dias_entrenamiento, horario_inicio, horario_fin) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $deportista_id,
            $_POST['espacio_id'],
            $_POST['dias_entrenamiento'],
            $_POST['horario_inicio'],
            $_POST['horario_fin']
        ]);
        echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    } elseif ($action === 'delete') {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM deportista_espacios WHERE id = ? AND deportista_id = ?");
        $stmt->execute([$id, $deportista_id]);
        echo json_encode(['success' => true]);
    } elseif ($action === 'list') {
        $stmt = $pdo->prepare("
            SELECT de.*, e.nombre as espacio_nombre, e.ubicacion 
            FROM deportista_espacios de 
            JOIN espacios_entrenamiento e ON de.espacio_id = e.id 
            WHERE de.deportista_id = ?
        ");
        $stmt->execute([$deportista_id]); // Fixed: passed variable directly
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    } else {
        throw new Exception("Acción desconocida");
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
