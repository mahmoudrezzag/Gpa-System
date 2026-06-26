<?php
// ============================================================
//  controllers/StudentController.php
// ============================================================
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/Semester.php';
require_once __DIR__ . '/../models/Enrollment.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Grade.php';
require_once __DIR__ . '/../models/GPA.php';

class StudentController {

    public function dashboard(): void {
        $studentId = $_SESSION['user_id'];
        $semester  = Semester::getActive();
        include __DIR__ . '/../views/student/dashboard.php';
    }

    public function history(): void {
        $studentId = $_SESSION['user_id'];
        include __DIR__ . '/../views/student/history.php';
    }
}