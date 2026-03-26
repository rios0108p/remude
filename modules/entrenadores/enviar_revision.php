<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrenador') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deportista_id = $_POST['deportista_id'] ?? null;

    if (!$deportista_id) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'ID de deportista no proporcionado']);
        exit;
    }

    try {
        require_once __DIR__ . '/../../includes/functions_notifications.php';

        // 1. Get trainer ID
        $stmtTrainer = $pdo->prepare("SELECT id, nombre, apellidos FROM entrenadores WHERE user_id = ?");
        $stmtTrainer->execute([$_SESSION['user_id']]);
        $trainer = $stmtTrainer->fetch();

        if (!$trainer) {
            echo json_encode(['success' => false, 'message' => 'Entrenador no encontrado']);
            exit;
        }

        // 2. Verify the deportista belongs to this trainer and is in a valid status
        $stmtDep = $pdo->prepare("SELECT id, nombre, apellidos, estatus, entrenador_id FROM deportistas WHERE id = ? AND entrenador_id = ?");
        $stmtDep->execute([$deportista_id, $trainer['id']]);
        $deportista = $stmtDep->fetch();

        if (!$deportista) {
            echo json_encode(['success' => false, 'message' => 'Deportista no encontrado o no pertenece a tu delegacion']);
            exit;
        }

        // Only allow sending to revision if status is 'pendiente' or 'rechazado'
        if (!in_array($deportista['estatus'], ['pendiente', 'rechazado'])) {
            echo json_encode(['success' => false, 'message' => 'Solo se pueden enviar deportistas con estatus pendiente o rechazado']);
            exit;
        }

        // 3. Update status to 'revision'
        $pdo->prepare("UPDATE deportistas SET estatus = 'revision', status_comentarios = '' WHERE id = ?")->execute([$deportista_id]);

        // 4. Send notification to all admins
        $admins = $pdo->query("SELECT id FROM users WHERE role = 'admin'")->fetchAll();
        foreach ($admins as $admin) {
            send_notification(
                $pdo,
                $admin['id'],
                'Expediente Enviado a Revision',
                'El entrenador ' . $trainer['nombre'] . ' ' . $trainer['apellidos'] . 
                ' ha enviado el expediente de ' . $deportista['nombre'] . ' ' . $deportista['apellidos'] . 
                ' para su revision y aprobacion.',
                'info'
            );
        }

        // 5. Log audit
        if (function_exists('log_audit')) {
            log_audit($pdo, $_SESSION['user_id'], 'enviar_revision', 'deportista', $deportista_id, 
                'Entrenador envio a revision: ' . $deportista['nombre'] . ' ' . $deportista['apellidos']);
        }

        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Expediente enviado a revision exitosamente']);

    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}

header('Content-Type: application/json');
echo json_encode(['success' => false, 'message' => 'Metodo no permitido']);
?>
