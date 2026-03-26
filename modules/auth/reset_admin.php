<?php
require_once __DIR__ . '/../../config/db.php';

echo "<h1>Restableciendo Usuario Administrador...</h1>";

try {
    // 1. Delete existing admin
    $pdo->query("DELETE FROM users WHERE email = 'admin@bacalar.gob.mx'");
    echo "<p>Usuario anterior eliminado (si existía).</p>";

    // 2. Create new hash
    $password = 'admin123';
    $hash = password_hash($password, PASSWORD_BCRYPT);
    
    echo "<p>Generando nuevo hash para contraseña: <strong>$password</strong></p>";

    // 3. Insert new admin
    $stmt = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'admin')");
    $stmt->execute(['admin@bacalar.gob.mx', $hash]);
    
    echo "<p style='color: green; font-weight: bold;'>¡Administrador creado exitosamente!</p>";
    echo "<p>Usuario: admin@bacalar.gob.mx<br>Contraseña: admin123</p>";
    echo "<p><a href='login.php'>Ir al Login</a></p>";

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
