<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';

session_name(SESSION_NAME);
session_start();

$pageTitle  = 'Recipe Details';
$pageScript = 'recipe-details.js';
include __DIR__ . '/includes/head.php';
?>
<meta name="app-url" content="<?= APP_URL ?>">
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container py-5" style="max-width:900px">
    <a href="<?= APP_URL ?>/recipes.php" class="btn btn-ghost-sm mb-4">
        <i class="bi bi-arrow-left me-2"></i>Back to Recipes
    </a>

    <!-- Skeleton -->
    <div id="detailSkeleton">
        <div class="skeleton mb-4" style="height:360px;border-radius:.875rem"></div>
        <div class="skeleton mb-3" style="height:36px;width:70%"></div>
        <div class="d-flex gap-3 mb-4">
            <div class="skeleton" style="height:20px;width:80px"></div>
            <div class="skeleton" style="height:20px;width:80px"></div>
        </div>
        <div class="row g-3 mb-4">
            <?php for ($i = 0; $i < 4; $i++): ?>
            <div class="col-6 col-md-3"><div class="skeleton" style="height:80px"></div></div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Content (hidden until JS loads) -->
    <div id="detailContent" class="d-none">
        <!-- Hero image -->
        <img id="heroImg" src="" alt="" class="recipe-hero mb-4 w-100">

        <!-- Badges -->
        <div id="recipeBadges" class="mb-3 d-flex flex-wrap gap-1"></div>

        <!-- Title -->
        <h1 id="recipeTitle" class="fw-bold mb-2" style="font-size:2rem"></h1>

        <!-- Summary -->
        <p id="recipeSummary" class="text-muted mb-3"></p>

        <!-- Meta row -->
        <div class="d-flex flex-wrap gap-4 mb-4">
            <span id="recipeTime" class="text-muted small"></span>
            <span id="recipeServings" class="text-muted small"></span>
        </div>

        <!-- Action buttons (visibility controlled by JS based on auth state) -->
        <div class="d-flex gap-3 mb-5" id="actionButtons" style="display:none!important">
            <button id="favBtn" class="btn btn-outline-danger gap-2">
                <i class="bi bi-heart me-2"></i>Save to Favorites
            </button>
            <button id="addToPlanBtn" class="btn btn-outline-secondary gap-2">
                <i class="bi bi-calendar3 me-2"></i>Add to Meal Plan
            </button>
        </div>

        <!-- Nutrition -->
        <div class="row g-3 mb-5" id="nutritionCards"></div>

        <!-- Two-column: ingredients + instructions -->
        <div class="row g-4">
            <div class="col-md-5">
                <h4 class="fw-bold mb-3">Ingredients</h4>
                <ul id="ingredientList" class="list-unstyled mb-0"></ul>
            </div>
            <div class="col-md-7">
                <h4 class="fw-bold mb-3">Instructions</h4>
                <ol id="instructionSteps" class="list-unstyled"></ol>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
