<?php
require_once 'config.php';
require_once 'models/User.php';

$username = 'admin';
$password = 'admin123';

$userModel = new User($pdo);
$user = $userModel->findByUsername($username);

if ($user) {
    echo "User found: " . $user['username'] . "\n";
    echo "Stored hash: " . $user['password'] . "\n";
    if (password_verify($password, $user['password'])) {
        echo "Login Successful!\n";
    } else {
        echo "Login Failed: Password mismatch.\n";
    }
} else {
    echo "User not found.\n";
}
?>
