<?php
// modules/admin/seeder.php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

session_start();
// Security check: Only Admin (Web) or CLI
if (php_sapi_name() !== 'cli') {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        die("ACCESO DENEGADO: Solo administradores pueden ejecutar el seeder.");
    }
} else {
    echo "Modo CLI detectado. Omitiendo verificación de sesión.\n";
}

// Configuration
$CONF = [
    'trainers_count' => 50,
    'athletes_count' => 100,
    'teams_count' => 15,
    'disciplines' => [
        'Fútbol', 'Básquetbol', 'Voleibol', 'Atletismo', 'Natación', 
        'Béisbol', 'Boxeo', 'Taekwondo', 'Levantamiento de Pesas', 'Ciclismo'
    ],
    'periods' => ['2023-2', '2024-1', '2024-2', '2025-1'],
    'names' => [
        'Juan', 'Maria', 'Pedro', 'Ana', 'Luis', 'Sofia', 'Carlos', 'Lucia', 'Miguel', 'Elena',
        'Jose', 'Camila', 'David', 'Valentina', 'Jorge', 'Isabella', 'Fernando', 'Valeria', 'Ricardo', 'Daniela',
        'Roberto', 'Gabriela', 'Alejandro', 'Fernanda', 'Hector', 'Mariana', 'Francisco', 'Adriana'
    ],
    'lastnames' => [
        'Garcia', 'Martinez', 'Lopez', 'Hernandez', 'Gonzalez', 'Perez', 'Sanchez', 'Ramirez', 'Torres', 'Flores',
        'Rivera', 'Gomez', 'Diaz', 'Cruz', 'Reyes', 'Morales', 'Gutierrez', 'Ortiz', 'Castillo', 'Jimenez',
        'Vazquez', 'Romero', 'Herrera', 'Medina', 'Aguilar', 'Vargas', 'Castro', 'Mendez'
    ]
];

function getRandomName($conf) {
    return $conf['names'][array_rand($conf['names'])];
}

function getRandomLastname($conf) {
    return $conf['lastnames'][array_rand($conf['lastnames'])] . ' ' . $conf['lastnames'][array_rand($conf['lastnames'])];
}

function generateCurp() {
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $vowels = 'AEIOU';
    return substr($chars, rand(0, 25), 4) . rand(80, 99) . rand(10, 12) . rand(10, 28) . substr($chars, rand(0, 25), 6) . rand(10, 99);
}

