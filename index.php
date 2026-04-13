<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';

session_name(SESSION_NAME);
session_start();

$pageTitle = 'Smart Recipe & Meal Planning';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Hero -->
<section class="hero-section">
    <div class="container text-center">
        <div class="hero-badge fade-in">
            <span class="badge bg-chef-light text-chef rounded-pill px-2 py-1 me-1">New</span> Smart Recipe &amp; Meal Planning
        </div>
        <h1 class="hero-title mb-4 fade-in" style="animation-delay: 0.1s;">
            Your recipes,<br>
            <span class="text-chef">all in one place</span>
        </h1>
        <p class="lead text-muted mb-5 mx-auto fade-in" style="max-width:560px">
            Stop juggling bookmarks across dozens of websites. ChefMate helps you discover,
            save, and plan meals — then generates your grocery list automatically.
        </p>
        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mb-5 fade-in" style="animation-delay: 0.3s;">
            <a href="<?= APP_URL ?>/register.php" class="btn btn-chef btn-lg px-5 border-0 shadow-sm">
                Get Started Free <i class="bi bi-arrow-right ms-2"></i>
            </a>
            <a href="<?= APP_URL ?>/recipes.php" class="btn btn-outline-secondary btn-lg px-5" style="background-color: var(--bs-card-bg);">
                <i class="bi bi-search me-2"></i>Browse Recipes
            </a>
        </div>
        <!-- Stats -->
        <div class="d-flex justify-content-center gap-5 fade-in pb-2" style="animation-delay: 0.4s;">
            <div class="stat-item">
                <div class="stat-value">380K+</div>
                <div class="stat-label">Recipes</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">50+</div>
                <div class="stat-label">Cuisines</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">100%</div>
                <div class="stat-label">Free to use</div>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Everything you need to cook smarter</h2>
            <p class="section-subtitle">From discovery to the dinner table, ChefMate has every step covered.</p>
        </div>
        <div class="row g-4">
            <?php
            $features = [
                ['icon' => 'bi-search',       'title' => 'Discover Recipes',   'desc' => 'Browse thousands of recipes from around the world powered by Spoonacular.'],
                ['icon' => 'bi-calendar3',     'title' => 'Plan Your Week',     'desc' => 'Assign recipes to breakfast, lunch, and dinner slots for every day of the week.'],
                ['icon' => 'bi-cart3',         'title' => 'Auto Grocery List',  'desc' => 'Generate a complete grocery list from your meal plan with one click.'],
                ['icon' => 'bi-heart',         'title' => 'Save Favorites',     'desc' => 'Build your personal recipe collection organized by category.'],
            ];
            foreach ($features as $i => $f): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card h-100 stagger-item" style="animation-delay:<?= $i * 0.1 ?>s">
                    <div class="card-body p-4">
                        <div class="feature-icon">
                            <i class="bi <?= $f['icon'] ?>"></i>
                        </div>
                        <h5 class="fw-semibold mb-2"><?= $f['title'] ?></h5>
                        <p class="text-muted small mb-0"><?= $f['desc'] ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5" style="background-color: #111827; border-top: 1px solid #1F2937; border-bottom: 1px solid #1F2937;">
    <div class="container text-center py-4">
        <h2 class="mb-3 text-white" style="font-size: 2.25rem; font-weight: 800; letter-spacing: -0.5px;">Ready to simplify your cooking?</h2>
        <p class="mb-4" style="color: #9CA3AF; font-size: 1.1rem;">Join thousands of home cooks using ChefMate.</p>
        <a href="<?= APP_URL ?>/register.php" class="btn btn-chef btn-lg px-5 shadow-sm">
            Create Free Account
        </a>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
