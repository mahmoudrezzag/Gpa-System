<?php
// ============================================================
//  models/Assignment.php
// ============================================================
require_once __DIR__ . '/../config.php';

class Assignment {

    public static function all(): array {
        $sql = 'SELECT a.*, u.name AS prof_name, c.name AS course_name,
                       s.label AS sem_label, s.academic_year
                FROM assignments a
                JOIN users u ON u.id = a.professor_id
                JOIN courses c ON c.id = a.course_id
                JOIN semesters s ON s.id = a.semester_id
                ORDER BY a.id DESC';
        return db()->query($sql)->fetchAll();
    }

    public static function getByProfessor(int $professorId): array {
        $stmt = db()->prepare(
            'SELECT a.*, c.name AS course_name, c.credits,
                    s.label AS sem_label, s.academic_year, s.id AS sem_id
             FROM assignments a
             JOIN courses c ON c.id = a.course_id
             JOIN semesters s ON s.id = a.semester_id
             WHERE a.professor_id = ?'
        );
        $stmt->execute([$professorId]);
        return $stmt->fetchAll();
    }

    public static function getSemestersByProfessor(int $professorId): array {
        $stmt = db()->prepare(
            'SELECT DISTINCT s.* FROM semesters s
             JOIN assignments a ON a.semester_id = s.id
             WHERE a.professor_id = ?
             ORDER BY s.id DESC'
        );
        $stmt->execute([$professorId]);
        return $stmt->fetchAll();
    }

    public static function getCoursesByProfessorAndSemester(int $professorId, int $semesterId): array {
        $stmt = db()->prepare(
            'SELECT c.* FROM courses c
             JOIN assignments a ON a.course_id = c.id
             WHERE a.professor_id = ? AND a.semester_id = ?
             ORDER BY c.name'
        );
        $stmt->execute([$professorId, $semesterId]);
        return $stmt->fetchAll();
    }

    public static function exists(int $professorId, int $courseId, int $semesterId): bool {
        $stmt = db()->prepare(
            'SELECT id FROM assignments WHERE professor_id=? AND course_id=? AND semester_id=?'
        );
        $stmt->execute([$professorId, $courseId, $semesterId]);
        return (bool) $stmt->fetch();
    }

    public static function courseAlreadyAssigned(int $courseId, int $semesterId): bool {
        $stmt = db()->prepare(
            'SELECT id FROM assignments WHERE course_id=? AND semester_id=?'
        );
        $stmt->execute([$courseId, $semesterId]);
        return (bool) $stmt->fetch();
    }

    public static function create(int $professorId, int $courseId, int $semesterId): void {
        $stmt = db()->prepare(
            'INSERT INTO assignments (professor_id, course_id, semester_id) VALUES (?,?,?)'
        );
        $stmt->execute([$professorId, $courseId, $semesterId]);
    }

    public static function delete(int $id): void {
        $stmt = db()->prepare('DELETE FROM assignments WHERE id=?');
        $stmt->execute([$id]);
    }

    public static function deleteByProfessor(int $professorId): void {
        $stmt = db()->prepare('DELETE FROM assignments WHERE professor_id=?');
        $stmt->execute([$professorId]);
    }
}