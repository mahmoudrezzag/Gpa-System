<?php
require_once 'config.php';

try {
    $stmt = $pdo->query("SELECT * FROM users");
    $users = $stmt->fetchAll();
    echo "Users in 'users' table:\n";
    foreach ($users as $user) {
        print_r($user);
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
