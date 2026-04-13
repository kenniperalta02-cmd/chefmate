<?php
/**
 * JWT Auth Middleware for API endpoints.
 * Call requireJwt() at the top of any protected API file.
 */

require_once __DIR__ . '/../includes/jwt.php';
require_once __DIR__ . '/../includes/helpers.php';

/**
 * Validates the Bearer token and returns the decoded payload.
 * Terminates with 401 JSON if invalid.
 */
function requireJwt(): array {
    $token = JWT::fromHeader();

    if (!$token) {
        // Also check cookie fallback
        $token = $_COOKIE['chefmate_token'] ?? null;
    }

    if (!$token) {
        jsonError('Authentication required', 401);
    }

    try {
        $payload = JWT::decode($token);
    } catch (RuntimeException $e) {
        jsonError('Invalid or expired token', 401);
    }

    return $payload;
}

/**
 * Returns user_id from JWT or null (non-terminating).
 */
function optionalJwt(): ?int {
    $token = JWT::fromHeader() ?? ($_COOKIE['chefmate_token'] ?? null);
    if (!$token) return null;
    try {
        $payload = JWT::decode($token);
        return (int)($payload['user_id'] ?? 0) ?: null;
    } catch (RuntimeException) {
        return null;
    }
}
