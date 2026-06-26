<?php
// ============================================================
//  models/Semester.php
// ============================================================
require_once __DIR__ . '/../config.php';

class Semester {

    public static function all(): array {
        return db()->query('SELECT * FROM semesters ORDER BY id DESC')->fetchAll();
    }

    public static function findById(int $id): ?array {
        $stmt = db()->prepare('SELECT * FROM semesters WHERE id=?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function getActive(): ?array {
        $stmt = db()->query('SELECT * FROM semesters WHERE is_active=1 LIMIT 1');
        return $stmt->fetch() ?: null;
    }

    public static function create(string $label, string $academicYear): int {
        $stmt = db()->prepare('INSERT INTO semesters (label, academic_year) VALUES (?,?)');
        $stmt->execute([$label, $academicYear]);
        return (int) db()->lastInsertId();
    }

    public static function update(int $id, string $label, string $academicYear): void {
        $stmt = db()->prepare('UPDATE semesters SET label=?, academic_year=? WHERE id=?');
        $stmt->execute([$label, $academicYear, $id]);
    }

    public static function delete(int $id): void {
        $stmt = db()->prepare('DELETE FROM semesters WHERE id=?');
        $stmt->execute([$id]);
    }

    public static function setAllInactive(): void {
        db()->exec('UPDATE semesters SET is_active=0');
    }

    public static function setActive(int $id): void {
        $stmt = db()->prepare('UPDATE semesters SET is_active=1 WHERE id=?');
        $stmt->execute([$id]);
    }
}