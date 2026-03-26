<?php
require_once __DIR__ . '/config/db.php';
session_start();

$email_to_test = 'entrenador@test.com';
$pass_to_test = 'password123';

echo "<h2>🕵️ Deep Login Trace</h2>";

try {
    // 1. Check DB Connection
    echo "1. Conexión DB: ✅ OK<br>";

    // 2. Fetch user exactly
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email_to_test]);
    $user = $stmt->fetch();

    if (!$user) {
        echo "2. Búsqueda de usuario: ❌ No se encontró '$email_to_test'<br>";
        
        // Let's see what users DO exist
        $all_users = $pdo->query("SELECT email FROM users")->fetchAll(PDO::FETCH_COLUMN);
        echo "   Usuarios existentes: " . implode(', ', $all_users) . "<br>";
    } else {
        echo "2. Búsqueda de usuario: ✅ Encontrado (ID: " . $user['id'] . ")<br>";
        echo "   Email exacto en DB: '<code>" . str_replace(' ', '&middot;', $user['email']) . "</code>' (Largo: " . strlen($user['email']) . ")<br>";
        
        // 3. Test Hashing
        $verify = password_verify($pass_to_test, $user['password']);
        echo "3. password_verify: " . ($verify ? "✅ EXITO" : "❌ FALLO") . "<br>";
        echo "   Hash en DB: <code>" . $user['password'] . "</code><br>";
        
        // 4. Test Role
        echo "4. Rol: " . $user['role'] . "<br>";
        
        // 5. Test SESSION
        $_SESSION['test_val'] = 'is_working';
        echo "5. Escribiendo en sesión: " . (isset($_SESSION['test_val']) ? "✅ OK" : "❌ FALLO") . "<br>";
    }

} catch (Exception $e) {
    echo "❌ ERROR FATAL: " . $e->getMessage();
}
?>
