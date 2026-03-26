<?php
/**
 * Script de Migración Simplificado
 * Ejecuta las migraciones usando la conexión existente del sistema
 */

require_once __DIR__ . '/../config/db.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Migración de Base de Datos</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; }
        .success { color: #10b981; }
        .warning { color: #f59e0b; }
        .error { color: #ef4444; }
        .step { padding: 10px; margin: 10px 0; border-left: 4px solid #ddd; }
        .step.success { border-color: #10b981; background: #f0fdf4; }
        .step.warning { border-color: #f59e0b; background: #fffbeb; }
        .step.error { border-color: #ef4444; background: #fef2f2; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔄 Migración de Base de Datos</h2>
        <p>Ejecutando migraciones para el sistema mejorado de registro...</p>
        
        <?php
        $errors = [];
        $warnings = [];
        $successes = [];
        
        // 1. Agregar columnas a tabla deportistas
        echo "<div class='step'><strong>1. Agregando columnas a tabla deportistas...</strong><br>";
        $sql = "ALTER TABLE deportistas
            ADD COLUMN tipo_perfil ENUM('deportista', 'entrenador', 'staff_tecnico', 'promotor_deportivo', 'motociclista') DEFAULT 'deportista',
            ADD COLUMN nivel_estudios VARCHAR(100),
            ADD COLUMN institucion_escolar VARCHAR(255),
            ADD COLUMN carrera VARCHAR(255),
            ADD COLUMN grado_semestre VARCHAR(50),
            ADD COLUMN promedio_academico DECIMAL(4,2),
            ADD COLUMN matricula_atleta VARCHAR(100),
            ADD COLUMN foto_perfil VARCHAR(255)";
        
        try {
            $pdo->exec($sql);
            echo "<span class='success'>✓ Columnas agregadas exitosamente</span></div>";
            $successes[] = "Columnas agregadas a deportistas";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
                echo "<span class='warning'>⚠ Las columnas ya existen</span></div>";
                $warnings[] = "Columnas ya existen en deportistas";
            } else {
                echo "<span class='error'>✗ Error: " . $e->getMessage() . "</span></div>";
                $errors[] = "Error en deportistas: " . $e->getMessage();
            }
        }
        
        // 2. Agregar columnas a tabla entrenadores
        echo "<div class='step'><strong>2. Agregando columnas a tabla entrenadores...</strong><br>";
        $sql = "ALTER TABLE entrenadores
            ADD COLUMN tipo_perfil ENUM('deportista', 'entrenador', 'staff_tecnico', 'promotor_deportivo', 'motociclista') DEFAULT 'entrenador',
            ADD COLUMN nivel_estudios VARCHAR(100),
            ADD COLUMN institucion_escolar VARCHAR(255),
            ADD COLUMN carrera VARCHAR(255),
            ADD COLUMN grado_semestre VARCHAR(50),
            ADD COLUMN promedio_academico DECIMAL(4,2),
            ADD COLUMN matricula_atleta VARCHAR(100),
            ADD COLUMN foto_perfil VARCHAR(255)";
        
        try {
            $pdo->exec($sql);
            echo "<span class='success'>✓ Columnas agregadas exitosamente</span></div>";
            $successes[] = "Columnas agregadas a entrenadores";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
                echo "<span class='warning'>⚠ Las columnas ya existen</span></div>";
                $warnings[] = "Columnas ya existen en entrenadores";
            } else {
                echo "<span class='error'>✗ Error: " . $e->getMessage() . "</span></div>";
                $errors[] = "Error en entrenadores: " . $e->getMessage();
            }
        }
        
        // 3. Crear tabla de cursos
        echo "<div class='step'><strong>3. Creando tabla de cursos...</strong><br>";
        $sql = "CREATE TABLE IF NOT EXISTS cursos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            entrenador_id INT NOT NULL,
            nombre_curso VARCHAR(255) NOT NULL,
            institucion VARCHAR(255),
            fecha_inicio DATE,
            fecha_fin DATE,
            duracion_horas INT,
            certificado VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (entrenador_id) REFERENCES entrenadores(id) ON DELETE CASCADE,
            INDEX idx_entrenador (entrenador_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        try {
            $pdo->exec($sql);
            echo "<span class='success'>✓ Tabla creada exitosamente</span></div>";
            $successes[] = "Tabla cursos creada";
        } catch (PDOException $e) {
            echo "<span class='warning'>⚠ " . $e->getMessage() . "</span></div>";
            $warnings[] = "Tabla cursos: " . $e->getMessage();
        }
        
        // 4. Crear tabla de deportistas destacados
        echo "<div class='step'><strong>4. Creando tabla de deportistas destacados...</strong><br>";
        $sql = "CREATE TABLE IF NOT EXISTS deportistas_destacados (
            id INT AUTO_INCREMENT PRIMARY KEY,
            entrenador_id INT NOT NULL,
            deportista_id INT NOT NULL,
            logros TEXT,
            fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (entrenador_id) REFERENCES entrenadores(id) ON DELETE CASCADE,
            FOREIGN KEY (deportista_id) REFERENCES deportistas(id) ON DELETE CASCADE,
            INDEX idx_entrenador (entrenador_id),
            INDEX idx_deportista (deportista_id),
            UNIQUE KEY unique_entrenador_deportista (entrenador_id, deportista_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        try {
            $pdo->exec($sql);
            echo "<span class='success'>✓ Tabla creada exitosamente</span></div>";
            $successes[] = "Tabla deportistas_destacados creada";
        } catch (PDOException $e) {
            echo "<span class='warning'>⚠ " . $e->getMessage() . "</span></div>";
            $warnings[] = "Tabla deportistas_destacados: " . $e->getMessage();
        }
        
        // 5. Crear tabla de logs de actividad
        echo "<div class='step'><strong>5. Creando tabla de logs de actividad...</strong><br>";
        $sql = "CREATE TABLE IF NOT EXISTS logs_actividad (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            entidad_tipo ENUM('deportista', 'entrenador', 'otro') NOT NULL,
            entidad_id INT,
            accion VARCHAR(100) NOT NULL,
            detalles TEXT,
            fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        try {
            $pdo->exec($sql);
            echo "<span class='success'>✓ Tabla creada exitosamente</span></div>";
            $successes[] = "Tabla logs_actividad creada";
        } catch (PDOException $e) {
            echo "<span class='warning'>⚠ " . $e->getMessage() . "</span></div>";
            $warnings[] = "Tabla logs_actividad: " . $e->getMessage();
        }

        // 6. Crear directorio para fotos de perfil
        echo "<div class='step'><strong>6. Creando directorio para fotos de perfil...</strong><br>";
        $uploadDir = __DIR__ . '/../uploads/fotos_perfil';
        if (!file_exists($uploadDir)) {
            if (mkdir($uploadDir, 0755, true)) {
                echo "<span class='success'>✓ Directorio creado: uploads/fotos_perfil</span></div>";
                $successes[] = "Directorio fotos_perfil creado";
            } else {
                echo "<span class='error'>✗ No se pudo crear el directorio</span></div>";
                $errors[] = "No se pudo crear directorio fotos_perfil";
            }
        } else {
            echo "<span class='warning'>⚠ El directorio ya existe</span></div>";
            $warnings[] = "Directorio fotos_perfil ya existe";
        }
        
        // Resumen
        echo "<hr style='margin: 30px 0;'>";
        echo "<h3>📊 Resumen de Migración</h3>";
        echo "<p><strong class='success'>✓ Exitosos:</strong> " . count($successes) . "</p>";
        echo "<p><strong class='warning'>⚠ Advertencias:</strong> " . count($warnings) . "</p>";
        echo "<p><strong class='error'>✗ Errores:</strong> " . count($errors) . "</p>";
        
        if (count($errors) == 0) {
            echo "<div class='step success'><strong>✅ Migración completada exitosamente!</strong><br>";
            echo "El sistema está listo para usar las nuevas funcionalidades.</div>";
        } else {
            echo "<div class='step error'><strong>❌ La migración tuvo errores</strong><br>";
            echo "Por favor revisa los mensajes anteriores.</div>";
        }
        ?>
        
        <p style="margin-top: 30px;">
            <a href="../index.php" style="display: inline-block; padding: 10px 20px; background: #60021c; color: white; text-decoration: none; border-radius: 5px;">← Volver al inicio</a>
        </p>
    </div>
</body>
</html>
