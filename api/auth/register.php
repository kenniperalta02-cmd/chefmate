<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/jwt.php';

$body = getJson();

$name     = trim($body['name']     ?? '');
$email    = trim($body['email']    ?? '');
$password = trim($body['password'] ?? '');

// ── Validation ────────────────────────────────────────────────────────────────
if (mb_strlen($name) < 2) {
    jsonError('Name must be at least 2 characters', 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonError('Invalid email address', 422);
}
if (mb_strlen($password) < 8) {
    jsonError('Password must be at least 8 characters', 422);
}
if (!preg_match('/[A-Z]/', $password)) {
    jsonError('Password must contain at least one uppercase letter', 422);
}
if (!preg_match('/[0-9]/', $password)) {
    jsonError('Password must contain at least one number', 422);
}

$pdo = db();

// ── Check duplicate email ─────────────────────────────────────────────────────
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    jsonError('Email already in use', 400);
}

// ── Create user ───────────────────────────────────────────────────────────────
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);

$stmt = $pdo->prepare(
    'INSERT INTO users (name, email, password) VALUES (?, ?, ?)'
);
$stmt->execute([$name, $email, $hash]);
$userId = (int)$pdo->lastInsertId();

$token = JWT::encode(['user_id' => $userId, 'email' => $email]);

jsonResponse([
    'success' => true,
    'token'   => $token,
    'user'    => [
        'id'         => $userId,
        'name'       => $name,
        'email'      => $email,
        'created_at' => date('c'),
    ],
], 201);
