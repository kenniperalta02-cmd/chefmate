<footer class="footer border-top mt-auto py-5">
    <div class="container">
        <div class="row align-items-center text-center text-md-start">
            <!-- Brand -->
            <div class="col-12 col-md-4 mb-3 mb-md-0 d-flex justify-content-center justify-content-md-start">
                <a href="<?= APP_URL ?>" class="text-decoration-none fw-bold d-flex align-items-center gap-2" style="color:var(--bs-body-color)">
                    <i class="bi bi-egg-fried text-chef"></i> ChefMate
                </a>
            </div>
            <!-- Copyright -->
            <div class="col-12 col-md-4 mb-3 mb-md-0 text-center">
                <small class="text-muted">
                    &copy; <?= date('Y') ?> ChefMate. Powered by
                    <a href="https://spoonacular.com/food-api" target="_blank" class="text-chef text-decoration-none">Spoonacular API</a>.
                </small>
            </div>
            <!-- Links -->
            <div class="col-12 col-md-4 d-flex justify-content-center justify-content-md-end gap-3">
                <a href="<?= APP_URL ?>/recipes.php" class="text-muted text-decoration-none small">Explore</a>
                <a href="<?= APP_URL ?>/login.php"   class="text-muted text-decoration-none small">Login</a>
                <a href="<?= APP_URL ?>/register.php" class="text-muted text-decoration-none small">Register</a>
            </div>
        </div>
    </div>
</footer>

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3" id="toastContainer" style="z-index:9999"></div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- ChefMate Core JS -->
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
<?php if (isset($pageScript)): ?>
<script src="<?= APP_URL ?>/assets/js/<?= e($pageScript) ?>"></script>
<?php endif; ?>
</body>
</html>
