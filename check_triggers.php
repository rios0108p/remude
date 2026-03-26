<?php
require_once 'config/db.php';

try {
    echo "=== Triggers on 'documentos' ===\n";
    $stmt = $pdo->query("SHOW TRIGGERS LIKE 'documentos'");
    $triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($triggers)) {
        echo "No triggers found.\n";
    } else {
        foreach ($triggers as $t) {
            echo "Trigger: " . $t['Trigger'] . "\n";
            echo "Event: " . $t['Event'] . "\n";
            echo "Statement: " . $t['Statement'] . "\n";
            echo "---\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
