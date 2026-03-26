<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/config.php';

// Auto-login Logic
if (isset($_GET['auto_login'])) {
    $email = 'entrenador@test.com';
    
    $stmt = $pdo->prepare("SELECT id, email, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];
        
        echo "✅ Sesión forzada para <b>$email</b>.<br>";
        echo "Redirigiendo al panel en 2 segundos...<br>";
        header("Refresh: 2; url=" . BASE_URL . "/modules/entrenadores/dashboard.php");
        exit;
    } else {
        die("❌ Error: Primero debes crear el usuario con create_test_user.php");
    }
}

// ... rest of diagnostic code ...
$email_diag = 'entrenador@test.com';
$password_diag = 'password123';
echo "<h2>🕵️ Diagnóstico de Login</h2>";
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email_diag]);
    $user = $stmt->fetch();
    if (!$user) {
        echo "❌ Usuario no encontrado.<br>";
    } else {
        echo "✅ Usuario encontrado.<br>";
        echo "🧪 password_verify: " . (password_verify($password_diag, $user['password']) ? "✅ OK" : "❌ FALLO") . "<br>";
    }
} catch (PDOException $e) { echo "Error: " . $e->getMessage(); }
?>
