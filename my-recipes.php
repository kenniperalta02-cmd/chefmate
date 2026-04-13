<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';

session_name(SESSION_NAME);
session_start();
requireAuth();

$pageTitle = 'My Recipes';
include __DIR__ . '/includes/head.php';
?>
<meta name="app-url" content="<?= APP_URL ?>">
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container py-5">
    <div class="mb-4">
        <h1 class="section-title">My Recipes</h1>
        <p class="section-subtitle">Your saved recipe collection</p>
    </div>

    <!-- Search -->
    <div class="mb-4" style="max-width:400px">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const res = await apiFetch(APP_URL + '/api/favorites/index.php');
    let favorites = res?.ok ? (res.data.data || []) : [];

    function render(list) {
        const grid = document.getElementById('favGrid');
        if (!list.length) {
            grid.innerHTML = `
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-heart"></i>
                        <h5>No saved recipes yet</h5>
                        <p>Start exploring and save your favorites!</p>
                        <a href="${APP_URL}/recipes.php" class="btn btn-chef mt-2">Explore Recipes</a>
                    </div>
                </div>`;
            return;
        }
        grid.innerHTML = list.map((f, i) => `
            <div class="col-6 col-md-4 col-lg-3 stagger-item" style="animation-delay:${i*0.05}s">
                <div class="card recipe-card h-100">
                    <div class="recipe-card-img-wrap"
                         onclick="window.location='${APP_URL}/recipe-details.php?id=${f.recipe_id}'">
                        <img src="${f.image || ''}" alt="${escHtml(f.title)}" class="recipe-card-img"
                             onerror="this.src='${APP_URL}/assets/images/no-image.png'">
                    </div>
                    <div class="card-body p-3">
                        <p class="recipe-card-title mb-2 cursor-pointer"
                           onclick="window.location='${APP_URL}/recipe-details.php?id=${f.recipe_id}'">
                            ${escHtml(f.title)}
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                ${f.ready_in_minutes ? `<i class="bi bi-clock me-1"></i>${f.ready_in_minutes}m` : ''}
                                ${f.servings ? `<i class="bi bi-people ms-2 me-1"></i>${f.servings}` : ''}
                            </div>
                            <button class="btn btn-ghost-sm text-danger" onclick="removeFav(${f.recipe_id}, this)">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>`).join('');
    }

    render(favorites);

    document.getElementById('favSearch').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        render(favorites.filter(f => f.title.toLowerCase().includes(q)));
    });

    window.removeFav = async (recipeId, btn) => {
        const res = await apiFetch(`${APP_URL}/api/favorites/index.php?recipe_id=${recipeId}`, { method: 'DELETE' });
        if (res?.ok) {
            favorites = favorites.filter(f => f.recipe_id != recipeId);
            render(favorites);
            showToast('Removed from favorites', 'info');
        }
    };
});
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
