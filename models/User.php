<?php
// ============================================================
//  models/User.php
// ============================================================
require_once __DIR__ . '/../config.php';

class User {

    public static function findByEmail(string $email): ?array {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findById(int $id): ?array {
        $stmt = db()->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function allByRole(string $role): array {
        $stmt = db()->prepare('SELECT * FROM users WHERE role = ? ORDER BY name');
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }

    public static function create(string $name, string $email, string $hashedPassword, string $role): int {
        $stmt = db()->prepare('INSERT INTO users (name, email, password, role) VALUES (?,?,?,?)');
        $stmt->execute([$name, $email, $hashedPassword, $role]);
        return (int) db()->lastInsertId();
    }

    public static function update(int $id, string $name, string $email): void {
        $stmt = db()->prepare('UPDATE users SET name=?, email=? WHERE id=?');
        $stmt->execute([$name, $email, $id]);
    }

    public static function updatePassword(int $id, string $hashedPassword): void {
        $stmt = db()->prepare('UPDATE users SET password=? WHERE id=?');
        $stmt->execute([$hashedPassword, $id]);
    }

    public static function delete(int $id): void {
        $stmt = db()->prepare('DELETE FROM users WHERE id=?');
        $stmt->execute([$id]);
    }

    public static function emailExists(string $email, ?int $excludeId = null): bool {
        if ($excludeId !== null) {
            $stmt = db()->prepare('SELECT id FROM users WHERE email=? AND id!=?');
            $stmt->execute([$email, $excludeId]);
        } else {
            $stmt = db()->prepare('SELECT id FROM users WHERE email=?');
            $stmt->execute([$email]);
        }
        return (bool) $stmt->fetch();
    }
}