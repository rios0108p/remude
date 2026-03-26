<?php
require_once __DIR__ . '/config/db.php';

try {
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
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (deportista_id) REFERENCES deportistas(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS espacios_entrenamiento (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(150) NOT NULL,
            ubicacion VARCHAR(255),
            municipio VARCHAR(100) DEFAULT 'BACALAR',
            disciplinas_admitidas VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS deportista_espacios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            deportista_id INT NOT NULL,
            espacio_id INT NOT NULL,
            dias_entrenamiento VARCHAR(100),
            horario_inicio TIME,
            horario_fin TIME,
            FOREIGN KEY (deportista_id) REFERENCES deportistas(id) ON DELETE CASCADE,
            FOREIGN KEY (espacio_id) REFERENCES espacios_entrenamiento(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS deportista_disciplinas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            deportista_id INT NOT NULL,
            disciplina_id INT NOT NULL,
            anio_inicio INT,
            nivel ENUM('Amateur', 'Profesional', 'Alto Rendimiento') DEFAULT 'Amateur',
            FOREIGN KEY (deportista_id) REFERENCES deportistas(id) ON DELETE CASCADE,
            FOREIGN KEY (disciplina_id) REFERENCES disciplinas(id) ON DELETE CASCADE
        );
        
        -- Seed some spaces if empty
        INSERT IGNORE INTO espacios_entrenamiento (nombre, ubicacion) VALUES 
        ('Unidad Deportiva Serapio Flota', 'Colonia Centro'),
        ('Domo de la Colosio', 'Colonia Luis Donaldo Colosio'),
        ('Campo de Béisbol Idelfonso Vera', 'Colonia Centro');
    ");
    echo "Tablas creadas correctamente.";
} catch (PDOException $e) {
    die("Error al migrar: " . $e->getMessage());
}
