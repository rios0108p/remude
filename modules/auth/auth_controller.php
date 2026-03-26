<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'login') {
        $identifier = trim($_POST['email']); // Can be email or username
        $password = $_POST['password'];

        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ? LIMIT 1");
            $stmt->execute([$identifier, $identifier]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['email'] = $user['email'];

                if ($user['role'] === 'admin') {
                    header("Location: " . BASE_URL . "/modules/admin/dashboard.php");
                } else {
                    header("Location: " . BASE_URL . "/modules/entrenadores/dashboard.php");
                }
                exit;
            } else {
                header("Location: login.php?error=invalid");
                exit;
            }

        } catch (PDOException $e) {
            die("Error de autenticación.");
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'logout') {
        session_destroy();
        header("Location: " . BASE_URL . "/index.php");
        exit;
    }
}
?>
