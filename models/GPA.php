<?php
// ============================================================
//  models/GPA.php
// ============================================================
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Grade.php';

class GPA {

    /** Weighted GPA = Σ(grade × credits) / Σcredits */
    public static function recompute(int $studentId, int $semesterId): void {
        $rows = Grade::getAllWithCredits($studentId, $semesterId);
        if (empty($rows)) return;

        $totalPoints  = 0.0;
        $totalCredits = 0;
        foreach ($rows as $row) {
            $totalPoints  += (float)$row['grade'] * (int)$row['credits'];
            $totalCredits += (int)$row['credits'];
        }
        if ($totalCredits === 0) return;

        $gpa = round($totalPoints / $totalCredits, 2);
        self::upsert($studentId, $semesterId, $gpa);
    }

    public static function get(int $studentId, int $semesterId): ?float {
        $stmt = db()->prepare(
            'SELECT gpa FROM gpa_records WHERE student_id=? AND semester_id=?'
        );
        $stmt->execute([$studentId, $semesterId]);
        $row = $stmt->fetch();
        return $row ? (float)$row['gpa'] : null;
    }

    public static function upsert(int $studentId, int $semesterId, float $gpa): void {
        $stmt = db()->prepare(
            'INSERT INTO gpa_records (student_id, semester_id, gpa) VALUES (?,?,?)
             ON DUPLICATE KEY UPDATE gpa=VALUES(gpa)'
        );
        $stmt->execute([$studentId, $semesterId, $gpa]);
    }

    public static function deleteByStudent(int $studentId): void {
        $stmt = db()->prepare('DELETE FROM gpa_records WHERE student_id=?');
        $stmt->execute([$studentId]);
    }

    /** Average GPA per semester across all students (for admin chart) */
    public static function avgPerSemester(): array {
        $sql = 'SELECT s.label, s.academic_year, ROUND(AVG(r.gpa),2) AS avg_gpa
                FROM gpa_records r
                JOIN semesters s ON s.id = r.semester_id
                GROUP BY r.semester_id
                ORDER BY r.semester_id';
        return db()->query($sql)->fetchAll();
    }
}