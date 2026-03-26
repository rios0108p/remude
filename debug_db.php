<?php
require_once __DIR__ . '/config/db.php';
try {
    echo "Testing query on deportistas...\n";
    $stmt = $pdo->query("SELECT tipo_perfil FROM deportistas LIMIT 1");
    echo "Success for deportistas!\n";
    
    echo "Testing query on entrenadores...\n";
    $stmt = $pdo->query("SELECT tipo_perfil FROM entrenadores LIMIT 1");
    echo "Success for entrenadores!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
