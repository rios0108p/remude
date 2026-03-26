<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? 'deportista'; // 'deportista' or 'entrenador'
    $id = $_POST['id'] ?? null;
    $status = $_POST['status'] ?? null;
    $message_admin = $_POST['message'] ?? '';

    // Admin can only: validar or rechazar (revision is automatic from trainer)
    $allowed_statuses = ['validado', 'rechazado'];
    $allowed_types = ['deportista', 'entrenador'];

    if (!$id || !in_array($status, $allowed_statuses) || !in_array($type, $allowed_types)) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Datos invalidos. Solo se permite validar o rechazar.']);
        exit;
    }

    $table = ($type === 'entrenador') ? 'entrenadores' : 'deportistas';

    try {
        require_once __DIR__ . '/../../includes/functions_notifications.php';

        // 1. Fetch target profile info
        $stmtFetch = $pdo->prepare("SELECT user_id, nombre, apellidos, estatus, entrenador_id FROM $table WHERE id = ?");
        $stmtFetch->execute([$id]);
        $target = $stmtFetch->fetch();
        
        if (!$target) {
            echo json_encode(['success' => false, 'message' => 'Perfil no encontrado']);
            exit;
        }

        // 2. Update status and comments
        $pdo->prepare("UPDATE $table SET estatus = ?, status_comentarios = ? WHERE id = ?")->execute([$status, $message_admin, $id]);

        // 3. Send Notification to User (athlete or trainer profile owner)
        $title = "";
        $message = "";
        $notifType = "info";

        if ($status === 'validado') {
            $title = "Registro Validado";
            $message = "Tu expediente de " . ($type === 'entrenador' ? 'Entrenador' : 'Deportista') . " ha sido validado oficialmente. Ya puedes descargar tu ficha tecnica.";
            $notifType = "success";
        } elseif ($status === 'rechazado') {
            $title = "Registro Rechazado - Correccion Requerida";
            $message = "Se han detectado observaciones en tu expediente. " . ($message_admin ? "Motivo: $message_admin" : "Por favor contacta a la Direccion de Deportes.");
            $notifType = "error";
        }

        // Send notification to the user who owns this profile
        if ($title && $target['user_id']) {
            send_notification($pdo, $target['user_id'], $title, $message, $notifType);
        }

        // 4. If it's a deportista and has a trainer, also notify the trainer
        if ($type === 'deportista' && !empty($target['entrenador_id'])) {
            $stmtTrainer = $pdo->prepare("SELECT user_id FROM entrenadores WHERE id = ?");
            $stmtTrainer->execute([$target['entrenador_id']]);
            $trainer_user_id = $stmtTrainer->fetchColumn();
            
            if ($trainer_user_id) {
                $trainerTitle = "";
                $trainerMsg = "";
                $trainerType = "info";

                if ($status === 'validado') {
                    $trainerTitle = "Deportista Validado";
                    $trainerMsg = "El expediente de {$target['nombre']} {$target['apellidos']} ha sido validado por el administrador.";
                    $trainerType = "success";
                } elseif ($status === 'rechazado') {
                    $trainerTitle = "Deportista Rechazado - Correccion Necesaria";
                    $trainerMsg = "El expediente de {$target['nombre']} {$target['apellidos']} fue rechazado. " . ($message_admin ? "Motivo: $message_admin" : "Revisa la informacion del deportista.");
                    $trainerType = "error";
                }

                if ($trainerTitle) {
                    send_notification($pdo, $trainer_user_id, $trainerTitle, $trainerMsg, $trainerType);
                }
            }
        }

        // 5. Log Audit Action
        $details = "Estatus de " . ($type === 'entrenador' ? 'Entrenador' : 'Deportista') . " [{$target['nombre']} {$target['apellidos']}] cambiado a '$status'" . ($message_admin ? " - Motivo: $message_admin" : "");
        log_audit($pdo, $_SESSION['user_id'], 'update_status', $type, $id, $details);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Estatus actualizado y notificaciones enviadas']);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}
?>
