<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../api/spoonacular_service.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    jsonError('Invalid recipe ID', 400);
}

try {
    $svc    = new SpoonacularService();
    $recipe = $svc->getRecipeById($id);
    jsonResponse(['success' => true, 'data' => $recipe]);
} catch (RuntimeException $e) {
    jsonError($e->getMessage(), 502);
}
