<?php
// ============================================================
//  config.php  —  PDO connection + session helpers
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'gpa_system');
define('DB_USER', 'root');          // change to your MySQL user
define('DB_PASS', 'elhadj');              // change to your MySQL password
define('DB_CHARSET', 'utf8mb4');

// ── PDO singleton ────────────────────────────────────────────
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }
    return $pdo;
}

// ── Session helpers ──────────────────────────────────────────
const SESSION_TIMEOUT = 1800; // 30 minutes

function requireRole(string $expected): void {
    if (session_status() === PHP_SESSION_NONE) session_start();

    if (empty($_SESSION['role']) || (time() - ($_SESSION['last_activity'] ?? 0)) > SESSION_TIMEOUT) {
        session_unset();
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
    if ($_SESSION['role'] !== $expected) {
        http_response_code(403);
        echo '<h2>403 — Access Denied</h2>';
        exit;
    }
    $_SESSION['last_activity'] = time();
}

// ── Flash messages ───────────────────────────────────────────
function flash(string $type, string $msg): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): ?array {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// ── Output escaping ──────────────────────────────────────────
function e(string $val): string {
    return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
}