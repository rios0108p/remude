<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Acceso denegado");
}

// Fetch Data
$stmt = $pdo->query("
    SELECT d.curp, d.nombre, d.apellidos, d.genero, d.fecha_nacimiento, 
           dis.nombre as disciplina, cat.nombre as categoria, d.estatus,
           CONCAT(e.nombre, ' ', e.apellidos) as entrenador
    FROM deportistas d
    LEFT JOIN disciplinas dis ON d.disciplina_id = dis.id
    LEFT JOIN categorias cat ON d.categoria_id = cat.id
    LEFT JOIN entrenadores e ON d.entrenador_id = e.id
    ORDER BY d.apellidos ASC
");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$filename = "Deportistas_Bacalar_" . date('Y-m-d_H-i') . ".csv";

// Set headers for download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

$output = fopen('php://output', 'w');

// Add UTF-8 BOM for Excel visibility
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Column Headers
fputcsv($output, ['CURP', 'Nombre', 'Apellidos', 'Género', 'Fecha Nacimiento', 'Disciplina', 'Categoría', 'Entrenador Responsable', 'Estatus']);

// Data
foreach ($data as $row) {
    fputcsv($output, $row);
}

fclose($output);
exit;
