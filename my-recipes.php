<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';

session_name(SESSION_NAME);
session_start();

$pageTitle  = 'My Recipes';
$pageScript = 'my-recipes.js';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="container py-5">
    <div class="mb-4">
        <h1 class="section-title">My Recipes</h1>
        <p class="section-subtitle">Your saved recipe collection</p>
    </div>

    <!-- Search -->
    <div class="fav-search-wrap mb-4">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" id="favSearch" class="form-control" placeholder="Search saved recipes...">
        </div>
    </div>

    <!-- Grid -->
    <div class="row g-3" id="favGrid">
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-chef" role="status"></div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
