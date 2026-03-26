<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP
$db   = 'municipal_sports_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "=== Table: documentos ===\n";
$result = $conn->query("DESCRIBE documentos");
if ($result) {
    while($row = $result->fetch_assoc()) {
        echo "Field: " . $row['Field'] . " | Type: " . $row['Type'] . "\n";
    }
} else {
    echo "Error describing table: " . $conn->error . "\n";
}

$conn->close();
?>
