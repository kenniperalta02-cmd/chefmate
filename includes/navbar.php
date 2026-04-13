<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/helpers.php';

// Check session first, then JWT cookie as fallback
$loggedIn = isLoggedIn();
if (!$loggedIn && !empty($_COOKIE['chefmate_token'])) {
    require_once __DIR__ . '/jwt.php';
    try {
        $payload  = JWT::decode($_COOKIE['chefmate_token']);
        $loggedIn = true;
        if (empty($_SESSION['user'])) {
            $_SESSION['user_id'] = $payload['user_id'];
        }
    } catch (RuntimeException $e) {
        $loggedIn = false;
    }
}
$user = currentUser();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Mobile nav backdrop -->
<div class="nav-backdrop" id="navBackdrop" aria-hidden="true"></div>

<nav class="navbar navbar-expand-lg border-bottom sticky-top">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= APP_URL ?>">
            <i class="bi bi-egg-fried text-chef"></i> ChefMate
        </a>

        <!-- Mobile right: theme toggle + animated hamburger -->
        <div class="d-flex align-items-center gap-1 d-lg-none ms-auto">
            <button class="btn btn-ghost-sm btn-icon" id="themeToggleMobile" title="Toggle theme">
                <i class="bi bi-moon-stars" id="themeIconMobile"></i>
            </button>
            <button class="nav-hamburger" id="navHamburger" type="button"
                    aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="hamburger-bar bar-top"></span>
                <span class="hamburger-bar bar-mid"></span>
                <span class="hamburger-bar bar-bot"></span>
            </button>
        </div>

        <!-- Collapsible content (desktop: original flex; mobile: drawer) -->
        <div class="collapse navbar-collapse" id="navbarMain">

            <!-- Nav links -->
            <ul class="navbar-nav mx-auto mx-lg-0 me-lg-auto mb-0">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'recipes.php' ? 'active' : '' ?>"
                       href="<?= APP_URL ?>/recipes.php">
                        <i class="bi bi-search me-1"></i>Explore
                    </a>
                </li>
                <?php if ($loggedIn): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'meal-planner.php' ? 'active' : '' ?>"
                       href="<?= APP_URL ?>/meal-planner.php">
                        <i class="bi bi-calendar3 me-1"></i>Meal Planner
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'grocery-list.php' ? 'active' : '' ?>"
                       href="<?= APP_URL ?>/grocery-list.php">
                        <i class="bi bi-cart3 me-1"></i>Grocery List
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'my-recipes.php' ? 'active' : '' ?>"
                       href="<?= APP_URL ?>/my-recipes.php">
                        <i class="bi bi-heart me-1"></i>My Recipes
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <!-- Right side: theme toggle (desktop) + account -->
            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 pb-3 pb-lg-0">

                <!-- Desktop theme toggle only -->
                <button class="btn btn-ghost-sm btn-icon d-none d-lg-inline-flex" id="themeToggle" title="Toggle theme">
                    <i class="bi bi-moon-stars" id="themeIcon"></i>
                </button>

                <?php if ($loggedIn): ?>
                <!-- Mobile: account section with divider -->
                <div class="nav-account-divider d-lg-none"></div>

                <!-- Profile: avatar row on mobile, dropdown on desktop -->
                <div class="nav-account d-lg-none">
                    <div class="nav-account-info">
                        <span class="avatar-sm bg-chef text-white rounded-circle d-flex align-items-center justify-content-center">
                            <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
                        </span>
                        <div>
                            <div class="nav-account-name"><?= e($user['name'] ?? '') ?></div>
                            <div class="nav-account-email"><?= e($user['email'] ?? '') ?></div>
                        </div>
                    </div>
                    <div class="nav-account-actions">
                        <a href="<?= APP_URL ?>/profile.php" class="nav-account-btn">
                            <i class="bi bi-person"></i> Profile
                        </a>
                        <button class="nav-account-btn text-danger" id="logoutBtnMobile">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </div>
                </div>

                <!-- Desktop dropdown (unchanged) -->
                <div class="dropdown d-none d-lg-block">
                    <button class="btn btn-ghost-sm d-inline-flex align-items-center gap-2 dropdown-toggle"
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar-sm bg-chef text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                            <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
                        </span>
                        <span><?= e($user['name'] ?? '') ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2">
                        <li><h6 class="dropdown-header fw-bold"><?= e($user['name'] ?? '') ?></h6></li>
                        <li><a class="dropdown-item" href="<?= APP_URL ?>/profile.php">
                            <i class="bi bi-person me-2 text-muted"></i>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#" id="logoutBtn">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>

                <?php else: ?>
                <!-- Mobile: auth buttons stacked -->
                <div class="nav-account-divider d-lg-none"></div>
                <div class="d-flex flex-column flex-lg-row gap-2 align-items-stretch align-items-lg-center px-2 px-lg-0 pb-2 pb-lg-0">
                    <a href="<?= APP_URL ?>/login.php" class="btn btn-outline-secondary btn-sm">Login</a>
                    <a href="<?= APP_URL ?>/register.php" class="btn btn-chef btn-sm">Get Started</a>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</nav>

<script>
(function () {
    const hamburger  = document.getElementById('navHamburger');
    const navCollapse = document.getElementById('navbarMain');
    const backdrop   = document.getElementById('navBackdrop');
    if (!hamburger || !navCollapse) return;

    function openMenu() {
        hamburger.classList.add('is-open');
        hamburger.setAttribute('aria-expanded', 'true');
        navCollapse.classList.add('mobile-open');
        backdrop.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        hamburger.classList.remove('is-open');
        hamburger.setAttribute('aria-expanded', 'false');
        navCollapse.classList.remove('mobile-open');
        backdrop.classList.remove('active');
        document.body.style.overflow = '';
    }

    hamburger.addEventListener('click', () => {
        hamburger.classList.contains('is-open') ? closeMenu() : openMenu();
    });

    backdrop.addEventListener('click', closeMenu);

    // Close on link click
    navCollapse.querySelectorAll('a.nav-link, a.nav-account-btn, .nav-account-btn').forEach(el => {
        el.addEventListener('click', closeMenu);
    });

    // Close on resize past breakpoint
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 992) closeMenu();
    });

    // Wire mobile logout to same handler as desktop
    const logoutMobile  = document.getElementById('logoutBtnMobile');
    const logoutDesktop = document.getElementById('logoutBtn');
    if (logoutMobile && logoutDesktop) {
        logoutMobile.addEventListener('click', () => logoutDesktop.click());
    }
})();
</script>
