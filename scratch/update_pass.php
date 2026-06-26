<?php
require_once 'config.php';
$hashed = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
$stmt->execute([$hashed, 'admin']);
echo "Rows affected: " . $stmt->rowCount() . "\n";
echo "New hash: " . $hashed . "\n";
?>