try {
    // Start Transaction
    $pdo->beginTransaction();

    echo "<div style='font-family: sans-serif; padding: 2rem;'>";
    echo "<h1 style='color: #60021c;'>Iniciando Seeding Masivo...</h1>";

    // 1. CLEANUP
    echo "<p>🗑️ Limpiando base de datos...</p>";
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    
    $tables = ['entrenadores', 'deportistas', 'equipos', 'disciplinas', 'periodos', 'audit_logs'];
    foreach ($tables as $table) {
        $pdo->exec("TRUNCATE TABLE $table");
    }
    
    // Delete non-admin users
    $currentId = $_SESSION['user_id'] ?? 0;
    $pdo->exec("DELETE FROM users WHERE role != 'admin' AND id != $currentId");
    
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    echo "<p style='color: green;'>✅ Limpieza completada.</p>";

    // Start Transaction for Inserts
    if ($pdo->inTransaction()) {
        $pdo->commit(); 
    }
    $pdo->beginTransaction();

    // 2. DISCIPLINES
    echo "<p>🏀 Insertando Disciplinas...</p>";
    $disciplineIds = [];
    $stmtDisc = $pdo->prepare("INSERT INTO disciplinas (nombre) VALUES (?)");
    foreach ($CONF['disciplines'] as $d) {
        $stmtDisc->execute([$d]);
        $disciplineIds[] = $pdo->lastInsertId();
    }

    // 3. PERIODS
    echo "<p>📅 Insertando Periodos...</p>";
    $periodIds = [];
    $stmtPer = $pdo->prepare("INSERT INTO periodos (nombre, fecha_inicio, fecha_fin, activo) VALUES (?, ?, ?, ?)");
    foreach ($CONF['periods'] as $index => $p) {
        $status = ($index === count($CONF['periods']) - 1) ? 1 : 0; // Last one active
        $year = substr($p, 0, 4);
        $sem = substr($p, 5, 1);
        $start = ($sem == '1') ? "$year-01-01" : "$year-07-01";
        $end = ($sem == '1') ? "$year-06-30" : "$year-12-31";
        
        $stmtPer->execute([$p, $start, $end, $status]);
        $periodIds[] = $pdo->lastInsertId();
    }

    // 4. TRAINERS
    echo "<p>👨‍🏫 Generando {$CONF['trainers_count']} Entrenadores...</p>";
    $trainerIds = [];
    $stmtUser = $pdo->prepare("INSERT INTO users (email, password, role, created_at) VALUES (?, ?, 'entrenador', NOW())");
    $stmtTrainer = $pdo->prepare("INSERT INTO entrenadores (user_id, nombre, apellidos, curp, celular, email, estatus, municipio_residencia) VALUES (?, ?, ?, ?, ?, ?, ?, 'Bacalar')");
    
    for ($i = 0; $i < $CONF['trainers_count']; $i++) {
        $name = getRandomName($CONF);
        $last = getRandomLastname($CONF);
        $cleanName = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name));
        $cleanLast = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', substr($last, 0, 5)));
        $email = $cleanName . "." . $cleanLast . rand(100, 999) . "@municipio.gob.mx";
        $pass = password_hash('password123', PASSWORD_DEFAULT);
        
        // Create User
        $stmtUser->execute([$email, $pass]);
        $uid = $pdo->lastInsertId();
        
        // Create Trainer (Removed disciplina_id as it doesn't exist in table)
        // Added: estatus (instead of estado), municipio_residencia
        $stmtTrainer->execute([
            $uid, $name, $last, generateCurp(), '983' . rand(1000000, 9999999), 
            $email, 'validado'
        ]);
        $trainerIds[] = $pdo->lastInsertId();
    }

    // 5. TEAMS
    echo "<p>🏆 Generando {$CONF['teams_count']} Equipos...</p>";
    $teamIds = [];
    $stmtTeam = $pdo->prepare("INSERT INTO equipos (nombre, disciplina_id, entrenador_id, categoria_id, periodo_id) VALUES (?, ?, ?, ?, ?)");
    
    // Fetch categories from DB
    $categories = $pdo->query("SELECT id FROM categorias")->fetchAll(PDO::FETCH_COLUMN);
    if (empty($categories)) {
        // Create default categories if none exist
        $defaultCats = ['Infantil', 'Juvenil Menor', 'Juvenil Mayor', 'Libre', 'Veteranos'];
        foreach($defaultCats as $dc) {
            $pdo->query("INSERT INTO categorias (nombre, descripcion) VALUES ('$dc', 'Categoría $dc')");
        }
        $categories = $pdo->query("SELECT id FROM categorias")->fetchAll(PDO::FETCH_COLUMN);
    }

    $branches = ['Varonil', 'Femenil', 'Mixto'];

    for ($i = 0; $i < $CONF['teams_count']; $i++) {
        $tName = "Club " . getRandomName($CONF) . " " . rand(1, 99);
        $dId = $disciplineIds[array_rand($disciplineIds)];
        $trId = $trainerIds[array_rand($trainerIds)];
        $pId = $periodIds[array_rand($periodIds)];
        $cId = $categories[array_rand($categories)];
        
        $stmtTeam->execute([
            $tName, $dId, $trId, 
            $cId, 
            $pId
        ]);
        $teamIds[] = $pdo->lastInsertId();
    }

    // 6. ATHLETES
    echo "<p>🏃 Generando {$CONF['athletes_count']} Deportistas...</p>";
    $stmtAthlete = $pdo->prepare("INSERT INTO deportistas (user_id, nombre, apellidos, curp, fecha_nacimiento, genero, tipo_sangre, municipio_residencia, celular, entrenador_id, equipo_id, estatus, disciplina_id) VALUES (?, ?, ?, ?, ?, ?, ?, 'Bacalar', ?, ?, ?, ?, ?)");
    
    for ($i = 0; $i < $CONF['athletes_count']; $i++) {
        $name = getRandomName($CONF);
        $last = getRandomLastname($CONF);
        $cleanName = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name));
        $email = "atl_" . $cleanName . rand(1000, 9999) . "@gmail.com";
        $pass = password_hash('password123', PASSWORD_DEFAULT);
        
        // Create User
        $stmtUser->execute([$email, $pass]);
        $uid = $pdo->lastInsertId();
        
        // Data
        $dob = date('Y-m-d', rand(strtotime('1995-01-01'), strtotime('2010-12-31')));
        $gender = (rand(0, 1) == 0) ? 'M' : 'F';
        $blood = ['O+', 'A+', 'B+', 'AB+', 'O-'][rand(0, 4)];
        $phone = '983' . rand(1000000, 9999999);
        
        // Random assign
        $trId = $trainerIds[array_rand($trainerIds)];
        // Assign to team with 60% probability
        $teamId = (rand(1, 100) <= 60) ? $teamIds[array_rand($teamIds)] : null;
        // Assign random discipline
        $discId = $disciplineIds[array_rand($disciplineIds)];

        $stmtAthlete->execute([
            $uid, $name, $last, generateCurp(), $dob, 
            $gender, $blood, $phone, 
            $trId, $teamId, 'validado', $discId
        ]);
    }

    $pdo->commit();
    echo "<h2 style='color:green; margin-top: 2rem;'>✅ SEEDING EXITOSO</h2>";
    echo "<div style='background: #f0fdf4; padding: 1rem; border-radius: 1rem; border: 1px solid #bbf7d0;'>";
    echo "<ul>";
    echo "<li><b>1 Admin</b> conservado (TÚ).</li>";
    echo "<li><b>" . $CONF['trainers_count'] . " Entrenadores</b> creados.</li>";
    echo "<li><b>" . $CONF['athletes_count'] . " Deportistas</b> creados.</li>";
    echo "<li><b>" . $CONF['teams_count'] . " Equipos</b> creados.</li>";
    echo "<li><b>" . count($CONF['disciplines']) . " Disciplinas</b> creadas.</li>";
    echo "</ul>";
    echo "</div>";
    echo "<br><a href='dashboard.php' style='display:inline-block; padding: 10px 20px; background: #60021c; color: white; text-decoration: none; border-radius: 8px; font-weight: bold;'>Volver al Dashboard</a>";
    echo "</div>";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "<div style='font-family: sans-serif; padding: 2rem;'>";
    echo "<h1 style='color:red'>❌ ERROR CRÍTICO</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    echo "</div>";
}
?>
