<?php
require_once 'config.php';
$stmt = $pdo->query('SELECT username, role, name FROM users');
while($row = $stmt->fetch()) {
    echo "Username: " . $row['username'] . " | Role: " . $row['role'] . " | Name: " . $row['name'] . "\n";
}
?>
