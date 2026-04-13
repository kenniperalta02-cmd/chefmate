<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../api/spoonacular_service.php';

$svc = new SpoonacularService();

try {
    if (!empty($_GET['ingredients'])) {
        $data = $svc->searchByIngredients(
            sanitize($_GET['ingredients']),
            (int)($_GET['number'] ?? 12)
        );
        jsonResponse(['success' => true, 'results' => $data, 'totalResults' => count($data)]);
    }

    $data = $svc->searchRecipes([
        'query'  => sanitize($_GET['query'] ?? ''),
        'offset' => (int)($_GET['offset'] ?? 0),
        'number' => (int)($_GET['number'] ?? 12),
    ]);
    jsonResponse(['success' => true] + $data);

} catch (RuntimeException $e) {
    jsonError($e->getMessage(), 502);
}
