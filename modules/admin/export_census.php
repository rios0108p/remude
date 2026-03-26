<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Acceso no autorizado");
}

// Get parameters
$type = $_GET['type'] ?? 'deportista';
$format = $_GET['format'] ?? 'csv';
$statusFilter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

$whereConditions = [];
$params = [];

if ($type === 'entrenador') {
    if ($statusFilter) {
        $whereConditions[] = "estatus = :status";
        $params[':status'] = $statusFilter;
    }
    if ($search) {
        $whereConditions[] = "(nombre LIKE :search OR apellidos LIKE :search OR curp LIKE :search)";
        $params[':search'] = "%$search%";
    }
    
    $query = "SELECT * FROM entrenadores";
    if (!empty($whereConditions)) {
        $query .= " WHERE " . implode(" AND ", $whereConditions);
    }
    $query .= " ORDER BY apellidos ASC";
    $filename = "Padron_Entrenadores_" . date('Y-m-d');
} else {
    if ($statusFilter) {
        $whereConditions[] = "d.estatus = :status";
        $params[':status'] = $statusFilter;
    }
    if ($search) {
        $whereConditions[] = "(d.nombre LIKE :search OR d.apellidos LIKE :search OR d.curp LIKE :search)";
        $params[':search'] = "%$search%";
    }

    $query = "
        SELECT d.*, 
               e.nombre as entrenador_nombre, e.apellidos as entrenador_apellidos,
               dis.nombre as disciplina_nombre,
               per.nombre as periodo_nombre
        FROM deportistas d 
        LEFT JOIN entrenadores e ON d.entrenador_id = e.id 
        LEFT JOIN disciplinas dis ON d.disciplina_id = dis.id
        LEFT JOIN periodos per ON d.periodo_id = per.id
    ";
    
    if (!empty($whereConditions)) {
        $query .= " WHERE " . implode(" AND ", $whereConditions);
    }
    
    $query .= " ORDER BY d.apellidos ASC";
    $filename = "Censo_Atletas_" . date('Y-m-d');
}

$stmt = $pdo->prepare($query);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($format === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename . '.csv');
    
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
    
    if (!empty($data)) {
        // Formatear encabezados de las columnas (basados en las llaves del primer registro)
        fputcsv($output, array_keys($data[0]));
        
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
    }
    fclose($output);
    exit;
} elseif ($format === 'print') {
    // Basic printable HTML view
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Reporte - <?php echo $filename; ?></title>
        <style>
            body { font-family: sans-serif; font-size: 10px; color: #333; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
            th { background-color: #f4f4f4; font-weight: bold; text-transform: uppercase; }
            .header { text-align: center; margin-bottom: 20px; }
            .header img { height: 60px; }
            .header h1 { margin: 5px 0; font-size: 18px; }
            .header p { margin: 2px 0; font-size: 10px; color: #666; }
            @media print {
                .no-print { display: none; }
                @page { margin: 1cm; }
            }
        </style>
    </head>
    <body onload="window.print()">
        <div class="no-print" style="background: #fdf6e3; padding: 10px; border: 1px solid #eee; margin-bottom: 20px; text-align: center;">
            <p>Se ha abierto el diálogo de impresión. Si no aparece, presione Ctrl+P.</p>
            <button onclick="window.close()" style="padding: 5px 15px; cursor: pointer;">Cerrar Ventana</button>
        </div>
        
        <div class="header">
            <h1>MUNICIPIO DE BACALAR</h1>
            <h2>DIRECCIÓN DE DEPORTES</h2>
            <h3><?php echo str_replace('_', ' ', $filename); ?></h3>
            <p>Fecha de generación: <?php echo date('d/m/Y H:i:s'); ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <?php if (!empty($data)): ?>
                        <?php foreach (array_keys($data[0]) as $header): ?>
                            <?php 
                            // Omit internal fields
                            if (in_array($header, ['id', 'user_id', 'entrenador_id', 'foto_perfil', 'password'])) continue;
                            ?>
                            <th><?php echo str_replace('_', ' ', $header); ?></th>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $row): ?>
                    <tr>
                        <?php foreach ($row as $key => $value): ?>
                            <?php if (in_array($key, ['id', 'user_id', 'entrenador_id', 'foto_perfil', 'password'])) continue; ?>
                            <td><?php echo htmlspecialchars($value); ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </body>
    </html>
    <?php
}
