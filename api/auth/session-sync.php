<?php
/**
 * Session Sync – called after JS login to persist user in PHP session.
 * POST { token } → validates JWT → sets $_SESSION
 */
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/jwt.php';

session_name(SESSION_NAME);
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

$body  = getJson();
$token = $body['token'] ?? null;

if (!$token) { jsonError('Token required', 422); }

try {
    $payload = JWT::decode($token);
} catch (RuntimeException $e) {
    jsonError('Invalid token', 401);
}

$pdo  = db();
$stmt = $pdo->prepare('SELECT id, name, email, avatar, created_at FROM users WHERE id = ? LIMIT 1');
$stmt->execute([(int)$payload['user_id']]);
$user = $stmt->fetch();

if (!$user) { jsonError('User not found', 404); }

$_SESSION['user_id'] = $user['id'];
$_SESSION['user']    = $user;

// Set httpOnly cookie
setcookie('chefmate_token', $token, [
    'expires'  => time() + JWT_EXPIRY,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => isset($_SERVER['HTTPS']),
]);

jsonResponse(['success' => true]);
