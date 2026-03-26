<?php
require_once __DIR__ . '/config/db.php';

try {
    $pdo->beginTransaction();

    // 1. Alter 'deportistas' table with specific RedQ size columns
    $columns = [
        'talla_playera' => "VARCHAR(20) DEFAULT NULL",
        'talla_camisa' => "VARCHAR(20) DEFAULT NULL", // Separate from playera? UI shows both.
        'talla_pants' => "VARCHAR(20) DEFAULT NULL",
        'talla_short' => "VARCHAR(20) DEFAULT NULL",
        'talla_pantalon' => "VARCHAR(20) DEFAULT NULL",
        'talla_zapato' => "VARCHAR(20) DEFAULT NULL", // Generic or specific? UI shows Zapato, Tenis, Sandalia
        'talla_tenis' => "VARCHAR(20) DEFAULT NULL",
        'talla_sandalia' => "VARCHAR(20) DEFAULT NULL",
        'peso' => "VARCHAR(20) DEFAULT NULL",
        'estatura' => "VARCHAR(20) DEFAULT NULL",
        'cedar_residencia' => "VARCHAR(100) DEFAULT NULL" // From "CEDAR de Residencia"
    ];

    foreach ($columns as $col => $def) {
        try {
            $pdo->exec("ALTER TABLE deportistas ADD COLUMN $col $def");
            echo "Added column: $col to deportistas.<br>";
        } catch (PDOException $e) {
            echo "Column $col likely exists.<br>";
        }
    }

    // 2. Create 'logros_deportivos' table
    $sqlLogros = "CREATE TABLE IF NOT EXISTS logros_deportivos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        deportista_id INT NOT NULL,
        evento VARCHAR(200) NOT NULL,
        disciplina_id INT NULL,
        categoria_id INT NULL,
        modalidad VARCHAR(100) NULL,
        rama VARCHAR(50) NULL,
        representatividad VARCHAR(100) NULL,
        posicion VARCHAR(50) NULL,
        sede VARCHAR(150) NULL,
        fecha_logro DATE NULL,
        evidencia VARCHAR(255) NULL,
        periodo_id INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (deportista_id) REFERENCES deportistas(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($sqlLogros);
    echo "Created table: logros_deportivos.<br>";

    // 3. Create 'deportista_espacios' table
    $sqlEspacios = "CREATE TABLE IF NOT EXISTS deportista_espacios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        deportista_id INT NOT NULL,
        municipio VARCHAR(100) DEFAULT 'BACALAR',
        espacio_deportivo VARCHAR(200) NOT NULL,
        horario VARCHAR(100) NULL,
        comentario TEXT NULL,
        periodo_id INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (deportista_id) REFERENCES deportistas(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($sqlEspacios);
    echo "Created table: deportista_espacios.<br>";

    // 4. Create 'deportista_disciplinas_historial' table 
    // (UI shows 'Disciplinas del Deportista' table, implying 1:N. The main 'disciplina_id' in deportistas might be the "Primary/Current")
    $sqlDisciplinas = "CREATE TABLE IF NOT EXISTS deportista_disciplinas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        deportista_id INT NOT NULL,
        disciplina_id INT NOT NULL,
        categoria_id INT NULL,
        modalidad VARCHAR(100) NULL,
        nivel_deportivo VARCHAR(100) NULL,
        rama VARCHAR(50) NULL,
        representatividad VARCHAR(100) NULL,
        periodo_id INT NULL,
        entrenador_nombre VARCHAR(150) NULL,
        equipo VARCHAR(150) NULL,
        comentario TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (deportista_id) REFERENCES deportistas(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($sqlDisciplinas);
    echo "Created table: deportista_disciplinas.<br>";

    $pdo->commit();
    echo "Migration completed successfully.";

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
