<?php
require_once __DIR__ . '/config/db.php';

try {
    $pdo->exec("ALTER TABLE users ADD COLUMN username VARCHAR(100) NULL UNIQUE AFTER email;");
    echo "Column 'username' added to users table successfully.\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Column 'username' already exists in users table.\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
?>
