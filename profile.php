<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

session_name(SESSION_NAME);
session_start();

$user = currentUser();
if (!$user) {
    redirectIfAuth();
}

$pdo = db();

$favCount  = 0;
$planCount = 0;

if ($user) {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM recipes_saved WHERE user_id = ?');
    $stmt->execute([$user['id']]);
    $favCount = (int)$stmt->fetchColumn();

    $stmt2 = $pdo->prepare('SELECT COUNT(*) FROM meal_plans WHERE user_id = ?');
    $stmt2->execute([$user['id']]);
    $planCount = (int)$stmt2->fetchColumn();
}

$initials  = $user ? strtoupper(substr($user['name'] ?? 'U', 0, 1)) : 'U';
$pageTitle  = 'Profile';
$pageScript = 'profile.js';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="container py-5 page-narrow">
    <h1 class="section-title mb-4">Profile</h1>

    <!-- User card -->
    <div class="card mb-4" style="border-radius: var(--radius-xl);">
        <div class="card-body p-4 d-flex align-items-center gap-4 flex-wrap">
            <div class="avatar-lg bg-chef-light text-chef rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0" id="profileInitials" style="font-size: 2rem; width: 5rem; height: 5rem;">
                <?= e($initials) ?>
            </div>
            <div class="flex-grow-1">
                <h4 class="fw-bold mb-1" id="profileNameDisplay"><?= e($user['name'] ?? '') ?></h4>
                <p class="text-muted mb-1" id="profileEmailDisplay"><?= e($user['email'] ?? '') ?></p>
                <small class="text-muted">Member since <?= $user ? formatDate($user['created_at']) : '' ?></small>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary btn-sm" id="editProfileBtn" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                    <i class="bi bi-pencil me-1"></i>Edit
                </button>
                <button class="btn btn-ghost-sm text-danger" id="logoutBtn">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6">
            <div class="card h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="feature-icon feature-icon-danger mb-0 flex-shrink-0" style="background-color: rgba(239, 68, 68, 0.1); color: #EF4444;">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold" style="line-height:1;"><?= $favCount ?></div>
                        <div class="text-muted small">Saved Recipes</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="feature-icon mb-0 flex-shrink-0">
                        <i class="bi bi-calendar3 text-chef"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold" style="line-height:1;"><?= $planCount ?></div>
                        <div class="text-muted small">Meal Plans</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Account details block -->
    <div class="card border-danger mb-4" style="background-color: rgba(239, 68, 68, 0.05);">
        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h5 class="fw-bold mb-1 text-danger">Danger Zone</h5>
                <p class="mb-0 text-muted small">Once you delete your account, there is no going back. Please be certain.</p>
            </div>
            <button class="btn btn-danger btn-sm px-4 py-2 flex-shrink-0" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                Delete Account
            </button>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-4">
                <div id="profileError" class="alert alert-danger d-none py-2 small"></div>
                <form id="editProfileForm" novalidate>
                    <div class="form-floating mb-3">
                        <input type="text" id="editName" class="form-control" placeholder="Full Name" required value="<?= e($user['name'] ?? '') ?>">
                        <label for="editName">Full Name</label>
                    </div>
                    <div class="form-floating mb-4">
                        <input type="email" id="editEmail" class="form-control" placeholder="Email Address" required value="<?= e($user['email'] ?? '') ?>">
                        <label for="editEmail">Email Address</label>
                    </div>
                    <button type="submit" id="saveProfileBtn" class="btn btn-chef w-100" data-label="Save Changes">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-danger">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Delete Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-4">
                <p>Are you sure you want to permanently delete your account? All your saved recipes, meal plans, and grocery lists will be lost. <strong>This action cannot be undone.</strong></p>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn" data-label="Delete Permanently">Delete Permanently</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
