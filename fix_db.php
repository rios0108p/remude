<?php
require_once __DIR__ . '/config/db.php';
try {
    echo "Attempting to fix tables...\n";
    
    // Check if columns exist first
    $deportistas_cols = $pdo->query("DESCRIBE deportistas")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('tipo_perfil', $deportistas_cols)) {
        echo "Adding tipo_perfil to deportistas...\n";
        $pdo->exec("ALTER TABLE deportistas ADD COLUMN tipo_perfil ENUM('deportista', 'entrenador', 'staff_tecnico', 'promotor_deportivo', 'motociclista') DEFAULT 'deportista'");
    }
    
    $entrenadores_cols = $pdo->query("DESCRIBE entrenadores")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('tipo_perfil', $entrenadores_cols)) {
        echo "Adding tipo_perfil to entrenadores...\n";
        $pdo->exec("ALTER TABLE entrenadores ADD COLUMN tipo_perfil ENUM('deportista', 'entrenador', 'staff_tecnico', 'promotor_deportivo', 'motociclista') DEFAULT 'entrenador'");
    }
    
    // Add other missing columns if any
    $academic_cols = ['nivel_estudios', 'institucion_escolar', 'carrera', 'grado_semestre', 'promedio_academico', 'matricula_atleta', 'foto_perfil'];
    foreach ($academic_cols as $col) {
        if (!in_array($col, $deportistas_cols)) {
            $type = ($col == 'promedio_academico') ? 'DECIMAL(4,2)' : 'VARCHAR(255)';
            if ($col == 'grado_semestre') $type = 'VARCHAR(50)';
            if ($col == 'nivel_estudios') $type = 'VARCHAR(100)';
            echo "Adding $col to deportistas...\n";
            $pdo->exec("ALTER TABLE deportistas ADD COLUMN $col $type");
        }
        if (!in_array($col, $entrenadores_cols)) {
            $type = ($col == 'promedio_academico') ? 'DECIMAL(4,2)' : 'VARCHAR(255)';
            if ($col == 'grado_semestre') $type = 'VARCHAR(50)';
            if ($col == 'nivel_estudios') $type = 'VARCHAR(100)';
            echo "Adding $col to entrenadores...\n";
            $pdo->exec("ALTER TABLE entrenadores ADD COLUMN $col $type");
        }
    }

    echo "Tables checked and fixed.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
