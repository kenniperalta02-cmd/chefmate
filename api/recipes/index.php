<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../api/spoonacular_service.php';

$svc = new SpoonacularService();

$filters = [
    'query'        => $_GET['query']        ?? null,
    'cuisine'      => $_GET['cuisine']      ?? null,
    'diet'         => $_GET['diet']         ?? null,
    'type'         => $_GET['type']         ?? null,
    'maxReadyTime' => $_GET['maxReadyTime'] ?? null,
    'minCalories'  => $_GET['minCalories']  ?? null,
    'maxCalories'  => $_GET['maxCalories']  ?? null,
    'offset'       => (int)($_GET['offset'] ?? 0),
    'number'       => (int)($_GET['number'] ?? 12),
];

try {
    // No filters → return random recipes
    $filterKeys = ['query', 'cuisine', 'diet', 'type', 'maxReadyTime', 'minCalories', 'maxCalories'];
    $hasFilters = array_filter(
        array_intersect_key($filters, array_flip($filterKeys)),
        fn($v) => $v !== null && $v !== ''
    );

    if (empty($hasFilters)) {
        $data    = $svc->getRandomRecipes($filters['number']);
        $results = $data['recipes'] ?? [];
        jsonResponse([
            'success'      => true,
            'results'      => $results,
            'totalResults' => count($results),
            'offset'       => 0,
            'number'       => $filters['number'],
        ]);
    }

    $data = $svc->searchRecipes($filters);
    jsonResponse(['success' => true] + $data);

} catch (RuntimeException $e) {
    jsonError($e->getMessage(), 502);
}
