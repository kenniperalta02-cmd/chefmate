<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../middleware/auth_middleware.php';

$payload = requireJwt();
$userId  = (int)$payload['user_id'];
$pdo     = db();
$method  = $_SERVER['REQUEST_METHOD'];

// ── GET – list favorites ──────────────────────────────────────────────────────
if ($method === 'GET') {
    $stmt = $pdo->prepare(
        'SELECT * FROM recipes_saved WHERE user_id = ? ORDER BY created_at DESC'
    );
    $stmt->execute([$userId]);
    jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);
}

// ── POST – add favorite ───────────────────────────────────────────────────────
if ($method === 'POST') {
    $body      = getJson();
    $recipeId  = (int)($body['recipe_id']       ?? 0);
    $title     = sanitize($body['title']         ?? '');
    $image     = sanitize($body['image']         ?? '');
    $readyIn   = isset($body['ready_in_minutes']) ? (int)$body['ready_in_minutes'] : null;
    $servings  = isset($body['servings'])         ? (int)$body['servings']         : null;
    $sourceUrl = sanitize($body['source_url']    ?? '');
    $summary   = sanitize($body['summary']       ?? '');

    if ($recipeId <= 0 || !$title) {
        jsonError('recipe_id and title are required', 422);
    }

    $stmt = $pdo->prepare(
        'INSERT IGNORE INTO recipes_saved
            (user_id, recipe_id, title, image, ready_in_minutes, servings, source_url, summary)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$userId, $recipeId, $title, $image ?: null, $readyIn, $servings, $sourceUrl ?: null, $summary ?: null]);

    $stmt2 = $pdo->prepare('SELECT * FROM recipes_saved WHERE user_id = ? AND recipe_id = ?');
    $stmt2->execute([$userId, $recipeId]);
    jsonResponse(['success' => true, 'data' => $stmt2->fetch()], 201);
}

// ── DELETE – remove favorite ──────────────────────────────────────────────────
if ($method === 'DELETE') {
    $recipeId = (int)($_GET['recipe_id'] ?? 0);
    if ($recipeId <= 0) {
        jsonError('recipe_id is required', 422);
    }
    $stmt = $pdo->prepare('DELETE FROM recipes_saved WHERE user_id = ? AND recipe_id = ?');
    $stmt->execute([$userId, $recipeId]);
    jsonResponse(['success' => true, 'message' => 'Removed from favorites']);
}

jsonError('Method not allowed', 405);
