<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';

session_name(SESSION_NAME);
session_start();
redirectIfAuth();

$pageTitle  = 'Login';
$pageScript = 'auth.js';
include __DIR__ . '/includes/head.php';
?>
<meta name="app-url" content="<?= APP_URL ?>">

<div class="auth-wrapper">
    <div class="auth-card">
        <!-- Logo -->
        <div class="text-center mb-4">
            <a href="<?= APP_URL ?>" class="text-decoration-none">
                <i class="bi bi-egg-fried text-chef fs-1"></i>
                <div class="fw-bold fs-4 mt-1">ChefMate</div>
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold text-center mb-1">Welcome back</h4>
                <p class="text-muted text-center small mb-4">Sign in to your ChefMate account</p>

                <div id="loginError" class="alert alert-danger d-none py-2 small"></div>

                <form id="loginForm" novalidate>
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="loginEmail">Email</label>
                        <input type="email" id="loginEmail" class="form-control"
                               placeholder="you@example.com" required autocomplete="email">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-medium" for="loginPassword">Password</label>
                        <div class="input-group">
                            <input type="password" id="loginPassword" class="form-control"
                                   placeholder="••••••••" required autocomplete="current-password">
                            <button type="button" class="btn btn-outline-secondary"
                                    data-toggle-password="loginPassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" id="loginBtn" class="btn btn-chef w-100 py-2"
                            data-label="Sign In">Sign In</button>
                </form>

                <p class="text-center text-muted small mt-4 mb-0">
                    Don't have an account?
                    <a href="<?= APP_URL ?>/register.php" class="text-chef fw-medium text-decoration-none">Create one</a>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap + Auth JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
<script src="<?= APP_URL ?>/assets/js/auth.js"></script>
</body></html>
