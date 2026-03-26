<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

header('Content-Type: application/json');

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['curp']) || empty($input['curp'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing CURP']);
    exit;
}

$curp = trim($input['curp']);
$type = $input['type'] ?? 'deportista';

try {
    // Check in the specific table based on type
    // Note: User requirements say "validate mandatory by CURP... verify if CURP already exists... check duplicates".
    
    // Check primarily in the respective table (Entrenadores or Deportistas)
    // But maybe we should check globally if a person can't be both?
    // User says "avoid duplication of records". Usually an ID is unique per person.
    // Let's check locally for now to prevent registering the SAME Entrenador twice.
    
    if ($type === 'entrenador') {
        $stmt = $pdo->prepare("SELECT id FROM entrenadores WHERE curp = :curp LIMIT 1");
    } else {
        $stmt = $pdo->prepare("SELECT id FROM deportistas WHERE curp = :curp LIMIT 1");
    }
    
    $stmt->execute([':curp' => $curp]);
    $exists = $stmt->fetchColumn();

    if ($exists) {
        echo json_encode(['exists' => true, 'message' => 'CURP already registered']);
    } else {
        echo json_encode(['exists' => false, 'message' => 'CURP available']);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
