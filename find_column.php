<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'municipal_sports_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$tables = $conn->query("SHOW TABLES");
while($table = $tables->fetch_row()) {
    $t = $table[0];
    echo "=== Table: $t ===\n";
    $cols = $conn->query("DESCRIBE $t");
    while($col = $cols->fetch_assoc()) {
        if (stripos($col['Field'], 'archivo') !== false) {
            echo "MATCH: " . $col['Field'] . "\n";
        }
    }
}

$conn->close();
?>
