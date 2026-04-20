<?php
// ============================================================
//  Glow Beauty Parlour – Site Configuration
// ============================================================

define('SITE_NAME',    'Glow Beauty Parlour');
define('SITE_EMAIL',   'glowbeauty@email.com');
define('SITE_PHONE',   '+91 98765 43210');
define('SITE_ADDRESS', '123 MG Road, Salem, Tamil Nadu – 636 001');

// Database – update credentials before deploying
define('DB_HOST', 'localhost');
define('DB_NAME', 'glow_beauty');
define('DB_USER', 'root');
define('DB_PASS', '');

// Session timeout in seconds (30 minutes)
define('SESSION_TIMEOUT', 1800);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Helper: escape output ────────────────────────────────────
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// ── Helper: redirect ─────────────────────────────────────────
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

// ── Helper: flash message (set) ──────────────────────────────
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// ── Helper: flash message (get & clear) ──────────────────────
function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// ── Helper: check login ──────────────────────────────────────
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

// ── Helper: require login ────────────────────────────────────
function requireLogin(): void {
    if (!isLoggedIn()) {
        setFlash('warning', 'Please log in to access that page.');
        redirect('login.php');
    }
}

// ── Database connection (PDO) ─────────────────────────────────
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            // In production, log error instead of displaying it
            error_log('DB Connection failed: ' . $e->getMessage());
            die('Database connection failed. Please try again later.');
        }
    }
    return $pdo;
}

// ── CSRF token helpers ───────────────────────────────────────
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(string $token): bool {
    return isset($_SESSION['csrf_token']) &&
           hash_equals($_SESSION['csrf_token'], $token);
}
