<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';

session_name(SESSION_NAME);
session_start();

$pageTitle  = 'Meal Planner';
$pageScript = 'meal-planner.js';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="container py-5">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="section-title">Meal Planner</h1>
            <p class="section-subtitle">Plan your week, one meal at a time</p>
        </div>
        <button id="generateGroceryBtn" class="btn btn-outline-secondary d-none">
            <i class="bi bi-cart3 me-2"></i>Generate Grocery List
        </button>
    </div>

    <!-- Week navigation -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <button id="prevWeek" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-chevron-left"></i>
        </button>
        <span id="weekLabel" class="fw-medium"></span>
        <button id="nextWeek" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-chevron-right"></i>
        </button>
    </div>

    <!-- Planner grid -->
    <div id="plannerWrap">
        <div class="text-center py-5">
            <div class="spinner-border text-chef" role="status"></div>
        </div>
    </div>
</div>

<!-- Add Recipe Modal -->
<div class="modal fade" id="addRecipeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">
                    Add Recipe – <span id="modalDayLabel"></span>
                    <small class="text-muted fw-normal" id="modalMealLabel"></small>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="modalDay">
                <input type="hidden" id="modalMeal">
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="recipeSearchInput" class="form-control"
                           placeholder="Search recipes to add...">
                </div>
                <div id="recipeSearchResults" class="list-group" style="max-height:300px;overflow-y:auto"></div>
            </div>
        </div>
    <!-- Floating Action Button (Mobile Only) -->
    <div class="fab-container d-none" id="generateGroceryFabContainer">
        <button class="fab" id="generateGroceryFab" title="Generate Grocery List">
            <i class="bi bi-cart-check"></i>
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
