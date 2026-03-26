<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/config/db.php';

echo '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reparación de Base de Datos v2</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-3xl w-full overflow-hidden">
        <div class="bg-slate-800 p-6 text-white flex justify-between items-center">
            <h1 class="text-xl font-bold uppercase tracking-widest">Diagnóstico y Reparación de Esquema</h1>
        </div>
        <div class="p-8 space-y-2 font-mono text-xs max-h-[60vh] overflow-y-auto">';

function addColumnIfNotExists($pdo, $table, $column, $definition) {
    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM $table LIKE '$column'");
        if ($stmt->rowCount() == 0) {
            $pdo->exec("ALTER TABLE $table ADD COLUMN $column $definition");
            echo "<div class='text-green-600'>➕ Columna <strong>$table.$column</strong> agregada.</div>";
        } else {
            // echo "<div class='text-gray-400'>✔ Columna $table.$column ya existe.</div>";
        }
    } catch (PDOException $e) {
        echo "<div class='text-red-500'>❌ Error en $table.$column: " . $e->getMessage() . "</div>";
    }
}

try {
    // 1. Basic Tables
    $pdo->exec("CREATE TABLE IF NOT EXISTS espacios_entrenamiento (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(150), ubicacion VARCHAR(255), municipio VARCHAR(100), disciplinas_admitidas VARCHAR(255), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS disciplinas (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100) UNIQUE)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS categorias (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100), disciplina_id INT)");

    // 2. Missing Columns for DEPORTISTAS
    $deportistaCols = [
        'categoria_id' => 'INT',
        'seguro_social' => 'VARCHAR(50)',
        'tipo_sangre' => 'VARCHAR(10)',
        'alergias' => 'TEXT',
        'clave_elector' => 'VARCHAR(20)',
        'peso' => 'VARCHAR(20)',
        'estatura' => 'VARCHAR(20)',
        'talla_camisa' => 'VARCHAR(10)',
        'talla_playera' => 'VARCHAR(10)',
        'talla_pantalon' => 'VARCHAR(10)',
        'talla_short' => 'VARCHAR(10)',
        'talla_chamarra' => 'VARCHAR(10)',
        'talla_zapato' => 'VARCHAR(20)',
        'talla_tenis' => 'VARCHAR(20)',
        'talla_sandalia' => 'VARCHAR(20)',
        'cedar_residencia' => 'VARCHAR(100)',
        'nivel_estudios' => 'VARCHAR(50)',
        'institucion_escolar' => 'VARCHAR(100)',
        'carrera' => 'VARCHAR(100)',
        'grado_semestre' => 'VARCHAR(50)',
        'promedio_academico' => 'VARCHAR(10)',
        'matricula_atleta' => 'VARCHAR(50)',
        'foto_perfil' => 'VARCHAR(255)',
        'tipo_perfil' => "VARCHAR(50) DEFAULT 'deportista'",
        'estatus' => "ENUM('pendiente', 'revision', 'validado', 'rechazado') DEFAULT 'pendiente'",
        'equipo_id' => 'INT'
    ];

    echo "<h3 class='font-bold mt-4 border-b'>Verificando Deportistas...</h3>";
    foreach ($deportistaCols as $col => $def) {
        addColumnIfNotExists($pdo, 'deportistas', $col, $def);
    }

    // 3. Missing Columns for ENTRENADORES
    $entrenadorCols = [
        'seguro_social' => 'VARCHAR(50)',
        'tipo_sangre' => 'VARCHAR(10)',
        'alergias' => 'TEXT',
        'clave_elector' => 'VARCHAR(20)',
        'peso' => 'VARCHAR(20)',
        'estatura' => 'VARCHAR(20)',
        'talla_camisa' => 'VARCHAR(10)',
        'talla_playera' => 'VARCHAR(10)', // If used
        'talla_pantalon' => 'VARCHAR(10)',
        'talla_short' => 'VARCHAR(10)',
        'talla_chamarra' => 'VARCHAR(10)',
        'talla_zapato' => 'VARCHAR(20)',
        'nivel_estudios' => 'VARCHAR(50)',
        'institucion_escolar' => 'VARCHAR(100)',
        'carrera' => 'VARCHAR(100)',
        'grado_semestre' => 'VARCHAR(50)',
        'promedio_academico' => 'VARCHAR(10)',
        'matricula_atleta' => 'VARCHAR(50)',
        'foto_perfil' => 'VARCHAR(255)',
        'tipo_perfil' => "VARCHAR(50) DEFAULT 'entrenador'",
        'estatus' => "ENUM('pendiente', 'revision', 'validado', 'rechazado') DEFAULT 'pendiente'",
        'organismo' => 'VARCHAR(100)',
        'grupo_vulnerable' => 'VARCHAR(100)'
    ];

    echo "<h3 class='font-bold mt-4 border-b'>Verificando Entrenadores...</h3>";
    foreach ($entrenadorCols as $col => $def) {
        addColumnIfNotExists($pdo, 'entrenadores', $col, $def);
    }

    // 4. DEPORTISTA_ESPACIOS Fix (Already done but ensuring)
    $stmt = $pdo->query("SHOW COLUMNS FROM deportista_espacios LIKE 'espacio_id'");
    if ($stmt->rowCount() == 0) {
        echo "<div class='text-blue-600 mt-4'>🔄 Reconstruyendo tabla deportista_espacios...</div>";
        $pdo->exec("DROP TABLE IF EXISTS deportista_espacios");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS deportista_espacios (
                id INT AUTO_INCREMENT PRIMARY KEY,
                deportista_id INT NOT NULL,
                espacio_id INT NOT NULL,
                dias_entrenamiento VARCHAR(100),
                horario_inicio TIME,
                horario_fin TIME,
                FOREIGN KEY (deportista_id) REFERENCES deportistas(id) ON DELETE CASCADE,
                FOREIGN KEY (espacio_id) REFERENCES espacios_entrenamiento(id) ON DELETE CASCADE
            )
        ");
        echo "<div class='text-green-600'>✅ Tabla deportista_espacios reparada.</div>";
    }

    // 5. LOGROS Fix
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS logros_deportivos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            deportista_id INT NOT NULL,
            evento VARCHAR(150),
            disciplina_id INT,
            categoria_id INT,
            modalidad VARCHAR(100),
            rama VARCHAR(50),
            representatividad VARCHAR(100),
            posicion VARCHAR(50),
            sede VARCHAR(100),
            fecha_logro DATE,
            evidencia VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // 6. Activity Logs (Important for save_registration.php line 269)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS logs_actividad (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            entidad_tipo VARCHAR(50),
            entidad_id INT,
            accion VARCHAR(50),
            detalles TEXT,
            fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<div class='text-green-600'>✅ Tabla 'logs_actividad' verificada.</div>";


    echo '</div>
          <div class="bg-gray-50 p-6 flex justify-center gap-4">
             <a href="modules/admin/dashboard.php" class="bg-slate-700 text-white px-6 py-3 rounded-xl font-bold hover:bg-slate-800 transition shadow-lg">
                Ir al Panel
             </a>
             <a href="modules/admin/espacios.php" class="bg-green-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-green-700 transition shadow-lg">
                Ir a Espacios
             </a>
          </div>';

} catch (PDOException $e) {
    echo "<div class='bg-red-50 p-4 rounded text-red-700 border-l-4 border-red-500'>
            <strong>❌ Error Fatal:</strong> " . $e->getMessage() . "
          </div></div></body></html>";
}
?>
