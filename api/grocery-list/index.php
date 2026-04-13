<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../middleware/auth_middleware.php';
require_once __DIR__ . '/../../api/spoonacular_service.php';

$payload = requireJwt();
$userId  = (int)$payload['user_id'];
$pdo     = db();
$method  = $_SERVER['REQUEST_METHOD'];

// ── GET – fetch grocery list by week ─────────────────────────────────────────
if ($method === 'GET') {
    $week = sanitize($_GET['week'] ?? '');
    if (!$week || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $week)) {
        jsonError('week parameter must be YYYY-MM-DD', 422);
    }

    $stmt = $pdo->prepare(
        'SELECT * FROM grocery_lists WHERE user_id = ? AND week_start = ? ORDER BY created_at DESC LIMIT 1'
    );
    $stmt->execute([$userId, $week]);
    $list = $stmt->fetch();

    if (!$list) {
        jsonResponse(['success' => true, 'data' => null]);
    }

    $list['items'] = json_decode($list['items'], true) ?? [];
    jsonResponse(['success' => true, 'data' => $list]);
}

// ── POST – generate grocery list from meal plan ───────────────────────────────
if ($method === 'POST') {
    $body       = getJson();
    $mealPlanId = (int)($body['meal_plan_id'] ?? 0);

    if (!$mealPlanId) {
        jsonError('meal_plan_id is required', 422);
    }

    // Load meal plan + items
    $stmt = $pdo->prepare('SELECT * FROM meal_plans WHERE id = ? AND user_id = ?');
    $stmt->execute([$mealPlanId, $userId]);
    $plan = $stmt->fetch();

    if (!$plan) {
        jsonError('Meal plan not found', 404);
    }

    $itemStmt = $pdo->prepare(
        'SELECT recipe_id, servings FROM meal_plan_items WHERE meal_plan_id = ?'
    );
    $itemStmt->execute([$mealPlanId]);
    $planItems = $itemStmt->fetchAll();
    $recipeIds = array_unique(array_filter(array_column($planItems, 'recipe_id')));

    if (empty($recipeIds)) {
        jsonError('Meal plan has no items', 400);
    }

    // Fetch recipe details from Spoonacular
    $svc     = new SpoonacularService();
    $recipes = $svc->getRecipesBulk(array_values($recipeIds));

    // Build ingredient map
    $ingredientMap = [];
    foreach ($recipes as $recipe) {
        $planItem = null;
        foreach ($planItems as $pi) {
            if ((int)$pi['recipe_id'] === (int)$recipe['id']) {
                $planItem = $pi;
                break;
            }
        }
        $multiplier = $planItem
            ? ($planItem['servings'] / max(1, $recipe['servings'] ?? 1))
            : 1;

        foreach ($recipe['extendedIngredients'] ?? [] as $ing) {
            $key = strtolower($ing['name']) . '-' . $ing['unit'];
            if (isset($ingredientMap[$key])) {
                $ingredientMap[$key]['amount'] += round($ing['amount'] * $multiplier, 2);
            } else {
                $ingredientMap[$key] = [
                    'name'        => $ing['name'],
                    'amount'      => round($ing['amount'] * $multiplier, 2),
                    'unit'        => $ing['unit'],
                    'checked'     => false,
                    'recipeTitle' => $recipe['title'],
                ];
            }
        }
    }

    $items     = array_values($ingredientMap);
    $itemsJson = json_encode($items);
    $weekStart = $plan['week_start'];

    // Upsert grocery list
    $existing = $pdo->prepare(
        'SELECT id FROM grocery_lists WHERE user_id = ? AND meal_plan_id = ? LIMIT 1'
    );
    $existing->execute([$userId, $mealPlanId]);
    $existingRow = $existing->fetch();

    if ($existingRow) {
        $pdo->prepare('UPDATE grocery_lists SET items = ?, updated_at = NOW() WHERE id = ?')
            ->execute([$itemsJson, $existingRow['id']]);
        $listId = $existingRow['id'];
    } else {
        $pdo->prepare(
            'INSERT INTO grocery_lists (user_id, meal_plan_id, week_start, items) VALUES (?, ?, ?, ?)'
        )->execute([$userId, $mealPlanId, $weekStart, $itemsJson]);
        $listId = (int)$pdo->lastInsertId();
    }

    jsonResponse(['success' => true, 'data' => [
        'id'           => $listId,
        'user_id'      => $userId,
        'meal_plan_id' => $mealPlanId,
        'week_start'   => $weekStart,
        'items'        => $items,
    ]], 201);
}

jsonError('Method not allowed', 405);
