<?php
// ============================================================
//  controllers/AdminController.php
// ============================================================
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Semester.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Enrollment.php';
require_once __DIR__ . '/../models/Assignment.php';
require_once __DIR__ . '/../models/Grade.php';
require_once __DIR__ . '/../models/GPA.php';

class AdminController {

    // ── Dashboard ─────────────────────────────────────────────
    public function dashboard(): void {
        $stats = [
            'students'    => count(User::allByRole('student')),
            'professors'  => count(User::allByRole('professor')),
            'semesters'   => count(Semester::all()),
            'courses'     => count(Course::all()),
        ];
        $avgGpa = GPA::avgPerSemester();
        include __DIR__ . '/../views/admin/dashboard.php';
    }

    // ── Semesters ─────────────────────────────────────────────
    public function semesters(): void {
        $semesters = Semester::all();
        include __DIR__ . '/../views/admin/semesters.php';
    }

    public function saveSemester(): void {
        $label = trim($_POST['label'] ?? '');
        $year  = trim($_POST['academic_year'] ?? '');
        $id    = !empty($_POST['id']) ? (int)$_POST['id'] : null;

        if ($label === '' || $year === '') {
            flash('danger', 'Label and academic year are required.');
        } else {
            if ($id === null) Semester::create($label, $year);
            else              Semester::update($id, $label, $year);
            flash('success', 'Semester saved.');
        }
        header('Location: index.php?page=admin.semesters'); exit;
    }

    public function deleteSemester(): void {
        $id = (int)($_POST['id'] ?? 0);
        if (Course::countBySemester($id) > 0) {
            flash('danger', 'Cannot delete: semester has linked courses.');
        } else {
            Semester::delete($id);
            flash('success', 'Semester deleted.');
        }
        header('Location: index.php?page=admin.semesters'); exit;
    }

    public function toggleSemester(): void {
        $id = (int)($_POST['id'] ?? 0);
        Semester::setAllInactive();
        Semester::setActive($id);
        flash('success', 'Active semester updated.');
        header('Location: index.php?page=admin.semesters'); exit;
    }

    // ── Courses ───────────────────────────────────────────────
    public function courses(): void {
        $courses   = Course::all();
        $semesters = Semester::all();
        include __DIR__ . '/../views/admin/courses.php';
    }

    public function saveCourse(): void {
        $name    = trim($_POST['name'] ?? '');
        $credits = (int)($_POST['credits'] ?? 0);
        $semId   = (int)($_POST['semester_id'] ?? 0);
        $id      = !empty($_POST['id']) ? (int)$_POST['id'] : null;

        if ($name === '' || $credits <= 0 || $semId === 0) {
            flash('danger', 'All fields are required and credits must be positive.');
        } else {
            if ($id === null) Course::create($name, $credits, $semId);
            else              Course::update($id, $name, $credits, $semId);
            flash('success', 'Course saved.');
        }
        header('Location: index.php?page=admin.courses'); exit;
    }

    public function deleteCourse(): void {
        $id = (int)($_POST['id'] ?? 0);
        if (Grade::countByCourse($id) > 0) {
            flash('danger', 'Cannot delete: grades exist for this course.');
        } else {
            Course::delete($id);
            flash('success', 'Course deleted.');
        }
        header('Location: index.php?page=admin.courses'); exit;
    }

    // ── Professors ────────────────────────────────────────────
    public function professors(): void {
        $professors = User::allByRole('professor');
        include __DIR__ . '/../views/admin/professors.php';
    }

    public function saveProfessor(): void {
        $this->saveUser('professor', 'admin.professors');
    }

    public function deleteProfessor(): void {
        $id = (int)($_POST['id'] ?? 0);
        Assignment::deleteByProfessor($id);
        User::delete($id);
        flash('success', 'Professor deleted.');
        header('Location: index.php?page=admin.professors'); exit;
    }

    // ── Students ──────────────────────────────────────────────
    public function students(): void {
        $students = User::allByRole('student');
        include __DIR__ . '/../views/admin/students.php';
    }

