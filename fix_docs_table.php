<?php
require_once 'config/db.php';

echo "=== Fixing documentos table schema ===\n\n";

try {
    // 1. Check if 'fecha_vencimiento' exists
    $stmt = $pdo->query("SHOW COLUMNS FROM documentos LIKE 'fecha_vencimiento'");
    if ($stmt->rowCount() == 0) {
        echo "Adding 'fecha_vencimiento' column...\n";
        $pdo->exec("ALTER TABLE documentos ADD COLUMN fecha_vencimiento DATE NULL AFTER ruta_archivo");
    } else {
        echo "'fecha_vencimiento' already exists.\n";
    }

    // 2. Check if 'archivo' exists (renamed/alias) or we should use 'ruta_archivo'
    // The schema says 'ruta_archivo', so code should use that. 
    // But if we want to be safe, we can check.
    
    // 3. Check 'fecha_carga' vs 'subido_en'
    $stmt = $pdo->query("SHOW COLUMNS FROM documentos LIKE 'fecha_carga'");
    if ($stmt->rowCount() == 0) {
        echo "Adding 'fecha_carga' column (as alias/copy of subido_en)...\n";
         $pdo->exec("ALTER TABLE documentos ADD COLUMN fecha_carga TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER subido_en");
    }

    echo "\nSchema updated successfully!\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
