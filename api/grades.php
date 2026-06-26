<?php
/**
 * Grades API
 */
require_once '../config.php';
requireRole('professor');

$courseModel = new Course($pdo);
$gradeModel = new Grade($pdo);

$action = isset($_GET['action']) ? $_GET['action'] : '';

header('Content-Type: application/json');

switch ($action) {
    case 'get_courses':
        $semester_id = $_GET['semester_id'];
        $courses = $courseModel->getAssignedToProfessor($_SESSION['user_id'], $semester_id);
        echo json_encode($courses);
        break;

    case 'get_students':
        $course_id = $_GET['course_id'];
        $semester_id = $_GET['semester_id'];
        
        // Ownership validation: Is this professor assigned to this course/semester?
        $assigned = $pdo->prepare("SELECT id FROM assignments WHERE professor_id = ? AND course_id = ? AND semester_id = ?");
        $assigned->execute([$_SESSION['user_id'], $course_id, $semester_id]);
        if (!$assigned->fetch()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden - You are not assigned to this course.']);
            exit;
        }

        $students = $gradeModel->getStudentsWithGrades($course_id, $semester_id);
        echo json_encode($students);
        break;

    case 'save_grades':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $course_id = $data['course_id'];
            $semester_id = $data['semester_id'];
            $student_grades = $data['grades'];

            // Ownership validation
            $assigned = $pdo->prepare("SELECT id FROM assignments WHERE professor_id = ? AND course_id = ? AND semester_id = ?");
            $assigned->execute([$_SESSION['user_id'], $course_id, $semester_id]);
            if (!$assigned->fetch()) {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                exit;
            }

            if ($gradeModel->saveBatch($course_id, $semester_id, $_SESSION['user_id'], $student_grades)) {
                echo json_encode(['success' => true]);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Failed to save grades.']);
            }
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
        break;
}
