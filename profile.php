<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

session_name(SESSION_NAME);
session_start();
requireAuth();

$user = currentUser();
$pdo  = db();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM recipes_saved WHERE user_id = ?');
$stmt->execute([$user['id']]);
$favCount = (int)$stmt->fetchColumn();

$stmt2 = $pdo->prepare('SELECT COUNT(*) FROM meal_plans WHERE user_id = ?');
$stmt2->execute([$user['id']]);
$planCount = (int)$stmt2->fetchColumn();

$initials = strtoupper(substr($user['name'] ?? 'U', 0, 2));
$pageTitle = 'Profile';
include __DIR__ . '/includes/head.php';
?>
<meta name="app-url" content="<?= APP_URL ?>">
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container py-5" style="max-width:680px">
    <h1 class="section-title mb-5">Profile</h1>

    <!-- User card -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex align-items-center gap-4">
            <div class="avatar-lg bg-chef text-white rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0">
                <?= e($initials) ?>
            </div>
            <div class="flex-grow-1">
                <h4 class="fw-bold mb-1"><?= e($user['name']) ?></h4>
                <p class="text-muted mb-1"><?= e($user['email']) ?></p>
                <small class="text-muted">Member since <?= formatDate($user['created_at']) ?></small>
            </div>
            <button class="btn btn-outline-secondary btn-sm" id="logoutBtn">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6">
            <div class="card">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="feature-icon" style="background:#fee2e2">
                        <i class="bi bi-heart-fill text-danger"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold"><?= $favCount ?></div>
                        <div class="text-muted small">Saved Recipes</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="feature-icon">
                        <i class="bi bi-calendar3 text-chef"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold"><?= $planCount ?></div>
                        <div class="text-muted small">Meal Plans</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Account details -->
    <div class="card">
        <div class="card-header bg-transparent fw-semibold py-3">
            <i class="bi bi-person me-2"></i>Account Details
        </div>
        <div class="card-body p-0">
            <?php foreach ([
                ['Name',         $user['name']],
                ['Email',        $user['email']],
                ['Member Since', formatDate($user['created_at'])],
            ] as [$label, $value]): ?>
            <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                <span class="text-muted small"><?= $label ?></span>
                <span class="fw-medium small"><?= e($value) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
