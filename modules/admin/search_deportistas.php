<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit(json_encode(['error' => 'Unauthorized']));
}

header('Content-Type: application/json');

$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;
$equipo_id = $_GET['equipo_id'] ?? '';
$statusFilter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

try {
    // Count Total
    $countQuery = "SELECT COUNT(*) FROM deportistas d";
    $whereConditions = [];
    $params = [];

    if (!empty($statusFilter)) {
        $whereConditions[] = "d.estatus = :status";
        $params[':status'] = $statusFilter;
    } else if ($_SESSION['role'] === 'admin') {
        // Admin default view: exclude 'pendiente' (only 'revision', 'validado', 'rechazado')
        $whereConditions[] = "d.estatus != 'pendiente'";
    }

    if (!empty($equipo_id)) {
        $whereConditions[] = "d.equipo_id = :aid";
        $params[':aid'] = $equipo_id;
    }
    if (!empty($statusFilter)) {
        $whereConditions[] = "d.estatus = :status";
        $params[':status'] = $statusFilter;
    }
    if (!empty($search)) {
        $whereConditions[] = "(d.nombre LIKE :search OR d.apellidos LIKE :search OR d.curp LIKE :search)";
        $params[':search'] = "%$search%";
    }

    if (!empty($whereConditions)) {
        $countQuery .= " WHERE " . implode(" AND ", $whereConditions);
    }

    $stmtCount = $pdo->prepare($countQuery);
    foreach ($params as $key => $val) {
        $stmtCount->bindValue($key, $val);
    }
    $stmtCount->execute();
    $totalRecords = $stmtCount->fetchColumn();
    $totalPages = ceil($totalRecords / $limit);

    // Fetch Data
    $query = "
        SELECT d.*, dis.nombre as disciplina, cat.nombre as categoria, eq.nombre as equipo
        FROM deportistas d
        LEFT JOIN disciplinas dis ON d.disciplina_id = dis.id
        LEFT JOIN categorias cat ON d.categoria_id = cat.id
        LEFT JOIN equipos eq ON d.equipo_id = eq.id
    ";
    
    if (!empty($whereConditions)) {
        $query .= " WHERE " . implode(" AND ", $whereConditions);
    }
    
    $query .= " ORDER BY d.apellidos ASC LIMIT :limit OFFSET :offset";
    
    $stmt = $pdo->prepare($query);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $deportistas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $deportistas,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_records' => $totalRecords,
            'per_page' => $limit
        ]
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