    public function saveStudent(): void {
        $this->saveUser('student', 'admin.students');
    }

    public function deleteStudent(): void {
        $id = (int)($_POST['id'] ?? 0);
        Grade::deleteByStudent($id);
        GPA::deleteByStudent($id);
        Enrollment::deleteByStudent($id);
        User::delete($id);
        flash('success', 'Student deleted.');
        header('Location: index.php?page=admin.students'); exit;
    }

    // ── Enrollments ───────────────────────────────────────────
    public function enrollments(): void {
        $students  = User::allByRole('student');
        $semesters = Semester::all();
        $selected  = null;
        $enrolled  = [];
        if (!empty($_GET['student_id'])) {
            $selected = User::findById((int)$_GET['student_id']);
            $enrolled = Enrollment::getSemesterIds((int)$_GET['student_id']);
        }
        include __DIR__ . '/../views/admin/enrollments.php';
    }

    public function saveEnrollments(): void {
        $studentId = (int)($_POST['student_id'] ?? 0);
        $newIds    = array_map('intval', $_POST['semester_ids'] ?? []);
        $currentIds = Enrollment::getSemesterIds($studentId);

        $toAdd    = array_diff($newIds, $currentIds);
        $toRemove = array_diff($currentIds, $newIds);

        foreach ($toAdd as $semId) Enrollment::create($studentId, $semId);

        $warnings = [];
        foreach ($toRemove as $semId) {
            if (Grade::countByStudentSemester($studentId, $semId) > 0) {
                $warnings[] = $semId;
            } else {
                Enrollment::delete($studentId, $semId);
            }
        }

        $msg = 'Enrollments saved.';
        if ($warnings) $msg .= ' Could not remove ' . count($warnings) . ' semester(s) with existing grades.';
        flash($warnings ? 'warning' : 'success', $msg);
        header('Location: index.php?page=admin.enrollments&student_id=' . $studentId); exit;
    }

    // ── Assignments ───────────────────────────────────────────
    public function assignments(): void {
        $assignments = Assignment::all();
        $professors  = User::allByRole('professor');
        $semesters   = Semester::all();
        $courses     = Course::all();
        include __DIR__ . '/../views/admin/assignments.php';
    }

    public function saveAssignment(): void {
        $profId   = (int)($_POST['professor_id'] ?? 0);
        $courseId = (int)($_POST['course_id'] ?? 0);
        $semId    = (int)($_POST['semester_id'] ?? 0);

        if (Assignment::courseAlreadyAssigned($courseId, $semId)) {
            flash('danger', 'This course already has a professor assigned for this semester.');
        } else {
            Assignment::create($profId, $courseId, $semId);
            flash('success', 'Assignment created.');
        }
        header('Location: index.php?page=admin.assignments'); exit;
    }

    public function deleteAssignment(): void {
        Assignment::delete((int)($_POST['id'] ?? 0));
        flash('success', 'Assignment removed.');
        header('Location: index.php?page=admin.assignments'); exit;
    }

    // ── Private helpers ───────────────────────────────────────
    private function saveUser(string $role, string $redirect): void {
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $id    = !empty($_POST['id']) ? (int)$_POST['id'] : null;

        if ($name === '' || $email === '') {
            flash('danger', 'Name and email are required.');
            header("Location: index.php?page=$redirect"); exit;
        }
        if (User::emailExists($email, $id)) {
            flash('danger', 'Email already in use.');
            header("Location: index.php?page=$redirect"); exit;
        }
        if ($id === null) {
            if ($pass === '') {
                flash('danger', 'Password is required for new accounts.');
                header("Location: index.php?page=$redirect"); exit;
            }
            User::create($name, $email, password_hash($pass, PASSWORD_BCRYPT), $role);
        } else {
            User::update($id, $name, $email);
            if ($pass !== '') User::updatePassword($id, password_hash($pass, PASSWORD_BCRYPT));
        }
        flash('success', ucfirst($role) . ' saved.');
        header("Location: index.php?page=$redirect"); exit;
    }
}