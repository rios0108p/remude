<?php
require_once __DIR__ . '/config/db.php';

echo "<h2>🧪 Creando Entrenador de Prueba (V3)</h2>";

try {
    $email = 'entrenador@test.com';
    $password_final = 'password123';
    $passHash = password_hash($password_final, PASSWORD_BCRYPT);

    // 1. Create/Update User (Force password update if exists)
    $stmt = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'entrenador') 
                           ON DUPLICATE KEY UPDATE password = VALUES(password), role = 'entrenador'");
    $stmt->execute([$email, $passHash]);
    
    // Self-Verification Test
    $st = $pdo->prepare("SELECT password FROM users WHERE email = ?");
    $st->execute([$email]);
    $stored_hash = $st->fetchColumn();
    $test_verify = password_verify($password_final, $stored_hash);

    // 2. Create Trainer Profile
    $stmt = $pdo->prepare("INSERT INTO entrenadores (user_id, curp, nombre, apellidos, genero, fecha_nacimiento, municipio_residencia, celular, email) 
                           VALUES ((SELECT id FROM users WHERE email=?), 'TEST1234567890ABCD', 'Juan', 'Pérez Test', 'Masculino', '1990-01-01', 'Bacalar', '9830000000', ?)
                           ON DUPLICATE KEY UPDATE id=id");
    $stmt->execute([$email, $email]);

    echo "✅ <b>Usuario de prueba creado exitosamente.</b><br>";
    echo "🧪 Prueba interna de hashing: " . ($test_verify ? "✅ EXITO" : "❌ FALLO") . "<br><br>";
    
    echo "<b>Credenciales para el Login:</b><br>";
    echo "📧 Correo: <code>$email</code><br>";
    echo "🔑 Contraseña: <code>$password_final</code><br><br>";
    
    echo "<div style='display: flex; gap: 10px;'>";
    echo "<a href='modules/auth/login.php' style='padding: 10px 20px; background: #0284c7; color: white; text-decoration: none; border-radius: 5px;'>Ir al Login Normal</a>";
    
    // Auto-login helper
    echo "<a href='debug_login.php?auto_login=1' style='padding: 10px 20px; background: #16a34a; color: white; text-decoration: none; border-radius: 5px;'>ENTRAR DIRECTO (Saltar Login)</a>";
    echo "</div>";

} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
