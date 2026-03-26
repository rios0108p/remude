<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Enforce Admin Access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die(json_encode(['success' => false, 'message' => 'Acceso no autorizado']));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $user_id = $_SESSION['user_id'];
        $nombre = trim($_POST['nombre']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // 1. Update Name in 'settings' table and Session
        if (!empty($nombre)) {
             // Save to DB
             $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES ('admin_name', ?) ON DUPLICATE KEY UPDATE setting_value = ?");
             $stmt->execute([$nombre, $nombre]);
             
             // Update Session
             $_SESSION['nombre'] = $nombre;
             $_SESSION['user_name'] = $nombre;
        }

        // 2. Update Password if provided
        if (!empty($password)) {
            if ($password !== $confirm_password) {
                throw new Exception("Las contraseñas no coinciden.");
            }
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hash, $user_id]);
        }
        
        // 3. Handle File Uploads
        $upload_dir = __DIR__ . '/../../assets/img/';
        
        // Function to handle upload
        function handleUpload($fileInputName, $settingKey, $targetFileName, $pdo, $dir) {
            if (isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] === UPLOAD_ERR_OK) {
                $tmp_name = $_FILES[$fileInputName]['tmp_name'];
                $name = basename($_FILES[$fileInputName]['name']);
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    throw new Exception("Formato de imagen no válido para $fileInputName");
                }
                
                $finalName = $targetFileName . '.' . $ext;
                $destination = $dir . $finalName;
                
                if (move_uploaded_file($tmp_name, $destination)) {
                    // Update setting
                    $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
                    $stmt->execute([$settingKey, $finalName, $finalName]);
                }
            }
        }

        handleUpload('foto_perfil', 'logo_sistema', 'logo_sistema_custom', $pdo, $upload_dir);
        handleUpload('logo_municipio', 'logo_municipio', 'logo_municipio_custom', $pdo, $upload_dir);

        header("Location: ../common/my_profile.php?msg=updated");
        exit;

    } catch (Exception $e) {
        header("Location: ../common/my_profile.php?error=" . urlencode($e->getMessage()));
        exit;
    }
}
?>
