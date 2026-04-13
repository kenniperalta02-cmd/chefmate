<?php
/**
 * Spoonacular API Service
 * Falls back to mock data automatically when quota is exceeded (402).
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/mock_recipes.php';

class SpoonacularService {

    private string $baseUrl;
    private string $apiKey;
    private bool   $useMock    = false;
    private bool   $triedKey2  = false;
    private bool   $triedKey3  = false;
    private bool   $triedKey4  = false;
    private bool   $triedKey5  = false;

    public function __construct() {
        $this->baseUrl = SPOONACULAR_BASE_URL;
        $this->apiKey  = SPOONACULAR_API_KEY;
    }

    // ── Search / Browse ───────────────────────────────────────────────────────
    public function searchRecipes(array $filters = []): array {
        if ($this->useMock) return $this->mockSearch($filters);

        try {
            $params = array_filter([
                'query'        => $filters['query']        ?? null,
                'cuisine'      => $filters['cuisine']      ?? null,
                'diet'         => $filters['diet']         ?? null,
                'type'         => $filters['type']         ?? null,
                'maxReadyTime' => $filters['maxReadyTime'] ?? null,
                'minCalories'  => $filters['minCalories']  ?? null,
                'maxCalories'  => $filters['maxCalories']  ?? null,
                'addRecipeInformation' => 'true',
                'addRecipeNutrition'   => 'false',
                'fillIngredients'      => 'false',
            ], fn($v) => $v !== null && $v !== '');

            $params['offset'] = (int)($filters['offset'] ?? 0);
            $params['number'] = (int)($filters['number'] ?? 12);

            return $this->get('/recipes/complexSearch', $params);
        } catch (RuntimeException $e) {
            if ($this->useMock) return $this->mockSearch($filters);
            throw $e;
        }
    }

    // ── Random Recipes ────────────────────────────────────────────────────────
    public function getRandomRecipes(int $number = 12, ?string $tags = null): array {
        if ($this->useMock) return $this->mockRandom($number);

        try {
            $params = ['number' => $number];
            if ($tags) $params['tags'] = $tags;
            return $this->get('/recipes/random', $params);
        } catch (RuntimeException $e) {
            if ($this->useMock) return $this->mockRandom($number);
            throw $e;
        }
    }

    // ── Recipe Detail ─────────────────────────────────────────────────────────
    public function getRecipeById(int $id): array {
        if ($this->useMock) return $this->mockById($id);

        try {
            return $this->get("/recipes/{$id}/information", [
                'includeNutrition'      => 'true',
                'addRecipeInformation'  => 'true',
                'addRecipeInstructions' => 'true',
            ]);
        } catch (RuntimeException $e) {
            if ($this->useMock) return $this->mockById($id);
            throw $e;
        }
    }

    // ── Search by Ingredients ─────────────────────────────────────────────────
    public function searchByIngredients(string $ingredients, int $number = 12): array {
        if ($this->useMock) return array_slice(getMockRecipes(), 0, $number);

        try {
            return $this->get('/recipes/findByIngredients', [
                'ingredients'  => $ingredients,
                'number'       => $number,
                'ranking'      => 1,
                'ignorePantry' => 'true',
            ]);
        } catch (RuntimeException $e) {
            if ($this->useMock) return array_slice(getMockRecipes(), 0, $number);
            throw $e;
        }
    }

    // ── Bulk Info ─────────────────────────────────────────────────────────────
    public function getRecipesBulk(array $ids): array {
        if (empty($ids)) return [];
        if ($this->useMock) {
            return array_values(array_filter(getMockRecipes(), fn($r) => in_array($r['id'], $ids)));
        }

        try {
            return $this->get('/recipes/informationBulk', [
                'ids'              => implode(',', $ids),
                'includeNutrition' => 'false',
            ]);
        } catch (RuntimeException $e) {
            if ($this->useMock) {
                return array_values(array_filter(getMockRecipes(), fn($r) => in_array($r['id'], $ids)));
            }
            throw $e;
        }
    }

    // ── Mock Helpers ──────────────────────────────────────────────────────────
    private function mockRandom(int $number): array {
        $all = getMockRecipes();
        shuffle($all);
        return ['recipes' => array_slice($all, 0, $number)];
    }

    private function mockSearch(array $filters): array {
        $all    = getMockRecipes();
        $query  = strtolower(trim($filters['query']  ?? ''));
        $diet   = strtolower(trim($filters['diet']   ?? ''));
        $type   = strtolower(trim($filters['type']   ?? ''));
        $cuisine= strtolower(trim($filters['cuisine']?? ''));
        $max    = isset($filters['maxReadyTime']) ? (int)$filters['maxReadyTime'] : null;
        $offset = (int)($filters['offset'] ?? 0);
        $number = (int)($filters['number'] ?? 12);

        $filtered = array_values(array_filter($all, function($r) use ($query,$diet,$type,$cuisine,$max) {
            if ($query   && stripos($r['title'], $query) === false) return false;
            if ($diet    && !in_array($diet, array_map('strtolower', $r['diets'] ?? []))) return false;
            if ($type    && !in_array($type, array_map('strtolower', $r['dishTypes'] ?? []))) return false;
            if ($cuisine && !in_array($cuisine, array_map('strtolower', $r['cuisines'] ?? []))) return false;
            if ($max     && ($r['readyInMinutes'] ?? 999) > $max) return false;
            return true;
        }));

        $total   = count($filtered);
        $results = array_slice($filtered, $offset, $number);

        return ['results' => $results, 'totalResults' => $total, 'offset' => $offset, 'number' => $number];
    }

    private function mockById(int $id): array {
        $r = getMockRecipeById($id);
        if (!$r) throw new RuntimeException("Recipe {$id} not found in mock data");
        return $r;
    }

    // ── Core HTTP GET ─────────────────────────────────────────────────────────
    private function get(string $endpoint, array $params = []): array {
        $params['apiKey'] = $this->apiKey;
        $url = $this->baseUrl . $endpoint . '?' . http_build_query($params);

        $ctx = stream_context_create([
            'http' => ['method' => 'GET', 'timeout' => 10, 'header' => "Accept: application/json\r\n"],
            'ssl'  => ['verify_peer' => true],
        ]);

        $response = @file_get_contents($url, false, $ctx);

        if ($response === false) {
            $httpCode = 0;
            foreach ($http_response_header ?? [] as $h) {
                if (preg_match('/HTTP\/\S+\s+(\d+)/', $h, $m)) $httpCode = (int)$m[1];
            }
            // Quota exceeded — try second key, then third, then fourth, then fall back to mock
            if ($httpCode === 402 || $httpCode === 429) {
                foreach ([
                    ['triedKey2', 'SPOONACULAR_API_KEY2'],
                    ['triedKey3', 'SPOONACULAR_API_KEY3'],
                    ['triedKey4', 'SPOONACULAR_API_KEY4'],
                    ['triedKey5', 'SPOONACULAR_API_KEY5'],
                ] as [$flag, $constant]) {
                    if (!$this->$flag && defined($constant)) {
                        $this->$flag  = true;
                        $this->apiKey = constant($constant);
                        $params['apiKey'] = $this->apiKey;
                        $retryUrl  = $this->baseUrl . $endpoint . '?' . http_build_query($params);
                        $retryResp = @file_get_contents($retryUrl, false, $ctx);
                        if ($retryResp !== false) {
                            $retryData = json_decode($retryResp, true);
                            if (json_last_error() === JSON_ERROR_NONE && !isset($retryData['status'])) {
                                return $retryData;
                            }
                        }
                    }
                }
                $this->useMock = true;
                throw new RuntimeException('__QUOTA__');
            }
            throw new RuntimeException('Spoonacular API request failed (HTTP ' . $httpCode . ')');
        }

        $data = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('Invalid JSON from Spoonacular');
        }

        // Spoonacular returns 402 as a JSON body too sometimes
        if (isset($data['status']) && $data['status'] === 'failure') {
            foreach ([
                ['triedKey2', 'SPOONACULAR_API_KEY2'],
                ['triedKey3', 'SPOONACULAR_API_KEY3'],
                ['triedKey4', 'SPOONACULAR_API_KEY4'],
                ['triedKey5', 'SPOONACULAR_API_KEY5'],
            ] as [$flag, $constant]) {
                if (!$this->$flag && defined($constant)) {
                    $this->$flag  = true;
                    $this->apiKey = constant($constant);
                    $params['apiKey'] = $this->apiKey;
                    $retryUrl  = $this->baseUrl . $endpoint . '?' . http_build_query($params);
                    $retryResp = @file_get_contents($retryUrl, false, $ctx);
                    if ($retryResp !== false) {
                        $retryData = json_decode($retryResp, true);
                        if (json_last_error() === JSON_ERROR_NONE && !isset($retryData['status'])) {
                            return $retryData;
                        }
                    }
                }
            }
            $this->useMock = true;
            throw new RuntimeException('__QUOTA__');
        }

        return $data;
    }
}
