<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/helpers.php';
$loggedIn = isLoggedIn();
$user     = currentUser();
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top shadow-sm">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= APP_URL ?>">
            <span class="chef-logo-icon"><i class="bi bi-egg-fried text-chef"></i></span>
            ChefMate
        </a>

        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'recipes.php' ? 'active' : '' ?>"
                       href="<?= APP_URL ?>/recipes.php">
                        <i class="bi bi-search me-1"></i>Explore
                    </a>
                </li>
                <?php if ($loggedIn): ?>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'meal-planner.php' ? 'active' : '' ?>"
                       href="<?= APP_URL ?>/meal-planner.php">
                        <i class="bi bi-calendar3 me-1"></i>Meal Planner
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'grocery-list.php' ? 'active' : '' ?>"
                       href="<?= APP_URL ?>/grocery-list.php">
                        <i class="bi bi-cart3 me-1"></i>Grocery List
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'my-recipes.php' ? 'active' : '' ?>"
                       href="<?= APP_URL ?>/my-recipes.php">
                        <i class="bi bi-heart me-1"></i>My Recipes
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <!-- Dark mode toggle -->
                <button class="btn btn-ghost-sm btn-icon" id="themeToggle" title="Toggle theme">
                    <i class="bi bi-moon-stars" id="themeIcon"></i>
                </button>

                <?php if ($loggedIn): ?>
                <div class="dropdown">
                    <button class="btn btn-ghost-sm d-flex align-items-center gap-2 dropdown-toggle"
                            data-bs-toggle="dropdown">
                        <span class="avatar-sm bg-chef text-white rounded-circle d-flex align-items-center justify-content-center">
                            <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
                        </span>
                        <span class="d-none d-md-inline"><?= e($user['name'] ?? '') ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="<?= APP_URL ?>/profile.php">
                            <i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#" id="logoutBtn">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
                <?php else: ?>
                <a href="<?= APP_URL ?>/login.php" class="btn btn-outline-secondary btn-sm">Login</a>
                <a href="<?= APP_URL ?>/register.php" class="btn btn-chef btn-sm">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
