<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../middleware/auth_middleware.php';

$payload = requireJwt();
$userId  = (int)$payload['user_id'];

$pdo  = db();
$stmt = $pdo->prepare(
    'SELECT id, name, email, avatar, created_at FROM users WHERE id = ? LIMIT 1'
);
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    jsonError('User not found', 404);
}

jsonResponse(['success' => true, 'data' => $user]);
