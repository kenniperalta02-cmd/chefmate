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

        <div style="background-color: var(--bs-card-bg, #fff); border-radius: var(--radius-xl); padding: var(--space-5); box-shadow: var(--shadow-depth); border: 1px solid var(--border-color);">
            <h4 class="fw-bold text-center mb-1">Create account</h4>
            <p class="text-muted text-center small mb-4">Join ChefMate and start planning meals</p>

            <div id="registerError" class="alert alert-danger d-none py-2 small"></div>

            <form id="registerForm" novalidate>
                <?= csrfField() ?>
                <div class="form-floating mb-3">
                    <input type="text" id="regName" class="form-control"
                           placeholder="Jane Smith" required autocomplete="name">
                    <label for="regName">Full Name</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="email" id="regEmail" class="form-control"
                           placeholder="you@example.com" required autocomplete="email">
                    <label for="regEmail">Email address</label>
                </div>
                <div class="form-floating mb-2">
                    <input type="password" id="regPassword" class="form-control"
                           placeholder="Password"
                           required autocomplete="new-password"
                           style="border-bottom-right-radius: 0; border-top-right-radius: 0;">
                    <label for="regPassword">Password</label>
                    <button type="button" class="btn btn-outline-secondary position-absolute top-0 end-0 h-100 px-3 border"
                            data-toggle-password="regPassword" style="border-radius: 0 var(--radius-sm) var(--radius-sm) 0;">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <!-- Password strength -->
                <div class="mb-4 d-flex flex-column gap-1">
                    <div class="rounded" style="height:4px; overflow: hidden; background: var(--border-color);">
                        <div id="strengthBar" class="password-strength-bar" style="width:0%"></div>
                    </div>
                    <small id="strengthLabel" class="text-muted" style="font-size: 0.75rem;"></small>
                </div>

                <button type="submit" id="registerBtn" class="btn btn-chef w-100 py-3 mt-2"
                        data-label="Create Account" style="border-radius: var(--radius-md);">Create Account</button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                Already have an account?
                <a href="<?= APP_URL ?>/login.php" class="text-chef fw-semibold text-decoration-none" style="letter-spacing: 0.2px;">Sign in</a>
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
<script src="<?= APP_URL ?>/assets/js/auth.js"></script>
</body></html>
