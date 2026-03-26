<?php
require_once __DIR__ . '/config/db.php';
$stmt = $pdo->query("SELECT email, role FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>";
print_r($users);
echo "</pre>";
?>
