<?php
/**
 * Migration: Advanced Digital Infrastructure
 * Adds support for QR verification, Notifications, and Audit Logs.
 */

require_once __DIR__ . '/config/db.php';

try {
    // 1. Add verification_uuid to profiles if not exists
    echo "Adding verification UUIDs to profiles...\n";
    
    $tables = ['entrenadores', 'deportistas'];
    foreach ($tables as $table) {
        // Check if column exists
        $check = $pdo->query("SHOW COLUMNS FROM $table LIKE 'verification_uuid'");
        if (!$check->fetch()) {
            $pdo->exec("ALTER TABLE $table ADD COLUMN verification_uuid VARCHAR(64) UNIQUE AFTER curp");
            echo "- Column verification_uuid added to $table.\n";
            
            // Populate existing records with random UUIDs
            $stmt = $pdo->query("SELECT id FROM $table WHERE verification_uuid IS NULL");
            $update = $pdo->prepare("UPDATE $table SET verification_uuid = ? WHERE id = ?");
            while ($row = $stmt->fetch()) {
                $uuid = bin2hex(random_bytes(16)); // Simple 32-char hex string as UUID
                $update->execute([$uuid, $row['id']]);
            }
            echo "- Populated existing $table with UUIDs.\n";
        }
    }

    // 2. Create Notifications Table
    echo "Creating notifications table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        title VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
        is_read TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    echo "- Table notifications ready.\n";

    // 3. Create Audit Logs Table
    echo "Creating audit_logs table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS audit_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        admin_id INT NOT NULL,
        action VARCHAR(100) NOT NULL,
        target_type VARCHAR(50),
        target_id INT,
        details TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    echo "- Table audit_logs ready.\n";

    echo "\nMigration completed successfully!\n";

} catch (Exception $e) {
    die("\nMigration failed: " . $e->getMessage() . "\n");
}
