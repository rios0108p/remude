<?php
require_once __DIR__ . '/config/db.php';

try {
    // Check if test trainer already exists
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute(['entrenador.test@bacalar.gob.mx']);
    
    if ($check->fetch()) {
        echo "✅ El entrenador de prueba ya existe\n\n";
    } else {
        // Create test user
        $password = password_hash('TEBA850101HQTRNN09', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'entrenador')");
        $stmt->execute(['entrenador.test@bacalar.gob.mx', $password]);
        $userId = $pdo->lastInsertId();
        
        // Create trainer profile
        $stmt = $pdo->prepare("
            INSERT INTO entrenadores (
                user_id, curp, rfc, nombre, apellidos, apellido_paterno, apellido_materno,
                email, genero, sexo, fecha_nacimiento, telefono, celular,
                municipio_residencia, estatus, tipo_perfil
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'validado', 'entrenador')
        ");
        
        $stmt->execute([
            $userId,
            'TEBA850101HQTRNN09',
            'TEBA850101ABC',
            'Carlos Alberto',
            'Benítez Ávila',
            'Benítez',
            'Ávila',
            'entrenador.test@bacalar.gob.mx',
            'MASCULINO',
            'HOMBRE',
            '1985-01-01',
            '9831234567',
            '9831234567',
            'BACALAR',
        ]);
        
        echo "✅ Entrenador de prueba creado exitosamente\n\n";
    }
    
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "   CREDENCIALES DE ENTRENADOR DE PRUEBA\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    echo "👤 Nombre:     Carlos Alberto Benítez Ávila\n";
    echo "📧 Usuario:    entrenador.test@bacalar.gob.mx\n";
    echo "🔑 Contraseña: TEBA850101HQTRNN09\n";
    echo "📋 CURP:       TEBA850101HQTRNN09\n";
    echo "✅ Estatus:    VALIDADO\n\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "   CÓMO INICIAR SESIÓN\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    echo "1. Abre: http://localhost/Sistema_de_registro_de_%20entrenadores_municipal/login.php\n\n";
    echo "2. Ingresa:\n";
    echo "   Usuario:    entrenador.test@bacalar.gob.mx\n";
    echo "   Contraseña: TEBA850101HQTRNN09\n\n";
    echo "3. Haz clic en 'Iniciar Sesión'\n\n";
    echo "4. Podrás registrar deportistas desde tu panel\n\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
