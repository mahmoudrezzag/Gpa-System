<?php
require_once 'config.php';

try {
    // Disable foreign key checks to drop tables in any order
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

    $tables = ['gpa_records', 'grades', 'enrollments', 'assignments', 'courses', 'semesters', 'users'];
    foreach ($tables as $table) {
        $pdo->exec("DROP TABLE IF EXISTS $table");
        echo "Dropped table $table (if existed)\n";
    }

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    // Read and execute schema.sql
    $sql = file_get_contents('schema.sql');
    if ($sql === false) {
        throw new Exception("Could not read schema.sql");
    }

    $pdo->exec($sql);
    echo "Schema applied successfully.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
