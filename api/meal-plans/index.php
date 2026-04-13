<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../middleware/auth_middleware.php';

$payload = requireJwt();
$userId  = (int)$payload['user_id'];
$pdo     = db();
$method  = $_SERVER['REQUEST_METHOD'];

// ── GET – list all meal plans ─────────────────────────────────────────────────
if ($method === 'GET') {
    // Fetch plans
    $stmt = $pdo->prepare('SELECT * FROM meal_plans WHERE user_id = ? ORDER BY week_start DESC');
    $stmt->execute([$userId]);
    $plans = $stmt->fetchAll();

    if (empty($plans)) {
        jsonResponse(['success' => true, 'data' => []]);
    }

    // Fetch all items for these plans in one query
    $planIds    = array_column($plans, 'id');
    $placeholders = implode(',', array_fill(0, count($planIds), '?'));
    $itemStmt   = $pdo->prepare(
        "SELECT id, meal_plan_id, recipe_id, title, image, day_of_week, meal_type, servings
         FROM meal_plan_items WHERE meal_plan_id IN ($placeholders)"
    );
    $itemStmt->execute($planIds);
    $allItems = $itemStmt->fetchAll();

    // Group items by plan_id in PHP
    $itemsByPlan = [];
    foreach ($allItems as $item) {
        $itemsByPlan[(int)$item['meal_plan_id']][] = $item;
    }

    foreach ($plans as &$plan) {
        $plan['items'] = $itemsByPlan[(int)$plan['id']] ?? [];
    }

    jsonResponse(['success' => true, 'data' => $plans]);
}

// ── POST – create or update meal plan ─────────────────────────────────────────
if ($method === 'POST') {
    $body      = getJson();
    $weekStart = sanitize($body['week_start'] ?? '');
    $name      = sanitize($body['name']       ?? 'My Meal Plan');

    if (!$weekStart || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $weekStart)) {
        jsonError('week_start (YYYY-MM-DD) is required', 422);
    }

    // Upsert
    $stmt = $pdo->prepare(
        'INSERT INTO meal_plans (user_id, week_start, name)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE name = VALUES(name), updated_at = NOW()'
    );
    $stmt->execute([$userId, $weekStart, $name]);

    $stmt2 = $pdo->prepare(
        'SELECT * FROM meal_plans WHERE user_id = ? AND week_start = ?'
    );
    $stmt2->execute([$userId, $weekStart]);
    $plan = $stmt2->fetch();
    $plan['items'] = [];

    jsonResponse(['success' => true, 'data' => $plan], 201);
}

// ── PUT – add item to meal plan ───────────────────────────────────────────────
if ($method === 'PUT') {
    $body       = getJson();
    $planId     = (int)($body['meal_plan_id'] ?? 0);
    $recipeId   = (int)($body['recipe_id']    ?? 0);
    $title      = sanitize($body['title']     ?? '');
    $image      = sanitize($body['image']     ?? '');
    $dayOfWeek  = (int)($body['day_of_week']  ?? 0);
    $mealType   = strtoupper(sanitize($body['meal_type'] ?? ''));
    $servings   = (int)($body['servings']     ?? 1);

    $validMealTypes = ['BREAKFAST', 'LUNCH', 'DINNER', 'SNACK'];
    if (!$planId || !$recipeId || !$title || !in_array($mealType, $validMealTypes)) {
        jsonError('meal_plan_id, recipe_id, title, and valid meal_type are required', 422);
    }
    if ($dayOfWeek < 0 || $dayOfWeek > 6) {
        jsonError('day_of_week must be 0–6', 422);
    }

    // Verify plan belongs to user
    $check = $pdo->prepare('SELECT id FROM meal_plans WHERE id = ? AND user_id = ?');
    $check->execute([$planId, $userId]);
    if (!$check->fetch()) {
        jsonError('Meal plan not found', 404);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO meal_plan_items (meal_plan_id, recipe_id, title, image, day_of_week, meal_type, servings)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$planId, $recipeId, $title, $image ?: null, $dayOfWeek, $mealType, $servings]);
    $itemId = (int)$pdo->lastInsertId();

    jsonResponse(['success' => true, 'data' => [
        'id'           => $itemId,
        'meal_plan_id' => $planId,
        'recipe_id'    => $recipeId,
        'title'        => $title,
        'image'        => $image ?: null,
        'day_of_week'  => $dayOfWeek,
        'meal_type'    => $mealType,
        'servings'     => $servings,
    ]]);
}

// ── PATCH – update item position ───────────────────────────────────────────────
if ($method === 'PATCH') {
    $body      = getJson();
    $itemId    = (int)($body['item_id'] ?? 0);
    $dayOfWeek = (int)($body['day_of_week'] ?? -1);
    $mealType  = strtoupper(sanitize($body['meal_type'] ?? ''));

    $validMealTypes = ['BREAKFAST', 'LUNCH', 'DINNER', 'SNACK'];
    if (!$itemId || !in_array($mealType, $validMealTypes) || $dayOfWeek < 0 || $dayOfWeek > 6) {
        jsonError('item_id, valid day_of_week, and valid meal_type are required', 422);
    }

    $stmt = $pdo->prepare(
        'UPDATE meal_plan_items mpi
         JOIN meal_plans mp ON mp.id = mpi.meal_plan_id
         SET mpi.day_of_week = ?, mpi.meal_type = ?
         WHERE mpi.id = ? AND mp.user_id = ?'
    );
    $stmt->execute([$dayOfWeek, $mealType, $itemId, $userId]);

    jsonResponse(['success' => true, 'message' => 'Item updated']);
}

// ── DELETE – remove plan or item ──────────────────────────────────────────────
if ($method === 'DELETE') {
    // item_id and plan_id come from query string for DELETE requests
    $itemId = (int)($_GET['item_id'] ?? 0);
    $planId = (int)($_GET['plan_id'] ?? 0);

    if ($itemId) {
        $stmt = $pdo->prepare(
            'DELETE mpi FROM meal_plan_items mpi
             JOIN meal_plans mp ON mp.id = mpi.meal_plan_id
             WHERE mpi.id = ? AND mp.user_id = ?'
        );
        $stmt->execute([$itemId, $userId]);
        jsonResponse(['success' => true, 'message' => 'Item removed']);
    }

    if ($planId) {
        $stmt = $pdo->prepare('DELETE FROM meal_plans WHERE id = ? AND user_id = ?');
        $stmt->execute([$planId, $userId]);
        jsonResponse(['success' => true, 'message' => 'Meal plan deleted']);
    }

    jsonError('plan_id or item_id required', 422);
}

jsonError('Method not allowed', 405);
