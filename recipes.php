<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';

session_name(SESSION_NAME);
session_start();

$pageTitle  = 'Explore Recipes';
$pageScript = 'recipes.js';
include __DIR__ . '/includes/head.php';
?>
<meta name="app-url" content="<?= APP_URL ?>">
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container py-5">
    <!-- Page header -->
    <div class="mb-4">
        <h1 class="section-title">Explore Recipes</h1>
        <p class="section-subtitle">Discover thousands of recipes from around the world</p>
    </div>

    <!-- Search & Filters -->
    <div class="card mb-4 p-3">
        <form id="searchForm" class="d-flex gap-2 mb-3">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" id="searchInput" class="form-control"
                       placeholder="Search recipes...">
            </div>
            <button type="submit" class="btn btn-chef px-4">Search</button>
            <button type="button" id="toggleFilters" class="btn btn-outline-secondary" title="Filters">
                <i class="bi bi-sliders"></i>
            </button>
        </form>

        <!-- Advanced filters (hidden by default) -->
        <div id="advancedFilters" class="d-none">
            <div class="row g-2">
                <div class="col-6 col-md-3">
                    <select id="filter_cuisine" class="form-select form-select-sm">
                        <option value="">All Cuisines</option>
                        <?php foreach (['Italian','Mexican','Chinese','Indian','Japanese','French','Mediterranean','American','Thai','Greek'] as $c): ?>
                        <option value="<?= strtolower($c) ?>"><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select id="filter_diet" class="form-select form-select-sm">
                        <option value="">All Diets</option>
                        <?php foreach (['vegetarian','vegan','gluten free','dairy free','ketogenic','paleo'] as $d): ?>
                        <option value="<?= $d ?>"><?= ucfirst($d) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select id="filter_type" class="form-select form-select-sm">
                        <option value="">All Types</option>
                        <?php foreach (['breakfast','lunch','dinner','dessert','snack','salad','soup'] as $t): ?>
                        <option value="<?= $t ?>"><?= ucfirst($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select id="filter_maxReadyTime" class="form-select form-select-sm">
                        <option value="">Any Time</option>
                        <option value="15">≤ 15 min</option>
                        <option value="30">≤ 30 min</option>
                        <option value="45">≤ 45 min</option>
                        <option value="60">≤ 1 hour</option>
                        <option value="120">≤ 2 hours</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Active filter chips -->
        <div id="activeFilters" class="d-flex flex-wrap gap-2 mt-2"></div>
    </div>

    <!-- Recipe Grid -->
    <div class="row g-3" id="recipeGrid">
        <!-- Populated by recipes.js -->
    </div>

    <!-- Pagination -->
    <div class="mt-4" id="paginationWrap"></div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
