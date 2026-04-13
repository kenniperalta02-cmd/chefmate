<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';

session_name(SESSION_NAME);
session_start();
redirectIfAuth();

$pageTitle  = 'Create Account';
$pageScript = 'auth.js';
include __DIR__ . '/includes/head.php';
?>
<meta name="app-url" content="<?= APP_URL ?>">

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="text-center mb-4">
            <a href="<?= APP_URL ?>" class="text-decoration-none">
                <i class="bi bi-egg-fried text-chef fs-1"></i>
                <div class="fw-bold fs-4 mt-1">ChefMate</div>
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold text-center mb-1">Create account</h4>
                <p class="text-muted text-center small mb-4">Join ChefMate and start planning meals</p>

                <div id="registerError" class="alert alert-danger d-none py-2 small"></div>

                <form id="registerForm" novalidate>
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="regName">Full Name</label>
                        <input type="text" id="regName" class="form-control"
                               placeholder="Jane Smith" required autocomplete="name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="regEmail">Email</label>
                        <input type="email" id="regEmail" class="form-control"
                               placeholder="you@example.com" required autocomplete="email">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-medium" for="regPassword">Password</label>
                        <div class="input-group">
                            <input type="password" id="regPassword" class="form-control"
                                   placeholder="Min 8 chars, 1 uppercase, 1 number"
                                   required autocomplete="new-password">
                            <button type="button" class="btn btn-outline-secondary"
                                    data-toggle-password="regPassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <!-- Password strength -->
                    <div class="mb-4">
                        <div class="bg-light rounded" style="height:4px">
                            <div id="strengthBar" class="password-strength-bar" style="width:0%"></div>
                        </div>
                        <small id="strengthLabel" class="text-muted"></small>
                    </div>

                    <button type="submit" id="registerBtn" class="btn btn-chef w-100 py-2"
                            data-label="Create Account">Create Account</button>
                </form>

                <p class="text-center text-muted small mt-4 mb-0">
                    Already have an account?
                    <a href="<?= APP_URL ?>/login.php" class="text-chef fw-medium text-decoration-none">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
<script src="<?= APP_URL ?>/assets/js/auth.js"></script>
</body></html>
