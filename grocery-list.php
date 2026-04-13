<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';

session_name(SESSION_NAME);
session_start();

$pageTitle  = 'Grocery List';
$pageScript = 'grocery-list.js';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="container py-5 page-narrow">
    <div class="mb-4">
        <h1 class="section-title">Grocery List</h1>
        <p class="section-subtitle">Generated from your meal plan</p>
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
        <button id="refreshBtn" class="btn btn-ghost-sm ms-auto" title="Refresh">
            <i class="bi bi-arrow-clockwise"></i>
        </button>
    </div>

    <!-- Progress bar -->
    <div id="progressWrap" class="mb-4"></div>

    <!-- List content -->
    <div id="groceryContent">
        <div class="text-center py-5">
            <div class="spinner-border text-chef" role="status"></div>
        </div>
    </div>
    <!-- Floating Action Button (Mobile Only) -->
    <div class="fab-container">
        <button class="fab" id="refreshFab" title="Refresh List">
            <i class="bi bi-arrow-clockwise"></i>
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
