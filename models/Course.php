<?php
// ============================================================
//  models/Course.php
// ============================================================
require_once __DIR__ . '/../config.php';

class Course {

    public static function all(): array {
        $sql = 'SELECT c.*, s.label AS sem_label, s.academic_year
                FROM courses c
                JOIN semesters s ON s.id = c.semester_id
                ORDER BY c.semester_id, c.name';
        return db()->query($sql)->fetchAll();
    }

    public static function getBySemester(int $semesterId): array {
        $stmt = db()->prepare('SELECT * FROM courses WHERE semester_id=? ORDER BY name');
        $stmt->execute([$semesterId]);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array {
        $stmt = db()->prepare('SELECT * FROM courses WHERE id=?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(string $name, int $credits, int $semesterId): int {
        $stmt = db()->prepare('INSERT INTO courses (name, credits, semester_id) VALUES (?,?,?)');
        $stmt->execute([$name, $credits, $semesterId]);
        return (int) db()->lastInsertId();
    }

    public static function update(int $id, string $name, int $credits, int $semesterId): void {
        $stmt = db()->prepare('UPDATE courses SET name=?, credits=?, semester_id=? WHERE id=?');
        $stmt->execute([$name, $credits, $semesterId, $id]);
    }

    public static function delete(int $id): void {
        $stmt = db()->prepare('DELETE FROM courses WHERE id=?');
        $stmt->execute([$id]);
    }

    public static function countBySemester(int $semesterId): int {
        $stmt = db()->prepare('SELECT COUNT(*) FROM courses WHERE semester_id=?');
        $stmt->execute([$semesterId]);
        return (int) $stmt->fetchColumn();
    }
}