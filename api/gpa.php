<?php
/**
 * GPA API
 */
require_once '../config.php';
requireRole('student');

$gpaModel = new GPA($pdo);

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'get_history':
        header('Content-Type: application/json');
        echo json_encode($gpaModel->getHistory($_SESSION['user_id']));
        break;

    case 'export_csv':
        $history = $gpaModel->getHistory($_SESSION['user_id']);
        $cumulative = $gpaModel->getCumulativeGPA($_SESSION['user_id']);
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="academic_history.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Academic History for ' . $_SESSION['name']]);
        fputcsv($output, []);
        fputcsv($output, ['Semester', 'GPA']);
        
        foreach ($history as $row) {
            fputcsv($output, [$row['semester_name'], $row['gpa']]);
        }
        
        fputcsv($output, []);
        fputcsv($output, ['Cumulative GPA', $cumulative]);
        fclose($output);
        exit;

    default:
        header('Content-Type: application/json');
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
        break;
}
