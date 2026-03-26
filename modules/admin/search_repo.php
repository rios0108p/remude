<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit(json_encode(['error' => 'Unauthorized']));
}

header('Content-Type: application/json');

$type = $_GET['type'] ?? 'trainers';
$term = $_GET['term'] ?? '';

try {
    $table = ($type === 'all_athletes') ? 'deportistas' : 'entrenadores';
    
    $query = "SELECT id, nombre, apellidos, curp, foto_perfil FROM $table";
    $params = [];
    
    if (!empty($term)) {
        $query .= " WHERE (nombre LIKE :term OR apellidos LIKE :term OR curp LIKE :term)";
        $params[':term'] = "%$term%";
    }
    
    $query .= " ORDER BY apellidos ASC LIMIT 5";
    
    $stmt = $pdo->prepare($query);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'results' => $results, 'type' => $type]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
