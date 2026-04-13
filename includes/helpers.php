<?php
/**
 * Global helper functions used across the application.
 */

// ─── JSON Response ────────────────────────────────────────────────────────────
function jsonResponse(mixed $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function jsonError(string $message, int $status = 400): never {
    jsonResponse(['success' => false, 'message' => $message], $status);
}

function jsonSuccess(mixed $data = null, string $message = 'OK', int $status = 200): never {
    jsonResponse(['success' => true, 'message' => $message, 'data' => $data], $status);
}

// ─── Input Sanitization ───────────────────────────────────────────────────────
function sanitize(string $value): string {
    return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
}

function getPost(string $key, mixed $default = null): mixed {
    return isset($_POST[$key]) ? sanitize((string)$_POST[$key]) : $default;
}

function getJson(): array {
    $raw = file_get_contents('php://input');
    return json_decode($raw, true) ?? [];
}

// ─── CSRF ─────────────────────────────────────────────────────────────────────
function csrfToken(): string {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function verifyCsrf(string $token): bool {
    return isset($_SESSION[CSRF_TOKEN_NAME])
        && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

function csrfField(): string {
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . csrfToken() . '">';
}

// ─── Date / Week Helpers ──────────────────────────────────────────────────────
function getWeekStart(?string $date = null): string {
    $ts  = $date ? strtotime($date) : time();
    $dow = (int)date('N', $ts); // 1=Mon … 7=Sun
    $monday = $ts - (($dow - 1) * 86400);
    return date('Y-m-d', $monday);
}

function getWeekDays(string $weekStart): array {
    $days = [];
    $ts   = strtotime($weekStart);
    for ($i = 0; $i < 7; $i++) {
        $days[] = date('Y-m-d', $ts + ($i * 86400));
    }
    return $days;
}

function formatDate(string $date): string {
    return date('F j, Y', strtotime($date));
}

// ─── String Helpers ───────────────────────────────────────────────────────────
function truncate(string $str, int $length): string {
    return mb_strlen($str) > $length ? mb_substr($str, 0, $length) . '...' : $str;
}

function stripHtmlSafe(string $html): string {
    return strip_tags($html);
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// ─── Auth Redirect ────────────────────────────────────────────────────────────
function requireAuth(): void {
    // Check PHP session first, then fall back to JWT cookie (set by session-sync)
    if (!empty($_SESSION['user_id'])) return;
    if (!empty($_COOKIE['chefmate_token'])) {
        // Validate the JWT cookie
        require_once __DIR__ . '/jwt.php';
        try {
            $payload = JWT::decode($_COOKIE['chefmate_token']);
            $_SESSION['user_id'] = $payload['user_id'];
            return;
        } catch (RuntimeException $e) {
            // Invalid token — fall through to redirect
        }
    }
    header('Location: ' . APP_URL . '/login.php');
    exit;
}

function redirectIfAuth(): void {
    if (!empty($_SESSION['user_id'])) {
        header('Location: ' . APP_URL . '/recipes.php');
        exit;
    }
}

function currentUser(): ?array {
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}
