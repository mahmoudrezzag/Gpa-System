<?php
// ============================================================
//  index.php  —  Front Controller
//  Routes every request via ?page= parameter
// ============================================================

session_start();
require_once 'config.php';

$page = $_GET['page'] ?? 'login';

// Auto-detect role from session for convenience
$role = $_SESSION['role'] ?? null;

// ── Route table ──────────────────────────────────────────────
if (in_array($page, ['login', 'logout'])) {
    require_once 'controllers/AuthController.php';
    $ctrl = new AuthController();
    if ($page === 'logout') $ctrl->logout();
    else                    $ctrl->login();

} elseif (str_starts_with($page, 'admin.')) {
    requireRole('admin');
    require_once 'controllers/AdminController.php';
    $ctrl = new AdminController();
    $action = substr($page, 6); // strip "admin."
    match ($action) {
        'dashboard'   => $ctrl->dashboard(),
        'semesters'   => $ctrl->semesters(),
        'saveSem'     => $ctrl->saveSemester(),
        'deleteSem'   => $ctrl->deleteSemester(),
        'toggleSem'   => $ctrl->toggleSemester(),
        'courses'     => $ctrl->courses(),
        'saveCourse'  => $ctrl->saveCourse(),
        'deleteCourse'=> $ctrl->deleteCourse(),
        'professors'  => $ctrl->professors(),
        'saveProf'    => $ctrl->saveProfessor(),
        'deleteProf'  => $ctrl->deleteProfessor(),
        'students'    => $ctrl->students(),
        'saveStud'    => $ctrl->saveStudent(),
        'deleteStud'  => $ctrl->deleteStudent(),
        'enrollments' => $ctrl->enrollments(),
        'saveEnroll'  => $ctrl->saveEnrollments(),
        'assignments' => $ctrl->assignments(),
        'saveAssign'  => $ctrl->saveAssignment(),
        'deleteAssign'=> $ctrl->deleteAssignment(),
        default       => $ctrl->dashboard(),
    };

} elseif (str_starts_with($page, 'professor.')) {
    requireRole('professor');
    require_once 'controllers/ProfessorController.php';
    $ctrl = new ProfessorController();
    $ctrl->grades();

} elseif (str_starts_with($page, 'student.')) {
    requireRole('student');
    require_once 'controllers/StudentController.php';
    $ctrl = new StudentController();
    $action = substr($page, 8); // strip "student."
    match ($action) {
        'dashboard' => $ctrl->dashboard(),
        'history'   => $ctrl->history(),
        default     => $ctrl->dashboard(),
    };

} else {
    header('Location: index.php?page=login');
    exit;
}